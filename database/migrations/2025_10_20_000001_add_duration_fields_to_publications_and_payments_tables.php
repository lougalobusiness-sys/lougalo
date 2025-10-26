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
        // Ajouter les champs de durée aux publications
        Schema::table('publications', function (Blueprint $table) {
            $table->integer('duration_days')->default(30)->after('is_free')->comment('Durée de validité en jours');
            $table->timestamp('expires_at')->nullable()->after('published_at')->comment('Date d\'expiration de la publication');
        });

        // Ajouter le champ durée aux paiements
        Schema::table('payments', function (Blueprint $table) {
            $table->integer('duration_days')->default(30)->after('amount')->comment('Durée payée en jours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropColumn(['duration_days', 'expires_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('duration_days');
        });
    }
};
