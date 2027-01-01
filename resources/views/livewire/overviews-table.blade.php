<?php
/** @var App\Models\Overview[]|\Illuminate\Support\Collection $overviews */
?>
<div class="mb-2">
    <h1 class="text-3xl font-semibold leading-tight mb-1 text-strong">Map Overviews</h1>
    <h2 class="text-xl leading-tight not-last:mb-6">
        An overview of a Map (versions, gametypes, players) in
        <a href="{{ route('overviews', ['filterType' => 'matchmaking']) }}">matchmaking</a> or
        <a href="{{ route('overviews', ['filterType' => 'customs']) }}">customs</a>.
    </h2>
    <div class="grid grid-cols-1 gap-6 not-last:mb-6 md:grid-cols-4">
        @foreach ($overviews as $overview)
            <div class="rounded bg-surface shadow-card">
                <a class="block [&_img]:rounded-t" href="{{ route('overview', [$overview]) }}">
                    <figure class="aspect-4/3 *:size-full">
                        <img src="{{ $overview->image }}" alt="Map image">
                    </figure>
                </a>
                <div class="p-6">
                    <p class="mb-1 text-2xl leading-tight font-semibold text-strong">
                        <a href="{{ route('overview', [$overview]) }}">
                            {{ $overview->name }}
                        </a>
                    </p>
                    <p class="leading-tight">
                        @include('partials.player.date-link', ['date' => $overview->updated_at])
                    </p>
                </div>
            </div>
        @endforeach
    </div>
    {{ $overviews->links(data: ['scrollTo' => false]) }}
</div>
