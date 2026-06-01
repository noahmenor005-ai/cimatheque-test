<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovieRequest;
use App\Models\Movie;
use App\Services\TmdbService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        return Movie::query()
            ->when($request->search, fn ($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->where('is_active', true)
            ->latest()
            ->paginate(20);
    }

    public function store(MovieRequest $request)
    {
        return response()->json(Movie::create($request->validated()), 201);
    }

    public function show(Movie $movie)
    {
        $this->authorize('view', $movie);

        return $movie->load('screenings.room');
    }

    public function update(MovieRequest $request, Movie $movie)
    {
        $movie->update($request->validated());

        return $movie;
    }

    public function destroy(Movie $movie)
    {
        $this->authorize('delete', $movie);
        $movie->delete();

        return response()->noContent();
    }

    public function updatePoster(Movie $movie, TmdbService $tmdb)
    {
        $updatedMovie = $tmdb->updatePoster($movie);

        if (! $updatedMovie) {
            return response()->json([
                'message' => config('services.tmdb.token')
                    ? 'Aucune affiche trouvee pour ce film.'
                    : 'Le token TMDB n est pas configure.',
            ], 422);
        }

        return response()->json([
            'message' => 'Affiche mise a jour.',
            'movie' => $updatedMovie,
        ]);
    }

    public function updateMissingPosters(Request $request, TmdbService $tmdb)
    {
        if (! config('services.tmdb.token')) {
            return response()->json([
                'message' => 'Le token TMDB n est pas configure.',
            ], 422);
        }

        $validated = $request->validate([
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $updated = $tmdb->updateMissingPosters($validated['limit'] ?? 50);

        return response()->json([
            'message' => "{$updated} affiche(s) mise(s) a jour.",
            'updated' => $updated,
        ]);
    }
}
