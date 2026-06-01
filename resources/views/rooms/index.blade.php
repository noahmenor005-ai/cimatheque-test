@extends('layouts.app')

@section('title', 'Salles')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-black">Salles</h1>
    <a class="btn-primary" href="{{ route('rooms.create') }}">Ajouter</a>
</div>
<div class="grid gap-4 md:grid-cols-3">
    @foreach($rooms as $room)
        <div class="glass rounded-lg p-5">
            <h2 class="text-xl font-black">{{ $room->name }}</h2>
            <p class="text-slate-400">{{ strtoupper($room->type) }} · {{ $room->seat_count }} sièges</p>
            <p class="mt-2 text-sm {{ $room->is_available ? 'text-emerald-300' : 'text-rose-300' }}">{{ $room->is_available ? 'Disponible' : 'Indisponible' }}</p>
            <div class="mt-4 flex gap-2">
                <a class="rounded-lg border border-white/15 px-3 py-2 text-sm" href="{{ route('rooms.edit', $room) }}">Modifier</a>
                <form method="POST" action="{{ route('rooms.destroy', $room) }}">
                    @csrf @method('DELETE')
                    <button class="rounded-lg border border-rose-400/30 px-3 py-2 text-sm text-rose-200">Supprimer</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-6">{{ $rooms->links() }}</div>
@endsection
