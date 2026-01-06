<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PesananCustom>
 */
class PesananCustomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'produk_id' => 1,
            'nama_pelanggan' => $this->faker->name(),
            'nomor_telepon' => $this->faker->phoneNumber(),
            'jumlah' => $this->faker->numberBetween(1, 3),
            'total' => $this->faker->numberBetween(100000, 300000),
            'bukti_pembayaran' => 'bukti.jpg',
            'status' => $this->faker->randomElement(['Pesanan Diterima', 'Pesanan Diproses', 'Pesanan Selesai']),
        ];
    }
}
