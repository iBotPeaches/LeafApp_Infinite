<?php
/** @var App\Models\Scrim[] $scrims */
?>
<div>
    <div class="overflow-x-auto not-last:mb-6">
        <table class="table table-striped table-narrow">
            <thead>
            <tr>
                <th>Scrim</th>
                <th>Games</th>
                <th>Created By</th>
                <th>Date</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($scrims as $scrim)
                <tr>
                    <td>
                        <a href="{{ route('scrim', [$scrim]) }}">
                            Scrim {{ $scrim->id }}
                        </a>
                        @if (!$scrim->is_complete)
                            <span class="tag is-info tag-soft">Processing</span>
                        @endif
                    </td>
                    <td>{{ $scrim->games_count }}</td>
                    <td>
                        @if ($scrim->user->player)
                            @include('partials.links.player', ['player' => $scrim->user->player])
                        @else
                            <i>a gamer</i>
                        @endif
                    </td>
                    <td>{{ $scrim->created_at->toFormattedDateString() }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $scrims->links(data: ['scrollTo' => false]) }}
</div>
