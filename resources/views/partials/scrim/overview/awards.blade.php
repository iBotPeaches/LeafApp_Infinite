<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="grid grid-cols-2 gap-6 not-last:mb-6 lg:grid-cols-3">
    @foreach ($summary->awards as $award)
        <div class="flex min-w-0">
            <div class="flex w-full items-center rounded-lg bg-surface p-4 shadow-card">
                <span class="mr-4 inline-flex size-12 shrink-0 items-center justify-center text-info max-md:hidden">
                    <i class="fa fa-2x {{ $award['icon'] }}"></i>
                </span>
                <div class="min-w-0">
                    <p class="mb-1 block text-xs tracking-wider uppercase">{{ $award['title'] }}</p>
                    <p class="truncate text-xl font-semibold max-md:text-base">
                        @include('partials.links.player', ['player' => $award['player']])
                    </p>
                    <p class="text-base max-md:text-xs">{{ $award['value'] }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
