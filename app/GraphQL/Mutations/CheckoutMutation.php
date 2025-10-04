<?php

namespace App\GraphQL\Mutations;

use App\Domain\Order\Services\OrderService;
use App\Infrastructure\Core\Services\IdempotencyService;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutMutation
{
    public function __construct(
        private OrderService $orderService,
        private IdempotencyService $idempotencyService
    ) {}

    public function checkout($_, array $args)
    {
        /** @var User $user */
        $user = Auth::user();
        
        // Generate idempotency key from request data
        $idempotencyKey = $this->idempotencyService->generateKey([
            'product_id' => $args['product_id'],
            'quantity' => $args['quantity'],
            'shipping_address' => $args['shipping_address'],
        ], $user->getKey());

        // Execute checkout with idempotency protection
        return $this->idempotencyService->executeOnce($idempotencyKey, function () use ($args, $user) {
            $product = Product::findOrFail($args['product_id']);
            $quantity = $args['quantity'];

            // Validate stock
            if ($product->stock < $quantity) {
                throw new \Exception('Insufficient stock');
            }

            $order = $this->orderService->createOrder(
                $user,
                $product,
                $quantity,
                $args['shipping_address']
            );

            return [
                'order' => $order,
                'payment_url' => $this->generatePaymentUrl($order),
            ];
        });
    }

    private function generatePaymentUrl($order): string
    {
        // Fake payment URL - in real scenario integrate with payment provider
        return url("/payment/{$order->id}/process");
    }
}