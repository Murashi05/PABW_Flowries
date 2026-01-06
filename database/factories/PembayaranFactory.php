<?php
// [file name]: database/factories/PembayaranFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where('role', 'pembeli')->inRandomOrder()->first() ?? User::factory()->pembeli()->create();
        $metode = ['Transfer Bank', 'E-Wallet', 'Kartu Kredit'];
        $status = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];
        
        return [
            'user_id' => $user->id,
            'nama_pengguna' => $user->name,
            'metode_pembayaran' => $this->faker->randomElement($metode),
            'total_pembayaran' => $this->faker->numberBetween(200000, 800000),
            'status' => $this->faker->randomElement($status),
            'bukti_pembayaran' => $this->faker->optional(0.7)->passthrough('bukti-' . $this->faker->randomNumber(3) . '.jpg'),
        ];
    }

    public function selesai()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'selesai',
            ];
        });
    }

    public function menunggu()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'menunggu',
            ];
        });
    }
    
}