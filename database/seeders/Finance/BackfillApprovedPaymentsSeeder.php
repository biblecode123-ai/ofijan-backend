<?php

namespace Database\Seeders\Finance;

use App\Models\ApprovedPayment;
use App\Models\SubscriptionPayment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Backfills approved_payments from existing historical approved subscription_payments.
 *
 * This seeder is SAFE to run multiple times — it skips payment_request_ids
 * that already exist in the approved_payments table (firstOrCreate pattern).
 *
 * After this seeder runs, the approved_payments table becomes the single
 * source of truth for ALL revenue calculations, including historical data.
 */
class BackfillApprovedPaymentsSeeder extends Seeder
{
    /**
     * Run the seeder.
     */
    public function run(): void
    {
        $this->command->info('Backfilling approved_payments from historical approved subscription_payments...');

        $approvedPayments = SubscriptionPayment::with('plan')
            ->where('status', 'approved')
            ->whereNotNull('approved_at')
            ->orderBy('approved_at')
            ->get();

        if ($approvedPayments->isEmpty()) {
            $this->command->warn('No approved subscription_payments found to backfill.');
            return;
        }

        $this->command->info("Found {$approvedPayments->count()} approved payment(s) to process.");

        $created = 0;
        $skipped = 0;
        $noPlan  = 0;

        foreach ($approvedPayments as $payment) {
            // Skip if already backfilled
            $exists = ApprovedPayment::where('payment_request_id', $payment->id)->exists();
            if ($exists) {
                $skipped++;
                continue;
            }

            // Find the linked subscription (if any)
            $subscription = DB::table('subscriptions')
                ->where('subscription_payment_id', $payment->id)
                ->first();

            $plan = $payment->plan;

            // Guard: if no plan found, use denormalized fields from the payment itself
            $planName  = $plan?->name ?? $payment->plan_name ?? 'Unknown';
            $planPrice = $plan?->price ?? $payment->plan_price ?? 0;
            $planId    = $plan?->id ?? $payment->plan_id;

            ApprovedPayment::create([
                'payment_request_id' => $payment->id,
                'user_id'            => $payment->user_id,
                'subscription_id'    => $subscription?->id,
                'plan_id'            => $planId,
                'amount'             => $payment->amount ?? $planPrice,
                'payment_method'     => $payment->payment_method,
                'transaction_id'     => $payment->transaction_id,
                'approved_by'        => $payment->admin_id ?? 1, // fallback to admin #1
                'approved_at'        => $payment->approved_at ?? $payment->updated_at,
                'plan_name'          => $planName,
                'plan_price'         => $planPrice,
            ]);

            if (!$plan) {
                $noPlan++;
            }

            $created++;
        }

        $this->command->info("✅ Created: {$created} approved_payment(s)");

        if ($skipped > 0) {
            $this->command->warn("⏭️  Skipped (already exist): {$skipped}");
        }
        if ($noPlan > 0) {
            $this->command->warn("⚠️  {$noPlan} payment(s) had no linked Plan — used denormalized fields.");
        }

        $this->command->info('Approved payments backfill complete.');
    }
}
