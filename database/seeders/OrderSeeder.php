<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Ensure a normal user exists
        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'User Biasa', 'password' => bcrypt('password123'), 'role' => 'user']
        );

        // Get a product to order
        $product = Product::first();
        if (!$product) {
            return; // No products, skip
        }

        // Create sample orders
        Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'total_price' => $product->price * 2,
            'address' => 'Jl. Mawar No. 1, Jakarta',
            'status' => 'Diproses',
        ]);

        Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'total_price' => $product->price * 1,
            'address' => 'Jl. Melati No. 3, Bandung',
            'status' => 'Dikirim',
        ]);

        Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'total_price' => $product->price * 3,
            'address' => 'Jl. Kenanga No. 7, Surabaya',
            'status' => 'Selesai',
        ]);
    }
}