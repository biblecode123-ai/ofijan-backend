<?php

namespace App\Http\Middleware;

use App\Services\EntitlementService;
use App\Services\PremiumEligibilityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPremiumAccess
{
    /**
     * Handle an incoming request.
     * Ensures only premium users can access certain routes/features.
     * Premium is determined by either:
     * 1. is_premium flag with valid premium_expires_at date
     * 2. Active subscription in subscriptions table
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'code' => 'PREMIUM_SUBSCRIPTION_REQUIRED',
                'error_code' => 'PREMIUM_SUBSCRIPTION_REQUIRED',
                'message' => 'Authentication required',
                'error' => 'Please login to access this resource'
            ], 401);
        }

        // Department Premium availability: a department below the question
        // threshold has no Premium offer at all — say so with the exact
        // message instead of a generic "upgrade" prompt (staff and Tutorial
        // students are unaffected).
        if (! EntitlementService::isStaff($user) && ! $user->isTutorial()) {
            $denial = PremiumEligibilityService::denial($user);
            if ($denial !== null) {
                return response()->json($denial, 403);
            }
        }

        // Check if user has premium status (includes both legacy and subscription-based)
        if (! $user->isPremium() && ! $user->hasActiveSubscription()) {
            // Check if student has pending payment
            $hasPending = $user->subscriptionPayments()
                ->whereIn('status', ['pending', 're_upload_requested'])
                ->exists();

            if ($hasPending) {
                return response()->json([
                    'success' => false,
                    'code' => 'PREMIUM_PAYMENT_PENDING',
                    'error_code' => 'PREMIUM_PAYMENT_PENDING',
                    'message' => 'Your subscription payment is awaiting verification.',
                ], 403);
            }

            // Check if student has expired subscription
            $hasExpired = $user->subscriptions()
                ->where(function ($q) {
                    $q->where('status', 'expired')
                        ->orWhere('end_date', '<=', now());
                })->exists() || ($user->premium_expires_at && $user->premium_expires_at->isPast());

            if ($hasExpired) {
                return response()->json([
                    'success' => false,
                    'code' => 'PREMIUM_SUBSCRIPTION_EXPIRED',
                    'error_code' => 'PREMIUM_SUBSCRIPTION_EXPIRED',
                    'message' => 'Your Premium subscription has expired. Please renew to continue.',
                ], 403);
            }

            return response()->json([
                'success' => false,
                'code' => 'PREMIUM_SUBSCRIPTION_REQUIRED',
                'error_code' => 'PREMIUM_SUBSCRIPTION_REQUIRED',
                'message' => 'An active Premium subscription is required to access this exam.',
                'data' => [
                    'is_premium' => false,
                    'upgrade_url' => '/api/subscriptions/plans'
                ]
            ], 403);
        }

        return $next($request);
    }
}
