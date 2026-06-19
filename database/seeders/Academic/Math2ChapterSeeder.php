<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Math2ChapterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 73, 'course_id' => 19, 'name' => 'Propositional Logic and Set Theory', 'order_index' => 1, 'description' => 'Propositions, quantifiers, argument validity, and set operations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 74, 'course_id' => 19, 'name' => 'Functions', 'order_index' => 2, 'description' => 'Real numbers, equations, relations, and real-valued functions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 75, 'course_id' => 19, 'name' => 'Matrices and Determinants', 'order_index' => 3, 'description' => 'Matrix operations, determinants, inverses, and systems of linear equations.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 76, 'course_id' => 19, 'name' => 'Introduction to Calculus', 'order_index' => 4, 'description' => 'Limits, continuity, derivatives, integrals, and their applications.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('chapters')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'chapters'.");
    }
}
