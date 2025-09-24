<?php

namespace Tests\Feature;

use App\Models\Product;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    public function test_can_get_all_products(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
                ->assertJsonCount(3)
                ->assertJsonStructure([
                    '*' => ['id', 'name', 'price']
                ]);
    }

    public function test_can_create_product(): void
    {
        $productData = [
            'name' => 'Test Product',
            'price' => 99.99
        ];

        $response = $this->postJson('/api/products', $productData);

        $response->assertStatus(201)
                ->assertJson([
                    'name' => 'Test Product',
                    'price' => 99.99
                ]);

        $this->assertDatabaseHas('products', $productData);
    }

    public function test_can_get_single_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price
                ]);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create();
        $updateData = [
            'name' => 'Updated Product',
            'price' => 149.99
        ];

        $response = $this->putJson("/api/products/{$product->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $product->id,
                    'name' => 'Updated Product',
                    'price' => 149.99
                ]);

        $this->assertDatabaseHas('products', $updateData);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
                ->assertJson(['message' => 'Product deleted successfully']);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_returns_404_for_nonexistent_product(): void
    {
        $response = $this->getJson('/api/products/999');

        $response->assertStatus(404)
                ->assertJson([
                    'error' => true,
                    'message' => 'Product not found'
                ]);
    }

    public function test_validation_errors_for_invalid_data(): void
    {
        $invalidData = [
            'name' => '',
            'price' => -10
        ];

        $response = $this->postJson('/api/products', $invalidData);

        $response->assertStatus(400)
                ->assertJson([
                    'error' => true,
                    'message' => 'Validation failed'
                ])
                ->assertJsonStructure(['details']);
    }

    public function test_validation_errors_for_missing_name(): void
    {
        $invalidData = [
            'price' => 99.99
        ];

        $response = $this->postJson('/api/products', $invalidData);

        $response->assertStatus(400)
                ->assertJson([
                    'error' => true,
                    'message' => 'Validation failed'
                ]);
    }

    public function test_validation_errors_for_negative_price(): void
    {
        $invalidData = [
            'name' => 'Test Product',
            'price' => -10
        ];

        $response = $this->postJson('/api/products', $invalidData);

        $response->assertStatus(400)
                ->assertJson([
                    'error' => true,
                    'message' => 'Validation failed'
                ]);
    }
}
