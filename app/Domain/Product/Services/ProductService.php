<?php

namespace App\Domain\Product\Services;

use App\Domain\Product\Entities\Product;
use Illuminate\Support\Facades\DB;
use App\Domain\Product\Repositories\ProductRepositoryInterface;
use App\Domain\Product\Events\ProductCreated;
use App\Domain\Product\Events\ProductUpdated;
use App\Domain\Product\Events\ProductStockUpdated;

class ProductService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = $this->productRepository->create($data);
            
            // Elasticsearch index
            event(new ProductCreated($product));
            
            return $product;
        });
    }

    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product = $this->productRepository->update($product, $data);
            
            // Elasticsearch update
            event(new ProductUpdated($product));
            
            return $product;
        });
    }

    public function updateStock(Product $product, int $quantity): void
    {
        DB::transaction(function () use ($product, $quantity) {
            // Pessimistic locking for race conditions
            $lockedProduct = $this->productRepository->lockForUpdate($product->getId());
            
            if ($lockedProduct->getStock() < $quantity) {
                throw new \Exception('Insufficient stock');
            }
            
            $lockedProduct->updateStock($quantity);
            $this->productRepository->update($lockedProduct, []);
            
            event(new ProductStockUpdated($lockedProduct, $quantity));
        });
    }
}