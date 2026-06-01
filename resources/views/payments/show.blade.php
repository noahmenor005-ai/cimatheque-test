@extends('layouts.app')

@section('title', 'Paiement')

@section('content')
<div class="mx-auto max-w-3xl glass rounded-lg p-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-black">Paiement #{{ $payment->id }}</h1>
        <a class="rounded-lg border border-white/15 px-4 py-3 font-bold hover:bg-white/10" href="{{ route('payments.index') }}">Retour</a>
    </div>

    <dl class="grid gap-4 md:grid-cols-2">
        <div class="rounded-lg bg-white/5 p-4">
            <dt class="text-sm text-slate-400">Transaction</dt>
            <dd class="mt-1 font-bold">{{ $payment->transaction_id ?: '-' }}</dd>
        </div>
        <div class="rounded-lg bg-white/5 p-4">
            <dt class="text-sm text-slate-400">Fournisseur</dt>
            <dd class="mt-1 font-bold">{{ $payment->provider }}</dd>
        </div>
        <div class="rounded-lg bg-white/5 p-4">
            <dt class="text-sm text-slate-400">Montant</dt>
            <dd class="mt-1 font-bold">{{ number_format($payment->amount, 2, ',', ' ') }} $</dd>
        </div>
        <div class="rounded-lg bg-white/5 p-4">
            <dt class="text-sm text-slate-400">Statut</dt>
            <dd class="mt-1 font-bold">{{ $payment->status }}</dd>
        </div>
        <div class="rounded-lg bg-white/5 p-4 md:col-span-2">
            <dt class="text-sm text-slate-400">Reservation</dt>
            <dd class="mt-1 font-bold">
                {{ $payment->reservation?->screening?->movie?->title ?: '-' }}
                @if($payment->reservation)
                    <span class="text-slate-400">par {{ $payment->reservation->user?->name ?: 'Invite' }}</span>
                @endif
            </dd>
        </div>
    </dl>
</div>
@endsection
