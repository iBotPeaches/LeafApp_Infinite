<div>
    @if ($isNav)
        <form wire:submit="submit">
            <div class="relative">
                <input
                    class="input px-10 @error('gamertag') border-danger @enderror"
                    type="text"
                    wire:model.live="gamertag"
                    placeholder="Gamertag"
                >
                <span class="pointer-events-none absolute top-0 left-0 inline-flex size-10 items-center justify-center text-border">
                    <i class="fab fa-xbox"></i>
                </span>
                @error('gamertag')
                    <span wire:loading.remove class="pointer-events-none absolute top-0 right-0 inline-flex size-10 items-center justify-center text-danger">
                        <i class="fas fa-exclamation-triangle" title="The gamertag is invalid"></i>
                    </span>
                @enderror
                <span wire:loading class="absolute top-2.5 right-2.5 size-5 animate-spin rounded-full border-2 border-border border-t-transparent"></span>
            </div>
        </form>
    @else
        <section class="rounded bg-surface shadow-card">
            <header class="flex shadow-header">
                <p class="flex grow items-center px-4 py-3 font-bold text-strong">
                    Add Account
                </p>
            </header>
            <form wire:submit="submit" class="p-6">
                <div class="flex">
                    <div class="relative grow">
                        <input class="input rounded-r-none px-10 @error('gamertag') border-danger @enderror" type="text" wire:model.live="gamertag" placeholder="Gamertag">
                        <span class="pointer-events-none absolute top-0 left-0 inline-flex size-10 items-center justify-center text-border">
                            <i class="fab fa-xbox"></i>
                        </span>
                        @error('gamertag')
                            <span class="pointer-events-none absolute top-0 right-0 inline-flex size-10 items-center justify-center text-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                            </span>
                        @enderror
                    </div>
                    <button class="btn is-link -ml-px rounded-l-none">Find Me</button>
                </div>
                <p class="mt-1 block text-xs text-info" wire:loading>Searching Halo Infinite for your account.</p>
                @error('gamertag')<p class="mt-1 block text-xs text-danger">The gamertag is invalid</p>@enderror
            </form>
        </section>
    @endif
</div>
