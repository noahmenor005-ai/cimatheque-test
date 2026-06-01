<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Screening;

class ScreeningController extends Controller
{
    public function index()
    {
        return Screening::with(['movie', 'room'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->paginate(20);
    }

    public function show(Screening $screening)
    {
        return $screening->load(['movie', 'room']);
    }
}
