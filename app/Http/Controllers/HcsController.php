<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Bracket;
use App\Models\Championship;
use App\Models\Matchup;
use App\Models\MatchupTeam;
use Illuminate\Contracts\View\View;
use Laravel\Head\Enums\EventAttendanceMode;
use Laravel\Head\Facades\Head;
use Laravel\Head\Facades\Schema;
use Laravel\Head\Schema\Event;

class HcsController extends Controller
{
    public function index(): View
    {
        $this->seo('HCS Open Championships', 'Halo Championship Series open championships. Brackets, matchups and results for every region.');

        return view('pages.championships');
    }

    public function championship(Championship $championship, string $bracket = Bracket::WINNERS, int $round = 1): View
    {
        $this->seo(
            $championship->name,
            $championship->name.' ('.$championship->region.') HCS open championship. Brackets, matchups and results.',
            canonical: $bracket === Bracket::WINNERS && $round === 1 ? route('championship', $championship) : null,
        );
        $this->breadcrumbs([
            'HCS Open Championships' => route('championships'),
            $championship->name => route('championship', $championship),
        ]);
        Head::schema(
            $this->event($championship->name, $championship->faceitUrl)
                ->startDate($championship->started_at)
                ->set('url', route('championship', $championship))
        );

        return view('pages.championship', [
            'championship' => $championship,
            'bracket' => $bracket,
            'round' => $round,
        ]);
    }

    public function matchup(Championship $championship, Matchup $matchup): View
    {
        $matchup->load('matchupTeams.players');

        $this->seo($matchup->title, $matchup->description.' in '.$championship->name.'.');
        $this->breadcrumbs([
            'HCS Open Championships' => route('championships'),
            $championship->name => route('championship', $championship),
            $matchup->title => route('matchup', [$championship, $matchup]),
        ]);

        $event = $this->event($matchup->title, $matchup->faceitUrl)
            ->set('url', route('matchup', [$championship, $matchup]))
            ->set('superEvent', Schema::event()->name($championship->name)->set('url', route('championship', $championship)))
            ->performer($matchup->matchupTeams->map(fn (MatchupTeam $team) => Schema::organization()->name($team->name))->all());

        if ($matchup->started_at) {
            $event->startDate($matchup->started_at);
        }

        if ($matchup->ended_at) {
            $event->endDate($matchup->ended_at);
        }

        Head::schema($event);

        return view('pages.matchup', [
            'championship' => $championship,
            'matchup' => $matchup,
        ]);
    }

    private function event(string $name, string $faceitUrl): Event
    {
        return Schema::event()
            ->name($name)
            ->eventAttendanceMode(EventAttendanceMode::Online)
            ->location(Schema::make('VirtualLocation')->set('url', $faceitUrl))
            ->organizer(Schema::organization()->name('Halo Championship Series')->url('https://www.halowaypoint.com/esports'));
    }
}
