<?php

declare(strict_types=1);

namespace Tests\Feature\Forms\PlayerModePage;

use App\Enums\Outcome;
use App\Livewire\ModePage;
use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\Gamevariant;
use App\Models\Player;
use App\Models\Season;
use App\Support\Session\SeasonSession;
use Livewire\Livewire;
use Tests\TestCase;

class ValidModePageTest extends TestCase
{
    public function test_valid_response_from_dot_api(): void
    {
        // Arrange
        $player = Player::factory()->createOne();

        // Create multiple games with the same map/category to ensure total > 5 for bestModes/worseModes
        $game = Game::factory()
            ->forPlaylist(['is_ranked' => true])
            ->createOne();

        // Create 6 wins and 6 losses with the same game attributes (map, category)
        // This ensures the grouped query will have totals > 5 for both WIN and LOSS
        GamePlayer::factory()
            ->count(6)
            ->for($game)
            ->create([
                'player_id' => $player->id,
                'outcome' => Outcome::WIN,
            ]);

        GamePlayer::factory()
            ->count(6)
            ->for($game)
            ->create([
                'player_id' => $player->id,
                'outcome' => Outcome::LOSS,
            ]);

        Season::factory()->createOne([
            'key' => config('services.dotapi.competitive.key'),
        ]);

        SeasonSession::set((string) config('services.dotapi.competitive.key'));

        // Act & Assert
        Livewire::test(ModePage::class, [
            'player' => $player,
        ])
            ->assertViewHas('best')
            ->assertViewHas('worse');
    }

    public function test_valid_response_from_dot_api_as_merged_season(): void
    {
        // Arrange
        $player = Player::factory()->createOne();

        // Create multiple games with the same map/category to ensure total > 5 for bestModes/worseModes
        $game = Game::factory()
            ->forPlaylist(['is_ranked' => true])
            ->createOne();

        // Create 6 wins and 6 losses with the same game attributes (map, category)
        // This ensures the grouped query will have totals > 5 for both WIN and LOSS
        GamePlayer::factory()
            ->count(6)
            ->for($game)
            ->create([
                'player_id' => $player->id,
                'outcome' => Outcome::WIN,
            ]);

        GamePlayer::factory()
            ->count(6)
            ->for($game)
            ->create([
                'player_id' => $player->id,
                'outcome' => Outcome::LOSS,
            ]);

        SeasonSession::set(SeasonSession::$allSeasonKey);

        // Act & Assert
        Livewire::test(ModePage::class, [
            'player' => $player,
        ])
            ->assertViewHas('best')
            ->assertViewHas('worse');
    }

    public function test_ranked_map_names_share_one_win_and_loss_rate(): void
    {
        $player = Player::factory()->createOne();
        $slayer = Gamevariant::factory()->forCategory(['name' => 'Slayer'])->createOne();
        $this->addRankedResults($player, $slayer, 'Streets', 7, 1);
        $this->addRankedResults($player, $slayer, 'Streets - Ranked', 6, 6);

        SeasonSession::set(SeasonSession::$allSeasonKey);
        $page = Livewire::test(ModePage::class, ['player' => $player])
            ->assertSee('Streets Slayer')
            ->assertSee('65.00%')
            ->assertSee('35.00%');

        $wins = $page->viewData('best')->sole();
        $losses = $page->viewData('worse')->sole();
        $this->assertSame(13, $wins->total);
        $this->assertSame(7, $losses->total);
        $this->assertSame(20, $wins->summedTotal);
        $this->assertSame(20, $losses->summedTotal);
    }

    public function test_ranked_results_are_combined_before_the_cutoff_and_kept_separate_by_category(): void
    {
        $player = Player::factory()->createOne();
        $slayer = Gamevariant::factory()->forCategory(['name' => 'Slayer'])->createOne();
        $oddball = Gamevariant::factory()->forCategory(['name' => 'Oddball'])->createOne();
        $this->addRankedResults($player, $slayer, 'Streets', 4, 2);
        $this->addRankedResults($player, $slayer, 'Streets - Ranked', 4, 3);
        $this->addRankedResults($player, $oddball, 'Streets - Ranked', 2, 6);

        SeasonSession::set(SeasonSession::$allSeasonKey);
        $page = Livewire::test(ModePage::class, ['player' => $player])
            ->assertSee('Streets Slayer')
            ->assertSee('Streets Oddball');

        $best = $page->viewData('best')->sole();
        $worst = $page->viewData('worse')->sole();
        $this->assertSame('Slayer', $best->category->name);
        $this->assertSame(8, $best->total);
        $this->assertSame(13, $best->summedTotal);
        $this->assertSame('Oddball', $worst->category->name);
        $this->assertSame('Streets - Ranked', $worst->map->name);
        $this->assertSame(6, $worst->total);
        $this->assertSame(8, $worst->summedTotal);
    }

    public function test_ranked_only_map_can_be_displayed_without_a_known_category(): void
    {
        $player = Player::factory()->createOne();
        $variant = Gamevariant::factory()->createOne(['category_id' => null]);
        $this->addRankedResults($player, $variant, 'Live Fire - Ranked', 6, 0);

        SeasonSession::set(SeasonSession::$allSeasonKey);
        $page = Livewire::test(ModePage::class, ['player' => $player])
            ->assertSee('Live Fire Unknown');

        $this->assertSame('Live Fire - Ranked', $page->viewData('best')->sole()->map->name);
    }

    private function addRankedResults(Player $player, Gamevariant $variant, string $map, int $wins, int $losses): void
    {
        $games = Game::factory()
            ->forPlaylist(['is_ranked' => true])
            ->forMap(['name' => $map])
            ->for($variant)
            ->count($wins + $losses)
            ->create(['category_id' => $variant->category_id]);

        foreach ($games as $index => $game) {
            GamePlayer::factory()->for($player)->for($game)->createOne([
                'game_team_id' => null,
                'outcome' => $index < $wins ? Outcome::WIN : Outcome::LOSS,
            ]);
        }
    }
}
