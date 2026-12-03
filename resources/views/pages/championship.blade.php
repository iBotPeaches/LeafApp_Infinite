@extends('layouts.app')

@section('content')
    <livewire:championship-bracket
        :championship="$championship"
        :bracket="$bracket"
        :round="$round"
    ></livewire:championship-bracket>
@endsection
