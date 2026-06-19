<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 69 (Propositional Logic and Set Theory)
            ['id' => 6088, 'topic_name' => 'Propositional Logic', 'chapter_id' => 69, 'course_id' => 18, 'description' => 'Propositions, logical connectives, truth tables, tautologies, contradictions, logical equivalences, quantifiers, and argument validity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6089, 'topic_name' => 'Set Theory', 'chapter_id' => 69, 'course_id' => 18, 'description' => 'Concept, notation, set operations, Venn diagrams, and applications.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 70 (Number Systems)
            ['id' => 6090, 'topic_name' => 'System of Real Numbers', 'chapter_id' => 70, 'course_id' => 18, 'description' => 'Subsets of real numbers; properties including order, completeness, absolute value, and inequalities.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6091, 'topic_name' => 'Complex Numbers', 'chapter_id' => 70, 'course_id' => 18, 'description' => 'Definition, algebraic operations, polar form, conjugate, and roots.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 71 (Functions)
            ['id' => 6092, 'topic_name' => 'Relations and Functions', 'chapter_id' => 71, 'course_id' => 18, 'description' => 'Relations, domain and range, definition of function, vertical line test, and functional notation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6093, 'topic_name' => 'Types of Functions', 'chapter_id' => 71, 'course_id' => 18, 'description' => 'Polynomial, rational, exponential, logarithmic, trigonometric, and inverse functions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6094, 'topic_name' => 'Operations on Functions', 'chapter_id' => 71, 'course_id' => 18, 'description' => 'Composition of functions and inverse functions with their properties.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 72 (Analytic Geometry)
            ['id' => 6095, 'topic_name' => 'Distance and Lines', 'chapter_id' => 72, 'course_id' => 18, 'description' => 'Distance formula, midpoint formula, slope, and equations of lines.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6096, 'topic_name' => 'Conic Sections', 'chapter_id' => 72, 'course_id' => 18, 'description' => 'Circle, parabola, ellipse, and hyperbola with their geometric properties.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6097, 'topic_name' => 'Rotation of Axes', 'chapter_id' => 72, 'course_id' => 18, 'description' => 'Conic identification using discriminant and elimination of xy term via coordinate rotation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
