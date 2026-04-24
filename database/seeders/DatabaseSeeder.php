<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::where('username', 'admin')->doesntExist()) {
            User::create([
                'name' => 'Admin Kasir',
                'role' => 'admin',
                'username' => 'admin',
                'password' => Hash::make('admin'),
            ]);
        }

        if (User::where('username', 'kasir')->doesntExist()) {
            User::create([
                'name' => 'Kasir 1',
                'role' => 'kasir',
                'username' => 'kasir',
                'password' => Hash::make('kasir'),
            ]);
        }

        $products = [
            ['name' => 'Nasi Goreng Spesial', 'category' => 'Makanan', 'stock' => 50, 'price' => 15000],
            ['name' => 'Ayam Bakar Madu', 'category' => 'Makanan', 'stock' => 30, 'price' => 25000],
            ['name' => 'Mie Goreng Seafood', 'category' => 'Makanan', 'stock' => 8, 'price' => 18000],
            ['name' => 'Soto Ayam Kampung', 'category' => 'Makanan', 'stock' => 40, 'price' => 15000],
            ['name' => 'Es Teh Manis', 'category' => 'Minuman', 'stock' => 100, 'price' => 5000],
            ['name' => 'Jus Jeruk', 'category' => 'Minuman', 'stock' => 5, 'price' => 10000],
            ['name' => 'Sate Ayam Madura', 'category' => 'Makanan', 'stock' => 25, 'price' => 20000],
            ['name' => 'Ikan Bakar Gurame', 'category' => 'Makanan', 'stock' => 15, 'price' => 35000],
            ['name' => 'Nasi Putih', 'category' => 'Makanan', 'stock' => 200, 'price' => 5000],
            ['name' => 'Kopi Hitam', 'category' => 'Minuman', 'stock' => 50, 'price' => 7000],
            ['name' => 'Teh Tarik', 'category' => 'Minuman', 'stock' => 30, 'price' => 12000],
            ['name' => 'Kerupuk Udang', 'category' => 'Snack', 'stock' => 100, 'price' => 2000],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
