<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic Monthly',
                'price' => 150.00,
                'duration_days' => 30,
                'description' => 'Perfect for quick exam preparation and scholarship alerts.',
                'is_active' => true,
            ],
            [
                'name' => 'Premium Quarterly',
                'price' => 400.00,
                'duration_days' => 90,
                'description' => 'Unlock all features with a discount for three months.',
                'is_active' => true,
            ],
            [
                'name' => 'Elite Yearly',
                'price' => 1200.00,
                'duration_days' => 365,
                'description' => 'The best value for serious students planning their academic future.',
                'is_active' => true,
            ],
            [
                'name' => 'Trial Access',
                'price' => 0.00,
                'duration_days' => 7,
                'description' => 'Test all premium features for 7 days.',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
