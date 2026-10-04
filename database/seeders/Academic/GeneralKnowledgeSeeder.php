<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use App\Models\ExamCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $category = ExamCategory::firstOrCreate(['slug' => 'quiz'], ['name' => 'Quiz', 'is_real_exam' => false]);
        $exam = Exam::firstOrCreate(['exam_title' => 'General Knowledge Quiz', 'category_id' => $category->id]);

        $questions = [
            [
                'question_text' => 'What is the capital of France?',
                'question_type' => 'multiple_choice',
                'created_by' => 1,
                'points' => 1,
                'options' => [
                    ['text' => 'London', 'is_correct' => false],
                    ['text' => 'Berlin', 'is_correct' => false],
                    ['text' => 'Paris', 'is_correct' => true],
                    ['text' => 'Madrid', 'is_correct' => false],
                ]
            ],
            [
                'question_text' => 'Which planet is known as the Red Planet?',
                'question_type' => 'multiple_choice',
                'created_by' => 1,
                'points' => 1,
                'options' => [
                    ['text' => 'Earth', 'is_correct' => false],
                    ['text' => 'Mars', 'is_correct' => true],
                    ['text' => 'Jupiter', 'is_correct' => false],
                    ['text' => 'Venus', 'is_correct' => false],
                ]
            ],
        ];

        DB::beginTransaction();
        try {
            foreach ($questions as $qData) {
                $options = $qData['options'];
                unset($qData['options']);
                
                $questionId = DB::table('questions')->insertGetId([
                    ...$qData,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $questionId,
                    'order_number' => 0,
                    'points' => $qData['points'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($options as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_text' => $opt['text'],
                        'is_correct' => $opt['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            DB::commit();
            $this->command->info('General Knowledge Quiz seeded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error seeding General Knowledge Quiz: ' . $e->getMessage());
        }
    }
}
