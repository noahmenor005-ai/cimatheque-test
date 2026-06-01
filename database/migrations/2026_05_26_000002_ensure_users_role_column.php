<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', User::ROLES)->default(User::ROLE_CLIENT)->after('password')->index();
            });

            return;
        }

        DB::statement("ALTER TABLE users MODIFY role ENUM('administrateur', 'caissier', 'client') NOT NULL DEFAULT 'client'");
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE users MODIFY role ENUM('administrateur', 'caissier', 'client') NOT NULL DEFAULT 'administrateur'");
        }
    }
};
