<?php
/** @var App\Models\Game $game */
?>
@foreach ($game->teams as $team)
    <article class="message mb-3 {{ $team->color }}">
        <div class="message-body">
            <article class="flex items-start">
                <div class="shrink-0">
                    <figure class="size-8">
                        <img src="{{ $team->emblem_url }}" alt="{{ $team->name }}">
                    </figure>
                </div>
                <div class="flex-auto">
                    <div>
                        <strong>{{ $team->name }}</strong>
                        @if ($team->winning_percent)
                            <span class="tooltip-arrow {{ $team->tooltip_color }}" data-tooltip="Winning Chance">
                                <i>({{ number_format($team->winning_percent, 1) }}%)</i>
                            </span>
                        @endif
                        @if (! $game->outdated)
                            <span class="float-right tag {{ $team->color }}">{{ $team->final_score ?? '?' }}</span>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    </article>
@endforeach
