<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\GymClassController;
use App\Http\Controllers\AdminController;

// Users
Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::put('/users/{user}', [UserController::class, 'update']);
Route::delete('/users/{user}', [UserController::class, 'destroy']);

// Memberships
Route::get('/memberships', [MembershipController::class, 'index']);
Route::post('/memberships', [MembershipController::class, 'store']);
Route::get('/memberships/{membership}', [MembershipController::class, 'show']);
Route::put('/memberships/{membership}', [MembershipController::class, 'update']);
Route::delete('/memberships/{membership}', [MembershipController::class, 'destroy']);

// Bookings
Route::get('/bookings', [BookingController::class, 'index']);
Route::post('/bookings', [BookingController::class, 'store']);
Route::get('/bookings/{booking}', [BookingController::class, 'show']);
Route::put('/bookings/{booking}', [BookingController::class, 'update']);
Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);

// Equipment
Route::get('/equipment', [EquipmentController::class, 'index']);
Route::post('/equipment', [EquipmentController::class, 'store']);
Route::get('/equipment/{equipment}', [EquipmentController::class, 'show']);
Route::put('/equipment/{equipment}', [EquipmentController::class, 'update']);
Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy']);

// Trainers
Route::get('/trainers', [TrainerController::class, 'index']);
Route::post('/trainers', [TrainerController::class, 'store']);
Route::get('/trainers/{trainer}', [TrainerController::class, 'show']);
Route::put('/trainers/{trainer}', [TrainerController::class, 'update']);
Route::delete('/trainers/{trainer}', [TrainerController::class, 'destroy']);

// Gym Classes
Route::get('/gym-classes', [GymClassController::class, 'index']);
Route::post('/gym-classes', [GymClassController::class, 'store']);
Route::get('/gym-classes/{gymClass}', [GymClassController::class, 'show']);
Route::put('/gym-classes/{gymClass}', [GymClassController::class, 'update']);
Route::delete('/gym-classes/{gymClass}', [GymClassController::class, 'destroy']);

// Routes publiques pour l'authentification
Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy']);
Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);

Route::middleware('auth:sanctum')->get('/me', [App\Http\Controllers\Auth\MeController::class, '__invoke']);

// Inclure les routes admin simples
include __DIR__.'/simple_admin.php';

// Routes administratives (temporairement sans middleware admin pour test)
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'getAllUsers']);
    Route::get('/stats', [AdminController::class, 'getStats']);
    Route::post('/users/{id}/validate', [AdminController::class, 'validateUser']);
    Route::post('/users/{id}/ban', [AdminController::class, 'banUser']);
});
