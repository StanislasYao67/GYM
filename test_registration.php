<?php

// Test d'inscription API
$url = 'http://127.0.0.1:8000/api/register';
$data = [
    'name' => 'Stanislas Test',
    'email' => 'stan.92yao@gmail.com',
    'password' => 'password123',
    'password_confirmation' => 'password123'
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "=== Test d'inscription ===\n";
echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n\n";

// Test de connexion admin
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

echo "=== Test connexion admin ===\n";
echo "HTTP Code: {$loginHttpCode}\n";
echo "Response: {$loginResponse}\n";

// Si connexion réussie, testons la récupération des utilisateurs
if ($loginHttpCode === 200) {
    $loginData = json_decode($loginResponse, true);
    $token = $loginData['token'];
    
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
    
    echo "\n=== Test récupération utilisateurs (admin) ===\n";
    echo "HTTP Code: {$usersHttpCode}\n";
    echo "Response: {$usersResponse}\n";
}
