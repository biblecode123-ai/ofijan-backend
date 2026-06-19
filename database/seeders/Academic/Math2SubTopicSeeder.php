<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Math2SubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 73 - Topic 6098 (Propositional Logic)
            ['id' => 1337, 'topic_id' => 6098, 'name' => 'Propositions and Logical Connectives', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1338, 'topic_id' => 6098, 'name' => 'Truth Tables and Compound Propositions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1339, 'topic_id' => 6098, 'name' => 'Tautology and Contradiction', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 73 - Topic 6099 (Open Propositions and Quantifiers)
            ['id' => 1340, 'topic_id' => 6099, 'name' => 'Universal and Existential Quantifiers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1341, 'topic_id' => 6099, 'name' => 'Translating Sentences into Predicate Logic', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 73 - Topic 6100 (Arguments and Validity)
            ['id' => 1342, 'topic_id' => 6100, 'name' => 'Premise and Conclusion Structures', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1343, 'topic_id' => 6100, 'name' => 'Rules of Inference', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1344, 'topic_id' => 6100, 'name' => 'Validity Proofs', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 73 - Topic 6101 (Set Theory)
            ['id' => 1345, 'topic_id' => 6101, 'name' => 'Concept and Description of Sets', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1346, 'topic_id' => 6101, 'name' => 'Subsets, Equality, and Power Sets', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1347, 'topic_id' => 6101, 'name' => 'Set Operations, Venn Diagrams, and Applications', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 74 - Topic 6102 (Real Number System)
            ['id' => 1348, 'topic_id' => 6102, 'name' => 'Number Sets and Properties of Real Numbers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1349, 'topic_id' => 6102, 'name' => 'Intervals', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 74 - Topic 6103 (Equations and Inequalities)
            ['id' => 1350, 'topic_id' => 6103, 'name' => 'Linear Equations and Inequalities', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1351, 'topic_id' => 6103, 'name' => 'Quadratic Equations and Inequalities', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 74 - Topic 6104 (Relations and Functions)
            ['id' => 1352, 'topic_id' => 6104, 'name' => 'Ordered Pairs and Coordinate System', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1353, 'topic_id' => 6104, 'name' => 'Domain and Range', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 74 - Topic 6105 (Real-Valued Functions and Properties)
            ['id' => 1354, 'topic_id' => 6105, 'name' => 'Linear, Quadratic, and Polynomial Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1355, 'topic_id' => 6105, 'name' => 'Rational and Absolute Value Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1356, 'topic_id' => 6105, 'name' => 'Composite and Inverse Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 75 - Topic 6106 (Introduction to Matrices)
            ['id' => 1357, 'topic_id' => 6106, 'name' => 'Definition, Dimension, and Types of Matrices', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 75 - Topic 6107 (Operations on Matrices)
            ['id' => 1358, 'topic_id' => 6107, 'name' => 'Addition, Subtraction, and Scalar Multiplication', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1359, 'topic_id' => 6107, 'name' => 'Matrix Multiplication Properties', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 75 - Topic 6108 (Determinants and Inverses)
            ['id' => 1360, 'topic_id' => 6108, 'name' => 'Determinants of 2×2 and 3×3 Matrices', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1361, 'topic_id' => 6108, 'name' => 'Inverse Matrix Using Adjugate Method', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 75 - Topic 6109 (Systems of Linear Equations)
            ['id' => 1362, 'topic_id' => 6109, 'name' => 'Gaussian Elimination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1363, 'topic_id' => 6109, 'name' => "Cramer's Rule for Solving Linear Systems", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 76 - Topic 6110 (Limits and Continuity)
            ['id' => 1364, 'topic_id' => 6110, 'name' => 'Intuitive Definition of Limits', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1365, 'topic_id' => 6110, 'name' => 'Limits at Infinity and One-Sided Limits', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1366, 'topic_id' => 6110, 'name' => 'Continuity at a Point and Interval', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 76 - Topic 6111 (Derivatives)
            ['id' => 1367, 'topic_id' => 6111, 'name' => 'Definition of Derivative and Tangent Lines', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1368, 'topic_id' => 6111, 'name' => 'Rules of Differentiation (Power, Product, Quotient, Chain Rule)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 76 - Topic 6112 (Applications of Derivatives)
            ['id' => 1369, 'topic_id' => 6112, 'name' => 'Marginal Analysis (Cost, Revenue)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1370, 'topic_id' => 6112, 'name' => 'Maxima, Minima, and Optimization Problems', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 76 - Topic 6113 (Integrals)
            ['id' => 1371, 'topic_id' => 6113, 'name' => 'Indefinite Integrals and Integration Rules', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1372, 'topic_id' => 6113, 'name' => 'Definite Integrals and Area Under a Curve', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
