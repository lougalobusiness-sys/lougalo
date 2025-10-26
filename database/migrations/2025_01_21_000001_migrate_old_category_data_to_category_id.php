<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mapping des anciens slugs vers les nouveaux IDs de catégories
        $categoryMapping = [
            'agriculture' => 1,
            'commerce' => 2,
            'electronique' => 3,
            'electromenager' => 4,
            'immobilier' => 5,
            'automobile' => 6,
            'mecanique' => 7,
            'construction' => 8,
            'restauration' => 9,
            'hotellerie' => 10,
            'education' => 11,
            'services_personne' => 12,
            'transport' => 13,
            'evenementiel' => 14,
            'autres' => 15,
        ];

        // Récupérer toutes les publications avec l'ancien format
        $publications = DB::table('publications')
            ->whereNotNull('category')
            ->whereNull('category_id')
            ->get();

        foreach ($publications as $publication) {
            $oldCategorySlug = $publication->category;
            $newCategoryId = $categoryMapping[$oldCategorySlug] ?? null;

            if ($newCategoryId) {
                // Mettre à jour category_id
                DB::table('publications')
                    ->where('id', $publication->id)
                    ->update([
                        'category_id' => $newCategoryId,
                        'updated_at' => now()
                    ]);

                echo "✓ Publication #{$publication->id}: '{$oldCategorySlug}' → category_id={$newCategoryId}\n";
            } else {
                echo "✗ Publication #{$publication->id}: Catégorie '{$oldCategorySlug}' non trouvée\n";
            }
        }

        echo "\nMigration terminée : " . count($publications) . " publication(s) traitée(s)\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pas de rollback - données déjà converties
    }
};
