<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PlaylistTab;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PlaylistController extends Controller
{
    public function index(Request $request, ?Playlist $playlist = null, ?string $type = PlaylistTab::OVERVIEW): View
    {
        /** @var Playlist|null $playlist */
        $playlist ??= Playlist::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (! $playlist) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $this->seo(
            $playlist->title,
            $playlist->title.' Halo Infinite playlist. Current rotation, map and mode stats, and rotation history.',
            $playlist->image,
            canonical: $type === PlaylistTab::OVERVIEW ? route('playlist', $playlist) : null,
        );

        $playlists = Playlist::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pages.playlist', [
            'user' => $request->user(),
            'type' => $type,
            'playlist' => $playlist,
            'playlists' => $playlists,
        ]);
    }
}
