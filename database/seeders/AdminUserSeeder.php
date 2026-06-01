<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => User::PRIMARY_ADMIN_EMAIL],
            [
                'name' => 'ADMIN',
                'password' => Hash::make('1234567890'),
                'role' => User::ROLE_ADMINISTRATEUR,
            ]
        );
    }
}
