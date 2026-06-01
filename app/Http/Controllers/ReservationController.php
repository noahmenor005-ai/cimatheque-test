<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use App\Models\Screening;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::with(['screening.movie', 'screening.room', 'user'])
            ->when(! $request->user()->hasRole([User::ROLE_ADMINISTRATEUR, User::ROLE_CAISSIER]), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(15);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        return view('reservations.create', [
            'screenings' => Screening::with(['movie', 'room'])
                ->whereIn('status', ['scheduled', 'open'])
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->get(),
        ]);
    }

    public function store(ReservationRequest $request, ReservationService $service)
    {
        $reservation = $service->reserve(
            Screening::findOrFail($request->integer('screening_id')),
            $request->input('seats'),
            $request->user()
        );

        return redirect()->route('reservations.show', $reservation)->with('status', 'Réservation créée.');
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        return view('reservations.show', ['reservation' => $reservation->load(['screening.movie', 'screening.room', 'tickets'])]);
    }

    public function pay(Reservation $reservation, ReservationService $service)
    {
        $this->authorize('view', $reservation);
        $service->confirmPayment($reservation);

        return back()->with('status', 'Paiement simulé confirmé.');
    }
}
