<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsVerified
{
    /**
     * Handle an incoming request.
     * Applied ONLY to farmer routes (listing creation, order acceptance).
     * Buyers are exempt from this middleware.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isFarmer() && !$user->is_verified) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your account is not yet verified. Please submit KYC documents and wait for admin approval.',
                ], 403);
            }

            return redirect()->route('farmer.verification.form')
                ->with('error', 'Your account is not yet verified. Please submit KYC documents.');
        }

        return $next($request);
    }
}
