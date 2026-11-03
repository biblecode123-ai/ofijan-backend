<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PremiumAccessAuditController extends BaseController
{
    public function summary(Request $request)
    {
        $query = $this->baseQuery($request);
        $users = $query->get();

        $counts = [
            'total_flagged' => $users->count(),
            'verified_paid' => 0,
            'authorized_manual' => 0,
            'needs_review' => 0,
            'suspected_unpaid' => 0,
        ];

        foreach ($users as $user) {
            $counts[$this->classification($user)]++;
        }

        return $this->successResponse($counts);
    }

    public function index(Request $request)
    {
        $perPage = min(max((int) $request->input('per_page', 25), 1), 100);
        $paginator = $this->baseQuery($request)
            ->orderByDesc('users.created_at')
            ->orderByDesc('users.id')
            ->paginate($perPage);

        $paginator->getCollection()->transform(function (User $user) {
            return $this->presentUser($user);
        });

        return $this->paginatedResponse($paginator);
    }

    public function show(int $id)
    {
        $user = $this->baseQuery()->where('users.id', $id)->firstOrFail();
        $user->load([
            'subscriptions.plan',
            'subscriptionPayments' => fn ($q) => $q->latest(),
        ]);

        $data = $this->presentUser($user);
        $data['subscriptions'] = $user->subscriptions->map(fn ($sub) => [
            'id' => $sub->id,
            'plan' => $sub->plan?->name,
            'source' => $sub->source,
            'status' => $sub->status,
            'start_date' => $sub->start_date,
            'end_date' => $sub->end_date,
            'created_by' => $sub->created_by,
            'subscription_payment_id' => $sub->subscription_payment_id,
        ]);
        $data['payments'] = $user->subscriptionPayments->map(fn ($payment) => [
            'id' => $payment->id,
            'status' => $payment->status,
            'amount' => $payment->amount,
            'plan_name' => $payment->plan_name,
            'transaction_id' => $payment->transaction_id,
            'approved_at' => $payment->approved_at,
            'created_at' => $payment->created_at,
        ]);

        return $this->successResponse($data);
    }

    public function revoke(Request $request, int $id)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
            'confirmation' => ['required', 'in:REVOKE_PREMIUM'],
        ]);

        $result = DB::transaction(function () use ($id, $validated, $request) {
            $user = User::query()->lockForUpdate()->findOrFail($id);

            $approvedPayments = SubscriptionPayment::where('user_id', $id)
                ->where('status', 'approved')->exists();
            $pendingPayments = SubscriptionPayment::where('user_id', $id)
                ->whereIn('status', ['pending', 're_upload_requested'])->exists();
            $manualGrant = Subscription::where('user_id', $id)
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->whereIn('source', ['admin', 'giveaway'])->exists();
            $activeSubscription = Subscription::where('user_id', $id)
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->exists();
            $legacyEntitlement = $user->is_premium
                && $user->premium_expires_at
                && $user->premium_expires_at->isFuture();

            if ($approvedPayments || $pendingPayments || $manualGrant || $activeSubscription || $legacyEntitlement) {
                throw ValidationException::withMessages([
                    'user' => ['This account has payment or manual-grant evidence and cannot be revoked by this audit action. Review the account manually.'],
                ]);
            }

            $activeSubscriptions = Subscription::where('user_id', $id)
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->lockForUpdate()
                ->get();

            $cancelledIds = $activeSubscriptions->pluck('id')->all();
            Subscription::whereIn('id', $cancelledIds)->update(['status' => 'cancelled']);

            $before = [
                'is_premium' => (bool) $user->is_premium,
                'premium_expires_at' => $user->premium_expires_at?->toISOString(),
                'cancelled_subscription_ids' => $cancelledIds,
            ];

            $user->forceFill([
                'is_premium' => false,
                'premium_started_at' => null,
                'premium_expires_at' => null,
            ])->save();

            DB::table('premium_access_audit_logs')->insert([
                'user_id' => $user->id,
                'admin_id' => $request->user()->id,
                'action' => 'revoked',
                'reason' => $validated['reason'],
                'before_state' => json_encode($before),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return ['user_id' => $user->id, 'cancelled_subscription_ids' => $cancelledIds];
        });

        return $this->successResponse($result, 'Unverified Premium access revoked. Payment history was preserved.');
    }

    private function baseQuery(?Request $request = null)
    {
        $query = User::query()
            ->where(function ($q) {
                $q->where('users.is_premium', true)
                    ->orWhereHas('subscriptions', fn ($sq) => $sq
                        ->where('status', 'active')->where('end_date', '>', now()));
            })
            ->withCount([
                'subscriptionPayments as approved_payments_count' => fn ($q) => $q->where('status', 'approved'),
                'subscriptionPayments as pending_payments_count' => fn ($q) => $q->whereIn('status', ['pending', 're_upload_requested']),
                'subscriptions as active_subscriptions_count' => fn ($q) => $q->where('status', 'active')->where('end_date', '>', now()),
                'subscriptions as manual_grants_count' => fn ($q) => $q->where('status', 'active')->where('end_date', '>', now())->whereIn('source', ['admin', 'giveaway']),
            ]);

        if (! $request) {
            return $query;
        }

        if ($request->filled('registered_from')) {
            $query->whereDate('users.created_at', '>=', $request->input('registered_from'));
        }
        if ($request->filled('registered_to')) {
            $query->whereDate('users.created_at', '<=', $request->input('registered_to'));
        }
        if ($request->filled('search')) {
            $term = trim($request->input('search'));
            $query->where(fn ($q) => $q->where('users.name', 'like', "%{$term}%")
                ->orWhere('users.email', 'like', "%{$term}%")
                ->orWhere('users.phone_number', 'like', "%{$term}%"));
        }

        return $query;
    }

    private function classification(User $user): string
    {
        if ((int) $user->approved_payments_count > 0) {
            return 'verified_paid';
        }
        if ((int) $user->manual_grants_count > 0) {
            return 'authorized_manual';
        }
        if ((int) $user->active_subscriptions_count > 0) {
            return 'needs_review';
        }
        if ($user->is_premium && $user->premium_expires_at && $user->premium_expires_at->isFuture()) {
            return 'needs_review';
        }
        if ((int) $user->pending_payments_count > 0) {
            return 'needs_review';
        }
        return 'suspected_unpaid';
    }

    private function presentUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone_number' => $user->phone_number,
            'department' => $user->department ?? $user->dept_id ?? $user->department_id,
            'registered_at' => $user->created_at,
            'is_premium_flag' => (bool) $user->is_premium,
            'premium_expires_at' => $user->premium_expires_at,
            'approved_payments_count' => (int) $user->approved_payments_count,
            'pending_payments_count' => (int) $user->pending_payments_count,
            'active_subscriptions_count' => (int) $user->active_subscriptions_count,
            'manual_grants_count' => (int) $user->manual_grants_count,
            'classification' => $this->classification($user),
            'can_revoke' => $this->classification($user) === 'suspected_unpaid',
        ];
    }
}
