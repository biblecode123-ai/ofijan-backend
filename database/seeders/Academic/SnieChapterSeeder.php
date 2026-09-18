<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SnieChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 55, 'course_id' => 16, 'name' => 'Introduction to Inclusiveness', 'order_index' => 1, 'description' => 'Definition, principles, rationale, and barriers to inclusive education.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 56, 'course_id' => 16, 'name' => 'Understanding and Categorizing Diversity', 'order_index' => 2, 'description' => 'Impairment, disability, handicap models; categories of disabilities and giftedness.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 57, 'course_id' => 16, 'name' => 'Assessment and Identification of Vulnerable Groups', 'order_index' => 3, 'description' => 'Screening, diagnostic testing, functional assessment, and intervention strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 58, 'course_id' => 16, 'name' => 'Promoting Inclusive Culture', 'order_index' => 4, 'description' => 'Core values, inclusive policies, and inclusive classroom practices.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 59, 'course_id' => 16, 'name' => 'Inclusion for Peace, Democracy and Development', 'order_index' => 5, 'description' => 'Sustainable development, social inclusion, conflict mitigation and social justice.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 60, 'course_id' => 16, 'name' => 'Legal and Policy Frameworks on Inclusiveness', 'order_index' => 6, 'description' => 'International instruments and Ethiopian national policy frameworks.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 61, 'course_id' => 16, 'name' => 'Resources and Technologies for Inclusiveness', 'order_index' => 7, 'description' => 'Assistive technologies and human/financial resource management.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 62, 'course_id' => 16, 'name' => 'Collaborative Partnerships for Inclusiveness', 'order_index' => 8, 'description' => 'Stakeholder collaboration and co-teaching configurations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
