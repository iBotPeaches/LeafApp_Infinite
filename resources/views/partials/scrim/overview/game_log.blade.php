<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="overflow-x-auto not-last:mb-6">
    <table class="table table-striped table-narrow">
        <thead>
        <tr>
            <th>#</th>
            <th>Map</th>
            <th class="max-md:hidden">Mode</th>
            <th>Winner</th>
            <th>Score</th>
            <th class="max-md:hidden">Top Slayer</th>
            <th class="max-md:hidden">Duration</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($summary->gameLog as $entry)
            <tr>
                <td>{{ $entry['number'] }}</td>
                <td style="white-space: normal">
                    <a href="{{ route('game', [$entry['game']]) }}">
                        {{ $entry['game']->map->shorthand }}
                    </a>
                </td>
                <td class="max-md:hidden">{{ $entry['game']->gamevariant?->name ?? $entry['game']->category?->name }}</td>
                <td style="white-space: normal; overflow-wrap: anywhere">{{ $entry['winner'] ?? '-' }}</td>
                <td style="white-space: nowrap">{{ $entry['score'] }}</td>
                <td class="max-md:hidden">
                    @if ($entry['topSlayer'])
                        @include('partials.links.player', ['player' => $entry['topSlayer']->player])
                        <span class="tag">{{ $entry['topSlayer']->kills }}</span>
                    @else
                        -
                    @endif
                </td>
                <td class="max-md:hidden">{{ $entry['game']->duration }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
