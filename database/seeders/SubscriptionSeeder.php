<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Plan;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $plans = Plan::all();
        $admin = User::where('role', 'admin')->first();

        if ($students->isEmpty() || $plans->isEmpty()) {
            return;
        }

        foreach ($students->take(15) as $student) {
            $plan = $plans->random();
            $status = (rand(0, 4) > 0 ? 'active' : (rand(0, 1) ? 'expired' : 'cancelled'));
            $source = (rand(0, 4) > 0 ? 'payment' : (rand(0, 1) ? 'admin' : 'giveaway'));
            
            Subscription::create([
                'user_id' => $student->id,
                'plan_id' => $plan->id,
                'start_date' => now()->subDays(rand(1, 90)),
                'end_date' => now()->addDays($plan->duration_days - rand(1, 10)),
                'status' => $status,
                'source' => $source,
                'created_by' => ($source !== 'payment' ? ($admin->id ?? null) : null),
            ]);
        }
    }
}
