<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="overflow-x-auto not-last:mb-6">
    <table class="table table-striped table-narrow">
        <thead>
        <tr>
            <th>#</th>
            <th>Side</th>
            <th><abbr title="Wins">W</abbr></th>
            <th><abbr title="Losses">L</abbr></th>
            <th class="max-md:hidden"><abbr title="Draws">D</abbr></th>
        </tr>
        </thead>
        <tbody>
        @foreach ($summary->sides as $side)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="width: 100%; white-space: normal">
                    <p class="font-semibold">{{ $side['name'] }}</p>
                    <div class="flex flex-wrap">
                        @include('partials.scrim.overview.roster', ['side' => $side, 'size' => null])
                    </div>
                </td>
                <td>{{ $side['wins'] }}</td>
                <td>{{ $side['losses'] }}</td>
                <td class="max-md:hidden">{{ $side['draws'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
