<?php

declare(strict_types=1);

namespace App\Actions\Player;

use App\Models\Player;
use App\Models\PlayerAlias;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MergePlayers
{
    /**
     * Folds $old into $new (same account, renamed) and removes $old, leaving its gamertag behind as an alias.
     * The old row is removed so a different account reclaiming the gamertag starts from a clean record.
     */
    public static function execute(Player $old, Player $new): void
    {
        if ($old->is($new)) {
            return;
        }

        DB::transaction(function () use ($old, $new) {
            self::moveOrDrop('game_players', ['game_id'], $old, $new);
            self::moveOrDrop('csrs', ['playlist_id', 'queue', 'input', 'mode', 'season_key'], $old, $new);
            self::moveOrDrop('service_records', ['mode', 'season_key'], $old, $new);
            self::moveOrDrop('playlist_analytics', ['playlist_id', 'game_id', 'key', 'place'], $old, $new);
            self::moveBans($old, $new);

            DB::table('matchup_player')->where('player_id', $old->id)->update(['player_id' => $new->id]);
            DB::table('users')->where('player_id', $old->id)->update(['player_id' => $new->id]);
            DB::table('player_aliases')->where('player_id', $old->id)->update(['player_id' => $new->id]);

            // Leaderboard rows are derived and rebuilt on the next refresh.
            DB::table('analytics')->where('player_id', $old->id)->delete();
            DB::table('medal_analytics')->where('player_id', $old->id)->delete();

            // The old row has to go first - xuid & gamertag are unique.
            $old->delete();

            PlayerAlias::query()->updateOrCreate(
                ['gamertag' => $old->gamertag],
                ['player_id' => $new->id],
            );

            $new->xuid ??= $old->xuid;
            foreach (['is_donator', 'is_cheater', 'is_botfarmer', 'is_forced_farmer', 'is_throttled', 'is_hidden'] as $flag) {
                $new->$flag = $new->$flag || $old->$flag;
            }
            $new->save();
        });
    }

    /**
     * Moves rows to the new player, dropping any that would duplicate a row the new player already has.
     *
     * @param  array<int, string>  $uniqueColumns
     */
    private static function moveOrDrop(string $table, array $uniqueColumns, Player $old, Player $new): void
    {
        $key = fn (object $row): string => collect($uniqueColumns)
            ->map(fn (string $column) => $row->$column ?? 'null')
            ->implode('|');

        $existing = DB::table($table)
            ->where('player_id', $new->id)
            ->get($uniqueColumns)
            ->mapWithKeys(fn (object $row) => [$key($row) => true]);

        DB::table($table)
            ->where('player_id', $old->id)
            ->get(['id', ...$uniqueColumns])
            ->filter(fn (object $row) => $existing->has($key($row)))
            ->pluck('id')
            ->chunk(1000)
            ->each(fn ($ids) => DB::table($table)->whereIn('id', $ids)->delete());

        DB::table($table)->where('player_id', $old->id)->update(['player_id' => $new->id]);
    }

    /**
     * Ban keys are hashed with the player id, so they are re-keyed to keep future ban checks from duplicating them.
     */
    private static function moveBans(Player $old, Player $new): void
    {
        $bans = DB::table('player_bans')->where('player_id', $old->id)->get(['id', 'message']);

        foreach ($bans as $ban) {
            $key = md5(Str::slug($ban->message).$new->id);

            if (DB::table('player_bans')->where('key', $key)->exists()) {
                DB::table('player_bans')->where('id', $ban->id)->delete();

                continue;
            }

            DB::table('player_bans')->where('id', $ban->id)->update([
                'player_id' => $new->id,
                'key' => $key,
            ]);
        }
    }
}
