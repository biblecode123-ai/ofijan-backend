<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPremiumAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        // Check if user has premium status
        if (! $user->isPremium()) {
            return response()->json([
                'error' => 'Premium access required',
                'message' => 'This feature requires a premium subscription.',
            ], 403);
        }

        // Double-check premium expiration
        if ($user->premium_expires_at && $user->premium_expires_at->isPast()) {
            return response()->json([
                'error' => 'Premium expired',
                'message' => 'Your premium subscription has expired. Please renew to continue.',
            ], 403);
        }

        return $next($request);
    }
}
