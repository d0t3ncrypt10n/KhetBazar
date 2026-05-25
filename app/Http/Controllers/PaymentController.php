<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    /**
     * POST /api/payments/submit-reference — Submit UTR/transaction reference (buyer)
     */
    public function submitReference(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'transaction_reference' => 'required|string|max:255',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->buyer_id !== $request->user()->id) {
            abort(403, 'You can only submit payment for your own orders.');
        }

        $payment = $this->paymentService->submitReference($order, $validated['transaction_reference']);

        if ($request->expectsJson()) {
            return response()->json($payment);
        }

        return back()->with('success', 'Payment reference submitted successfully.');
    }

    /**
     * PATCH /api/payments/{payment}/confirm — Confirm payment received (farmer)
     */
    public function confirm(Request $request, Payment $payment)
    {
        $order = $payment->order;

        if ($order->farmer_id !== $request->user()->id) {
            abort(403, 'You can only confirm payments for your own orders.');
        }

        $payment = $this->paymentService->confirm($payment, $request->user()->id);

        if ($request->expectsJson()) {
            return response()->json($payment);
        }

        return back()->with('success', 'Payment confirmed.');
    }
}
