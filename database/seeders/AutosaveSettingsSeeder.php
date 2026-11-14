<?php

namespace Database\Seeders;

use App\Models\AutosaveSettings;
use Illuminate\Database\Seeder;

class AutosaveSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create default global autosave settings
        AutosaveSettings::updateOrCreate(
            [
                'scope' => 'global',
                'scope_id' => null,
            ],
            [
                'time_based_enabled' => true,
                'time_interval_seconds' => 300, // 5 minutes
                'answer_count_enabled' => true,
                'answer_count_threshold' => 5,
                'max_batch_size' => 50,
                'max_concurrent_requests' => 1,
                'min_sync_interval_seconds' => 30,
                'retry_max_attempts' => 5,
                'retry_initial_delay_ms' => 1000,
                'retry_max_delay_ms' => 30000,
                'active' => true,
            ]
        );
    }
}
