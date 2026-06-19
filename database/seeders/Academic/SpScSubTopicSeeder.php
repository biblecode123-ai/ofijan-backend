<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpScSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 83 - Topic 6129 (Understanding Physical Fitness and Wellness)
            ['id' => 1401, 'topic_id' => 6129, 'name' => 'Physical Activity, Exercise, Physical Fitness, and Wellness Defined', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1402, 'topic_id' => 6129, 'name' => 'Modern Shift Toward Active Lifestyle Habits', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 83 - Topic 6130 (Health-Related Components)
            ['id' => 1403, 'topic_id' => 6130, 'name' => 'Cardiorespiratory Endurance', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1404, 'topic_id' => 6130, 'name' => 'Muscular Strength and Muscular Endurance', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1405, 'topic_id' => 6130, 'name' => 'Flexibility and Body Composition', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 83 - Topic 6131 (Skill-Related Components)
            ['id' => 1406, 'topic_id' => 6131, 'name' => 'Agility, Balance, and Coordination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1407, 'topic_id' => 6131, 'name' => 'Power, Reaction Time, and Speed', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 84 - Topic 6132 (Basic Training Principles)
            ['id' => 1408, 'topic_id' => 6132, 'name' => 'Overload, Progression, and Specificity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1409, 'topic_id' => 6132, 'name' => 'Reversibility and Individuality', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 84 - Topic 6133 (FITT Principle)
            ['id' => 1410, 'topic_id' => 6133, 'name' => 'Frequency, Intensity, Time, and Type of Exercise', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 85 - Topic 6134 (Pre-Exercise Screening)
            ['id' => 1411, 'topic_id' => 6134, 'name' => 'Medical Evaluation and Physical Readiness Assessment (PAR-Q)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 85 - Topic 6135 (Evaluation Techniques)
            ['id' => 1412, 'topic_id' => 6135, 'name' => 'Step Tests and Mile Runs (Cardiorespiratory Fitness)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1413, 'topic_id' => 6135, 'name' => 'Push-Ups, Sit-Ups, and Skinfold Caliper Measurements', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 86 - Topic 6136 (Cardiorespiratory Aerobic Training)
            ['id' => 1414, 'topic_id' => 6136, 'name' => 'Continuous Training and Interval Training', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1415, 'topic_id' => 6136, 'name' => 'Target Heart Rate Zone Monitoring', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 86 - Topic 6137 (Muscular Strength and Flexibility)
            ['id' => 1416, 'topic_id' => 6137, 'name' => 'Resistance Training (Isometric and Isotonic)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1417, 'topic_id' => 6137, 'name' => 'Stretching Methods (Static, Dynamic, PNF)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 87 - Topic 6138 (Nutritional Guidelines)
            ['id' => 1418, 'topic_id' => 6138, 'name' => 'Macronutrients (Carbohydrates, Proteins, Fats)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1419, 'topic_id' => 6138, 'name' => 'Hydration Before, During, and After Exercise', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 87 - Topic 6139 (Energy Balance and Weight Management)
            ['id' => 1420, 'topic_id' => 6139, 'name' => 'Caloric Intake vs Energy Expenditure', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1421, 'topic_id' => 6139, 'name' => 'Safe Weight Loss Program Design', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
