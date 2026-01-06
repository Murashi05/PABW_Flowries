<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voucher>
 */
class VoucherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('DISC-####')),
            'discount' => $this->faker->numberBetween(10000, 50000),
            'quota' => 50,
            'valid_until' => $this->faker->dateTimeBetween('now', '+1 month'),
        ];
    }
}
