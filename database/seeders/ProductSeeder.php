<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Pastikan kategori ada
        $kaosCategory = Category::where('name', 'Kaos Pria')->first();
        $jaketCategory = Category::where('name', 'Jaket Pria')->first();

        if ($kaosCategory) {
            $product1 = Product::create([
                'category_id' => $kaosCategory->id,
                'name' => 'Kaos Polos Premium Putih',
                'description' => 'Kaos polos pria berbahan katun 100% premium yang sangat nyaman dan menyerap keringat. Cocok untuk dipakai sehari-hari atau sebagai gaya kasual.',
                'price' => 75000,
                'image' => 'products/kaos.png',
            ]);

            // Buat varian untuk kaos
            ProductVariant::create(['product_id' => $product1->id, 'size' => 'M', 'color' => 'Putih', 'stock' => 50]);
            ProductVariant::create(['product_id' => $product1->id, 'size' => 'L', 'color' => 'Putih', 'stock' => 45]);
            ProductVariant::create(['product_id' => $product1->id, 'size' => 'XL', 'color' => 'Putih', 'stock' => 30]);
        }

        if ($jaketCategory) {
            $product2 = Product::create([
                'category_id' => $jaketCategory->id,
                'name' => 'Jaket Kulit Hitam Elegan',
                'description' => 'Jaket kulit sintetis pria berwarna hitam pekat dengan potongan modern. Melindungi dari angin dan memberikan kesan maskulin dan stylish.',
                'price' => 250000,
                'image' => 'products/jaket.png',
            ]);

            // Buat varian untuk jaket
            ProductVariant::create(['product_id' => $product2->id, 'size' => 'L', 'color' => 'Hitam', 'stock' => 20]);
            ProductVariant::create(['product_id' => $product2->id, 'size' => 'XL', 'color' => 'Hitam', 'stock' => 15]);
        }
    }
}
