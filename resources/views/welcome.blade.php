@extends('layout')

@section('title', 'Úvod')

@section('content')
    <h1>Vítejte v Imaginárním divadle</h1>
    <p>Podívejte se, co u nás právě hrajeme, a vyberte si představení.</p>
    <p><a href="/program" class="button">Celý program</a></p>

    <h2>Aktuální představení</h2>
    <ul>
        @foreach ($showings as $showing)
            <li>
                <a href="/predstaveni/{{ $showing->performance_id }}">{{ $showing->performance->name }}</a>,
                {{ $showing->starts_at->format('j. n. Y, H:i') }}
            </li>
        @endforeach
    </ul>
@endsection
