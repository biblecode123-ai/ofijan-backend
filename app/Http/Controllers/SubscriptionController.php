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
            'subscription' => $subscription,
            'is_premium' => $user->isPremium(),
            'premium_expires_at' => $user->premium_expires_at,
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
            return response()->json(['errors' => $validator->errors()], 422);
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
            'message' => 'User granted premium access',
            'subscription' => $subscription,
            'premium_expires_at' => $newExpiration,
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
            'message' => 'Premium access removed from user',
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
     */
    public function revenue()
    {
        $now = Carbon::now();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        // Get active subscriptions with plans
        $activeSubscriptions = Subscription::with('plan')
            ->where('status', 'active')
            ->where('end_date', '>', Carbon::now())
            ->get();

        // Calculate monthly revenue based on subscription plans
        $monthlyRevenue = 0;
        $yearlyRevenue = 0;

        foreach ($activeSubscriptions as $subscription) {
            if ($subscription->plan && $subscription->plan->price > 0) {
                $dailyRate = $subscription->plan->price / $subscription->plan->duration_days;
                $monthlyRate = $dailyRate * 30;
                $monthlyRevenue += $monthlyRate;
                $yearlyRevenue += $monthlyRate * 12;
            }
        }

        // Calculate by month for the last 6 months
        $byMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthSubscriptions = Subscription::with('plan')
                ->where('status', 'active')
                ->whereMonth('start_date', '<=', $month->month)
                ->whereYear('start_date', '<=', $month->year)
                ->get();

            $monthRevenue = 0;
            foreach ($monthSubscriptions as $sub) {
                if ($sub->plan && $sub->plan->price > 0) {
                    $dailyRate = $sub->plan->price / $sub->plan->duration_days;
                    $monthRevenue += $dailyRate * 30;
                }
            }

            $byMonth[] = [
                'month' => $month->format('M'),
                'monthly' => round($monthRevenue, 2),
                'yearly' => round($monthRevenue * 12, 2)
            ];
        }

        return response()->json([
            'monthly' => round($monthlyRevenue, 2),
            'yearly' => round($yearlyRevenue, 2),
            'total' => round($yearlyRevenue, 2),
            'by_month' => $byMonth,
        ]);
    }

    /**
     * Get premium users (admin).
     * GET /api/admin/premium-users
     */
    public function premiumUsers(Request $request)
    {
        $limit = $request->limit ?? 100;

        $premiumUsers = User::where('is_premium', true)
            ->where(function ($query) {
                $query->where('premium_expires_at', '>', Carbon::now())
                    ->orWhereNull('premium_expires_at');
            })
            ->with([
                'subscriptions.plan' => function ($query) {
                    $query->latest('start_date')->limit(1);
                }
            ])
            ->limit($limit)
            ->get()
            ->map(function ($user) {
                $latestSubscription = $user->subscriptions()->with('plan')->latest('start_date')->first();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_premium' => $user->is_premium,
                    'premium_expires_at' => $user->premium_expires_at,
                    'plan_name' => $latestSubscription?->plan?->name ?? 'Premium',
                    'plan_id' => $latestSubscription?->plan?->id,
                    'subscription_plan_id' => $latestSubscription?->plan?->id,
                    'amount_paid' => $latestSubscription?->plan?->price ?? 0,
                    'payment_status' => $latestSubscription?->status ?? 'active',
                    'last_payment_date' => $latestSubscription?->start_date,
                ];
            });

        return response()->json([
            'data' => $premiumUsers,
            'total' => $premiumUsers->count()
        ]);
    }
}
