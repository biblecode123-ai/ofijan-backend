<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 20, 'course_id' => 11, 'name' => 'Life Skills', 'order_index' => 1, 'description' => 'Reading comprehension, study skills, language focus and practical applications.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 21, 'course_id' => 11, 'name' => 'Speculation', 'order_index' => 2, 'description' => 'Logical deduction, prediction, conditionals and modal verbs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 22, 'course_id' => 11, 'name' => 'Conversational Skills', 'order_index' => 3, 'description' => 'Initiating, maintaining and closing conversations; role-play and listening.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 23, 'course_id' => 11, 'name' => 'Environmental Degradation', 'order_index' => 4, 'description' => 'Ecological damage, climate change, collocations and cause-effect structures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 24, 'course_id' => 11, 'name' => 'Cultural Heritage and Tourism', 'order_index' => 5, 'description' => 'Cultural heritage types, conservation, tourism communication and promotion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
