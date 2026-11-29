<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@toko.test'],
            [
                'name' => 'Admin Toko',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pegawai@toko.test'],
            [
                'name' => 'Pegawai Kasir',
                'password' => Hash::make('password'),
                'role' => 'pegawai',
                'is_active' => true,
            ]
        );

        $kategori = Category::firstOrCreate(
            ['name' => 'Umum'],
            ['description' => 'Kategori awal produk']
        );

        Product::firstOrCreate(
            ['name' => 'Produk Contoh'],
            [
                'category_id' => $kategori->id,
                'price' => 10000,
                'stock' => 25,
            ]
        );
    }
}
