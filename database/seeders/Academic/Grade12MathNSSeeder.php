<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12MathNSSeeder extends Seeder
{
    use SharedMathUnits;

    public function run(): void
    {
        $this->command->info('Seeding Grade 12 Mathematics (Natural Science) curriculum...');

        $course = DB::table('courses')->where('code', 'G12-NS-MATH')->first();
        if (!$course) {
            $this->command->error('Math NS course (G12-NS-MATH) not found. Run PrimaryLevelSeeder first.');
            return;
        }
        $this->command->info("Found course: {$course->name} (id: {$course->id})");

        $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
        if ($existingChapters->isNotEmpty()) {
            $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
            if ($existingTopics->isNotEmpty()) {
                DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
            }
            DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
            $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters and topics");
        }

        $units = array_merge($this->getSharedUnits1to5(), $this->getNSOnlyUnits());
        $totalTopics = 0;
        $totalSubtopics = 0;

        foreach ($units as $unitIndex => $unit) {
            $chapterId = DB::table('chapters')->insertGetId([
                'course_id'   => $course->id,
                'title'       => $unit['title'],
                'name'        => $unit['title'],
                'description' => $unit['description'],
                'sort_order'  => $unitIndex + 1,
                'order_index' => $unitIndex + 1,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
            $this->command->info("  Chapter " . ($unitIndex + 1) . ": {$unit['title']} (id: {$chapterId})");

            foreach ($unit['topics'] as $topicData) {
                $topicId = DB::table('topics')->insertGetId([
                    'chapter_id'   => $chapterId,
                    'topic_name'   => $topicData['name'],
                    'description'  => $topicData['description'],
                    'is_active'    => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                $totalTopics++;

                if (!empty($topicData['subtopics'])) {
                    foreach ($topicData['subtopics'] as $subIndex => $subtopic) {
                        DB::table('sub_topics')->insertGetId([
                            'topic_id'    => $topicId,
                            'title'       => $subtopic['name'],
                            'name'        => $subtopic['name'],
                            'content'     => $subtopic['content'],
                            'sort_order'  => $subIndex + 1,
                            'is_active'   => true,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                        $totalSubtopics++;
                    }
                    $this->command->info("    Topic: {$topicData['name']} (" . count($topicData['subtopics']) . " subtopics)");
                } else {
                    $this->command->info("    Topic: {$topicData['name']}");
                }
            }
        }

        $this->command->info("Grade 12 Math (NS) seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
    }

    private function getNSOnlyUnits(): array
    {
        return [
            [
                'title' => 'Unit 6: Three-Dimensional Geometry and Vectors in Space',
                'description' => 'Coordinate systems, distance, spheres, and vector operations in 3D space.',
                'topics' => [
                    [
                        'name' => '6.1 Coordinate Axes and Coordinate Planes in Space',
                        'description' => 'The 3D coordinate system.',
                        'subtopics' => [
                            ['name' => '6.1.1 The Right-Handed Coordinate System', 'content' => 'Convention for orienting x, y, and z axes using the right-hand rule in three-dimensional Cartesian space.'],
                            ['name' => '6.1.2 Octants and Planar Boundaries', 'content' => 'The eight octants of 3D space and the coordinate planes (xy, yz, xz) that bound them.'],
                        ],
                    ],
                    [
                        'name' => '6.2 Coordinates of a Point in Space',
                        'description' => 'Representing points in three dimensions.',
                        'subtopics' => [
                            ['name' => 'Ordered Triples (x, y, z)', 'content' => 'Representing a point in 3D space using its x, y, and z coordinates relative to the origin.'],
                        ],
                    ],
                    [
                        'name' => '6.3 Distance Between Two Points in Space',
                        'description' => 'Measuring distance in 3D.',
                        'subtopics' => [
                            ['name' => '6.3.1 Derivation of the 3D Distance Formula', 'content' => 'd = √((x₂-x₁)² + (y₂-y₁)² + (z₂-z₁)²) derived by applying Pythagorean theorem twice.'],
                        ],
                    ],
                    [
                        'name' => '6.4 Mid-Point of a Line Segment in Space',
                        'description' => 'Finding the midpoint in 3D.',
                        'subtopics' => [
                            ['name' => '3D Midpoint Formula', 'content' => 'M = ((x₁+x₂)/2, (y₁+y₂)/2, (z₁+z₂)/2) as the average of corresponding coordinates.'],
                        ],
                    ],
                    [
                        'name' => '6.5 Equation of a Sphere',
                        'description' => 'Defining spheres algebraically.',
                        'subtopics' => [
                            ['name' => '6.5.1 Standard Form of the Equation of a Sphere', 'content' => '(x-a)² + (y-b)² + (z-c)² = r² with center (a,b,c) and radius r.'],
                            ['name' => '6.5.2 General Form and Completing the Square', 'content' => 'Converting the general form x²+y²+z²+Dx+Ey+Fz+G=0 to standard form by completing the square.'],
                        ],
                    ],
                    [
                        'name' => '6.6 Vectors in Space',
                        'description' => 'Vector operations in three dimensions.',
                        'subtopics' => [
                            ['name' => '6.6.1 Component Form of Vectors in 3D Space', 'content' => 'Representing vectors as ordered triples ⟨a,b,c⟩ and computing component form from initial and terminal points.'],
                            ['name' => '6.6.2 Magnitude, Vector Addition, and Scalar Multiplication', 'content' => '|v| = √(a²+b²+c²), adding vectors component-wise, and scaling by a scalar.'],
                            ['name' => '6.6.3 The Dot Product (Scalar Product) of Space Vectors', 'content' => 'u·v = u₁v₁+u₂v₂+u₃v₃ = |u||v|cos θ, finding angles between vectors, and perpendicularity conditions.'],
                            ['name' => '6.6.4 The Cross Product (Vector Product) and Angles Between Vectors', 'content' => 'u×v computed via determinant, its geometric interpretation as area, and relation to perpendicular vectors.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Unit 7: Mathematical Proofs',
                'description' => 'Logic, proof techniques, and mathematical induction.',
                'topics' => [
                    [
                        'name' => '7.1 Revision on Logic',
                        'description' => 'Foundations of mathematical reasoning.',
                        'subtopics' => [
                            ['name' => '7.1.1 Open Statements, Quantifiers, and Arguments', 'content' => 'Open statements with variables, universal (∀) and existential (∃) quantifiers, and logical arguments.'],
                            ['name' => '7.1.2 Validity of Arguments', 'content' => 'Testing whether conclusions follow logically from premises using truth tables and logical rules.'],
                        ],
                    ],
                    [
                        'name' => '7.2 Different Types of Proofs',
                        'description' => 'Methods of proving mathematical statements.',
                        'subtopics' => [
                            ['name' => '7.2.1 Direct Proofs', 'content' => 'Proving P ⟹ Q by assuming P is true and logically deducing Q.'],
                            ['name' => '7.2.2 Proof by Contradiction (Indirect Proof)', 'content' => 'Assuming the negation of the conclusion and deriving a contradiction to prove the original statement.'],
                            ['name' => '7.2.3 Proof by Contraposition', 'content' => 'Proving P ⟹ Q by proving its contrapositive ¬Q ⟹ ¬P.'],
                        ],
                    ],
                    [
                        'name' => '7.3 Principle and Application of Mathematical Induction',
                        'description' => 'Proving statements for all natural numbers.',
                        'subtopics' => [
                            ['name' => '7.3.1 The Base Case and Inductive Step', 'content' => 'Proving the statement for n=1 (base case) and showing that if true for n=k, it holds for n=k+1 (inductive step).'],
                            ['name' => '7.3.2 Proving Summation and Divisibility Conjectures', 'content' => 'Applying induction to prove formulas for sums of series and divisibility properties of integers.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
