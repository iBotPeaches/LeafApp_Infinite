<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div>
    @if ($summary->games->isEmpty())
        <div class="notification is-warning">
            This scrim has no games attached to it.
        </div>
    @else
        <div class="columns flex flex-wrap justify-center text-center">
            <div class="column max-md:w-1/3 max-md:flex-none">
                <p class="heading">Games</p>
                <p class="title max-md:text-2xl" style="white-space: nowrap">{{ $summary->games->count() }}</p>
            </div>
            <div class="column max-md:w-1/3 max-md:flex-none">
                <p class="heading">Time</p>
                <p class="title max-md:text-2xl" style="white-space: nowrap">{{ $summary->getDuration() }}</p>
            </div>
            <div class="column max-md:w-1/3 max-md:flex-none">
                <p class="heading">Players</p>
                <p class="title max-md:text-2xl" style="white-space: nowrap">{{ $summary->getPlayerCount() }}</p>
            </div>
            <div class="column max-md:w-1/3 max-md:flex-none">
                <p class="heading">Kills</p>
                <p class="title max-md:text-2xl" style="white-space: nowrap">{{ number_format($summary->totalKills) }}</p>
            </div>
            <div class="column max-md:w-1/3 max-md:flex-none">
                <p class="heading">Medals</p>
                <p class="title max-md:text-2xl" style="white-space: nowrap">{{ number_format($summary->totalMedals) }}</p>
            </div>
        </div>

        @if (!empty($summary->sides))
            <div class="divider">Series</div>
            @if ($summary->isHeadToHead())
                @include('partials.scrim.overview.head_to_head')
            @else
                @include('partials.scrim.overview.standings')
            @endif
        @endif

        @if (!empty($summary->awards))
            <div class="divider">Awards</div>
            @include('partials.scrim.overview.awards')
        @endif

        <div class="divider">Game Log</div>
        @include('partials.scrim.overview.game_log')
    @endif
</div>
