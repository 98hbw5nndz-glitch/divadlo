@extends('layout')

@section('title', 'Objednávka')

@section('content')
    <h1>Objednávka vstupenek</h1>
    <p>{{ $showing->performance->name }}, {{ $showing->starts_at->format('j. n. Y, H:i') }}</p>

    <form method="POST" action="/objednavka/{{ $showing->id }}">
        {{-- skrytý token, aby formulář nešel odeslat z cizího webu --}}
        @csrf

        <label for="name">Jméno</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label for="email">E-mail</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="tickets">Počet vstupenek</label>
        <input type="number" name="tickets" id="tickets" value="{{ old('tickets', 1) }}">
        @error('tickets') <p class="error">{{ $message }}</p> @enderror

        <button type="submit">Objednat</button>
    </form>
@endsection
