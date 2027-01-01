@extends('layouts.app')

@section('content')
    <div class="columns">
        <div class="column">
            <livewire:overview-toggle-panel :overview="$overview" :tab="$tab" />
            <livewire:overview-card :overview="$overview" />
            @include('partials.overview.disclaimer')
        </div>
        <div class="column md:w-3/4 md:flex-none">
            @include('partials.overview.navigation')
            @include('partials.overview.tabs.' . $tab, ['overview' => $overview])
        </div>
    </div>
@endsection
