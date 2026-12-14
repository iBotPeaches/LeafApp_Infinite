<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Actions\Player\DetectRenamedPlayers;
use App\Actions\Player\MergePlayers;
use App\Enums\PlayerTab;
use App\Jobs\FindPlayerRename;
use App\Jobs\ProcessPlayerRename;
use App\Jobs\PullAppearance;
use App\Jobs\PullXuid;
use App\Livewire\UpdatePlayerPanel;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\Player;
use App\Models\PlayerAlias;
use App\Models\PlayerBan;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\Response;
use Tests\Mocks\Appearance\MockAppearanceService;
use Tests\TestCase;

class ProcessPlayerRenameTest extends TestCase
{
    public function test_detecting_stale_gamertag_sharing_statline_in_game(): void
    {
        // Arrange
        Bus::fake([ProcessPlayerRename::class]);
        [$old, $new, $game] = $this->renamedPair();
        GamePlayer::factory()->createOne(['game_id' => $game->id]);

        // Act
        DetectRenamedPlayers::execute($game, [$new->id]);

        // Assert
        Bus::assertDispatchedTimes(ProcessPlayerRename::class, 1);
        Bus::assertDispatched(
            ProcessPlayerRename::class,
            fn (ProcessPlayerRename $job) => $job->oldPlayer->is($old) && $job->newPlayer->is($new)
        );
    }

    public function test_not_detecting_when_both_gamertags_are_current(): void
    {
        // Arrange
        Bus::fake([ProcessPlayerRename::class]);
        [$old, $new, $game] = $this->renamedPair();

        // Act
        DetectRenamedPlayers::execute($game, [$old->id, $new->id]);

        // Assert
        Bus::assertNotDispatched(ProcessPlayerRename::class);
    }

    public function test_not_detecting_idle_statlines(): void
    {
        // Arrange
        Bus::fake([ProcessPlayerRename::class]);
        [, $new, $game] = $this->renamedPair(['shots_fired' => 0, 'damage_dealt' => 0]);

        // Act
        DetectRenamedPlayers::execute($game, [$new->id]);

        // Assert
        Bus::assertNotDispatched(ProcessPlayerRename::class);
    }

    public function test_not_detecting_when_current_player_is_bot(): void
    {
        // Arrange
        Bus::fake([ProcessPlayerRename::class]);
        [, $new, $game] = $this->renamedPair();
        $new->update(['is_bot' => true]);

        // Act
        DetectRenamedPlayers::execute($game, [$new->id]);

        // Assert
        Bus::assertNotDispatched(ProcessPlayerRename::class);
    }

    public function test_not_merging_bots(): void
    {
        // Arrange
        Bus::fake([PullXuid::class]);
        Http::fake();
        [$old, $new] = $this->renamedPair();
        $old->update(['is_bot' => true]);

        // Act
        ProcessPlayerRename::dispatchSync($old, $new);

        // Assert
        Http::assertNothingSent();
        $this->assertDatabaseHas('players', ['id' => $old->id]);
    }

    public function test_not_merging_player_into_itself(): void
    {
        // Arrange
        Bus::fake([PullXuid::class]);
        [$old] = $this->renamedPair();

        // Act
        MergePlayers::execute($old, $old);

        // Assert
        $this->assertDatabaseHas('players', ['id' => $old->id]);
        $this->assertDatabaseCount('player_aliases', 0);
    }

    public function test_merging_drops_ban_new_gamertag_already_has(): void
    {
        // Arrange
        Bus::fake([PullXuid::class]);
        [$old, $new] = $this->renamedPair();
        $message = 'You have been banned';
        $oldBan = PlayerBan::factory()->createOne(['player_id' => $old->id, 'message' => $message]);
        $newBan = PlayerBan::factory()->createOne([
            'player_id' => $new->id,
            'message' => $message,
            'key' => md5(Str::slug($message).$new->id),
        ]);

        // Act
        MergePlayers::execute($old, $new);

        // Assert
        $this->assertDatabaseMissing('player_bans', ['id' => $oldBan->id]);
        $this->assertDatabaseHas('player_bans', ['id' => $newBan->id, 'player_id' => $new->id]);
    }

    public function test_finding_new_gamertag_from_old_games(): void
    {
        // Arrange
        Bus::fake([ProcessPlayerRename::class, PullXuid::class]);
        [$old, $new] = $this->renamedPair();
        GamePlayer::factory()->createOne(['player_id' => $old->id]);

        // Act
        FindPlayerRename::dispatchSync($old);

        // Assert
        Bus::assertDispatched(
            ProcessPlayerRename::class,
            fn (ProcessPlayerRename $job) => $job->oldPlayer->is($old) && $job->newPlayer->is($new)
        );
    }

