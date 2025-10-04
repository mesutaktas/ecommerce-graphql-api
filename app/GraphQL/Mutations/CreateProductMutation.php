<?php

namespace App\GraphQL\Mutations;

use App\Application\Product\UseCases\CreateProductUseCase;

class CreateProductMutation
{
    public function __construct(
        private CreateProductUseCase $createProductUseCase
    ) {}

    public function __invoke($root, array $args): array
    {
        try {
            $product = $this->createProductUseCase->execute($args['input']);
            
            return [
                'success' => true,
                'product' => $this->formatProduct($product)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    private function formatProduct($product): array
    {
        return [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'price' => $product->getPrice()->getAmount(),
            'stock' => $product->getStock(),
            'brand' => $product->getBrand(),
            'in_stock' => $product->isInStock(),
            'attributes' => $product->getAttributes()
        ];
    }
}