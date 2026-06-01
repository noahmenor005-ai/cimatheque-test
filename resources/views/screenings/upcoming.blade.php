@extends('layouts.app')

@section('title', 'Prochaines seances')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-black">Prochaines seances</h1>
    <a class="btn-primary" href="{{ route('screenings.index') }}">Toutes les seances</a>
</div>

<div class="overflow-hidden rounded-lg border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/10 text-slate-300">
            <tr>
                <th class="p-3">Film</th>
                <th class="p-3">Salle</th>
                <th class="p-3">Horaire</th>
                <th class="p-3">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($screenings as $screening)
                <tr class="border-t border-white/10">
                    <td class="p-3">{{ $screening->movie->title }}</td>
                    <td class="p-3">{{ $screening->room->name }}</td>
                    <td class="p-3">{{ $screening->starts_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ $screening->status }}</td>
                </tr>
            @empty
                <tr class="border-t border-white/10">
                    <td class="p-3 text-slate-400" colspan="4">Aucune seance a venir.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
