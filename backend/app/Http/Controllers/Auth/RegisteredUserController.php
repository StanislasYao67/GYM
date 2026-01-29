<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Membership;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'membership_type' => 'Standard',
            'role' => 'user',
            'status' => 'pending' // En attente de validation admin
        ]);

        // Créer automatiquement un abonnement pour le nouvel utilisateur
        Membership::create([
            'user_id' => $user->id,
            'plan' => 'Standard',
            'type' => 'monthly',
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
            'price' => 29.99
        ]);

        // Créer un token pour l'utilisateur
        $token = $user->createToken('auth_token')->plainTextToken;

        // TODO: Notifier les administrateurs (résolu plus tard)
        // Notification::createNewUserForAdmins($user);

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Inscription réussie. En attente de validation par l\'administrateur.'
        ], 201);
    }
}
