<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="table-container">
    <table class="table is-striped is-narrow is-hoverable is-fullwidth">
        <thead>
        <tr>
            <th>#</th>
            <th>Side</th>
            <th>Roster</th>
            <th><abbr title="Wins">W</abbr></th>
            <th><abbr title="Losses">L</abbr></th>
            <th><abbr title="Draws">D</abbr></th>
        </tr>
        </thead>
        <tbody>
        @foreach ($summary->sides as $side)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="white-space: nowrap">{{ $side['name'] }}</td>
                <td>@include('partials.scrim.overview.roster', ['side' => $side])</td>
                <td>{{ $side['wins'] }}</td>
                <td>{{ $side['losses'] }}</td>
                <td>{{ $side['draws'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
