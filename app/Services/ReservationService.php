<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Screening;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ReservationService
{
    public function reserve(Screening $screening, array $seats, ?User $user = null): Reservation
    {
        $seats = array_values(array_unique(array_map('strtoupper', $seats)));

        if ($seats === []) {
            throw new InvalidArgumentException('Veuillez choisir au moins une place.');
        }

        return DB::transaction(function () use ($screening, $seats, $user) {
            $screening = Screening::query()
                ->with('room')
                ->lockForUpdate()
                ->findOrFail($screening->id);

            if (! in_array($screening->status, ['scheduled', 'open'], true)) {
                throw new InvalidArgumentException('Cette séance n’est pas ouverte à la réservation.');
            }

            $takenSeats = Reservation::query()
                ->where('screening_id', $screening->id)
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->pluck('seats')
                ->flatten()
                ->map(fn ($seat) => strtoupper($seat))
                ->all();

            if (array_intersect($seats, $takenSeats)) {
                throw new InvalidArgumentException('Une ou plusieurs places sont déjà réservées.');
            }

            if (count($takenSeats) + count($seats) > $screening->room->seat_count) {
                throw new InvalidArgumentException('Capacité de salle insuffisante.');
            }

            $reservation = Reservation::create([
                'reference' => (string) Str::uuid(),
                'user_id' => $user?->id,
                'screening_id' => $screening->id,
                'seats' => $seats,
                'quantity' => count($seats),
                'total_amount' => round(((float) $screening->base_price) * count($seats), 2),
                'payment_status' => 'pending',
                'status' => 'pending',
                'expires_at' => now()->addMinutes(15),
            ]);

            foreach ($seats as $seat) {
                Ticket::create([
                    'reservation_id' => $reservation->id,
                    'seat_label' => $seat,
                    'qr_code' => (string) Str::uuid(),
                ]);
            }

            return $reservation->load(['screening.movie', 'screening.room', 'tickets']);
        });
    }

    public function confirmPayment(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation) {
            $reservation->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'expires_at' => null,
            ]);

            if ($reservation->user) {
                $points = (int) floor((float) $reservation->total_amount / 5);
                $reservation->user->increment('loyalty_points', $points);
                $reservation->user->loyaltyTransactions()->create([
                    'reservation_id' => $reservation->id,
                    'points' => $points,
                    'reason' => 'Réservation '.$reservation->reference,
                ]);
            }

            return $reservation->refresh();
        });
    }
}
