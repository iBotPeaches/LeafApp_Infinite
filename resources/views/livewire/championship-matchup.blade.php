<?php
/** @var App\Models\Championship $championship */
/** @var App\Models\Matchup $matchup */
/** @var App\Models\Game[] $games */
/** @var array $aggregateStats */
?>
<div>
    <h1 class="text-3xl font-semibold leading-tight mb-1 text-strong">{{ $championship->name }}</h1>
    <h2 class="text-xl leading-tight not-last:mb-6">
        {{ $matchup->bracket?->description }} Round {{ $matchup->round }}
        (<a target="_blank" href="{{ $matchup->faceitUrl }}" rel="nofollow">FaceIt</a>)
    </h2>
    @include('partials.hcs.matchup_breakdown')
</div>
