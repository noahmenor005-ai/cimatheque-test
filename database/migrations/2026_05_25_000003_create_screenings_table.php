<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->index();
            $table->decimal('base_price', 10, 2);
            $table->enum('status', ['scheduled', 'open', 'sold_out', 'cancelled', 'finished'])->default('scheduled')->index();
            $table->timestamps();

            $table->unique(['room_id', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screenings');
    }
};
