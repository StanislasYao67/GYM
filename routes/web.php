<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-auth', function () {
    return view('auth_test');
});

// Routes d'authentification
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes administratives (nécessitent authentification et rôle admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'getAllUsers']);
    Route::get('/stats', [AdminController::class, 'getStats']);
    Route::post('/users/{id}/validate', [AdminController::class, 'validateUser']);
    Route::post('/users/{id}/ban', [AdminController::class, 'banUser']);
    Route::post('/users/{id}/unban', [AdminController::class, 'unbanUser']);
    Route::post('/users/{id}/promote-admin', [AdminController::class, 'promoteToAdmin']);
    Route::post('/users/{id}/demote-admin', [AdminController::class, 'demoteFromAdmin']);
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