    public function test_not_finding_new_gamertag_without_shared_statline(): void
    {
        // Arrange
        Bus::fake([ProcessPlayerRename::class, PullXuid::class]);
        $row = GamePlayer::factory()->createOne();
        GamePlayer::factory()->createOne(['game_id' => $row->game_id, 'kills' => $row->kills + 1]);

        // Act
        FindPlayerRename::dispatchSync($row->player);

        // Assert
        Bus::assertNotDispatched(ProcessPlayerRename::class);
    }

    public function test_refreshing_missing_gamertag_searches_for_rename(): void
    {
        // Arrange
        Bus::fake([FindPlayerRename::class, PullAppearance::class]);
        Http::fake(['*' => Http::response((new MockAppearanceService)->error404(), Response::HTTP_NOT_FOUND)]);
        $player = Player::factory()->createOne();

        // Act
        Livewire::test(UpdatePlayerPanel::class, [
            'player' => $player,
            'type' => PlayerTab::OVERVIEW,
        ])
            ->call('processUpdate')
            ->assertViewHas('color', 'is-danger');

        // Assert
        Bus::assertDispatched(FindPlayerRename::class, fn (FindPlayerRename $job) => $job->player->is($player));
    }

    public function test_merging_when_old_gamertag_no_longer_resolves(): void
    {
        // Arrange
        Http::fake(['*' => Http::response((new MockAppearanceService)->error404(), Response::HTTP_NOT_FOUND)]);
        [$old, $new, $game] = $this->renamedPair();
        $old->update(['is_donator' => true]);
        $olderGame = GamePlayer::factory()->createOne(['player_id' => $old->id]);
        $ban = PlayerBan::factory()->createOne(['player_id' => $old->id]);

        // Act
        ProcessPlayerRename::dispatchSync($old, $new);

        // Assert
        $this->assertDatabaseMissing('players', ['id' => $old->id]);
        $this->assertDatabaseHas('players', ['id' => $new->id, 'is_donator' => true]);
        $this->assertDatabaseHas('player_aliases', ['player_id' => $new->id, 'gamertag' => $old->gamertag]);
        $this->assertDatabaseHas('game_players', ['id' => $olderGame->id, 'player_id' => $new->id]);
        $this->assertDatabaseHas('player_bans', ['id' => $ban->id, 'player_id' => $new->id]);
        $this->assertDatabaseCount('game_players', 2);
        $this->assertSame(1, GamePlayer::query()->where('game_id', $game->id)->count());
    }

    public function test_not_merging_when_old_gamertag_still_resolves(): void
    {
        // Arrange
        Http::fake(['*' => Http::response((new MockAppearanceService)->success(), Response::HTTP_OK)]);
        [$old, $new] = $this->renamedPair();

        // Act
        ProcessPlayerRename::dispatchSync($old, $new);

        // Assert
        $this->assertDatabaseHas('players', ['id' => $old->id]);
        $this->assertDatabaseCount('player_aliases', 0);
        $this->assertDatabaseCount('game_players', 2);
    }

    public function test_not_merging_when_xuids_differ(): void
    {
        // Arrange
        Bus::fake([PullXuid::class]);
        Http::fake();
        [$old, $new] = $this->renamedPair();
        $old->update(['xuid' => '1111']);
        $new->update(['xuid' => '2222']);

        // Act
        ProcessPlayerRename::dispatchSync($old, $new);

        // Assert
        Http::assertNothingSent();
        $this->assertDatabaseHas('players', ['id' => $old->id]);
    }

    public function test_old_gamertag_redirects_until_it_is_reclaimed(): void
    {
        // Arrange
        Http::fake(['*' => Http::response((new MockAppearanceService)->error404(), Response::HTTP_NOT_FOUND)]);
        [$old, $new] = $this->renamedPair();
        ProcessPlayerRename::dispatchSync($old, $new);

        // Act & Assert
        $this->get('/player/'.$old->gamertag)->assertRedirect(route('player', $new));
        $this->get(route('player', $new))->assertSee('Formerly '.$old->gamertag);

        // A different account taking the gamertag starts clean, with none of the old history.
        $reclaimed = Player::factory()->createOne(['gamertag' => $old->gamertag, 'xuid' => null]);

        $this->assertSame(0, PlayerAlias::query()->count());
        $this->assertSame(0, $reclaimed->games()->count());
        $this->get('/player/'.$old->gamertag)->assertOk();
    }

    /**
     * @return array{0: Player, 1: Player, 2: Game}
     */
    private function renamedPair(array $stats = []): array
    {
        $old = Player::factory()->createOne(['xuid' => null]);
        $new = Player::factory()->createOne(['xuid' => null]);

        $row = GamePlayer::factory()->createOne(array_merge([
            'player_id' => $old->id,
            'shots_fired' => 250,
            'damage_dealt' => 3100,
        ], $stats));

        $copy = $row->replicate();
        $copy->player_id = $new->id;
        $copy->save();

        return [$old, $new, $row->game];
    }
}
