<?php
/** @var App\Models\Game $game */
?>
@if ($games->isEmpty())
    <div class="notification is-warning">
        We are sorry. We could not automatically find the game(s) for this matchup.
    </div>
@endif
@foreach ($games as $game)
    <div class="not-last:mb-6">
        <div>
            <article class="notification flow-root is-dark">
                <p class="text-3xl font-semibold leading-tight mb-1">
                    <a href="{{ route('game', [$game]) }}">
                        {{ $game->map->shorthand }}
                    </a>
                </p>
                <p class="text-xl leading-tight not-last:mb-6">{{ $game->gamevariant?->name ?? $game->category?->name }}</p>
            </article>
        </div>
    </div>
@endforeach
