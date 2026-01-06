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
        Schema::table('pembayarans', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayarans', 'nomor_hp')) {
                $table->string('nomor_hp')->nullable()->after('nama_pengguna');
            }
            if (!Schema::hasColumn('pembayarans', 'alamat')) {
                $table->text('alamat')->nullable()->after('nomor_hp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            if (Schema::hasColumn('pembayarans', 'nomor_hp')) {
                $table->dropColumn('nomor_hp');
            }
            if (Schema::hasColumn('pembayarans', 'alamat')) {
                $table->dropColumn('alamat');
            }
        });
    }
};