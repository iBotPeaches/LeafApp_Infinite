<?php
/** @var App\Models\Player $player */
?>
<div class="mt-2">
    @if (!$player->is_cheater)
        <a class="btn w-full btn-sm btn-soft is-warning" wire:click="banCheck" wire:confirm="Are you sure you want to check for ban(s)? You can only check 5 profiles a day.">
            Check for ban
        </a>
   @endif
</div>
