<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin Raevault',
            'email' => 'admin@raevault.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Categories
        $categories = ['T-Shirt', 'Shirt', 'Hoodie', 'Jacket', 'Pants'];
        foreach ($categories as $cat) {
            $category = Category::create(['name' => $cat]);

            // Products per category
            for ($i = 1; $i <= 3; $i++) {
                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => "$cat Premium Model $i",
                    'price' => rand(150, 500) * 1000,
                    'description' => "Ini adalah deskripsi produk $cat yang sangat nyaman dipakai dan stylish.",
                    'image' => null // Use placeholder in view
                ]);

                // Variants
                $sizes = ['S', 'M', 'L', 'XL'];
                $colors = ['Black', 'White', 'Navy'];
                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        ProductVariant::create([
                            'product_id' => $product->id,
                            'size' => $size,
                            'color' => $color,
                            'stock' => rand(10, 50)
                        ]);
                    }
                }
            }
        }
    }
}
