<?php

declare(strict_types=1);

namespace App\Observers;

use App\Jobs\PullXuid;
use App\Models\Player;
use App\Models\PlayerAlias;
use Illuminate\Support\Facades\Cache;

class PlayerObserver
{
    public function created(Player $player): void
    {
        // A gamertag that shows up as its own player is live again (reclaimed), so it is no longer anyone's alias.
        PlayerAlias::query()->where('gamertag', $player->gamertag)->delete();
    }

    public function saved(Player $player): void
    {
        $cacheKey = 'xuid-pull-'.$player->id;

        if (empty($player->xuid) && Cache::missing($cacheKey) && ! $player->is_bot) {
            PullXuid::dispatch($player);
            Cache::put($cacheKey, time(), now()->addDays(30));
        }
    }
}
