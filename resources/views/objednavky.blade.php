@extends('layout')

@section('title', 'Přijaté objednávky')

@section('content')
    <h1>Přijaté objednávky</h1>

    <ul>
        @foreach ($orders as $order)
            <li>
                {{ $order->name }} ({{ $order->email }}):
                {{ $order->tickets }}× {{ $order->showing->performance->name }},
                {{ $order->showing->starts_at->format('j. n. Y, H:i') }}
            </li>
        @endforeach
    </ul>
@endsection
