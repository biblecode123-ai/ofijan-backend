<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GlafTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 50 (Understanding International Relations)
            ['id' => 6026, 'topic_name' => 'Conceptualizing Nationalism, Nations and States', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'Definitions and differences between nation, state, and nation-state; evolution of the modern state system.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6027, 'topic_name' => 'Understanding International Relations', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'Scope and nature of international relations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6028, 'topic_name' => 'Nature and Evolution of International Relations', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'Historical turning points such as the Peace of Westphalia; continuity and change in global politics.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6029, 'topic_name' => 'Actors in International Relations', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'State actors and non-state actors (IGOs, NGOs, MNCs).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6030, 'topic_name' => 'Levels of Analysis in International Relations', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'Individual, group/bureaucratic, state, and international/system levels.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6031, 'topic_name' => 'Structure of International System', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'Unipolarity, bipolarity, and multipolarity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6032, 'topic_name' => 'Theories of International Relations', 'chapter_id' => 50, 'course_id' => 15, 'description' => 'Idealism/Liberalism, Realism, Structuralism/Marxism, and Constructivism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 51 (Understanding Foreign Policy and Diplomacy)
            ['id' => 6033, 'topic_name' => 'Defining Foreign Policy', 'chapter_id' => 51, 'course_id' => 15, 'description' => 'National interest and foreign policy objectives.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6034, 'topic_name' => 'Foreign Policy Determinants', 'chapter_id' => 51, 'course_id' => 15, 'description' => 'Internal/domestic factors and external/international factors.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6035, 'topic_name' => 'Instruments of Foreign Policy', 'chapter_id' => 51, 'course_id' => 15, 'description' => 'Diplomacy, economic instruments (aid, sanctions), and military force.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6036, 'topic_name' => 'Overview of Ethiopian Foreign Policy', 'chapter_id' => 51, 'course_id' => 15, 'description' => 'Historical trajectories (Imperial, Derg, and EPRDF eras); core principles of contemporary Ethiopian foreign policy.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 52 (International Political Economy)
            ['id' => 6037, 'topic_name' => 'Conceptualizing International Political Economy', 'chapter_id' => 52, 'course_id' => 15, 'description' => 'Interaction between politics (state) and economics (market).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6038, 'topic_name' => 'Theories of International Political Economy', 'chapter_id' => 52, 'course_id' => 15, 'description' => 'Mercantilism/Nationalism, Liberalism, and Marxism/Structuralism.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6039, 'topic_name' => 'International Development and Global Governance', 'chapter_id' => 52, 'course_id' => 15, 'description' => 'Post-WWII institutions (IMF, World Bank, WTO); North-South relations and global inequality.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 53 (Globalization and Regionalism)
            ['id' => 6040, 'topic_name' => 'Defining Globalization', 'chapter_id' => 53, 'course_id' => 15, 'description' => 'Economic, political, and cultural dimensions of globalization.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6041, 'topic_name' => 'Pros and Cons of Globalization', 'chapter_id' => 53, 'course_id' => 15, 'description' => 'Opportunities (technology, trade) and challenges (sovereignty loss, cultural erosion).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6042, 'topic_name' => 'Regionalism and Economic Integration', 'chapter_id' => 53, 'course_id' => 15, 'description' => 'Levels of integration and major regional blocs (African Union, EU, COMESA).', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 54 (Major Global Issues)
            ['id' => 6043, 'topic_name' => 'Global Security Issues', 'chapter_id' => 54, 'course_id' => 15, 'description' => 'Traditional vs non-traditional security threats; terrorism; transnational organized crime; nuclear proliferation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6044, 'topic_name' => 'Global Environmental and Health Issues', 'chapter_id' => 54, 'course_id' => 15, 'description' => 'Climate change, global warming, environmental degradation, pandemics, and health security.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6045, 'topic_name' => 'Human Rights and Migration', 'chapter_id' => 54, 'course_id' => 15, 'description' => 'International human rights frameworks; migration drivers; refugee crises.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
