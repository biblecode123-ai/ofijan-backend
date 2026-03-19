<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Monthly Premium',
                'price' => 299.00,
                'duration_days' => 30,
                'description' => 'One month of premium access to all premium features',
                'is_active' => true,
            ],
            [
                'name' => 'Quarterly Premium',
                'price' => 799.00,
                'duration_days' => 90,
                'description' => 'Three months of premium access with savings',
                'is_active' => true,
            ],
            [
                'name' => 'Annual Premium',
                'price' => 2499.00,
                'duration_days' => 365,
                'description' => 'Full year of premium access - best value!',
                'is_active' => true,
            ],
            [
                'name' => 'Lifetime Premium',
                'price' => 4999.00,
                'duration_days' => 3650,
                'description' => 'Lifetime premium access - one time payment',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
