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
        // Hapus data lama yang mungkin memiliki null produk_id
        DB::table('ulasan')->whereNull('produk_id')->delete();
        
        Schema::table('ulasan', function (Blueprint $table) {
            // Membuat produk_id tidak nullable dan menambahkan unique constraint
            $table->unsignedBigInteger('produk_id')->nullable(false)->change();
            
            // Membuat pembayaran_id nullable agar ulasan tidak hanya terikat pada pembayaran
            $table->unsignedBigInteger('pembayaran_id')->nullable()->change();
            
            // Unique constraint: satu user hanya bisa memberi satu ulasan per produk
            $table->unique(['user_id', 'produk_id'], 'unique_user_produk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            $table->dropUnique('unique_user_produk');
            $table->unsignedBigInteger('produk_id')->nullable()->change();
            $table->unsignedBigInteger('pembayaran_id')->nullable(false)->change();
        });
    }
};