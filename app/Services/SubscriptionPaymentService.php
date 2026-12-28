<?php

namespace App\Services;

use App\Models\ApprovedPayment;
use App\Models\Notification;
use App\Models\PaymentAuditLog;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Notifications\PaymentApprovedNotification;
use App\Services\TelegramService;
use App\Notifications\PaymentRejectedNotification;
use App\Notifications\PaymentReUploadRequestedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubscriptionPaymentService
{
    // ──────────────────────────────────────────────────
    // Student: Create Payment
    // ──────────────────────────────────────────────────

    public function createPayment(User $user, array $data): SubscriptionPayment
    {
        if (! $user->department_id) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'department_id' => 'Select your department before purchasing Premium.',
            ]);
        }

        $eligibilityDenial = PremiumEligibilityService::denial($user);
        if ($eligibilityDenial !== null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'department_id' => $eligibilityDenial['message'],
            ]);
        }

        $plan = Plan::where('is_active', true)->findOrFail($data['plan_id']);

        if (strcasecmp(trim((string) ($data['payment_method'] ?? '')), 'Chapa') === 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'payment_method' => 'Chapa payments must use the secure online checkout endpoint.',
            ]);
        }

        if (isset($data['amount']) && number_format((float) $data['amount'], 2, '.', '') !== number_format((float) $plan->price, 2, '.', '')) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'amount' => 'The submitted amount does not match the selected plan price.',
            ]);
        }

        // Build insert data with only columns that exist in the table
        $insertData = [
            'user_id'    => $user->id,
            'plan_id'    => $plan->id,
            'amount'     => $data['amount'] ?? $plan->price,
            'screenshot' => $data['screenshot'] ?? null,
            'status'     => 'pending',
        ];

        // Add optional columns only if they exist in the table.
        // NOTE: Schema::getColumnNames() is MySQL-only and throws a PHP Error
        // (not an Exception) on SQLite — use hasColumn(), which works on every
        // driver, so the student flow runs identically in tests and production.
        $optionalFields = [
            'plan_name'           => $plan->name,
            // Immutable department snapshot; client-supplied department ids are ignored.
            'department_id'       => $user->department_id,
            'plan_price'          => $plan->price,
            'plan_duration_days'  => $plan->duration_days,
            'payment_account_id'  => $data['payment_account_id'] ?? null,
            'payment_method'      => $data['payment_method'] ?? null,
            'transaction_id'      => $data['transaction_id'] ?? null,
            'notes'               => $data['notes'] ?? null,
            'payment_date'        => $data['payment_date'] ?? null,
            'receipt_uploaded_at' => now()->toDateTimeString(),
        ];

        foreach ($optionalFields as $column => $value) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscription_payments', $column)) {
                $insertData[$column] = $value;
            }
        }

        $payment = SubscriptionPayment::create($insertData);

        // Write audit log (non-critical)
        try {
            PaymentAuditLog::record($payment, 'submitted', $user, 'student', [
                'old_status' => null,
                'new_status' => 'pending',
                'notes'      => "Payment submitted for plan: {$plan->name} ({$plan->price} ETB)",
                'plan_id'    => $plan->id,
                'amount'     => $payment->amount,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to write payment audit log: ' . $e->getMessage());
        }

        // Notify all admins in-app (non-critical)
        $this->notifyAdminsInApp($payment, $user);

        return $payment;
    }

    /**
     * Submit (or re-submit) payment proof for a plan — the SINGLE source of
     * truth for the student submission flow shared by the V1 and legacy APIs.
     *
     * If the student already has an OPEN request (pending / re_upload_requested)
     * for the same plan, the proof is attached to it (reuse); otherwise a fresh
     * payment request is created. Approved/rejected payments are never matched,
     * so renewals create a new request.
     *
     * @param  User    $user            The student submitting the proof.
     * @param  array   $data            plan_id, amount, transaction_id,
     *                                  payment_method, payment_date, notes,
     *                                  payment_account_id (all optional except
     *                                  plan_id/amount).
     * @param  string  $screenshotPath  Stored public-disk path of the receipt.
     */
    public function submitPaymentProof(User $user, array $data, string $screenshotPath): SubscriptionPayment
    {
        // Run the reuse-or-create decision inside a transaction with a row lock
        // (SELECT ... FOR UPDATE) so two parallel submit-proof requests cannot
        // both see "no open request" and both insert. The partial unique index
        // on (user_id, plan_id) for open statuses is the DB-level backstop that
        // makes a duplicate impossible even if the lock were bypassed.
        // (lockForUpdate() is a no-op on SQLite, which is fine — the partial
        // unique index still enforces the invariant there.)
        return DB::transaction(function () use ($user, $data, $screenshotPath) {
            $plan = Plan::where('is_active', true)->findOrFail($data['plan_id']);

            if (number_format((float) $data['amount'], 2, '.', '') !== number_format((float) $plan->price, 2, '.', '')) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'amount' => 'The submitted amount does not match the selected plan price.',
                ]);
            }

            $existingPending = SubscriptionPayment::where('user_id', $user->id)
                ->where('plan_id', $plan->id)
                ->whereIn('status', ['pending', 're_upload_requested'])
                ->lockForUpdate()
                ->latest()
                ->first();

            $transactionId = $data['transaction_id'] ?? 'MANUAL-' . $user->id . '-' . now()->timestamp;
            $paymentMethod = $data['payment_method'] ?? 'Manual';

            // Never let a manual receipt submission mutate an existing Chapa
            // transaction (or let a client relabel a payment as another method).
            if ($existingPending && strcasecmp(trim((string) $existingPending->payment_method), 'Chapa') === 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'payment_method' => 'A Chapa checkout is already pending for this plan. Verify or resolve that transaction before submitting a manual receipt.',
                ]);
            }

            if (strcasecmp(trim((string) $paymentMethod), 'Chapa') === 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'payment_method' => 'Chapa payments must be initiated through the secure Chapa checkout endpoint.',
                ]);
            }

            if ($existingPending) {
                $oldStatus = $existingPending->status;

                $updateFields = [
                    'payment_account_id'  => $data['payment_account_id'] ?? null,
                    'amount'              => $data['amount'],
                    'plan_price'          => $plan->price,
                    'plan_duration_days'  => $plan->duration_days,
                    'transaction_id'      => $transactionId,
                    'payment_method'      => $paymentMethod,
                    'screenshot'          => $screenshotPath,
                    'payment_date'        => $data['payment_date'] ?? null,
                    'notes'               => $data['notes'] ?? null,
                    'status'              => 'pending',
                    // Clear any prior admin note (e.g. from a re-upload request)
                    // so the student's dashboard shows a clean, current state.
                    'admin_note'          => null,
                    'receipt_uploaded_at' => now(),
                ];

                $filteredUpdate = [];
                foreach ($updateFields as $column => $value) {
                    if (\Illuminate\Support\Facades\Schema::hasColumn('subscription_payments', $column)) {
                        $filteredUpdate[$column] = $value;
                    }
                }

                $existingPending->update($filteredUpdate);

                $payment = $existingPending->fresh();

                // Keep the audit trail complete: a receipt attached to an already
                // open request is recorded as a re-upload so the daily Telegram
                // "Submissions" count (event=submitted) is not inflated.
                try {
                    PaymentAuditLog::record($payment, 're_uploaded', $user, 'student', [
                        'old_status' => $oldStatus,
                        'new_status' => 'pending',
                        'notes'      => "Receipt attached to open payment request #{$payment->id}",
                        'plan_id'    => $plan->id,
                        'amount'     => $payment->amount,
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Failed to write payment audit log on re-attach: ' . $e->getMessage());
                }

                return $payment;
            }

            return $this->createPayment($user, array_merge($data, [
                'transaction_id' => $transactionId,
                'payment_method' => $paymentMethod,
                'screenshot'     => $screenshotPath,
            ]));
        });
    }

    /**
     * Initiate a payment for a plan — idempotent and race-safe.
     *
     * If the student already has an OPEN request (pending / re_upload_requested)
     * for the same plan, the existing request is returned instead of creating a
     * second one (the partial unique index would reject a duplicate anyway).
     * The lookup runs under a row lock so parallel initiates can never both
     * insert.
     */
    public function initiatePayment(User $user, int $planId, ?int $paymentAccountId = null): SubscriptionPayment
    {
        return DB::transaction(function () use ($user, $planId, $paymentAccountId) {
            $plan = Plan::where('is_active', true)->findOrFail($planId);

            $existing = SubscriptionPayment::where('user_id', $user->id)
                ->where('plan_id', $plan->id)
                ->whereIn('status', ['pending', 're_upload_requested'])
                ->lockForUpdate()
                ->latest()
                ->first();

            if ($existing) {
                if (strcasecmp(trim((string) $existing->payment_method), 'Chapa') === 0) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'payment_method' => 'A Chapa checkout is already pending for this plan. Verify it before starting a manual payment.',
                    ]);
                }
                return $existing;
            }

            return $this->createPayment($user, [
                'plan_id'            => $plan->id,
                'payment_account_id' => $paymentAccountId,
            ]);
        });
    }

    // ──────────────────────────────────────────────────
    // Admin: Approve Payment
    // ──────────────────────────────────────────────────

    public function approvePayment(int $paymentId, ?User $admin = null, bool $chapaVerified = false): SubscriptionPayment
    {
        // Use a stable lock order (user, then payment), matching checkout
        // initiation. This serializes different plan approvals for one student
        // and prevents concurrent subscription extensions from overwriting one
        // another's premium expiry date.
        $ownerId = SubscriptionPayment::whereKey($paymentId)->value('user_id');
        if ($ownerId === null) {
            throw (new \\Illuminate\\Database\\Eloquent\\ModelNotFoundException())->setModel(SubscriptionPayment::class, [$paymentId]);
        }

        DB::beginTransaction();
        try {
            $lockedUser = User::whereKey($ownerId)->lockForUpdate()->firstOrFail();
            $payment = SubscriptionPayment::with('plan')->lockForUpdate()->findOrFail($paymentId);

            if ((int) $payment->user_id !== (int) $lockedUser->id) {
                throw new \\RuntimeException('Payment ownership changed during approval; retry the operation.');
            }
            $payment->setRelation('user', $lockedUser);

            // Repeated provider callbacks and verification requests are safe.
            if ($payment->isApproved()) {
                DB::commit();
                return $payment->load('user', 'plan', 'admin', 'paymentAccount');
            }

            // Chapa payments require an explicit server-side verification
            // result. Admin receipt approval cannot approve an online payment.
            if (strcasecmp(trim((string) $payment->payment_method), 'Chapa') === 0
                && ($admin !== null || !$chapaVerified)) {
                throw new \Exception('Chapa payments can only be approved after successful server-side Chapa verification.');
            }

            $isVerifiedChapaPayment = strcasecmp(trim((string) $payment->payment_method), 'Chapa') === 0 && $chapaVerified;
            $isLateVerifiedChapaSuccess = $isVerifiedChapaPayment && $payment->status === 'rejected';

            // A delayed provider success can arrive after an earlier failed
            // notification closed the request. A fresh server verification
            // may reconcile that same Chapa transaction; manual methods cannot.
            // isActionable() covers manual receipts only (Chapa is gateway-managed),
            // so a verified Chapa payment is checked against its own open statuses.
            $canApprove = $isVerifiedChapaPayment
                ? (in_array($payment->status, ['pending', 're_upload_requested'], true) || $isLateVerifiedChapaSuccess)
                : $payment->isActionable();
            if (!$canApprove) {
                throw new \Exception('Payment can only be approved when status is pending or re-upload-requested.');
            }

            if ($isLateVerifiedChapaSuccess) {
                $newerPaymentExists = SubscriptionPayment::where('user_id', $payment->user_id)
                    ->where('plan_id', $payment->plan_id)
                    ->where('id', '>', $payment->id)
                    ->whereIn('status', ['pending', 're_upload_requested', 'approved'])
                    ->exists();

                if ($newerPaymentExists) {
                    Log::critical('Late Chapa success conflicts with a newer payment request; automatic fulfillment was blocked.', [
                        'payment_id' => $payment->id,
                        'user_id' => $payment->user_id,
                        'plan_id' => $payment->plan_id,
                    ]);
                    throw new \RuntimeException('A newer payment request exists. This late Chapa success requires financial reconciliation before Premium can be activated.');
                }
            }

            // Resolve relationships safely in case FK pointers are broken or un-hydrated
            $user = $payment->user ?? User::find($payment->user_id);
            if (!$user) {
                throw new \Exception("User associated with payment #{$paymentId} not found.");
            }

            $plan = $payment->plan ?? Plan::find($payment->plan_id);
            if (!$plan) {
                throw new \Exception("Plan associated with payment #{$paymentId} not found.");
            }

            // Guard: cannot approve free plans
            $checkAmount = $payment->amount ?? $payment->plan_price ?? $plan->price ?? 0;
            if ((float) $checkAmount <= 0) {
                throw new \Exception('Cannot approve payment for a free plan.');
            }

            $oldStatus = $payment->status;
            $durationDays = (int) ($payment->plan_duration_days ?? $plan->duration_days ?? 30);
            if ($durationDays < 1) {
                throw new \Exception('The purchased plan has an invalid subscription duration.');
            }

            $startDate = now();
            $subscriptionEndColumn = \Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'end_date')
                ? 'end_date'
                : (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'expires_at') ? 'expires_at' : null);

            if ($subscriptionEndColumn !== null) {
                $activeSubscriptions = Subscription::where('user_id', $user->id)
                    ->where('status', 'active')
                    ->where($subscriptionEndColumn, '>', now());

                if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'department_id')) {
                    $activeSubscriptions->where('department_id', $payment->department_id);
                }

                $latestActive = $activeSubscriptions
                    ->orderByDesc($subscriptionEndColumn)
                    ->lockForUpdate()
                    ->first();

                if ($latestActive) {
                    $startDate = Carbon::parse($latestActive->{$subscriptionEndColumn});
                }
            }

            $endDate = $startDate->copy()->addDays($durationDays);

            $payment->update([
                'status'      => 'approved',
                'admin_id'    => $admin?->id,
                'approved_at' => now(),
                'admin_note' => null,
                'rejection_reason' => null,
            ]);

            // Create linked subscription safely checking schema columns
            $subscriptionData = [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status'  => 'active',
            ];

            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'department_id')) {
                $subscriptionData['department_id'] = $payment->department_id;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'start_date')) {
                $subscriptionData['start_date'] = $startDate;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'starts_at')) {
                $subscriptionData['starts_at'] = $startDate;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'end_date')) {
                $subscriptionData['end_date'] = $endDate;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'expires_at')) {
                $subscriptionData['expires_at'] = $endDate;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'source')) {
                $subscriptionData['source'] = 'payment';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'created_by')) {
                $subscriptionData['created_by'] = $admin?->id;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'subscription_payment_id')) {
                $subscriptionData['subscription_payment_id'] = $payment->id;
            }

            $subscription = Subscription::create($subscriptionData);

            // Financial ledger creation is part of the approval transaction.
            // Fail closed: never grant an entitlement without its revenue record.
            if (!\Illuminate\Support\Facades\Schema::hasTable('approved_payments')) {
                throw new \RuntimeException('Approved-payment ledger table is missing; payment approval was rolled back.');
            }

            $approvedData = [
                'payment_request_id' => $payment->id,
                'user_id'            => $user->id,
                'subscription_id'    => $subscription->id,
                'plan_id'            => $plan->id,
                'amount'             => $payment->amount ?? $plan->price ?? 0,
                'payment_method'     => $payment->payment_method,
                'transaction_id'     => $payment->transaction_id,
                'approved_by'        => $admin?->id,
                'approved_at'        => now(),
                'plan_name'          => $payment->plan_name ?? $plan->name ?? 'Premium Plan',
                'plan_price'         => $payment->plan_price ?? $plan->price,
            ];
            $filteredApproved = [];
            foreach ($approvedData as $col => $val) {
                if (\Illuminate\Support\Facades\Schema::hasColumn('approved_payments', $col)) {
                    $filteredApproved[$col] = $val;
                }
            }
            ApprovedPayment::updateOrCreate(
                ['payment_request_id' => $payment->id],
                $filteredApproved
            );

            // Do not silently fall back to a global Premium flag if the
            // entitlement cache update fails; roll back the full approval.
            $user->activatePremium($durationDays);

            DB::commit();

            // Reload relationships (non-critical - must never 500 a successful approval)
            try {
                $payment->load('user', 'plan', 'admin', 'paymentAccount');
            } catch (\Throwable $e) {
                Log::error('Failed to reload payment relationships (approved): ' . $e->getMessage());
            }

            // Audit log (non-critical - must never 500 a successful approval)
            try {
                PaymentAuditLog::record($payment, 'approved', $admin, $admin ? 'admin' : 'system', [
                    'old_status'    => $oldStatus,
                    'new_status'    => 'approved',
                    'notes'         => ($admin ? "Approved by {$admin->name}." : 'Automatically verified by Chapa.') . " Premium active until {$endDate->format('Y-m-d')}.",
                    'plan_id'       => $plan->id,
                    'duration_days' => $durationDays,
                    'premium_until' => $endDate->toISOString(),
                ]);
            } catch (\Throwable $e) {
                Log::error('Failed to write payment audit log (approved): ' . $e->getMessage());
            }

            // Notify student
            try {
                $user->notify(new PaymentApprovedNotification($payment));
            } catch (\Throwable $e) {
                Log::error('Failed to send payment approved notification: ' . $e->getMessage());
            }

            return $payment;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reconcile a provider-confirmed refund or reversal. The matching
     * department subscription is disabled, the payment is removed from the
     * approved state, and the revenue ledger is marked accordingly.
     */
    public function reverseChapaPayment(int $paymentId, string $providerStatus, bool $providerVerified = false): SubscriptionPayment
    {
        if (!$providerVerified) {
            throw new \RuntimeException('A Chapa refund or reversal requires verified provider evidence.');
        }

        $targetStatus = match (strtolower(trim($providerStatus))) {
            'refunded', 'charge.refunded' => 'refunded',
            'reversed', 'charge.reversed' => 'reversed',
            default => throw new \InvalidArgumentException('Unsupported Chapa reversal status.'),
        };

        return DB::transaction(function () use ($paymentId, $targetStatus) {
            $payment = SubscriptionPayment::with('user')->lockForUpdate()->findOrFail($paymentId);

            if (strcasecmp(trim((string) $payment->payment_method), 'Chapa') !== 0) {
                throw new \RuntimeException('Only Chapa payments can be reversed through the provider workflow.');
            }

            if (in_array($payment->status, ['refunded', 'reversed'], true)) {
                return $payment;
            }

            $oldStatus = $payment->status;
            $note = 'Chapa confirmed a ' . $targetStatus . ' transaction. The associated Premium entitlement has been disabled.';

            $payment->update([
                'status' => $targetStatus,
                'admin_note' => $note,
            ]);

            // Reconcile linked records even if the local payment status was
            // previously changed incorrectly; the verified provider reversal
            // is authoritative for this exact transaction reference.
            $subscription = Subscription::where('subscription_payment_id', $payment->id)
                ->lockForUpdate()
                ->first();

            if ($subscription && $subscription->status !== 'cancelled') {
                $subscription->update(['status' => 'cancelled']);
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('approved_payments')) {
                $ledger = ApprovedPayment::where('payment_request_id', $payment->id)
                    ->lockForUpdate()
                    ->first();

                if ($ledger) {
                    $ledger->update([
                        'status' => $targetStatus,
                        'reversed_at' => now(),
                        'reversal_reason' => $note,
                    ]);
                } elseif ($oldStatus === 'approved' || $subscription) {
                    Log::error('Chapa reversal found no approved-payment ledger row.', [
                        'payment_id' => $payment->id,
                        'target_status' => $targetStatus,
                    ]);
                }
            }

            try {
                PaymentAuditLog::record($payment->fresh(), $targetStatus, null, 'system', [
                    'old_status' => $oldStatus,
                    'new_status' => $payment->fresh()->status,
                    'notes' => $note,
                    'provider_status' => $targetStatus,
                ]);
            } catch (\Throwable $e) {
                Log::error('Failed to write Chapa reversal audit log: ' . $e->getMessage(), [
                    'payment_id' => $payment->id,
                ]);
            }

            return $payment->fresh();
        });
    }

    // ──────────────────────────────────────────────────
    // Admin: Reject Payment
    // ──────────────────────────────────────────────────

    public function rejectPayment(int $paymentId, User $admin, ?string $reason = null, ?string $rejectionReason = null): SubscriptionPayment
    {
        // Lock the payment while validating and changing its state. Without
        // this transaction two administrators can both reject the same row
        // and create duplicate audit/notification side effects.
        [$payment, $oldStatus] = DB::transaction(function () use ($paymentId, $admin, $reason, $rejectionReason) {
            $payment = SubscriptionPayment::whereKey($paymentId)->lockForUpdate()->firstOrFail();

            if (strcasecmp(trim((string) $payment->payment_method), 'Chapa') === 0) {
                throw new \DomainException('Chapa payment outcomes are controlled by verified provider responses.');
            }

            if (!$payment->isActionable()) {
                throw new \DomainException('Payment can only be rejected when status is pending or re-upload-requested.');
            }

            $oldStatus = $payment->status;
            $payment->update([
                'status' => 'rejected',
                'admin_id' => $admin->id,
                'admin_note' => $reason,
                'rejection_reason' => $rejectionReason,
            ]);

            return [$payment->fresh(), $oldStatus];
        });

        try {
            $payment->load('user', 'plan', 'admin');
        } catch (\Throwable $e) {
            Log::error('Failed to reload payment relationships (rejected): ' . $e->getMessage());
        }

        // Audit log (non-critical - must never 500 a successful rejection).
        try {
            PaymentAuditLog::record($payment, 'rejected', $admin, 'admin', [
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'notes' => $reason,
                'rejection_reason' => $rejectionReason,
                'rejection_label' => SubscriptionPayment::REJECTION_REASONS[$rejectionReason] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to write payment audit log (rejected): ' . $e->getMessage());
        }

        try {
            $payment->user?->notify(new PaymentRejectedNotification($payment));
        } catch (\Throwable $e) {
            Log::error('Failed to send payment rejected notification: ' . $e->getMessage());
        }

        return $payment;
    }

    // ──────────────────────────────────────────────────
    // Admin: Request Re-upload
    // ──────────────────────────────────────────────────

    public function requestReUpload(int $paymentId, User $admin, string $reason, ?TelegramService $telegramService = null): SubscriptionPayment
    {
        $payment = SubscriptionPayment::with('plan', 'user')->findOrFail($paymentId);

        if (strcasecmp(trim((string) $payment->payment_method), 'Chapa') === 0) {
            throw new \Exception('Chapa payments cannot enter the manual receipt re-upload workflow.');
        }

        if (!$payment->isActionable()) {
            throw new \Exception('Can only request re-upload for pending or previously re-upload-requested payments.');
        }

        $oldStatus = $payment->status;

        $payment->update([
            'status'    => 're_upload_requested',
            'admin_id'  => $admin->id,
            'admin_note' => $reason,
        ]);

        try {
            $payment->load('user', 'plan', 'admin');
        } catch (\Throwable $e) {
            Log::error('Failed to reload payment relationships (re_upload_requested): ' . $e->getMessage());
        }

        // Audit log (non-critical - must never 500 a successful re-upload request)
        try {
            PaymentAuditLog::record($payment, 're_upload_requested', $admin, 'admin', [
                'old_status' => $oldStatus,
                'new_status' => 're_upload_requested',
                'notes'      => $reason,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to write payment audit log (re_upload_requested): ' . $e->getMessage());
        }

        // Notify student
        try {
            $payment->user->notify(new PaymentReUploadRequestedNotification($payment));
        } catch (\Throwable $e) {
            Log::error('Failed to send re-upload notification: ' . $e->getMessage());
        }

        // Telegram notification (belt-and-suspenders with controller-level notification)
        if ($telegramService) {
            try {
                $telegramService->notifyAdmins(
                    "📎 <b>Re-upload Requested</b>\n\n" .
                    "User: {$payment->user->name}\n" .
                    "Plan: {$payment->plan->name}\n" .
                    "Amount: {$payment->amount} ETB\n" .
                    "Reason: {$reason}\n" .
                    "Admin: {$admin->name}\n" .
                    "\nAwaiting clearer receipt from student."
                );
            } catch (\Throwable $e) {
                Log::error("Telegram notification failed (service): " . $e->getMessage());
            }
        }

        return $payment;
    }

    // ──────────────────────────────────────────────────
    // Student: Re-upload Receipt
    // ──────────────────────────────────────────────────

    public function reUploadPayment(int $paymentId, User $user, array $data): SubscriptionPayment
    {
        $payment = SubscriptionPayment::findOrFail($paymentId);

        if (strcasecmp(trim((string) $payment->payment_method), 'Chapa') === 0
            || strcasecmp(trim((string) ($data['payment_method'] ?? '')), 'Chapa') === 0) {
            throw new \Exception('Chapa payments cannot be created or changed through the manual receipt re-upload workflow.');
        }

        if ($payment->user_id !== $user->id) {
            throw new \Exception('You can only re-upload to your own payment request.');
        }

        if ($payment->status !== 're_upload_requested') {
            throw new \Exception('This payment request is not awaiting re-upload.');
        }

        $updateData = [
            'status'              => 'pending',
            'receipt_uploaded_at' => now(),
            'admin_note'          => null,
            // Preserve old screenshot for audit
            'previous_screenshot' => $payment->screenshot,
        ];

        if (isset($data['screenshot'])) {
            $updateData['screenshot'] = $data['screenshot'];
        }
        if (isset($data['transaction_id'])) {
            $updateData['transaction_id'] = $data['transaction_id'];
        }
        if (isset($data['payment_method'])) {
            $updateData['payment_method'] = $data['payment_method'];
        }
        if (isset($data['notes'])) {
            $updateData['notes'] = $data['notes'];
        }
        if (isset($data['payment_date'])) {
            $updateData['payment_date'] = $data['payment_date'];
        }

        $payment->update($updateData);

        // Audit log
        PaymentAuditLog::record($payment, 're_uploaded', $user, 'student', [
            'old_status'          => 're_upload_requested',
            'new_status'          => 'pending',
            'notes'               => 'Student re-uploaded receipt. Now pending verification.',
            'previous_screenshot' => $payment->previous_screenshot,
        ]);

        // Notify admins in-app about re-upload
        $this->notifyAdminsInApp($payment, $user, 'Receipt re-uploaded by student');

        return $payment->load('plan', 'paymentAccount');
    }

    // ──────────────────────────────────────────────────
    // Queries
    // ──────────────────────────────────────────────────

    public function getUserPaymentHistory(User $user, int $perPage = 15)
    {
        return SubscriptionPayment::with('plan', 'admin', 'paymentAccount', 'subscription')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get the student's latest open (pending or re_upload_requested) payment.
     */
    public function getUserPendingPayment(User $user): ?SubscriptionPayment
    {
        return SubscriptionPayment::with('plan', 'paymentAccount')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 're_upload_requested'])
            ->latest()
            ->first();
    }

    public function getPendingPayments()
    {
        return SubscriptionPayment::with('user', 'plan', 'paymentAccount')
            ->pending()
            ->latest()
            ->get();
    }

    public function getPaymentDetails(int $paymentId): SubscriptionPayment
    {
        return SubscriptionPayment::with([
            'user',
            'plan',
            'admin',
            'paymentAccount',
            'auditLogs.actor',
        ])->findOrFail($paymentId);
    }

    public function getAuditLog(int $paymentId): \Illuminate\Database\Eloquent\Collection
    {
        return PaymentAuditLog::with('actor')
            ->forPayment($paymentId)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    // ──────────────────────────────────────────────────
    // Reports
    // ──────────────────────────────────────────────────

    public function getReports(): array
    {
        $now           = now();
        $startOfMonth  = $now->copy()->startOfMonth();
        $endOfMonth    = $now->copy()->endOfMonth();
        $startOfYear   = $now->copy()->startOfYear();

        $pendingCount    = SubscriptionPayment::pending()->count();
        $approvedCount   = SubscriptionPayment::approved()->count();
        $rejectedCount   = SubscriptionPayment::rejected()->count();
        $reUploadCount   = SubscriptionPayment::reUploadRequested()->count();

        $monthlyRevenue = SubscriptionPayment::approved()
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $yearlyRevenue = SubscriptionPayment::approved()
            ->whereBetween('created_at', [$startOfYear, $now])
            ->sum('amount');

        $totalRevenue = SubscriptionPayment::approved()->sum('amount');

        // Revenue by month (last 6 months)
        $byMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month      = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd   = $month->copy()->endOfMonth();

            $monthRevenue  = SubscriptionPayment::approved()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount');

            $monthApproved = SubscriptionPayment::approved()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            $byMonth[] = [
                'month'          => $month->format('M'),
                'year'           => $month->year,
                'revenue'        => round($monthRevenue, 2),
                'approved_count' => $monthApproved,
            ];
        }

        // Payment method distribution
        $paymentMethodDistribution = SubscriptionPayment::select('payment_method', DB::raw('count(*) as count'))
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get();

        // Popular plans
        $popularPlans = Plan::withCount('subscriptions')
            ->orderBy('subscriptions_count', 'desc')
            ->get()
            ->map(fn($plan) => [
                'id'                  => $plan->id,
                'name'                => $plan->name,
                'subscriptions_count' => $plan->subscriptions_count,
            ]);

        $approvalRate = ($approvedCount + $rejectedCount) > 0
            ? round(($approvedCount / ($approvedCount + $rejectedCount)) * 100, 1)
            : 0;

        return [
            'summary' => [
                'pending_payments'   => $pendingCount,
                'approved_payments'  => $approvedCount,
                'rejected_payments'  => $rejectedCount,
                're_upload_requested' => $reUploadCount,
                'monthly_revenue'    => round($monthlyRevenue, 2),
                'yearly_revenue'     => round($yearlyRevenue, 2),
                'total_revenue'      => round($totalRevenue, 2),
                'approval_rate'      => $approvalRate,
                'currency'           => 'ETB',
            ],
            'by_month'                    => $byMonth,
            'payment_method_distribution' => $paymentMethodDistribution,
            'popular_plans'               => $popularPlans,
        ];
    }

    // ──────────────────────────────────────────────────
    // Internal Helpers
    // ──────────────────────────────────────────────────

    /**
     * Send an in-app notification to all admin users when a payment is submitted or re-uploaded.
     */
    private function notifyAdminsInApp(SubscriptionPayment $payment, User $student, string $eventLabel = 'New Payment Submitted'): void
    {
        try {
            $admins = User::whereHas('role', fn($q) => $q->where('slug', 'admin'))
                ->orWhere('role', 'admin')
                ->get();

            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title'   => "🔔 {$eventLabel}",
                    'message' => "Student {$student->name} submitted a payment of {$payment->amount} ETB for the {$payment->plan_name} plan. Payment ID: #{$payment->id}",
                    'type'    => 'payment_submitted',
                    'is_read' => false,
                    'data'    => [
                        'payment_id'   => $payment->id,
                        'student_id'   => $student->id,
                        'student_name' => $student->name,
                        'amount'       => $payment->amount,
                        'plan_name'    => $payment->plan_name,
                        'url'          => "/admin/payments/{$payment->id}",
                    ],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to notify admins in-app: ' . $e->getMessage());
        }
    }

    // Kept for backward compatibility
    public function activatePremium(User $user, Plan $plan): void
    {
        $user->activatePremium($plan->duration_days);
    }
}
