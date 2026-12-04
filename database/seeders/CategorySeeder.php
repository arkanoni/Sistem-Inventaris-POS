<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan Ringan', 'description' => 'Snack, keripik, biskuit, dan cokelat'],
            ['name' => 'Minuman', 'description' => 'Air mineral, teh, kopi, dan minuman kemasan'],
            ['name' => 'Sembako', 'description' => 'Beras, minyak, gula, telur, dan kebutuhan pokok'],
            ['name' => 'Mie & Makanan Instan', 'description' => 'Mi instan, bubur instan, dan makanan siap saji'],
            ['name' => 'Perlengkapan Mandi', 'description' => 'Sabun, sampo, pasta gigi, dan sikat gigi'],
            ['name' => 'Kebersihan Rumah', 'description' => 'Deterjen, pembersih lantai, dan pewangi'],
            ['name' => 'Alat Tulis', 'description' => 'Pulpen, buku, dan perlengkapan sekolah'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
