<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 95 (Introduction)
            ['id' => 6161, 'topic_name' => 'Nature and Uses of History', 'chapter_id' => 95, 'course_id' => 23, 'description' => 'Defining history as a discipline; political, social, and psychological uses of history.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6162, 'topic_name' => 'Sources and Methods of Historical Study', 'chapter_id' => 95, 'course_id' => 23, 'description' => 'Primary vs secondary sources; oral traditions; archaeology; written records.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6163, 'topic_name' => 'Historiography of Ethiopia and the Horn', 'chapter_id' => 95, 'course_id' => 23, 'description' => 'Evolution of historical writing from chronicles to modern academic history.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6164, 'topic_name' => 'Geographical Context', 'chapter_id' => 95, 'course_id' => 23, 'description' => 'Environmental, climatic, and topographical influences on human settlement.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 96 (Peoples and Cultures)
            ['id' => 6165, 'topic_name' => 'Human Evolution and Stone Age', 'chapter_id' => 96, 'course_id' => 23, 'description' => 'Horn of Africa as cradle of humanity; fossil records; Acheulean and Oldowan tools.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6166, 'topic_name' => 'Neolithic Revolution', 'chapter_id' => 96, 'course_id' => 23, 'description' => 'Domestication of plants and animals in the region.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6167, 'topic_name' => 'Language Families and Peoples', 'chapter_id' => 96, 'course_id' => 23, 'description' => 'Afroasiatic (Cushitic, Semitic, Omotic) and Nilo-Saharan distributions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6168, 'topic_name' => 'Religion and Religious Movements', 'chapter_id' => 96, 'course_id' => 23, 'description' => 'Indigenous beliefs; introduction and spread of Judaism, Christianity, and Islam.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 97 (Politics, Economy and Society to 13th C)
            ['id' => 6169, 'topic_name' => 'Evolution of States', 'chapter_id' => 97, 'course_id' => 23, 'description' => 'Punt, Damat, Aksum, Zagwe, and Lalibela periods.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6170, 'topic_name' => 'Political Structure and Sovereignty', 'chapter_id' => 97, 'course_id' => 23, 'description' => 'Administrative systems; external relations; Red Sea trade routes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 98 (State Consolidation 13th-16th C)
            ['id' => 6171, 'topic_name' => 'Solomonic Dynasty', 'chapter_id' => 98, 'course_id' => 23, 'description' => 'Restoration; Christian expansion; relations with Ifat and Adal Sultanates.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6172, 'topic_name' => 'Trade and Conflict', 'chapter_id' => 98, 'course_id' => 23, 'description' => 'Control of trade routes; 16th-century wars including Ahmed Gragn campaigns.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 99 (Politics, Economy and Society 16th-19th C)
            ['id' => 6173, 'topic_name' => 'Oromo Population Movement', 'chapter_id' => 99, 'course_id' => 23, 'description' => 'Causes, processes, socio-political integration; Gadaa system influence.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6174, 'topic_name' => 'Gondarine Period and Zemene Mesafint', 'chapter_id' => 99, 'course_id' => 23, 'description' => 'Gondar consolidation; architecture; era of fragmentation and regional warlords.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 100 (Modern State Formation 1855-1941)
            ['id' => 6175, 'topic_name' => 'Unification and Modernization', 'chapter_id' => 100, 'course_id' => 23, 'description' => 'Tewodros II, Yohannes IV, Menelik II, and Empress Taytu policies.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6176, 'topic_name' => 'Resisting Imperialism', 'chapter_id' => 100, 'course_id' => 23, 'description' => 'Battle of Adwa (1896) and its global anti-colonial significance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6177, 'topic_name' => 'Italian Occupation (1936–1941)', 'chapter_id' => 100, 'course_id' => 23, 'description' => 'Invasion, resistance movements, and liberation period.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
