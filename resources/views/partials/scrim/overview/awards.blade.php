<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
?>
<div class="columns is-mobile is-multiline">
    @foreach ($summary->awards as $award)
        <div class="column is-one-third-desktop is-half-tablet is-half-mobile is-flex">
            <div class="box is-flex is-align-items-center px-4 py-4" style="width: 100%">
                <span class="icon is-large has-text-info mr-4 is-hidden-mobile" style="flex-shrink: 0">
                    <i class="fa fa-2x {{ $award['icon'] }}"></i>
                </span>
                <div style="min-width: 0">
                    <p class="heading mb-1">{{ $award['title'] }}</p>
                    <p class="has-text-weight-semibold is-size-5 is-size-6-mobile" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap">
                        @include('partials.links.player', ['player' => $award['player']])
                    </p>
                    <p class="is-size-6 is-size-7-mobile">{{ $award['value'] }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>
