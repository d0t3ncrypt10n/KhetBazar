<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * Submit payment reference (buyer).
     * Buyer pays externally and submits UTR/transaction reference.
     */
    public function submitReference(Order $order, string $transactionReference): Payment
    {
        $payment = $order->payment;

        if (!$payment) {
            throw ValidationException::withMessages([
                'order' => 'No payment record found for this order.',
            ]);
        }

        if ($payment->status !== PaymentStatus::Unpaid && $payment->status !== PaymentStatus::Pending) {
            throw ValidationException::withMessages([
                'payment' => 'Payment reference has already been submitted.',
            ]);
        }

        $payment->update([
            'transaction_reference' => $transactionReference,
            'status' => PaymentStatus::ReferenceSubmitted,
        ]);

        $order->update([
            'payment_status' => PaymentStatus::ReferenceSubmitted,
        ]);

        // Notify farmer
        $this->notificationService->create(
            $order->farmer_id,
            'payment_reference_submitted',
            'Payment Reference Submitted',
            "Payment reference submitted for order #{$order->id}",
            ['order_id' => $order->id, 'payment_id' => $payment->id]
        );

        return $payment->fresh();
    }

    /**
     * Confirm payment received (farmer).
     */
    public function confirm(Payment $payment, int $confirmedBy): Payment
    {
        if ($payment->status !== PaymentStatus::ReferenceSubmitted) {
            throw ValidationException::withMessages([
                'payment' => 'Payment can only be confirmed after reference is submitted.',
            ]);
        }

        $payment->update([
            'status' => PaymentStatus::Confirmed,
            'confirmed_by' => $confirmedBy,
        ]);

        $order = $payment->order;
        $order->update([
            'payment_status' => PaymentStatus::Confirmed,
        ]);

        // Notify buyer
        $this->notificationService->create(
            $order->buyer_id,
            'payment_confirmed',
            'Payment Confirmed',
            "Payment confirmed for order #{$order->id}",
            ['order_id' => $order->id, 'payment_id' => $payment->id]
        );

        return $payment->fresh();
    }
}
