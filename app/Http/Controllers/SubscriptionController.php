<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    /**
     * Get current user's subscription.
     * GET /api/subscriptions/my
     */
    public function mySubscription(Request $request)
    {
        $user = $request->user();
        $subscription = $user->activeSubscription()->with('plan')->first();

        return response()->json([
            'success' => true,
            'data' => [
                'subscription' => $subscription,
                'is_premium' => $user->isPremium(),
                'premium_expires_at' => $user->premium_expires_at,
            ],
            'message' => null
        ]);
    }

    /**
     * Make a user premium (admin).
     * POST /api/admin/users/{id}/make-premium
     */
    public function makePremium(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'duration_days' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($id);
        $admin = $request->user();

        $durationDays = $request->duration_days;
        $startDate = now();
        $endDate = now()->addDays($durationDays);

        // Create subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => null, // No specific plan for admin-granted premium
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'source' => 'admin',
            'created_by' => $admin->id,
        ]);

        // Update user premium status
        // If user already has premium, extend the expiration
        $currentExpiration = $user->premium_expires_at;
        $newExpiration = $endDate;

        if ($currentExpiration && $currentExpiration > now()) {
            // Extend existing premium
            $newExpiration = $currentExpiration->addDays($durationDays);
        }

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $newExpiration,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'User granted premium access',
                'subscription' => $subscription,
                'premium_expires_at' => $newExpiration,
            ],
            'message' => null
        ]);
    }

    /**
     * Remove premium from a user (admin).
     * POST /api/admin/users/{id}/remove-premium
     */
    public function removePremium($id)
    {
        $user = User::findOrFail($id);

        // Cancel all active subscriptions
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        // Remove premium status
        $user->update([
            'is_premium' => false,
            'premium_expires_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Premium access removed from user',
            'data' => null
        ]);
    }

    /**
     * Give premium to a user (giveaway).
     * POST /api/admin/users/{id}/giveaway
     */
    public function giveaway(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'duration_days' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::findOrFail($id);
        $admin = $request->user();

        $durationDays = $request->duration_days;
        $startDate = now();
        $endDate = now()->addDays($durationDays);

        // Create subscription with giveaway source
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => null,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'source' => 'giveaway',
            'created_by' => $admin->id,
        ]);

        // Update user premium status
        // If user already has premium, extend the expiration
        $currentExpiration = $user->premium_expires_at;
        $newExpiration = $endDate;

        if ($currentExpiration && $currentExpiration > now()) {
            // Extend existing premium
            $newExpiration = $currentExpiration->addDays($durationDays);
        }

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $newExpiration,
        ]);

        return response()->json([
            'message' => 'Premium giveaway granted to user',
            'subscription' => $subscription,
            'premium_expires_at' => $newExpiration,
        ]);
    }

    /**
     * Get all subscriptions (admin).
     * GET /api/admin/subscriptions
     */
    public function index()
    {
        $subscriptions = Subscription::with(['user', 'plan', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json(['subscriptions' => $subscriptions]);
    }

    /**
     * Get user's subscription history (admin).
     * GET /api/admin/users/{id}/subscriptions
     */
    public function userSubscriptions($id)
    {
        $user = User::findOrFail($id);
        $subscriptions = $user->subscriptions()->with('plan')->orderBy('created_at', 'desc')->paginate(20);

        return response()->json(['subscriptions' => $subscriptions]);
    }

    /**
     * Get revenue statistics (admin).
     * GET /api/admin/revenue
     * 
     * Returns revenue based on Premium plan pricing:
     * - Free: 0 ETB/year
     * - Premium: 200 ETB/year (as per business rule)
     */
    public function revenue()
    {
        try {
            $now = Carbon::now();

            // Get active subscriptions with plans
            $activeSubscriptions = Subscription::with('plan')
                ->where('status', 'active')
                ->where('end_date', '>', Carbon::now())
                ->get();

            // Calculate yearly revenue - directly from plan prices
            // Business rule: Free = 0 ETB, Premium = 200 ETB
            $yearlyRevenue = 0;
            $premiumCount = 0;

            foreach ($activeSubscriptions as $subscription) {
                if ($subscription->plan && $subscription->plan->price > 0) {
                    // Use actual plan price (should be 200 ETB for Premium)
                    $yearlyRevenue += (float) $subscription->plan->price;
                    $premiumCount++;
                }
            }

            // Monthly revenue is yearly / 12
            $monthlyRevenue = $yearlyRevenue / 12;

            // Calculate by month for the last 6 months
            $byMonth = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $monthStart = $month->copy()->startOfMonth();
                $monthEnd = $month->copy()->endOfMonth();
                
                // Get subscriptions that were active in this month
                $monthSubscriptions = Subscription::with('plan')
                    ->where('status', 'active')
                    ->where('start_date', '<=', $monthEnd)
                    ->where(function ($query) use ($monthStart) {
                        $query->where('end_date', '>=', $monthStart)
                            ->orWhereNull('end_date');
                    })
                    ->get();

                $monthRevenue = 0;
                foreach ($monthSubscriptions as $sub) {
                    if ($sub->plan && $sub->plan->price > 0) {
                        $monthRevenue += (float) $sub->plan->price;
                    }
                }

                $byMonth[] = [
                    'month' => $month->format('M'),
                    'year' => $month->year,
                    'revenue' => round($monthRevenue, 2),
                    'monthly' => round($monthRevenue / 12, 2),
                    'yearly' => round($monthRevenue, 2)
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'monthly' => round($monthlyRevenue, 2),
                    'yearly' => round($yearlyRevenue, 2),
                    'total' => round($yearlyRevenue, 2),
                    'currency' => 'ETB',
                    'premium_subscribers' => $premiumCount,
                    'by_month' => $byMonth
                ],
                'message' => null
            ]);
        } catch (\Exception $e) {
            \Log::error('Revenue calculation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to calculate revenue',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Get premium users (admin).
     * GET /api/admin/premium-users
     */
    public function premiumUsers(Request $request)
    {
        try {
            $limit = $request->limit ?? 100;
            $page = $request->page ?? 1;

            $query = User::where('is_premium', true)
                ->where(function ($query) {
                    $query->where('premium_expires_at', '>', Carbon::now())
                        ->orWhereNull('premium_expires_at');
                });

            $total = $query->count();

            $premiumUsers = $query->with([
                'subscriptions.plan' => function ($query) {
                    $query->latest('start_date')->limit(1);
                }
            ])
            ->offset(($page - 1) * $limit)
            ->limit($limit)
            ->get()
            ->map(function ($user) {
                $latestSubscription = $user->subscriptions()->with('plan')->latest('start_date')->first();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'is_premium' => $user->is_premium,
                    'premium_expires_at' => $user->premium_expires_at?->toISOString(),
                    'plan_name' => $latestSubscription?->plan?->name ?? 'Premium',
                    'plan_id' => $latestSubscription?->plan?->id,
                    'subscription_plan_id' => $latestSubscription?->plan?->id,
                    'amount_paid' => (float) ($latestSubscription?->plan?->price ?? 200),
                    'currency' => 'ETB',
                    'payment_status' => $latestSubscription?->status ?? 'active',
                    'last_payment_date' => $latestSubscription?->start_date?->toISOString(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $premiumUsers,
                'total' => $total,
                'current_page' => $page,
                'per_page' => $limit,
                'message' => null
            ]);
        } catch (\Exception $e) {
            \Log::error('Premium users error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch premium users',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
