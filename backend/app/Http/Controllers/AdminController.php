<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        // $this->middleware('admin'); // Temporairement désactivé pour test
    }

    /**
     * Obtenir tous les utilisateurs
     */
    public function getAllUsers(Request $request)
    {
        $query = User::query();
        
        // Filtrage par statut
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Recherche par nom ou email
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($users);
    }

    /**
     * Valider un utilisateur
     */
    public function validateUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        
        // TODO: Notifier l'utilisateur (résolu plus tard)
        // Notification::createWelcomeNotification($user->id);
        
        return response()->json([
            'message' => 'Utilisateur validé avec succès',
            'user' => $user
        ]);
    }

    /**
     * Bannir un utilisateur
     */
    public function banUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'ban_reason' => 'required|string|max:500',
        ]);

        $user->update([
            'status' => 'banned',
            'ban_reason' => $request->ban_reason,
            'banned_at' => now(),
        ]);
        
        return response()->json([
            'message' => 'Utilisateur banni avec succès',
            'user' => $user
        ]);
    }

    /**
     * Obtenir les statistiques
     */
    public function getStats()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'banned_users' => User::where('status', 'banned')->count(),
        ];
        
        return response()->json($stats);
    }
}
