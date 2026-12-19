<?php
/** @var array $side */
?>
@foreach ($side['players'] as $player)
    <a href="{{ route('player', [$player]) }}">@include('partials.scrim.emblem', ['player' => $player, 'team' => null])</a>
@endforeach
