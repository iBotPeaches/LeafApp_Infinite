<?php

namespace App\Http\Controllers;

use Laravel\Head\Facades\Head;
use Laravel\Head\Facades\Schema;

abstract class Controller
{
    protected function seo(string $title, string $description, ?string $image = null): void
    {
        $page = Schema::webPage()->name($title)->description($description);

        Head::title($title)->description($description)->og(title: $title)->twitter(title: $title);

        if ($image) {
            Head::ogImage($image);
            $page->set('image', $image);
        }

        Head::schema($page);
    }
}
