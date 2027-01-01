@foreach ($medalGroup as $medal)
    <article class="flex-1 md:flex">
        <figure class="media-left">
            <p class="image size-12">
                <img src="{{ $medal->image }}" alt="{{ $medal->name }}"/>
            </p>
        </figure>
        <div class="media-content">
            <div class="content">
                <p>
                    <span
                        class="tooltip-arrow tooltip-arrow {{ $medal->tooltip_color }}"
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
