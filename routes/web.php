<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\TmdbImportController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('movies', MovieController::class)->except(['show']);
    Route::get('/screenings/upcoming', [ScreeningController::class, 'upcomingScreenings'])
        ->name('screenings.upcoming')
        ->middleware('role:'.User::ROLE_ADMINISTRATEUR.','.User::ROLE_CAISSIER);
    Route::resource('screenings', ScreeningController::class)->except(['show'])->middleware('role:'.User::ROLE_ADMINISTRATEUR.','.User::ROLE_CAISSIER);
    Route::resource('rooms', RoomController::class)->except(['show'])->middleware('role:'.User::ROLE_ADMINISTRATEUR);
    Route::resource('reservations', ReservationController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/reservations/{reservation}/pay', [ReservationController::class, 'pay'])->name('reservations.pay');

    Route::middleware('role:'.User::ROLE_ADMINISTRATEUR)->group(function () {
        Route::get('/admin/dashboard', DashboardController::class)->name('admin.dashboard');
        Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
        Route::resource('payments', PaymentController::class)->only(['index', 'show']);
        Route::get('/configuration', ConfigurationController::class)->name('configuration.index');
        Route::post('/tmdb/import', TmdbImportController::class)->name('tmdb.import');
    });
});
