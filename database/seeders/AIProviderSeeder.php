<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class AIProviderSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'ai_api_key' => env('OPENAI_API_KEY', ''),
            'ai_base_url' => env('OPENAI_BASE_URL', 'https://openrouter.ai/api/v1'),
            'ai_model' => env('OPENAI_MODEL', 'nvidia/nemotron-3-super-120b-a12b:free'),
            'ai_timeout' => env('OPENAI_TIMEOUT', '60'),
        ];

        foreach ($defaults as $key => $value) {
            if (!empty($value)) {
                SystemSetting::updateOrCreate(
                    ['setting_key' => $key],
                    ['setting_value' => $value]
                );
                $this->command->info("  Set {$key}");
            }
        }

        $this->command->info('AI provider settings seeded from .env');
    }
}
