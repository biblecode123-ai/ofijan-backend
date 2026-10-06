<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Pharmacy Model Exam'],
            [
                'category_id' => 1, // Assumed category ID
                'total_time' => 180,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'Which of the following is the most common pathogen in acute otitis media?',
                'options' => ['Viruses', 'S. pneumoniae', 'H. influenza', 'Moraxella catarrhalis'],
                'answer' => 1
            ],
            [
                'text' => 'A 16-day-old full-term neonate presents to the emergency department with seizures. Sepsis and meningitis are suspected, and cultures are obtained. Which antibiotic regimen is most appropriate for this neonate?',
                'options' => ['Ceftriaxone and ampicillin', 'Ceftoxime and ampicillin', 'Clindamycin and gentamycin', 'Ceftriaxone and gentamycin'],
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
