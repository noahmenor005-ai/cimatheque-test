<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ScreeningController;
use App\Http\Controllers\Api\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('movies', MovieController::class)->only(['index', 'show'])->names('api.movies');
Route::apiResource('screenings', ScreeningController::class)->only(['index', 'show'])->names('api.screenings');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('reservations', ReservationController::class)->only(['index', 'store', 'show'])->names('api.reservations');
});

Route::middleware(['auth:sanctum', 'role:'.User::ROLE_ADMINISTRATEUR])->group(function () {
    Route::post('/movies/posters/update-missing', [MovieController::class, 'updateMissingPosters'])->name('api.movies.posters.update-missing');
    Route::post('/movies/{movie}/poster/update', [MovieController::class, 'updatePoster'])->name('api.movies.poster.update');
    Route::apiResource('movies', MovieController::class)->except(['index', 'show'])->names('api.movies');
    Route::apiResource('users', UserController::class)->only(['index', 'show'])->names('api.users');
});
