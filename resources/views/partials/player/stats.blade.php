<?php
/** @var App\Models\ServiceRecord $serviceRecord */
/** @var App\Models\Player $player */
?>
<div>
    <div class="divider">Quick Peek</div>
    <div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase"><abbr title="Total Kills / Total Deaths">KD</abbr></p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 {{ $serviceRecord->kd_color }}">
                    {{ number_format($serviceRecord->kd, 2) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase"><abbr title="(Kills + (Assists * .3) - Deaths) / Games">KDA</abbr></p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 {{ $serviceRecord->kda_color }}">
                    {{ number_format($serviceRecord->kda, 2) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Total Matches</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($serviceRecord->total_matches) }}</p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Win Percent</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 {{ $serviceRecord->win_percent_color }}">
                    {{ number_format($serviceRecord->win_percent, 2) }}%
                </p>
            </div>
        </div>
    </div>
    <div class="divider">Overall</div>
    <div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Kills</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->kills) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Deaths</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->deaths) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Assists</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->assists) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Medal Count</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->medal_count) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Accuracy</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-{{ $serviceRecord->accuracy_color }}">
                    {{ number_format($serviceRecord->accuracy, 2) }}%
                </p>
            </div>
        </div>
    </div>
    <div class="divider">Types of Kills</div>
    <div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Melee</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->kills_melee) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Grenades</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->kills_grenade) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Headshots</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->kills_headshot) }}
                </p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Power</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                    {{ number_format($serviceRecord->kills_power) }}
                </p>
            </div>
        </div>
    </div>
    <div class="divider">Other</div>
    <div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">XP</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($player->xp) }}</p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Time Played (hours)</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($serviceRecord->time_played, 2) }}</p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Avg Score</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($serviceRecord->average_score, 2) }}</p>
            </div>
        </div>
        <div class="text-center">
            <div>
                <p class="mb-1 block text-xs tracking-wider uppercase">Total Score</p>
                <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($serviceRecord->total_score) }}</p>
            </div>
        </div>
    </div>
</div>
