<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Instruction;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GATQuantitativeExamSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->command->info('Seeding GAT Quantitative Methods Exam (26 questions)...');

            $category = ExamCategory::firstOrCreate(
                ['slug' => 'gat'],
                [
                    'name' => 'GAT',
                    'description' => 'GAT (Graduate Admission Test)',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $meanTopic = Topic::firstOrCreate(
                ['topic_name' => 'Mean (Central Tendency)'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $medianTopic = Topic::firstOrCreate(
                ['topic_name' => 'Median'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $modeTopic = Topic::firstOrCreate(
                ['topic_name' => 'Mode'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $groupedFreqTopic = Topic::firstOrCreate(
                ['topic_name' => 'Grouped Frequency Distribution'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $groupedCentralTopic = Topic::firstOrCreate(
                ['topic_name' => 'Grouped Central Tendency'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $meanModeRelTopic = Topic::firstOrCreate(
                ['topic_name' => 'Mean-Median-Mode Relationship'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $rangeTopic = Topic::firstOrCreate(
                ['topic_name' => 'Range (Variability)'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $ratioTopic = Topic::firstOrCreate(
                ['topic_name' => 'Ratio and Proportion'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $percentageTopic = Topic::firstOrCreate(
                ['topic_name' => 'Percentage'],
                ['created_at' => now(), 'updated_at' => now()]
            );
            $probabilityTopic = Topic::firstOrCreate(
                ['topic_name' => 'Probability'],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $exam = Exam::create([
                'exam_title' => 'GAT Quantitative Methods Exam',
                'description' => 'Covers mean, median, mode, grouped frequency distributions, range, variance, ratio, percentage, and probability.',
                'category_id' => $category->id,
                'is_active' => true,
                'total_time' => 90,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $instructions = [
                ['content' => 'This exam contains 26 multiple-choice questions on quantitative methods and statistics.', 'type' => 'global'],
                ['content' => 'Total time allowed: 90 minutes.', 'type' => 'global'],
                ['content' => 'Each question has four options (A, B, C, D). Select the best answer.', 'type' => 'global'],
                ['content' => 'Total marks: 26 (1 mark per question).', 'type' => 'global'],
            ];
            foreach ($instructions as $idx => $instr) {
                Instruction::create(array_merge($instr, [
                    'context_type' => 'exam',
                    'context_id' => $exam->id,
                    'order_index' => $idx,
                    'is_active' => true,
                ]));
            }

            $order = 1;

            $questions = [
                // ═══════════════════════════════════════════════
                // SECTION 1: MEAN (Central Tendency) — Q1–Q3
                // ═══════════════════════════════════════════════
                [
                    'text' => 'A school has three sections. The average score in the first section is 70, in the second section is 75, and in the third section is 80. If each section has an equal number of students, what is the combined average score?',
                    'topic_id' => $meanTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '70.50', 'correct' => false],
                        ['label' => 'B', 'text' => '75.33', 'correct' => true],
                        ['label' => 'C', 'text' => '80.33', 'correct' => false],
                        ['label' => 'D', 'text' => '85', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'The mean of a dataset is 50. If 5 is added to each score, what is the new mean?',
                    'topic_id' => $meanTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '55', 'correct' => true],
                        ['label' => 'B', 'text' => '65', 'correct' => false],
                        ['label' => 'C', 'text' => '45', 'correct' => false],
                        ['label' => 'D', 'text' => '60', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'The mean of a dataset is 72. If each score is decreased by 10, what is the new mean?',
                    'topic_id' => $meanTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '82', 'correct' => false],
                        ['label' => 'B', 'text' => '62', 'correct' => true],
                        ['label' => 'C', 'text' => '70', 'correct' => false],
                        ['label' => 'D', 'text' => '60', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 2: MEDIAN — Q4–Q6
                // ═══════════════════════════════════════════════
                [
                    'text' => 'Find the median of the following dataset: 45, 50, 52, 55, 60.',
                    'topic_id' => $medianTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '50', 'correct' => false],
                        ['label' => 'B', 'text' => '52', 'correct' => true],
                        ['label' => 'C', 'text' => '55', 'correct' => false],
                        ['label' => 'D', 'text' => '60', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'The monthly salaries of employees are: 55, 60, 48, 70, 65, 52. What is the median salary?',
                    'topic_id' => $medianTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '55', 'correct' => false],
                        ['label' => 'B', 'text' => '57.5', 'correct' => true],
                        ['label' => 'C', 'text' => '60', 'correct' => false],
                        ['label' => 'D', 'text' => '62.5', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'People are standing in a bank queue. Person A is served first. Person C came after A. Person E came before D. Person B came after D. Who is in the middle position?',
                    'topic_id' => $medianTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => 'A', 'correct' => false],
                        ['label' => 'B', 'text' => 'C', 'correct' => false],
                        ['label' => 'C', 'text' => 'D', 'correct' => false],
                        ['label' => 'D', 'text' => 'E', 'correct' => true],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 3: MODE — Q7–Q8
                // ═══════════════════════════════════════════════
                [
                    'text' => 'A teacher records the following test scores: 78, 82, 85, 90, 82, 95. What is the mode of the scores?',
                    'topic_id' => $modeTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '82', 'correct' => true],
                        ['label' => 'B', 'text' => '85', 'correct' => false],
                        ['label' => 'C', 'text' => '90', 'correct' => false],
                        ['label' => 'D', 'text' => '78', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'The number of teaching periods in a week for different subjects are: Math = 5, English = 4, Biology = 3, Chemistry = 4, Physics = 2. What is the mode?',
                    'topic_id' => $modeTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '5', 'correct' => false],
                        ['label' => 'B', 'text' => '4', 'correct' => true],
                        ['label' => 'C', 'text' => '3', 'correct' => false],
                        ['label' => 'D', 'text' => '2', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 4: GROUPED FREQUENCY DISTRIBUTION — Q9–Q11
                // ═══════════════════════════════════════════════
                [
                    'text' => 'Marks obtained by students: 0-10 (5), 10-20 (8), 20-30 (12), 30-40 (15), 40-50 (10). What is the cumulative frequency for the class 20-30?',
                    'topic_id' => $groupedFreqTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '13', 'correct' => false],
                        ['label' => 'B', 'text' => '25', 'correct' => true],
                        ['label' => 'C', 'text' => '40', 'correct' => false],
                        ['label' => 'D', 'text' => '12', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'What is the cumulative frequency of the highest class in the distribution: 0-10 (5), 10-20 (8), 20-30 (12), 30-40 (15), 40-50 (10)?',
                    'topic_id' => $groupedFreqTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '40', 'correct' => false],
                        ['label' => 'B', 'text' => '50', 'correct' => true],
                        ['label' => 'C', 'text' => '10', 'correct' => false],
                        ['label' => 'D', 'text' => '60', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'A survey found that 5 students read 1 book per month, 8 read 2, 12 read 3, 10 read 4, and 5 read 5 books. How many students were surveyed in total?',
                    'topic_id' => $groupedFreqTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '35', 'correct' => false],
                        ['label' => 'B', 'text' => '40', 'correct' => true],
                        ['label' => 'C', 'text' => '45', 'correct' => false],
                        ['label' => 'D', 'text' => '50', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 5: GROUPED CENTRAL TENDENCY — Q12–Q13
                // ═══════════════════════════════════════════════
                [
                    'text' => 'For grouped data: 50-60 (8), 60-70 (12), 70-80 (25), 80-90 (10), 90-100 (5). What is the mode?',
                    'topic_id' => $groupedCentralTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '65', 'correct' => false],
                        ['label' => 'B', 'text' => '70', 'correct' => false],
                        ['label' => 'C', 'text' => '75', 'correct' => true],
                        ['label' => 'D', 'text' => '80', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'The grouped data of hours is: 5-10 (8), 10-15 (12), 15-20 (20), 20-30 (15), 30-40 (5). The median is 17.6. Which are the median class and modal class respectively?',
                    'topic_id' => $groupedCentralTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '15-20 and 15-20', 'correct' => true],
                        ['label' => 'B', 'text' => '10-15 and 15-20', 'correct' => false],
                        ['label' => 'C', 'text' => '20-30 and 30-40', 'correct' => false],
                        ['label' => 'D', 'text' => '15-20 and 20-30', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 6: MEAN-MEDIAN-MODE RELATIONSHIP — Q14
                // ═══════════════════════════════════════════════
                [
                    'text' => 'In a dataset, the difference between Mean and Mode is 48, and the Median is 12. What is the Mean? (Use Mode = 3(Median) - 2(Mean))',
                    'topic_id' => $meanModeRelTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '28', 'correct' => true],
                        ['label' => 'B', 'text' => '38', 'correct' => false],
                        ['label' => 'C', 'text' => '42', 'correct' => false],
                        ['label' => 'D', 'text' => '52', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 7: RANGE (Variability) — Q15–Q18
                // ═══════════════════════════════════════════════
                [
                    'text' => 'The ages of children in a park are: 5, 8, 4, 10, 7, 6. What is the range of the data?',
                    'topic_id' => $rangeTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '5', 'correct' => false],
                        ['label' => 'B', 'text' => '6', 'correct' => true],
                        ['label' => 'C', 'text' => '7', 'correct' => false],
                        ['label' => 'D', 'text' => '10', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'A student recorded scores: 78, 85, 91, 73, 88, 94, 77, 89. The score 94 was a mistake and should be 96. What is the new range?',
                    'topic_id' => $rangeTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '21', 'correct' => false],
                        ['label' => 'B', 'text' => '23', 'correct' => true],
                        ['label' => 'C', 'text' => '20', 'correct' => false],
                        ['label' => 'D', 'text' => '25', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'Marks obtained by students: 67, 82, 75, 89, 95. The score 67 was corrected to 72. What is the difference in the range before and after correction?',
                    'topic_id' => $rangeTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '28', 'correct' => false],
                        ['label' => 'B', 'text' => '5', 'correct' => true],
                        ['label' => 'C', 'text' => '23', 'correct' => false],
                        ['label' => 'D', 'text' => '20', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'The ages of employees are: 22, 29, 34, 28, 31, 25, 40. Due to an error, 22 was recorded as 32. What are the correct and incorrect ranges respectively?',
                    'topic_id' => $rangeTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '15 and 18', 'correct' => false],
                        ['label' => 'B', 'text' => '18 and 15', 'correct' => true],
                        ['label' => 'C', 'text' => '10 and 15', 'correct' => false],
                        ['label' => 'D', 'text' => '15 and 20', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 8: RATIO AND PROPORTION — Q19–Q20
                // ═══════════════════════════════════════════════
                [
                    'text' => 'In a school, the ratio of boys to girls is 4:5. The ratio of students who like math to those who do not is 3:2. If there are 120 students in total, how many like math?',
                    'topic_id' => $ratioTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '75', 'correct' => false],
                        ['label' => 'B', 'text' => '72', 'correct' => true],
                        ['label' => 'C', 'text' => '70', 'correct' => false],
                        ['label' => 'D', 'text' => '60', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'Based on a bar graph showing sales of different books, the total sales of Book B2 and Book B4 are in the ratio:',
                    'topic_id' => $ratioTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '2:3', 'correct' => false],
                        ['label' => 'B', 'text' => '3:5', 'correct' => false],
                        ['label' => 'C', 'text' => '4:5', 'correct' => false],
                        ['label' => 'D', 'text' => '7:9', 'correct' => true],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 9: PERCENTAGE — Q21–Q24
                // ═══════════════════════════════════════════════
                [
                    'text' => 'A jacket originally priced at $80 is reduced by 25% during a sale. What is the sale price?',
                    'topic_id' => $percentageTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '$50', 'correct' => false],
                        ['label' => 'B', 'text' => '$60', 'correct' => true],
                        ['label' => 'C', 'text' => '$65', 'correct' => false],
                        ['label' => 'D', 'text' => '$70', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'A laptop originally priced at $1,200 is now increased by 15%. What is the new price?',
                    'topic_id' => $percentageTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '$1,320', 'correct' => false],
                        ['label' => 'B', 'text' => '$1,350', 'correct' => false],
                        ['label' => 'C', 'text' => '$1,380', 'correct' => true],
                        ['label' => 'D', 'text' => '$1,400', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'A concert hall sold 40% of the total tickets on the first day and had 420 tickets remaining. What was the total number of tickets?',
                    'topic_id' => $percentageTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '535', 'correct' => false],
                        ['label' => 'B', 'text' => '650', 'correct' => false],
                        ['label' => 'C', 'text' => '700', 'correct' => true],
                        ['label' => 'D', 'text' => '850', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'In a class, a student is ranked 17th from the top and 13th from the bottom in an exam. How many students are there in the class?',
                    'topic_id' => $percentageTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '30', 'correct' => false],
                        ['label' => 'B', 'text' => '29', 'correct' => true],
                        ['label' => 'C', 'text' => '32', 'correct' => false],
                        ['label' => 'D', 'text' => '35', 'correct' => false],
                    ],
                ],

                // ═══════════════════════════════════════════════
                // SECTION 10: PROBABILITY — Q25–Q26
                // ═══════════════════════════════════════════════
                [
                    'text' => 'A box contains 3 red balls and 5 blue balls. If one ball is drawn at random, what is the probability of selecting a red ball?',
                    'topic_id' => $probabilityTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '3/8', 'correct' => true],
                        ['label' => 'B', 'text' => '1/8', 'correct' => false],
                        ['label' => 'C', 'text' => '2/8', 'correct' => false],
                        ['label' => 'D', 'text' => '1/2', 'correct' => false],
                    ],
                ],
                [
                    'text' => 'There are 30 students in a class, 12 are girls and 18 are boys. If one student is selected at random, what is the probability that the student is a girl?',
                    'topic_id' => $probabilityTopic->id,
                    'options' => [
                        ['label' => 'A', 'text' => '2/5', 'correct' => true],
                        ['label' => 'B', 'text' => '3/5', 'correct' => false],
                        ['label' => 'C', 'text' => '4/5', 'correct' => false],
                        ['label' => 'D', 'text' => '1/2', 'correct' => false],
                    ],
                ],
            ];

            foreach ($questions as $q) {
                $question = Question::create([
                                        'topic_id' => $q['topic_id'],
                    'passage_id' => null,
                    'question_text' => $q['text'],
                    'question_type' => 'mcq',
                    'answer' => collect($q['options'])->firstWhere('correct', true)['label'],
                    'points' => 1,
                    'order_number' => $order,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_label' => $opt['label'],
                        'option_text' => $opt['text'],
                        'is_correct' => $opt['correct'],
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'question_id' => $question->id,
                    'exam_id' => $exam->id,
                    'order_number' => $order,
                    'points' => 1,
                ]);

                $order++;
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $this->command->info("GAT Quantitative Methods Exam seeded successfully with {$order} questions.");
        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->command->error('Error seeding GAT Quantitative Methods Exam: ' . $e->getMessage());
            throw $e;
        }
    }
}
