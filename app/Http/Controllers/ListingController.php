<?php

namespace App\Http\Controllers;

use App\Helpers\LocationHelper;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingController extends Controller
{
    /**
     * GET /api/listings — Browse all active listings
     */
    public function index()
    {
        $listings = Product::with(['farmer', 'category'])
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        if (request()->expectsJson()) {
            return response()->json($listings);
        }

        return view('buyer.home', compact('listings'));
    }

    /**
     * GET /api/search — Search with filters (Section 3.7)
     */
    public function search(Request $request)
    {
        $query = Product::with(['farmer', 'category'])
            ->where('is_active', true);

        // Full-text search on title and description
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price_per_unit', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price_per_unit', '<=', $request->max_price);
        }

        // Location filters
        if ($request->filled('city')) {
            LocationHelper::filterByCity($query, $request->city);
        }
        if ($request->filled('state')) {
            LocationHelper::filterByState($query, $request->state);
        }

        // Unit filter
        if ($request->filled('unit')) {
            $query->where('unit', $request->unit);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'price_asc' => $query->orderBy('price_per_unit', 'asc'),
            'price_desc' => $query->orderBy('price_per_unit', 'desc'),
            default => $query->latest(),
        };

        $listings = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        if ($request->expectsJson()) {
            return response()->json($listings);
        }

        return view('buyer.search', compact('listings', 'categories'));
    }

    /**
     * GET /api/listings/{product} — Single listing detail
     */
    public function show(Product $product)
    {
        $product->load(['farmer', 'category', 'orders.reviews']);

        // Get reviews for this product's farmer
        $farmerReviews = $product->farmer->reviewsReceived()
            ->with('reviewer')
            ->latest('created_at')
            ->take(5)
            ->get();

        if (request()->expectsJson()) {
            return response()->json($product);
        }

        return view('buyer.listing-detail', compact('product', 'farmerReviews'));
    }

    /**
     * POST /api/listings — Create a new listing (verified farmer only)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|in:kg,quintal,ton,dozen,piece',
            'price_per_unit' => 'required|numeric|min:0.01',
            'min_order_quantity' => 'nullable|numeric|min:0.01',
            'harvest_date' => 'nullable|date',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
        ]);

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('listings', 'public');
            }
        }

        $product = Product::create([
            'farmer_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'price_per_unit' => $validated['price_per_unit'],
            'min_order_quantity' => $validated['min_order_quantity'] ?? 1,
            'harvest_date' => $validated['harvest_date'] ?? null,
            'images' => $imagePaths,
            'address' => $validated['address'] ?? $request->user()->address,
            'city' => $validated['city'] ?? $request->user()->city,
            'state' => $validated['state'] ?? $request->user()->state,
        ]);

        if ($request->expectsJson()) {
            return response()->json($product, 201);
        }

        return redirect()->route('farmer.listings.index')
            ->with('success', 'Listing created successfully.');
    }

    /**
     * PUT /api/listings/{product} — Update listing (verified farmer, own)
     */
    public function update(Request $request, Product $product)
    {
        if ($product->farmer_id !== $request->user()->id) {
            abort(403, 'You can only edit your own listings.');
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'sometimes|numeric|min:0.01',
            'unit' => 'sometimes|in:kg,quintal,ton,dozen,piece',
            'price_per_unit' => 'sometimes|numeric|min:0.01',
            'min_order_quantity' => 'nullable|numeric|min:0.01',
            'harvest_date' => 'nullable|date',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'is_active' => 'sometimes|boolean',
        ]);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $imagePaths = $product->images ?? [];
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('listings', 'public');
            }
            $validated['images'] = $imagePaths;
        }

        $product->update($validated);

        if ($request->expectsJson()) {
            return response()->json($product->fresh());
        }

        return redirect()->route('farmer.listings.index')
            ->with('success', 'Listing updated successfully.');
    }

    /**
     * DELETE /api/listings/{product} — Soft-delete listing (verified farmer, own)
     */
    public function destroy(Request $request, Product $product)
    {
        if ($product->farmer_id !== $request->user()->id) {
            abort(403, 'You can only delete your own listings.');
        }

        $product->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Listing deleted successfully.']);
        }

        return redirect()->route('farmer.listings.index')
            ->with('success', 'Listing deleted successfully.');
    }
}
