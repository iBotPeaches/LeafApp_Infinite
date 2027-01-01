<?php
/** @var App\Models\Game $game */
/** @var App\Models\GamePlayer $winningPlayer */
$winningPlayer = $game->players->sortBy('rank')->first();
?>
<article class="notification is-dark">
    <p class="heading">
        Game {{ $loop->iteration }}
        <span class="float-right">{{ $game->duration }}</span>
    </p>
    <p class="title">
        <a href="{{ route('game', [$game]) }}">
            {{ $game->map->shorthand }}
        </a>
        @if ($winningPlayer)
            <span class="float-right">
                <span class="tag is-light">{{ $winningPlayer->kills }}</span>
            </span>
        @endif
    </p>
    <p class="subtitle">
        {{ $game->gamevariant?->name ?? $game->category?->name }}
        @if ($winningPlayer)
            <span class="float-right">
                @include('partials.scrim.emblem', ['player' => $winningPlayer->player, 'team' => null])
            </span>
        @endif
    </p>
</article>
