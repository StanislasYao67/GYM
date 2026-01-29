<?php

use Illuminate\Http\Request;
use App\Http\Controllers\UserController;

// Routes d'authentification
Route::get('/test', function () {
    return response()->json(['message' => 'API works!']);
});

Route::post('/register', function (Request $request) {
    try {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        $data['password'] = bcrypt($data['password']);
        $data['status'] = 'pending'; // Les nouveaux utilisateurs doivent être validés
        
        $user = \App\Models\User::create($data);
        
        // Notifier les administrateurs
        try {
            \App\Models\Notification::createNewUserForAdmins($user);
        } catch (\Exception $notificationError) {
            \Log::error('Erreur lors de la création de la notification: ' . $notificationError->getMessage());
        }
        
        return response()->json([
            'user' => $user,
            'token' => 'mock-token-' . $user->id
        ], 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/login', function (Request $request) {
    try {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        // Simulation simple pour le test
        $user = \App\Models\User::where('email', $data['email'])->first();
        
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 401);
        }
        
        if ($user->status !== 'active') {
            return response()->json(['error' => 'Votre compte n\'est pas activé'], 401);
        }
        
        return response()->json([
            'user' => $user,
            'token' => 'mock-token-' . $user->id
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes pour les abonnements
Route::get('/memberships', function () {
    try {
        $memberships = \App\Models\Membership::with('user')->get();
        return response()->json($memberships);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/memberships', function (Request $request) {
    try {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan' => 'required|string|in:Standard,Premium,VIP',
            'type' => 'required|string|in:monthly,yearly',
            'price' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);
        
        $membership = \App\Models\Membership::create($data);
        return response()->json($membership, 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes pour les réservations
Route::get('/bookings', function () {
    try {
        $bookings = \App\Models\Booking::with(['user', 'bookable'])->get();
        return response()->json($bookings);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/bookings', function (Request $request) {
    try {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'bookable_id' => 'required|integer',
            'bookable_type' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'notes' => 'nullable|string'
        ]);
        
        $booking = \App\Models\Booking::create([
            ...$data,
            'status' => 'confirmed'
        ]);
        
        return response()->json($booking, 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes pour les coachs
Route::get('/trainers', function () {
    try {
        $trainers = \App\Models\Trainer::all();
        return response()->json($trainers);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes pour les équipements
Route::get('/equipment', function () {
    try {
        $equipment = \App\Models\Equipment::all();
        return response()->json($equipment);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes pour les cours
Route::get('/classes', function () {
    try {
        $classes = \App\Models\GymClass::with('trainer')->get();
        return response()->json($classes);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes pour les notifications
Route::get('/notifications', function () {
    try {
        $notifications = \App\Models\Notification::where('read', false)
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($notifications);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/notifications/{id}/read', function ($id) {
    try {
        $notification = \App\Models\Notification::findOrFail($id);
        $notification->read = true;
        $notification->save();
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Routes utilisateurs avec UserController
Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::put('/users/{id}/status', [UserController::class, 'updateStatus']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);
Route::get('/users/statistics', [UserController::class, 'statistics']);

// Route pour les statistiques du tableau de bord
Route::get('/dashboard/stats', function () {
    try {
        $stats = [
            'members' => \App\Models\User::count(),
            'bookings' => \App\Models\Booking::count(),
            'equipment' => \App\Models\Equipment::count(),
            'trainers' => \App\Models\Trainer::count(),
            'active_memberships' => \App\Models\Membership::where('status', 'active')->count(),
            'upcoming_bookings' => \App\Models\Booking::where('start_time', '>', now())->count()
        ];
        return response()->json($stats);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
