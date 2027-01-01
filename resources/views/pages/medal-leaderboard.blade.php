@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
        <div>
            @include('partials.leaderboard.medal.breadcrumbs')
            @include('partials.leaderboard.medal.medal-card')
            <livewire:player-toggle-panel type="medals"/>
            @include('partials.leaderboard.common.next_refresh')
        </div>
        <div class="md:col-span-3">
            <livewire:medals-leaderboard :medal="$medal"/>
        </div>
    </div>
@endsection
