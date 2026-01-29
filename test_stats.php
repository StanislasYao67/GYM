<?php

// Test des statistiques
$ch = curl_init('http://127.0.0.1:8000/api/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['email' => 'admin@gym.com', 'password' => 'admin123']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
$data = json_decode($response, true);
$token = $data['token'];
curl_close($ch);

echo "Token: {$token}\n\n";

// Récupérer tous les utilisateurs
$ch = curl_init('http://127.0.0.1:8000/api/users');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $token
]);
$response = curl_exec($ch);
$users = json_decode($response, true);
curl_close($ch);

echo "=== Statistiques calculées ===\n";
$totalUsers = count($users);
$activeUsers = count(array_filter($users, function($user) { return $user['status'] === 'active'; }));
$pendingUsers = count(array_filter($users, function($user) { return $user['status'] === 'pending'; }));
$bannedUsers = count(array_filter($users, function($user) { return $user['status'] === 'banned'; }));

echo "Total utilisateurs: {$totalUsers}\n";
echo "Utilisateurs actifs: {$activeUsers}\n";
echo "Utilisateurs en attente: {$pendingUsers}\n";
echo "Utilisateurs bannis: {$bannedUsers}\n\n";

echo "=== Détail des utilisateurs ===\n";
foreach ($users as $user) {
    $status = $user['status'];
    $icon = $status === 'active' ? '✅' : ($status === 'pending' ? '⏰' : '❌');
    echo "{$icon} {$user['name']} ({$user['email']}) - {$status}\n";
}
