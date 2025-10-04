<?php

namespace App\Domain\Product\Events;

use App\Domain\Product\Entities\Product;

class ProductStockUpdated
{
    public function __construct(
        public Product $product,
        public int $quantity
    ) {}
}