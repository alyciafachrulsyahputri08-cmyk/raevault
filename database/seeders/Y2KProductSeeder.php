<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;

class Y2KProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = Category::all();

        foreach ($categories as $category) {
            $nameLower = strtolower($category->name);
            
            // Determine image and type based on category name
            $image = 'products/y2k_top.png';
            $productName = 'Y2K Retro ' . $category->name;
            $desc = 'Produk ' . $category->name . ' dengan gaya retro Y2K tahun 2000-an yang sangat trendy. Terbuat dari bahan berkualitas premium yang nyaman dipakai seharian dengan sentuhan gaya ikonik.';
            
            if (str_contains($nameLower, 'celana') || str_contains($nameLower, 'rok')) {
                $image = 'products/y2k_pants.png';
                $productName = 'Y2K Cargo/Denim ' . $category->name;
            } elseif (str_contains($nameLower, 'jaket') || str_contains($nameLower, 'sweater') || str_contains($nameLower, 'jas')) {
                $image = 'products/y2k_outerwear.png';
                $productName = 'Y2K Metallic ' . $category->name;
            } elseif (str_contains($nameLower, 'aksesoris') || str_contains($nameLower, 'dress') || str_contains($nameLower, 'pakaian renang')) {
                $image = 'products/y2k_outerwear.png'; // Fallback
                $productName = 'Y2K Essential ' . $category->name;
            }

            // Create product
            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productName,
                'description' => $desc,
                'price' => rand(10, 50) * 10000, // Random price between 100,000 and 500,000
                'image' => $image,
            ]);

            // Create variants
            $sizes = ['S', 'M', 'L', 'XL'];
            $colors = ['Pink', 'Silver', 'Black', 'Blue'];
            
            // Randomly select 2 sizes and 2 colors
            $selectedSizes = array_rand(array_flip($sizes), 2);
            $selectedColors = array_rand(array_flip($colors), 2);

            foreach ($selectedSizes as $size) {
                foreach ($selectedColors as $color) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'color' => $color,
                        'stock' => rand(10, 50),
                    ]);
                }
            }
        }
    }
}
