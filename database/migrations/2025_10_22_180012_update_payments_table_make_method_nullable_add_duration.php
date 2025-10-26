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
        Schema::table('payments', function (Blueprint $table) {
            // Rendre method nullable (preuve soumise plus tard)
            $table->enum('method', ['wave', 'orange_money', 'free_money', 'cash', 'bank_transfer'])->nullable()->change();
            
            // Ajouter duration_days si pas déjà existant
            if (!Schema::hasColumn('payments', 'duration_days')) {
                $table->integer('duration_days')->default(30)->after('amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('method', ['wave', 'orange_money', 'free_money'])->nullable(false)->change();
            $table->dropColumn('duration_days');
        });
    }
};
