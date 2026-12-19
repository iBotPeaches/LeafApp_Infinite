<?php
/** @var array $side */
/** @var string|null $size */
?>
@foreach ($side['players'] as $player)
    <a href="{{ route('player', [$player]) }}">@include('partials.scrim.emblem', ['player' => $player, 'team' => null, 'size' => $size ?? null])</a>
@endforeach
