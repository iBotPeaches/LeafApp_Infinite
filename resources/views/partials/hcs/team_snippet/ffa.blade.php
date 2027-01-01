<?php
/** @var string $color */
/** @var App\Models\MatchupTeam $team */
/** @var array $aggregateStats */
?>
@foreach ($matchup->matchupTeams->sortBy('points') as $matchupTeam)
    <?php $player = $matchupTeam->getPlayer(); ?>
    <div class="rounded shadow-card bg-{{ $matchupTeam->isWinner() ? 'success' : 'dark' }}/15">
        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="shrink-0">
                    <figure class="size-8">
                        <img src="{{ $player?->emblem_url ?? asset('images/teams/8.png') }}" alt="Emblem">
                    </figure>
                </div>
                <div class="flex-auto">
                    <p class="text-base font-semibold leading-tight mb-1 text-strong">
                        @if ($player)
                            @include('partials.links.player', ['player' => $player])
                        @else
                            <span>{{ $matchupTeam->name }}</span>
                        @endif
                    </p>
                    <div class="text-base leading-tight not-last:mb-6">
                        <div class="float-right">
                            <span class="tag">@th($matchupTeam->points) place</span>
                        </div>
                        <div class="float-left">
                            @if (Arr::has($aggregateStats, $player?->id))
                                @include('partials.hcs.stat_breakdown.ffa', ['stats' => $aggregateStats[$player->id]])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
