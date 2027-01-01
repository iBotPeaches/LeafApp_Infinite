<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="columns flex flex-wrap">
    @foreach ($summary->awards as $award)
        <div class="column lg:w-1/3 lg:flex-none md:w-1/2 md:flex-none max-md:w-1/2 max-md:flex-none flex">
            <div class="box flex items-center px-4 py-4" style="width: 100%">
                <span class="icon is-large text-info mr-4 max-md:hidden" style="flex-shrink: 0">
                    <i class="fa fa-2x {{ $award['icon'] }}"></i>
                </span>
                <div style="min-width: 0">
                    <p class="heading mb-1">{{ $award['title'] }}</p>
                    <p class="font-semibold text-xl max-md:text-base" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap">
                        @include('partials.links.player', ['player' => $award['player']])
                    </p>
                    <p class="text-base max-md:text-xs">{{ $award['value'] }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
