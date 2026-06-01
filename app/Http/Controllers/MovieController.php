<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $movies = Movie::query()
            ->when($request->search, fn ($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->when($request->genre, fn ($q, $genre) => $q->where('genre', $genre))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('movies.index', compact('movies'));
    }

    public function create()
    {
        return view('movies.form', ['movie' => new Movie()]);
    }

    public function store(MovieRequest $request)
    {
        Movie::create($this->movieData($request));

        return redirect()->route('movies.index')->with('status', 'Film ajouté.');
    }

    public function edit(Movie $movie)
    {
        $this->authorize('update', $movie);

        return view('movies.form', compact('movie'));
    }

    public function update(MovieRequest $request, Movie $movie)
    {
        $movie->update($this->movieData($request, $movie));

        return redirect()->route('movies.index')->with('status', 'Film mis à jour.');
    }

    public function destroy(Movie $movie)
    {
        $this->authorize('delete', $movie);
        $movie->delete();

        return back()->with('status', 'Film supprimé.');
    }

    private function movieData(MovieRequest $request, ?Movie $movie = null): array
    {
        $data = $request->validated();
        unset($data['poster_image']);

        if ($request->hasFile('poster_image')) {
            $path = $request->file('poster_image')->store('movie-posters', 'public');
            $data['poster_path'] = Storage::url($path);

            if ($movie && $this->isStoredPoster($movie->poster_path)) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $movie->poster_path));
            }
        }

        return $data;
    }

    private function isStoredPoster(?string $posterPath): bool
    {
        return $posterPath && str_starts_with($posterPath, '/storage/movie-posters/');
    }
}
