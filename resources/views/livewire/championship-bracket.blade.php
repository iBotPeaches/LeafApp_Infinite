<?php
/** @var App\Models\Championship $championship */
?>
<div>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
        <div>
            <div class="rounded bg-surface shadow-card">
                <div class="p-6">
                    <p class="text-3xl font-semibold leading-tight not-last:mb-6 text-strong">
                        {{ $championship->name }}
                        <span class="tag is-black">
                            {{ $championship->started_at->toFormattedDateString() }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div>
            @include('partials.hcs.navigation')
        </div>
    </div>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-5">
        @if ($bracket === App\Enums\Bracket::RULES)
            <div class="rounded-lg bg-surface p-5 shadow-card md:col-span-5">
                <x-markdown>
                    {{ $championship->description }}
                </x-markdown>
            </div>
        @elseif ($bracket === App\Enums\Bracket::SUMMARY)
            <div class="md:col-span-5">
                @include('partials.hcs.bracket_table.summary')
            </div>
        @else
            <div>
                @if ($championship->status?->is(App\Enums\FaceItStatus::CANCELLED))
                    <div class="notification is-warning">
                        This championship was marked as cancelled.
                    </div>
                @endif
                @include('partials.hcs.bracket_panel')
                <article class="message is-link">
                    <div class="message-body">
                        View on <a target="_blank" href="{{ $championship->faceitUrl }}" rel="nofollow">FaceIt</a>
                    </div>
                </article>
            </div>
            <div class="md:col-span-4">
                @include('partials.hcs.bracket_table')
            </div>
        @endif
    </div>
</div>
