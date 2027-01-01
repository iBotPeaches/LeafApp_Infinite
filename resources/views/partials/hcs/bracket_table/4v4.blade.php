<?php
/** @var App\Models\Matchup[]|Illuminate\Support\Collection $matchups */
?>
<table class="table table-striped table-narrow">
    <thead>
    <tr>
        <th>Team 1</th>
        <th>Team 2</th>
        <th>Winner</th>
        <th>Score</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($matchups as $matchup)
        <tr class="{{ $matchup->isCancelled() ? 'bg-danger/15' : null }}">
            <td style="opacity: {{ $matchup->team1?->id === $matchup->loser?->id ? '40%' : '100%' }}">
                <article class="flex items-start gap-4">
                    <figure class="shrink-0">
                        <p class="size-8">
                            <img class="rounded-full" src="{{ $matchup->team1?->avatar }}" alt="{{ $matchup->team1?->name }} "/>
                        </p>
                    </figure>
                    <div class="flex-auto">
                        <div style="white-space: nowrap;">
                            <a href="{{ route('matchup', [$championship, $matchup]) }}">
                                {{ $matchup->team1?->name }}
                            </a>
                        </div>
                    </div>
                </article>
            </td>
            <td style="opacity: {{ $matchup->team2?->id === $matchup->loser?->id ? '40%' : '100%' }}">
                <article class="flex items-start gap-4">
                    <figure class="shrink-0">
                        <p class="size-8">
                            <img class="rounded-full" src="{{ $matchup->team2?->avatar }}" alt="{{ $matchup->team2?->name }} "/>
                        </p>
                    </figure>
                    <div class="flex-auto">
                        <div style="white-space: nowrap;">
                            <a href="{{ route('matchup', [$championship, $matchup]) }}">
                                {{ $matchup->team2?->name }}
                            </a>
                        </div>
                    </div>
                </article>
            </td>
            <td>
                @if ($matchup->winner)
                    <article class="flex items-start gap-4">
                        <figure class="shrink-0">
                            <p class="size-8">
                                <img class="rounded-full" src="{{ $matchup->winner?->avatar }}" alt="{{ $matchup->winner?->name }} "/>
                            </p>
                        </figure>
                        <div class="flex-auto">
                            <div style="white-space: nowrap;">
                                <a href="{{ route('matchup', [$championship, $matchup]) }}">
                                    {{ $matchup->winner?->name }}
                                </a>
                            </div>
                        </div>
                    </article>
                @else
                    -
                @endif
            </td>
            <td>
                @if ($matchup->loser?->isBye())
                    <i>bye</i>
                @else
                    @if ($matchup->winner)
                        {{ $matchup->score }}
                    @else
                        @if ($matchup->isCancelled())
                            <i>canceled</i>
                        @else
                            -
                        @endif
                    @endif
                @endif
            </td>
            <td>
                @if ($matchup->started_at && $matchup->ended_at)
                    <span
                        class="tooltip-arrow"
                        data-tooltip="Length: {{ $matchup->length }}"
                    >
                        @include('partials.player.date-link', ['date' => $matchup->ended_at])
                    </span>
                @else
                    <i>TBD/TBA</i>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
