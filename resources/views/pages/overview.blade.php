@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
        <div>
            <livewire:overview-toggle-panel :overview="$overview" :tab="$tab" />
            <livewire:overview-card :overview="$overview" />
            @include('partials.overview.disclaimer')
        </div>
        <div class="md:col-span-3">
            @include('partials.overview.navigation')
            @include('partials.overview.tabs.' . $tab, ['overview' => $overview])
        </div>
    </div>
@endsection
