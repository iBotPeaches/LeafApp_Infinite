<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Player\DetectRenamedPlayers;
use App\Jobs\ProcessPlayerRename;
use App\Models\Player;
use Illuminate\Console\Command;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class FindRenamedPlayers extends Command
{
    protected $signature = 'app:find-renamed-players
        {--from=0 : Game id to start scanning from}
        {--chunk=5000 : Amount of games scanned per query}
        {--merge : Queue each pair to be verified against the API and merged}';

    protected $description = 'Scans existing games for two gamertags sharing a statline (a renamed player).';

    public function handle(): int
    {
        $from = (int) $this->option('from');
        $chunk = max(1, (int) $this->option('chunk'));
        $maxGameId = (int) DB::table('games')->max('id');

        /** @var array<string, array{0: int, 1: int}> $pairs */
        $pairs = [];

        for ($start = $from; $start <= $maxGameId; $start += $chunk) {
            $rows = DB::table('game_players')
                ->select([
                    new Expression('MIN(player_id) as old_id'),
                    new Expression('MAX(player_id) as new_id'),
                ])
                ->whereBetween('game_id', [$start, $start + $chunk - 1])
                ->where('shots_fired', '>', 0)
                ->where('damage_dealt', '>', 0)
                ->groupBy('game_id', ...DetectRenamedPlayers::FINGERPRINT)
                // Three or more is a chain of renames we cannot order - it resolves pair by pair on later runs.
                ->havingRaw('COUNT(DISTINCT player_id) = 2')
                ->get();

            foreach ($rows as $row) {
                $pairs[$row->old_id.'-'.$row->new_id] = [(int) $row->old_id, (int) $row->new_id];
            }
        }

        $found = 0;
        foreach ($pairs as [$oldId, $newId]) {
            $players = Player::query()->without('rank')->whereIn('id', [$oldId, $newId])->get()->keyBy('id');

            // The gamertag we have known the longest is the one the player renamed away from.
            /** @var Player|null $old */
            $old = $players->get($oldId);
            /** @var Player|null $new */
            $new = $players->get($newId);

            if (! $old || ! $new || $old->is_bot || $new->is_bot) {
                continue;
            }

            if ($old->xuid && $new->xuid && $old->xuid !== $new->xuid) {
                continue;
            }

            $found++;
            $this->line("{$old->gamertag} -> {$new->gamertag}");

            if ($this->option('merge')) {
                ProcessPlayerRename::dispatch($old, $new);
            }
        }

        $this->info($this->option('merge')
            ? "Queued {$found} pair(s) to be verified and merged."
            : "Found {$found} pair(s). Re-run with --merge to verify and merge them.");

        return self::SUCCESS;
    }
}
