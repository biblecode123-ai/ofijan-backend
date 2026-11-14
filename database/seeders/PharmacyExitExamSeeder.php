<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Pharmacy Exit Exam 2015'],
            [
                'category_id' => 1, // Assumed category ID
                'total_time' => 180,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'A drug promoter comes to an institute and advertises a product on his hand. At the end of his promotion, he provided a free gift sample to the institute as a promotion aid that does not clearly indicate by whom it was sponsored. What core promotion principle the promoter failed to follow?',
                'options' => ['Transparency of promotion', 'Appropriate use', 'Base of interaction', 'Local regulation'],
                'answer' => 0
            ],
            [
                'text' => 'The head of a pharmacy unit in a general hospital with resource constraints wants to institute effective staff motivation strategies that will improve service quality and workers satisfaction. What kind of motivation strategy is most successful in this situation?',
                'options' => ['Inviting motivational speakers', 'Performance-based incentive plans', 'Salary adjustment for all staff', 'Political pressures on staff'],
                'answer' => 1
            ]
        ];

        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
