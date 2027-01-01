<?php
/** @var App\Models\Analytic $record */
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
        <figure class="shrink-0">
            <p class="size-16">
                <img src="{{ $record->player->emblem_url }}" alt="{{ $record->player->gamertag }}"/>
            </p>
        </figure>
        <div class="flex-auto">
            <div>
                @include('partials.links.player', ['player' => $record->player])
                <i>{{ $analyticClass->displayProperty($record) }}</i> {{ $analyticClass->unit() }}
            </div>
        </div>
    </div>
</section>
