@extends('layouts.app')

@section('content')
    <div class="columns">
        <div class="column">
            @if (!$player->is_hidden)
                @if (in_array($type, ['overview', 'medals', 'competitive', 'modes']))
                    <livewire:player-toggle-panel :type="$type" />
                @endif
            @endif
            <livewire:player-card :player="$player" />
            @if ($player->aliases->isNotEmpty())
                <div class="notification mb-2">
                    <i class="fas fa-history"></i>
                    <span class="has-tooltip-arrow" data-tooltip="This account changed its gamertag.">
                        Formerly {{ $player->aliases->pluck('gamertag')->join(', ') }}
                    </span>
                </div>
            @endif
            @if (!$player->is_hidden)
                @if (in_array($type, ['matches', 'custom', 'lan']))
                    <div class="notification mb-2">
                        <a class="is-small" href="{{ route('historyCsv', [$player, $type]) }}" rel="nofollow">export to csv</a>

                        @if (in_array($type, ['custom', 'matches', 'lan']))
                            <livewire:scrim-toggle-panel></livewire:scrim-toggle-panel>
                        @endif
                    </div>
                @endif
            @endif
            @if ($player->is_private)
                <div class="notification is-warning mb-2">
                    <i class="fas fa-exclamation-triangle"></i> Account Private
                </div>
            @endif
            @if ($player->is_donator)
                <div class="notification is-success mb-2">
                    <i class="fas fa-leaf"></i>
                    <span class="has-tooltip-arrow" data-tooltip="Donated via BuyMeACoffee">
                        Donator
                    </span>
                </div>
            @endif
            @if ($player->is_cheater)
                <div class="notification is-danger mb-2">
                    <i class="fas fa-exclamation-triangle"></i> Account is banned
                </div>
            @endif
            @if ($player->is_botfarmer)
                <div class="notification is-info mb-2">
                    <i class="fas fa-robot"></i>
                    <span class="has-tooltip-arrow" data-tooltip="Match history is at least 50% Bot Bootcamp (or manually flagged as farmer/booster) and thus excluded from leaderboards.">
                        Flagged as Farmer
                    </span>
                </div>
            @endif
            @if ($player->is_throttled)
                <div class="notification is-info mb-2">
                    <i class="fas fa-skull-crossbones"></i>
                    <span class="has-tooltip-arrow" data-tooltip="Automation was detected refreshing this player - delayed to 24 hour refreshes.">
                        Updates Throttled
                    </span>
                </div>
            @endif
            @if (!$player->is_hidden)
                @if (!config('services.dotapi.disabled'))
                    @if (!$player->is_bot)
                        <livewire:update-player-panel :player="$player" :type="$type" />
                    @endif
                @endif
                <livewire:player-badges :player="$player" />
                @auth
                    @include('partials.player.linkable-card')
                    <livewire:player-ban-card :player="$player" />
                @endauth
            @endif
        </div>
            @if ($player->is_hidden)
                <div class="column is-three-quarters">
                    @include('partials.global.account_hidden')
                    @include('partials.global.account_private')
                </div>
            @else
                <div class="column is-three-quarters">
                    @include('partials.player.navigation')
                    @include('partials.player.ban-header')
                    @include('partials.player.tabs.' . $type, ['player' => $player])
                </div>
            @endif
    </div>
@endsection
