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
        Schema::create('pesanan_katalog', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id')->nullable()->index();
            $table->string('nama_pelanggan');
            $table->string('nomor_telepon');
            $table->integer('jumlah');
            $table->integer('total');
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status', ['Pesanan Diterima', 'Pesanan Diproses', 'Pesanan Selesai'])->default('Pesanan Diterima');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan_katalog');
    }
};
