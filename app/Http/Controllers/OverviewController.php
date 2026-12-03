<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OverviewTab;
use App\Enums\OverviewType;
use App\Models\Overview;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function list(string $filterType = OverviewType::MATCHMAKING): View
    {
        $this->seo(
            'Map Overviews',
            'Halo Infinite map overviews. Win rates, kills, game lengths and mode breakdowns for every map.',
            canonical: $filterType === OverviewType::MATCHMAKING ? route('overviews') : null,
        );

        return view('pages.overviews', [
            'type' => $filterType,
        ]);
    }

    public function show(Overview $overview, string $tab = OverviewTab::OVERVIEW): View
    {
        $this->seo(
            'Map Overview: '.$overview->name,
            $overview->name.' Halo Infinite map overview. Win rates, kills, game lengths and stats by mode.',
            $overview->image,
            largeImage: true,
            canonical: $tab === OverviewTab::OVERVIEW ? route('overview', $overview) : null,
        );
        $this->breadcrumbs([
            'Map Overviews' => route('overviews'),
            $overview->name => route('overview', $overview),
        ]);

        return view('pages.overview', [
            'overview' => $overview,
            'tab' => $tab,
        ]);
    }
}
