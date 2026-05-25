<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    /**
     * GET /buyer/dashboard — Buyer dashboard
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $orders = $user->buyerOrders();

        $stats = [
            'total_orders' => $orders->count(),
            'active_orders' => (clone $orders)->whereIn('status', [
                OrderStatus::Pending,
                OrderStatus::Accepted,
            ])->count(),
            'delivered_orders' => (clone $orders)->where('status', OrderStatus::Delivered)->count(),
            'total_spent' => (clone $orders)->where('status', OrderStatus::Delivered)->sum('total_price'),
            'recent_orders' => (clone $orders)->with(['product', 'farmer'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('buyer.dashboard', compact('user', 'stats'));
    }

    /**
     * GET / — Buyer home page with listing grid
     */
    public function home()
    {
        $listings = Product::with(['farmer', 'category'])
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        $farmerCount = \App\Models\User::where('role', \App\Enums\UserRole::Farmer)->count();

        return view('welcome', compact('listings', 'categories', 'farmerCount'));
    }

    /**
     * GET /buyer/orders — My orders
     */
    public function orders(Request $request)
    {
        $orders = $request->user()->buyerOrders()
            ->with(['product', 'farmer', 'payment'])
            ->latest()
            ->paginate(15);

        return view('buyer.orders', compact('orders'));
    }

    /**
     * GET /listings/{product} — Single listing detail page
     */
    public function listingDetail(Product $product)
    {
        $product->load(['farmer', 'category']);

        $farmerReviews = $product->farmer->reviewsReceived()
            ->with('reviewer')
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('buyer.listing-detail', compact('product', 'farmerReviews'));
    }

    /**
     * GET /orders/{order} — Order detail page
     */
    public function orderDetail(Request $request, Order $order)
    {
        $user = $request->user();

        if ($order->buyer_id !== $user->id && $order->farmer_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $order->load(['product', 'buyer', 'farmer', 'payment', 'dispute', 'reviews']);

        return view('buyer.order-detail', compact('order'));
    }
}
