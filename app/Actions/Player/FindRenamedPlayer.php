<?php

declare(strict_types=1);

namespace App\Actions\Player;

use App\Models\Player;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

class FindRenamedPlayer
{
    /**
     * Searches the games of a gamertag that no longer exists for another player holding the very
     * same statline in them - which is the same person under the gamertag they renamed to.
     */
    public static function execute(Player $old): ?Player
    {
        $match = DB::table('game_players as old_row')
            ->join('game_players as new_row', function (JoinClause $join) {
                $join->on('new_row.game_id', '=', 'old_row.game_id')
                    ->on('new_row.player_id', '<>', 'old_row.player_id');

                foreach (DetectRenamedPlayers::FINGERPRINT as $column) {
                    $join->on('new_row.'.$column, '=', 'old_row.'.$column);
                }
            })
            ->join('players', 'players.id', '=', 'new_row.player_id')
            ->where('old_row.player_id', $old->id)
            // An idle player has an all-zero statline, which is not unique to anyone.
            ->where('old_row.shots_fired', '>', 0)
            ->where('old_row.damage_dealt', '>', 0)
            ->where('players.is_bot', false)
            ->groupBy('new_row.player_id')
            // Renamed more than once? The newest record shares the most games, or failing that is the latest.
            ->orderByDesc('matches')
            ->orderByDesc('new_row.player_id')
            ->first(['new_row.player_id', new Expression('COUNT(*) as matches')]);

        return $match ? Player::query()->where('id', $match->player_id)->first() : null;
    }
}
