<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * POST /api/reviews — Submit a review (delivered order only, one per order per user)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $user = $request->user();

        // Must be delivered
        if ($order->status !== OrderStatus::Delivered && $order->status !== OrderStatus::Disputed) {
            return response()->json([
                'message' => 'Reviews can only be submitted for delivered orders.',
            ], 422);
        }

        // Must be buyer or farmer of this order
        if ($order->buyer_id !== $user->id && $order->farmer_id !== $user->id) {
            abort(403, 'You can only review orders you are part of.');
        }

        // Determine reviewee: buyer reviews farmer, farmer reviews buyer
        $revieweeId = $user->id === $order->buyer_id ? $order->farmer_id : $order->buyer_id;

        // Check unique constraint (order_id, reviewer_id)
        $existingReview = Review::where('order_id', $order->id)
            ->where('reviewer_id', $user->id)
            ->first();

        if ($existingReview) {
            return response()->json([
                'message' => 'You have already reviewed this order.',
            ], 422);
        }

        $review = Review::create([
            'order_id' => $order->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $revieweeId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json($review, 201);
        }

        return back()->with('success', 'Review submitted.');
    }
}
