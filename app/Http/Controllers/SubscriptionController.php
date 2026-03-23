<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
}
