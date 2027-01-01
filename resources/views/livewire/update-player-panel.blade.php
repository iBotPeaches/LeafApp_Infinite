<article class="message text-xs {{ $color }} mb-2">
    <div class="message-header">
        <p>Want an update?</p>
    </div>
    <div class="message-body">
        @if (isset($button))
            <button
                class="btn is-success btn-outline w-full"
                wire:click="processUpdate"
                wire:loading.remove
            >
                Request Stat Update
            </button>
            <small wire:loading.remove>
                last updated:
                <time class="local-date" datetime="{{ $player->updated_at->toIso8601ZuluString() }}">
                    {{ $player->updated_at->toDayDateTimeString() }} (UTC)
                </time>
            </small>
        @else
            {{ $message }}
        @endif
        <span wire:loading>
            Checking for stats...
        </span>
    </div>
</article>
