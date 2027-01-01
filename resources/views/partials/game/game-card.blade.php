<?php
/** @var App\Models\Game $game */
?>
<div class="rounded bg-surface shadow-card mb-3">
    <div class="relative [&_img]:w-full [&_img]:rounded-t">
        @if ($game->season_number)
            <div class="absolute top-2 right-0 z-2 bg-primary px-2 text-xs text-white">
                <span
                    class="tooltip-success tooltip-arrow tooltip-bottom"
                    data-tooltip="{{ __('seasons.' . $game->season_number) }}"
                >
                    Season {{ $game->season_number }}
                </span>
            </div>
        @endif
        <figure>
            <img src="{{ $game->map->image }}" alt="{{ $game->map->name }}">
        </figure>
    </div>
    <div class="p-6">
        <div class="flex items-start gap-4">
            <div class="flex-auto">
                <h1 class="text-2xl font-semibold leading-tight mb-1 text-strong">{{ $game->map->shorthand }}</h1>
                <h2 class="text-base leading-tight not-last:mb-6">
                    <span class="tooltip-arrow" data-tooltip="Base Mode: {{ $game->gamevariant?->category?->name ?? 'Unknown Gametype' }}">
                        {{ $game->gamevariant?->name ?? $game->category?->name }}
                    </span>
                    @if ($game->playlist)
                        - {{ $game->playlist->name }}
                        @if ($game->playlist->is_ranked)
                            @include('partials.game.playlist_type', ['playlist' => $game->playlist])
                        @endif
                    @else
                        - <i>Custom Game</i>
                    @endif
                    <br /><br />
                    @if ($game->duration_seconds)
                        <span class="tag is-dark">{{ $game->duration }}</span>
                    @endif
                </h2>
            </div>
        </div>
        <div>
            <time class="text-xs local-date" datetime="{{ $game->occurred_at->toIso8601ZuluString() }}">
                {{ $game->occurred_at->toDayDateTimeString() }} (UTC)
            </time>
        </div>
    </div>
</div>
