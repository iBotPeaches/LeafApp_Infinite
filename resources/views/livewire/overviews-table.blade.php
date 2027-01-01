<?php
/** @var App\Models\Overview[]|\Illuminate\Support\Collection $overviews */
?>
<div class="mb-2">
    <h1 class="title">Map Overviews</h1>
    <h2 class="subtitle">
        An overview of a Map (versions, gametypes, players) in
        <a href="{{ route('overviews', ['filterType' => 'matchmaking']) }}">matchmaking</a> or
        <a href="{{ route('overviews', ['filterType' => 'customs']) }}">customs</a>.
    </h2>
    @foreach ($overviews->chunk(4) as $chunk)
        <div class="columns *:*:h-full">
            @foreach ($chunk as $overview)
                <div class="column">
                    <div class="card">
                        <a class="card-image" href="{{ route('overview', [$overview]) }}">
                            <figure class="image aspect-4/3">
                                <img src="{{ $overview->image }}" alt="Map image">
                            </figure>
                        </a>
                        <div class="card-content">
                            <div class="media">
                                <div class="media-content">
                                    <p class="title is-4">
                                        <a href="{{ route('overview', [$overview]) }}">
                                            {{ $overview->name }}
                                        </a>
                                    </p>
                                    <p class="subtitle is-6">
                                        @include('partials.player.date-link', ['date' => $overview->updated_at])
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            @if ($chunk->count() < 4)
                @for ($i = 0; $i < 4 - $chunk->count(); $i++)
                    <div class="column md:w-1/4 md:flex-none"></div>
                @endfor
            @endif
        </div>
    @endforeach
    {{ $overviews->links(data: ['scrollTo' => false]) }}
</div>
