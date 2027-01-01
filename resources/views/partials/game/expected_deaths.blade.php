<?php
/** @var App\Models\GamePlayer|App\Models\Pivots\PersonalResult $gamePlayer */
?>
<span
    class="tooltip-arrow"
    data-tooltip="Expected Deaths ({{ $gamePlayer->expected_deaths }})"
>
    {{ $gamePlayer->deaths }}
</span>
