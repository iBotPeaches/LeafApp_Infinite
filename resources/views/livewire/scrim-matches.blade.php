<?php
    /** @var App\Models\Game $game */
?>
<div>
    @foreach ($games as $game)
        <div class="columns">
            <div class="column md:flex md:flex-col">
                @if ($game->is_ffa)
                    @include('partials.scrim.matches_breakdown.ffa')
                @else
                    @include('partials.scrim.matches_breakdown.team')
                @endif
            </div>
        </div>
    @endforeach
</div>
