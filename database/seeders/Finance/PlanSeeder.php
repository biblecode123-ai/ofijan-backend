<?php

namespace Database\Seeders\Finance;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $data = [
            ['id' => '1', 'name' => 'Free', 'price' => '0.00', 'duration_days' => '365', 'trial_type' => 'time', 'feature_limits' => '"{\\"exams_per_day\\":2,\\"questions_per_exam\\":10,\\"topics_access\\":3,\\"scholarship_alerts\\":true,\\"download_templates\\":false,\\"advanced_analytics\\":false,\\"leaderboard_access\\":true,\\"ad_free\\":false}"', 'has_unlimited_access' => '0', 'description' => 'Free tier with limited access to exams and features.', 'is_active' => '1', 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => '2', 'name' => 'Premium', 'price' => '200.00', 'duration_days' => '365', 'trial_type' => 'time', 'feature_limits' => null, 'has_unlimited_access' => '1', 'description' => 'Full access to all exams and features for one year.', 'is_active' => '1', 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('plans')->insert($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'plans'.");
    }
=======
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('plans')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
        $this->seedPart1();
    }

    private function seedPart1(): void
    {
        $data = [
            ['id' => 1, 'name' => 'Free', 'price' => '0.00', 'duration_days' => 365, 'trial_type' => 'time', 'feature_limits' => '"{\\"exams_per_day\\":2,\\"questions_per_exam\\":10,\\"topics_access\\":3,\\"scholarship_alerts\\":true,\\"download_templates\\":false,\\"advanced_analytics\\":false,\\"leaderboard_access\\":true,\\"ad_free\\":false}"', 'has_unlimited_access' => 0, 'description' => 'Free tier with limited access to exams and features.', 'is_active' => 1, 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
            ['id' => 2, 'name' => 'Premium', 'price' => '200.00', 'duration_days' => 365, 'trial_type' => 'time', 'feature_limits' => null, 'has_unlimited_access' => 1, 'description' => 'Full access to all exams and features for one year.', 'is_active' => 1, 'created_at' => '2026-04-25 03:49:55', 'updated_at' => '2026-04-25 03:49:55', 'deleted_at' => null],
        ];

        DB::table('plans')->insertOrIgnore($data);
    }

>>>>>>> 46cf8ccff3f81434b860da1e8fbf6b2f11669e01
}
