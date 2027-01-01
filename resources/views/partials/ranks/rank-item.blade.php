<?php
/** @var App\Models\Rank $rank */
?>
<article>
    <div class="notification notification-soft flex h-full gap-4 {{ $rank->threshold > $player?->xp ? 'is-danger' : 'is-success' }}">
        <figure class="shrink-0">
            <p class="size-8">
                <img src="{{ $rank->icon }}" alt="{{ $rank->name }}"/>
            </p>
        </figure>
        <div class="flex-auto">
            <div>
                <p>
                    <span>
                        {{ $rank->name }}
                    </span>
                    <span class="overflow-hidden" style="display: block;">
                        {{ number_format($rank->threshold) }}
                    </span>
                </p>
            </div>
        </div>
    </div>
</article>
