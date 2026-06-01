<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScreeningRequest;
use App\Models\Movie;
use App\Models\Room;
use App\Models\Screening;

class ScreeningController extends Controller
{
    public function index()
    {
        $screenings = Screening::with(['movie', 'room'])->latest('starts_at')->paginate(15);

        return view('screenings.index', compact('screenings'));
    }

    public function upcomingScreenings()
    {
        $screenings = Screening::with(['movie', 'room'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get();

        return view('screenings.upcoming', compact('screenings'));
    }

    public function create()
    {
        return view('screenings.form', [
            'screening' => new Screening(),
            'movies' => Movie::orderBy('title')->get(),
            'rooms' => Room::orderBy('name')->get(),
        ]);
    }

    public function store(ScreeningRequest $request)
    {
        $data = $request->validated();
        $movie = Movie::findOrFail($data['movie_id']);
        $data['ends_at'] = date('Y-m-d H:i:s', strtotime($data['starts_at'].' +'.$movie->duration_minutes.' minutes'));
        Screening::create($data);

        return redirect()->route('screenings.index')->with('status', 'Séance planifiée.');
    }

    public function edit(Screening $screening)
    {
        return view('screenings.form', [
            'screening' => $screening,
            'movies' => Movie::orderBy('title')->get(),
            'rooms' => Room::orderBy('name')->get(),
        ]);
    }

    public function update(ScreeningRequest $request, Screening $screening)
    {
        $data = $request->validated();
        $movie = Movie::findOrFail($data['movie_id']);
        $data['ends_at'] = date('Y-m-d H:i:s', strtotime($data['starts_at'].' +'.$movie->duration_minutes.' minutes'));
        $screening->update($data);

        return redirect()->route('screenings.index')->with('status', 'Séance mise à jour.');
    }

    public function destroy(Screening $screening)
    {
        $screening->delete();

        return back()->with('status', 'Séance supprimée.');
    }
}
