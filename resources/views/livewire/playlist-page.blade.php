<?php
    /** @var App\Models\Playlist $playlist */
    /** @var App\Support\Rotations\RotationResult[] $rotations */
?>
<div>
    @include('partials.playlist.inactive-disclaimer')
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
        <div>
            <table class="table table-striped table-narrow">
                <thead>
                <tr>
                    <th>Map</th>
                    <th>Gametype</th>
                    <th>Weight</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($rotations as $rotation)
                    <tr>
                        <td>{{ $rotation->mapName }}</td>
                        <td>{{ $rotation->gametypeName }}</td>
                        <td>{{ number_format($rotation->weightPercent, 2) }}%</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <article class="panel is-info">
                <p class="panel-heading">
                    Map Breakdown
                </p>
                <p class="panel-block">
                    @include('partials.playlist.mode-breakdown', ['items' => $maps, 'title' => 'Maps', 'diffs' => $mapDiffs])
                </p>
            </article>
            <article class="panel is-info">
                <p class="panel-heading">
                    Gametype Breakdown
                </p>
                <p class="panel-block">
                    @include('partials.playlist.mode-breakdown', ['items' => $gametypes, 'title' => 'Gametypes', 'diffs' => $gametypeDiffs])
                </p>
            </article>
            @include('partials.leaderboard.common.next_refresh')

        </div>
    </div>
</div>
