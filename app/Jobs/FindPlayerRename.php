<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Player\FindRenamedPlayer;
use App\Enums\QueueName;
use App\Models\Player;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FindPlayerRename implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Player $player)
    {
        $this->onQueue(QueueName::XUID);
    }

    public function uniqueId(): string
    {
        return (string) $this->player->id;
    }

    public function handle(): void
    {
        $newPlayer = FindRenamedPlayer::execute($this->player);

        if ($newPlayer) {
            ProcessPlayerRename::dispatch($this->player, $newPlayer);
        }
    }
}
