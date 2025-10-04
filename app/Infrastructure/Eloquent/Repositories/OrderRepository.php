<?php

namespace App\Infrastructure\Eloquent\Repositories;

use App\Domain\Order\Contracts\OrderRepositoryInterface;
use App\Models\Order;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(Order $order, array $data): void
    {
        if (!empty($data)) {
            $order->update($data);
        }
    }

    public function findById(int $id): ?Order
    {
        return Order::find($id);
    }
}