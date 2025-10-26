<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class TestPublicationsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🧪 Test : Création de 5 publications pour 1 vendeur');

        // Prendre le premier vendeur
        $vendeur = User::where('role', 'vendeur')->first();

        if (!$vendeur) {
            $this->command->error('❌ Aucun vendeur trouvé !');
            return;
        }

        $this->command->info("👤 Vendeur : {$vendeur->name}");

        // 5 publications de catégories différentes avec images pertinentes
        $publications = [
            [
                'title' => 'Moutons Tabaski 2025',
                'description' => 'Beaux moutons bien engraissés pour la Tabaski. Plusieurs tailles disponibles.',
                'category_id' => 1, // Agriculture
                'price' => 75000,
                'location' => 'Santhiaba, Louga',
                'images' => [
                    'https://loremflickr.com/800/600/sheep',
                    'https://loremflickr.com/800/600/ram',
                ],
            ],
            [
                'title' => 'Toyota Corolla 2015',
                'description' => 'Voiture en bon état, climatisée, économique.',
                'category_id' => 2, // Automobile
                'price' => 4500000,
                'location' => 'Centre-ville, Louga',
                'brand' => 'Toyota',
                'condition' => 'used',
                'images' => [
                    'https://loremflickr.com/800/600/toyota,car',
                ],
            ],
            [
                'title' => 'Appartement F3 Meublé',
                'description' => 'Bel appartement 2 chambres, salon, cuisine équipée.',
                'category_id' => 3, // Immobilier
                'price' => 120000,
                'location' => 'Médina, Louga',
                'images' => [
                    'https://loremflickr.com/800/600/living-room',
                    'https://loremflickr.com/800/600/bedroom',
                    'https://loremflickr.com/800/600/kitchen',
                ],
            ],
            [
                'title' => 'Samsung Galaxy A54',
                'description' => 'Téléphone neuf, 128GB, garantie 1 an.',
                'category_id' => 4, // Électronique
                'price' => 185000,
                'location' => 'Grand Louga, Louga',
                'brand' => 'Samsung',
                'images' => [
                    'https://loremflickr.com/800/600/samsung,phone',
                    'https://loremflickr.com/800/600/smartphone',
                ],
            ],
            [
                'title' => 'Réfrigérateur 300L',
                'description' => 'Réfrigérateur en excellent état, économique.',
                'category_id' => 5, // Électroménager
                'price' => 120000,
                'location' => 'Diamaguène, Louga',
                'condition' => 'used',
                'delivery_available' => true,
                'images' => [
                    'https://loremflickr.com/800/600/refrigerator',
                ],
            ],
        ];

        foreach ($publications as $index => $pub) {
            $this->command->info("\n📝 Publication " . ($index + 1) . " : {$pub['title']}");
            
            // Télécharger les images
            $savedImages = [];
            foreach ($pub['images'] as $imageIndex => $imageUrl) {
                $this->command->info("  📥 Téléchargement image " . ($imageIndex + 1) . "...");
                
                try {
                    $response = Http::timeout(10)->get($imageUrl);
                    
                    if ($response->successful()) {
                        $filename = 'pub_' . uniqid() . '.jpg';
                        $path = 'publications/images/' . $filename;
                        
                        Storage::disk('public')->put($path, $response->body());
                        $savedImages[] = $path;
                        
                        $this->command->info("  ✅ Image sauvegardée : {$filename}");
                    } else {
                        $this->command->warn("  ⚠️ Échec téléchargement (status: {$response->status()})");
                    }
                } catch (\Exception $e) {
                    $this->command->error("  ❌ Erreur : {$e->getMessage()}");
                }
                
                sleep(1); // Pause entre chaque image
            }

            // Créer la publication
            Publication::create([
                'user_id' => $vendeur->id,
                'title' => $pub['title'],
                'description' => $pub['description'],
                'category_id' => $pub['category_id'],
                'subcategory_id' => 1,
                'location' => $pub['location'],
                'price' => $pub['price'],
                'price_type' => 'negotiable',
                'condition' => $pub['condition'] ?? 'new',
                'availability' => 'available_now',
                'delivery_available' => $pub['delivery_available'] ?? false,
                'phone' => $vendeur->phone,
                'whatsapp' => $vendeur->whatsapp,
                'images' => json_encode($savedImages),
                'status' => 'validated',
                'is_premium' => false,
                'views_count' => rand(10, 100),
                'published_at' => now()->subDays(rand(1, 10)),
                'duration_days' => 30,
                'expires_at' => now()->addDays(rand(10, 30)),
                'brand' => $pub['brand'] ?? null,
            ]);

            $this->command->info("  ✅ Publication créée avec " . count($savedImages) . " image(s)");
        }

        $this->command->newLine();
        $this->command->info("✅ Test terminé ! 5 publications créées pour {$vendeur->name}");
    }
}
