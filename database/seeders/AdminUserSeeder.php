<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin principal
        \App\Models\User::create([
            'name' => 'Admin LougaLo',
            'email' => 'admin@lougalo.sn',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'phone' => '+221771234567',
            'whatsapp' => '+221771234567',
            'address' => 'Louga Centre',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Gestionnaire de test
        \App\Models\User::create([
            'name' => 'Gestionnaire Test',
            'email' => 'gestionnaire@lougalo.sn',
            'password' => bcrypt('gestion123'),
            'role' => 'gestionnaire',
            'phone' => '+221771234568',
            'whatsapp' => '+221771234568',
            'address' => 'Louga Médina',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Vendeur de test
        \App\Models\User::create([
            'name' => 'Vendeur Test',
            'email' => 'vendeur@lougalo.sn',
            'password' => bcrypt('vendeur123'),
            'role' => 'vendeur',
            'phone' => '+221771234569',
            'whatsapp' => '+221771234569',
            'address' => 'Louga Plateau',
            'category' => 'commerce',
            'is_active' => true,
            'free_publications_count' => 1,
            'email_verified_at' => now(),
        ]);
    }
}
