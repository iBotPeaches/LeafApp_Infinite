<?php

declare(strict_types=1);

namespace Tests\Unit\Support\Scrim;

use App\Enums\Outcome;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\GameTeam;
use App\Models\Pivots\GameScrim;
use App\Models\Player;
use App\Models\Scrim;
use App\Support\Scrim\ScrimSummary;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ScrimSummaryTest extends TestCase
{
    public function test_empty_scrim(): void
    {
        // Arrange
        $scrim = Scrim::factory()->createOne();

        // Act
        $summary = new ScrimSummary($scrim);

        // Assert
        $this->assertTrue($summary->games->isEmpty());
        $this->assertSame('0m', $summary->getDuration());
        $this->assertSame([], $summary->sides);
        $this->assertSame([], $summary->awards);
    }

    public function test_series_follows_rosters_when_team_colors_swap(): void
    {
        // Arrange
        $scrim = Scrim::factory()->createOne();
        $alpha = Player::factory()->count(2)->sequence(['gamertag' => 'Alpha1'], ['gamertag' => 'Alpha2'])->create();
        $bravo = Player::factory()->count(2)->sequence(['gamertag' => 'Bravo1'], ['gamertag' => 'Bravo2'])->create();
        $sub = Player::factory()->createOne(['gamertag' => 'Sub']);

        // Alpha wins games 1 + 3 (swapping colors in game 2), Bravo wins game 2 with a substitute.
        $this->createTeamGame($scrim, 1, [0 => $alpha->all(), 1 => $bravo->all()], winner: 0);
        $this->createTeamGame($scrim, 2, [0 => [$bravo[0], $sub], 1 => $alpha->all()], winner: 0);
        $this->createTeamGame($scrim, 3, [0 => $bravo->all(), 1 => $alpha->all()], winner: 1);

        // A free-for-all decider is logged, but must not break the team rosters apart.
        $ffa = Game::factory()->createOne(['is_ffa' => true, 'occurred_at' => Carbon::now()->addMinutes(4), 'duration_seconds' => 0]);
        GamePlayer::factory()->createOne(['game_id' => $ffa->id, 'player_id' => $bravo[1]->id, 'game_team_id' => null, 'rank' => 1, 'kills' => 0]);
        GamePlayer::factory()->createOne(['game_id' => $ffa->id, 'player_id' => $alpha[0]->id, 'game_team_id' => null, 'rank' => 2, 'kills' => 0]);
        GameScrim::factory()->createOne(['scrim_id' => $scrim->id, 'game_id' => $ffa->id]);

        // Act
        $summary = new ScrimSummary($scrim);

        // Assert
        $this->assertTrue($summary->isHeadToHead());
        $this->assertSame('Team Alpha1', $summary->sides[0]['name']);
        $this->assertSame(2, $summary->sides[0]['wins']);
        $this->assertSame(1, $summary->sides[0]['losses']);
        $this->assertSame('Team Bravo1', $summary->sides[1]['name']);
        $this->assertSame(1, $summary->sides[1]['wins']);
        $this->assertCount(3, $summary->sides[1]['players']);
        $this->assertSame(
            ['Team Alpha1', 'Team Bravo1', 'Team Alpha1', 'Bravo2'],
            array_column($summary->gameLog, 'winner')
        );
        $this->assertSame(5, $summary->getPlayerCount());
        $this->assertSame('5m', $summary->getDuration());

        $awards = collect($summary->awards)->keyBy('title');
        $this->assertSame('Alpha1', $awards['Top Slayer']['player']->gamertag);
        $this->assertSame('60 kills', $awards['Top Slayer']['value']);
        // The substitute only played one of three games, so is not eligible for rate awards.
        $this->assertNotSame('Sub', $awards['Best K/D']['player']->gamertag);
    }

    public function test_draws_are_tracked_and_empty_teams_are_ignored(): void
    {
        // Arrange
        $scrim = Scrim::factory()->createOne();
        $game = Game::factory()->createOne(['is_ffa' => false]);

        foreach ([0, 1] as $internalTeamId) {
            $team = GameTeam::factory()->createOne([
                'game_id' => $game->id,
                'internal_team_id' => $internalTeamId,
                'outcome' => Outcome::DRAW,
            ]);
            GamePlayer::factory()->createOne([
                'game_id' => $game->id,
                'game_team_id' => $team->id,
                'outcome' => Outcome::DRAW,
            ]);
        }

        // Observers end up on a team with nobody on it.
        GameTeam::factory()->createOne([
            'game_id' => $game->id,
            'internal_team_id' => 2,
            'outcome' => Outcome::LOSS,
        ]);

        GameScrim::factory()->createOne(['scrim_id' => $scrim->id, 'game_id' => $game->id]);

        // Act
        $summary = new ScrimSummary($scrim);

        // Assert
        $this->assertCount(2, $summary->sides);
        $this->assertSame([1, 1], array_column($summary->sides, 'draws'));
        $this->assertSame([0, 0], array_column($summary->sides, 'wins'));
        $this->assertNull($summary->gameLog[0]['winner']);
    }

    public function test_ffa_series_tracks_each_player(): void
    {
        // Arrange
        $scrim = Scrim::factory()->createOne();
        $players = Player::factory()->count(3)->create();

        foreach ([0, 0, 1] as $number => $winnerIndex) {
            $game = Game::factory()->createOne([
                'is_ffa' => true,
                'occurred_at' => Carbon::now()->addMinutes($number),
            ]);
            foreach ($players as $index => $player) {
                GamePlayer::factory()->createOne([
                    'game_id' => $game->id,
                    'player_id' => $player->id,
                    'game_team_id' => null,
                    'rank' => $index === $winnerIndex ? 1 : 2 + $index,
                    'kills' => $index === $winnerIndex ? 25 : 10,
                ]);
            }
            GameScrim::factory()->createOne(['scrim_id' => $scrim->id, 'game_id' => $game->id]);
        }

        // Act
        $summary = new ScrimSummary($scrim);

        // Assert
        $this->assertFalse($summary->isHeadToHead());
        $this->assertCount(3, $summary->sides);
        $this->assertSame($players[0]->gamertag, $summary->sides[0]['name']);
        $this->assertSame(2, $summary->sides[0]['wins']);
        $this->assertSame('25', $summary->gameLog[0]['score']);
    }

    /**
     * @param  array<int, array<int, Player>>  $rosters
     */
    private function createTeamGame(Scrim $scrim, int $number, array $rosters, int $winner): void
    {
        $game = Game::factory()->createOne([
            'is_ffa' => false,
            'occurred_at' => Carbon::now()->addMinutes($number),
            'duration_seconds' => 100,
        ]);

        foreach ($rosters as $internalTeamId => $players) {
            $isWinner = $internalTeamId === $winner;
            $team = GameTeam::factory()->createOne([
                'game_id' => $game->id,
                'internal_team_id' => $internalTeamId,
                'outcome' => $isWinner ? Outcome::WIN : Outcome::LOSS,
                'final_score' => $isWinner ? 50 : 40,
            ]);

            foreach ($players as $player) {
                GamePlayer::factory()->createOne([
                    'game_id' => $game->id,
                    'game_team_id' => $team->id,
                    'player_id' => $player->id,
                    'outcome' => $isWinner ? Outcome::WIN : Outcome::LOSS,
                    'kills' => $player->gamertag === 'Alpha1' ? 20 : 10,
                    'deaths' => $player->gamertag === 'Sub' ? 1 : 10,
                ]);
            }
        }

        GameScrim::factory()->createOne(['scrim_id' => $scrim->id, 'game_id' => $game->id]);
    }
}
