<?php
/** @var App\Models\Player $player */
?>
<div>
    @if ($player->is_bot)
        <div class="card bg-grey-light mb-2">
            <div class="card-content">
                <h1 class="title is-4">
                    <span class="tag is-dark">BOT</span>&nbsp;{{ $player->gamertag }}
                </h1>
                <h3 class="subtitle is-6">{{ $player->service_tag }}</h3>
            </div>
        </div>
    @else
        <div class="card {{ $player->is_cheater ? 'bg-danger-light' : 'bg-success-light' }} mb-2"
             style="background-image: url({{ $player->backdrop_url }}); background-repeat: no-repeat; background-position: center top;"
        >
            @if ($player->rank?->largeIcon)
                <div class="card-image pt-4">
                    <figure class="image aspect-square">
                        <img src="{{ $player->rank->largeIcon }}" alt="{{ $player->gamertag }} Rank Image">
                    </figure>
                </div>
            @endif
            <div class="card-content">
                <div class="media">
                    <div class="media-left">
                        <figure class="image size-16">
                            <img src="{{ $player->emblem_url }}" alt="{{ $player->gamertag }} Emblem">
                        </figure>
                    </div>
                    <div class="media-content">
                        <h1 class="title is-4">{{ $player->gamertag }}</h1>
                        <h3 class="subtitle is-6">{{ $player->service_tag }}</h3>
                    </div>
                </div>
            </div>
        </div>
        @if ($player->rank)
            <div class="notification text-center mb-2">
                <span class="title is-6">
                    {{ $player->rank->title }}
                </span>
                <div class="progress-wrapper pt-4 overflow-hidden">
                    @if ($player->nextRank)
                        <p class="progress-value text-white pt-4">{{ number_format($player->xp_towards_next_rank) }} / {{ number_format($player->xp_required_for_next_rank) }} XP to go.</p>
                    @endif
                    <progress
                        class="progress {{ $player->percentage_next_rank_color }}"
                        value="{{ $player->xp_towards_next_rank }}"
                        max="{{ $player->xp_required_for_next_rank }}">
                    </progress>
                </div>
            </div>
        @endif
    @endif
</div>
