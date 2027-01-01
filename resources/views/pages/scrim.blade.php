@extends('layouts.app')

@section('content')
    <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-5">
        <div>
            <h1 class="text-3xl font-semibold leading-tight mb-1 text-strong">Scrim #{{ $scrim->id }}</h1>
            <h2 class="text-xl leading-tight not-last:mb-6">
                {{ $scrim->games->count() }} {{ Str::plural('game', $scrim->games->count()) }} played
            </h2>
        </div>
        <div class="md:col-span-4">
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
