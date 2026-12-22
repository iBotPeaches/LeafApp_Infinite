<?php

declare(strict_types=1);

namespace Tests\Unit\Support\Scrim;

use App\Models\GamePlayer;
use App\Models\Pivots\GameScrim;
use App\Models\Player;
use App\Models\Scrim;
use App\Support\Scrim\ScrimDecorator;
use Tests\TestCase;

class ScrimDecoratorTest extends TestCase
{
    public function test_kd_and_kda_use_series_totals(): void
    {
        $scrim = Scrim::factory()->createOne();
        $player = Player::factory()->createOne();

        foreach ([2, 10] as $deaths) {
            $game = GameScrim::factory()->createOne(['scrim_id' => $scrim->id]);
            GamePlayer::factory()->createOne([
                'game_id' => $game->game_id,
                'player_id' => $player->id,
                'kills' => 10,
                'deaths' => $deaths,
                'assists' => 2,
                'kd' => 10 / $deaths,
                'kda' => 10 + (2 / 3) - $deaths,
            ]);
        }

        $stats = (new ScrimDecorator($scrim))->mergedStats[0];

        $this->assertSame('1.67', $stats->kd);
        $this->assertSame('9.33', $stats->kda);
        $this->assertSame(10, $scrim->games->first()->players->first()->kills);
    }

    public function test_kd_with_no_deaths_uses_the_number_of_kills(): void
    {
        $scrim = Scrim::factory()->createOne();
        $game = GameScrim::factory()->createOne(['scrim_id' => $scrim->id]);

        foreach ([0, 7] as $kills) {
            GamePlayer::factory()->createOne([
                'game_id' => $game->game_id,
                'kills' => $kills,
                'deaths' => 0,
                'assists' => 0,
                'kd' => 0,
            ]);
        }

        $stats = (new ScrimDecorator($scrim))->mergedStats;

        $this->assertEqualsCanonicalizing(['0.00', '7.00'], array_column($stats, 'kd'));
    }
}
