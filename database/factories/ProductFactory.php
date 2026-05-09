<?php

namespace Database\Factories;

use App\Models\Product;
use App\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true).' Diamonds',
            'type' => ProductType::DIAMOND,
            'diamond_amount' => fake()->numberBetween(50, 5000),
            'price' => fake()->numberBetween(1000, 50000),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'is_active' => false,
        ]);
    }

    public function pass(): static
    {
        return $this->state(fn (): array => [
            'name' => fake()->words(3, true).' Pass',
            'type' => ProductType::PASS,
            'diamond_amount' => null,
        ]);
    }
}
