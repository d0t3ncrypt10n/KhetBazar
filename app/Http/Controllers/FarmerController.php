<?php

namespace App\Http\Controllers;

use App\Models\FarmerVerification;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    /**
     * GET /farmer/dashboard — Farmer dashboard
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $stats = [
            'total_listings' => $user->products()->count(),
            'active_listings' => $user->products()->where('is_active', true)->count(),
            'total_orders' => $user->farmerOrders()->count(),
            'pending_orders' => $user->farmerOrders()->where('status', 'pending')->count(),
            'recent_orders' => $user->farmerOrders()->with(['buyer', 'product'])->latest()->take(5)->get(),
        ];

        return view('farmer.dashboard', compact('stats', 'user'));
    }

    /**
     * GET /farmer/listings — My listings
     */
    public function listings(Request $request)
    {
        $listings = $request->user()->products()
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('farmer.listings.index', compact('listings'));
    }

    /**
     * GET /farmer/listings/create — Create listing form
     */
    public function createListing()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('farmer.listings.create', compact('categories'));
    }

    /**
     * GET /farmer/listings/{product}/edit — Edit listing form
     */
    public function editListing(Product $product)
    {
        if ($product->farmer_id !== auth()->id()) {
            abort(403);
        }
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('farmer.listings.edit', compact('product', 'categories'));
    }

    /**
     * GET /farmer/orders — Incoming orders
     */
    public function orders(Request $request)
    {
        $orders = $request->user()->farmerOrders()
            ->with(['buyer', 'product', 'payment'])
            ->latest()
            ->paginate(15);

        return view('farmer.orders', compact('orders'));
    }

    /**
     * GET /farmer/verification — KYC submission form
     */
    public function verificationForm(Request $request)
    {
        $verification = $request->user()->farmerVerification;
        return view('farmer.verification', compact('verification'));
    }

    /**
     * POST /farmer/verification — Submit KYC document
     */
    public function submitVerification(Request $request)
    {
        $validated = $request->validate([
            'document_type' => 'required|in:aadhaar,pan,kisan_card',
            'document_number' => 'required|string|max:50',
            'document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('document')->store('kyc', 'local');

        FarmerVerification::create([
            'farmer_id' => $request->user()->id,
            'document_type' => $validated['document_type'],
            'document_number' => $validated['document_number'],
            'document_path' => $path,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->route('farmer.verification.form')
            ->with('success', 'KYC document submitted. Awaiting admin approval.');
    }

    /**
     * GET /farmer/verification/status — Check verification status
     */
    public function verificationStatus(Request $request)
    {
        $verification = $request->user()->farmerVerification;

        if ($request->expectsJson()) {
            return response()->json([
                'is_verified' => $request->user()->is_verified,
                'verification' => $verification,
            ]);
        }

        return view('farmer.verification', compact('verification'));
    }
}
