@extends('layouts.app')

@section('title', 'Ticket')

@section('content')
<div class="mx-auto max-w-3xl glass rounded-lg p-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black">{{ $reservation->screening->movie->title }}</h1>
            <p class="text-slate-400">{{ $reservation->screening->room->name }} · {{ $reservation->screening->starts_at->format('d/m/Y H:i') }}</p>
            <p class="mt-2 text-sm">Référence: {{ $reservation->reference }}</p>
        </div>
        <div class="rounded-lg bg-white p-4 text-slate-950">
            <div class="grid h-28 w-28 place-items-center border-4 border-slate-950 text-center text-xs font-black">QR<br>{{ substr($reservation->reference, 0, 8) }}</div>
        </div>
    </div>
    <div class="mt-6 grid gap-3 md:grid-cols-3">
        @foreach($reservation->tickets as $ticket)
            <div class="rounded-lg bg-white/5 p-4">
                <p class="text-sm text-slate-400">Place</p>
                <p class="text-2xl font-black">{{ $ticket->seat_label }}</p>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
        <strong>Total: {{ number_format($reservation->total_amount, 2) }}</strong>
        @if($reservation->payment_status !== 'paid')
            <form method="POST" action="{{ route('reservations.pay', $reservation) }}">
                @csrf
                <button class="btn-primary">Payer maintenant</button>
            </form>
        @endif
    </div>
</div>
@endsection
