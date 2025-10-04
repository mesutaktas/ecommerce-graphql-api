<?php

namespace App\Domain\Order\Contracts;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;
    public function update(Order $order, array $data): void;
    public function findById(int $id): ?Order;
}