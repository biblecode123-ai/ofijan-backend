<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 69, 'course_id' => 18, 'name' => 'Propositional Logic and Set Theory', 'order_index' => 1, 'description' => 'Propositional logic, logical connectives, truth tables, quantifiers, and set operations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 70, 'course_id' => 18, 'name' => 'Number Systems', 'order_index' => 2, 'description' => 'Real numbers, their properties, and complex numbers.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 71, 'course_id' => 18, 'name' => 'Functions', 'order_index' => 3, 'description' => 'Relations, types of functions, composition, and inverse functions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 72, 'course_id' => 18, 'name' => 'Analytic Geometry', 'order_index' => 4, 'description' => 'Distance, lines, conic sections, and rotation of axes.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
