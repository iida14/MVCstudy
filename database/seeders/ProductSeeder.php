<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'ノートPC', 'price' => 89800, 'stock' => 5],
            ['name' => 'ワイヤレスマウス', 'price' => 2980, 'stock' => 25],
            ['name' => 'USB-Cケーブル', 'price' => 1280, 'stock' => 50],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}