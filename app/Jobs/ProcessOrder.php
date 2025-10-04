<?php

namespace App\Jobs;

use App\Models\Order;
use App\Domain\Product\Services\ProductService;
use App\Domain\Order\Services\CompensationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    public function __construct(public Order $order) {}

    public function handle(ProductService $productService, CompensationService $compensationService): void
    {
        try {
            Log::info("Starting order processing", ['order_id' => $this->order->getKey()]);

            // Eager load relationships to prevent N+1 queries
            $this->order->load(['items.product', 'user']);

            // Update order status to processing
            $this->order->update(['status' => 'processing']);

            // Process payment first (fail fast approach)
            $this->processPayment();

            // Process each order item (stock was already decremented during order creation)
            foreach ($this->order->items as $item) {
                // Validate stock availability again
                if ($item->product->stock < 0) {
                    throw new \Exception("Insufficient stock for product {$item->product_id}");
                }
            }

            // Complete the order
            $this->order->completeOrder();

            Log::info("Order processed successfully", ['order_id' => $this->order->getKey()]);

        } catch (\Exception $e) {
            Log::error("Order processing failed", [
                'order_id' => $this->order->getKey(),
                'error' => $e->getMessage()
            ]);
            
            // Trigger compensation
            $compensationService->compensateFailedOrder($this->order, $e->getMessage());
            
            $this->fail($e);
        }
    }

    private function processPayment(): void
    {
        // Simulate payment processing
        sleep(2);
        
        // 90% success rate for demo
        if (rand(1, 10) <= 9) {
            $this->order->update(['payment_status' => 'paid']);
        } else {
            throw new \Exception('Payment failed');
        }
    }

    public function failed(\Exception $exception): void
    {
        // Compensation is already handled in the handle method
        // This method is called after compensation is complete
        Log::error("Order processing job failed permanently", [
            'order_id' => $this->order->getKey(),
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // Send notification to administrators
        // In a real implementation, you might send an email or Slack notification
    }
}