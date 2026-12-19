<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="table-container">
    <table class="table is-striped is-narrow is-hoverable is-fullwidth">
        <thead>
        <tr>
            <th>#</th>
            <th>Map</th>
            <th>Mode</th>
            <th>Winner</th>
            <th>Score</th>
            <th>Top Slayer</th>
            <th>Duration</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($summary->gameLog as $entry)
            <tr>
                <td>{{ $entry['number'] }}</td>
                <td>
                    <a href="{{ route('game', [$entry['game']]) }}">
                        {{ $entry['game']->map->shorthand }}
                    </a>
                </td>
                <td>{{ $entry['game']->gamevariant?->name ?? $entry['game']->category?->name }}</td>
                <td>{{ $entry['winner'] ?? '-' }}</td>
                <td>{{ $entry['score'] }}</td>
                <td>
                    @if ($entry['topSlayer'])
                        @include('partials.links.player', ['player' => $entry['topSlayer']->player])
                        <span class="tag is-light">{{ $entry['topSlayer']->kills }}</span>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $entry['game']->duration }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
