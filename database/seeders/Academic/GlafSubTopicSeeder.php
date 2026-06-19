<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GlafSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 50 - Topic 6026 (Conceptualizing Nationalism, Nations and States)
            ['id' => 1160, 'topic_id' => 6026, 'name' => 'Definitions and Differences Between Nation, State, and Nation-State', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1161, 'topic_id' => 6026, 'name' => 'Evolution of the Modern State System', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 50 - Topic 6027 (Understanding International Relations)
            ['id' => 1162, 'topic_id' => 6027, 'name' => 'Scope and Nature of International Relations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 50 - Topic 6028 (Nature and Evolution of International Relations)
            ['id' => 1163, 'topic_id' => 6028, 'name' => 'Historical Turning Points: Peace of Westphalia', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1164, 'topic_id' => 6028, 'name' => 'Continuity and Change in Global Politics', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 50 - Topic 6029 (Actors in International Relations)
            ['id' => 1165, 'topic_id' => 6029, 'name' => 'State Actors', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1166, 'topic_id' => 6029, 'name' => 'Non-State Actors (IGOs, NGOs, MNCs)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 50 - Topic 6030 (Levels of Analysis in International Relations)
            ['id' => 1167, 'topic_id' => 6030, 'name' => 'Individual Level', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1168, 'topic_id' => 6030, 'name' => 'Group/Bureaucratic Level', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1169, 'topic_id' => 6030, 'name' => 'State Level', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1170, 'topic_id' => 6030, 'name' => 'International/System Level', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 50 - Topic 6031 (Structure of International System)
            ['id' => 1171, 'topic_id' => 6031, 'name' => 'Unipolarity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1172, 'topic_id' => 6031, 'name' => 'Bipolarity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1173, 'topic_id' => 6031, 'name' => 'Multipolarity', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 50 - Topic 6032 (Theories of International Relations)
            ['id' => 1174, 'topic_id' => 6032, 'name' => 'Idealism/Liberalism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1175, 'topic_id' => 6032, 'name' => 'Realism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1176, 'topic_id' => 6032, 'name' => 'Structuralism/Marxism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1177, 'topic_id' => 6032, 'name' => 'Constructivism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 51 - Topic 6033 (Defining Foreign Policy)
            ['id' => 1178, 'topic_id' => 6033, 'name' => 'National Interest and Foreign Policy Objectives', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 51 - Topic 6034 (Foreign Policy Determinants)
            ['id' => 1179, 'topic_id' => 6034, 'name' => 'Internal/Domestic Factors (Geography, Economy, Culture)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1180, 'topic_id' => 6034, 'name' => 'External/International Factors', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 51 - Topic 6035 (Instruments of Foreign Policy)
            ['id' => 1181, 'topic_id' => 6035, 'name' => 'Diplomacy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1182, 'topic_id' => 6035, 'name' => 'Economic Instruments (Aid, Sanctions)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1183, 'topic_id' => 6035, 'name' => 'Military Force', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 51 - Topic 6036 (Overview of Ethiopian Foreign Policy)
            ['id' => 1184, 'topic_id' => 6036, 'name' => 'Historical Trajectories (Imperial, Derg, and EPRDF Eras)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1185, 'topic_id' => 6036, 'name' => 'Core Principles of Contemporary Ethiopian Foreign Policy', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 52 - Topic 6037 (Conceptualizing International Political Economy)
            ['id' => 1186, 'topic_id' => 6037, 'name' => 'Interaction Between Politics (State) and Economics (Market)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 52 - Topic 6038 (Theories of International Political Economy)
            ['id' => 1187, 'topic_id' => 6038, 'name' => 'Mercantilism/Nationalism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1188, 'topic_id' => 6038, 'name' => 'Liberalism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1189, 'topic_id' => 6038, 'name' => 'Marxism/Structuralism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 52 - Topic 6039 (International Development and Global Governance)
            ['id' => 1190, 'topic_id' => 6039, 'name' => 'Post-WWII Institutions (IMF, World Bank, WTO)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1191, 'topic_id' => 6039, 'name' => 'North-South Relations and Global Inequality', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 53 - Topic 6040 (Defining Globalization)
            ['id' => 1192, 'topic_id' => 6040, 'name' => 'Economic Globalization', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1193, 'topic_id' => 6040, 'name' => 'Political Globalization', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1194, 'topic_id' => 6040, 'name' => 'Cultural Globalization', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 53 - Topic 6041 (Pros and Cons of Globalization)
            ['id' => 1195, 'topic_id' => 6041, 'name' => 'Opportunities (Technology, Trade)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1196, 'topic_id' => 6041, 'name' => 'Challenges (Sovereignty Loss, Cultural Erosion)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 53 - Topic 6042 (Regionalism and Economic Integration)
            ['id' => 1197, 'topic_id' => 6042, 'name' => 'Levels of Integration (Free Trade Area, Customs Union, Common Market, Economic Union)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1198, 'topic_id' => 6042, 'name' => 'Major Regional Blocs (African Union, EU, COMESA)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 54 - Topic 6043 (Global Security Issues)
            ['id' => 1199, 'topic_id' => 6043, 'name' => 'Traditional vs Non-Traditional Security Threats', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1200, 'topic_id' => 6043, 'name' => 'Terrorism', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1201, 'topic_id' => 6043, 'name' => 'Transnational Organized Crime', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1202, 'topic_id' => 6043, 'name' => 'Nuclear Proliferation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 54 - Topic 6044 (Global Environmental and Health Issues)
            ['id' => 1203, 'topic_id' => 6044, 'name' => 'Climate Change', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1204, 'topic_id' => 6044, 'name' => 'Global Warming', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1205, 'topic_id' => 6044, 'name' => 'Environmental Degradation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1206, 'topic_id' => 6044, 'name' => 'Pandemics and Health Security', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 54 - Topic 6045 (Human Rights and Migration)
            ['id' => 1207, 'topic_id' => 6045, 'name' => 'International Human Rights Frameworks', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1208, 'topic_id' => 6045, 'name' => 'Migration Drivers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1209, 'topic_id' => 6045, 'name' => 'Refugee Crises', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
