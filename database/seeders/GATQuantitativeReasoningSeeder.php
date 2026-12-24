<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\SubTopic;
use App\Models\StudyMaterial;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class GATQuantitativeReasoningSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $department = Department::where('name', 'Graduate Admission Test (GAT)')->first()
                ?? Department::where('abbreviation', 'GAT')->first();

            if (!$department) {
                throw new RuntimeException('GAT Department not found. Run GATShortNotesSeeder first.');
            }

            $creatorId = DB::table('users')->value('id') ?? 1;

            $courseData = [
                'code' => 'GAT-QUAN',
                'name' => 'GAT Quantitative Reasoning',
                'description' => 'Comprehensive preparation for Ethiopian Graduate Admission Test (GAT/NGAT) Quantitative Reasoning covering number systems, arithmetic, percentages, financial math, algebra, geometry, statistics, probability, and data interpretation.',
                'chapters' => [
                    [
                        'name' => 'Number Systems & Fundamental Arithmetic',
                        'topics' => [
                            [
                                'topic_name' => 'Number Systems and Properties',
                                'subtopics' => [
                                    'Classification of Real Numbers and Prime/Composite Properties',
                                    'Divisibility Rules, LCM and GCD',
                                ],
                            ],
                            [
                                'topic_name' => 'Arithmetic Operations & Fractions',
                                'subtopics' => [
                                    'Order of Operations and Fractions/Decimals',
                                    'Percentages, Ratios and Proportions',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Commercial & Financial Mathematics',
                        'topics' => [
                            [
                                'topic_name' => 'Profit, Loss and Discount',
                                'subtopics' => [
                                    'Cost Price, Selling Price, Markups and Margins',
                                ],
                            ],
                            [
                                'topic_name' => 'Interest Calculations',
                                'subtopics' => [
                                    'Simple Interest Formulas and Applications',
                                    'Compound Interest and Effective Rates',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Algebra & Equation Solving',
                        'topics' => [
                            [
                                'topic_name' => 'Algebraic Expressions and Factorization',
                                'subtopics' => [
                                    'Polynomial Operations and Special Factorization',
                                    'Linear Equations and Age Problems',
                                ],
                            ],
                            [
                                'topic_name' => 'Simultaneous Equations and Inequalities',
                                'subtopics' => [
                                    'Systems of Linear Equations (Substitution & Elimination)',
                                    'Linear and Quadratic Inequalities',
                                ],
                            ],
                            [
                                'topic_name' => 'Exponents, Roots and Logarithms',
                                'subtopics' => [
                                    'Laws of Exponents and Radicals',
                                    'Logarithmic Properties and Equation Solving',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Geometry & Measurement',
                        'topics' => [
                            [
                                'topic_name' => 'Plane and Solid Geometry',
                                'subtopics' => [
                                    'Angles, Triangles, Polygons and Circles',
                                    'Perimeter, Area, Surface Area and Volume',
                                ],
                            ],
                            [
                                'topic_name' => 'Coordinate Geometry',
                                'subtopics' => [
                                    'Cartesian Coordinate Plane and Distance Formula',
                                    'Equations of Lines and Slopes',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Statistics & Probability',
                        'topics' => [
                            [
                                'topic_name' => 'Descriptive Statistics',
                                'subtopics' => [
                                    'Mean, Median and Mode Calculations',
                                    'Range, Variance and Standard Deviation',
                                ],
                            ],
                            [
                                'topic_name' => 'Probability and Combinatorics',
                                'subtopics' => [
                                    'Permutations and Combinations',
                                    'Basic Probability Rules and Conditional Probability',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Data Interpretation & Quantitative Comparison',
                        'topics' => [
                            [
                                'topic_name' => 'Data Analysis and Comparison',
                                'subtopics' => [
                                    'Tables, Bar Charts, Pie Charts and Line Graphs',
                                    'Quantitative Comparison Strategies and Logic',
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $course = Course::firstOrNew(['code' => $courseData['code']]);
            $course->fill([
                'name' => $courseData['name'],
                'slug' => Str::slug($courseData['name']),
                'description' => $courseData['description'],
                'is_active' => true,
            ]);
            $course->saveOrFail();
            $course->departments()->syncWithoutDetaching([$department->id]);

            foreach ($courseData['chapters'] as $chapterIndex => $chapData) {
                $chapter = Chapter::firstOrNew([
                    'course_id' => $course->id,
                    'name' => $chapData['name'],
                ]);
                $chapter->fill([
                    'title' => $chapData['name'],
                    'order_index' => $chapterIndex + 1,
                    'is_active' => true,
                ]);
                $chapter->saveOrFail();

                foreach ($chapData['topics'] as $topicIndex => $topData) {
                    $topic = Topic::firstOrNew([
                        'chapter_id' => $chapter->id,
                        'topic_name' => $topData['topic_name'],
                    ]);
                    $topic->fill([
                        'order_index' => $topicIndex + 1,
                        'is_active' => true,
                    ]);
                    $topic->saveOrFail();

                    foreach ($topData['subtopics'] as $subIndex => $subName) {
                        $subtopic = SubTopic::firstOrNew([
                            'topic_id' => $topic->id,
                            'name' => $subName,
                        ]);
                        $subtopic->fill([
                            'title' => $subName,
                            'sort_order' => $subIndex + 1,
                            'is_active' => true,
                        ]);
                        $subtopic->saveOrFail();

                        $contentJson = json_encode([
                            'schema_version' => '1.0',
                            'blocks' => [
                                [
                                    'type' => 'heading',
                                    'content' => 'Overview of ' . $subName,
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'In the Ethiopian GAT/NGAT Quantitative Reasoning section, ' . $subName . ' tests mathematical fluency, logical problem-solving, and computational accuracy under timed conditions.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Mathematical Formulas & Rules',
                                ],
                                [
                                    'type' => 'equation',
                                    'content' => 'a^2 + b^2 = c^2 \\text{ (Pythagorean Theorem)}',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Mastery of foundational arithmetic properties, algebraic identities, statistical measures, and geometric formulas is vital for rapid calculation.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Key Principles & Concepts',
                                ],
                                [
                                    'type' => 'list',
                                    'items' => [
                                        'Apply standard order of operations (PEMDAS/BODMAS).',
                                        'Use factorization and proportional reasoning to simplify complex expressions.',
                                        'Double-check units and conversion factors in word problems and measurements.',
                                        'Utilize back-substitution or estimation to quickly eliminate incorrect multiple-choice options.',
                                    ],
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Step-by-Step Worked Example',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Problem: If the price of an item increases from 200 ETB to 250 ETB, what is the percentage increase?\n\nStep 1: Calculate absolute increase = 250 - 200 = 50 ETB.\nStep 2: Divide by original price = 50 / 200 = 0.25.\nStep 3: Convert to percentage = 0.25 * 100 = 25%.\nCorrect Answer: 25% increase.',
                                ],
                                [
                                    'type' => 'callout',
                                    'content' => 'Examination Strategy: Time management is critical in quantitative reasoning. If a problem takes more than 90 seconds, mark it, skip, and return after completing easier items.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Common Mistakes',
                                ],
                                [
                                    'type' => 'list',
                                    'items' => [
                                        'Calculating percentage increase/decrease relative to the new value instead of the original base value.',
                                        'Arithmetic calculation errors due to mental rush.',
                                        'Forgetting negative signs when solving inequalities or quadratic equations.',
                                    ],
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Revision Summary & References',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Summary: Consistent practice of fundamental formulas and systematic problem breakdown guarantees top performance in GAT Quantitative Reasoning.\n\nReferences: Ethiopian University GAT Model Examination Archives; National Graduate Admission Test Mathematics Preparation Guide.',
                                ],
                            ],
                        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                        StudyMaterial::updateOrCreate(
                            [
                                'sub_topic_id' => $subtopic->id,
                                'type' => 'short_note',
                            ],
                            [
                                'title' => $subName,
                                'description' => 'Comprehensive short note and study guide for ' . $subName . ' in GAT Quantitative Reasoning.',
                                'level' => 'sub_topic',
                                'status' => 'published',
                                'material_type' => 'txt',
                                'file_path' => 'study_materials/gat_quan_' . Str::slug($subName) . '.txt',
                                'department_id' => $department->id,
                                'course_id' => $course->id,
                                'chapter_id' => $chapter->id,
                                'topic_id' => $topic->id,
                                'content' => $contentJson,
                                'created_by' => $creatorId,
                                'is_active' => true,
                                'audience' => 'public',
                            ]
                        );
                    }
                }
            }
        });
    }
}
