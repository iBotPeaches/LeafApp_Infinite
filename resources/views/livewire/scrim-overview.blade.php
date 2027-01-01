<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div>
    @if ($summary->games->isEmpty())
        <div class="notification is-warning">
            This scrim has no games attached to it.
        </div>
    @else
        <div class="grid grid-cols-3 gap-6 text-center not-last:mb-6 md:grid-cols-5">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Games</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong max-md:text-2xl" style="white-space: nowrap">{{ $summary->games->count() }}</p>
            </div>
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Time</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong max-md:text-2xl" style="white-space: nowrap">{{ $summary->getDuration() }}</p>
            </div>
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Players</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong max-md:text-2xl" style="white-space: nowrap">{{ $summary->getPlayerCount() }}</p>
            </div>
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Kills</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong max-md:text-2xl" style="white-space: nowrap">{{ number_format($summary->totalKills) }}</p>
            </div>
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Medals</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong max-md:text-2xl" style="white-space: nowrap">{{ number_format($summary->totalMedals) }}</p>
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
