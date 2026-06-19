<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Unit 20 (Life Skills)
            ['id' => 3001, 'topic_name' => 'Reading and Comprehension', 'chapter_id' => 20, 'course_id' => 11, 'description' => 'Life skills reading passages and conceptual understanding.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3002, 'topic_name' => 'Study and Language Skills', 'chapter_id' => 20, 'course_id' => 11, 'description' => 'Note-making, active and passive voice review and application.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3003, 'topic_name' => 'Practical Applications', 'chapter_id' => 20, 'course_id' => 11, 'description' => 'Oral, academic and laboratory report writing with passive structures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 21 (Speculation)
            ['id' => 3004, 'topic_name' => 'Language and Reading Focus', 'chapter_id' => 21, 'course_id' => 11, 'description' => 'Reading for logical deduction, prediction and inference vocabulary.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3005, 'topic_name' => 'Grammar and Structural Focus', 'chapter_id' => 21, 'course_id' => 11, 'description' => 'Conditional sentences and modal verbs for possibility.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 22 (Conversational Skills)
            ['id' => 3006, 'topic_name' => 'Speaking and Interaction', 'chapter_id' => 22, 'course_id' => 11, 'description' => 'Initiating, maintaining and closing conversations formally and informally.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3007, 'topic_name' => 'Listening and Speaking Focus', 'chapter_id' => 22, 'course_id' => 11, 'description' => 'Role-playing, listening for social and functional language cues.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 23 (Environmental Degradation)
            ['id' => 3008, 'topic_name' => 'Content and Contextual Reading', 'chapter_id' => 23, 'course_id' => 11, 'description' => 'Ecological damage, deforestation, climate change and comprehension.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3009, 'topic_name' => 'Grammar and Vocabulary', 'chapter_id' => 23, 'course_id' => 11, 'description' => 'Ecological collocations, environmental terminology and cause-effect structures.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Unit 24 (Cultural Heritage and Tourism)
            ['id' => 3010, 'topic_name' => 'Reading and Case Studies', 'chapter_id' => 24, 'course_id' => 11, 'description' => 'Cultural heritage types, conservation, indigenous knowledge and biodiversity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3011, 'topic_name' => 'Speaking and Collaborative Tasks', 'chapter_id' => 24, 'course_id' => 11, 'description' => 'Tourist site introduction, tourism communication, discussion and promotion strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
