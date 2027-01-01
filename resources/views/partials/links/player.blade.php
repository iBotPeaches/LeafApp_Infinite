<?php
    /** @var \App\Models\Player|null $player */
?>
@if ($player)
    <a
        href="{{ route('player', [$player]) }}"
        class="{{ $player->is_cheater ? 'line-through hover:no-underline' : '' }} {{ $player->is_donator ? 'font-bold' : '' }}"
    >
        {{ $player->gamertag }}
    </a>
@else
    <span class="text-grey">Unknown</span>
@endif
