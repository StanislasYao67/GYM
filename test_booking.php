<?php

// Test de création de réservation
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

// Test création de réservation
$bookingData = [
    'user_id' => 2,
    'bookable_id' => 1,
    'bookable_type' => 'App\\Models\\Equipment',
    'start_time' => '2026-01-30T10:00:00Z',
    'end_time' => '2026-01-30T11:00:00Z',
    'status' => 'confirmed',
    'notes' => 'Test réservation'
];

$ch = curl_init('http://127.0.0.1:8000/api/bookings');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($bookingData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "=== Création réservation ===\n";
echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n\n";

// Test récupération des réservations
$ch = curl_init('http://127.0.0.1:8000/api/bookings');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $token
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "=== Liste des réservations ===\n";
echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n";
