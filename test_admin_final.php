<?php

// Test connexion admin
$loginUrl = 'http://127.0.0.1:8000/api/login';
$loginData = [
    'email' => 'admin@gym.com',
    'password' => 'admin123'
];

$ch = curl_init($loginUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($loginData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$loginResponse = curl_exec($ch);
$loginHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "=== Connexion Admin ===\n";
echo "HTTP Code: {$loginHttpCode}\n";
echo "Response: {$loginResponse}\n\n";

if ($loginHttpCode === 200) {
    $loginData = json_decode($loginResponse, true);
    $token = $loginData['token'];
    
    // Test récupération des utilisateurs
    $usersUrl = 'http://127.0.0.1:8000/api/admin/users';
    $ch = curl_init($usersUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    $usersResponse = curl_exec($ch);
    $usersHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "=== Liste des utilisateurs ===\n";
    echo "HTTP Code: {$usersHttpCode}\n";
    echo "Response: {$usersResponse}\n\n";
    
    // Test récupération des statistiques
    $statsUrl = 'http://127.0.0.1:8000/api/admin/stats';
    $ch = curl_init($statsUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    $statsResponse = curl_exec($ch);
    $statsHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "=== Statistiques ===\n";
    echo "HTTP Code: {$statsHttpCode}\n";
    echo "Response: {$statsResponse}\n\n";
    
    // Test validation de l'utilisateur ID 9
    $validateUrl = 'http://127.0.0.1:8000/api/admin/users/9/validate';
    $ch = curl_init($validateUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ]);
    
    $validateResponse = curl_exec($ch);
    $validateHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "=== Validation utilisateur ID 9 ===\n";
    echo "HTTP Code: {$validateHttpCode}\n";
    echo "Response: {$validateResponse}\n";
}
