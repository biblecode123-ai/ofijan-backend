<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 1, 'course_id' => 9, 'name' => 'Introducing Anthropology and its Subject Matter', 'order_index' => 1, 'description' => 'Definition, scope, sub-fields, unique features and contributions of anthropology.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'course_id' => 9, 'name' => 'Human Culture and Ties that Connect', 'order_index' => 2, 'description' => 'Concept of culture, characteristics, elements, unity, variation and culture change.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'course_id' => 9, 'name' => 'Human Diversity, Culture Areas and Contact in Ethiopia', 'order_index' => 3, 'description' => 'Human variation, race, cultural diversity and culture areas of Ethiopia.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'course_id' => 9, 'name' => 'Marginalized, Minorities and Vulnerable Groups', 'order_index' => 4, 'description' => 'Gender-based marginalization, occupational groups, age vulnerability, religious and ethnic minorities.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'course_id' => 9, 'name' => 'Identity, Inter-Ethnic Relations and Multiculturalism in Ethiopia', 'order_index' => 5, 'description' => 'Ethnicity, ethnic identity, race as social construction and theories of ethnicity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'course_id' => 9, 'name' => 'Customary and Local Governance Systems and Peace Making', 'order_index' => 6, 'description' => 'Indigenous governance, conflict resolution, legal pluralism and women in peacemaking.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'course_id' => 9, 'name' => 'Indigenous Knowledge Systems (IKS) and Practices', 'order_index' => 7, 'description' => 'Definition, significance, development, preservation and challenges of indigenous knowledge.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
