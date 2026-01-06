<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('users')->truncate();
        Schema::enableForeignKeyConstraints();
        $users = [
            [
            // 1. Admin User (Owner/Super Admin) - Bisa kelola user, lihat produk
                'name' => 'Muhammad Rafi Shidqi',
                'email' => 'rafi@flowries.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin_user',
            ],

            // 2. Admin Produk - Bisa kelola produk & voucher
            [
                'name' => 'Salwa Kailalita',
                'email' => 'salwa@flowries.com',
                'password' => Hash::make('staff123'),
                'role' => 'admin_produk',
            ],

            // 3. Pembeli
            [
                'name' => 'Sinta Nurhidayanti',
                'email' => 'sinta@gmail.com',
                'password' => Hash::make('user123'),
                'role' => 'pembeli',
            ]
        ];
        foreach ($users as $user) {
            User::create($user);
        }
        $this->command->info('User table seeded!');
    }
}
