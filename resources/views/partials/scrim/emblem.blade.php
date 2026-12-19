<?php
/** @var App\Models\Player $player */
/** @var App\Models\GameTeam|null $team */
/** @var string|null $size */
$fallback = isset($team) && $team ? $team->emblem_url : asset('images/teams/8.png');
$size = $size ?? 'is-32x32';
?>
<span class="has-tooltip-arrow" data-tooltip="{{ $player->gamertag }}" style="border-bottom: none">
    @if (empty($player->emblem_url))
        <img class="image is-inline {{ $size }} is-rounded has-background-dark" src="{{ $fallback }}" alt="{{ $player->gamertag }}" />
    @else
        <img class="image is-inline {{ $size }}" src="{{ $player->emblem_url }}" alt="{{ $player->gamertag }}" />
    @endif
</span>
