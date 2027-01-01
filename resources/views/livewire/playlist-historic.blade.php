<div>
    @if ($historicRotations->isEmpty())
        <article class="message is-info">
            <div class="message-body">
                No historic rotation data is available for this playlist.
            </div>
        </article>
    @else
        @foreach ($historicRotations as $index => $entry)
            <article class="panel {{ $index === 0 ? 'is-info' : '' }}">
                <p class="panel-heading">
                    {{ $entry['date']->toFormattedDateString() }}
                    @if ($index === 0)
                        <span class="tag is-success tag-soft ml-2">Current</span>
                    @endif
                </p>
                <div class="panel-block">
                    <div class="flex flex-col gap-6 md:flex-row">
                        <div class="min-w-0 flex-1">
                            <table class="table table-striped table-narrow">
                                <thead>
                                <tr>
                                    <th>Map</th>
                                    <th>Gametype</th>
                                    <th>Weight</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($entry['rotations'] as $rotation)
                                    <tr>
                                        <td>{{ $rotation->mapName }}</td>
                                        <td>{{ $rotation->gametypeName }}</td>
                                        <td>{{ number_format($rotation->weightPercent, 2) }}%</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="shrink-0">
                            <strong>Maps</strong>
                            <table class="table table-striped table-narrow mb-3">
                                <tbody>
                                @foreach ($entry['maps'] as $name => $value)
                                    <tr>
                                        <td>{{ $name }}</td>
                                        <td>{{ number_format($value) }}%</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <strong>Gametypes</strong>
                            <table class="table table-striped table-narrow">
                                <tbody>
                                @foreach ($entry['gametypes'] as $name => $value)
                                    <tr>
                                        <td>{{ $name }}</td>
                                        <td>{{ number_format($value) }}%</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    @endif
</div>
