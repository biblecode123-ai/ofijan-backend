<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnthSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Under topic 1001 (Definition, Scope and Subject Matter of Anthropology)
            ['id' => 101, 'topic_id' => 1001, 'name' => 'Concepts in Anthropology', 'description' => 'Basic anthropological concepts and terminology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 102, 'topic_id' => 1001, 'name' => 'Historical Development of Anthropology', 'description' => 'Evolution of anthropology as a discipline.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 103, 'topic_id' => 1001, 'name' => 'Scope and Subject Matter of Anthropology', 'description' => 'Breadth and focus areas of anthropological study.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Under topic 1002 (Sub-fields of Anthropology)
            ['id' => 104, 'topic_id' => 1002, 'name' => 'Physical/Biological Anthropology', 'description' => 'Study of human biological evolution and variation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 105, 'topic_id' => 1002, 'name' => 'Archaeological Anthropology', 'description' => 'Study of past human societies through material remains.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 106, 'topic_id' => 1002, 'name' => 'Linguistic Anthropology', 'description' => 'Study of language and its role in human societies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 107, 'topic_id' => 1002, 'name' => 'Socio-Cultural Anthropology', 'description' => 'Study of contemporary human cultures and societies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Under topic 1022 (Gender-Based Marginalization)
            ['id' => 108, 'topic_id' => 1022, 'name' => 'Female Genital Mutilation (FGM)', 'description' => 'Anthropological perspective on FGM as gender-based marginalization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Under topic 1031 (Theories of Ethnicity)
            ['id' => 109, 'topic_id' => 1031, 'name' => 'Primordialism, Instrumentalism and Social Constructivism', 'description' => 'Major theoretical perspectives on ethnicity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 110, 'topic_id' => 1031, 'name' => 'Instrumentalist (Situational) Theory of Ethnicity', 'description' => 'Ethnicity as a tool for pursuing group interests.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
