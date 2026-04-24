<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Only creates PAID subscriptions (plan price > 0).
     */
    public function run(): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();
        $paidPlans = Plan::where('price', '>', 0)->get();
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();

        if ($students->isEmpty() || $paidPlans->isEmpty()) {
            return;
        }

        foreach ($students->take(15) as $student) {
            $plan = $paidPlans->random();
            $startDate = now()->subDays(rand(1, 90));
            $endDate = $startDate->copy()->addDays($plan->duration_days);

            // 80% active, 20% expired/cancelled
            $status = (rand(0, 4) > 0 ? 'active' : (rand(0, 1) ? 'expired' : 'cancelled'));

            // All paid subscriptions should have payment source
            $source = 'payment';

            // Create subscription
            $subscription = Subscription::create([
                'user_id' => $student->id,
                'plan_id' => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $status,
                'source' => $source,
                'created_by' => null, // Payment source means user paid, not admin created
            ]);

            // Update user premium status based on subscription
            if ($status === 'active' && $endDate > now()) {
                $student->update([
                    'is_premium' => true,
                    'premium_expires_at' => $endDate,
                ]);
            }

            // Create corresponding payment record for completed subscriptions
            if (($status === 'active' || rand(0, 1)) && \Illuminate\Support\Facades\Schema::hasTable('payments')) {
                DB::table('payments')->insert([
                    'user_id' => $student->id,
                    'service_name' => ['Chapa', 'Telebirr', 'CBE Birr'][array_rand(['Chapa', 'Telebirr', 'CBE Birr'])],
                    'amount' => $plan->price,
                    'currency' => 'ETB',
                    'transaction_reference' => 'TXN_'.Str::upper(Str::random(10)),
                    'payment_status' => 'completed',
                    'paid_at' => $startDate,
                    'created_at' => $startDate,
                    'updated_at' => $startDate,
                ]);
            }
        }
    }
}
