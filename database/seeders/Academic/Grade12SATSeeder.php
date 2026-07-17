<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12SATSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Grade 12 SAT curriculum...');

        $codes = ['G12-NS-SAT', 'G12-SS-SAT'];
        foreach ($codes as $code) {
            $course = DB::table('courses')->where('code', $code)->first();
            if (!$course) {
                $this->command->error("SAT course ({$code}) not found. Run PrimaryLevelSeeder first.");
                return;
            }
            $this->command->info("Found course: {$course->name} [{$code}] (id: {$course->id})");

            $existingChapters = DB::table('chapters')->where('course_id', $course->id)->pluck('id');
            if ($existingChapters->isNotEmpty()) {
                $existingTopics = DB::table('topics')->whereIn('chapter_id', $existingChapters)->pluck('id');
                if ($existingTopics->isNotEmpty()) {
                    DB::table('sub_topics')->whereIn('topic_id', $existingTopics)->delete();
                    $this->command->info("  Cleaned " . $existingTopics->count() . " existing subtopics");
                }
                DB::table('topics')->whereIn('chapter_id', $existingChapters)->delete();
                $this->command->info("  Cleaned " . $existingChapters->count() . " existing chapters");
            }

            $units = $this->getCurriculumData();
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

            $this->command->info("  SAT [{$code}] seeded: {$totalTopics} topics, {$totalSubtopics} subtopics.");
        }
    }

    private function getCurriculumData(): array
    {
        return [
            [
                'title' => 'Part 1: Verbal Reasoning',
                'description' => 'Word analogies, sentence completion, reading comprehension, and vocabulary in context.',
                'topics' => [
                    [
                        'name' => '1.1 Word Analogies',
                        'description' => 'Identifying structural relationships between pairs of words.',
                        'subtopics' => [
                            ['name' => 'Common analogy types', 'content' => 'Synonym pairs (happy:joyful), antonym pairs (hot:cold), part-to-whole (wheel:car), cause-effect (fire:heat), degree (warm:hot).'],
                            ['name' => 'Strategies for solving analogies', 'content' => 'Create a sentence linking the known pair, test each answer choice, eliminate mismatches, identify the relationship type.'],
                        ],
                    ],
                    [
                        'name' => '1.2 Sentence Completion',
                        'description' => 'Using context clues and vocabulary to fill in missing logic in complex phrases.',
                        'subtopics' => [
                            ['name' => 'Single-blank sentence completion', 'content' => 'Read the full sentence, identify the signal word or context clue, choose the word that completes the logical meaning.'],
                            ['name' => 'Double-blank sentence completion', 'content' => 'Both blanks must be correct together; match the relationship between the two missing words to the sentence logic.'],
                        ],
                    ],
                    [
                        'name' => '1.3 Reading Comprehension & Critical Inference',
                        'description' => 'Analyzing dense arguments to draw logical conclusions not explicitly stated in the text.',
                        'subtopics' => [
                            ['name' => 'Main idea and supporting details', 'content' => 'Identify the author\'s central argument, distinguish main ideas from supporting evidence and examples.'],
                            ['name' => 'Inference and implied meaning', 'content' => 'Draw conclusions that are supported by the text but not directly stated; distinguish inference from opinion.'],
                            ['name' => 'Author\'s tone and purpose', 'content' => 'Determine whether the author is persuading, informing, criticizing, or entertaining; identify emotional tone.'],
                        ],
                    ],
                    [
                        'name' => '1.4 Synonyms and Antonyms',
                        'description' => 'Evaluating core word definitions within contextual limits.',
                        'subtopics' => [
                            ['name' => 'Synonym recognition', 'content' => 'Identify the word closest in meaning; watch for words that are related but not synonymous.'],
                            ['name' => 'Antonym recognition', 'content' => 'Identify the word most opposite in meaning; consider intensity, formality, and connotation.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Part 2: Quantitative (Mathematical) Reasoning',
                'description' => 'Arithmetic, algebra, geometry, and data interpretation for problem-solving.',
                'topics' => [
                    [
                        'name' => '2.1 Arithmetic Operations',
                        'description' => 'Speed calculations, percentages, ratios, proportions, and basic number properties.',
                        'subtopics' => [
                            ['name' => 'Percentages and proportions', 'content' => 'Calculate percentage increase/decrease, find what percent one number is of another, solve proportion problems.'],
                            ['name' => 'Ratios and rates', 'content' => 'Simplify ratios, solve ratio problems, unit conversions, and work rate problems.'],
                            ['name' => 'Number properties', 'content' => 'Odd/even rules, divisibility rules, prime factors, least common multiple, and greatest common divisor.'],
                        ],
                    ],
                    [
                        'name' => '2.2 Algebraic Logic',
                        'description' => 'Solving systems of linear equations, inequalities, and finding patterns in numeric progressions.',
                        'subtopics' => [
                            ['name' => 'Linear equations and inequalities', 'content' => 'Solve for unknowns in single and systems of equations; graph linear inequalities on number lines.'],
                            ['name' => 'Numeric patterns and sequences', 'content' => 'Identify arithmetic and geometric progressions; find the nth term and sum of sequences.'],
                        ],
                    ],
                    [
                        'name' => '2.3 Geometric Reasoning',
                        'description' => 'Area, perimeter, volume ratios, and coordinate angle problems.',
                        'subtopics' => [
                            ['name' => 'Area and perimeter calculations', 'content' => 'Rectangles, triangles, circles, composite shapes; circumference and area formulas.'],
                            ['name' => 'Volume and surface area', 'content' => 'Prisms, cylinders, cones, spheres; ratio of volumes when dimensions are scaled.'],
                            ['name' => 'Coordinate geometry and angles', 'content' => 'Distance formula, midpoint, slope, angle relationships on coordinate planes.'],
                        ],
                    ],
                    [
                        'name' => '2.4 Data Interpretation',
                        'description' => 'Analyzing, reading, and drawing direct conclusions from statistical tables, bar graphs, and pie charts.',
                        'subtopics' => [
                            ['name' => 'Reading statistical tables', 'content' => 'Extract values, calculate totals and differences, compare data across rows and columns.'],
                            ['name' => 'Interpreting graphs and charts', 'content' => 'Bar graphs: compare categories; Pie charts: calculate percentages from angles; Line graphs: identify trends over time.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Part 3: Analytical Reasoning',
                'description' => 'Spatial relations, coding/decoding, and logical arrangement puzzles.',
                'topics' => [
                    [
                        'name' => '3.1 Spatial Relations',
                        'description' => 'Mentally manipulating 2D and 3D shapes, pattern matching, and rotation logic.',
                        'subtopics' => [
                            ['name' => '2D pattern completion and symmetry', 'content' => 'Identify missing pieces in patterns, recognize mirror images, rotational symmetry, and folding problems.'],
                            ['name' => '3D shape manipulation', 'content' => 'Mental rotation of cubes and nets; determine which nets fold into which 3D shapes.'],
                        ],
                    ],
                    [
                        'name' => '3.2 Coding & Decoding',
                        'description' => 'Recognizing encryption rules between letters, sequences, and symbols.',
                        'subtopics' => [
                            ['name' => 'Letter coding patterns', 'content' => 'Identify the rule (shift by N, reverse alphabet, pair substitution) and apply to decode the message.'],
                            ['name' => 'Number and symbol codes', 'content' => 'Decode numerical codes where letters map to numbers; identify arithmetic relationships in coded sequences.'],
                        ],
                    ],
                    [
                        'name' => '3.3 Linear and Matrix Arrangement',
                        'description' => 'Solving puzzle setups (e.g., "If Person A sits next to B but two seats away from C...").',
                        'subtopics' => [
                            ['name' => 'Linear arrangement puzzles', 'content' => 'Arrange people or objects in a line using constraint clues; use process of elimination.'],
                            ['name' => 'Matrix/grid arrangement', 'content' => 'Fill a grid (e.g., 3x3) using multiple constraint categories; cross-reference clues to eliminate possibilities.'],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Part 4: Logical Reasoning',
                'description' => 'Syllogisms, assumption tests, and cause-effect analysis.',
                'topics' => [
                    [
                        'name' => '4.1 Syllogisms',
                        'description' => 'Evaluating deductive statements to deduce absolute truths.',
                        'subtopics' => [
                            ['name' => 'Basic syllogism structure', 'content' => 'Major premise + Minor premise = Conclusion; test validity by checking if the conclusion necessarily follows.'],
                            ['name' => 'Types of categorical statements', 'content' => 'All A are B; No A are B; Some A are B; Some A are not B; Venn diagram approach to syllogisms.'],
                        ],
                    ],
                    [
                        'name' => '4.2 Statement-Assumption Tests',
                        'description' => 'Determining if an underlying premise supports a given argument.',
                        'subtopics' => [
                            ['name' => 'Identifying hidden assumptions', 'content' => 'An argument assumes something that must be true for the conclusion to hold; find what is taken for granted.'],
                            ['name' => 'Strengthening and weakening arguments', 'content' => 'Additional information that supports the conclusion strengthens it; information that contradicts weakens it.'],
                        ],
                    ],
                    [
                        'name' => '4.3 Cause and Effect Links',
                        'description' => 'Assessing whether Event A directly triggered Event B or if they are independent anomalies.',
                        'subtopics' => [
                            ['name' => 'Establishing causation vs. correlation', 'content' => 'Two events occurring together does not prove one caused the other; look for temporal sequence and elimination of alternatives.'],
                            ['name' => 'Evaluating causal claims', 'content' => 'Check for alternative explanations, confounding variables, and sufficient evidence before accepting a causal link.'],
                        ],
                    ],
                ],
            ],
        ];
    }
}
