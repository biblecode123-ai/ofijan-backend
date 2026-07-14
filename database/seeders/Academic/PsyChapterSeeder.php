<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsyChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 31, 'course_id' => 13, 'name' => 'Essence of Psychology', 'order_index' => 1, 'description' => 'Definition, goals, history, perspectives, branches and research methods in psychology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 32, 'course_id' => 13, 'name' => 'Sensation and Perception', 'order_index' => 2, 'description' => 'Sensory processes, perception principles, depth cues and illusions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 33, 'course_id' => 13, 'name' => 'Learning and Conditioning', 'order_index' => 3, 'description' => 'Classical and operant conditioning, cognitive learning and observational learning.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 34, 'course_id' => 13, 'name' => 'Memory and Forgetting', 'order_index' => 4, 'description' => 'Memory processes, structures, forgetting theories and memory improvement.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 35, 'course_id' => 13, 'name' => 'Motivation and Emotion', 'order_index' => 5, 'description' => 'Theories of motivation, types of motivation and theories of emotion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 36, 'course_id' => 13, 'name' => 'Personality', 'order_index' => 6, 'description' => 'Psychoanalytic, trait and humanistic theories of personality.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 37, 'course_id' => 13, 'name' => 'Psychological Disorders and Treatment', 'order_index' => 7, 'description' => 'Abnormal behavior classification, disorder types and psychotherapy.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 38, 'course_id' => 13, 'name' => 'Stress, Coping and Health', 'order_index' => 8, 'description' => 'Sources of stress, stress responses and coping strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 39, 'course_id' => 13, 'name' => 'Social Psychology', 'order_index' => 9, 'description' => 'Social cognition, social influence and interpersonal relations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 40, 'course_id' => 13, 'name' => 'Lifespan Development', 'order_index' => 10, 'description' => 'Developmental stages, physical, cognitive and socio-emotional development.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 41, 'course_id' => 13, 'name' => 'Applied Psychology', 'order_index' => 11, 'description' => 'Industrial/organizational, educational and forensic psychology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
