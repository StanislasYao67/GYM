<?php

// Route simple pour l'admin - sans middleware complexe
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::prefix('simple-admin')->group(function () {
    Route::get('/users', [AdminController::class, 'getAllUsers']);
    Route::get('/stats', [AdminController::class, 'getStats']);
    Route::post('/users/{id}/validate', [AdminController::class, 'validateUser']);
    Route::post('/users/{id}/ban', [AdminController::class, 'banUser']);
});
