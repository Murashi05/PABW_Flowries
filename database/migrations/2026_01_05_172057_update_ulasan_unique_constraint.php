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
        Schema::table('ulasan', function (Blueprint $table) {
            // Only pembayaran_id should be unique, not (user_id, produk_id)
            // Users should be able to rate same product multiple times from different purchases
            $table->unique(['pembayaran_id'], 'unique_pembayaran_ulasan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->dropUnique('unique_pembayaran_ulasan');
        });
    }
};