<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            'Kaos Pria',
            'Kemeja Pria',
            'Celana Panjang Pria',
            'Celana Pendek Pria',
            'Jaket Pria',
            'Sweater & Hoodie Pria',
            'Jas & Blazer Pria',
            'Kaos Wanita',
            'Kemeja Wanita',
            'Blouse Wanita',
            'Celana Panjang Wanita',
            'Rok Wanita',
            'Dress',
            'Jaket Wanita',
            'Sweater & Cardigan Wanita',
            'Pakaian Dalam Pria',
            'Pakaian Dalam Wanita',
            'Pakaian Renang',
            'Baju Tidur',
            'Pakaian Olahraga',
            'Aksesoris Pakaian (Topi, Ikat Pinggang)',
            'Pakaian Anak Laki-Laki',
            'Pakaian Anak Perempuan'
        ];

        $now = Carbon::now();
        $insertData = [];

        foreach ($categories as $category) {
            $insertData[] = [
                'name' => $category,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Use insertOrIgnore to avoid duplicates if run multiple times
        DB::table('categories')->insertOrIgnore($insertData);
    }
}
