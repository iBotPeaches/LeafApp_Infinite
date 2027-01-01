<div class="notification mb-1">
    <nav aria-label="breadcrumbs">
        <ul class="flex flex-wrap items-center whitespace-nowrap">
            <li><a class="pr-3" href="{{ route('medalLeaderboards') }}">Medals</a></li>
            <li class="flex items-center before:text-grey-light before:content-['/']">
                <span class="px-3 text-strong" aria-current="page">{{ $medal->name }}</span>
            </li>
        </ul>
    </nav>
</div>
