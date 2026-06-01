<?php

namespace App\Http\Controllers;

use App\Services\TmdbService;

class TmdbImportController extends Controller
{
    public function __invoke(TmdbService $tmdb)
    {
        $created = $tmdb->importPopular();

        return back()->with('status', "{$created} films importés depuis TMDB.");
    }
}
