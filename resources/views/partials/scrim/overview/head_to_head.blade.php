<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
[$first, $second] = $summary->sides;
$isTied = $first['wins'] === $second['wins'];
?>
<div class="columns is-vcentered has-text-centered is-hidden-mobile">
    <div class="column">
        <p class="title is-4">
            {{ $first['name'] }}
            @if (!$isTied)
                <span class="icon has-text-warning"><i class="fa fa-trophy"></i></span>
            @endif
        </p>
        <p>@include('partials.scrim.overview.roster', ['side' => $first])</p>
    </div>
    <div class="column is-narrow">
        <p class="heading">{{ $isTied ? 'Series Tied' : 'Final' }}</p>
        <p class="title is-1">{{ $first['wins'] }} - {{ $second['wins'] }}</p>
    </div>
    <div class="column">
        <p class="title is-4">{{ $second['name'] }}</p>
        <p>@include('partials.scrim.overview.roster', ['side' => $second])</p>
    </div>
</div>
<div class="is-hidden-tablet">
    @foreach ([$first, $second] as $side)
        <div class="box is-flex is-align-items-center is-justify-content-space-between px-4 py-3 mb-3">
            <div style="min-width: 0">
                <p class="has-text-weight-semibold is-size-5 mb-1" style="overflow-wrap: anywhere">
                    {{ $side['name'] }}
                    @if (!$isTied && $loop->first)
                        <span class="icon is-small has-text-warning"><i class="fa fa-trophy"></i></span>
                    @endif
                </p>
                <div class="is-flex is-flex-wrap-wrap">
                    @include('partials.scrim.overview.roster', ['side' => $side, 'size' => 'is-24x24'])
                </div>
            </div>
            <p class="title is-2 ml-4 mb-0 {{ !$isTied && $loop->first ? '' : 'has-text-grey' }}">{{ $side['wins'] }}</p>
        </div>
    @endforeach
</div>
