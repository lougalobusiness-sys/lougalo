<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VendeursSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('👥 Création de 10 vendeurs...');

        $vendeurs = [
            [
                'name' => 'Moustapha Thiam',
                'email' => 'moustapha.thiam@lougalo.sn',
                'phone' => '+221 77 123 45 67',
                'address' => 'Centre-ville, Louga',
            ],
            [
                'name' => 'Bineta Kane',
                'email' => 'bineta.kane@lougalo.sn',
                'phone' => '+221 78 234 56 78',
                'address' => 'Médina, Louga',
            ],
            [
                'name' => 'Modou Seck',
                'email' => 'modou.seck@lougalo.sn',
                'phone' => '+221 76 345 67 89',
                'address' => 'Santhiaba, Louga',
            ],
            [
                'name' => 'Sokhna Mboup',
                'email' => 'sokhna.mboup@lougalo.sn',
                'phone' => '+221 70 456 78 90',
                'address' => 'Grand Louga, Louga',
            ],
            [
                'name' => 'Ibrahima Diouf',
                'email' => 'ibrahima.diouf@lougalo.sn',
                'phone' => '+221 77 567 89 01',
                'address' => 'Diamaguène, Louga',
            ],
            [
                'name' => 'Maimouna Diagne',
                'email' => 'maimouna.diagne@lougalo.sn',
                'phone' => '+221 78 678 90 12',
                'address' => 'Keur Serigne Louga, Louga',
            ],
            [
                'name' => 'Cheikh Tidiane',
                'email' => 'cheikh.tidiane@lougalo.sn',
                'phone' => '+221 76 789 01 23',
                'address' => 'Thialy, Louga',
            ],
            [
                'name' => 'Ndèye Mbacké',
                'email' => 'ndeye.mbacke@lougalo.sn',
                'phone' => '+221 70 890 12 34',
                'address' => 'Nguélaw, Louga',
            ],
            [
                'name' => 'Ousmane Touré',
                'email' => 'ousmane.toure@lougalo.sn',
                'phone' => '+221 77 901 23 45',
                'address' => 'Keur Mbaye Fall, Louga',
            ],
            [
                'name' => 'Seynabou Ly',
                'email' => 'seynabou.ly@lougalo.sn',
                'phone' => '+221 78 012 34 56',
                'address' => 'Artillerie, Louga',
            ],
        ];

        foreach ($vendeurs as $vendeur) {
            User::create([
                'name' => $vendeur['name'],
                'email' => $vendeur['email'],
                'phone' => $vendeur['phone'],
                'whatsapp' => $vendeur['phone'],
                'address' => $vendeur['address'],
                'role' => 'vendeur',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('✅ 10 vendeurs créés avec succès !');
    }
}
