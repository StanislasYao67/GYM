<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Test du système d'authentification ===\n\n";

// Test 1: Vérifier que l'admin existe
$admin = User::where('email', 'admin@gym.com')->first();
if ($admin) {
    echo "✓ Admin trouvé: {$admin->name} ({$admin->email})\n";
    echo "  - Rôle: {$admin->role}\n";
    echo "  - Statut: {$admin->status}\n";
    echo "  - Est admin: " . ($admin->isAdmin() ? 'Oui' : 'Non') . "\n";
} else {
    echo "✗ Admin non trouvé\n";
}

echo "\n";

// Test 2: Vérifier que l'utilisateur test existe
$testUser = User::where('email', 'test@gym.com')->first();
if ($testUser) {
    echo "✓ Utilisateur test trouvé: {$testUser->name} ({$testUser->email})\n";
    echo "  - Rôle: {$testUser->role}\n";
    echo "  - Statut: {$testUser->status}\n";
    echo "  - En attente: " . ($testUser->isPending() ? 'Oui' : 'Non') . "\n";
    echo "  - Actif: " . ($testUser->isActive() ? 'Oui' : 'Non') . "\n";
} else {
    echo "✗ Utilisateur test non trouvé\n";
}

echo "\n";

// Test 3: Simulation de connexion admin
echo "=== Test de connexion admin ===\n";
$adminCredentials = [
    'email' => 'admin@gym.com',
    'password' => 'admin123'
];

$adminCheck = User::where('email', $adminCredentials['email'])->first();
if ($adminCheck && Hash::check($adminCredentials['password'], $adminCheck->password)) {
    echo "✓ Connexion admin réussie\n";
    if ($adminCheck->isActive()) {
        echo "✓ Admin peut se connecter (statut actif)\n";
    } else {
        echo "✗ Admin ne peut pas se connecter (statut: {$adminCheck->status})\n";
    }
} else {
    echo "✗ Connexion admin échouée\n";
}

echo "\n";

// Test 4: Simulation de connexion utilisateur test
echo "=== Test de connexion utilisateur test ===\n";
$testCredentials = [
    'email' => 'test@gym.com',
    'password' => 'test123'
];

$testCheck = User::where('email', $testCredentials['email'])->first();
if ($testCheck && Hash::check($testCredentials['password'], $testCheck->password)) {
    echo "✓ Identifiants utilisateur test valides\n";
    if ($testCheck->isActive()) {
        echo "✓ Utilisateur peut se connecter (statut actif)\n";
    } elseif ($testCheck->isPending()) {
        echo "⚠ Utilisateur ne peut pas se connecter (statut: en attente de validation)\n";
        echo "  - L'utilisateur doit être validé par un admin\n";
    } else {
        echo "✗ Utilisateur ne peut pas se connecter (statut: {$testCheck->status})\n";
    }
} else {
    echo "✗ Identifiants utilisateur test invalides\n";
}

echo "\n=== Instructions pour résoudre le problème ===\n";
echo "1. Connectez-vous en tant qu'admin: admin@gym.com / admin123\n";
echo "2. Accédez à la route d'administration pour valider les utilisateurs\n";
echo "3. Validez l'utilisateur test@gym.com\n";
echo "4. L'utilisateur pourra alors se connecter\n";

echo "\n=== Routes API disponibles ===\n";
echo "POST /register - Inscription\n";
echo "POST /login - Connexion\n";
echo "POST /logout - Déconnexion\n";
echo "GET /admin/users - Liste des utilisateurs (admin)\n";
echo "POST /admin/users/{id}/validate - Valider un utilisateur (admin)\n";
