<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineering2013QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::where('title', 'Civil Engineering 2013 - ISRO')->first();
        if (!$exam) return;

        DB::beginTransaction();
        try {
            $questions = [
                ['text' => 'A cohesive soil yields a maximum dry density of 18kN/m³ during a standard proctor compaction test. If the specific gravity is 2.65, what would be its void ratio? (Adopt unit of water as 10kN/m³)', 'options' => ['0.5523', '0.4722', '0.7121', '0.5835'], 'answer' => 0],
                ['text' => 'A footing 2m x 1m exerts a uniform pressure of 150kN/m² on the soil. Assuming a load dispersion of 2 vertical to 1 horizontal, the average vertical stress in (kN/m²) at 1.0m below the footing is', 'options' => ['50', '75', '80', '100'], 'answer' => 1],
                // ...
            ];

            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'exam_id' => $exam->id,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'topic_id' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $index => $option) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_text' => $option,
                        'is_correct' => ($index === $q['answer']),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
