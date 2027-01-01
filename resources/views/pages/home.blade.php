@extends('layouts.app')

@section('content')
    <section class="px-6 py-12 md:p-12">
        <h1 class="title">
            Leaf
        </h1>
        <h3 class="subtitle">
            Tracking Halo Infinite Stats
        </h3>
    </section>
    <div class="columns">
        <div class="column">
            <livewire:add-gamer-form />
            @if ($medalAnalytic)
                @include('partials.home.random_medal')
            @endif
            @include('partials.home.random_stat')
        </div>
        <div class="column">
            @include('partials.home.recently_updated')
        </div>
    </div>
@endsection
