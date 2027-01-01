<?php
/** @var App\Models\PlaylistStat|null $stat */
?>
<div class="divider">Quick Peek</div>
<div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Matches</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($stat->total_matches) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Players</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($stat->total_players) }}</p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Unique Players</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($stat->total_unique_players) }}
            </p>
        </div>
    </div>
</div>
