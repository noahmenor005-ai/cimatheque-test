<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'genre',
        'duration_minutes',
        'description',
        'release_date',
        'age_rating',
        'poster_path',
        'trailer_url',
        'tmdb_id',
        'popularity',
        'is_active',
    ];

    protected $casts = [
        'release_date' => 'date',
        'is_active' => 'boolean',
        'popularity' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (Movie $movie) {
            if (! $movie->slug) {
                $movie->slug = Str::slug($movie->title).'-'.Str::lower(Str::random(6));
            }
        });
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }
}
