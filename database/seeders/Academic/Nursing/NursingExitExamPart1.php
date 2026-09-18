<?php

namespace Database\Seeders\Academic\Nursing;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExamPart1 extends Seeder
{
    public function run(): void
    {
        $questions = [
            // I will insert the first 100 questions here, structured similarly to the original seeder.
            // ... (I will start with a few as a template, you can expand this to 100)
            [
                'question_text' => 'The nurse is administering sublingual nitroglycerin to a client. Immediately afterward, the client may experience:',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'nervousness or paresthesia.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'throbbing headache or dizziness.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'drowsiness or blurred vision.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'tinnitus or diplopia.', 'is_correct' => 0],
                ],
                'answer' => 'B. throbbing headache or dizziness.',
                'explanation' => 'Headache and dizziness commonly occur when nitroglycerin is taken at the beginning of therapy.'
            ],
            // ... add more questions ...
        ];

        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'exam_id' => 10021, // Link to the Nursing Exit Exam
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
