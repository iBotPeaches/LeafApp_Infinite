<?php

namespace App\Http\Controllers;

use Laravel\Head\Enums\OgType;
use Laravel\Head\Enums\TwitterCard;
use Laravel\Head\Facades\Head;
use Laravel\Head\Facades\Schema;

abstract class Controller
{
    protected function seo(
        string $title,
        string $description,
        ?string $image = null,
        bool $largeImage = false,
        ?string $canonical = null,
        OgType $type = OgType::Website,
    ): void {
        $page = Schema::webPage()
            ->name($title)
            ->description($description)
            ->url($canonical ?? request()->url());

        Head::title($title)
            ->description($description)
            ->og(type: $type, title: $title)
            ->twitter(card: $largeImage ? TwitterCard::SummaryWithLargeImage : TwitterCard::Summary, title: $title);

        if ($canonical) {
            Head::canonical($canonical);
        }

        if ($image) {
            Head::ogImage(url($image));
            $page->set('image', url($image));
        }

        Head::schema($page);
    }

    /**
     * @param  array<string, string>  $items
     */
    protected function breadcrumbs(array $items): void
    {
        Head::schema(Schema::breadcrumbs()->items(['Home' => route('home')] + $items));
    }
}
