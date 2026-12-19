<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div>
    @if ($summary->games->isEmpty())
        <div class="notification is-warning">
            This scrim has no games attached to it.
        </div>
    @else
        <div class="level">
            <div class="level-item has-text-centered">
                <div>
                    <p class="heading">Games</p>
                    <p class="title">{{ $summary->games->count() }}</p>
                </div>
            </div>
            <div class="level-item has-text-centered">
                <div>
                    <p class="heading">Time Played</p>
                    <p class="title">{{ $summary->getDuration() }}</p>
                </div>
            </div>
            <div class="level-item has-text-centered">
                <div>
                    <p class="heading">Players</p>
                    <p class="title">{{ $summary->getPlayerCount() }}</p>
                </div>
            </div>
            <div class="level-item has-text-centered">
                <div>
                    <p class="heading">Total Kills</p>
                    <p class="title">{{ number_format($summary->totalKills) }}</p>
                </div>
            </div>
            <div class="level-item has-text-centered">
                <div>
                    <p class="heading">Total Medals</p>
                    <p class="title">{{ number_format($summary->totalMedals) }}</p>
                </div>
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
