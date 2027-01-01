<?php
/** @var App\Models\Championship $championship */
/** @var string $bracket */
?>
<div class="tabs">
    <ul>
        <li class="<?= $bracket === App\Enums\Bracket::WINNERS ? 'is-active' : null; ?>">
            <a href="<?= route('championship', [$championship, App\Enums\Bracket::WINNERS]); ?>">
                <span class="inline-flex size-4 items-center justify-center"><i class="fas fa-trophy" aria-hidden="true"></i></span>
                <span>Winners</span>
            </a>
        </li>
        <li class="<?= $bracket === App\Enums\Bracket::LOSERS ? 'is-active' : null; ?>">
            <a href="<?= route('championship', [$championship, App\Enums\Bracket::LOSERS]); ?>">
                <span class="inline-flex size-4 items-center justify-center"><i class="fas fa-gamepad" aria-hidden="true"></i></span>
                <span>Losers</span>
            </a>
        </li>
        @if ($championship->has_championship)
            <li class="<?= $bracket === App\Enums\Bracket::GRAND ? 'is-active' : null; ?>">
                <a href="<?= route('championship', [$championship, App\Enums\Bracket::GRAND]); ?>">
                    <span class="inline-flex size-4 items-center justify-center"><i class="fas fa-medal" aria-hidden="true"></i></span>
                    <span>Finals</span>
                </a>
            </li>
        @endif
        @if ($championship->description)
            <li class="<?= $bracket === App\Enums\Bracket::RULES ? 'is-active' : null; ?>">
                <a href="<?= route('championship', [$championship, App\Enums\Bracket::RULES]); ?>">
                    <span class="inline-flex size-4 items-center justify-center"><i class="fas fa-wrench" aria-hidden="true"></i></span>
                    <span>Rules</span>
                </a>
            </li>
        @endif
    </ul>
</div>
