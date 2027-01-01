<?php
/** @var App\Models\Game $game */
/** @var App\Models\GamePlayer $winningPlayer */
$winningPlayer = $game->players->sortBy('rank')->first();
?>
<article class="notification flow-root is-dark">
    <p class="mb-1 block text-xs tracking-wider uppercase">
        Game {{ $loop->iteration }}
        <span class="float-right">{{ $game->duration }}</span>
    </p>
    <p class="text-3xl font-semibold leading-tight mb-1">
        <a href="{{ route('game', [$game]) }}">
            {{ $game->map->shorthand }}
        </a>
        @if ($winningPlayer)
            <span class="float-right">
                <span class="tag">{{ $winningPlayer->kills }}</span>
            </span>
        @endif
    </p>
    <p class="text-xl leading-tight not-last:mb-6">
        {{ $game->gamevariant?->name ?? $game->category?->name }}
        @if ($winningPlayer)
            <span class="float-right">
                @include('partials.scrim.emblem', ['player' => $winningPlayer->player, 'team' => null])
            </span>
        @endif
    </p>
</article>
