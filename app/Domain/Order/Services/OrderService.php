<?php

namespace App\Domain\Order\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Domain\Order\Contracts\OrderRepositoryInterface;
use App\Infrastructure\Core\Services\DistributedLockService;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private DistributedLockService $lockService
    ) {}

    public function createOrder(User $user, Product $product, int $quantity, array $shippingAddress): Order
    {
        // Use distributed lock to prevent race conditions on stock updates
        $lockKey = "product_stock_{$product->getKey()}";
        
        return $this->lockService->executeWithLock($lockKey, function () use ($user, $product, $quantity, $shippingAddress) {
            return DB::transaction(function () use ($user, $product, $quantity, $shippingAddress) {
                // Refresh product to get latest stock
                $product->refresh();
                
                // Validate stock again after acquiring lock
                if ($product->stock < $quantity) {
                    throw new \Exception('Insufficient stock available');
                }
                
                // Calculate total
                $totalAmount = $product->price * $quantity;
                
                // Create order
                $order = $this->orderRepository->create([
                    'user_id' => $user->getKey(),
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_status' => 'pending',
                    'shipping_address' => $shippingAddress,
                ]);
                
                // Create order item
                $order->items()->create([
                    'product_id' => $product->getKey(),
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);
                
                // Reserve stock immediately
                $product->decrement('stock', $quantity);
                
                // Dispatch to queue for payment processing
                \App\Jobs\ProcessOrder::dispatch($order);
                
                return $order;
            });
        }, 30); // 30 second lock timeout
    }

    public function completeOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order->completeOrder();
            $this->orderRepository->update($order, []);
        });
    }
}