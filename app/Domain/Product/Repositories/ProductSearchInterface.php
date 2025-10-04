<?php

namespace App\Domain\Product\Repositories;

interface ProductSearchInterface
{
    public function search(array $filters): array;
    public function index(array $data): void;
}