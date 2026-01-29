<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::inertia('/calendar', BookingCalendarController::class)->name('calendar');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::inertia('/trainers', TrainerController::class)->name('trainers.index');
    Route::resource('memberships', MembershipController::class);
});



use App\Http\Controllers\DashboardController;

