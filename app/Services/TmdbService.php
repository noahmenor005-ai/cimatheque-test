<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TmdbService
{
    private const POSTER_BASE_URL = 'https://image.tmdb.org/t/p/w500';

    public function importPopular(): int
    {
        $token = config('services.tmdb.token');

        if (! $token) {
            return 0;
        }

        $results = Http::withToken($token)
            ->acceptJson()
            ->get('https://api.themoviedb.org/3/movie/popular', [
                'language' => 'fr-FR',
                'page' => 1,
            ])
            ->throw()
            ->json('results', []);

        $created = 0;

        foreach ($results as $item) {
            $movie = Movie::updateOrCreate(
                ['tmdb_id' => $item['id']],
                [
                    'title' => $item['title'],
                    'slug' => Str::slug($item['title']).'-'.$item['id'],
                    'genre' => 'Import TMDB',
                    'duration_minutes' => 120,
                    'description' => $item['overview'] ?: 'Description à compléter.',
                    'release_date' => $item['release_date'] ?: null,
                    'poster_path' => $this->posterUrl($item['poster_path'] ?? null),
                    'popularity' => $item['popularity'] ?? 0,
                    'is_active' => true,
                ]
            );

            $created += $movie->wasRecentlyCreated ? 1 : 0;
        }

        return $created;
    }

    public function updatePoster(Movie $movie): ?Movie
    {
        $match = $this->findBestMatch($movie);

        if (! $match || empty($match['poster_path'])) {
            return null;
        }

        $payload = [
            'poster_path' => $this->posterUrl($match['poster_path']),
            'popularity' => $match['popularity'] ?? $movie->popularity,
        ];

        $tmdbId = $this->availableTmdbId($movie, $match);

        if ($tmdbId) {
            $payload['tmdb_id'] = $tmdbId;
        }

        $movie->forceFill($payload)->save();

        return $movie->refresh();
    }

    public function updateMissingPosters(int $limit = 50): int
    {
        $updated = 0;

        Movie::query()
            ->where(fn ($query) => $query
                ->whereNull('poster_path')
                ->orWhere('poster_path', ''))
            ->orderBy('title')
            ->limit($limit)
            ->get()
            ->each(function (Movie $movie) use (&$updated) {
                if ($this->updatePoster($movie)) {
                    $updated++;
                }
            });

        return $updated;
    }

    private function findBestMatch(Movie $movie): ?array
    {
        $token = config('services.tmdb.token');

        if (! $token) {
            return null;
        }

        if ($movie->tmdb_id) {
            $details = Http::withToken($token)
                ->acceptJson()
                ->get("https://api.themoviedb.org/3/movie/{$movie->tmdb_id}", [
                    'language' => 'fr-FR',
                ])
                ->throw()
                ->json();

            return $details ?: null;
        }

        $results = Http::withToken($token)
            ->acceptJson()
            ->get('https://api.themoviedb.org/3/search/movie', [
                'query' => $movie->title,
                'language' => 'fr-FR',
                'include_adult' => false,
                'year' => optional($movie->release_date)->format('Y'),
                'page' => 1,
            ])
            ->throw()
            ->json('results', []);

        return collect($results)
            ->filter(fn (array $result) => ! empty($result['poster_path']))
            ->sortByDesc('popularity')
            ->first();
    }

    private function posterUrl(?string $path): ?string
    {
        return $path ? self::POSTER_BASE_URL.$path : null;
    }

    private function availableTmdbId(Movie $movie, array $match): ?int
    {
        if ($movie->tmdb_id) {
            return null;
        }

        $tmdbId = $match['id'] ?? null;

        if (! $tmdbId) {
            return null;
        }

        $alreadyUsed = Movie::query()
            ->where('tmdb_id', $tmdbId)
            ->whereKeyNot($movie->getKey())
            ->exists();

        return $alreadyUsed ? null : (int) $tmdbId;
    }
}
