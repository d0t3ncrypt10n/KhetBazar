<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\User;
use App\Models\FarmerVerification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * GET /admin/dashboard — Admin dashboard with stats
     */
    public function index()
    {
        $stats = [
            'total_farmers' => User::where('role', 'farmer')->count(),
            'total_buyers' => User::where('role', 'buyer')->count(),
            'total_orders' => Order::count(),
            'pending_verifications' => FarmerVerification::where('status', 'pending')->count(),
            'open_disputes' => Dispute::where('status', 'open')->count(),
            'recent_orders' => Order::with(['buyer', 'farmer', 'product'])
                ->latest()
                ->take(10)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
