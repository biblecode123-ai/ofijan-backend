<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DambidolloExitExamPart1Batch2Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Dambidollo Exit Exam Part 1 Batch 2'],
            [
                'category_id' => 1,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'If the marginal propensity to consume MPC is 0.75, the value of the multiplier is',
                'options' => ['A. 4', 'B. 7.5', 'C. 5', 'D. 0.75'],
                'answer' => 0
            ],
            [
                'text' => 'An increase in the marginal propensity to consume (MPC)',
                'options' => ['A. Raises the value of the multiplier.', 'B. Has no impact on the value of the multiplier.', 'C. Rarely occurs because the MPC is set by congressional legislation.', 'D. Lowers the value of the multiplier.'],
                'answer' => 0
            ],
            [
                'text' => 'Suppose a wave of investor and consumer optimism has increased spending so that output exceeds the long-run natural rate. If policy makers choose activist stabilization policy, they should',
                'options' => ['A. Decrease government spending, which shifts the aggregate demand curve to the left.', 'B. Decrease taxes, which shifts the aggregate demand curve to the right.', 'C. Decrease taxes, which shifts the aggregate demand curve to the left.', 'D. Decrease government spending, which shifts the aggregate demand curve to the right.'],
                'answer' => 0
            ],
            [
                'text' => 'When an increase in government purchases raises incomes, shifts money demand to the right, raises the interest rate, and lowers investment, we have seen a demonstration of',
                'options' => ['A. Supply-side economics.', 'B. The crowding-out effect.', 'C. The multiplier effect.'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following statements regarding taxes is correct?',
                'options' => ['A. Most economists believe that, in the short run, the greatest impact of a change in taxes is on aggregate supply, not aggregate demand.', 'B. An increase in taxes shifts the aggregate demand curve to the right.', 'C. A decrease in taxes shifts the aggregate supply curve to the left.', 'D. A permanent change in taxes has a greater effect on aggregate demand than a temporary change in taxes.'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose the government increases its purchases by 16 billion. If the multiplier effect exceeds the crowding-out effect, then',
                'options' => ['A. The aggregate supply curve shifts to the right by more than 16 billion.', 'B. The aggregate demand curve shifts to the left by more than 16 billion.', 'C. The aggregate demand curve shifts to the right by more than 16 billion.', 'D. The aggregate supply curve shifts to the left by more than 16 billion.'],
                'answer' => 2
            ],
            [
                'text' => 'When an increase in government purchases increases the income of some people, and those people spend some of that increase in income on additional consumer goods, we have seen a demonstration of',
                'options' => ['A. The multiplier effect.', 'B. Supply-side economics.', 'C. The crowding-out effect.'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is an automatic stabilizer?',
                'options' => ['A. Spending on public schools', 'B. Military spending', 'C. All of these answers are automatic stabilizers.', 'D. Spending on the space shuttle', 'E. Unemployment benefits'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following statements about stabilization policy is not true?',
                'options' => ['A. The UK government has given control of interest rates to the Bank of England.', 'B. Many economists prefer automatic stabilizers because they affect the economy with a shorter lag.', 'C. None of these answers is true.', 'D. Long lags enhance the ability of policy makers to fine-tune the economy.', 'E. When policy makers implement activist stabilization policies, there is a significant risk that their policies may actually have a destabilizing effect.'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following best describes how an increase in the money supply shifts the aggregate demand curve?',
                'options' => ['A. The money supply shifts right, prices fall, spending increases, and AD shifts right.', 'B. The money supply shifts right, the interest rate rises, investment decreases, and AD shifts left.', 'C. The money supply shifts right, the interest rate falls, investment increases, and AD shifts right.', 'D. The money supply shifts right, prices rise, spending falls, and AD shifts left.'],
                'answer' => 2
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
