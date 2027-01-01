<?php
/** @var App\Models\MedalAnalytic $medalAnalytic */
?>
<section class="mt-3 rounded bg-surface shadow-card">
    <header class="flex shadow-header">
        <div class="flex grow items-center px-4 py-3 font-bold text-strong">
            <a href="{{ route('medalLeaderboard', [$medalAnalytic->medal]) }}" class="{{ $medalAnalytic->medal->text_color }}">
                {{ $medalAnalytic->medal->name }}
            </a>
            <i class="text-xs">
                &nbsp; - {{ $medalAnalytic->medal->description }}
            </i>
        </div>
    </header>
    <div class="p-6">
        <figure class="shrink-0">
            <p class="size-16">
                <img src="{{ $medalAnalytic->medal->image }}" alt="{{ $medalAnalytic->medal->name }}"/>
            </p>
        </figure>
        <div class="flex-auto">
            <div>
                <a href="{{ route('player', [$medalAnalytic->player]) }}">
                    <strong>{{ $medalAnalytic->player->gamertag }}</strong>
                </a>
                with {{ number_format($medalAnalytic->value) }} medals all time.
            </div>
        </div>
    </div>
</section>
