<?php

namespace App\Policies;

use App\Models\Movie;
use App\Models\User;

class MoviePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Movie $movie): bool
    {
        return $movie->is_active || $user?->hasRole([User::ROLE_ADMINISTRATEUR, User::ROLE_CAISSIER]);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Movie $movie): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Movie $movie): bool
    {
        return $user->isAdmin() && $movie->screenings()->doesntExist();
    }
}
