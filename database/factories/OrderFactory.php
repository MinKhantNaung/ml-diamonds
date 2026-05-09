<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\OrderStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'game_user_id' => (string) fake()->numerify('########'),
            'server_id' => (string) fake()->numberBetween(1000, 9999),
            'screenshot_path' => 'order-screenshots/placeholder.png',
            'status' => OrderStatus::PENDING,
            'admin_note' => null,
        ];
    }
}
