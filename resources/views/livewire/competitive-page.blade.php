<?php
/** @var App\Models\Csr[] $current */
?>
<div>
    @if ($player->is_private)
        @include('partials.global.account_private')
    @else
        @if ($latestMmr)
            @include('partials.player.mmr-card-row')
        @endif
        @if ($current)
            <article class="panel is-primary">
                <p class="panel-heading">
                    Competitive Play ({{ $isCurrentSeason || $isAllSeasons ? 'Current' : 'Previous' }})
                </p>
                <div class="panel-block">
                    <div class="overflow-x-auto not-last:mb-6">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Playlist</th>
                                <th>Rank</th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($current as $playlist)
                                <tr>
                                    <td>
                                        {{ $playlist?->playlist?->name ?? $playlist->title }}
                                        {!! $playlist->icon !!}
                                    </td>
                                    <td>
                                        <article class="flex items-start gap-4">
                                            <div class="relative [&_img]:w-full [&_img]:rounded-t {{ 'is-' . Str::slug($playlist->rank) }}">
                                                <p class="size-8">
                                                    <img src="{{ $playlist->toCsrObject()->url() }}" alt="{{ $playlist->rank }}">
                                                </p>
                                            </div>
                                            <div class="flex-auto">
                                                <div style="white-space: nowrap">
                                                    &nbsp;{{ $playlist->rank }}
                                                </div>
                                            </div>
                                        </article>
                                    </td>
                                    <td>
                                        @if ($playlist->matches_remaining > 0)
                                            <i>In Placements</i>
                                        @else
                                            CSR: {{ number_format($playlist->csr) }}
                                        @endif
                                    </td>
                                    <td style="min-width: 200px;">
                                        @if (! $playlist->isOnyx())
                                            <div
                                                class="tooltip-arrow tooltip-text-center"
                                                data-tooltip="{{ $playlist->getRankPercentTooltip() }}"
                                            >
                                                <div class="relative overflow-hidden">
                                                    @if ($playlist->matches_remaining > 0)
                                                        <p class="absolute top-0 left-1/2 -translate-x-1/2 text-[0.667rem] leading-4 font-bold text-white">{{ $playlist->matches_remaining }} matches left.</p>
                                                    @else
                                                        <p class="absolute top-0 left-1/2 -translate-x-1/2 text-[0.667rem] leading-4 font-bold text-white">{{ number_format($playlist->csr) }} / {{ number_format($playlist->next_csr) }} CSR</p>
                                                    @endif
                                                    <progress
                                                        class="progress {{ $playlist->getRankPercentColor() }}"
                                                        value="{{ $playlist->current_xp_for_level }}"
                                                        max="{{ $playlist->next_xp_for_level }}">
                                                    </progress>
                                                </div>
                                            </div>
                                        @else
                                            @if ($playlist->champion_rank > 0)
                                                Champion Rank: @th($playlist->champion_rank)
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </article>
        @endif
        @if ($allTime->isNotEmpty())
            <div class="divider">Records</div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
                <div>
                    <h5 class="text-xl font-semibold leading-tight not-last:mb-6 text-strong">
                        Season High
                        <span class="text-base leading-tight not-last:mb-6 float-right">
                        CSR
                    </span>
                    </h5>
                    @foreach ($season as $playlist)
                        @if ($playlist->hasPlacementsDone())
                            @include('partials.player.csr-minimal-card-row')
                        @endif
                    @endforeach
                </div>
                <div>
                    <h5 class="text-xl font-semibold leading-tight not-last:mb-6 text-strong">
                        All Time
                        <span class="text-base leading-tight not-last:mb-6 float-right">
                        CSR
                    </span>
                    </h5>
                    @foreach ($allTime as $playlist)
                        @if ($playlist->hasPlacementsDone())
                            @include('partials.player.csr-minimal-card-row')
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
