<?php
/** @var string $color */
/** @var App\Models\MatchupTeam $team */
/** @var App\Models\Matchup $matchup */
?>
<article class="message is-{{ $color }}">
    <div class="message-body">
        <strong>{{ $team->name }}</strong>
        <span class="float-right">
            <span class="tag is-{{ $color }}">
                 @if ($matchup->started_at && $matchup->ended_at)
                    {{ $team->points }}
                 @else
                    -
                 @endif
            </span>
        </span>
    </div>
</article>
@if ($team->isBye())
    <div class="message-body">
        This match was a bye. No games played.
    </div>
@endif
@foreach ($team->players as $player)
    <div class="rounded shadow-card bg-{{ $color }}/15">
        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="shrink-0">
                    <figure class="size-12">
                        <img src="{{ $player->emblem_url ?? '' }}" alt="Emblem">
                    </figure>
                </div>
                <div class="flex-auto">
                    <p class="text-2xl font-semibold leading-tight mb-1 text-strong">
                        @include('partials.links.player', ['player' => $player])
                    </p>
                    <p class="text-base leading-tight not-last:mb-6"><i>-</i></p>
                </div>
            </div>
        </div>
    </div>
@endforeach
