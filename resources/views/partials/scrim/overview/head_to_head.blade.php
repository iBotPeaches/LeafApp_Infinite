<?php
/** @var App\Support\Scrim\ScrimSummary $summary */
[$first, $second] = $summary->sides;
$isTied = $first['wins'] === $second['wins'];
?>
<div class="columns is-vcentered has-text-centered">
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
