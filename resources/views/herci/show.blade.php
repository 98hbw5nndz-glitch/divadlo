@extends('layout')

@section('title', $actor->name)

@section('content')
    <h1>{{ $actor->name }}</h1>
    <p>{{ $actor->description }}</p>

    <h2>Hraje</h2>
    <ul>
        @foreach ($actor->performances as $performance)
            <li><a href="/predstaveni/{{ $performance->id }}">{{ $performance->name }}</a>: {{ $performance->pivot->role }}</li>
        @endforeach
    </ul>
@endsection
