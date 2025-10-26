<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AdvertisementsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "🎯 Création de 2 publicités avec arrières-plans (templates) téléchargés...\n\n";

        // Récupérer des vendeurs
        $vendeurs = DB::table('users')
            ->where('role', 'vendeur')
            ->pluck('id')
            ->toArray();

        if (empty($vendeurs)) {
            echo "❌ Aucun vendeur trouvé. Veuillez d'abord créer des vendeurs.\n";
            return;
        }

        $advertisements = [
            [
                'user_id' => $vendeurs[array_rand($vendeurs)],
                'title' => 'Boutique Chez Abdou - Électroménager et Meubles',
                'description' => 'La plus grande boutique de Louga ! Meubles, électroménager, décoration. Prix imbattables, livraison gratuite sur Louga. Qualité garantie, SAV disponible.',
                'website_url' => 'https://www.facebook.com/BoutiqueChezAbdou',
                'phone' => '+221 77 123 45 67',
                'whatsapp' => '+221 77 123 45 67',
                'background_type' => 'image',
                'background_keywords' => 'furniture,showroom,interior',
                'layout_style' => 'modern',
                'duration_days' => 90,
                'price_paid' => 50000,
                'logo_keyword' => 'furniture,store',
            ],
            [
                'user_id' => $vendeurs[array_rand($vendeurs)],
                'title' => 'Garage Moderne Louga - Mécanique Auto',
                'description' => 'Votre garage de confiance à Louga depuis 15 ans. Réparation toutes marques, vente de pièces détachées neuves et occasions, vidange express, diagnostic électronique, carrosserie, peinture. Ouvert 7j/7.',
                'website_url' => null,
                'phone' => '+221 77 234 56 78',
                'whatsapp' => '+221 77 234 56 78',
                'background_type' => 'image',
                'background_keywords' => 'garage,workshop,mechanic',
                'layout_style' => 'classic',
                'duration_days' => 60,
                'price_paid' => 35000,
                'logo_keyword' => 'car,repair',
            ],
        ];

        foreach ($advertisements as $index => $adData) {
            echo "📢 Publicité " . ($index + 1) . ": {$adData['title']}\n";

            // Télécharger l'image d'arrière-plan (template)
            echo "  📥 Téléchargement arrière-plan (template)... ";
            $backgroundPath = null;
            try {
                $backgroundUrl = "https://loremflickr.com/1920/1080/{$adData['background_keywords']}";
                $response = Http::timeout(20)->get($backgroundUrl);
                
                if ($response->successful()) {
                    $filename = 'background_' . uniqid() . '.jpg';
                    $backgroundPath = 'advertisements/backgrounds/' . $filename;
                    Storage::disk('public')->put($backgroundPath, $response->body());
                    echo "✅ (" . round(strlen($response->body()) / 1024, 2) . " KB)\n";
                } else {
                    echo "❌ (HTTP {$response->status()})\n";
                }
            } catch (\Exception $e) {
                echo "❌ (Erreur: {$e->getMessage()})\n";
            }

            sleep(2);

            // Télécharger le logo
            echo "  📥 Téléchargement logo... ";
            $logoPath = null;
            try {
                $logoUrl = "https://loremflickr.com/300/300/{$adData['logo_keyword']}";
                $logoResponse = Http::timeout(15)->get($logoUrl);
                if ($logoResponse->successful()) {
                    $logoFilename = 'logo_' . uniqid() . '.jpg';
                    $logoPath = 'advertisements/logos/' . $logoFilename;
                    Storage::disk('public')->put($logoPath, $logoResponse->body());
                    echo "✅\n";
                } else {
                    echo "❌\n";
                }
            } catch (\Exception $e) {
                echo "❌\n";
            }

            sleep(1);

            // Télécharger 2-3 images décoratives supplémentaires
            echo "  📥 Téléchargement images décoratives... ";
            $decorativeImages = [];
            $numImages = ($index == 0) ? 3 : 2;
            
            for ($i = 0; $i < $numImages; $i++) {
                try {
                    $decorativeUrl = "https://loremflickr.com/800/600/{$adData['background_keywords']}";
                    $decorativeResponse = Http::timeout(15)->get($decorativeUrl);
                    
                    if ($decorativeResponse->successful()) {
                        $decorativeFilename = 'decorative_' . uniqid() . '.jpg';
                        $decorativePath = 'advertisements/decoratives/' . $decorativeFilename;
                        Storage::disk('public')->put($decorativePath, $decorativeResponse->body());
                        $decorativeImages[] = $decorativePath;
                    }
                    sleep(1);
                } catch (\Exception $e) {
                    // Ignorer les erreurs
                }
            }
            echo count($decorativeImages) . " téléchargée(s)\n";

            if (!$backgroundPath) {
                echo "  ⚠️  Pas d'arrière-plan téléchargé, publicité ignorée.\n\n";
                continue;
            }

            // Configuration des slides
            $slideConfig = [
                'animation' => $index == 0 ? 'fade' : 'slide',
                'duration' => 5,
                'autoplay' => true,
            ];

            // Créer la publicité avec l'arrière-plan comme template
            $advertisementId = DB::table('advertisements')->insertGetId([
                'user_id' => $adData['user_id'],
                'title' => $adData['title'],
                'description' => $adData['description'],
                'website_url' => $adData['website_url'],
                'phone' => $adData['phone'],
                'whatsapp' => $adData['whatsapp'],
                'logo_path' => $logoPath,
                'cover_image_path' => $backgroundPath, // L'arrière-plan principal
                'slide_config' => json_encode($slideConfig),
                'background_type' => $adData['background_type'],
                'background_value' => $backgroundPath, // Le template d'arrière-plan
                'icons' => json_encode($decorativeImages),
                'badges' => null,
                'decorative_images' => json_encode($decorativeImages),
                'layout_style' => $adData['layout_style'],
                'generated_slide_path' => null,
                'duration_days' => $adData['duration_days'],
                'price_paid' => $adData['price_paid'],
                'payment_proof_path' => 'payments/proof_' . uniqid() . '.jpg', // Simulé
                'status' => 'validated',
                'rejection_reason' => null,
                'starts_at' => now(),
                'ends_at' => now()->addDays($adData['duration_days']),
                'clicks_count' => rand(50, 200),
                'views_count' => rand(500, 2000),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            echo "  ✅ Publicité créée (ID: {$advertisementId}) avec arrière-plan template\n";
            echo "     - Template: {$backgroundPath}\n";
            echo "     - Logo: " . ($logoPath ?? 'Non') . "\n";
            echo "     - Images décoratives: " . count($decorativeImages) . "\n\n";
        }

        echo "🎉 Terminé ! 2 publicités créées avec arrières-plans templates.\n";
    }
}
