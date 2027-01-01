@foreach ($medalGroup as $medal)
    <article class="flex gap-4">
        <figure class="shrink-0">
            <p class="size-12">
                <img src="{{ $medal->image }}" alt="{{ $medal->name }}"/>
            </p>
        </figure>
        <div class="flex-auto">
            <div>
                <p>
                    <span
                        class="tooltip-arrow {{ $medal->tooltip_color }}"
                        data-tooltip="{{ $medal->description }}"
                    >
                        <a href="{{ route('medalLeaderboard', [$medal]) }}"
                           style="white-space: nowrap"
                           class="text-strong"
                        >
                            {{ $medal->name }}
                        </a>
                    </span>
                    <span class="overflow-hidden" style="display: block;">
                        {{ number_format($medal->count, 0) }}
                    </span>
                </p>
            </div>
        </div>
    </article>
@endforeach
