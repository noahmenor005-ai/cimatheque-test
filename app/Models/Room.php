<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'seat_count', 'seat_map', 'is_available'];

    protected $casts = [
        'seat_map' => 'array',
        'is_available' => 'boolean',
    ];

    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    public function seatLabels(): array
    {
        if (is_array($this->seat_map) && $this->seat_map !== []) {
            return collect($this->seat_map)
                ->flatten()
                ->filter()
                ->map(fn ($seat) => strtoupper((string) $seat))
                ->values()
                ->all();
        }

        $labels = [];
        $seatsPerRow = 10;

        for ($index = 0; $index < $this->seat_count; $index++) {
            $row = $this->rowLabel(intdiv($index, $seatsPerRow));
            $number = ($index % $seatsPerRow) + 1;
            $labels[] = $row.$number;
        }

        return $labels;
    }

    private function rowLabel(int $index): string
    {
        $label = '';

        do {
            $label = chr(65 + ($index % 26)).$label;
            $index = intdiv($index, 26) - 1;
        } while ($index >= 0);

        return $label;
    }
}
