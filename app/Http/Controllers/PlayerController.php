<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PlayerTab;
use App\Http\Requests\BanCheckRequest;
use App\Http\Requests\LinkableRequest;
use App\Jobs\ExportGameHistory;
use App\Models\Player;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Laravel\Head\Enums\OgType;
use Laravel\Head\Facades\Head;
use Laravel\Head\Facades\Schema;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlayerController extends Controller
{
    public function index(Request $request, Player $player, string $type = PlayerTab::OVERVIEW): Response
    {
        $summary = match ($type) {
            PlayerTab::MEDALS => 'medal counts',
            PlayerTab::COMPETITIVE => 'competitive ranks and CSR',
            PlayerTab::MODES => 'stats by game mode',
            PlayerTab::MATCHES => 'matchmaking history',
            PlayerTab::CUSTOM => 'custom game history',
            PlayerTab::LAN => 'LAN game history',
            default => 'stats: K/D, accuracy, win rate, competitive ranks and medals',
        };

        $this->seo(
            $player->gamertag.' '.($type === PlayerTab::OVERVIEW ? 'Stats' : Str::title($type)),
            $player->gamertag.' Halo Infinite '.$summary.'.',
            $player->emblem_url,
            canonical: $type === PlayerTab::OVERVIEW ? route('player', $player) : null,
            type: OgType::Profile,
        );
        Head::schema(Schema::person()->name($player->gamertag)->url(route('player', $player)));

        if ($player->is_hidden) {
            Head::hiddenFromRobots();
        }

        return response()->view('pages.player', [
            'player' => $player,
            'user' => $request->user(),
            'type' => $type,
        ])->setStatusCode($player->is_hidden ? ResponseAlias::HTTP_UNAVAILABLE_FOR_LEGAL_REASONS : ResponseAlias::HTTP_OK);
    }

    public function csv(Player $player, string $playerType): StreamedResponse
    {
        /** @var array $data */
        $data = ExportGameHistory::dispatchSync($player, $playerType);
        $writer = Writer::createFromString();
        $writer->insertOne(ExportGameHistory::header());
        $writer->insertAll($data);

        $suffix = match ($playerType) {
            PlayerTab::MATCHES => 'MatchHistory',
            PlayerTab::CUSTOM => 'CustomHistory',
            PlayerTab::LAN => 'LanHistory',
            default => 'OtherHistory'
        };

        $title = Str::slug($player->gamertag.'-Infinite-'.$suffix).'.csv';

        return response()->streamDownload(function () use ($writer) {
            echo $writer->toString();
        }, $title, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    public function link(LinkableRequest $request, Player $player): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->player()->associate($player);
        $user->save();

        return redirect()->route('player', $player);
    }

    public function unlink(LinkableRequest $request, Player $player): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->player_id = null;
        $user->save();

        return redirect()->route('player', $player);
    }

    public function banCheck(BanCheckRequest $request, Player $player): RedirectResponse
    {
        $player->checkForBanFromDotApi();

        return redirect()->route('player', $player);
    }
}
