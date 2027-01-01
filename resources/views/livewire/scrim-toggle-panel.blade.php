<span>
@auth
        | <a wire:click="createScrim">
            create scrim

            @if ($gameCount > 0)
                ({{ $gameCount }})
            @endif
        </a>
@endauth
</span>
