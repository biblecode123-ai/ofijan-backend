<?php

namespace Database\Seeders\Finance;

use Illuminate\Database\Seeder;
use App\Models\PaymentSetting;

class PaymentSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('payment_settings')) {
            return;
        }
        $settings = [
            [
                'service_name' => 'Telebirr',
                'description' => 'Transfer to 09XXXXXXXX and upload the screenshot of the transaction.',
                'amount' => 0.00, // Calculated dynamically by plan
                'currency' => 'ETB',
                'status' => 'active',
            ],
            [
                'service_name' => 'CBE Birr',
                'description' => 'Send payment to Merchant ID: 123456 or Account: 1000XXXXXXXX.',
                'amount' => 0.00,
                'currency' => 'ETB',
                'status' => 'active',
            ],
            [
                'service_name' => 'Awash Birr',
                'description' => 'Official Awash Bank account for Ofijan: 01XXXXXXXX.',
                'amount' => 0.00,
                'currency' => 'ETB',
                'status' => 'active',
            ],
            [
                'service_name' => 'HelloCash',
                'description' => 'Pay via HelloCash to 07XXXXXXXX.',
                'amount' => 0.00,
                'currency' => 'ETB',
                'status' => 'inactive',
            ],
        ];

        foreach ($settings as $setting) {
            PaymentSetting::updateOrCreate(['service_name' => $setting['service_name']], $setting);
        }
    }
}
