@extends('layouts.app')

@section('content')
    <section class="px-6 py-12 md:p-12">
        <h1 class="text-3xl font-semibold leading-tight mb-1 text-strong">
            Leaf
        </h1>
        <h3 class="text-xl leading-tight not-last:mb-6">
            Tracking Halo Infinite Stats
        </h3>
    </section>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 not-last:mb-6">
        <div>
            <livewire:add-gamer-form />
            @if ($medalAnalytic)
                @include('partials.home.random_medal')
            @endif
            @include('partials.home.random_stat')
        </div>
        <div>
            @include('partials.home.recently_updated')
        </div>
    </div>
@endsection
