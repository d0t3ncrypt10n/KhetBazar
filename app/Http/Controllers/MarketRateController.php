<?php

namespace App\Http\Controllers;

use App\Models\MarketRate;
use Illuminate\Http\Request;

class MarketRateController extends Controller
{
    /**
     * GET /api/market-rates — Get current rates with optional crop and state filters
     */
    public function index(Request $request)
    {
        $query = MarketRate::with('category');

        if ($request->filled('crop')) {
            $query->where('crop_name', 'LIKE', "%{$request->crop}%");
        }

        if ($request->filled('state')) {
            $query->where('state', 'LIKE', "%{$request->state}%");
        }

        $rates = $query->orderByDesc('date')->get();

        return response()->json($rates);
    }
}
