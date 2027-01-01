<?php
/** @var App\Models\Game $game */
?>
@if ($games->isEmpty())
    <div class="notification is-warning">
        We are sorry. We could not automatically find the game(s) for this matchup.
    </div>
@endif
@foreach ($games as $game)
    <div class="columns">
        <div class="column md:flex md:flex-col">
            <article class="notification is-dark">
                <p class="title">
                    <a href="{{ route('game', [$game]) }}">
                        {{ $game->map->shorthand }}
                    </a>
                </p>
                <p class="subtitle">{{ $game->gamevariant?->name ?? $game->category?->name }}</p>
            </article>
        </div>
    </div>
@endforeach
