@extends('layouts.app')

@section('title', 'Réserver')

@section('content')
<div class="mx-auto max-w-2xl glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">Réserver des billets</h1>
    <form method="POST" action="{{ route('reservations.store') }}" class="space-y-4">
        @csrf
        <select class="input" name="screening_id" required>
            @foreach($screenings as $screening)
                <option value="{{ $screening->id }}">{{ $screening->movie->title }} · {{ $screening->room->name }} · {{ $screening->starts_at->format('d/m/Y H:i') }}</option>
            @endforeach
        </select>
        <input class="input" name="seats[]" placeholder="Place 1, exemple A1" required>
        <input class="input" name="seats[]" placeholder="Place 2, optionnel">
        <input class="input" name="seats[]" placeholder="Place 3, optionnel">
        <button class="btn-primary w-full">Créer la réservation</button>
    </form>
</div>
@endsection
