<?php

declare(strict_types=1);

namespace App\Support\Scrim;

use App\Enums\Outcome;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\Player;
use App\Models\Scrim;
use Carbon\CarbonInterval;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class ScrimSummary
{
    /** @var Collection<int, Game> */
    public Collection $games;

    public int $durationSeconds = 0;

    public int $totalKills = 0;

    public int $totalMedals = 0;

    /**
     * Sides are rosters tracked across the series, regardless of which team color they played on.
     *
     * @var array<int, array{name: string, players: array<int, Player>, appearances: array<int, int>, wins: int, losses: int, draws: int}>
     */
    public array $sides = [];

    /** @var array<int, array{number: int, game: Game, winnerIndex: ?int, winner: ?string, score: string, topSlayer: ?GamePlayer}> */
    public array $gameLog = [];

    /** @var array<int, array{title: string, icon: string, player: Player, value: string}> */
    public array $awards = [];

    /** @var array<int, array<string, mixed>> */
    private array $playerTotals = [];

    /** Free-for-all games only shape the series when the scrim has no team games to build rosters from. */
    private bool $hasTeamGames;

    public function __construct(Scrim $scrim)
    {
        $scrim->load([
            'games.map',
            'games.category',
            'games.gamevariant',
            'games.players.player',
            'games.teams.players.player',
        ]);

        $this->games = $scrim->games->sortBy('occurred_at')->values();

        $this->hasTeamGames = $this->games->contains(fn (Game $game) => ! $game->is_ffa);

        $this->games->each(function (Game $game, int $index) {
            $this->durationSeconds += (int) $game->duration_seconds;

            $game->players->each(fn (GamePlayer $gamePlayer) => $this->trackPlayer($gamePlayer));

            $isSideGame = ! $game->is_ffa || ! $this->hasTeamGames;
            $winnerIndex = $isSideGame ? $this->trackSides($game) : null;

            /** @var GamePlayer|null $topSlayer */
            $topSlayer = $game->players->sortByDesc('kills')->first();

            $this->gameLog[] = [
                'number' => $index + 1,
                'game' => $game,
                'winnerIndex' => $winnerIndex,
                'winner' => $isSideGame ? null : $this->ffaWinnerFor($game)?->player->gamertag,
                'score' => $this->scoreFor($game),
                'topSlayer' => $topSlayer,
            ];
        });

        $this->nameSides();
        $this->buildAwards();
    }

    public function getDuration(): string
    {
        if ($this->durationSeconds === 0) {
            return '0m';
        }

        return CarbonInterval::seconds($this->durationSeconds)->cascade()->forHumans(['short' => true, 'parts' => 2]);
    }

    public function getPlayerCount(): int
    {
        return count($this->playerTotals);
    }

    public function isHeadToHead(): bool
    {
        return count($this->sides) === 2;
    }

    private function trackPlayer(GamePlayer $gamePlayer): void
    {
        $playerId = $gamePlayer->player_id;

        $this->playerTotals[$playerId] ??= [
            'player' => $gamePlayer->player,
            'games' => 0,
            'kills' => 0,
            'deaths' => 0,
            'assists' => 0,
            'damage' => 0,
            'shotsFired' => 0,
            'shotsLanded' => 0,
            'medals' => 0,
        ];

        $this->playerTotals[$playerId]['games']++;
        $this->playerTotals[$playerId]['kills'] += (int) $gamePlayer->kills;
        $this->playerTotals[$playerId]['deaths'] += (int) $gamePlayer->deaths;
        $this->playerTotals[$playerId]['assists'] += (int) $gamePlayer->assists;
        $this->playerTotals[$playerId]['damage'] += (int) $gamePlayer->damage_dealt;
        $this->playerTotals[$playerId]['shotsFired'] += (int) $gamePlayer->shots_fired;
        $this->playerTotals[$playerId]['shotsLanded'] += (int) $gamePlayer->shots_landed;
        $this->playerTotals[$playerId]['medals'] += (int) $gamePlayer->medal_count;

        $this->totalKills += (int) $gamePlayer->kills;
        $this->totalMedals += (int) $gamePlayer->medal_count;
    }

    /**
     * Assigns every roster in the game to a side and records the result. Returns the winning side, if any.
     */
    private function trackSides(Game $game): ?int
    {
        $winnerIndex = null;
        $usedSides = [];

        foreach ($this->rostersFor($game) as $roster) {
            $sideIndex = $this->findOrCreateSide($roster['players'], $usedSides);
            $usedSides[] = $sideIndex;

            $side = $this->sides[$sideIndex];

            foreach ($roster['players'] as $playerId => $player) {
                $side['players'][$playerId] = $player;
                $side['appearances'][$playerId] = ($side['appearances'][$playerId] ?? 0) + 1;
            }

            if ($roster['outcome'] === Outcome::WIN) {
                $side['wins']++;
                $winnerIndex ??= $sideIndex;
            } elseif ($roster['outcome'] === Outcome::DRAW) {
                $side['draws']++;
            } else {
                $side['losses']++;
            }

            $this->sides[$sideIndex] = $side;
        }

        return $winnerIndex;
    }

    /**
     * @return array<int, array{players: array<int, Player>, outcome: int}>
     */
    private function rostersFor(Game $game): array
    {
        $rosters = [];

        if ($game->is_ffa) {
            foreach ($game->players as $gamePlayer) {
                $rosters[] = [
                    'players' => [$gamePlayer->player_id => $gamePlayer->player],
                    'outcome' => (int) $gamePlayer->rank === 1 ? Outcome::WIN : Outcome::LOSS,
                ];
            }

            return $rosters;
        }

        foreach ($game->teams as $team) {
            $players = $team->players->mapWithKeys(fn (GamePlayer $gamePlayer) => [
                $gamePlayer->player_id => $gamePlayer->player,
            ])->all();

            if ($players === []) {
                continue;
            }

            $rosters[] = [
                'players' => $players,
                'outcome' => $team->outcome->value,
            ];
        }

        return $rosters;
    }

    /**
     * Teams swap colors between games and players sub in/out, so a roster belongs to
     * whichever existing side shares at least half of its players.
     *
     * @param  array<int, Player>  $players
     * @param  array<int, int>  $usedSides
     */
    private function findOrCreateSide(array $players, array $usedSides): int
    {
        $bestIndex = null;
        $bestOverlap = 0;

        foreach ($this->sides as $index => $side) {
            if (in_array($index, $usedSides, true)) {
                continue;
            }

            $overlap = count(array_intersect_key($players, $side['players']));
            if ($overlap > $bestOverlap) {
                $bestOverlap = $overlap;
                $bestIndex = $index;
            }
        }

        if ($bestIndex !== null && $bestOverlap * 2 >= count($players)) {
            return $bestIndex;
        }

        $this->sides[] = [
            'name' => '',
            'players' => [],
            'appearances' => [],
            'wins' => 0,
            'losses' => 0,
            'draws' => 0,
        ];

        return array_key_last($this->sides);
    }

    private function scoreFor(Game $game): string
    {
        if ($game->is_ffa) {
            $winner = $this->ffaWinnerFor($game);

            return $winner ? (string) $winner->kills : '?';
        }

        return $game->score;
    }

    private function ffaWinnerFor(Game $game): ?GamePlayer
    {
        return $game->players->sortBy('rank')->first();
    }

    private function nameSides(): void
    {
        foreach ($this->sides as &$side) {
            // Most regular players first, so substitutes land at the end of the roster.
            uksort($side['players'], function (int $a, int $b) use ($side) {
                $appearances = $side['appearances'][$b] <=> $side['appearances'][$a];

                return $appearances !== 0
                    ? $appearances
                    : strcasecmp($side['players'][$a]->gamertag, $side['players'][$b]->gamertag);
            });

            $captain = Arr::first($side['players']);
            if ($captain === null) {
                continue;
            }

            $side['name'] = count($side['players']) > 1
                ? 'Team '.$captain->gamertag
                : $captain->gamertag;
        }
        unset($side);

        foreach ($this->gameLog as &$entry) {
            if ($entry['winnerIndex'] !== null) {
                $entry['winner'] = $this->sides[$entry['winnerIndex']]['name'];
            }
        }
        unset($entry);

        usort($this->sides, function (array $a, array $b) {
            $wins = $b['wins'] <=> $a['wins'];

            return $wins !== 0 ? $wins : $a['losses'] <=> $b['losses'];
        });
    }

    private function buildAwards(): void
    {
        // Rate based awards need a real sample, so someone who subbed in for one game cannot steal them.
        $minimumGames = (int) ceil($this->games->count() / 2);
        $regulars = array_filter($this->playerTotals, fn (array $total) => $total['games'] >= $minimumGames);

        $this->addAward('Top Slayer', 'fa-crosshairs', $this->playerTotals,
            fn (array $total) => $total['kills'],
            fn (float $value) => number_format($value).' kills');

        $this->addAward('Best K/D', 'fa-balance-scale', $regulars,
            fn (array $total) => $total['kills'] / max($total['deaths'], 1),
            fn (float $value) => number_format($value, 2).' KD');

        $this->addAward('Damage Dealer', 'fa-bomb', $this->playerTotals,
            fn (array $total) => $total['damage'],
            fn (float $value) => number_format($value).' damage');

        $this->addAward('Sharpshooter', 'fa-bullseye', $regulars,
            fn (array $total) => $total['shotsFired'] > 0 ? ($total['shotsLanded'] / $total['shotsFired']) * 100 : 0,
            fn (float $value) => number_format($value, 2).'% accuracy');

        $this->addAward('Playmaker', 'fa-handshake', $this->playerTotals,
            fn (array $total) => $total['assists'],
            fn (float $value) => number_format($value).' assists');

        $this->addAward('Medal Chest', 'fa-medal', $this->playerTotals,
            fn (array $total) => $total['medals'],
            fn (float $value) => number_format($value).' medals');
    }

    /**
     * @param  array<int, array<string, mixed>>  $totals
     */
    private function addAward(string $title, string $icon, array $totals, callable $metric, callable $format): void
    {
        $best = null;
        $bestValue = 0.0;

        foreach ($totals as $total) {
            $value = (float) $metric($total);
            if ($value > $bestValue) {
                $bestValue = $value;
                $best = $total;
            }
        }

        if ($best === null) {
            return;
        }

        $this->awards[] = [
            'title' => $title,
            'icon' => $icon,
            'player' => $best['player'],
            'value' => $format($bestValue),
        ];
    }
}
