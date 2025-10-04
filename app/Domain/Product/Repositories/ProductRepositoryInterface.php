<?php

namespace App\Domain\Product\Repositories;

use App\Domain\Product\Entities\Product;

interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;
    public function save(Product $product): void;
    public function delete(Product $product): void;
    public function lockForUpdate(int $id): ?Product;
    public function create(array $data): Product;
    public function update(Product $product, array $data): Product;
}