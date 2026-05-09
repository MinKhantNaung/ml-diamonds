<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

final class ProductApiTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_products_endpoint_returns_only_active_products(): void
    {
        Product::factory()->count(2)->create();
        Product::factory()->inactive()->create();

        $response = $this->getJson(route('api.products'));

        $response->assertOk()
            ->assertJsonCount(2, 'data');
    }
}
