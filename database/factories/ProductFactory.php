<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kategori = ['Romance', 'Anniversary', 'Birthday','Graduation'];
        $warna = ['Merah', 'Pink', 'Biru', 'Kuning', 'Ungu', 'Mix Color'];
        $bunga = ['Mawar', 'Lily', 'Tulip', 'Anggrek', 'Carnation', 'Baby Breath'];
        
        $namaBuket = 'Buket ' . $this->faker->randomElement($bunga) . ' ' . $this->faker->randomElement($warna);
        
        return [
            'nama_buket' => $namaBuket,
            'deskripsi' => $this->faker->sentence(15) . ' Cocok untuk ' . $this->faker->randomElement(['hadiah spesial', 'ucapan selamat', 'ungkapkan cinta', 'moment bahagia']) . '.',
            'harga' => $this->faker->numberBetween(150000, 800000),
            'kategori' => $this->faker->randomElement($kategori),
            'stok' => $this->faker->numberBetween(5, 30),
            'gambar' => 'buket-' . $this->faker->randomNumber(2) . '.jpg',
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function romance()
    {
        return $this->state(function (array $attributes) {
            return [
                'kategori' => 'Romance',
                'harga' => $this->faker->numberBetween(300000, 600000),
            ];
        });
    }

    public function birthday()
    {
        return $this->state(function (array $attributes) {
            return [
                'kategori' => 'Birthday', 
                'harga' => $this->faker->numberBetween(200000, 400000),
            ];
        });
    }

    public function graduation()
    {
        return $this->state(function (array $attributes) {
            return [
                'kategori' => 'graduation', 
                'harga' => $this->faker->numberBetween(100000, 200000),
            ];
        });
    }
}