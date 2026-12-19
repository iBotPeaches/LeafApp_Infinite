<?php

declare(strict_types=1);

namespace Tests\Feature\Exports;

use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\GameTeam;
use App\Models\Medal;
use App\Models\Team;
use Illuminate\Support\Facades\Http;
use League\Csv\Reader;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ExportGameTest extends TestCase
{
    public function test_export_game(): void
    {
        // Arrange
        Http::fake();

        $game = Game::factory()
            ->has(GamePlayer::factory()->count(8), 'players')
            ->createOne();

        // Act
        $response = $this->get(route('gameCsv', [$game]));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertIsString($response->streamedContent());
    }

    public function test_export_game_includes_team_and_medals(): void
    {
        // Arrange
        Http::fake();

        $game = Game::factory()->createOne();
        $gameTeam = GameTeam::factory()->createOne([
            'game_id' => $game->id,
            'team_id' => Team::factory()->createOne(['name' => 'Cobra'])->id,
            'internal_team_id' => 1,
            'score' => 4200,
            'final_score' => 50,
        ]);
        $earned = Medal::factory()->createOne(['name' => 'Double Kill']);
        Medal::factory()->createOne(['name' => 'Back Smack']);

        GamePlayer::factory()->createOne([
            'game_id' => $game->id,
            'game_team_id' => $gameTeam->id,
            'medals' => [$earned->id => 3],
        ]);

        // Act
        $response = $this->get(route('gameCsv', [$game]));

        // Assert
        $response->assertStatus(Response::HTTP_OK);
        $reader = Reader::createFromString($response->streamedContent());
        $reader->setHeaderOffset(0);
        $rows = iterator_to_array($reader->getRecords(), false);

        $this->assertCount(1, $rows);
        $this->assertSame('Cobra', $rows[0]['Team']);
        $this->assertSame('1', $rows[0]['TeamId']);
        $this->assertSame('4200', $rows[0]['TeamScore']);
        $this->assertSame('50', $rows[0]['TeamFinalScore']);
        $this->assertSame('3', $rows[0]['MedalDoubleKill']);
        $this->assertSame('0', $rows[0]['MedalBackSmack']);
    }
}
