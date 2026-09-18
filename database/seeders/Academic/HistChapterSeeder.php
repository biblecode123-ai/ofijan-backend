<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 95, 'course_id' => 23, 'name' => 'Introduction', 'order_index' => 1, 'description' => 'Nature, sources, historiography, and geographical context of Ethiopian history.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 96, 'course_id' => 23, 'name' => 'Peoples and Cultures', 'order_index' => 2, 'description' => 'Human evolution, Neolithic revolution, language families, and religious movements.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 97, 'course_id' => 23, 'name' => 'Politics, Economy and Society to the 13th Century', 'order_index' => 3, 'description' => 'Evolution of states from Punt to Zagwe; political structure and Red Sea trade.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 98, 'course_id' => 23, 'name' => 'State Consolidation and Interactions (13th–16th Century)', 'order_index' => 4, 'description' => 'Solomonic dynasty, Christian expansion, trade, and 16th-century wars.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 99, 'course_id' => 23, 'name' => 'Politics, Economy and Society (16th–19th Century)', 'order_index' => 5, 'description' => 'Oromo population movement, Gondarine period, and Zemene Mesafint.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 100, 'course_id' => 23, 'name' => 'Modern State Formation and International Relations (1855–1941)', 'order_index' => 6, 'description' => 'Unification, modernization, Battle of Adwa, and Italian occupation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
