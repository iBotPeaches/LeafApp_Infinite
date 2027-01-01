<?php
/** @var App\Models\Analytic[] $stats */
?>
<div>
    <h1 class="text-3xl font-semibold leading-tight mb-1 text-strong">Top Ten Leaderboards</h1>
    <h2 class="text-xl leading-tight not-last:mb-6">A collection of random stats that updates once every other day.</h2>
    <div class="overflow-x-auto not-last:mb-6">
        <table class="table table-striped table-narrow">
            <thead>
                <tr>
                    <th>Stat</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($stats as $stat)
                <tr>
                    <td>
                        <a href="{{ route('topTenLeaderboard', ['key' => $stat->key]) }}">
                            {{ $stat->stat->title() }}
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $stats->links(data: ['scrollTo' => false]) }}
</div>
