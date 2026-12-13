@extends('layout')

@section('title', $performance->name)

@section('content')
    <h1>{{ $performance->name }}</h1>
    <img src="/images/{{ Str::slug($performance->name) }}.jpg" alt="{{ $performance->name }}" class="poster">

    <p>{{ $performance->description }}</p>

    <ul>
        <li>Žánr: {{ $performance->genre }}</li>
        <li>Délka: {{ $performance->duration }} minut</li>
        <li>Režie: {{ $performance->director }}</li>
    </ul>

    <h2>Hrají</h2>
    <ul>
        @foreach ($performance->actors as $actor)
            <li>{{ $actor->pivot->role }}: <a href="/herci/{{ $actor->id }}">{{ $actor->name }}</a></li>
        @endforeach
    </ul>

    <h2>Termíny</h2>
    <ul>
        @foreach ($showings as $showing)
            <li>
                {{ $showing->starts_at->format('j. n. Y, H:i') }}, {{ $showing->stage }}
                <a href="/objednavka/{{ $showing->id }}" class="button">Objednat</a>
            </li>
        @endforeach
    </ul>
@endsection
