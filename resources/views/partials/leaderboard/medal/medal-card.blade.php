<div class="rounded bg-surface shadow-card mb-2">
    <div class="relative [&_img]:w-full [&_img]:rounded-t">
        <figure>
            <img src="{{ $medal->image }}" alt="{{ $medal->name }}">
        </figure>
    </div>
    <div class="p-6">
        <h1 class="text-2xl font-semibold leading-tight mb-1 text-strong">
            {{ $medal->name }}
        </h1>
        <h2 class="text-base leading-tight not-last:mb-6">
            {{ $medal->description }}
        </h2>
        <span class="tag is-{{ $medal->color }}">
            {{ $medal->difficulty->description }}
        </span>
    </div>
</div>
