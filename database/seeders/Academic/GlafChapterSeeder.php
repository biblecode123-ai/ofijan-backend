<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GlafChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 50, 'course_id' => 15, 'name' => 'Understanding International Relations', 'order_index' => 1, 'description' => 'Conceptual foundations of nationalism, states, IR theories, actors, and levels of analysis.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 51, 'course_id' => 15, 'name' => 'Understanding Foreign Policy and Diplomacy', 'order_index' => 2, 'description' => 'Foreign policy determinants, instruments, and Ethiopian foreign policy overview.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 52, 'course_id' => 15, 'name' => 'International Political Economy (IPE)', 'order_index' => 3, 'description' => 'Interaction of politics and economics, IPE theories, and global governance.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 53, 'course_id' => 15, 'name' => 'Globalization and Regionalism', 'order_index' => 4, 'description' => 'Dimensions of globalization, regional integration, and major blocs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 54, 'course_id' => 15, 'name' => 'Major Global Issues', 'order_index' => 5, 'description' => 'Security, environmental, health, human rights, and migration challenges.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
