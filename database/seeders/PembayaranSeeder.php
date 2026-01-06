<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pembayaran;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {

        Pembayaran::factory(15)->create();
        
        // Tanpa factory method
        // Pembayaran::factory(20)->create();
        // Pembayaran::factory(5)->create(['status' => 'selesai']);
        // Pembayaran::factory(3)->create(['status' => 'menunggu']);
    }
}