<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

final class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Diamonds
            ['name' => '41 Diamonds', 'type' => 'diamond', 'diamond_amount' => 41, 'price' => 3000],
            ['name' => '202 Diamonds', 'type' => 'diamond', 'diamond_amount' => 202, 'price' => 10700],
            ['name' => '404 Diamonds', 'type' => 'diamond', 'diamond_amount' => 404, 'price' => 25000],
            ['name' => '829 Diamonds', 'type' => 'diamond', 'diamond_amount' => 829, 'price' => 45000],
            ['name' => '2,157 Diamonds', 'type' => 'diamond', 'diamond_amount' => 2157, 'price' => 102000],
            ['name' => '3,489 Diamonds', 'type' => 'diamond', 'diamond_amount' => 3489, 'price' => 170000],
            ['name' => '4,362 Diamonds', 'type' => 'diamond', 'diamond_amount' => 4362, 'price' => 220000],
            ['name' => '6,598 Diamonds', 'type' => 'diamond', 'diamond_amount' => 6598, 'price' => 310000],
            ['name' => '8,796 Diamonds', 'type' => 'diamond', 'diamond_amount' => 8796, 'price' => 485000],

            // Passes
            ['name' => 'Weekly Diamond Pass', 'type' => 'pass', 'diamond_amount' => null, 'price' => 6000],
            ['name' => 'Monthly Elite Pass', 'type' => 'pass', 'diamond_amount' => null, 'price' => 5500],
            ['name' => 'Weekly Elite Pass', 'type' => 'pass', 'diamond_amount' => null, 'price' => 5300],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
