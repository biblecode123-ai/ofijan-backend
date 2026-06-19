<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SnieTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 55 (Introduction to Inclusiveness)
            ['id' => 6046, 'topic_name' => 'Definition of Inclusion, Inclusiveness and Inclusive Education', 'chapter_id' => 55, 'course_id' => 16, 'description' => 'Conceptualizing exclusion, integration, and inclusion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6047, 'topic_name' => 'Principles of Inclusion', 'chapter_id' => 55, 'course_id' => 16, 'description' => 'Rights-based approaches and valuing diversity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6048, 'topic_name' => 'Rationale for Inclusiveness', 'chapter_id' => 55, 'course_id' => 16, 'description' => 'Educational, social, and economic reasons for inclusiveness.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6049, 'topic_name' => 'Features of Inclusive Environment and Barriers', 'chapter_id' => 55, 'course_id' => 16, 'description' => 'Physical, attitudinal, and institutional barriers to inclusion.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 56 (Understanding and Categorizing Diversity)
            ['id' => 6050, 'topic_name' => 'Concept of Impairment, Disability and Handicap', 'chapter_id' => 56, 'course_id' => 16, 'description' => 'Medical vs social models of disability.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6051, 'topic_name' => 'Categories of Disabilities and Vulnerabilities', 'chapter_id' => 56, 'course_id' => 16, 'description' => 'Visual, hearing, intellectual, orthopedic impairments; communication disorders; learning disabilities.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6052, 'topic_name' => 'Gifted and Talented Students', 'chapter_id' => 56, 'course_id' => 16, 'description' => 'Identification and unique learning needs of high-potential learners.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 57 (Assessment and Identification)
            ['id' => 6053, 'topic_name' => 'Procedures of Identification and Assessment', 'chapter_id' => 57, 'course_id' => 16, 'description' => 'Screening, diagnostic testing, and functional assessment.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6054, 'topic_name' => 'Interventions and Accommodation', 'chapter_id' => 57, 'course_id' => 16, 'description' => 'Early intervention strategies and environmental adjustments.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 58 (Promoting Inclusive Culture)
            ['id' => 6055, 'topic_name' => 'Definition of Inclusive Culture', 'chapter_id' => 58, 'course_id' => 16, 'description' => 'Core values of building an accepting institutional community.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6056, 'topic_name' => 'Dimensions of Inclusive Culture', 'chapter_id' => 58, 'course_id' => 16, 'description' => 'Inclusive policies and inclusive classroom practices.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 59 (Inclusion for Peace, Democracy and Development)
            ['id' => 6057, 'topic_name' => 'Inclusiveness and Sustainable Development', 'chapter_id' => 59, 'course_id' => 16, 'description' => 'Democratic values, resource equity, and poverty reduction.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6058, 'topic_name' => 'Social Inclusion and Coexistence', 'chapter_id' => 59, 'course_id' => 16, 'description' => 'Conflict mitigation, community cohesion, and social justice.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 60 (Legal and Policy Frameworks)
            ['id' => 6059, 'topic_name' => 'International Instruments', 'chapter_id' => 60, 'course_id' => 16, 'description' => 'UNCRPD, Salamanca Statement, and Sustainable Development Goals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6060, 'topic_name' => 'National Policy Frameworks (Ethiopia)', 'chapter_id' => 60, 'course_id' => 16, 'description' => 'Constitutional provisions, education and training policies, and social protection strategies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 61 (Resources and Technologies)
            ['id' => 6061, 'topic_name' => 'Assistive Technologies', 'chapter_id' => 61, 'course_id' => 16, 'description' => 'Screen readers, Braille devices, hearing aids, and mobility tools.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6062, 'topic_name' => 'Human and Financial Resource Management', 'chapter_id' => 61, 'course_id' => 16, 'description' => 'Special needs educators, sign language interpreters, and peer tutors.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 62 (Collaborative Partnerships)
            ['id' => 6063, 'topic_name' => 'Stakeholder Collaboration', 'chapter_id' => 62, 'course_id' => 16, 'description' => 'Schools, parents, communities, and NGOs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6064, 'topic_name' => 'Co-teaching Configurations', 'chapter_id' => 62, 'course_id' => 16, 'description' => 'Team teaching, parallel teaching, and resource room.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
