<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Math2TopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 73 (Propositional Logic and Set Theory)
            ['id' => 6098, 'topic_name' => 'Propositional Logic', 'chapter_id' => 73, 'course_id' => 19, 'description' => 'Propositions, logical connectives, truth tables, tautologies, and contradictions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6099, 'topic_name' => 'Open Propositions and Quantifiers', 'chapter_id' => 73, 'course_id' => 19, 'description' => 'Universal and existential quantifiers; translating sentences into predicate logic.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6100, 'topic_name' => 'Arguments and Validity', 'chapter_id' => 73, 'course_id' => 19, 'description' => 'Premise and conclusion structures, rules of inference, and validity proofs.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6101, 'topic_name' => 'Set Theory', 'chapter_id' => 73, 'course_id' => 19, 'description' => 'Concept, subsets, equality, power sets, set operations, Venn diagrams, and applications.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 74 (Functions)
            ['id' => 6102, 'topic_name' => 'Real Number System', 'chapter_id' => 74, 'course_id' => 19, 'description' => 'Number sets, properties of real numbers, and intervals.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6103, 'topic_name' => 'Equations and Inequalities', 'chapter_id' => 74, 'course_id' => 19, 'description' => 'Linear and quadratic equations and inequalities.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6104, 'topic_name' => 'Relations and Functions', 'chapter_id' => 74, 'course_id' => 19, 'description' => 'Ordered pairs, coordinate system, domain, and range.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6105, 'topic_name' => 'Real-Valued Functions and Properties', 'chapter_id' => 74, 'course_id' => 19, 'description' => 'Linear, quadratic, polynomial, rational, absolute value, composite, and inverse functions.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 75 (Matrices and Determinants)
            ['id' => 6106, 'topic_name' => 'Introduction to Matrices', 'chapter_id' => 75, 'course_id' => 19, 'description' => 'Definition, dimension/order, and types of matrices.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6107, 'topic_name' => 'Operations on Matrices', 'chapter_id' => 75, 'course_id' => 19, 'description' => 'Addition, subtraction, scalar multiplication, and matrix multiplication properties.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6108, 'topic_name' => 'Determinants and Inverses', 'chapter_id' => 75, 'course_id' => 19, 'description' => 'Determinants for 2×2 and 3×3 matrices; inverse using adjugate method.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6109, 'topic_name' => 'Systems of Linear Equations', 'chapter_id' => 75, 'course_id' => 19, 'description' => 'Gaussian elimination and Cramer\'s Rule for solving linear systems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 76 (Introduction to Calculus)
            ['id' => 6110, 'topic_name' => 'Limits and Continuity', 'chapter_id' => 76, 'course_id' => 19, 'description' => 'Intuitive definition, limits at infinity, one-sided limits, and continuity.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6111, 'topic_name' => 'Derivatives', 'chapter_id' => 76, 'course_id' => 19, 'description' => 'Definition, tangent lines, and rules of differentiation.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6112, 'topic_name' => 'Applications of Derivatives', 'chapter_id' => 76, 'course_id' => 19, 'description' => 'Marginal analysis, maxima and minima, and optimization problems.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6113, 'topic_name' => 'Integrals', 'chapter_id' => 76, 'course_id' => 19, 'description' => 'Indefinite integrals, integration rules, definite integrals, and area under a curve.', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'topics'.");
    }
}
