<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BioChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 11, 'course_id' => 10, 'name' => 'Introduction', 'order_index' => 1, 'description' => 'Meaning and scope of biology, origin of life, and scientific methods.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'course_id' => 10, 'name' => 'Biological Molecules', 'order_index' => 2, 'description' => 'Carbohydrates, lipids, and proteins.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'course_id' => 10, 'name' => 'Cell Biology and Membranes', 'order_index' => 3, 'description' => 'Cell structure, membrane models and transport.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'course_id' => 10, 'name' => 'Metabolism', 'order_index' => 4, 'description' => 'Cellular respiration and metabolic pathways.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 15, 'course_id' => 10, 'name' => 'Genetics and Evolution', 'order_index' => 5, 'description' => 'Principles of genetics and Mendelian inheritance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 16, 'course_id' => 10, 'name' => 'Infection and Immunity', 'order_index' => 6, 'description' => 'Infectious diseases, pathogens, and immune system.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 17, 'course_id' => 10, 'name' => 'Taxonomy and Classification', 'order_index' => 7, 'description' => 'Principles of taxonomy, hierarchical classification and binomial nomenclature.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 18, 'course_id' => 10, 'name' => 'Ecology and Conservation of Natural Resources', 'order_index' => 8, 'description' => 'Basic ecology, energy flow, nutrient cycling and conservation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 19, 'course_id' => 10, 'name' => 'Applied Biology', 'order_index' => 9, 'description' => 'Biology in agriculture and practical societal applications.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
