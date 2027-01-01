<div class="notification mb-1">
    <nav aria-label="breadcrumbs">
        <ul class="flex flex-wrap items-center whitespace-nowrap">
            <li><a class="pr-3" href="{{ route('topTenLeaderboards') }}">Top Ten</a></li>
            <li class="flex items-center before:text-grey-light before:content-['/']">
                <span class="px-3 text-strong" aria-current="page">{{ $analyticClass->title() }}</span>
            </li>
        </ul>
    </nav>
</div>
