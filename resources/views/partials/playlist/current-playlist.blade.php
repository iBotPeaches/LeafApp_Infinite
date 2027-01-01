<?php
    /** @var App\Models\Playlist $playlist */
?>
<div class="rounded bg-surface shadow-card mb-2">
    <div class="relative [&_img]:w-full [&_img]:rounded-t">
        <figure @class(['opacity-50 hover:opacity-100' => !$playlist->is_active])>
            <img src="{{ $playlist->image }}" alt="{{ $playlist->name }}">
        </figure>
    </div>
    <div class="p-6">
        <h1 class="text-2xl font-semibold leading-tight mb-1 text-strong">
            {{ $playlist->name }}
        </h1>
        <h2 class="text-base leading-tight not-last:mb-6">
            {{ $playlist->title }}
        </h2>
        <span class="tag">
            {{ $playlist->is_ranked ? 'Ranked' : 'Social' }}
        </span>
        @if (!$playlist->is_active)
            <span class="tag is-danger">
                Inactive
            </span>
        @endif
    </div>
</div>
