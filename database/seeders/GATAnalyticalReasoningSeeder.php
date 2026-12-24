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

class GATAnalyticalReasoningSeeder extends Seeder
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
                'code' => 'GAT-ANALY',
                'name' => 'GAT Analytical Reasoning',
                'description' => 'Comprehensive preparation for Ethiopian Graduate Admission Test (GAT/NGAT) Analytical Reasoning covering deductive and inductive logic, syllogisms, argument evaluation, seating arrangements, ordering, coding, blood relations, series, and logical puzzles.',
                'chapters' => [
                    [
                        'name' => 'Deductive & Inductive Logic',
                        'topics' => [
                            [
                                'topic_name' => 'Deductive Reasoning',
                                'subtopics' => [
                                    'Soundness, Validity and Premise Evaluation',
                                ],
                            ],
                            [
                                'topic_name' => 'Inductive Reasoning and Generalization',
                                'subtopics' => [
                                    'Hypothesis Testing and Inductive Strength',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Syllogisms & Propositional Logic',
                        'topics' => [
                            [
                                'topic_name' => 'Categorical Syllogisms',
                                'subtopics' => [
                                    'Venn Diagram Representation of Syllogisms',
                                    'Logical Statements, Converse, Inverse and Contrapositive',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Assumptions, Arguments & Critical Reasoning',
                        'topics' => [
                            [
                                'topic_name' => 'Argument Analysis',
                                'subtopics' => [
                                    'Identifying Premises, Conclusions and Assumptions',
                                    'Strengthening and Weakening Arguments',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Analytical Arrangements & Puzzles',
                        'topics' => [
                            [
                                'topic_name' => 'Seating Arrangements',
                                'subtopics' => [
                                    'Linear, Circular and Polygonal Seating Problems',
                                ],
                            ],
                            [
                                'topic_name' => 'Ordering and Ranking',
                                'subtopics' => [
                                    'Sequence, Schedule and Priority Ordering',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Relational & Series Puzzles',
                        'topics' => [
                            [
                                'topic_name' => 'Coding and Decoding',
                                'subtopics' => [
                                    'Letter, Number and Symbol Substitution Ciphers',
                                ],
                            ],
                            [
                                'topic_name' => 'Family Tree and Blood Relations',
                                'subtopics' => [
                                    'Generational and Kinship Network Analysis',
                                ],
                            ],
                            [
                                'topic_name' => 'Series and Classification',
                                'subtopics' => [
                                    'Number Series, Letter Series and Odd-One-Out',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Advanced Logic Games & Set Theory',
                        'topics' => [
                            [
                                'topic_name' => 'Constraint-Based Logic Puzzles',
                                'subtopics' => [
                                    'Conditional and Constraint-Based Assignment Problems',
                                ],
                            ],
                            [
                                'topic_name' => 'Set Theory and Information Graphs',
                                'subtopics' => [
                                    'Advanced Venn Diagrams and Data Flow Graphs',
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
                                    'content' => 'Introduction to ' . $subName,
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'In the Ethiopian GAT/NGAT Analytical Reasoning section, ' . $subName . ' measures a candidate\'s ability to structure complex information, evaluate logical constraints, deduce outcomes, and solve relational puzzles.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Core Logical Rules & Frameworks',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Successful analytical reasoning relies on systematic diagramming (e.g., drawing seating charts, blood-relation trees, or condition grids) rather than relying purely on mental memory.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Key Principles',
                                ],
                                [
                                    'type' => 'list',
                                    'items' => [
                                        'Identify all fixed constraints and conditional rules before testing scenarios.',
                                        'Use Venn diagrams and matrix grids to map overlapping sets or assignments.',
                                        'Break complex logic puzzles into sub-cases based on primary pivot variables.',
                                        'Verify that every deduced solution satisfies all stated conditions simultaneously.',
                                    ],
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Step-by-Step Worked Example',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Problem: Five persons (A, B, C, D, E) are seated in a row facing north. C is sitting immediately to the left of D. B is at the extreme left. E is to the right of A. Who is in the exact middle?\n\nStep 1: Position B at slot 1 (extreme left).\nStep 2: C is immediately left of D, meaning block [C, D] must occupy available slots.\nStep 3: Test valid arrangements: B, A, C, D, E.\nStep 4: Check conditions: C is left of D (yes), B is at extreme left (yes), E is right of A (yes). Middle person is C.\nCorrect Answer: C.',
                                ],
                                [
                                    'type' => 'callout',
                                    'content' => 'Examination Strategy: For puzzle sets with 3-5 questions based on a single scenario, spend 2 minutes mapping out all rules and deductions upfront; the answering phase will then be extremely fast.',
                                ],
                                [
                                    'heading' => 'Common Mistakes',
                                    'type' => 'heading',
                                ],
                                [
                                    'type' => 'list',
                                    'items' => [
                                        'Confusing "left" and "right" orientations when characters are facing south instead of north.',
                                        'Overlooking hidden negative constraints (e.g., "X cannot sit next to Y").',
                                        'Guessing without listing mutually exclusive possibilities.',
                                    ],
                                ],
                                [
                                    'heading' => 'Revision Summary & References',
                                    'type' => 'heading',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Summary: Structured diagramming and methodical rule tracking are the cornerstones of mastery in GAT Analytical Reasoning.\n\nReferences: Ethiopian University GAT Model Examination Bank; National Graduate Admission Test Analytical Skills Guide.',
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
                                'description' => 'Comprehensive short note and study guide for ' . $subName . ' in GAT Analytical Reasoning.',
                                'level' => 'sub_topic',
                                'status' => 'published',
                                'material_type' => 'txt',
                                'file_path' => 'study_materials/gat_analy_' . Str::slug($subName) . '.txt',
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
