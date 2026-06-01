<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
        return Reservation::with(['screening.movie', 'tickets'])
            ->when(! $request->user()->hasRole([User::ROLE_ADMINISTRATEUR, User::ROLE_CAISSIER]), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(20);
    }

    public function store(ReservationRequest $request, ReservationService $service)
    {
        $reservation = $service->reserve(
            Screening::findOrFail($request->integer('screening_id')),
            $request->input('seats'),
            $request->user()
        );

        return response()->json($reservation, 201);
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        return $reservation->load(['screening.movie', 'screening.room', 'tickets']);
    }
}
