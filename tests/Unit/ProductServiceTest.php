<?php

namespace Tests\Unit;

use App\Contracts\ProductRepositoryInterface;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductService $productService;
    private ProductRepositoryInterface $productRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productRepository = new ProductRepository();
        $this->productService = new ProductService($this->productRepository);
    }

    public function test_can_get_all_products(): void
    {
        Product::factory()->count(3)->create();

        $products = $this->productService->getAllProducts();

        $this->assertCount(3, $products);
        $this->assertInstanceOf(Product::class, $products->first());
    }

    public function test_can_get_product_by_id(): void
    {
        $product = Product::factory()->create();

        $foundProduct = $this->productService->getProductById($product->id);

        $this->assertInstanceOf(Product::class, $foundProduct);
        $this->assertEquals($product->id, $foundProduct->id);
    }

    public function test_returns_null_for_nonexistent_product(): void
    {
        $product = $this->productService->getProductById(999);

        $this->assertNull($product);
    }

    public function test_can_create_product(): void
    {
        $productData = [
            'name' => 'Test Product',
            'price' => 99.99
        ];

        $product = $this->productService->createProduct($productData);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Test Product', $product->name);
        $this->assertEquals(99.99, $product->price);
        $this->assertDatabaseHas('products', $productData);
    }

    public function test_throws_validation_exception_for_invalid_data(): void
    {
        $this->expectException(ValidationException::class);

        $invalidData = [
            'name' => '',
            'price' => -10
        ];

        $this->productService->createProduct($invalidData);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create();
        $updateData = [
            'name' => 'Updated Product',
            'price' => 149.99
        ];

        $updatedProduct = $this->productService->updateProduct($product->id, $updateData);

        $this->assertInstanceOf(Product::class, $updatedProduct);
        $this->assertEquals('Updated Product', $updatedProduct->name);
        $this->assertEquals(149.99, $updatedProduct->price);
        $this->assertDatabaseHas('products', $updateData);
    }

    public function test_returns_null_when_updating_nonexistent_product(): void
    {
        $updateData = [
            'name' => 'Updated Product',
            'price' => 149.99
        ];

        $result = $this->productService->updateProduct(999, $updateData);

        $this->assertNull($result);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $result = $this->productService->deleteProduct($product->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_returns_false_when_deleting_nonexistent_product(): void
    {
        $result = $this->productService->deleteProduct(999);

        $this->assertFalse($result);
    }
}

class ProductRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private ProductRepositoryInterface $productRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productRepository = new ProductRepository();
    }

    public function test_can_get_all_products(): void
    {
        Product::factory()->count(3)->create();

        $products = $this->productRepository->all();

        $this->assertCount(3, $products);
        $this->assertInstanceOf(Product::class, $products->first());
    }

    public function test_can_find_product_by_id(): void
    {
        $product = Product::factory()->create();

        $foundProduct = $this->productRepository->find($product->id);

        $this->assertInstanceOf(Product::class, $foundProduct);
        $this->assertEquals($product->id, $foundProduct->id);
    }

    public function test_returns_null_for_nonexistent_product(): void
    {
        $product = $this->productRepository->find(999);

        $this->assertNull($product);
    }

    public function test_can_create_product(): void
    {
        $productData = [
            'name' => 'Test Product',
            'price' => 99.99
        ];

        $product = $this->productRepository->create($productData);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Test Product', $product->name);
        $this->assertEquals(99.99, $product->price);
        $this->assertDatabaseHas('products', $productData);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create();
        $updateData = [
            'name' => 'Updated Product',
            'price' => 149.99
        ];

        $updatedProduct = $this->productRepository->update($product->id, $updateData);

        $this->assertInstanceOf(Product::class, $updatedProduct);
        $this->assertEquals('Updated Product', $updatedProduct->name);
        $this->assertEquals(149.99, $updatedProduct->price);
        $this->assertDatabaseHas('products', $updateData);
    }

    public function test_returns_null_when_updating_nonexistent_product(): void
    {
        $updateData = [
            'name' => 'Updated Product',
            'price' => 149.99
        ];

        $result = $this->productRepository->update(999, $updateData);

        $this->assertNull($result);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $result = $this->productRepository->delete($product->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_returns_false_when_deleting_nonexistent_product(): void
    {
        $result = $this->productRepository->delete(999);

        $this->assertFalse($result);
    }
}
