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
            // Ensure unique constraint for pembayaran_id (no prior unique index expected)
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
            $table->unique(['user_id', 'produk_id'], 'unique_user_produk');
        });
    }
};