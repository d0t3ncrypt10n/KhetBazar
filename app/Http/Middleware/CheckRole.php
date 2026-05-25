<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role:farmer') or middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role->value !== $role) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden. Required role: ' . $role], 403);
            }
            abort(403, 'Forbidden. Required role: ' . $role);
        }

        return $next($request);
    }
}
