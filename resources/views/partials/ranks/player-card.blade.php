<?php
/** @var App\Models\Player $player */
?>
<div class="rounded bg-surface shadow-card mb-2">
    <div class="p-6">
        <h1 class="text-2xl font-semibold leading-tight mb-1 text-strong">
            {{ $player->gamertag }}
        </h1>
        <h2 class="text-base leading-tight not-last:mb-6">
            Xp {{ number_format($player->xp) }}
        </h2>
        <div class="relative overflow-hidden">
            <p class="absolute top-0 left-1/2 -translate-x-1/2 text-[0.667rem] leading-4 font-bold text-white">
                {{ $player->percent_progress_to_hero }}% towards Hero Rank.
            </p>
            <progress
                class="progress"
                value="{{ $player->xp }}"
                max="9319350">
            </progress>
        </div>
    </div>
</div>
