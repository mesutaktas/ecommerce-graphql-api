<?php

namespace App\Domain\Product\Events;

use App\Domain\Product\Entities\Product;

class ProductCreated
{
    public function __construct(public Product $product) {}
}