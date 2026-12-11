@extends('layout')

@section('title', 'Herci')

@section('content')
    <h1>Tým herců</h1>
    <p>Seznamte se s lidmi, kteří tvoří naše představení.</p>

    <ul class="actors">
        @foreach ($actors as $actor)
            <li>
                <a href="/herci/{{ $actor->id }}">
                    <img src="/images/herec.svg" alt="">
                    {{ $actor->name }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection
