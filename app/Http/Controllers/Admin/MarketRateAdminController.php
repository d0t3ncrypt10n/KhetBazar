<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketRate;
use App\Models\Category;
use Illuminate\Http\Request;

class MarketRateAdminController extends Controller
{
    /**
     * GET /admin/market-rates — Market rate management page
     */
    public function index()
    {
        $rates = MarketRate::with('category')
            ->orderByDesc('date')
            ->paginate(20);
        $categories = Category::all();

        return view('admin.market-rates.index', compact('rates', 'categories'));
    }

    /**
     * POST /admin/market-rates — Add a new market rate entry
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'crop_name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'mandi_name' => 'required|string|max:255',
            'state' => 'required|string|max:100',
            'min_price' => 'required|numeric|min:0',
            'max_price' => 'required|numeric|min:0',
            'modal_price' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'date' => 'required|date',
        ]);

        MarketRate::create(array_merge($validated, ['source' => 'manual']));

        return redirect()->route('admin.market-rates.index')
            ->with('success', 'Market rate added successfully.');
    }
}
