<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ulasan;
use App\Models\Product;
use App\Models\User;


class UlasanSeeder extends Seeder
{
    public function run(): void
    {
        // create unique (product, user) ulasan pairs to avoid unique constraint errors
        $products = Product::pluck('id')->toArray();
        $users = User::where('role', 'pembeli')->pluck('id')->toArray();
        if (empty($products) || empty($users)) {
            // fallback to factories if not enough data
            Ulasan::factory(25)->highRating()->create();
            Ulasan::factory(5)->lowRating()->create();
            return;
        }

        $pairs = [];
        foreach ($products as $p) {
            foreach ($users as $u) {
                $pairs[] = ['produk_id' => $p, 'user_id' => $u];
            }
        }

        shuffle($pairs);
        $count = min(30, count($pairs));
        for ($i = 0; $i < $count; $i++) {
            $pair = $pairs[$i];
            Ulasan::factory()->create([
                'produk_id' => $pair['produk_id'],
                'user_id' => $pair['user_id'],
            ]);
        }
    }
}