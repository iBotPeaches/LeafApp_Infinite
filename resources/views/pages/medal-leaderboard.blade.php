@extends('layouts.app')

@section('content')
    <div class="columns">
        <div class="column">
            @include('partials.leaderboard.medal.breadcrumbs')
            @include('partials.leaderboard.medal.medal-card')
            <livewire:player-toggle-panel type="medals"/>
            @include('partials.leaderboard.common.next_refresh')
        </div>
        <div class="column md:w-3/4 md:flex-none">
            <livewire:medals-leaderboard :medal="$medal"/>
        </div>
    </div>
@endsection
