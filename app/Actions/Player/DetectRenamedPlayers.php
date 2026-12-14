<?php

declare(strict_types=1);

namespace App\Actions\Player;

use App\Jobs\ProcessPlayerRename;
use App\Models\Game;
use App\Models\Player;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DetectRenamedPlayers
{
    public const array FINGERPRINT = [
        'rank',
        'outcome',
        'kills',
        'deaths',
        'assists',
        'betrayals',
        'suicides',
        'medal_count',
        'damage_taken',
        'damage_dealt',
        'shots_fired',
        'shots_landed',
        'shots_missed',
    ];

    /**
     * @param  array<int, int>  $currentPlayerIds
     */
    public static function execute(Game $game, array $currentPlayerIds): void
    {
        $rows = DB::table('game_players')
            ->where('game_id', $game->id)
            ->get(['player_id', ...self::FINGERPRINT]);

        if ($rows->count() < 2) {
            return;
        }

        $rows
            ->filter(fn (object $row) => $row->shots_fired > 0 && $row->damage_dealt > 0)
            ->groupBy(fn (object $row) => collect(self::FINGERPRINT)->map(fn (string $column) => $row->$column ?? 'null')->implode('|'))
            ->each(function (Collection $group) use ($currentPlayerIds) {
                $playerIds = $group->pluck('player_id')->unique();
                $current = $playerIds->intersect($currentPlayerIds);
                $stale = $playerIds->diff($currentPlayerIds);

                // Without exactly one known-current player we cannot tell which way the rename went.
                if ($current->count() !== 1 || $stale->isEmpty()) {
                    return;
                }

                $players = Player::query()
                    ->without('rank')
                    ->whereIn('id', $playerIds)
                    ->where('is_bot', false)
                    ->get()
                    ->keyBy('id');

                $newPlayer = $players->get($current->first());
                if (! $newPlayer) {
                    return;
                }

                foreach ($stale as $oldPlayerId) {
                    $oldPlayer = $players->get($oldPlayerId);
                    if ($oldPlayer) {
                        ProcessPlayerRename::dispatch($oldPlayer, $newPlayer);
                    }
                }
            });
    }
}
