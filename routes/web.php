<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TripController::class, 'index'])->name('trips.index');
Route::get('/trips', [TripController::class, 'index'])->name('trips.list');
Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');

Route::middleware('auth')->group(function () {
    Route::get('/offer-ride', [TripController::class, 'create'])->name('trips.create');
    Route::post('/offer-ride', [TripController::class, 'store'])->name('trips.store');

    Route::get('/my-rides', [TripController::class, 'myRides'])->name('trips.my-rides');

    Route::post('/trips/{trip}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');

    Route::get('/dashboard', fn () => redirect()->route('trips.my-rides'))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
