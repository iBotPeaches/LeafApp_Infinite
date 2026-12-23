<?php

declare(strict_types=1);

namespace App\Support\Modes;

use App\Enums\Outcome;
use App\Models\Category;
use App\Models\GamePlayer;
use App\Models\Map;
use App\Models\Player;
use App\Models\Season;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ModeDecorator
{
    public Collection $modes;

    public function __construct(Player $player, ?Season $season = null)
    {
        // If we pre-query the gameIds in for the player. We can cut the next query down by millions
        $gameIds = GamePlayer::query()
            ->select('game_id')
            ->where('player_id', $player->id)
            ->pluck('game_id');

        $query = DB::query()
            ->from('game_players')
            ->select('outcome', 'maps.name', 'gamevariants.category_id', new Expression('COUNT(*) as total'))
            ->where('player_id', $player->id)
            ->where('playlists.is_ranked', true)
            ->whereIn('game_id', $gameIds)
            ->join('games', 'game_players.game_id', '=', 'games.id')
            ->join('maps', 'games.map_id', '=', 'maps.id')
            ->join('gamevariants', 'games.gamevariant_id', '=', 'gamevariants.id')
            ->join('playlists', 'games.playlist_id', '=', 'playlists.id')
            ->groupBy('maps.name', 'category_id', 'outcome');

        if ($season?->season_id && $season->season_version) {
            $query->where('games.season_number', $season->season_id);
            $query->where('games.season_version', $season->season_version);
        }

        $modes = $query
            ->get()
            ->map(function ($result) {
                return new ModeResult($result);
            })
            ->filter(function (ModeResult $modeResult) {
                return $modeResult->outcome->in([
                    Outcome::WIN(),
                    Outcome::LOSS(),
                ]);
            })
            ->groupBy(fn (ModeResult $row) => $row->key())
            ->flatMap(function (Collection $mode) {
                $total = $mode->sum('total');

                return $mode->groupBy(fn (ModeResult $row) => (int) $row->outcome->value)
                    ->map(function (Collection $rows) use ($total) {
                        /** @var ModeResult $result */
                        $result = $rows->first();
                        $result->total = $rows->sum('total');
                        $result->summedTotal = $total;
                        $result->percentWon = ($result->total / $total) * 100;

                        return $result;
                    });
            });

        $mapNames = $modes->pluck('mapName')->unique();
        $categoryIds = $modes->pluck('categoryId')->unique();

        $maps = Map::query()
            ->whereIn('name', $mapNames)
            ->get()
            ->keyBy('name');

        $categories = Category::query()
            ->whereIn('id', $categoryIds)
            ->get()
            ->keyBy('id');

        $this->modes = $modes
            ->map(function (ModeResult $modeResult) use ($maps, $categories) {
                $modeResult->map = $maps[$modeResult->mapName];
                if ($modeResult->categoryId !== null) {
                    $modeResult->category = $categories[$modeResult->categoryId] ?? null;
                }

                return $modeResult;
            });
    }

    public function bestModes(int $count = 10): Collection
    {
        return $this->modes
            ->filter(function (ModeResult $modeResult) {
                return $modeResult->total > 5 && $modeResult->outcome->is(Outcome::WIN());
            })
            ->sortByDesc('percentWon')
            ->take($count);
    }

    public function worseModes(int $count = 10): Collection
    {
        return $this->modes
            ->filter(function (ModeResult $modeResult) {
                return $modeResult->total > 5 && $modeResult->outcome->is(Outcome::LOSS());
            })
            ->sortByDesc('percentWon')
            ->take($count);
    }
}
