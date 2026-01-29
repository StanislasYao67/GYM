<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Coach;
use App\Models\Subscription;
use App\Models\Membership;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('admin');
    }

    /**
     * Obtenir tous les utilisateurs avec leurs détails
     */
    public function getAllUsers(Request $request)
    {
        $query = User::with(['coach', 'subscriptions.membership', 'activeSubscription']);
        
        // Filtrage par rôle
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }
        
        // Filtrage par statut
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Filtrage par type (coach, member, etc.)
        if ($request->has('type') && $request->type !== '') {
            switch ($request->type) {
                case 'coach':
                    $query->whereHas('coach');
                    break;
                case 'member':
                    $query->whereHas('subscriptions');
                    break;
                case 'admin':
                    $query->where('role', 'admin');
                    break;
                case 'user':
                    $query->where('role', 'user')->whereDoesntHave('coach');
                    break;
            }
        }
        
        // Recherche par nom ou email
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Transformer les données pour inclure les informations supplémentaires
        $users->getCollection()->transform(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'status' => $user->status,
                'created_at' => $user->created_at,
                'ban_reason' => $user->ban_reason,
                'banned_at' => $user->banned_at,
                'is_coach' => $user->isCoach(),
                'has_subscription' => $user->hasActiveSubscription(),
                'coach_details' => $user->coach,
                'subscription_details' => $user->activeSubscription,
                'user_type' => $this->getUserType($user)
            ];
        });
        
        return response()->json($users);
    }

    /**
     * Obtenir les statistiques globales
     */
    public function getStats()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'banned_users' => User::where('status', 'banned')->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'coach_users' => User::whereHas('coach')->count(),
            'member_users' => User::whereHas('subscriptions')->count(),
            'total_coaches' => Coach::count(),
            'active_coaches' => Coach::where('available', true)->count(),
            'total_subscriptions' => Subscription::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
        ];
        
        return response()->json($stats);
    }

    /**
     * Valider un utilisateur
     */
    public function validateUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        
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
     * Débannir un utilisateur
     */
    public function unbanUser($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'status' => 'active',
            'ban_reason' => null,
            'banned_at' => null,
        ]);
        
        return response()->json([
            'message' => 'Utilisateur débanni avec succès',
            'user' => $user
        ]);
    }

    /**
     * Promouvoir un utilisateur en admin
     */
    public function promoteToAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'admin']);
        
        return response()->json([
            'message' => 'Utilisateur promu administrateur avec succès',
            'user' => $user
        ]);
    }

    /**
     * Rétrograder un admin en utilisateur
     */
    public function demoteFromAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'user']);
        
        return response()->json([
            'message' => 'Administrateur rétrogradé avec succès',
            'user' => $user
        ]);
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Empêcher la suppression d'un admin par un autre admin
        if ($user->isAdmin()) {
            return response()->json([
                'message' => 'Impossible de supprimer un administrateur'
            ], 403);
        }
        
        $user->delete();
        
        return response()->json([
            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }

    /**
     * Déterminer le type d'utilisateur
     */
    private function getUserType($user)
    {
        if ($user->isAdmin()) {
            return 'Administrateur';
        } elseif ($user->isCoach()) {
            return 'Coach';
        } elseif ($user->hasActiveSubscription()) {
            return 'Membre';
        } else {
            return 'Utilisateur';
        }
    }
}
