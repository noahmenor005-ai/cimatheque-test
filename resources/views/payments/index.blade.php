@extends('layouts.app')

@section('title', 'Paiements')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-black">Paiements</h1>
    <p class="text-slate-400">Suivi des paiements lies aux reservations.</p>
</div>

<div class="overflow-hidden rounded-lg border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/10 text-slate-300">
            <tr>
                <th class="p-3">Reference</th>
                <th class="p-3">Client</th>
                <th class="p-3">Film</th>
                <th class="p-3">Montant</th>
                <th class="p-3">Statut</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr class="border-t border-white/10">
                    <td class="p-3">{{ $payment->transaction_id ?: '#'.$payment->id }}</td>
                    <td class="p-3">{{ $payment->reservation?->user?->name ?: 'Invite' }}</td>
                    <td class="p-3">{{ $payment->reservation?->screening?->movie?->title ?: '-' }}</td>
                    <td class="p-3">{{ number_format($payment->amount, 2, ',', ' ') }} $</td>
                    <td class="p-3">{{ $payment->status }}</td>
                    <td class="p-3"><a class="text-rose-300" href="{{ route('payments.show', $payment) }}">Details</a></td>
                </tr>
            @empty
                <tr class="border-t border-white/10">
                    <td class="p-3 text-slate-400" colspan="6">Aucun paiement enregistre.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $payments->links() }}</div>
@endsection
