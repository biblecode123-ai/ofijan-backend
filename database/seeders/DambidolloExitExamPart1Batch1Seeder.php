<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DambidolloExitExamPart1Batch1Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Dambidollo Exit Exam Part 1 Batch 1'],
            [
                'category_id' => 1,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'Keynes\'s liquidity preference theory of the interest rate suggests that the interest rate is determined by',
                'options' => ['A. Aggregate supply and aggregate demand.', 'B. The supply and demand for loanable funds.', 'C. The supply and demand for money.', 'D. The supply and demand for labor.'],
                'answer' => 2
            ],
            [
                'text' => 'When money demand is expressed in a graph with the interest rate on the vertical axis and the quantity of money on the horizontal axis, an increase in the interest rate',
                'options' => ['A. Decreases the quantity demanded of money.', 'B. Increases the quantity demanded of money.', 'C. Decreases the demand for money.', 'D. Increases the demand for money.'],
                'answer' => 0
            ],
            [
                'text' => 'When the supply and demand for money are expressed in a graph with the interest rate on the vertical axis and the quantity of money on the horizontal axis, an increase in the price level',
                'options' => ['A. Shifts money demand to the right and increases the interest rate.', 'B. Shifts money demand to the right and decreases the interest rate.', 'C. Shifts money demand to the left and increases the interest rate.', 'D. Shifts money demand to the left and decreases the interest rate.'],
                'answer' => 0
            ],
            [
                'text' => 'For the Eurozone countries, the most important source of the downward slope of the aggregate demand curve is probably',
                'options' => ['A. The wealth effect.', 'B. The exchange-rate effect.', 'C. The fiscal effect.', 'D. The interest-rate effect.'],
                'answer' => 3
            ],
            [
                'text' => 'In the market for real output, the initial effect of an increase in the money supply is to',
                'options' => ['A. Shift the aggregate supply curve to the right.', 'B. Shift the aggregate supply curve to the right.', 'C. Shift the aggregate demand curve to the left.', 'D. Shift the aggregate demand curve to the right.'],
                'answer' => 3
            ],
            [
                'text' => 'The initial effect of an increase in the money supply is to',
                'options' => ['A. Increase the interest rate.', 'B. Increase the price level.', 'C. Decrease the price level.', 'D. Decrease the interest rate.'],
                'answer' => 3
            ],
            [
                'text' => 'The long-run effect of an increase in the money supply is to',
                'options' => ['A. Increase the interest rate.', 'B. Decrease the price level.', 'C. Increase the price level.', 'D. Decrease the interest rate.'],
                'answer' => 2
            ],
            [
                'text' => 'Suppose a wave of investor and consumer pessimism in the USA causes a reduction in spending. If the US Federal Reserve chooses to engage in activist stabilization policy, it should',
                'options' => ['A. Increase government spending and decrease taxes.', 'B. Decrease the money supply.', 'C. Decrease government spending and increase taxes.', 'D. Decrease interest rates.'],
                'answer' => 3
            ],
            [
                'text' => 'The initial impact of an increase in government spending is to shift',
                'options' => ['A. Aggregate demand to the right.', 'B. Aggregate demand to the left.', 'C. Aggregate supply to the right.', 'D. Aggregate supply to the left.'],
                'answer' => 0
            ],
            [
                'text' => 'If the marginal propensity to consume MPC is 0.75, the value of the multiplier is',
                'options' => ['A. 4', 'B. 7.5', 'C. 5', 'D. 0.75'],
                'answer' => 0
            ],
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
