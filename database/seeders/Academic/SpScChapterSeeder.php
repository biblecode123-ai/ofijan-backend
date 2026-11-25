<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpScChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 83, 'course_id' => 21, 'name' => 'Concepts of Physical Fitness and Conditioning', 'order_index' => 1, 'description' => 'Understanding physical fitness, wellness, and health/skill-related fitness components.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 84, 'course_id' => 21, 'name' => 'Principles of Exercise Training', 'order_index' => 2, 'description' => 'Basic training principles and the FITT framework.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 85, 'course_id' => 21, 'name' => 'Assessing Health-Related Physical Fitness', 'order_index' => 3, 'description' => 'Pre-exercise screening and fitness evaluation techniques.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 86, 'course_id' => 21, 'name' => 'Development of Health-Related Components', 'order_index' => 4, 'description' => 'Cardiorespiratory training, strength, and flexibility routines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 87, 'course_id' => 21, 'name' => 'Exercise, Nutrition and Weight Management', 'order_index' => 5, 'description' => 'Nutritional guidelines, energy balance, and weight regulation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
