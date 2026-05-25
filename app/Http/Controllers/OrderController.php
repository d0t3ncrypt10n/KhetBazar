<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use App\Services\NotificationService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected NotificationService $notificationService,
    ) {}

    /**
     * POST /api/orders — Place a new order (buyer)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'delivery_address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Check minimum order quantity
        if ($validated['quantity'] < $product->min_order_quantity) {
            return response()->json([
                'message' => "Minimum order quantity is {$product->min_order_quantity} {$product->unit}.",
            ], 422);
        }

        // Check available quantity
        if ($validated['quantity'] > $product->quantity) {
            return response()->json([
                'message' => 'Requested quantity exceeds available stock.',
            ], 422);
        }

        $totalPrice = $validated['quantity'] * $product->price_per_unit;

        $order = Order::create([
            'buyer_id' => $request->user()->id,
            'product_id' => $product->id,
            'farmer_id' => $product->farmer_id,
            'quantity' => $validated['quantity'],
            'price_per_unit' => $product->price_per_unit,
            'total_price' => $totalPrice,
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'delivery_address' => $validated['delivery_address'],
            'notes' => $validated['notes'] ?? null,
        ]);



        // Notify farmer
        $this->notificationService->create(
            $product->farmer_id,
            'order_placed',
            'New Order Received',
            "New order received for {$product->title}",
            ['order_id' => $order->id, 'product_id' => $product->id]
        );

        if ($request->expectsJson()) {
            return response()->json($order->load(['product', 'buyer']), 201);
        }

        return redirect()->route('buyer.orders')
            ->with('success', 'Order placed successfully.');
    }

    /**
     * GET /api/orders/{order} — View order details (owner only)
     */
    public function show(Request $request, Order $order)
    {
        $user = $request->user();

        if ($order->buyer_id !== $user->id && $order->farmer_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'You can only view your own orders.');
        }

        $order->load(['product', 'buyer', 'farmer', 'payment', 'dispute', 'reviews']);

        if ($request->expectsJson()) {
            return response()->json($order);
        }

        return view('shared.order-detail', compact('order'));
    }

    /**
     * PATCH /api/orders/{order}/accept — Accept a pending order (farmer)
     */
    public function accept(Request $request, Order $order)
    {
        if ($order->farmer_id !== $request->user()->id) {
            abort(403, 'You can only manage your own orders.');
        }

        $this->orderService->accept($order);

        if ($request->expectsJson()) {
            return response()->json($order->fresh());
        }

        return back()->with('success', 'Order accepted.');
    }

    /**
     * PATCH /api/orders/{order}/packed — Mark order as packed (farmer)
     */
    public function markPacked(Request $request, Order $order)
    {
        if ($order->farmer_id !== $request->user()->id) {
            abort(403, 'You can only manage your own orders.');
        }

        // Payment must be confirmed before packing
        if ($order->payment_status !== PaymentStatus::Confirmed) {
            return response()->json([
                'message' => 'Payment must be confirmed before marking as packed.',
            ], 422);
        }

        $this->orderService->markPacked($order);

        if ($request->expectsJson()) {
            return response()->json($order->fresh());
        }

        return back()->with('success', 'Order marked as packed.');
    }

    /**
     * PATCH /api/orders/{order}/in-transit — Mark order as in transit (farmer)
     */
    public function markInTransit(Request $request, Order $order)
    {
        if ($order->farmer_id !== $request->user()->id) {
            abort(403, 'You can only manage your own orders.');
        }

        $this->orderService->markInTransit($order);

        if ($request->expectsJson()) {
            return response()->json($order->fresh());
        }

        return back()->with('success', 'Order marked as in transit.');
    }

    /**
     * PATCH /api/orders/{order}/delivered — Confirm delivery (buyer)
     */
    public function confirmDelivery(Request $request, Order $order)
    {
        if ($order->buyer_id !== $request->user()->id) {
            abort(403, 'Only the buyer can confirm delivery.');
        }

        $this->orderService->confirmDelivery($order);

        if ($request->expectsJson()) {
            return response()->json($order->fresh());
        }

        return back()->with('success', 'Delivery confirmed.');
    }

    /**
     * POST /api/orders/{order}/cancel — Cancel order (buyer or farmer)
     */
    public function cancel(Request $request, Order $order)
    {
        $user = $request->user();

        if ($order->buyer_id !== $user->id && $order->farmer_id !== $user->id) {
            abort(403, 'You can only cancel your own orders.');
        }

        $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        $this->orderService->cancel($order, $user->id, $request->cancellation_reason ?? '');

        if ($request->expectsJson()) {
            return response()->json($order->fresh());
        }

        return back()->with('success', 'Order cancelled.');
    }
}
