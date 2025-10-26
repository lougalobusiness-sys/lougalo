<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MigrateCategoriesSeeder extends Seeder
{
    /**
     * Migration des catégories du config vers la base de données
     */
    public function run(): void
    {
        $this->command->info('🚀 Début de la migration des catégories...');

        // Récupérer les catégories du fichier config
        $oldCategories = config('categories.categories');

        if (empty($oldCategories)) {
            $this->command->error('❌ Aucune catégorie trouvée dans config/categories.php');
            return;
        }

        $order = 0;
        $totalCategories = 0;
        $totalSubcategories = 0;

        foreach ($oldCategories as $slug => $data) {
            // Nettoyer les couleurs CSS pour extraire la couleur hex
            $color = $this->extractColor($data['color'] ?? '');
            $badgeColor = $this->extractBadgeColor($data['badge_color'] ?? '');

            // Créer la catégorie
            $category = Category::create([
                'name' => $data['name'],
                'slug' => $slug,
                'icon' => $data['icon'] ?? null,
                'emoji' => $data['emoji'] ?? null,
                'color' => $color,
                'badge_color' => $badgeColor,
                'description' => $data['description'] ?? null,
                'order' => $order++,
                'is_active' => true
            ]);

            $totalCategories++;
            $this->command->info("  ✅ Catégorie créée : {$category->name} ({$category->slug})");

            // Créer les sous-catégories
            if (isset($data['subcategories']) && is_array($data['subcategories'])) {
                $subOrder = 0;
                foreach ($data['subcategories'] as $subSlug => $subName) {
                    Subcategory::create([
                        'category_id' => $category->id,
                        'name' => $subName,
                        'slug' => $subSlug,
                        'order' => $subOrder++,
                        'is_active' => true
                    ]);
                    $totalSubcategories++;
                }
                $this->command->info("    → {$subOrder} sous-catégories créées");
            }
        }

        $this->command->newLine();
        $this->command->info("🎉 Migration terminée avec succès !");
        $this->command->info("📊 Résumé :");
        $this->command->info("   • {$totalCategories} catégories créées");
        $this->command->info("   • {$totalSubcategories} sous-catégories créées");
    }

    /**
     * Extraire la couleur hex d'une classe CSS
     */
    private function extractColor($colorClass): ?string
    {
        // Mapping des classes Tailwind vers couleurs hex
        $colorMap = [
            'gradient-success' => '#10B981',
            'gradient-primary' => '#3B82F6',
            'gradient-warning' => '#F59E0B',
            'gradient-danger' => '#EF4444',
            'gradient-info' => '#06B6D4',
            'gradient-purple' => '#8B5CF6',
            'gradient-pink' => '#EC4899',
            'from-red-500' => '#EF4444',
            'from-blue-500' => '#3B82F6',
            'from-green-500' => '#10B981',
            'from-yellow-500' => '#F59E0B',
            'from-purple-500' => '#8B5CF6',
            'from-orange-500' => '#F97316',
            'from-gray-500' => '#6B7280',
        ];

        foreach ($colorMap as $class => $hex) {
            if (str_contains($colorClass, $class)) {
                return $hex;
            }
        }

        return '#6B7280'; // Gris par défaut
    }

    /**
     * Extraire le nom de couleur badge
     */
    private function extractBadgeColor($badgeClass): string
    {
        if (str_contains($badgeClass, 'green')) return 'green';
        if (str_contains($badgeClass, 'blue')) return 'blue';
        if (str_contains($badgeClass, 'red')) return 'red';
        if (str_contains($badgeClass, 'yellow')) return 'yellow';
        if (str_contains($badgeClass, 'purple')) return 'purple';
        if (str_contains($badgeClass, 'orange')) return 'orange';
        if (str_contains($badgeClass, 'pink')) return 'pink';
        
        return 'gray'; // Par défaut
    }
}
