@extends('layouts.app')

@section('content')
    @include('partials.leaderboard.topten.breadcrumbs')
    <livewire:top-ten-leaderboard :analyticKey="$analyticClass->key()"/>
@endsection
