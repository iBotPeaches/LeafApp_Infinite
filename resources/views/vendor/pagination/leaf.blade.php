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
<div>
    @if ($paginator->hasPages())
        <nav class="flex flex-wrap items-center justify-center gap-2 md:justify-between">
            @if ($paginator->onFirstPage())
                <a class="{{ $pageDisabled }} max-md:flex-1" wire:key="paginator-{{ $paginator->getPageName() }}-dead-previous" disabled>Previous</a>
            @else
                <a class="{{ $pageLink }} max-md:flex-1" wire:key="paginator-{{ $paginator->getPageName() }}-previous" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" rel="prev" aria-label="@lang('pagination.previous')">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="{{ $pageLink }} max-md:flex-1 md:order-3" wire:key="paginator-{{ $paginator->getPageName() }}-next" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" rel="next" aria-label="@lang('pagination.next')">Next</a>
            @else
                <a class="{{ $pageDisabled }} max-md:flex-1 md:order-3" wire:key="paginator-{{ $paginator->getPageName() }}-dead-next" disabled>Next page</a>
            @endif

            <ul class="flex grow flex-wrap items-center justify-center gap-2 max-md:order-3 max-md:w-full md:order-2">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li><span class="px-2 text-grey-light">{{ $element }}</span></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li wire:key="paginator-{{ $paginator->getPageName() }}-dead-page-{{ $page }}"><span class="inline-flex h-10 min-w-10 items-center justify-center rounded border border-link bg-link px-3 text-white" aria-current="page">{{ $page }}</span></li>
                            @else
                                <li wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}"><a class="{{ $pageLink }}" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </ul>
        </nav>
    @endif
</div>
