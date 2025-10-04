<?php

namespace App\Domain\Order\Services;

use App\Domain\Order\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class OrderStateMachine
{
    public function __construct(
        private Order $order
    ) {}

    public function transitionTo(OrderStatus $newStatus, array $metadata = []): bool
    {
        $currentStatus = OrderStatus::from($this->order->status);

        if (!$currentStatus->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Cannot transition from {$currentStatus->value} to {$newStatus->value}"
            );
        }

        return DB::transaction(function () use ($newStatus, $metadata, $currentStatus) {
            // Update order status
            $this->order->update([
                'status' => $newStatus->value,
                'updated_at' => now(),
            ]);

            // Log the transition
            Log::info('Order status transition', [
                'order_id' => $this->order->getKey(),
                'from' => $currentStatus->value,
                'to' => $newStatus->value,
                'metadata' => $metadata,
                'user_id' => Auth::id(),
            ]);

            // Execute side effects based on new status
            $this->executeStatusSideEffects($newStatus, $metadata);

            return true;
        });
    }

    public function canTransitionTo(OrderStatus $newStatus): bool
    {
        $currentStatus = OrderStatus::from($this->order->status);
        return $currentStatus->canTransitionTo($newStatus);
    }

    public function getValidTransitions(): array
    {
        $currentStatus = OrderStatus::from($this->order->status);
        return $currentStatus->getValidTransitions();
    }

    public function isTerminal(): bool
    {
        $currentStatus = OrderStatus::from($this->order->status);
        return $currentStatus->isTerminal();
    }

    public function isCancellable(): bool
    {
        $currentStatus = OrderStatus::from($this->order->status);
        return $currentStatus->isCancellable();
    }

    private function executeStatusSideEffects(OrderStatus $status, array $metadata): void
    {
        match ($status) {
            OrderStatus::CONFIRMED => $this->handleConfirmed($metadata),
            OrderStatus::CANCELLED => $this->handleCancelled($metadata),
            OrderStatus::SHIPPED => $this->handleShipped($metadata),
            OrderStatus::DELIVERED => $this->handleDelivered($metadata),
            OrderStatus::REFUNDED => $this->handleRefunded($metadata),
            default => null,
        };
    }

    private function handleConfirmed(array $metadata): void
    {
        // Reserve stock, send confirmation email, etc.
        Log::info('Order confirmed', ['order_id' => $this->order->getKey()]);
    }

    private function handleCancelled(array $metadata): void
    {
        // Release stock, send cancellation email, process refund if needed
        Log::info('Order cancelled', [
            'order_id' => $this->order->getKey(),
            'reason' => $metadata['reason'] ?? 'No reason provided'
        ]);
    }

    private function handleShipped(array $metadata): void
    {
        // Send tracking information, update inventory
        Log::info('Order shipped', [
            'order_id' => $this->order->getKey(),
            'tracking_number' => $metadata['tracking_number'] ?? null
        ]);
    }

    private function handleDelivered(array $metadata): void
    {
        // Mark as completed, trigger review request
        Log::info('Order delivered', ['order_id' => $this->order->getKey()]);
    }

    private function handleRefunded(array $metadata): void
    {
        // Process refund, restore stock if needed
        Log::info('Order refunded', [
            'order_id' => $this->order->getKey(),
            'refund_amount' => $metadata['refund_amount'] ?? $this->order->total_amount
        ]);
    }
}