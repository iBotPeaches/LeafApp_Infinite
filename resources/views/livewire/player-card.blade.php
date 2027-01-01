<?php
/** @var App\Models\Player $player */
?>
<div>
    @if ($player->is_bot)
        <div class="rounded shadow-card bg-grey-light mb-2">
            <div class="p-6">
                <h1 class="text-2xl font-semibold leading-tight mb-1 text-strong">
                    <span class="tag is-dark">BOT</span>&nbsp;{{ $player->gamertag }}
                </h1>
                <h3 class="text-base leading-tight not-last:mb-6">{{ $player->service_tag }}</h3>
            </div>
        </div>
    @else
        <div class="rounded shadow-card {{ $player->is_cheater ? 'bg-danger/15' : 'bg-success/15' }} mb-2"
             style="background-image: url({{ $player->backdrop_url }}); background-repeat: no-repeat; background-position: center top;"
        >
            @if ($player->rank?->largeIcon)
                <div class="relative [&_img]:w-full [&_img]:rounded-t pt-4">
                    <figure class="aspect-square *:size-full">
                        <img src="{{ $player->rank->largeIcon }}" alt="{{ $player->gamertag }} Rank Image">
                    </figure>
                </div>
            @endif
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div class="shrink-0">
                        <figure class="size-16">
                            <img src="{{ $player->emblem_url }}" alt="{{ $player->gamertag }} Emblem">
                        </figure>
                    </div>
                    <div class="flex-auto">
                        <h1 class="text-2xl font-semibold leading-tight mb-1 text-strong">{{ $player->gamertag }}</h1>
                        <h3 class="text-base leading-tight not-last:mb-6">{{ $player->service_tag }}</h3>
                    </div>
                </div>
            </div>
        </div>
        @if ($player->rank)
            <div class="notification text-center mb-2">
                <span class="text-base font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ $player->rank->title }}
                </span>
                <div class="relative pt-4 overflow-hidden">
                    @if ($player->nextRank)
                        <p class="absolute top-0 left-1/2 -translate-x-1/2 text-[0.667rem] leading-4 font-bold text-white pt-4">{{ number_format($player->xp_towards_next_rank) }} / {{ number_format($player->xp_required_for_next_rank) }} XP to go.</p>
                    @endif
                    <progress
                        class="progress {{ $player->percentage_next_rank_color }}"
                        value="{{ $player->xp_towards_next_rank }}"
                        max="{{ $player->xp_required_for_next_rank }}">
                    </progress>
                </div>
            </div>
        @endif
    @endif
</div>
