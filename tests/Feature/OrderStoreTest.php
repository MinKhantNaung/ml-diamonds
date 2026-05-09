<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\OrderStatus;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class OrderStoreTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_place_order_with_valid_payload(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create();

        $file = UploadedFile::fake()->image('payment.jpg', 100, 100);

        $response = $this->post(route('orders.store'), [
            'product_id' => $product->id,
            'game_user_id' => '12345678',
            'server_id' => '9999',
            'screenshot' => $file,
        ]);

        $response->assertRedirect(route('top-up'));

        $this->assertDatabaseCount('orders', 1);

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame($product->id, $order->product_id);
        $this->assertSame('12345678', $order->game_user_id);
        $this->assertSame('9999', $order->server_id);
        $this->assertSame(OrderStatus::PENDING, $order->status);
        Storage::disk('public')->assertExists($order->screenshot_path);
    }

    public function test_order_rejects_inactive_product(): void
    {
        Storage::fake('public');

        $product = Product::factory()->inactive()->create();

        $response = $this->from(route('top-up'))->post(route('orders.store'), [
            'product_id' => $product->id,
            'game_user_id' => '12345678',
            'server_id' => '9999',
            'screenshot' => UploadedFile::fake()->image('payment.jpg'),
        ]);

        $response->assertSessionHasErrors('product_id');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_requires_screenshot(): void
    {
        $product = Product::factory()->create();

        $response = $this->from(route('top-up'))->post(route('orders.store'), [
            'product_id' => $product->id,
            'game_user_id' => '12345678',
            'server_id' => '9999',
        ]);

        $response->assertSessionHasErrors('screenshot');
    }
}
