<?php

namespace App\Domain\Order\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class CompensationService
{
    /**
     * Compensate for a failed order by rolling back changes
     */
    public function compensateFailedOrder(Order $order, string $reason = 'Payment failed'): void
    {
        DB::transaction(function () use ($order, $reason) {
            Log::info('Starting order compensation', [
                'order_id' => $order->getKey(),
                'reason' => $reason
            ]);

            try {
                // 1. Restore product stock
                $this->restoreProductStock($order);

                // 2. Update order status to cancelled
                $order->update([
                    'status' => 'cancelled',
                    'payment_status' => 'failed',
                    'cancelled_at' => now(),
                    'cancellation_reason' => $reason,
                ]);

                // 3. Log compensation completion
                Log::info('Order compensation completed', [
                    'order_id' => $order->getKey(),
                    'reason' => $reason
                ]);

            } catch (Exception $e) {
                Log::error('Order compensation failed', [
                    'order_id' => $order->getKey(),
                    'reason' => $reason,
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }
        });
    }

    /**
     * Compensate for a cancelled order
     */
    public function compensateCancelledOrder(Order $order, string $reason = 'User cancelled'): void
    {
        DB::transaction(function () use ($order, $reason) {
            Log::info('Starting cancellation compensation', [
                'order_id' => $order->getKey(),
                'reason' => $reason
            ]);

            try {
                // 1. Restore product stock if it was already decremented
                if (in_array($order->status, ['confirmed', 'processing'])) {
                    $this->restoreProductStock($order);
                }

                // 2. Process refund if payment was completed
                if ($order->payment_status === 'paid') {
                    $this->processRefund($order);
                }

                // 3. Update order status
                $order->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancellation_reason' => $reason,
                ]);

                Log::info('Cancellation compensation completed', [
                    'order_id' => $order->getKey(),
                    'reason' => $reason
                ]);

            } catch (Exception $e) {
                Log::error('Cancellation compensation failed', [
                    'order_id' => $order->getKey(),
                    'reason' => $reason,
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }
        });
    }

    /**
     * Restore product stock for order items
     */
    private function restoreProductStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            
            if ($product) {
                $product->increment('stock', $item->quantity);
                
                Log::info('Stock restored', [
                    'product_id' => $product->getKey(),
                    'quantity_restored' => $item->quantity,
                    'new_stock' => $product->stock
                ]);
            }
        }
    }

    /**
     * Process refund for the order
     */
    private function processRefund(Order $order): void
    {
        // In a real implementation, this would integrate with payment provider
        Log::info('Processing refund', [
            'order_id' => $order->getKey(),
            'refund_amount' => $order->total_amount
        ]);

        // Update payment status
        $order->update([
            'payment_status' => 'refunded',
            'refunded_at' => now(),
        ]);

        // Here you would call the payment provider's refund API
        // Example: $this->paymentProvider->refund($order->payment_id, $order->total_amount);
    }

    /**
     * Compensate for inventory shortage
     */
    public function compensateInventoryShortage(Order $order, array $unavailableItems): void
    {
        DB::transaction(function () use ($order, $unavailableItems) {
            Log::info('Starting inventory shortage compensation', [
                'order_id' => $order->getKey(),
                'unavailable_items' => $unavailableItems
            ]);

            $totalRefundAmount = 0;

            foreach ($unavailableItems as $itemId) {
                $item = $order->items()->find($itemId);
                if ($item) {
                    $refundAmount = $item->quantity * $item->unit_price;
                    $totalRefundAmount += $refundAmount;

                    // Mark item as unavailable
                    $item->update([
                        'status' => 'unavailable',
                        'refund_amount' => $refundAmount,
                    ]);
                }
            }

            // Process partial refund if needed
            if ($totalRefundAmount > 0) {
                $this->processPartialRefund($order, $totalRefundAmount);
            }

            // Update order total
            $order->update([
                'total_amount' => $order->total_amount - $totalRefundAmount,
            ]);

            Log::info('Inventory shortage compensation completed', [
                'order_id' => $order->getKey(),
                'refund_amount' => $totalRefundAmount
            ]);
        });
    }

    /**
     * Process partial refund
     */
    private function processPartialRefund(Order $order, float $refundAmount): void
    {
        Log::info('Processing partial refund', [
            'order_id' => $order->getKey(),
            'refund_amount' => $refundAmount
        ]);

        // Here you would call the payment provider's partial refund API
        // Example: $this->paymentProvider->partialRefund($order->payment_id, $refundAmount);
    }
}