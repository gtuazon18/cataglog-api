<?php

namespace App\Services;

use App\Contracts\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function getAllProducts(): Collection
    {
        return $this->productRepository->all();
    }

    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->find($id);
    }

    public function createProduct(array $data): Product
    {
        $this->validateProductData($data);
        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data): ?Product
    {
        $this->validateProductData($data);
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }

    private function validateProductData(array $data): void
    {
        $validator = validator($data, [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01'
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }
}
