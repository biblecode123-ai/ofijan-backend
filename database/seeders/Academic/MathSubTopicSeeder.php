<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathSubTopicSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Chapter 69 - Topic 6088 (Propositional Logic)
            ['id' => 1310, 'topic_id' => 6088, 'name' => 'Propositions and Logical Connectives', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1311, 'topic_id' => 6088, 'name' => 'Truth Tables, Tautologies, and Contradictions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1312, 'topic_id' => 6088, 'name' => 'Logical Equivalences and Open Statements', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1313, 'topic_id' => 6088, 'name' => 'Quantifiers (Universal and Existential)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1314, 'topic_id' => 6088, 'name' => 'Argument Validity Checks', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 69 - Topic 6089 (Set Theory)
            ['id' => 1315, 'topic_id' => 6089, 'name' => 'Concept, Description, and Notation of Sets', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1316, 'topic_id' => 6089, 'name' => 'Set Operations (Union, Intersection, Complement, Symmetric Difference)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1317, 'topic_id' => 6089, 'name' => 'Venn Diagrams and Applications', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 70 - Topic 6090 (System of Real Numbers)
            ['id' => 1318, 'topic_id' => 6090, 'name' => 'Subsets of Real Numbers (Natural, Integers, Rational, Irrational)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1319, 'topic_id' => 6090, 'name' => 'Properties: Order, Completeness, Absolute Value, Inequalities', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 70 - Topic 6091 (Complex Numbers)
            ['id' => 1320, 'topic_id' => 6091, 'name' => 'Definition and Algebraic Operations', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1321, 'topic_id' => 6091, 'name' => 'Polar Form and Conjugate', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1322, 'topic_id' => 6091, 'name' => 'Roots of Complex Numbers', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 71 - Topic 6092 (Relations and Functions)
            ['id' => 1323, 'topic_id' => 6092, 'name' => 'Relations, Domain, and Range', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1324, 'topic_id' => 6092, 'name' => 'Definition of Function, Vertical Line Test, and Functional Notation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 71 - Topic 6093 (Types of Functions)
            ['id' => 1325, 'topic_id' => 6093, 'name' => 'Polynomial and Rational Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1326, 'topic_id' => 6093, 'name' => 'Exponential and Logarithmic Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1327, 'topic_id' => 6093, 'name' => 'Trigonometric Functions and Inverse Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 71 - Topic 6094 (Operations on Functions)
            ['id' => 1328, 'topic_id' => 6094, 'name' => 'Composition of Functions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1329, 'topic_id' => 6094, 'name' => 'Inverse Functions and Their Properties', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 72 - Topic 6095 (Distance and Lines)
            ['id' => 1330, 'topic_id' => 6095, 'name' => 'Distance Formula and Midpoint Formula', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1331, 'topic_id' => 6095, 'name' => 'Slope and Equations of Lines', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 72 - Topic 6096 (Conic Sections)
            ['id' => 1332, 'topic_id' => 6096, 'name' => 'Circle and Parabola', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1333, 'topic_id' => 6096, 'name' => 'Ellipse', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1334, 'topic_id' => 6096, 'name' => 'Hyperbola', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Chapter 72 - Topic 6097 (Rotation of Axes)
            ['id' => 1335, 'topic_id' => 6097, 'name' => 'Conic Identification Using Discriminant (B² - 4AC)', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 1336, 'topic_id' => 6097, 'name' => 'Elimination of xy Term via Coordinate Rotation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('sub_topics')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'sub_topics'.");
    }
}
