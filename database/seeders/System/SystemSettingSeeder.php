<?php

namespace Database\Seeders\System;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $data = [
            ['id' => '1', 'setting_key' => 'guest_question_limit', 'setting_value' => '10', 'description' => 'Max questions a guest user can view per exam', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => '2', 'setting_key' => 'non_premium_question_limit', 'setting_value' => '20', 'description' => 'Max questions a free registered user can view per exam', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => '3', 'setting_key' => 'guest_exam_limit_per_day', 'setting_value' => '3', 'description' => 'Max exams a guest can attempt per day', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => '4', 'setting_key' => 'non_premium_exam_limit_per_day', 'setting_value' => '5', 'description' => 'Max exams a free registered user can attempt per day', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => '5', 'setting_key' => 'app_name_custom', 'setting_value' => 'Ofijan', 'description' => 'Custom display name of the application', 'created_at' => '2026-04-25 03:50:02', 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => '6', 'setting_key' => 'app_version', 'setting_value' => '1.0.0', 'description' => 'Current application version', 'created_at' => '2026-04-25 03:50:02', 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => '7', 'setting_key' => 'maintenance_mode', 'setting_value' => 'false', 'description' => 'Put the application in maintenance mode', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '8', 'setting_key' => 'allow_registration', 'setting_value' => 'true', 'description' => 'Allow new user registrations', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '9', 'setting_key' => 'contact_email', 'setting_value' => 'support@ofijan.com', 'description' => 'Support contact email', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '10', 'setting_key' => 'contact_phone', 'setting_value' => '+251900000000', 'description' => 'Support contact phone number', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '11', 'setting_key' => 'premium_monthly_price', 'setting_value' => '99', 'description' => 'Price for monthly premium subscription (ETB)', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '12', 'setting_key' => 'premium_yearly_price', 'setting_value' => '799', 'description' => 'Price for yearly premium subscription (ETB)', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '13', 'setting_key' => 'default_exam_time_limit', 'setting_value' => '60', 'description' => 'Default exam duration in minutes', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '14', 'setting_key' => 'show_answers_after_exam', 'setting_value' => 'true', 'description' => 'Show correct answers to students after exam is completed', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '15', 'setting_key' => 'leaderboard_enabled', 'setting_value' => 'true', 'description' => 'Enable/disable the public leaderboard', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '16', 'setting_key' => 'telegram_bot_enabled', 'setting_value' => 'true', 'description' => 'Enable Telegram bot notifications', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => '17', 'setting_key' => 'telegram_channel', 'setting_value' => '@ofijan_official', 'description' => 'Official Telegram channel handle', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04', 'deleted_at' => null],
            ['id' => '18', 'setting_key' => 'meta_description', 'setting_value' => 'Ofijan — Ethiopia\'s #1 exam preparation platform.', 'description' => 'Default meta description for SEO', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('system_settings')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'system_settings'.");
    }
=======
        DB::table('system_settings')->truncate();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'setting_key' => 'guest_question_limit', 'setting_value' => 10, 'description' => 'Max questions a guest user can view per exam', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => 2, 'setting_key' => 'non_premium_question_limit', 'setting_value' => 20, 'description' => 'Max questions a free registered user can view per exam', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => 3, 'setting_key' => 'guest_exam_limit_per_day', 'setting_value' => 3, 'description' => 'Max exams a guest can attempt per day', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => 4, 'setting_key' => 'non_premium_exam_limit_per_day', 'setting_value' => 5, 'description' => 'Max exams a free registered user can attempt per day', 'created_at' => null, 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => 5, 'setting_key' => 'app_name_custom', 'setting_value' => 'Ofijan', 'description' => 'Custom display name of the application', 'created_at' => '2026-04-25 03:50:02', 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => 6, 'setting_key' => 'app_version', 'setting_value' => '1.0.0', 'description' => 'Current application version', 'created_at' => '2026-04-25 03:50:02', 'updated_at' => '2026-04-25 03:50:02', 'deleted_at' => null],
            ['id' => 7, 'setting_key' => 'maintenance_mode', 'setting_value' => 'false', 'description' => 'Put the application in maintenance mode', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 8, 'setting_key' => 'allow_registration', 'setting_value' => 'true', 'description' => 'Allow new user registrations', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 9, 'setting_key' => 'contact_email', 'setting_value' => 'support@ofijan.com', 'description' => 'Support contact email', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 10, 'setting_key' => 'contact_phone', 'setting_value' => '+251900000000', 'description' => 'Support contact phone number', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 11, 'setting_key' => 'premium_monthly_price', 'setting_value' => 99, 'description' => 'Price for monthly premium subscription (ETB)', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 12, 'setting_key' => 'premium_yearly_price', 'setting_value' => 799, 'description' => 'Price for yearly premium subscription (ETB)', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 13, 'setting_key' => 'default_exam_time_limit', 'setting_value' => 60, 'description' => 'Default exam duration in minutes', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 14, 'setting_key' => 'show_answers_after_exam', 'setting_value' => 'true', 'description' => 'Show correct answers to students after exam is completed', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 15, 'setting_key' => 'leaderboard_enabled', 'setting_value' => 'true', 'description' => 'Enable/disable the public leaderboard', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 16, 'setting_key' => 'telegram_bot_enabled', 'setting_value' => 'true', 'description' => 'Enable Telegram bot notifications', 'created_at' => '2026-04-25 03:50:03', 'updated_at' => '2026-04-25 03:50:03', 'deleted_at' => null],
            ['id' => 17, 'setting_key' => 'telegram_channel', 'setting_value' => '@ofijan_official', 'description' => 'Official Telegram channel handle', 'created_at' => '2026-04-25 03:50:04', 'updated_at' => '2026-04-25 03:50:04', 'deleted_at' => null],
        ];

        DB::table('system_settings')->insertOrIgnore($data);
    }

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
}
