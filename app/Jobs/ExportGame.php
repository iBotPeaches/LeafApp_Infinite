<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\Medal;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ExportGame implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public static array $header = [
        'Date',
        'SeasonNumber',
        'SeasonVersion',
        'Player',
        'MatchId',
        'Map',
        'Category',
        'Playlist',
        'Input',
        'Queue',
        'PreCsr',
        'PostCsr',
        'Mmr',
        'Outcome',
        'Accuracy',
        'DamageDone',
        'DamageTaken',
        'ShotsFired',
        'ShotsLanded',
        'ShotsMissed',
        'KD',
        'KDA',
        'Kills',
        'Deaths',
        'Assists',
        'Betrayals',
        'Suicides',
        'ExpectedKills',
        'ExpectedDeaths',
        'Score',
        'Perfects',
        'Medals',
        'Team',
        'TeamId',
        'TeamOutcome',
        'TeamRank',
        'TeamScore',
        'TeamFinalScore',
        'TeamMMR',
        'TeamCSR',
        'LengthSeconds',
    ];

    protected array $data = [];

    public Game $game;

    public function __construct(Game $game)
    {
        $this->game = $game;
    }

    /**
     * Static columns followed by one column per medal (e.g. "MedalDoubleKill").
     */
    public static function header(): array
    {
        return array_merge(
            self::$header,
            self::medals()
                ->map(fn (Medal $medal) => 'Medal'.Str::studly($medal->name))
                ->all()
        );
    }

    /**
     * @return Collection<int, Medal>
     */
    public static function medals(): Collection
    {
        return Medal::query()
            ->orderBy('name')
            ->orderBy('id')
            ->get();
    }

    public function handle(): array
    {
        $this->game->load('players.team.players');

        $medals = self::medals();
        GamePlayer::$medalCache = $medals;

        foreach ($this->game->players->sortBy('outcome') as $gamePlayer) {
            $perfectMedal = $gamePlayer->hydrated_medals->firstWhere('name', 'Perfect');
            $team = $gamePlayer->team;

            $this->data[] = [
                $this->game->occurred_at->toIso8601ZuluString(),
                $this->game->season_number,
                $this->game->season_version,
                $gamePlayer->player->gamertag,
                $this->game->uuid,
                $this->game->map->name,
                $this->game->gamevariant->name ?? $this->game->category?->name,
                $this->game->playlist?->name,
                $this->game->playlist?->input?->description,
                $this->game->playlist?->queue?->description,
                $gamePlayer->pre_csr,
                $gamePlayer->post_csr,
                $gamePlayer->mmr,
                $gamePlayer->outcome->description,
                $gamePlayer->accuracy,
                $gamePlayer->damage_dealt,
                $gamePlayer->damage_taken,
                $gamePlayer->shots_fired,
                $gamePlayer->shots_landed,
                $gamePlayer->shots_missed,
                $gamePlayer->kd,
                $gamePlayer->kda,
                $gamePlayer->kills,
                $gamePlayer->deaths,
                $gamePlayer->assists,
                $gamePlayer->betrayals,
                $gamePlayer->suicides,
                $gamePlayer->expected_kills,
                $gamePlayer->expected_deaths,
                $gamePlayer->getRawOriginal('score'),
                $perfectMedal->count ?? 0,
                $gamePlayer->medal_count,
                $team?->team?->name,
                $team?->internal_team_id,
                $team?->outcome?->description,
                $team?->rank,
                $team?->score,
                $team?->final_score,
                $team?->mmr,
                $team?->csr,
                $this->game->duration_seconds,
                ...$medals->map(fn (Medal $medal) => $gamePlayer->medals[$medal->id] ?? 0)->all(),
            ];
        }

        GamePlayer::$medalCache = null;

        return $this->data;
    }
}
