<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $plans = Plan::all();

        if ($plans->isEmpty()) return;

        foreach ($users as $user) {
            if (rand(0, 1)) {
                $plan = $plans->random();
                Subscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'status' => 'active',
                    'start_date' => now()->subDays(rand(1, 30)),
                    'end_date' => now()->addDays(rand(1, 30)),
                    'source' => ['payment', 'admin', 'giveaway'][rand(0, 2)],
                    'created_by' => User::where('role', 'admin')->first()?->id,
                ]);
            }
        }
    }
}
