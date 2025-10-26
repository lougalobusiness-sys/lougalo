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
        // Index pour la table publications
        Schema::table('publications', function (Blueprint $table) {
            // Index composite pour les requêtes fréquentes (publications actives)
            $table->index(['status', 'expires_at'], 'idx_publications_status_expires');
            
            // Index pour filtrer par catégorie + statut
            $table->index(['category_id', 'status'], 'idx_publications_category_status');
            
            // Index pour les publications d'un utilisateur avec statut
            $table->index(['user_id', 'status'], 'idx_publications_user_status');
            
            // Index pour trier par date de création
            $table->index('created_at', 'idx_publications_created');
        });

        // Index pour la table advertisements
        Schema::table('advertisements', function (Blueprint $table) {
            // Index composite pour trouver les publicités actives dans une période
            $table->index(['status', 'starts_at', 'ends_at'], 'idx_advertisements_active_period');
            
            // Index pour les publicités d'un utilisateur
            $table->index('user_id', 'idx_advertisements_user');
        });

        // Index pour la table payments
        Schema::table('payments', function (Blueprint $table) {
            // Index pour les paiements d'un utilisateur par statut
            $table->index(['user_id', 'status'], 'idx_payments_user_status');
            
            // Index pour trouver les paiements d'une publication
            $table->index('publication_id', 'idx_payments_publication');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Suppression des index dans l'ordre inverse
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_user_status');
            $table->dropIndex('idx_payments_publication');
        });

        Schema::table('advertisements', function (Blueprint $table) {
            $table->dropIndex('idx_advertisements_active_period');
            $table->dropIndex('idx_advertisements_user');
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->dropIndex('idx_publications_status_expires');
            $table->dropIndex('idx_publications_category_status');
            $table->dropIndex('idx_publications_user_status');
            $table->dropIndex('idx_publications_created');
        });
    }
};
