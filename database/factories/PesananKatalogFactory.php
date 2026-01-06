<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PesananKatalog>
 */
class PesananKatalogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pelanggan' => $this->faker->name(),
            'nomor_telepon' => $this->faker->phoneNumber(),
            'ukuran_buket' => $this->faker->randomElement(['Small', 'Medium', 'Large']),
            'bunga' => $this->faker->randomElement(['Mawar', 'Tulip', 'Lily']),
            'filler' => 'Baby breath',
            'daun' => 'Eucalyptus',
            'kertas' => 'Pink pastel',
            'kartu_ucapan' => 'Selamat ulang tahun!',
            'harga' => $this->faker->numberBetween(100000, 250000),
            'bukti_pembayaran' => 'bukti.jpg',
            'status' => $this->faker->randomElement(['Pesanan Diterima', 'Pesanan Diproses', 'Pesanan Selesai']),
        ];
    }
}
