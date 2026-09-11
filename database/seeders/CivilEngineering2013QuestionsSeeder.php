<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineering2013QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title (there is no title column).
        $exam = Exam::where('exam_title', 'Civil Engineering 2013 - ISRO')->first();
        if (!$exam) {
            $this->command->info('Civil Engineering 2013 - ISRO exam not found - run CivilEngineering2013ExamSeeder first. Skipping.');
            return;
        }

        // questions.topic_id is a required FK.
        $topicId = DB::table('topics')->where('topic_name', 'Civil Engineering')->value('id')
            ?? DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting.
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $questions = [
                ['text' => 'A cohesive soil yields a maximum dry density of 18kN/m³ during a standard proctor compaction test. If the specific gravity is 2.65, what would be its void ratio? (Adopt unit of water as 10kN/m³)', 'options' => ['0.5523', '0.4722', '0.7121', '0.5835'], 'answer' => 0],
                ['text' => 'A footing 2m x 1m exerts a uniform pressure of 150kN/m² on the soil. Assuming a load dispersion of 2 vertical to 1 horizontal, the average vertical stress in (kN/m²) at 1.0m below the footing is', 'options' => ['50', '75', '80', '100'], 'answer' => 1],
                // ... (remaining questions to be filled in from the source paper)
            ];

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

                // exam_questions pivot is what the exam engine reads.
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
