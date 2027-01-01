<?php
    /** @var App\Models\Game $game */
?>
<article class="notification flow-root {{ $game->winner?->color }}">
    <p class="mb-1 block text-xs tracking-wider uppercase">
        Game {{ $loop->iteration }}
        <span class="float-right">{{ $game->duration }}</span>
    </p>
    <p class="text-3xl font-semibold leading-tight mb-1">
        <a href="{{ route('game', [$game]) }}">
            {{ $game->map->shorthand }}
        </a>
        <span class="float-right">
            <span class="tag is-dark">{{ $game->score }}</span>
        </span>
    </p>
    <p class="text-xl leading-tight not-last:mb-6">
        {{ $game->gamevariant?->name ?? $game->category->name }}
        @if ($game->winner)
            <span class="float-right">
                @foreach ($game->winner->players as $player)
                    @include('partials.scrim.emblem', ['player' => $player->player, 'team' => $game->winner])
                @endforeach
            </span>
        @endif
    </p>
</article>
