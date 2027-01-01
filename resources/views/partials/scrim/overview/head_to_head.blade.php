<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
[$first, $second] = $summary->sides;
$isTied = $first['wins'] === $second['wins'];
?>
<div class="columns items-center text-center max-md:hidden">
    <div class="column">
        <p class="title is-4">
            {{ $first['name'] }}
            @if (!$isTied)
                <span class="icon text-warning"><i class="fa fa-trophy"></i></span>
            @endif
        </p>
        <p>@include('partials.scrim.overview.roster', ['side' => $first])</p>
    </div>
    <div class="column md:w-auto md:flex-none">
        <p class="heading">{{ $isTied ? 'Series Tied' : 'Final' }}</p>
        <p class="title is-1">{{ $first['wins'] }} - {{ $second['wins'] }}</p>
    </div>
    <div class="column">
        <p class="title is-4">{{ $second['name'] }}</p>
        <p>@include('partials.scrim.overview.roster', ['side' => $second])</p>
    </div>
</div>
<div class="md:hidden">
    @foreach ([$first, $second] as $side)
        <div class="box flex items-center justify-between px-4 py-3 mb-3">
            <div style="min-width: 0">
                <p class="font-semibold text-xl mb-1" style="overflow-wrap: anywhere">
                    {{ $side['name'] }}
                    @if (!$isTied && $loop->first)
                        <span class="icon is-small text-warning"><i class="fa fa-trophy"></i></span>
                    @endif
                </p>
                <div class="flex flex-wrap">
                    @include('partials.scrim.overview.roster', ['side' => $side, 'size' => 'size-6'])
                </div>
            </div>
            <p class="title is-2 ml-4 mb-0 {{ !$isTied && $loop->first ? '' : 'text-grey' }}">{{ $side['wins'] }}</p>
        </div>
    @endforeach
</div>
