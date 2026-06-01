<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payments.index', [
            'payments' => Payment::with(['reservation.user', 'reservation.screening.movie'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function show(Payment $payment)
    {
        return view('payments.show', [
            'payment' => $payment->load(['reservation.user', 'reservation.screening.movie']),
        ]);
    }
}
