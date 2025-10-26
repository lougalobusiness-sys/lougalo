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
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('website_url')->nullable();
            $table->string('phone');
            $table->string('whatsapp')->nullable();
            
            // Images uploadées par le vendeur
            $table->string('logo_path')->nullable();
            $table->string('cover_image_path')->nullable();
            
            // Configuration du slide personnalisé
            $table->json('slide_config')->nullable();
            $table->string('background_type')->default('gradient'); // 'color', 'gradient', 'image', 'template'
            $table->text('background_value')->nullable();
            $table->json('icons')->nullable();
            $table->string('layout_style')->default('default');
            
            // Slide généré automatiquement
            $table->string('generated_slide_path')->nullable();
            
            // Durée et paiement
            $table->integer('duration_days');
            $table->decimal('price_paid', 10, 2);
            $table->string('payment_proof_path');
            
            // Statut et dates
            $table->enum('status', ['pending', 'validated', 'rejected', 'expired', 'active'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            
            // Statistiques
            $table->integer('clicks_count')->default(0);
            $table->integer('views_count')->default(0);
            
            $table->timestamps();
            
            $table->index(['status', 'starts_at', 'ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
