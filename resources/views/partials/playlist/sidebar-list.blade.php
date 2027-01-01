<?php
    /** @var App\Models\Playlist[] $playlists */
    /** @var App\Models\Playlist $playlist */
?>
<article class="panel is-info">
    <p class="panel-heading">
        Playlists
    </p>
    @foreach ($playlists as $p)
        <a class="panel-block <?= $p->id === $playlist->id ? 'bg-link/15' : ''; ?>"
           href="<?= route('playlist', [$p, $type]); ?>"
        >
            {{ $p->name }}
        </a>
    @endforeach
</article>
