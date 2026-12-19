<?php
    /** @var App\Models\Game $game */
?>
<article class="tile is-child notification {{ $game->winner?->color }}">
    <p class="heading">
        Game {{ $loop->iteration }}
        <span class="is-pulled-right">{{ $game->duration }}</span>
    </p>
    <p class="title">
        <a href="{{ route('game', [$game]) }}">
            {{ $game->map->shorthand }}
        </a>
        <span class="is-pulled-right">
            <span class="tag is-dark">{{ $game->score }}</span>
        </span>
    </p>
    <p class="subtitle">
        {{ $game->gamevariant?->name ?? $game->category->name }}
        @if ($game->winner)
            <span class="is-pulled-right">
                @foreach ($game->winner->players as $player)
                    @include('partials.scrim.emblem', ['player' => $player->player, 'team' => $game->winner])
                @endforeach
            </span>
        @endif
    </p>
</article>
