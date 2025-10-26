<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class PublicationsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📝 Création de 5 publications par vendeur...');

        $vendeurs = User::where('role', 'vendeur')->get();

        if ($vendeurs->isEmpty()) {
            $this->command->error('❌ Aucun vendeur trouvé !');
            return;
        }

        $quartiers = [
            'Centre-ville', 'Santhiaba', 'Médina', 'Grand Louga',
            'Keur Serigne Louga', 'Diamaguène', 'Nguinthiou Peulh',
            'Darou Marnane', 'Thialy', 'Nguélaw', 'Keur Mbaye Fall', 'Artillerie'
        ];

        // Templates de publications variées
        $templates = [
            // Catégorie 1: Agriculture
            [
                'title' => 'Moutons Tabaski - Bien Engraissés',
                'description' => 'Moutons de qualité pour la Tabaski. Plusieurs tailles disponibles. Bien nourris et en excellente santé.',
                'category_id' => 1,
                'price' => 75000,
                'condition' => 'new',
                'image_keywords' => ['sheep', 'ram'],
                'image_count' => 3,
            ],
            // Catégorie 2: Automobile
            [
                'title' => 'Toyota Corolla 2015 - Bon État',
                'description' => 'Toyota Corolla 2015, climatisée, vitres électriques. Bon état général. Visible à Louga.',
                'category_id' => 2,
                'price' => 4500000,
                'condition' => 'used',
                'brand' => 'Toyota',
                'image_keywords' => ['toyota-corolla', 'sedan-car'],
                'image_count' => 4,
            ],
            // Catégorie 3: Immobilier
            [
                'title' => 'Appartement F3 à Louer',
                'description' => 'Bel appartement F3, 2 chambres, salon, cuisine. Quartier calme et sécurisé.',
                'category_id' => 3,
                'price' => 120000,
                'condition' => 'new',
                'image_keywords' => ['apartment', 'living-room', 'bedroom'],
                'image_count' => 5,
            ],
            // Catégorie 4: Électronique
            [
                'title' => 'Samsung Galaxy A54 Neuf',
                'description' => 'Samsung Galaxy A54 neuf, 128GB. Garantie 1 an. Plusieurs couleurs disponibles.',
                'category_id' => 4,
                'price' => 185000,
                'condition' => 'new',
                'brand' => 'Samsung',
                'image_keywords' => ['samsung-phone', 'smartphone'],
                'image_count' => 2,
            ],
            // Catégorie 5: Électroménager
            [
                'title' => 'Réfrigérateur 300L - Excellent État',
                'description' => 'Réfrigérateur 300 litres, économique. Fonctionne parfaitement. Livraison possible.',
                'category_id' => 5,
                'price' => 120000,
                'condition' => 'used',
                'delivery_available' => true,
                'image_keywords' => ['refrigerator'],
                'image_count' => 2,
            ],
            // Catégorie 6: Mode
            [
                'title' => 'Ensemble Bazin Brodé - Femme',
                'description' => 'Magnifique ensemble bazin brodé. Plusieurs couleurs disponibles. Sur mesure possible.',
                'category_id' => 6,
                'price' => 45000,
                'condition' => 'new',
                'image_keywords' => ['african-dress', 'traditional-clothing'],
                'image_count' => 3,
            ],
            // Catégorie 7: Hôtellerie
            [
                'title' => 'Chambre Meublée à Louer',
                'description' => 'Chambre propre et meublée. Eau et électricité incluses. Quartier calme.',
                'category_id' => 7,
                'price' => 35000,
                'condition' => 'new',
                'image_keywords' => ['hotel-room', 'bedroom'],
                'image_count' => 3,
            ],
            // Catégorie 8: Éducation
            [
                'title' => 'Cours Particuliers Mathématiques',
                'description' => 'Professeur expérimenté donne cours de maths. Collège et Lycée. Résultats garantis.',
                'category_id' => 8,
                'price' => 5000,
                'condition' => 'new',
                'image_keywords' => ['math-tutoring', 'student-studying'],
                'image_count' => 1,
            ],
            // Catégorie 9: Construction
            [
                'title' => 'Ciment BUA - Sacs 50kg',
                'description' => 'Ciment de qualité. Livraison disponible. Prix dégressif pour grosses quantités.',
                'category_id' => 9,
                'price' => 4200,
                'condition' => 'new',
                'delivery_available' => true,
                'image_keywords' => ['cement-bags', 'construction-material'],
                'image_count' => 2,
            ],
            // Catégorie 10: Transport
            [
                'title' => 'Transport Marchandises Louga',
                'description' => 'Service de transport de marchandises dans et hors Louga. Tarifs compétitifs.',
                'category_id' => 10,
                'price' => 15000,
                'condition' => 'new',
                'image_keywords' => ['delivery-truck', 'cargo-transport'],
                'image_count' => 2,
            ],
        ];

        $created = 0;
        $bar = $this->command->getOutput()->createProgressBar($vendeurs->count() * 5);
        $bar->start();

        foreach ($vendeurs as $vendeur) {
            // Créer 5 publications pour chaque vendeur
            for ($i = 0; $i < 5; $i++) {
                $template = $templates[$i % count($templates)];
                
                // Télécharger les images selon le template
                $images = $this->downloadImages($template);
                
                Publication::create([
                    'user_id' => $vendeur->id,
                    'title' => $template['title'],
                    'description' => $template['description'],
                    'category_id' => $template['category_id'],
                    'subcategory_id' => 1,
                    'location' => $quartiers[array_rand($quartiers)] . ', Louga',
                    'price' => $template['price'],
                    'price_type' => 'negotiable',
                    'condition' => $template['condition'] ?? 'new',
                    'availability' => 'available_now',
                    'delivery_available' => $template['delivery_available'] ?? false,
                    'phone' => $vendeur->phone,
                    'whatsapp' => $vendeur->whatsapp,
                    'images' => json_encode($images),
                    'status' => 'validated',
                    'is_premium' => false,
                    'views_count' => rand(10, 200),
                    'published_at' => now()->subDays(rand(1, 30)),
                    'duration_days' => 30,
                    'expires_at' => now()->addDays(rand(10, 30)),
                    'brand' => $template['brand'] ?? null,
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
                
                $created++;
                $bar->advance();
            }
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("✅ {$created} publications créées pour {$vendeurs->count()} vendeurs !");
    }

    /**
     * Télécharger les images depuis Unsplash
     */
    private function downloadImages(array $template): array
    {
        $images = [];
        $keywords = $template['image_keywords'] ?? [];
        $count = $template['image_count'] ?? 1;

        foreach ($keywords as $index => $keyword) {
            if ($index >= $count) break;

            try {
                // URL Unsplash avec le mot-clé spécifique
                $url = "https://source.unsplash.com/800x600/?" . urlencode($keyword);
                
                $this->command->info("  📥 Téléchargement: {$keyword}");
                
                // Utiliser file_get_contents avec contexte
                $context = stream_context_create([
                    'http' => [
                        'timeout' => 15,
                        'follow_location' => true,
                    ]
                ]);
                
                $imageData = @file_get_contents($url, false, $context);
                
                if ($imageData !== false && strlen($imageData) > 0) {
                    $filename = 'pub_' . uniqid() . '_' . time() . '.jpg';
                    $path = 'publications/images/' . $filename;
                    
                    Storage::disk('public')->put($path, $imageData);
                    $images[] = $path;
                    
                    $this->command->info("  ✅ Sauvegardé: {$filename}");
                    
                    // Pause pour éviter rate limit
                    sleep(1);
                } else {
                    $this->command->warn("  ⚠️ Échec: {$keyword}");
                }
            } catch (\Exception $e) {
                $this->command->error("  ❌ Erreur: {$e->getMessage()}");
            }
        }

        return $images;
    }
}
