<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ListController extends Controller
{
    public function banned(): View
    {
        $this->seo('Banned Players', 'Halo Infinite - Banned Players');

        return view('pages.lists.banned');
    }
}
