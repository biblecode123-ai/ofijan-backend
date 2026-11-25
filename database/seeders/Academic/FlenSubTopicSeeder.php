<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlenSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 101 - Topic 6178 (Academic Integration)
            ['id' => 1492, 'topic_id' => 6178, 'name' => 'Note-Taking During University Lectures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1493, 'topic_id' => 6178, 'name' => 'Vocabulary Guessing Strategies from Contextual Clues', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 101 - Topic 6179 (Grammar Focus)
            ['id' => 1494, 'topic_id' => 6179, 'name' => 'Parts of Speech and Structural Tense Changes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1495, 'topic_id' => 6179, 'name' => 'Simple and Compound Sentence Setups', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 102 - Topic 6180 (Reading and Listening)
            ['id' => 1496, 'topic_id' => 6180, 'name' => 'Comprehension on Diet and Mental Well-Being', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1497, 'topic_id' => 6180, 'name' => 'Physical Balance Routines', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 102 - Topic 6181 (Grammar and Vocabulary)
            ['id' => 1498, 'topic_id' => 6181, 'name' => 'Present Perfect vs Past Simple', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1499, 'topic_id' => 6181, 'name' => 'Expressions of Frequency and Intensity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 103 - Topic 6182 (Speaking and Discourse)
            ['id' => 1500, 'topic_id' => 6182, 'name' => 'Group Arguments and Respect Indicators', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1501, 'topic_id' => 6182, 'name' => 'Conversational Turn-Taking Strategies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 103 - Topic 6183 (Language Patterns)
            ['id' => 1502, 'topic_id' => 6183, 'name' => 'Comparative and Superlative Structures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1503, 'topic_id' => 6183, 'name' => 'Modals of Obligation, Permission, and Choice', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 104 - Topic 6184 (Writing and Professional Skills)
            ['id' => 1504, 'topic_id' => 6184, 'name' => 'Employment Profiles and CV Structures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1505, 'topic_id' => 6184, 'name' => 'Drafting Formal Cover Letters', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 104 - Topic 6185 (Functional Mechanics)
            ['id' => 1506, 'topic_id' => 6185, 'name' => 'Conditionals Type 0: General Truths', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1507, 'topic_id' => 6185, 'name' => 'Conditionals Type 1: Prospective Job Configurations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 105 - Topic 6186 (Textual Comprehension)
            ['id' => 1508, 'topic_id' => 6186, 'name' => 'Scanning Technical Reports on Renewable Energy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1509, 'topic_id' => 6186, 'name' => 'Sustainability Maps and Reporting Layout', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 105 - Topic 6187 (Syntactic Structures)
            ['id' => 1510, 'topic_id' => 6187, 'name' => 'Future Indicators: Will vs Going To', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1511, 'topic_id' => 6187, 'name' => 'Expressions of Causation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
