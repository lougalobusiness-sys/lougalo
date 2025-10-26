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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'gestionnaire', 'vendeur'])->default('vendeur')->after('email');
            $table->string('phone')->nullable()->after('role');
            $table->string('whatsapp')->nullable()->after('phone');
            $table->string('address')->nullable()->after('whatsapp');
            $table->string('category')->nullable()->after('address');
            $table->boolean('is_active')->default(true)->after('category');
            $table->integer('free_publications_count')->default(1)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'whatsapp', 'address', 'category', 'is_active', 'free_publications_count']);
        });
    }
};
