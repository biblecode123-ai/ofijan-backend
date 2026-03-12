<?php

namespace Database\Seeders;

use App\Models\PaymentSetting;
use Illuminate\Database\Seeder;

class PaymentSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'service_name' => 'premium_monthly',
                'description' => 'Premium subscription - Monthly',
                'amount' => 299.00,
                'currency' => 'ETB',
                'status' => 'active',
            ],
            [
                'service_name' => 'premium_yearly',
                'description' => 'Premium subscription - Yearly',
                'amount' => 2499.00,
                'currency' => 'ETB',
                'status' => 'active',
            ],
            [
                'service_name' => 'premium_subscription',
                'description' => 'Premium subscription - Default',
                'amount' => 299.00,
                'currency' => 'ETB',
                'status' => 'active',
            ],
        ];

        foreach ($settings as $setting) {
            PaymentSetting::updateOrCreate(
                ['service_name' => $setting['service_name']],
                $setting
            );
        }
    }
}
