<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlenTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 101 (Study Skills)
            ['id' => 6178, 'topic_name' => 'Academic Integration', 'chapter_id' => 101, 'course_id' => 24, 'description' => 'Note-taking during lectures and vocabulary guessing from contextual clues.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6179, 'topic_name' => 'Grammar Focus', 'chapter_id' => 101, 'course_id' => 24, 'description' => 'Parts of speech, structural tense changes, and simple/compound sentence setups.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 102 (Health and Fitness)
            ['id' => 6180, 'topic_name' => 'Reading and Listening', 'chapter_id' => 102, 'course_id' => 24, 'description' => 'Comprehension on diet, mental well-being, and physical balance routines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6181, 'topic_name' => 'Grammar and Vocabulary', 'chapter_id' => 102, 'course_id' => 24, 'description' => 'Present perfect vs past simple; expressions of frequency and intensity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 103 (Cultural Diversity)
            ['id' => 6182, 'topic_name' => 'Speaking and Discourse', 'chapter_id' => 103, 'course_id' => 24, 'description' => 'Group arguments, respect indicators, and conversational turn-taking strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6183, 'topic_name' => 'Language Patterns', 'chapter_id' => 103, 'course_id' => 24, 'description' => 'Comparative and superlative structures; modals of obligation, permission, and choice.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 104 (Employment and Careers)
            ['id' => 6184, 'topic_name' => 'Writing and Professional Skills', 'chapter_id' => 104, 'course_id' => 24, 'description' => 'Employment profiles, CV structures, and drafting formal cover letters.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6185, 'topic_name' => 'Functional Mechanics', 'chapter_id' => 104, 'course_id' => 24, 'description' => 'Conditionals (Types 0 and 1) for standard realities and job configurations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 105 (Energy and Environment)
            ['id' => 6186, 'topic_name' => 'Textual Comprehension', 'chapter_id' => 105, 'course_id' => 24, 'description' => 'Scanning technical reports on renewable energy and sustainability.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6187, 'topic_name' => 'Syntactic Structures', 'chapter_id' => 105, 'course_id' => 24, 'description' => 'Future indicators (will vs going to) and expressions of causation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
