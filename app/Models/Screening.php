<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screening extends Model
{
    use HasFactory;

    protected $fillable = ['movie_id', 'room_id', 'starts_at', 'ends_at', 'base_price', 'status'];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'base_price' => 'decimal:2',
    ];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function availableSeats(): int
    {
        $reserved = $this->reservations()
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->sum('quantity');

        return max(0, $this->room->seat_count - $reserved);
    }

    public function reservedSeats(): array
    {
        return $this->reservations()
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->pluck('seats')
            ->flatten()
            ->filter()
            ->map(fn ($seat) => strtoupper((string) $seat))
            ->values()
            ->all();
    }
}
