<?php
/** @var App\Models\Overview $overview */
?>
<div>
    <div class="rounded bg-surface shadow-card">
        <div class="relative [&_img]:w-full [&_img]:rounded-t">
            <figure class="aspect-4/3 *:size-full">
                <img src="{{ $overview->image }}" alt="Map image">
            </figure>
        </div>
        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="flex-auto">
                    <p class="text-2xl font-semibold leading-tight not-last:mb-6 text-strong">
                        {{ $overview->name }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @include('partials.overview.next-refresh')
</div>
