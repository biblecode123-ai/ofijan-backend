<?php

namespace Database\Seeders\Affiliate;

use App\Models\Affiliate\AffiliateSetting;
use Illuminate\Database\Seeder;

class AffiliateSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Revenue
            ['key' => 'rpm', 'value' => '2.50', 'type' => 'float', 'group' => 'revenue', 'description' => 'Estimated Revenue Per Mille (per 1000 page views)'],
            ['key' => 'ad_commission_rate', 'value' => '50', 'type' => 'float', 'group' => 'revenue', 'description' => 'Commission rate for ad revenue (percentage)'],

            // Premium
            ['key' => 'premium_commission_rate', 'value' => '10', 'type' => 'float', 'group' => 'premium', 'description' => 'Commission rate for premium subscription sales (percentage)'],

            // Withdrawal
            ['key' => 'minimum_withdrawal', 'value' => '100', 'type' => 'float', 'group' => 'withdrawal', 'description' => 'Minimum amount for withdrawal request'],
            ['key' => 'holding_days', 'value' => '30', 'type' => 'integer', 'group' => 'withdrawal', 'description' => 'Number of days before pending commissions are released'],

            // Tracking
            ['key' => 'cookie_lifetime', 'value' => '30', 'type' => 'integer', 'group' => 'tracking', 'description' => 'Referral cookie lifetime in days'],
            ['key' => 'attribution_model', 'value' => 'first_click', 'type' => 'string', 'group' => 'tracking', 'description' => 'Attribution model: first_click or last_click'],

            // Engagement
            ['key' => 'minimum_page_views', 'value' => '100', 'type' => 'integer', 'group' => 'engagement', 'description' => 'Minimum page views for revenue calculation'],
            ['key' => 'minimum_session_minutes', 'value' => '10', 'type' => 'integer', 'group' => 'engagement', 'description' => 'Minimum study minutes for engagement tracking'],

            // Fraud
            ['key' => 'fraud_threshold', 'value' => '0.7', 'type' => 'float', 'group' => 'fraud', 'description' => 'Risk score threshold for fraud detection (0-1)'],
        ];

        foreach ($settings as $setting) {
            AffiliateSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('Affiliate settings seeded: ' . count($settings) . ' settings');
    }
}
