<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * Guard: validates that a status transition is allowed.
     * Returns HTTP 422 if the transition is invalid.
     */
    public function transitionStatus(Order $order, OrderStatus $newStatus): void
    {
        if (!$order->status->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Cannot transition from '{$order->status->value}' to '{$newStatus->value}'.",
            ]);
        }

        $order->update(['status' => $newStatus]);
    }

    /**
     * Accept a pending order (farmer).
     */
    public function accept(Order $order): void
    {
        $this->transitionStatus($order, OrderStatus::Delivered);

        // Subtract order quantity from product stock
        $product = $order->product;
        $product->decrement('quantity', $order->quantity);

        // Deactivate listing if stock is depleted
        if ($product->fresh()->quantity <= 0) {
            $product->update(['is_active' => false]);
        }

        $this->notificationService->create(
            $order->buyer_id,
            'order_accepted',
            'Order Completed',
            "Your order was completed by {$order->farmer->name}",
            ['order_id' => $order->id]
        );
    }

    /**
     * Cancel an order (buyer or farmer).
     */
    public function cancel(Order $order, int $cancelledBy, string $reason = ''): void
    {
        $this->transitionStatus($order, OrderStatus::Cancelled);

        $order->update([
            'cancellation_reason' => $reason,
            'cancelled_by' => $cancelledBy,
        ]);

        // Notify the other party
        $notifyUserId = $cancelledBy === $order->buyer_id ? $order->farmer_id : $order->buyer_id;
        $this->notificationService->create(
            $notifyUserId,
            'order_cancelled',
            'Order Cancelled',
            "Order #{$order->id} was cancelled",
            ['order_id' => $order->id]
        );
    }

    /**
     * Mark order as packed (farmer).
     */
    public function markPacked(Order $order): void
    {
        $this->transitionStatus($order, OrderStatus::Packed);
    }

    /**
     * Mark order as in transit (farmer).
     */
    public function markInTransit(Order $order): void
    {
        $this->transitionStatus($order, OrderStatus::InTransit);
    }

    /**
     * Confirm delivery (buyer).
     */
    public function confirmDelivery(Order $order): void
    {
        $this->transitionStatus($order, OrderStatus::Delivered);

        // Notify both parties
        $this->notificationService->create(
            $order->farmer_id,
            'order_delivered',
            'Order Delivered',
            "Order #{$order->id} marked as delivered",
            ['order_id' => $order->id]
        );
        $this->notificationService->create(
            $order->buyer_id,
            'order_delivered',
            'Order Delivered',
            "Order #{$order->id} marked as delivered",
            ['order_id' => $order->id]
        );
    }
}
