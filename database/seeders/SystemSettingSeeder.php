<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            ['setting_key' => 'app_name_custom', 'setting_value' => 'Ofijan Premium', 'description' => 'Custom app name'],
            ['setting_key' => 'maintenance_mode', 'setting_value' => 'false', 'description' => 'Whether the app is in maintenance mode'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::create($setting);
        }
    }
}
