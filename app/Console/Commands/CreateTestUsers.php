<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateTestUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:create-test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer des utilisateurs de test pour chaque rôle (admin, gestionnaire, vendeur)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Création des utilisateurs de test...');
        $this->newLine();

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@lougalo.com'],
            [
                'name' => 'Admin LougaLo',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '221771234567',
                'is_active' => true,
            ]
        );
        $this->line('✅ Admin créé : admin@lougalo.com / password');

        // Gestionnaire
        User::updateOrCreate(
            ['email' => 'gestionnaire@lougalo.com'],
            [
                'name' => 'Gestionnaire LougaLo',
                'password' => Hash::make('password'),
                'role' => 'gestionnaire',
                'phone' => '221772345678',
                'is_active' => true,
            ]
        );
        $this->line('✅ Gestionnaire créé : gestionnaire@lougalo.com / password');

        // Vendeur 1
        User::updateOrCreate(
            ['email' => 'vendeur@lougalo.com'],
            [
                'name' => 'Vendeur Test',
                'password' => Hash::make('password'),
                'role' => 'vendeur',
                'category' => 'immobilier',
                'phone' => '221773456789',
                'whatsapp' => '221773456789',
                'address' => 'Dakar, Sénégal',
                'is_active' => true,
                'free_publications_count' => 1,
            ]
        );
        $this->line('✅ Vendeur créé : vendeur@lougalo.com / password');

        // Vendeur 2
        User::updateOrCreate(
            ['email' => 'vendeur2@lougalo.com'],
            [
                'name' => 'Autre Vendeur',
                'password' => Hash::make('password'),
                'role' => 'vendeur',
                'category' => 'vehicules',
                'phone' => '221774567890',
                'whatsapp' => '221774567890',
                'address' => 'Thiès, Sénégal',
                'is_active' => true,
                'free_publications_count' => 1,
            ]
        );
        $this->line('✅ Vendeur 2 créé : vendeur2@lougalo.com / password');

        $this->newLine();
        $this->info('✨ Tous les utilisateurs de test ont été créés !');
        $this->newLine();
        
        $this->table(
            ['Rôle', 'Email', 'Mot de passe', 'Nom'],
            [
                ['Admin', 'admin@lougalo.com', 'password', 'Admin LougaLo'],
                ['Gestionnaire', 'gestionnaire@lougalo.com', 'password', 'Gestionnaire LougaLo'],
                ['Vendeur', 'vendeur@lougalo.com', 'password', 'Vendeur Test'],
                ['Vendeur', 'vendeur2@lougalo.com', 'password', 'Autre Vendeur'],
            ]
        );

        $this->newLine();
        $this->warn('🔐 Pour tester les vues différenciées :');
        $this->line('1. Déconnectez-vous du compte actuel');
        $this->line('2. Connectez-vous avec un des comptes ci-dessus');
        $this->line('3. Allez sur : http://127.0.0.1:8000/admin/users');
        $this->line('4. Cliquez sur un nom d\'utilisateur pour voir la vue show');
        $this->line('5. Observez la bannière colorée en haut et les boutons différents');
        $this->newLine();

        return Command::SUCCESS;
    }
}
