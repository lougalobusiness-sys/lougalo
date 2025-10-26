<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            // Champs de prix
            $table->decimal('price', 10, 2)->nullable()->after('location');
            $table->enum('price_type', ['fixed', 'negotiable', 'on_quote'])->default('fixed')->after('price');
            
            // Champs de condition et disponibilité
            $table->enum('condition', ['new', 'used', 'refurbished'])->default('new')->after('price_type');
            $table->enum('availability', ['available_now', 'in_stock', 'on_order'])->default('available_now')->after('condition');
            $table->boolean('delivery_available')->default(false)->after('availability');
            
            // Champ gratuit (première publication)
            $table->boolean('is_free')->default(false)->after('is_premium');
            
            // Changer les valeurs d'enum du status pour correspondre à ce qu'on utilise
            $table->dropColumn('status');
        });
        
        // Re-créer le champ status avec les bonnes valeurs
        Schema::table('publications', function (Blueprint $table) {
            $table->enum('status', ['pending', 'validated', 'rejected', 'pending_payment'])->default('pending')->after('delivery_available');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropColumn([
                'price',
                'price_type',
                'condition',
                'availability',
                'delivery_available',
                'is_free',
                'status'
            ]);
        });
        
        // Restaurer l'ancien status
        Schema::table('publications', function (Blueprint $table) {
            $table->enum('status', ['brouillon', 'en_attente', 'validee', 'rejetee', 'suspendue'])->default('en_attente');
        });
    }
};
