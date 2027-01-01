<?php
    /** @var App\Models\Playlist $playlist */
?>
@extends('layouts.app')

@section('content')
    <div class="columns">
        <div class="column">
            @include('partials.playlist.current-playlist')
            @include('partials.playlist.sidebar-list')
            @include('partials.playlist.rotation-dates')
        </div>
        <div class="column md:w-3/4 md:flex-none">
            @include('partials.playlist.navigation')
            @include('partials.playlist.tabs.' . $type, ['playlist' => $playlist])
        </div>
    </div>
@endsection
