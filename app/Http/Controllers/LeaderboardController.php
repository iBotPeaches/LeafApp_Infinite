<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\AnalyticKey;
use App\Models\Analytic;
use App\Models\Medal;
use App\Support\Schedule\ScheduleTimer;
use App\Support\Schedule\ScheduleTimerInterface;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function medalList(): View
    {
        $this->seo('Medal Leaderboards', 'Halo Infinite medal leaderboards. See who has earned the most of every medal.');

        return view('pages.medal-leaderboards');
    }

    public function topTenList(): View
    {
        $this->seo('Top Ten Leaderboards', 'Halo Infinite top ten leaderboards for kills, K/D, accuracy, wins and more.');

        return view('pages.topten-leaderboards');
    }

    public function medal(Medal $medal): View
    {
        $this->seo(
            $medal->name.' Leaderboards',
            'Halo Infinite '.$medal->name.' medal leaderboard. Players with the most '.$medal->name.' medals.',
            $medal->image,
        );
        $this->breadcrumbs([
            'Medal Leaderboards' => route('medalLeaderboards'),
            $medal->name => route('medalLeaderboard', $medal),
        ]);

        /** @var ScheduleTimer $timer */
        $timer = resolve(ScheduleTimerInterface::class);

        return view('pages.medal-leaderboard', [
            'medal' => $medal,
            'nextDate' => $timer->medalRefreshDate,
        ]);
    }

    public function topTen(AnalyticKey $key): View
    {
        $analyticClass = Analytic::getStatFromEnum($key);

        $this->seo(
            $analyticClass->title().' Top Ten Leaderboards',
            'Halo Infinite top ten leaderboard for '.$analyticClass->title().'.',
        );
        $this->breadcrumbs([
            'Top Ten Leaderboards' => route('topTenLeaderboards'),
            $analyticClass->title() => route('topTenLeaderboard', $key),
        ]);

        return view('pages.topten-leaderboard', [
            'analyticClass' => $analyticClass,
        ]);
    }
}
