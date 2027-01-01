@php
    if (! isset($scrollTo)) {
        $scrollTo = 'body';
    }

    $scrollIntoViewJsSnippet = ($scrollTo !== false)
        ? <<<JS
           (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
        JS
        : '';
    $pageLink = 'inline-flex h-10 min-w-10 items-center justify-center rounded border border-border px-3 text-strong hover:border-border-hover';
    $pageDisabled = 'inline-flex h-10 items-center justify-center rounded border border-border bg-border px-3 text-grey opacity-50 cursor-not-allowed';
@endphp
@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-center gap-2 md:justify-between" role="navigation" aria-label="pagination">
        @if ($paginator->onFirstPage())
            <button class="{{ $pageDisabled }} max-md:flex-1" wire:key="paginator-{{ $paginator->getPageName() }}-dead-previous" disabled>Previous</button>
        @else
            <button class="{{ $pageLink }} max-md:flex-1" wire:key="paginator-{{ $paginator->getPageName() }}-previous" wire:click="previousPage" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled">Previous</button>
        @endif

        @if ($paginator->hasMorePages())
            <button class="{{ $pageLink }} max-md:flex-1 md:order-3" wire:key="paginator-{{ $paginator->getPageName() }}-next" wire:click="nextPage" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled">Next page</button>
        @else
            <button class="{{ $pageDisabled }} max-md:flex-1 md:order-3" wire:key="paginator-{{ $paginator->getPageName() }}-dead-next" disabled>Next page</button>
        @endif
    </nav>
@endif
