<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($validated)) {
            return response()->json([
                'message' => 'Identifiants incorrects'
            ], 401);
        }

        $user = Auth::user();
        
        // Vérifier si l'utilisateur est banni
        if ($user->status === 'banned') {
            return response()->json([
                'message' => 'Votre compte a été banni. Raison: ' . ($user->ban_reason ?? 'Non spécifiée')
            ], 403);
        }

        // Vérifier si l'utilisateur est en attente de validation
        if ($user->status === 'pending') {
            return response()->json([
                'message' => 'Votre compte est en attente de validation par l\'administrateur.',
                'requires_validation' => true
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Connexion réussie.',
            'requires_validation' => false
        ]);
    }

    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}
