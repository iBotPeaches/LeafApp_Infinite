@extends('layouts.app')

@section('content')
    <div class="columns">
        <div class="column">
            <h1 class="title">Scrim #{{ $scrim->id }}</h1>
            <h2 class="subtitle">
                {{ $scrim->games->count() }} {{ Str::plural('game', $scrim->games->count()) }} played
            </h2>
        </div>
        <div class="column md:w-4/5 md:flex-none">
            @include('partials.scrim.navigation')
        </div>
    </div>
    @if ($scrim->is_complete)
        @include('partials.scrim.tabs.' . $type, ['scrim' => $scrim])
    @else
        <div class="notification is-info">
            This scrim is still processing. This is not yet automatic. So just refresh in a few seconds.
        </div>
    @endif
@endsection
