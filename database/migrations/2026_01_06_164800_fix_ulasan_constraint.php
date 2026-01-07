<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the wrong constraint that prevents multiple reviews for same product from different purchases
        Schema::table('ulasan', function (Blueprint $table) {
            // Check if constraint exists before dropping to avoid error
            try {
                $table->dropUnique('unique_user_produk');
            } catch (\Exception $e) {
                // Constraint might not exist in some environments
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->unique(['user_id', 'produk_id'], 'unique_user_produk');
        });
    }
};
