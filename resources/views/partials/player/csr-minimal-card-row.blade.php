<article class="flex gap-4">
    <figure class="shrink-0">
        <p class="size-12 {{ 'is-' . Str::slug($playlist->rank) }}">
            <img src="{{ $playlist->toCsrObject()->url() }}" alt="{{ $playlist->rank }}"/>
        </p>
    </figure>
    <div class="flex-auto">
        <div>
            <p>
                <strong style="white-space: nowrap">
                    {{ $playlist?->playlist?->name ?? $playlist->title }}
                    {!! $playlist->icon !!}
                </strong>
            </p>
        </div>
    </div>
    <div class="shrink-0">
        <span class="tag is-dark">
            {{ number_format($playlist->csr) }}
        </span>
    </div>
</article>
