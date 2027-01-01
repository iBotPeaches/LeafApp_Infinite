<?php
    $color = config('services.dotapi.disabled')
        ? 'is-danger'
        : (is_null(config('services.dotapi.warning_message')) ? 'is-success' : 'is-warning');
?>
<nav class="fixed inset-x-0 top-0 z-30 min-h-13 bg-(--tone) lg:flex lg:items-stretch {{ $color }}" role="navigation" aria-label="main navigation">
    <div class="flex min-h-13 shrink-0 items-stretch">
        <a class="flex items-center px-3 py-2 text-(--on-tone) hover:bg-black/10 hover:text-(--on-tone)" href="{{ url('/') }}">
            Leaf
        </a>

        <button type="button" class="ml-auto size-13 cursor-pointer text-(--on-tone) hover:bg-black/10 lg:hidden" aria-label="menu" aria-expanded="false" data-navbar-toggle="navbar">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
    </div>

    <div id="navbar" class="hidden max-lg:max-h-[calc(100vh-3.25rem)] max-lg:overflow-auto max-lg:bg-surface max-lg:py-2 max-lg:shadow-lg lg:flex lg:grow lg:items-stretch">
        <div class="lg:mr-auto lg:flex lg:items-stretch">
            @if (Auth::user() && Auth::user()->player)
                <a href="{{ route('player', Auth::user()->player) }}" class="navbar-item">
                    <i class="fa fa-user"></i>&nbsp;{{ Auth::user()->player->gamertag }}
                </a>
            @endif
            <a href="{{ route('championships') }}" class="navbar-item">
                HCS
            </a>
            <a href="{{ route('overviews') }}" class="navbar-item">
                Overviews
            </a>
            <a href="{{ route('topTenLeaderboards') }}" class="navbar-item">
                Top Ten
            </a>
            <a href="{{ route('medalLeaderboards') }}" class="navbar-item">
                Medals
            </a>
            <a href="{{ route('playlist') }}" class="navbar-item">
                Playlists
            </a>
            <a href="{{ route('scrims') }}" class="navbar-item">
                Scrims
            </a>
            <a href="{{ route('about') }}" class="navbar-item">
                About
            </a>
        </div>

        <div class="lg:ml-auto lg:flex lg:items-stretch">
            <div class="flex items-center gap-2 px-3 max-lg:flex-wrap max-lg:py-2">
                @if (!request()->routeIs('home'))
                    <livewire:add-gamer-form :isNav="true" />
                @endif
                @guest
                    <a href="{{ route('googleRedirect') }}" class="btn is-danger">
                        <strong>Google</strong>
                    </a>
                @endguest
                @auth
                    <a href="{{ route('logout') }}" class="btn is-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                @endauth
                <button
                    type="button"
                    class="btn is-light tooltip-bottom"
                    data-theme-toggle
                    data-tooltip="Toggle dark mode"
                    aria-label="Toggle dark mode"
                >
                    <span class="dark:hidden"><i class="fas fa-moon"></i></span>
                    <span class="hidden dark:inline"><i class="fas fa-sun"></i></span>
                </button>
                <a target="_blank" href="https://www.buymeacoffee.com/iBotPeaches" rel="nofollow" class="btn is-warning tooltip-bottom" data-tooltip="Donate">
                    <i class="fas fa-coffee"></i>
                </a>
            </div>
        </div>
    </div>
</nav>
