@extends('layouts.app')

@section('title', 'Séances')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-black">Séances</h1>
    <a class="btn-primary" href="{{ route('screenings.create') }}">Planifier</a>
</div>
<div class="overflow-hidden rounded-lg border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/10 text-slate-300">
            <tr><th class="p-3">Film</th><th class="p-3">Salle</th><th class="p-3">Horaire</th><th class="p-3">Prix</th><th class="p-3">Statut</th><th class="p-3"></th></tr>
        </thead>
        <tbody>
            @foreach($screenings as $screening)
                <tr class="border-t border-white/10">
                    <td class="p-3">{{ $screening->movie->title }}</td>
                    <td class="p-3">{{ $screening->room->name }}</td>
                    <td class="p-3">{{ $screening->starts_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ number_format($screening->base_price, 2) }}</td>
                    <td class="p-3">{{ $screening->status }}</td>
                    <td class="p-3"><a class="text-rose-300" href="{{ route('screenings.edit', $screening) }}">Modifier</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $screenings->links() }}</div>
@endsection
