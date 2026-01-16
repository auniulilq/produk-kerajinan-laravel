<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str; // Tambahkan ini

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Anyaman Bamboo'],
            ['name' => 'Kerajinan Kayu'],
            ['name' => 'Tekstil & Batik'],
            ['name' => 'Gerabah & Keramik'],
            ['name' => 'Aksesoris Tangan'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']), // Hasilnya: "anyaman-bamboo"
            ]);
        }
    }
}