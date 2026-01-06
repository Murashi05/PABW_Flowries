<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\User;
use App\Models\Ulasan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ulasan>
 */
class UlasanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
     public function definition(): array
    {
        // choose a (product, user) pair that doesn't already have an ulasan to respect unique constraint
        $attempts = 0;
        do {
            $Product = Product::inRandomOrder()->first() ?? Product::factory()->create();
            $user = User::where('role', 'pembeli')->inRandomOrder()->first() ?? User::factory()->pembeli()->create();
            $exists = Ulasan::where('produk_id', $Product->id)->where('user_id', $user->id)->exists();
            $attempts++;
        } while ($exists && $attempts < 10);
        
        $komentarSamples = [
            "Buketnya sangat cantik dan fresh! Pengiriman cepat sekali.",
            "Kualitas bunga premium, packing rapi. Puas banget!",
            "Harumnya semriwing, bunganya segar banget. Recommended!",
            "Pelayanan bagus, buket sesuai gambar. Akan order lagi.",
            "Warnanya lebih cantik dari foto, seller ramah dan profesional.",
            "Bunganya tahan lama, sudah 5 hari masih segar. Thank you!",
            "Cocok banget untuk anniversary, pasangan suka sekali.",
            "Packaging aman, bunga tidak rusak sama sekali. Good job!",
            "Harga worth it dengan kualitas yang diberikan. Puas!",
            "Proses order mudah, CS responsif. Pengalaman berbelanja menyenangkan."
        ];
        
        return [
            'produk_id' => $Product->id,
            'user_id' => $user->id,
            'rating' => $this->faker->numberBetween(4, 5),
            'komentar' => $this->faker->randomElement($komentarSamples),
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }

    public function highRating()
    {
        return $this->state(function (array $attributes) {
            return [
                'rating' => $this->faker->numberBetween(4, 5),
            ];
        });
    }

    public function lowRating()
    {
        return $this->state(function (array $attributes) {
            return [
                'rating' => $this->faker->numberBetween(1, 3),
            ];
        });
    }
}