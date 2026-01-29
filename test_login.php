<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Test simple de connexion à la base de données
try {
    // Trouver l'utilisateur admin
    $user = User::where('email', 'admin@gym.com')->first();
    
    if ($user) {
        echo "Utilisateur trouvé: " . $user->name . "\n";
        echo "Email: " . $user->email . "\n";
        echo "Rôle: " . $user->role . "\n";
        echo "Statut: " . $user->status . "\n";
        
        // Vérifier le mot de passe
        if (Hash::check('admin123', $user->password)) {
            echo "Mot de passe correct!\n";
            
            // Créer un token
            try {
                $token = $user->createToken('test-token')->plainTextToken;
                echo "Token créé: " . substr($token, 0, 20) . "...\n";
            } catch (Exception $e) {
                echo "Erreur création token: " . $e->getMessage() . "\n";
            }
        } else {
            echo "Mot de passe incorrect!\n";
        }
    } else {
        echo "Utilisateur non trouvé!\n";
    }
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
