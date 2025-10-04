<?php

namespace App\Application\Product\UseCases;

use App\Domain\Product\Repositories\ProductRepositoryInterface;
use App\Application\Core\Interfaces\EventDispatcherInterface;

class UpdateProductStockUseCase
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function execute(int $productId, int $quantity): void
    {
        $product = $this->productRepository->lockForUpdate($productId);
        
        if (!$product) {
            throw new \DomainException('Product not found');
        }

        $product->updateStock($quantity);
        
        $this->productRepository->save($product);
        $this->eventDispatcher->dispatch($product->releaseEvents());
    }
}