<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [nama produk, harga (Rp), stok]
        $products = [
            'Makanan Ringan' => [
                ['Chitato Sapi Panggang 68g', 11500, 40],
                ['Taro Net Seaweed 36g', 7000, 50],
                ['Oreo Original 133g', 9500, 35],
                ['Silverqueen Chunky Bar 58g', 15000, 20],
                ['Tango Wafer Vanilla 130g', 8500, 30],
            ],
            'Minuman' => [
                ['Aqua Botol 600ml', 4000, 100],
                ['Teh Botol Sosro 450ml', 5500, 60],
                ['Pocari Sweat 500ml', 8500, 40],
                ['Kopi ABC Susu Sachet', 1500, 150],
                ['Good Day Cappuccino Botol', 7500, 36],
            ],
            'Sembako' => [
                ['Beras Premium 5kg', 72000, 25],
                ['Minyak Goreng Bimoli 1L', 19500, 40],
                ['Gula Pasir 1kg', 17000, 50],
                ['Telur Ayam 1kg', 29000, 30],
                ['Tepung Terigu Segitiga Biru 1kg', 13500, 30],
            ],
            'Mie & Makanan Instan' => [
                ['Indomie Goreng', 3500, 200],
                ['Indomie Soto', 3300, 150],
                ['Mie Sedaap Ayam Bawang', 3300, 120],
                ['Pop Mie Ayam 75g', 6500, 60],
            ],
            'Perlengkapan Mandi' => [
                ['Lifebuoy Sabun Batang 70g', 3500, 60],
                ['Pepsodent Pasta Gigi 190g', 12500, 40],
                ['Sunsilk Sampo Sachet', 1000, 200],
                ['Sikat Gigi Formula', 6000, 45],
            ],
            'Kebersihan Rumah' => [
                ['Rinso Deterjen 770g', 21000, 25],
                ['Sunlight Pencuci Piring 800ml', 16500, 30],
                ['Super Pell Pembersih Lantai 770ml', 14000, 20],
            ],
            'Alat Tulis' => [
                ['Pulpen Standard AE7', 2500, 100],
                ['Buku Tulis Sidu 38 Lembar', 4500, 80],
                ['Pensil 2B Faber-Castell', 3500, 70],
            ],
        ];

        foreach ($products as $categoryName => $items) {
            $category = Category::where('name', $categoryName)->first();

            if (! $category) {
                continue;
            }

            foreach ($items as [$name, $price, $stock]) {
                Product::updateOrCreate(
                    ['name' => $name, 'category_id' => $category->id],
                    ['price' => $price, 'stock' => $stock]
                );
            }
        }
    }
}
