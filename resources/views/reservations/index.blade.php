@extends('layouts.app')

@section('title', 'Réservations')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-3xl font-black">Réservations</h1>
    <a class="btn-primary" href="{{ route('reservations.create') }}">Réserver</a>
</div>
<div class="space-y-3">
    @foreach($reservations as $reservation)
        <a class="glass block rounded-lg p-4 hover:bg-white/10" href="{{ route('reservations.show', $reservation) }}">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <strong>{{ $reservation->screening->movie->title }}</strong>
                <span class="text-sm text-slate-400">{{ $reservation->reference }}</span>
            </div>
            <p class="text-sm text-slate-400">{{ $reservation->quantity }} place(s) · {{ $reservation->status }} · {{ $reservation->payment_status }}</p>
        </a>
    @endforeach
</div>
<div class="mt-6">{{ $reservations->links() }}</div>
@endsection
