@extends('layouts.app')

@section('content')
    <livewire:championship-matchup
        :championship="$championship"
        :matchup="$matchup"
    ></livewire:championship-matchup>
@endsection
