<?php
/** @var App\Models\Championship $championship */
/** @var App\Models\Matchup[]|Illuminate\Support\Collection $matchups */
?>
<div class="overflow-x-auto not-last:mb-6">
    @if ($championship->type->isFfa())
        @include('partials.hcs.bracket_table.ffa')
    @else
        @include('partials.hcs.bracket_table.4v4')
    @endif
</div>
