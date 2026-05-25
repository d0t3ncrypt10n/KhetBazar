<?php

namespace App\Http\Controllers;

use App\Enums\DisputeStatus;
use App\Enums\OrderStatus;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * POST /api/disputes — Raise a dispute on a delivered order (buyer only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reason' => 'required|in:payment_issue,quality_issue,delivery_issue,fraud,other',
            'description' => 'required|string|min:10',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->buyer_id !== $request->user()->id) {
            abort(403, 'You can only raise disputes on your own orders.');
        }

        if ($order->status !== OrderStatus::Delivered) {
            return response()->json([
                'message' => 'Disputes can only be raised on delivered orders.',
            ], 422);
        }

        // Check if dispute already exists
        if ($order->dispute) {
            return response()->json([
                'message' => 'A dispute has already been raised for this order.',
            ], 422);
        }

        $dispute = Dispute::create([
            'order_id' => $order->id,
            'raised_by' => $request->user()->id,
            'against' => $order->farmer_id,
            'reason' => $validated['reason'],
            'description' => $validated['description'],
            'status' => DisputeStatus::Open,
        ]);

        // Update order status to disputed
        $order->update(['status' => OrderStatus::Disputed]);

        // Notify admin and farmer
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $this->notificationService->create(
                $admin->id,
                'dispute_raised',
                'Dispute Raised',
                "Dispute raised on order #{$order->id}",
                ['order_id' => $order->id, 'dispute_id' => $dispute->id]
            );
        }

        $this->notificationService->create(
            $order->farmer_id,
            'dispute_raised',
            'Dispute Raised',
            "Dispute raised on order #{$order->id}",
            ['order_id' => $order->id, 'dispute_id' => $dispute->id]
        );

        if ($request->expectsJson()) {
            return response()->json($dispute, 201);
        }

        return back()->with('success', 'Dispute raised successfully.');
    }

    /**
     * GET /api/disputes/{dispute} — View dispute details (owner or admin)
     */
    public function show(Request $request, Dispute $dispute)
    {
        $user = $request->user();

        if ($dispute->raised_by !== $user->id && $dispute->against !== $user->id && !$user->isAdmin()) {
            abort(403, 'You do not have access to this dispute.');
        }

        $dispute->load(['order.product', 'raisedBy', 'against', 'resolvedBy']);

        if ($request->expectsJson()) {
            return response()->json($dispute);
        }

        return view('shared.dispute-detail', compact('dispute'));
    }

    /**
     * PATCH /api/disputes/{dispute} — Update dispute status (admin only)
     */
    public function update(Request $request, Dispute $dispute)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,under_review,resolved,closed',
            'resolution_notes' => 'nullable|string',
        ]);

        $dispute->update([
            'status' => $validated['status'],
            'resolution_notes' => $validated['resolution_notes'] ?? $dispute->resolution_notes,
            'resolved_by' => in_array($validated['status'], ['resolved', 'closed']) ? $request->user()->id : $dispute->resolved_by,
        ]);

        if ($request->expectsJson()) {
            return response()->json($dispute->fresh());
        }

        return back()->with('success', 'Dispute updated.');
    }
}
