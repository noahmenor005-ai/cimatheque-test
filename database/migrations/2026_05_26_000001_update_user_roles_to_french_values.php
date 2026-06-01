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

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'cashier', 'client', 'administrateur', 'caissier') NOT NULL DEFAULT 'client'");

        DB::table('users')
            ->where('role', 'admin')
            ->update(['role' => User::ROLE_ADMINISTRATEUR]);

        DB::table('users')
            ->where('role', 'cashier')
            ->update(['role' => User::ROLE_CAISSIER]);

        DB::statement("ALTER TABLE users MODIFY role ENUM('administrateur', 'caissier', 'client') NOT NULL DEFAULT 'client'");
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'cashier', 'client', 'administrateur', 'caissier') NOT NULL DEFAULT 'client'");

        DB::table('users')
            ->where('role', User::ROLE_ADMINISTRATEUR)
            ->update(['role' => 'admin']);

        DB::table('users')
            ->where('role', User::ROLE_CAISSIER)
            ->update(['role' => 'cashier']);

        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'cashier', 'client') NOT NULL DEFAULT 'client'");
    }
};
