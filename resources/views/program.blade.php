@extends('layout')

@section('title', 'Program')

@section('content')
    <h1>Náš program</h1>

    <ul>
        @foreach ($showings as $showing)
            <li>
                <img src="/images/{{ Str::slug($showing->performance->name) }}.jpg" alt="{{ $showing->performance->name }}">
                {{ $showing->starts_at->format('j. n. Y, H:i') }}
                <a href="/predstaveni/{{ $showing->performance_id }}">{{ $showing->performance->name }}</a>,
                {{ $showing->stage }}
                <a href="/objednavka/{{ $showing->id }}" class="button">Objednat</a>
            </li>
        @endforeach
    </ul>
@endsection
