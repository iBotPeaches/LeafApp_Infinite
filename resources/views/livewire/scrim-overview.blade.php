<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div>
    @if ($summary->games->isEmpty())
        <div class="notification is-warning">
            This scrim has no games attached to it.
        </div>
    @else
        <div class="columns is-mobile is-multiline is-centered has-text-centered">
            <div class="column is-one-third-mobile">
                <p class="heading">Games</p>
                <p class="title is-size-4-mobile" style="white-space: nowrap">{{ $summary->games->count() }}</p>
            </div>
            <div class="column is-one-third-mobile">
                <p class="heading">Time</p>
                <p class="title is-size-4-mobile" style="white-space: nowrap">{{ $summary->getDuration() }}</p>
            </div>
            <div class="column is-one-third-mobile">
                <p class="heading">Players</p>
                <p class="title is-size-4-mobile" style="white-space: nowrap">{{ $summary->getPlayerCount() }}</p>
            </div>
            <div class="column is-one-third-mobile">
                <p class="heading">Kills</p>
                <p class="title is-size-4-mobile" style="white-space: nowrap">{{ number_format($summary->totalKills) }}</p>
            </div>
            <div class="column is-one-third-mobile">
                <p class="heading">Medals</p>
                <p class="title is-size-4-mobile" style="white-space: nowrap">{{ number_format($summary->totalMedals) }}</p>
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
