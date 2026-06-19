<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 95 - Topic 6161 (Nature and Uses of History)
            ['id' => 1461, 'topic_id' => 6161, 'name' => 'Defining History as a Discipline', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1462, 'topic_id' => 6161, 'name' => 'Political, Social, and Psychological Uses of History', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 95 - Topic 6162 (Sources and Methods)
            ['id' => 1463, 'topic_id' => 6162, 'name' => 'Primary vs Secondary Sources', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1464, 'topic_id' => 6162, 'name' => 'Oral Traditions, Archaeology, and Written Records', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 95 - Topic 6163 (Historiography)
            ['id' => 1465, 'topic_id' => 6163, 'name' => 'From Chronicles to Modern Academic History', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 95 - Topic 6164 (Geographical Context)
            ['id' => 1466, 'topic_id' => 6164, 'name' => 'Environmental, Climatic, and Topographical Influences on Settlement', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 96 - Topic 6165 (Human Evolution and Stone Age)
            ['id' => 1467, 'topic_id' => 6165, 'name' => 'Horn of Africa as Cradle of Humanity and Fossil Records', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1468, 'topic_id' => 6165, 'name' => 'Stone Age Tools (Acheulean, Oldowan)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 96 - Topic 6166 (Neolithic Revolution)
            ['id' => 1469, 'topic_id' => 6166, 'name' => 'Domestication of Plants and Animals in the Region', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 96 - Topic 6167 (Language Families)
            ['id' => 1470, 'topic_id' => 6167, 'name' => 'Afroasiatic (Cushitic, Semitic, Omotic)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1471, 'topic_id' => 6167, 'name' => 'Nilo-Saharan Distributions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 96 - Topic 6168 (Religion)
            ['id' => 1472, 'topic_id' => 6168, 'name' => 'Indigenous Beliefs', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1473, 'topic_id' => 6168, 'name' => 'Introduction and Spread of Judaism, Christianity, and Islam', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 97 - Topic 6169 (Evolution of States)
            ['id' => 1474, 'topic_id' => 6169, 'name' => 'Punt, Damat, and Aksum', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1475, 'topic_id' => 6169, 'name' => 'Zagwe Dynasty and Lalibela Period', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 97 - Topic 6170 (Political Structure)
            ['id' => 1476, 'topic_id' => 6170, 'name' => 'Administrative Systems and External Relations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1477, 'topic_id' => 6170, 'name' => 'Red Sea Trade Routes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 98 - Topic 6171 (Solomonic Dynasty)
            ['id' => 1478, 'topic_id' => 6171, 'name' => 'Restoration and Christian Expansion', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1479, 'topic_id' => 6171, 'name' => 'Relations with Ifat and Adal Sultanates', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 98 - Topic 6172 (Trade and Conflict)
            ['id' => 1480, 'topic_id' => 6172, 'name' => 'Control of Trade Routes', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1481, 'topic_id' => 6172, 'name' => '16th-Century Wars: Ahmed Gragn Campaigns', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 99 - Topic 6173 (Oromo Population Movement)
            ['id' => 1482, 'topic_id' => 6173, 'name' => 'Causes, Processes, and Socio-Political Integration', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1483, 'topic_id' => 6173, 'name' => 'Gadaa System Influence', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 99 - Topic 6174 (Gondarine Period)
            ['id' => 1484, 'topic_id' => 6174, 'name' => 'Gondar Consolidation and Architecture', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1485, 'topic_id' => 6174, 'name' => 'Zemene Mesafint: Fragmentation and Regional Warlords', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 100 - Topic 6175 (Unification and Modernization)
            ['id' => 1486, 'topic_id' => 6175, 'name' => 'Tewodros II, Yohannes IV, and Menelik II', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1487, 'topic_id' => 6175, 'name' => 'Empress Taytu Policies', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 100 - Topic 6176 (Resisting Imperialism)
            ['id' => 1488, 'topic_id' => 6176, 'name' => 'Battle of Adwa (1896)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1489, 'topic_id' => 6176, 'name' => 'Global Anti-Colonial Significance', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 100 - Topic 6177 (Italian Occupation)
            ['id' => 1490, 'topic_id' => 6177, 'name' => 'Invasion and Resistance Movements', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1491, 'topic_id' => 6177, 'name' => 'Liberation Period', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
