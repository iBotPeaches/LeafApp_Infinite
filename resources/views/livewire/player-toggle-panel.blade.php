<div class="notification mb-1">
    <div class="relative">
        <span class="pointer-events-none absolute top-0 left-0 inline-flex size-10 items-center justify-center text-border">
            <i class="fas fa-box"></i>
        </span>
        <select class="input pl-10" wire:model.live="seasonKey" wire:change="onSeasonChange">
                @foreach ($seasons as $seasonModel)
                    <option value="{{ $seasonModel->key }}">
                        {{ $seasonModel->season_id }}-{{ $seasonModel->name }}
                    </option>
                @endforeach
                <option value="-1">All Seasons</option>
            </select>
    </div>
    @if (in_array($type, ['overview', 'medals']))
        <div class="relative mt-3">
        <span class="pointer-events-none absolute top-0 left-0 inline-flex size-10 items-center justify-center text-border">
            <i class="fas fa-globe"></i>
        </span>
        <select class="input pl-10" wire:model.live="playerType" wire:change="onChange">
                    <option value="{{ App\Enums\Mode::MATCHMADE_RANKED }}">Ranked Only</option>
                    <option value="{{ App\Enums\Mode::MATCHMADE_PVP }}">All PVP</option>
                </select>
    </div>
    @endif
</div>
