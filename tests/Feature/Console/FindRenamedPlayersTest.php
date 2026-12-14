<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Jobs\ProcessPlayerRename;
use App\Models\GamePlayer;
use App\Models\Player;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class FindRenamedPlayersTest extends TestCase
{
    public function test_listing_pairs_without_merging(): void
    {
        // Arrange
        Bus::fake();
        [$old, $new] = $this->renamedPair();

        // Act & Assert
        $this->artisan('app:find-renamed-players')
            ->expectsOutput("{$old->gamertag} -> {$new->gamertag}")
            ->assertExitCode(0);

        Bus::assertNotDispatched(ProcessPlayerRename::class);
    }

    public function test_queueing_pairs_with_merge_option(): void
    {
        // Arrange
        Bus::fake();
        [$old, $new] = $this->renamedPair();
        GamePlayer::factory()->count(2)->create();

        // Act
        $this->artisan('app:find-renamed-players', ['--merge' => true])->assertExitCode(0);

        // Assert
        Bus::assertDispatchedTimes(ProcessPlayerRename::class, 1);
        Bus::assertDispatched(
            ProcessPlayerRename::class,
            fn (ProcessPlayerRename $job) => $job->oldPlayer->is($old) && $job->newPlayer->is($new)
        );
    }

    public function test_skipping_bots_and_pairs_with_different_xuids(): void
    {
        // Arrange
        Bus::fake();
        [$bot] = $this->renamedPair();
        $bot->update(['is_bot' => true]);

        [$old, $new] = $this->renamedPair();
        $old->update(['xuid' => '1111']);
        $new->update(['xuid' => '2222']);

        // Act
        $this->artisan('app:find-renamed-players', ['--merge' => true])
            ->expectsOutput('Queued 0 pair(s) to be verified and merged.')
            ->assertExitCode(0);

        // Assert
        Bus::assertNotDispatched(ProcessPlayerRename::class);
    }

    /**
     * @return array{0: Player, 1: Player}
     */
    private function renamedPair(): array
    {
        $old = Player::factory()->createOne(['xuid' => null]);
        $new = Player::factory()->createOne(['xuid' => null]);

        $row = GamePlayer::factory()->createOne([
            'player_id' => $old->id,
            'shots_fired' => 250,
            'damage_dealt' => 3100,
        ]);

        $copy = $row->replicate();
        $copy->player_id = $new->id;
        $copy->save();

        return [$old, $new];
    }
}
