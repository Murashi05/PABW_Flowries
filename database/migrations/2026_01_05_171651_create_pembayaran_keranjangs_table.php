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
        Schema::create('pembayaran_keranjangs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pembayaran_id')->index();
            $table->unsignedBigInteger('produk_id')->index();
            $table->integer('quantity')->default(1);
            $table->decimal('subtotal', 15, 2);
            $table->string('warna')->nullable();
            $table->string('jenis_kertas')->nullable();
            $table->string('ukuran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_keranjangs');
    }
};