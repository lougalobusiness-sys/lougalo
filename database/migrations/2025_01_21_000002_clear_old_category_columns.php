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
        // D'abord, permettre les valeurs NULL sur les anciennes colonnes
        DB::statement('ALTER TABLE publications MODIFY category VARCHAR(255) NULL');
        DB::statement('ALTER TABLE publications MODIFY subcategory VARCHAR(255) NULL');
        
        // Ensuite, vider les anciennes colonnes category et subcategory (strings)
        // car on utilise maintenant category_id et subcategory_id (integers)
        DB::table('publications')
            ->whereNotNull('category')
            ->update([
                'category' => null,
                'subcategory' => null,
                'updated_at' => now()
            ]);

        echo "✓ Colonnes 'category' et 'subcategory' vidées\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pas de rollback
    }
};
