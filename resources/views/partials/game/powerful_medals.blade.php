<?php
    /** @var \App\Models\GamePlayer $gamePlayer */
?>
@foreach ($powerfulMedals as $medal)
    <article class="flex gap-4">
        <figure class="shrink-0">
            <p class="size-12">
                <img src="{{ $medal['medal']->image }}" alt="{{ $medal['medal']->name }}"/>
            </p>
        </figure>
        <div class="flex-auto">
            <div>
                <a href="{{ route('medalLeaderboard', $medal['medal']) }}" class="tooltip-arrow {{ $medal['medal']->tooltip_color }}"
                      data-tooltip="{{ $medal['medal']->difficulty->description }} - {{ $medal['medal']->description }}">

                    <strong style="white-space: nowrap" class="{{ $medal['medal']->text_color }}">
                        {{ $medal['medal']->name }}
                    </strong>
                </a>
                <div class="my-1 flex flex-wrap gap-x-3 gap-y-2">
                    @foreach ($medal['players'] as $gamePlayer)
                        <div>
                            <div class="flex {{ $gamePlayer->player->is_cheater ? 'line-through hover:no-underline' : '' }}">
                                <span class="tag rounded-r-none">{{ $gamePlayer['medal_' . $medal['medal']->id] }}</span>
                                <a
                                    href="{{ route('player', [$gamePlayer->player]) }}"
                                    class="tag rounded-l-none hover:underline {{ $gamePlayer->team->color ?? 'is-link' }}"
                                >
                                    {{ $gamePlayer->player->gamertag }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </article>
@endforeach
