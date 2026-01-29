<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

// Routes publiques d'authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées (nécessitent une authentification)
Route::middleware('auth:sanctum')->group(function () {
    
    // Routes utilisateur
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    
    // Routes admin (nécessitent le rôle admin)
    Route::prefix('admin')->group(function () {
        
        // Statistiques
        Route::get('/stats', [AdminController::class, 'getStats']);
        
        // Gestion des utilisateurs
        Route::get('/users', [AdminController::class, 'getAllUsers']);
        Route::post('/users/{id}/validate', [AdminController::class, 'validateUser']);
        Route::post('/users/{id}/ban', [AdminController::class, 'banUser']);
        Route::post('/users/{id}/unban', [AdminController::class, 'unbanUser']);
        Route::post('/users/{id}/promote', [AdminController::class, 'promoteToAdmin']);
        Route::post('/users/{id}/demote', [AdminController::class, 'demoteFromAdmin']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
        
        // Routes CRUD utilisateurs (compatibilité avec frontend existant)
        Route::get('/users/{id}', [UserController::class, 'show']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::post('/users', [UserController::class, 'store']);
    });
});
