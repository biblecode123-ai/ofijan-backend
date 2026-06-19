<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SnieSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 55 - Topic 6046 (Definition of Inclusion)
            ['id' => 1210, 'topic_id' => 6046, 'name' => 'Conceptualizing Exclusion, Integration, and Inclusion', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 55 - Topic 6047 (Principles of Inclusion)
            ['id' => 1211, 'topic_id' => 6047, 'name' => 'Rights-Based Approaches', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1212, 'topic_id' => 6047, 'name' => 'Valuing Diversity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 55 - Topic 6048 (Rationale for Inclusiveness)
            ['id' => 1213, 'topic_id' => 6048, 'name' => 'Educational Reasons', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1214, 'topic_id' => 6048, 'name' => 'Social Reasons', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1215, 'topic_id' => 6048, 'name' => 'Economic Reasons', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 55 - Topic 6049 (Features of Inclusive Environment and Barriers)
            ['id' => 1216, 'topic_id' => 6049, 'name' => 'Physical Barriers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1217, 'topic_id' => 6049, 'name' => 'Attitudinal Barriers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1218, 'topic_id' => 6049, 'name' => 'Institutional Barriers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 56 - Topic 6050 (Concept of Impairment, Disability and Handicap)
            ['id' => 1219, 'topic_id' => 6050, 'name' => 'Medical Model of Disability', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1220, 'topic_id' => 6050, 'name' => 'Social Model of Disability', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 56 - Topic 6051 (Categories of Disabilities and Vulnerabilities)
            ['id' => 1221, 'topic_id' => 6051, 'name' => 'Visual Impairment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1222, 'topic_id' => 6051, 'name' => 'Hearing Impairment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1223, 'topic_id' => 6051, 'name' => 'Intellectual Impairment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1224, 'topic_id' => 6051, 'name' => 'Orthopedic Impairment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1225, 'topic_id' => 6051, 'name' => 'Communication Disorders', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1226, 'topic_id' => 6051, 'name' => 'Learning Disabilities (Dyslexia)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 56 - Topic 6052 (Gifted and Talented Students)
            ['id' => 1227, 'topic_id' => 6052, 'name' => 'Identification of Gifted and Talented Students', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1228, 'topic_id' => 6052, 'name' => 'Unique Learning Needs of High-Potential Learners', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 57 - Topic 6053 (Procedures of Identification and Assessment)
            ['id' => 1229, 'topic_id' => 6053, 'name' => 'Screening and Diagnostic Testing', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1230, 'topic_id' => 6053, 'name' => 'Functional Assessment', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 57 - Topic 6054 (Interventions and Accommodation)
            ['id' => 1231, 'topic_id' => 6054, 'name' => 'Early Intervention Strategies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1232, 'topic_id' => 6054, 'name' => 'Environmental Adjustments', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 58 - Topic 6055 (Definition of Inclusive Culture)
            ['id' => 1233, 'topic_id' => 6055, 'name' => 'Core Values of Building an Accepting Institutional Community', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 58 - Topic 6056 (Dimensions of Inclusive Culture)
            ['id' => 1234, 'topic_id' => 6056, 'name' => 'Inclusive Policies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1235, 'topic_id' => 6056, 'name' => 'Inclusive Classroom Practices', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 59 - Topic 6057 (Inclusiveness and Sustainable Development)
            ['id' => 1236, 'topic_id' => 6057, 'name' => 'Democratic Values and Resource Equity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1237, 'topic_id' => 6057, 'name' => 'Poverty Reduction', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 59 - Topic 6058 (Social Inclusion and Coexistence)
            ['id' => 1238, 'topic_id' => 6058, 'name' => 'Conflict Mitigation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1239, 'topic_id' => 6058, 'name' => 'Community Cohesion', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1240, 'topic_id' => 6058, 'name' => 'Social Justice', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 60 - Topic 6059 (International Instruments)
            ['id' => 1241, 'topic_id' => 6059, 'name' => 'UNCRPD', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1242, 'topic_id' => 6059, 'name' => 'Salamanca Statement', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1243, 'topic_id' => 6059, 'name' => 'Sustainable Development Goals (SDGs)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 60 - Topic 6060 (National Policy Frameworks - Ethiopia)
            ['id' => 1244, 'topic_id' => 6060, 'name' => 'Constitutional Provisions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1245, 'topic_id' => 6060, 'name' => 'Education and Training Policies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1246, 'topic_id' => 6060, 'name' => 'Social Protection Strategies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 61 - Topic 6061 (Assistive Technologies)
            ['id' => 1247, 'topic_id' => 6061, 'name' => 'Screen Readers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1248, 'topic_id' => 6061, 'name' => 'Braille Devices', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1249, 'topic_id' => 6061, 'name' => 'Hearing Aids', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1250, 'topic_id' => 6061, 'name' => 'Mobility Tools', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 61 - Topic 6062 (Human and Financial Resource Management)
            ['id' => 1251, 'topic_id' => 6062, 'name' => 'Special Needs Educators', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1252, 'topic_id' => 6062, 'name' => 'Sign Language Interpreters', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1253, 'topic_id' => 6062, 'name' => 'Peer Tutors', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 62 - Topic 6063 (Stakeholder Collaboration)
            ['id' => 1254, 'topic_id' => 6063, 'name' => 'Schools, Parents, and Communities', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1255, 'topic_id' => 6063, 'name' => 'Non-Governmental Organizations (NGOs)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 62 - Topic 6064 (Co-teaching Configurations)
            ['id' => 1256, 'topic_id' => 6064, 'name' => 'Team Teaching', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1257, 'topic_id' => 6064, 'name' => 'Parallel Teaching', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1258, 'topic_id' => 6064, 'name' => 'Resource Room', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
