<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop Computer', 'price' => 999.99],
            ['name' => 'Wireless Mouse', 'price' => 29.99],
            ['name' => 'Mechanical Keyboard', 'price' => 149.99],
            ['name' => 'Monitor 24"', 'price' => 299.99],
            ['name' => 'USB-C Cable', 'price' => 19.99],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
