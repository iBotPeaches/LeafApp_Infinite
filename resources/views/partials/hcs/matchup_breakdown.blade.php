<?php
/** @var string $color */
/** @var App\Models\Matchup $matchup */
/** @var App\Models\MatchupTeam $team */

$team1 = $matchup->winner ?? $matchup->team1;
$team2 = $matchup->loser ?? $matchup->team2;
?>
@if ($championship->type->isFfa())
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
        <div>
            <h3 class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">Game(s)</h3>
            @include('partials.hcs.game_breakdown.ffa')
        </div>
        <div>
            <h3 class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">Players</h3>
            @include('partials.hcs.team_snippet.ffa')
        </div>
    </div>
@else
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
        <div>
            @include('partials.hcs.team_snippet.4v4', [
                'color' => 'danger',
                'team' => $team1
            ])
        </div>
        <div>
            @include('partials.hcs.team_snippet.4v4', [
                'color' => $team2?->isBye() ? 'dark' : 'info',
                'team' => $team2
            ])
        </div>
    </div>
@endif
