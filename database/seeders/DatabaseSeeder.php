<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Room;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);

        User::updateOrCreate(
            ['email' => 'admin@cinegestion.test'],
            ['name' => 'Administrateur', 'password' => Hash::make('password'), 'role' => User::ROLE_ADMINISTRATEUR]
        );

        User::updateOrCreate(
            ['email' => 'cashier@cinegestion.test'],
            ['name' => 'Caissier', 'password' => Hash::make('password'), 'role' => User::ROLE_CAISSIER]
        );

        User::updateOrCreate(
            ['email' => 'client@cinegestion.test'],
            ['name' => 'Client Demo', 'password' => Hash::make('password'), 'role' => User::ROLE_CLIENT, 'loyalty_points' => 25]
        );

        $roomA = Room::updateOrCreate(['name' => 'Salle Lumière'], ['type' => 'premium', 'seat_count' => 120, 'is_available' => true]);
        $roomB = Room::updateOrCreate(['name' => 'Salle Horizon'], ['type' => 'standard', 'seat_count' => 80, 'is_available' => true]);

        $movies = collect([
            ['title' => 'Nuit Rouge', 'genre' => 'Thriller', 'duration_minutes' => 112, 'description' => 'Un thriller urbain tendu au coeur de la ville.', 'age_rating' => '12+'],
            ['title' => 'Les Étoiles du Matin', 'genre' => 'Drame', 'duration_minutes' => 98, 'description' => 'Une histoire humaine sur la famille et les choix de vie.', 'age_rating' => 'Tous'],
            ['title' => 'Orbital 9', 'genre' => 'Science-fiction', 'duration_minutes' => 131, 'description' => 'Une mission spatiale bascule dans une course contre le temps.', 'age_rating' => '10+'],
        ])->map(fn ($data) => Movie::updateOrCreate(['title' => $data['title']], $data + ['is_active' => true]));

        foreach ($movies as $index => $movie) {
            $startsAt = now()->addDays($index + 1)->setTime(19, 30);

            Screening::updateOrCreate(
                ['movie_id' => $movie->id, 'room_id' => $index % 2 ? $roomA->id : $roomB->id, 'starts_at' => $startsAt],
                [
                    'ends_at' => $startsAt->copy()->addMinutes($movie->duration_minutes),
                    'base_price' => 8 + $index * 2,
                    'status' => 'open',
                ]
            );
        }
    }
}
