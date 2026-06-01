<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->string('slug')->unique();
            $table->string('genre')->index();
            $table->unsignedSmallInteger('duration_minutes');
            $table->text('description');
            $table->date('release_date')->nullable();
            $table->string('age_rating', 20)->nullable();
            $table->string('poster_path')->nullable();
            $table->string('trailer_url')->nullable();
            $table->unsignedBigInteger('tmdb_id')->nullable()->unique();
            $table->decimal('popularity', 8, 2)->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
