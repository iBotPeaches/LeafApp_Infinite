<?php
/** @var App\Models\GamePlayer $gamePlayer */
?>
@if (empty($gamePlayer->player->emblem_url))
    @if ($gamePlayer->team)
        <img class="is-rounded bg-dark" src="{{ $gamePlayer->team->emblem_url }}" alt="Team Emblem">
    @else
        <img class="is-rounded bg-dark" src="{{ asset('images/teams/8.png') }}" alt="Observer">
    @endif
@else
    <img src="{{ $gamePlayer->player->emblem_url }}" alt="Emblem">
@endif
