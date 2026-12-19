<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="table-container">
    <table class="table is-striped is-narrow is-hoverable is-fullwidth">
        <thead>
        <tr>
            <th>#</th>
            <th>Side</th>
            <th><abbr title="Wins">W</abbr></th>
            <th><abbr title="Losses">L</abbr></th>
            <th class="is-hidden-mobile"><abbr title="Draws">D</abbr></th>
        </tr>
        </thead>
        <tbody>
        @foreach ($summary->sides as $side)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="width: 100%; white-space: normal">
                    <p class="has-text-weight-semibold">{{ $side['name'] }}</p>
                    <div class="is-flex is-flex-wrap-wrap">
                        @include('partials.scrim.overview.roster', ['side' => $side, 'size' => null])
                    </div>
                </td>
                <td>{{ $side['wins'] }}</td>
                <td>{{ $side['losses'] }}</td>
                <td class="is-hidden-mobile">{{ $side['draws'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
