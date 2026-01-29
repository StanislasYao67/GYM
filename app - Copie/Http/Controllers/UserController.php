<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Filtrage par rôle
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }
        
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
        
        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:user,admin',
            'status' => 'required|in:pending,active,banned',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return response()->json($user, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,'.$id,
            'password' => 'sometimes|required|string|min:6',
            'role' => 'sometimes|required|in:user,admin',
            'status' => 'sometimes|required|in:pending,active,banned',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updateData = [];
        
        if ($request->has('name')) $updateData['name'] = $request->name;
        if ($request->has('email')) $updateData['email'] = $request->email;
        if ($request->has('password')) $updateData['password'] = Hash::make($request->password);
        if ($request->has('role')) $updateData['role'] = $request->role;
        if ($request->has('status')) $updateData['status'] = $request->status;
        
        // Gérer le bannissement
        if ($request->has('status') && $request->status === 'banned') {
            $updateData['ban_reason'] = $request->ban_reason ?? 'Violation des conditions d\'utilisation';
            $updateData['banned_at'] = now();
        } elseif ($request->has('status') && $request->status !== 'banned') {
            $updateData['ban_reason'] = null;
            $updateData['banned_at'] = null;
        }

        $user->update($updateData);
        
        return response()->json($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return response()->json(null, 204);
    }

    /**
     * Valider un utilisateur
     */
    public function validateUser(string $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'active']);
        
        return response()->json($user);
    }

    /**
     * Bannir un utilisateur
     */
    public function banUser(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'ban_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update([
            'status' => 'banned',
            'ban_reason' => $request->ban_reason,
            'banned_at' => now(),
        ]);
        
        return response()->json($user);
    }

    /**
     * Débannir un utilisateur
     */
    public function unbanUser(string $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'status' => 'active',
            'ban_reason' => null,
            'banned_at' => null,
        ]);
        
        return response()->json($user);
    }
}
