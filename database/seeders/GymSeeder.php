<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GymSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des utilisateurs
        DB::table('users')->insert([
            [
                'name' => 'Jean Dupont',
                'email' => 'jean.dupont@email.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Marie Martin',
                'email' => 'marie.martin@email.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@gym.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Utilisateur En Attente',
                'email' => 'pending@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Utilisateur Banni',
                'email' => 'banned@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'banned',
                'ban_reason' => 'Violation des conditions d\'utilisation',
                'banned_at' => now(),
                'created_at' => now()->subDays(10),
                'updated_at' => now(),
            ],
        ]);

        // Créer des entraîneurs
        DB::table('trainers')->insert([
            [
                'name' => 'Sarah Martin',
                'specialization' => 'Musculation & Fitness',
                'bio' => 'Coach professionnelle depuis 8 ans, spécialisée en musculation et préparation physique.',
                'experience' => 8,
                'rating' => 4.8,
                'reviews' => 127,
                'hourly_rate' => 60,
                'available' => true,
                'languages' => json_encode(['Français', 'Anglais']),
                'specializations' => json_encode(['Musculation', 'Fitness', 'Nutrition']),
                'certifications' => json_encode(['Certification IFBB', 'BPJEPS AGFF', 'Nutrition sportive']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Thomas Dubois',
                'specialization' => 'CrossFit & HIIT',
                'bio' => 'Passionné de CrossFit depuis 10 ans, je vous motive à dépasser vos limites.',
                'experience' => 6,
                'rating' => 4.9,
                'reviews' => 89,
                'hourly_rate' => 55,
                'available' => true,
                'languages' => json_encode(['Français']),
                'specializations' => json_encode(['CrossFit', 'HIIT', 'Cardio']),
                'certifications' => json_encode(['CrossFit Level 2', 'Premiers secours']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Créer des équipements
        DB::table('equipment')->insert([
            [
                'name' => 'Tapis de course Pro',
                'type' => 'Cardio',
                'quantity' => 5,
                'status' => 'available',
                'description' => 'Tapis de course professionnel avec écran tactile',
                'last_maintenance' => '2024-01-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Haltères 10kg',
                'type' => 'Musculation',
                'quantity' => 20,
                'status' => 'available',
                'description' => 'Haltères réglables de 10kg',
                'last_maintenance' => '2024-01-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Banc de presse',
                'type' => 'Musculation',
                'quantity' => 3,
                'status' => 'maintenance',
                'description' => 'Banc de presse réglable',
                'last_maintenance' => '2024-01-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Créer des adhésions
        DB::table('memberships')->insert([
            [
                'user_id' => 1,
                'plan' => 'Premium',
                'type' => 'monthly',
                'start_date' => '2024-01-01',
                'end_date' => '2024-12-31',
                'status' => 'active',
                'price' => 89.90,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'plan' => 'Standard',
                'type' => 'monthly',
                'start_date' => '2024-06-01',
                'end_date' => '2024-11-30',
                'status' => 'active',
                'price' => 49.90,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Créer des cours
        DB::table('gym_classes')->insert([
            [
                'name' => 'Yoga du matin',
                'description' => 'Session de yoga douce pour bien commencer la journée',
                'trainer_id' => 2,
                'max_participants' => 15,
                'duration' => 60,
                'price' => 15.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CrossFit Intensif',
                'description' => 'Entraînement intense de CrossFit',
                'trainer_id' => 2,
                'max_participants' => 10,
                'duration' => 45,
                'price' => 20.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Créer des réservations
        DB::table('bookings')->insert([
            [
                'user_id' => 1,
                'bookable_id' => 1,
                'bookable_type' => 'App\\Models\\GymClass',
                'start_time' => now()->addHours(2),
                'end_time' => now()->addHours(3),
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'bookable_id' => 3,
                'bookable_type' => 'App\\Models\\Equipment',
                'start_time' => now()->addDay(),
                'end_time' => now()->addDay()->addHour(),
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
