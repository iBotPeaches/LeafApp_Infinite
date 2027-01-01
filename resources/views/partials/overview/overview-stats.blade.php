<?php
    /** @var App\Models\OverviewStat $overviewStat */
?>
<div class="divider">Quick Peek</div>
<div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Matches</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->total_matches) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Played (hours)</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->time_played) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Players</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($overviewStat->total_players) }}</p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Unique Players</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->total_unique_players) }}
            </p>
        </div>
    </div>
</div>
<div class="divider">Overall</div>
<div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Kills</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->total_kills) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Deaths</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->total_deaths) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Assists</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($overviewStat->total_assists) }}</p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Suicides</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->total_suicides) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Total Medals</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->total_medals) }}
            </p>
        </div>
    </div>
</div>
<div class="divider">Averages</div>
<div class="grid grid-cols-1 gap-3 md:grid-flow-col md:auto-cols-fr not-last:mb-6">
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Average <abbr title="Kills / Deaths">KD</abbr></p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->average_kd, 2) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Average <abbr title="Kills + (Assists * .3) / Deaths">KDA</abbr></p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->average_kda, 2) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Average Length (mins)</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                {{ number_format($overviewStat->average_game_length, 2) }}
            </p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase">Average Accuracy</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($overviewStat->average_accuracy, 2) }}%</p>
        </div>
    </div>
    <div class="text-center">
        <div>
            <p class="mb-1 block text-xs tracking-wider uppercase"><abbr title="Did Not Finish (Quit/Crashed)">DNF</abbr> Rate</p>
            <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">{{ number_format($overviewStat->quit_rate, 2) }}%</p>
        </div>
    </div>
</div>
