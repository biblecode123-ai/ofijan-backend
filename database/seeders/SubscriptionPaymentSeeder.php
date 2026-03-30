<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Models\Plan;

class SubscriptionPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::where('role', 'student')->limit(20)->get();
        $plans = Plan::all();
        $admin = User::where('role', 'admin')->first();

        if ($students->isEmpty() || $plans->isEmpty()) {
            return;
        }

        foreach ($students as $student) {
            $plan = $plans->random();
            $status = (rand(0, 4) > 1 ? 'approved' : (rand(0, 1) ? 'pending' : 'rejected'));

            SubscriptionPayment::create([
                'user_id' => $student->id,
                'plan_id' => $plan->id,
                'amount' => $plan->price,
                'screenshot' => 'screenshots/payments/sample_payment_' . rand(1, 4) . '.jpg',
                'status' => $status,
                'admin_id' => ($status !== 'pending' ? ($admin->id ?? null) : null),
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
