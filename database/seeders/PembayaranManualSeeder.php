<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PembayaranManualSeeder extends Seeder
{
    public function run(): void
    {
        $pembeli = User::where('role', 'pembeli')->get();
        $metode = ['Transfer Bank', 'E-Wallet', 'Kartu Kredit'];
        
        foreach ($pembeli as $user) {
            for ($i = 0; $i < rand(1, 2); $i++) {
                Pembayaran::create([
                    'user_id' => $user->id,
                    'nama_pengguna' => $user->name,
                    'metode_pembayaran' => $metode[array_rand($metode)],
                    'total_pembayaran' => rand(200000, 800000),
                    'status' => 'selesai',
                    'bukti_pembayaran' => rand(0, 1) ? 'bukti-' . rand(1, 10) . '.jpg' : null,
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        $this->command->info('Berhasil menambahkan sample pembayaran!');
    }
}