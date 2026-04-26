<?php

namespace Database\Seeders\System;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

/**
 * Seeds all application-level system settings.
 * All keys use updateOrCreate so re-runs are safe.
 */
class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // --- Guest limits ---
            ['setting_key' => 'guest_question_limit',       'setting_value' => '10',     'description' => 'Max questions a guest user can view per exam'],
            ['setting_key' => 'guest_exam_limit_per_day',   'setting_value' => '3',      'description' => 'Max exams a guest can attempt per day'],

            // --- Non-premium limits ---
            ['setting_key' => 'non_premium_question_limit',     'setting_value' => '20',  'description' => 'Max questions a free registered user can view per exam'],
            ['setting_key' => 'non_premium_exam_limit_per_day', 'setting_value' => '5',   'description' => 'Max exams a free registered user can attempt per day'],

            // --- App general ---
            ['setting_key' => 'app_name_custom',      'setting_value' => 'Ofijan',      'description' => 'Custom display name of the application'],
            ['setting_key' => 'app_version',          'setting_value' => '1.0.0',       'description' => 'Current application version'],
            ['setting_key' => 'maintenance_mode',     'setting_value' => 'false',       'description' => 'Put the application in maintenance mode'],
            ['setting_key' => 'allow_registration',   'setting_value' => 'true',        'description' => 'Allow new user registrations'],
            ['setting_key' => 'contact_email',        'setting_value' => 'support@ofijan.com', 'description' => 'Support contact email'],
            ['setting_key' => 'contact_phone',        'setting_value' => '+251900000000',      'description' => 'Support contact phone number'],

            // --- Premium subscription ---
            ['setting_key' => 'premium_monthly_price',  'setting_value' => '99',   'description' => 'Price for monthly premium subscription (ETB)'],
            ['setting_key' => 'premium_yearly_price',   'setting_value' => '799',  'description' => 'Price for yearly premium subscription (ETB)'],

            // --- Exam behaviour ---
            ['setting_key' => 'default_exam_time_limit',  'setting_value' => '60',  'description' => 'Default exam duration in minutes'],
            ['setting_key' => 'show_answers_after_exam',  'setting_value' => 'true','description' => 'Show correct answers to students after exam is completed'],
            ['setting_key' => 'leaderboard_enabled',      'setting_value' => 'true','description' => 'Enable/disable the public leaderboard'],

            // --- Telegram bot ---
            ['setting_key' => 'telegram_bot_enabled',     'setting_value' => 'true', 'description' => 'Enable Telegram bot notifications'],
            ['setting_key' => 'telegram_channel',         'setting_value' => '@ofijan_official', 'description' => 'Official Telegram channel handle'],

            // --- SEO ---
            ['setting_key' => 'meta_description',  'setting_value' => 'Ofijan — Ethiopia\'s #1 exam preparation platform.', 'description' => 'Default meta description for SEO'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                ['setting_value' => $setting['setting_value'], 'description' => $setting['description']]
            );
        }

        $this->command->info('System settings seeded (' . count($settings) . ' settings).');
    }
}
