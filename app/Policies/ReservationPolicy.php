<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function view(User $user, Reservation $reservation): bool
    {
        return $user->hasRole([User::ROLE_ADMINISTRATEUR, User::ROLE_CAISSIER]) || $reservation->user_id === $user->id;
    }

    public function validateTicket(User $user): bool
    {
        return $user->hasRole([User::ROLE_ADMINISTRATEUR, User::ROLE_CAISSIER]);
    }
}
