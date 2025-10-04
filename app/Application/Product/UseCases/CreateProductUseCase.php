<?php

namespace App\Application\Product\UseCases;

use App\Domain\Product\Entities\Product;
use App\Domain\Product\ValueObjects\Price;
use App\Domain\Product\Repositories\ProductRepositoryInterface;
use App\Application\Core\Interfaces\EventDispatcherInterface;

class CreateProductUseCase
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private EventDispatcherInterface $eventDispatcher
    ) {}

    public function execute(array $data): Product
    {
        $price = new Price($data['price']);
        
        $product = Product::create(
            $data['name'],
            $data['description'],
            $price,
            $data['stock'],
            $data['brand'],
            $data['attributes'] ?? []
        );

        $this->productRepository->save($product);
        $this->eventDispatcher->dispatch($product->releaseEvents());

        return $product;
    }
}