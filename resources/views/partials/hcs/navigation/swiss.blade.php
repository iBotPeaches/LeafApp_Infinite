<?php
/** @var App\Models\Championship $championship */
/** @var string $bracket */
?>
<div class="tabs">
    <ul>
        <li class="<?= in_array($bracket, [App\Enums\Bracket::MATCHES, App\Enums\Bracket::WINNERS]) ? 'is-active' : null; ?>">
            <a href="<?= route('championship', [$championship, App\Enums\Bracket::MATCHES]); ?>">
                <span class="inline-flex size-4 items-center justify-center"><i class="fas fa-gamepad" aria-hidden="true"></i></span>
                <span>Matches</span>
            </a>
        </li>
        <li class="<?= $bracket === App\Enums\Bracket::SUMMARY ? 'is-active' : null; ?>">
            <a href="<?= route('championship', [$championship, App\Enums\Bracket::SUMMARY]); ?>">
                <span class="inline-flex size-4 items-center justify-center"><i class="fas fa-trophy" aria-hidden="true"></i></span>
                <span>Summary</span>
            </a>
        </li>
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
