<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Player\MergePlayers;
use App\Enums\QueueName;
use App\Models\Player;
use App\Services\DotApi\InfiniteInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessPlayerRename implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [60, 300];

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public Player $oldPlayer,
        public Player $newPlayer,
    ) {
        $this->onQueue(QueueName::XUID);
    }

    public function uniqueId(): string
    {
        return (string) $this->oldPlayer->id;
    }

    public function handle(): void
    {
        $old = $this->oldPlayer;
        $new = $this->newPlayer;

        if ($old->is($new) || $old->is_bot || $new->is_bot) {
            return;
        }

        // Two known & different XUIDs are two different accounts, regardless of what the stats look like.
        if ($old->xuid && $new->xuid && $old->xuid !== $new->xuid) {
            return;
        }

        // A renamed account leaves its old gamertag dead. If it still resolves, someone owns it
        // (possibly a new owner who reclaimed it), so that record must be left alone.
        /** @var InfiniteInterface $client */
        $client = resolve(InfiniteInterface::class);
        if ($client->gamertagExists($old->gamertag)) {
            return;
        }

        MergePlayers::execute($old, $new);
    }
}
