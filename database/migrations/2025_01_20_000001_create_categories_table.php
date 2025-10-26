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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // "Agriculture et Elevage"
            $table->string('slug', 100)->unique(); // "agriculture"
            $table->string('icon', 50)->nullable(); // "fa-tractor"
            $table->string('emoji', 10)->nullable(); // "🚜"
            $table->string('color', 20)->nullable(); // "#10B981"
            $table->string('badge_color', 20)->nullable(); // "green"
            $table->text('description')->nullable();
            $table->integer('order')->default(0); // Ordre d'affichage
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Index pour performances
            $table->index('slug');
            $table->index('is_active');
            $table->index('order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
