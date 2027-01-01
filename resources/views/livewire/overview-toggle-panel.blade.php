<?php
    /** @var App\Models\OverviewMap[] $maps */
    /** @var App\Models\OverviewGametype $gametype */
?>
<div class="notification mb-1">
    <div class="relative">
        <span class="pointer-events-none absolute top-0 left-0 inline-flex size-10 items-center justify-center text-border">
            <i class="fas fa-map"></i>
        </span>
        <select class="input pl-10" wire:model.live="mapId" wire:change="onMapChange">
                @foreach ($maps as $map)
                    <option value="{{ $map->id }}">
                        Version: {{ $map->released_at->format('Y-m-d') }}
                    </option>
                @endforeach
                <option value="-1">All Versions</option>
            </select>
    </div>
    <div class="relative mt-3">
        <span class="pointer-events-none absolute top-0 left-0 inline-flex size-10 items-center justify-center text-border">
            <i class="fas fa-gears"></i>
        </span>
        <select class="input pl-10" wire:model.live="gametypeId" wire:change="onGametypeChange">
                @foreach ($gametypes as $gametype)
                    <option value="{{ $gametype->id }}">
                        {{ $gametype->name }}
                    </option>
                @endforeach
                <option value="-1">All Modes</option>
            </select>
    </div>
</div>
