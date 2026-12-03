<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ScrimTab;
use App\Jobs\ExportScrimPlayers;
use App\Models\Scrim;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScrimController extends Controller
{
    public function index(): View
    {
        $this->seo('Scrims', 'Halo Infinite scrims tracked on Leaf. Combined stats across a series of custom games.');

        return view('pages.scrims');
    }

    public function show(Request $request, Scrim $scrim, string $scrimType = ScrimTab::OVERVIEW): View
    {
        $this->seo(
            'Scrim #'.$scrim->id,
            'Halo Infinite scrim #'.$scrim->id.' on Leaf: combined player stats and match results across the series.',
            canonical: $scrimType === ScrimTab::OVERVIEW ? route('scrim', $scrim) : null,
        );
        $this->breadcrumbs([
            'Scrims' => route('scrims'),
            'Scrim #'.$scrim->id => route('scrim', $scrim),
        ]);

        return view('pages.scrim', [
            'scrim' => $scrim,
            'user' => $request->user(),
            'type' => $scrimType,
        ]);
    }

    public function csvPlayers(Request $request, Scrim $scrim): StreamedResponse
    {
        /** @var array $data */
        $data = ExportScrimPlayers::dispatchSync($scrim);
        $writer = Writer::createFromString();
        $writer->insertOne(ExportScrimPlayers::$header);
        $writer->insertAll($data);

        $title = Str::slug('Scrim-'.$scrim->id.'-Infinite-').'.csv';

        return response()->streamDownload(function () use ($writer) {
            echo $writer->toString();
        }, $title, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
