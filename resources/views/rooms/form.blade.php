@extends('layouts.app')

@section('title', $room->exists ? 'Modifier salle' : 'Ajouter salle')

@section('content')
<div class="mx-auto max-w-xl glass rounded-lg p-6">
    <h1 class="mb-6 text-3xl font-black">{{ $room->exists ? 'Modifier salle' : 'Ajouter salle' }}</h1>
    <form method="POST" action="{{ $room->exists ? route('rooms.update', $room) : route('rooms.store') }}" class="space-y-4">
        @csrf
        @if($room->exists) @method('PUT') @endif
        <input class="input" name="name" placeholder="Nom" value="{{ old('name', $room->name) }}" required>
        <select class="input" name="type" required>
            @foreach(['standard', 'vip', 'imax', 'premium'] as $type)
                <option value="{{ $type }}" @selected(old('type', $room->type) === $type)>{{ strtoupper($type) }}</option>
            @endforeach
        </select>
        <input class="input" name="seat_count" type="number" placeholder="Nombre de sièges" value="{{ old('seat_count', $room->seat_count) }}" required>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $room->is_available ?? true))> Disponible</label>
        <button class="btn-primary w-full">Enregistrer</button>
    </form>
</div>
@endsection
