<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;
class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'category_id' => 1,
                'name' => 'Tas Anyaman Premium',
                'price' => 75000,
                'stock' => 20,
                'description' => 'Tas anyaman tangan berkualitas tinggi dari bambu pilihan.',
                'image' => 'products/sample_tas.jpg',
            ],
            [
                'category_id' => 1,
                'name' => 'Keranjang Bambu Mini',
                'price' => 35000,
                'stock' => 50,
                'description' => 'Keranjang kecil dari bambu, cocok untuk dekorasi.',
                'image' => 'products/keranjang_bambu.jpg',
            ],
            [
                'category_id' => 2,
                'name' => 'Ukiran Kayu Ornamen',
                'price' => 120000,
                'stock' => 15,
                'description' => 'Ornamen ukiran kayu halus untuk interior.',
                'image' => 'products/ukiran_kayu.jpg',
            ],
            [
                'category_id' => 2,
                'name' => 'Patung Kayu Nusantara',
                'price' => 180000,
                'stock' => 10,
                'description' => 'Patung kayu bertema budaya Nusantara.',
                'image' => 'products/patung_kayu.jpg',
            ],
            [
                'category_id' => 3,
                'name' => 'Kain Batik Tulis',
                'price' => 250000,
                'stock' => 8,
                'description' => 'Kain batik tulis motif klasik.',
                'image' => 'products/batik_tulis.jpg',
            ],
            [
                'category_id' => 3,
                'name' => 'Scarf Batik',
                'price' => 90000,
                'stock' => 25,
                'description' => 'Scarf batik lembut dengan motif modern.',
                'image' => 'products/scarf_batik.jpg',
            ],
            [
                'category_id' => 4,
                'name' => 'Vas Keramik Glaze',
                'price' => 140000,
                'stock' => 18,
                'description' => 'Vas keramik dengan finishing glaze elegan.',
                'image' => 'products/vas_keramik.jpg',
            ],
            [
                'category_id' => 4,
                'name' => 'Gelas Gerabah',
                'price' => 45000,
                'stock' => 60,
                'description' => 'Gelas gerabah natural, cocok untuk minuman hangat.',
                'image' => 'products/gelas_gerabah.jpg',
            ],
            [
                'category_id' => 5,
                'name' => 'Gelang Manik-Manik',
                'price' => 30000,
                'stock' => 40,
                'description' => 'Gelang cantik dari manik-manik warna-warni.',
                'image' => 'products/gelang_manik.jpg',
            ],
            [
                'category_id' => 5,
                'name' => 'Kalung Etnik',
                'price' => 65000,
                'stock' => 22,
                'description' => 'Kalung etnik dengan ornamen tradisional.',
                'image' => 'products/kalung_etnik.jpg',
            ],
        ];

        foreach ($products as $p) {
            $slug = Str::slug($p['name']);
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $p['category_id'],
                    'name' => $p['name'],
                    'slug' => $slug,
                    'price' => $p['price'],
                    'stock' => $p['stock'],
                    'description' => $p['description'],
                    'image' => $p['image'],
                ]
            );
        }
    }
}