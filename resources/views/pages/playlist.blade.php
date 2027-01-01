<?php
    /** @var App\Models\Playlist $playlist */
?>
@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
        <div>
            @include('partials.playlist.current-playlist')
            @include('partials.playlist.sidebar-list')
            @include('partials.playlist.rotation-dates')
        </div>
        <div class="md:col-span-3">
            @include('partials.playlist.navigation')
            @include('partials.playlist.tabs.' . $type, ['playlist' => $playlist])
        </div>
    </div>
@endsection
