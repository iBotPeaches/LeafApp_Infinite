<?php

declare(strict_types=1);

namespace Tests\Feature\Pages;

use App\Enums\Outcome;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\GameTeam;
use App\Models\Pivots\GameScrim;
use App\Models\Scrim;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ScrimPageTest extends TestCase
{
    public function test_loading_scrim_overview_page_with_data(): void
    {
        // Arrange
        Http::fake();

        $scrim = Scrim::factory()->createOne([
            'is_complete' => true,
        ]);
        GameScrim::factory()->createOne([
            'scrim_id' => $scrim->id,
        ]);

        // Act
        $response = $this->get(route('scrim', $scrim));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $response->assertSeeLivewire('scrim-overview');
    }

    public function test_loading_scrim_overview_page_with_series(): void
    {
        // Arrange
        Http::fake();

        $scrim = Scrim::factory()->createOne([
            'is_complete' => true,
        ]);

        foreach ([Outcome::WIN, Outcome::LOSS] as $outcome) {
            $game = Game::factory()->createOne(['is_ffa' => false]);
            $teams = GameTeam::factory()
                ->for($game)
                ->count(2)
                ->sequence(
                    ['internal_team_id' => 0, 'outcome' => $outcome],
                    ['internal_team_id' => 1, 'outcome' => $outcome === Outcome::WIN ? Outcome::LOSS : Outcome::WIN],
                )
                ->create();

            $teams->each(function (GameTeam $team) use ($game) {
                GamePlayer::factory()->for($game)->count(2)->create(['game_team_id' => $team->id]);
            });

            GameScrim::factory()->createOne([
                'scrim_id' => $scrim->id,
                'game_id' => $game->id,
            ]);
        }

        // Act
        $response = $this->get(route('scrim', $scrim));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $response->assertSeeLivewire('scrim-overview');
        $response->assertSee('Game Log');
        $response->assertSee('Top Slayer');
    }

    public function test_loading_scrim_matches_page_with_data_as_ffa(): void
    {
        // Arrange
        Http::fake();

        $scrim = Scrim::factory()->createOne([
            'is_complete' => true,
        ]);
        GameScrim::factory()->createOne([
            'scrim_id' => $scrim->id,
            'game_id' => Game::factory()->state(['is_ffa' => true])->has(GameTeam::factory(), 'teams'),
        ]);

        // Act
        $response = $this->get(route('scrim', [
            $scrim,
            'matches',
        ]));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $response->assertSeeLivewire('scrim-matches');
    }

    public function test_loading_scrim_matches_page_with_data_as_team(): void
    {
        // Arrange
        Http::fake();

        $scrim = Scrim::factory()->createOne([
            'is_complete' => true,
        ]);
        GameScrim::factory()->createOne([
            'scrim_id' => $scrim->id,
            'game_id' => Game::factory()->state(['is_ffa' => false])->has(GameTeam::factory(), 'teams'),
        ]);

        // Act
        $response = $this->get(route('scrim', [
            $scrim,
            'matches',
        ]));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $response->assertSeeLivewire('scrim-matches');
    }

    public function test_loading_scrim_players_page_with_data(): void
    {
        // Arrange
        Http::fake();

        $scrim = Scrim::factory()->createOne([
            'is_complete' => true,
        ]);

        $game = Game::factory()
            ->createOne([
                'version' => config('services.dotapi.version'),
                'was_pulled' => true,
            ]);

        $gamePlayers = GamePlayer::factory()
            ->for($game)
            ->withMedals()
            ->state(new Sequence(
                ['pre_csr' => null],
                ['pre_csr' => 1500],
                ['pre_csr' => 1500, 'post_csr' => 1500],
                ['pre_csr' => 1491, 'post_csr' => 1501],
            ))
            ->count(4)
            ->create();

        $player = $gamePlayers->first()->player;

        $game2 = Game::factory()
            ->createOne([
                'version' => config('services.dotapi.version'),
                'was_pulled' => true,
            ]);

        GamePlayer::factory()
            ->for($game2)
            ->withMedals()
            ->state(new Sequence(
                ['player_id' => $player->id],
            ))
            ->createOne();

        GameScrim::factory()->createOne([
            'scrim_id' => $scrim->id,
            'game_id' => $game->id,
        ]);

        GameScrim::factory()->createOne([
            'scrim_id' => $scrim->id,
            'game_id' => $game2->id,
        ]);

        // Act
        $response = $this->get(route('scrim', [
            $scrim,
            'players',
        ]));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $response->assertSeeLivewire('scrim-players');
    }
}
