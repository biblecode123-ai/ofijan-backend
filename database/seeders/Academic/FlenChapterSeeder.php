<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlenChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 101, 'course_id' => 24, 'name' => 'Study Skills', 'order_index' => 1, 'description' => 'Academic integration, note-taking, vocabulary strategies, and grammar review.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 102, 'course_id' => 24, 'name' => 'Health and Fitness', 'order_index' => 2, 'description' => 'Reading/listening on wellness, present perfect vs past simple, frequency expressions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 103, 'course_id' => 24, 'name' => 'Cultural Diversity', 'order_index' => 3, 'description' => 'Speaking, discourse, comparatives, superlatives, and modals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 104, 'course_id' => 24, 'name' => 'Employment and Careers', 'order_index' => 4, 'description' => 'CV writing, cover letters, and conditionals (Types 0 and 1).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 105, 'course_id' => 24, 'name' => 'Energy and Environment', 'order_index' => 5, 'description' => 'Technical reading, future indicators, and expressions of causation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
