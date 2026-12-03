<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class RankController extends Controller
{
    public function __invoke(): View
    {
        $this->seo('Ranks', 'Every Halo Infinite career rank and the XP needed to reach it. Sign in to track your own progress.');

        return view('pages.ranks');
    }
}
