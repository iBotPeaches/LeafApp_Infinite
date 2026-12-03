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
        $this->seo('Map Overviews', 'Halo Infinite - Leaf Map Overviews');

        return view('pages.overviews', [
            'type' => $filterType,
        ]);
    }

    public function show(Overview $overview, string $tab = OverviewTab::OVERVIEW): View
    {
        $this->seo(
            'Map Overview: '.$overview->name,
            'Halo Infinite - Leaf Map Overview: '.$overview->name,
            $overview->image,
        );

        return view('pages.overview', [
            'overview' => $overview,
            'tab' => $tab,
        ]);
    }
}
