<?php

namespace App\Application\Product\Queries;

use App\Domain\Product\Repositories\ProductSearchInterface;

class SearchProductsQuery
{
    public function __construct(
        private ProductSearchInterface $productSearch
    ) {}

    public function execute(array $filters): array
    {
        return $this->productSearch->search($filters);
    }
}