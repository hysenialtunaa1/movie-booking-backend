<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// ADMIN
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\TheatreController;
use App\Http\Controllers\Admin\AuditoriumController;

// USER
use App\Http\Controllers\User\MovieBrowseController;
use App\Http\Controllers\User\ShowtimeController as UserShowtimeController;
use App\Http\Controllers\User\SeatController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\PaymentController;

Route::get('/', fn () => view('welcome'))->name('home');

/*
| USER (PUBLIC)
*/
Route::get('/movies', [MovieBrowseController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieBrowseController::class, 'show'])->name('movies.show');
Route::get('/movies/{movie}/showtimes', [UserShowtimeController::class, 'index'])->name('user.showtimes.index');

/*
| AUTH
*/
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // seats -> checkout -> payment
    Route::get('/showtimes/{showtime}/seats', [SeatController::class, 'index'])->name('seats.index');
    Route::post('/showtimes/{showtime}/seats', [SeatController::class, 'reserve'])->name('seats.reserve');

  Route::get('/checkout/{booking}', [CheckoutController::class, 'show'])->name('checkout.show');



    Route::get('/payment/{booking}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{booking}', [PaymentController::class, 'pay'])->name('payment.pay');
});

/*
| ADMIN
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('movies', AdminMovieController::class);
        Route::resource('theatres', TheatreController::class);
        Route::resource('auditoriums', AuditoriumController::class);

        // vetëm nëse ekziston Admin\ShowtimeController
        // Route::resource('showtimes', \App\Http\Controllers\Admin\ShowtimeController::class);
    });

require __DIR__.'/auth.php';
