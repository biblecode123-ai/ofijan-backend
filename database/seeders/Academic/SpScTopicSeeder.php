<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpScTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 83 (Concepts of Physical Fitness and Conditioning)
            ['id' => 6129, 'topic_name' => 'Understanding Physical Fitness and Wellness', 'chapter_id' => 83, 'course_id' => 21, 'description' => 'Definitions of physical activity, exercise, physical fitness, and wellness; modern shift toward active lifestyle habits.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6130, 'topic_name' => 'Health-Related Components of Fitness', 'chapter_id' => 83, 'course_id' => 21, 'description' => 'Cardiorespiratory endurance, muscular strength, muscular endurance, flexibility, and body composition.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6131, 'topic_name' => 'Skill-Related Components of Fitness', 'chapter_id' => 83, 'course_id' => 21, 'description' => 'Agility, balance, coordination, power, reaction time, and speed.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 84 (Principles of Exercise Training)
            ['id' => 6132, 'topic_name' => 'Basic Training Principles', 'chapter_id' => 84, 'course_id' => 21, 'description' => 'Overload, progression, specificity, reversibility, and individuality.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6133, 'topic_name' => 'FITT Principle', 'chapter_id' => 84, 'course_id' => 21, 'description' => 'Frequency, intensity, time (duration), and type of exercise.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 85 (Assessing Health-Related Physical Fitness)
            ['id' => 6134, 'topic_name' => 'Pre-Exercise Screening', 'chapter_id' => 85, 'course_id' => 21, 'description' => 'Medical evaluation and physical readiness assessment (e.g., PAR-Q).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6135, 'topic_name' => 'Evaluation Techniques', 'chapter_id' => 85, 'course_id' => 21, 'description' => 'Step tests, mile runs, push-up and sit-up tests, and skinfold calipers.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 86 (Development of Health-Related Components)
            ['id' => 6136, 'topic_name' => 'Cardiorespiratory Aerobic Training', 'chapter_id' => 86, 'course_id' => 21, 'description' => 'Continuous training, interval training, and target heart rate zone monitoring.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6137, 'topic_name' => 'Muscular Strength and Flexibility Routines', 'chapter_id' => 86, 'course_id' => 21, 'description' => 'Resistance training (isometric and isotonic); stretching methods (static, dynamic, PNF).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 87 (Exercise, Nutrition and Weight Management)
            ['id' => 6138, 'topic_name' => 'Nutritional Guidelines for Active Individuals', 'chapter_id' => 87, 'course_id' => 21, 'description' => 'Macronutrients (carbohydrates, proteins, fats) and hydration before, during, and after exercise.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6139, 'topic_name' => 'Energy Balance and Body Mass Regulation', 'chapter_id' => 87, 'course_id' => 21, 'description' => 'Caloric intake vs energy expenditure and safe weight loss program design.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
