<?php

namespace App\GraphQL\Queries;

use App\Application\Product\Queries\SearchProductsQuery;

class SearchProductsResolver
{
    public function __construct(
        private SearchProductsQuery $searchProductsQuery
    ) {}

    public function __invoke($root, array $args): array
    {
        $filters = $args['filter'] ?? [];
        
        return $this->searchProductsQuery->execute($filters);
    }
}