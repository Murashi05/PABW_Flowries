<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Keranjang>
 */
class KeranjangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $Product = Product::inRandomOrder()->first() ?? Product::factory()->create();
        $quantity = $this->faker->numberBetween(1, 3);
        
        return [
            'produk_id' => $Product->id,
            'user_id' => User::where('role', 'pembeli')->inRandomOrder()->first()->id ?? User::factory()->pembeli()->create()->id,
            'quantity' => $quantity,
            'subtotal' => $Product->harga * $quantity,
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}