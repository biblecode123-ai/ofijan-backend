<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionPaymentSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $plans = Plan::all();

        foreach ($users as $user) {
            if (rand(0, 1)) {
                $plan = $plans->random();
                DB::table('subscription_payments')->insert([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'amount' => $plan->price ?? rand(500, 2000),
                    'status' => ['pending', 'approved', 'rejected'][rand(0, 2)],
                    'admin_id' => User::where('role', 'admin')->first()?->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
