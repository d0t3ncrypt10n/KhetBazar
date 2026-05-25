<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use Illuminate\Http\Request;

class DisputeController extends Controller
{
    /**
     * GET /admin/disputes — List all open disputes
     */
    public function index()
    {
        $disputes = Dispute::with(['order.product', 'raisedBy', 'against'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.disputes.index', compact('disputes'));
    }
}
