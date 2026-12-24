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

class GATVerbalReasoningSeeder extends Seeder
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
                'code' => 'GAT-VERB',
                'name' => 'GAT Verbal Reasoning',
                'description' => 'Comprehensive preparation for Ethiopian Graduate Admission Test (GAT/NGAT) Verbal Reasoning covering reading comprehension, vocabulary, analogies, sentence completion, grammar, paragraph organization, and critical reading.',
                'chapters' => [
                    [
                        'name' => 'Reading Comprehension & Critical Analysis',
                        'topics' => [
                            [
                                'topic_name' => 'Reading Comprehension Foundations',
                                'subtopics' => [
                                    'Main Ideas and Supporting Details',
                                    'Inference and Logical Interpretation',
                                ],
                            ],
                            [
                                'topic_name' => 'Critical Reading & Argument Evaluation',
                                'subtopics' => [
                                    'Critical Reading Strategies',
                                    'Argument Evaluation and Assumption Identification',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Vocabulary & Contextual Meaning',
                        'topics' => [
                            [
                                'topic_name' => 'Synonyms and Antonyms',
                                'subtopics' => [
                                    'Identifying Synonyms in Context',
                                    'Distinguishing Antonyms and Nuanced Meanings',
                                ],
                            ],
                            [
                                'topic_name' => 'Contextual Vocabulary',
                                'subtopics' => [
                                    'Using Context Clues for Unfamiliar Words',
                                    'Denotation and Connotation in Academic Writing',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Sentence Structure & Equivalence',
                        'topics' => [
                            [
                                'topic_name' => 'Sentence Completion',
                                'subtopics' => [
                                    'Single and Double-Blank Sentence Completion',
                                    'Logical and Grammatical Clues in Sentences',
                                ],
                            ],
                            [
                                'topic_name' => 'Sentence Equivalence',
                                'subtopics' => [
                                    'Selecting Equivalent Meaning Sentences',
                                    'Structural Paraphrasing and Tone Consistency',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Advanced Verbal Analogies',
                        'topics' => [
                            [
                                'topic_name' => 'Analogy Types and Relationships',
                                'subtopics' => [
                                    'Word Relationships and Association Patterns',
                                    'Function, Degree, Cause-Effect, and Part-Whole Analogies',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'English Grammar & Usage',
                        'topics' => [
                            [
                                'topic_name' => 'Core Grammatical Rules',
                                'subtopics' => [
                                    'Parts of Speech and Syntactic Functions',
                                    'Subject-Verb Agreement Rules and Exceptions',
                                    'Tenses, Articles and Prepositions',
                                ],
                            ],
                            [
                                'topic_name' => 'Advanced Sentence Structures',
                                'subtopics' => [
                                    'Active and Passive Voice Transformation',
                                    'Conditional Sentences (Zero, First, Second, Third, Mixed)',
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Paragraph Organization & Coherence',
                        'topics' => [
                            [
                                'topic_name' => 'Discourse Structure',
                                'subtopics' => [
                                    'Sentence Arrangement and Paragraph Ordering',
                                    'Paragraph Coherence and Transition Markers',
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            // Resolve or create Course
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

                        // Build comprehensive structured JSON content for the short note
                        $contentJson = json_encode([
                            'schema_version' => '1.0',
                            'blocks' => [
                                [
                                    'type' => 'heading',
                                    'content' => 'Introduction to ' . $subName,
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'In the Ethiopian National Graduate Admission Test (GAT/NGAT), ' . $subName . ' evaluates candidates\' advanced English language proficiency, analytical reading abilities, and precise command of verbal logic. Mastery of this subtopic is essential for interpreting complex academic texts and scoring high in the verbal reasoning section.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Core Definition & Principles',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'This competency requires identifying underlying meanings, structural relationships, and contextual nuances in written discourse. Candidates must distinguish between explicit assertions and implicit inferences without inserting external assumptions.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Key Concepts & Rules',
                                ],
                                [
                                    'type' => 'list',
                                    'items' => [
                                        'Read actively, identifying structural transition words (e.g., however, consequently, moreover).',
                                        'Analyze precise word choices and connotation (positive, neutral, negative tone).',
                                        'Eliminate extreme options containing words like "always", "never", or "none" unless explicitly supported.',
                                        'Verify grammatical consistency and logical flow in sentence completion and arrangement tasks.',
                                    ],
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Step-by-Step Worked Example',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Example Question: "Despite the initial skepticism surrounding the research methodology, the empirical results proved robust and indisputable." Question: What does robust mean in this context?\n\nStep 1: Analyze context clues ("empirical results proved ... and indisputable").\nStep 2: Evaluate candidate options: (A) Fragile, (B) Strong and reliable, (C) Complex, (D) Temporary.\nStep 3: Conclude that robust signifies strength and reliability under testing. Correct Answer: (B).',
                                ],
                                [
                                    'type' => 'callout',
                                    'content' => 'Examination Strategy: Never rely solely on intuition. Always anchor your answer choice in direct textual evidence from the passage or sentence prompt.',
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Common Mistakes to Avoid',
                                ],
                                [
                                    'type' => 'list',
                                    'items' => [
                                        'Choosing an answer that is factually true in the real world but unsupported by the given text.',
                                        'Falling for distractor options that echo exact words from the prompt but distort the overall meaning.',
                                        'Misinterpreting negative qualifiers (e.g., "except", "not", "least likely").',
                                    ],
                                ],
                                [
                                    'type' => 'heading',
                                    'content' => 'Revision Summary & References',
                                ],
                                [
                                    'type' => 'text',
                                    'content' => 'Summary: Success in GAT Verbal Reasoning depends on structured reading, rigorous vocabulary analysis, and strict adherence to textual constraints.\n\nReferences: Official Ethiopian University GAT Model Examination Framework; Ministry of Education Graduate Admission Test Guidelines; Standard Academic English Proficiency References.',
                                ],
                            ],
                        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

                        // Create or update StudyMaterial linked to subtopic
                        StudyMaterial::updateOrCreate(
                            [
                                'sub_topic_id' => $subtopic->id,
                                'type' => 'short_note',
                            ],
                            [
                                'title' => $subName,
                                'description' => 'Comprehensive short note and study guide for ' . $subName . ' in GAT Verbal Reasoning.',
                                'level' => 'sub_topic',
                                'status' => 'published',
                                'material_type' => 'txt',
                                'file_path' => 'study_materials/gat_verb_' . Str::slug($subName) . '.txt',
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
