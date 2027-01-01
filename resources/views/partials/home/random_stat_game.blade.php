<?php
/** @var App\Models\GamePlayer $gamePlayer */
/** @var App\Support\Analytics\AnalyticInterface $analyticClass */
?>
<section class="mt-3 rounded bg-surface shadow-card">
    <header class="flex shadow-header">
        <div class="flex grow items-center px-4 py-3 font-bold text-strong">
            <a href="{{ route('topTenLeaderboard', ['key' => $analytic->key]) }}">
                {{ $analyticClass->title() }}
            </a>
        </div>
    </header>
    <div class="p-6">
        <div>
            <a href="{{ route('game', [$gamePlayer->game]) }}">
                <strong>{{ $gamePlayer->game->name }}</strong>
            </a>
            <i>
                {{ $analyticClass->displayProperty($gamePlayer) }} {{ $analyticClass->unit() }} by
                @include('partials.links.player', ['player' => $gamePlayer->player])
                on
                {{ $gamePlayer->game->occurred_at->toFormattedDateString() }}
            </i>
        </div>
    </div>
</section>
