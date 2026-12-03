<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ListController extends Controller
{
    public function banned(): View
    {
        $this->seo('Banned Players', 'Halo Infinite players with active bans, as tracked by Leaf.');

        return view('pages.lists.banned');
    }
}
