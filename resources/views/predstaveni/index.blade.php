@extends('layout')

@section('title', 'Představení')

@section('content')
    <h1>Představení</h1>

    <ul>
        @foreach ($performances as $performance)
            <li><a href="/predstaveni/{{ $performance->id }}">{{ $performance->name }}</a></li>
        @endforeach
    </ul>
@endsection
