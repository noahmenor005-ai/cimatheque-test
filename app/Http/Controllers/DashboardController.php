<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Reservation;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'revenue' => Reservation::where('payment_status', 'paid')->sum('total_amount'),
            'tickets' => Reservation::where('status', 'confirmed')->sum('quantity'),
            'movies' => Movie::count(),
            'clients' => User::where('role', User::ROLE_CLIENT)->count(),
        ];

        $todayScreenings = Screening::with(['movie', 'room'])
            ->whereBetween('starts_at', [now()->startOfDay(), now()->endOfDay()])
            ->whereIn('status', ['scheduled', 'open'])
            ->orderBy('starts_at')
            ->get();

        $popularMovies = Movie::query()
            ->select('movies.title', DB::raw('COALESCE(SUM(reservations.quantity), 0) as tickets'))
            ->leftJoin('screenings', 'screenings.movie_id', '=', 'movies.id')
            ->leftJoin('reservations', 'reservations.screening_id', '=', 'screenings.id')
            ->groupBy('movies.id', 'movies.title')
            ->orderByDesc('tickets')
            ->limit(5)
            ->get();

        $upcomingScreenings = Screening::with(['movie', 'room'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(8)
            ->get();

        return view('dashboard', compact('stats', 'todayScreenings', 'popularMovies', 'upcomingScreenings'));
    }
}
