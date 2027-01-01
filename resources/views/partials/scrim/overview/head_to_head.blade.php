<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
[$first, $second] = $summary->sides;
$isTied = $first['wins'] === $second['wins'];
?>
<div class="flex items-center gap-6 text-center not-last:mb-6 max-md:hidden">
    <div class="flex-1">
        <p class="text-2xl font-semibold leading-tight not-last:mb-6 text-strong">
            {{ $first['name'] }}
            @if (!$isTied)
                <span class="inline-flex size-6 items-center justify-center text-warning"><i class="fa fa-trophy"></i></span>
            @endif
        </p>
        <p>@include('partials.scrim.overview.roster', ['side' => $first])</p>
    </div>
    <div class="shrink-0">
        <p class="mb-1 block text-xs tracking-wider uppercase">{{ $isTied ? 'Series Tied' : 'Final' }}</p>
        <p class="text-5xl font-semibold leading-tight not-last:mb-6 text-strong">{{ $first['wins'] }} - {{ $second['wins'] }}</p>
    </div>
    <div class="flex-1">
        <p class="text-2xl font-semibold leading-tight not-last:mb-6 text-strong">{{ $second['name'] }}</p>
        <p>@include('partials.scrim.overview.roster', ['side' => $second])</p>
    </div>
</div>
<div class="md:hidden">
    @foreach ([$first, $second] as $side)
        <div class="rounded-lg bg-surface p-5 shadow-card flex items-center justify-between px-4 py-3 mb-3">
            <div style="min-width: 0">
                <p class="font-semibold text-xl mb-1" style="overflow-wrap: anywhere">
                    {{ $side['name'] }}
                    @if (!$isTied && $loop->first)
                        <span class="inline-flex size-4 items-center justify-center text-warning"><i class="fa fa-trophy"></i></span>
                    @endif
                </p>
                <div class="flex flex-wrap">
                    @include('partials.scrim.overview.roster', ['side' => $side, 'size' => 'size-6'])
                </div>
            </div>
            <p class="text-4xl font-semibold leading-tight ml-4 mb-0 {{ !$isTied && $loop->first ? '' : 'text-grey' }}">{{ $side['wins'] }}</p>
        </div>
    @endforeach
</div>
