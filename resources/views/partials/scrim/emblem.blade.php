<?php
/** @var App\Models\Player $player */
/** @var App\Models\GameTeam|null $team */
$fallback = isset($team) && $team ? $team->emblem_url : asset('images/teams/8.png');
?>
<span class="has-tooltip-arrow" data-tooltip="{{ $player->gamertag }}">
    @if (empty($player->emblem_url))
        <img class="image is-inline is-32x32 is-rounded has-background-dark" src="{{ $fallback }}" alt="{{ $player->gamertag }}" />
    @else
        <img class="image is-inline is-32x32" src="{{ $player->emblem_url }}" alt="{{ $player->gamertag }}" />
    @endif
</span>
