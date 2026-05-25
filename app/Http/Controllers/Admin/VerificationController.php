<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\FarmerVerification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    /**
     * GET /admin/verifications — List pending KYC submissions
     */
    public function index()
    {
        $verifications = FarmerVerification::with('farmer')
            ->where('status', 'pending')
            ->orderByDesc('submitted_at')
            ->paginate(20);

        return view('admin.verifications.index', compact('verifications'));
    }

    /**
     * GET /admin/verifications/{verification} — Show KYC detail
     */
    public function show(FarmerVerification $verification)
    {
        $verification->load('farmer');
        return view('admin.verifications.show', compact('verification'));
    }

    /**
     * PATCH /admin/verifications/{verification} — Approve or reject KYC
     */
    public function update(Request $request, FarmerVerification $verification)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'remarks' => 'nullable|string|max:500',
        ]);

        if ($validated['action'] === 'approve') {
            $verification->update([
                'status' => VerificationStatus::Approved,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'remarks' => $validated['remarks'] ?? null,
            ]);

            // Set user as verified
            $verification->farmer->update(['is_verified' => true]);

            $this->notificationService->create(
                $verification->farmer_id,
                'kyc_approved',
                'Account Verified',
                'Your account has been verified',
                ['verification_id' => $verification->id]
            );
        } else {
            $verification->update([
                'status' => VerificationStatus::Rejected,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'remarks' => $validated['remarks'] ?? 'KYC documents were rejected.',
            ]);

            $this->notificationService->create(
                $verification->farmer_id,
                'kyc_rejected',
                'KYC Rejected',
                'KYC rejected — ' . ($validated['remarks'] ?? 'Please resubmit your documents.'),
                ['verification_id' => $verification->id]
            );
        }

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Verification ' . $validated['action'] . 'd successfully.');
    }
}
