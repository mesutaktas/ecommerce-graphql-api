<?php

namespace App\Infrastructure\Elasticsearch\Listeners;

use App\Domain\Product\Events\ProductCreated;
use App\Domain\Product\Events\ProductStockUpdated;
use App\Domain\Product\Repositories\ProductSearchInterface;

class ProductEventSubscriber
{
    public function __construct(
        private ProductSearchInterface $productSearch
    ) {}

    public function handleProductCreated(ProductCreated $event): void
    {
        $product = $event->product;
        
        $this->productSearch->index([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice()->getAmount(),
            'brand' => $product->getBrand(),
            'in_stock' => $product->isInStock(),
            'attributes' => $product->getAttributes()
        ]);
    }

    public function subscribe(): array
    {
        return [
            ProductCreated::class => 'handleProductCreated',
            ProductStockUpdated::class => 'handleProductStockUpdated',
        ];
    }
}