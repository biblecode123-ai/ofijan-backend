<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionFeedbackSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNull('deleted_at')
            ->take(15)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping QuestionFeedbackSeeder.');
            return;
        }

        $questionCount = DB::table('questions')->count();
        if ($questionCount === 0) {
            $this->command->warn('No questions found. Skipping QuestionFeedbackSeeder.');
            return;
        }

        $questionIds = DB::table('questions')->pluck('id')->toArray();

        $feedbackTypes = ['wrong_answer', 'unclear', 'typo', 'difficult', 'easy', 'other'];

        $comments = [
            'wrong_answer' => [
                'The correct answer should be different based on the latest curriculum.',
                'I believe the marked answer is incorrect. Please verify.',
                'This answer contradicts what was taught in class.',
                'The answer key seems wrong for this question.',
            ],
            'unclear' => [
                'The question is ambiguous and could have multiple interpretations.',
                'It is not clear what is being asked here.',
                'The wording of this question is confusing.',
                'Needs better phrasing to avoid misunderstanding.',
            ],
            'typo' => [
                'There is a spelling error in the question text.',
                'Option B has a typo that changes its meaning.',
                'Minor grammatical errors in the question.',
                'Please check for formatting issues.',
            ],
            'difficult' => [
                'This question is much harder than others at this level.',
                'The concept tested here is beyond the expected difficulty.',
                'Consider adding a hint or simplifying the question.',
                'Very challenging question, took me a long time.',
            ],
            'easy' => [
                'This question is too straightforward for this exam level.',
                'Could use a more challenging variant.',
                'Too easy compared to the actual exam difficulty.',
                'The answer is immediately obvious.',
            ],
            'other' => [
                'Great question, very relevant to the topic.',
                'Could benefit from a diagram or image.',
                'The explanation after answering was very helpful.',
                'This question style should be used more often.',
            ],
        ];

        $now = now();
        $rows = [];

        foreach ($students as $studentIndex => $student) {
            $feedbackCount = rand(1, 3);

            for ($i = 0; $i < $feedbackCount; $i++) {
                $feedbackType = $feedbackTypes[array_rand($feedbackTypes)];
                $questionId = $questionIds[array_rand($questionIds)];
                $possibleComments = $comments[$feedbackType];

                $rows[] = [
                    'user_id' => $student->id,
                    'question_id' => $questionId,
                    'exam_attempt_id' => null,
                    'feedback_type' => $feedbackType,
                    'comment' => $possibleComments[array_rand($possibleComments)],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('question_feedback')->insert($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' question feedback records from real users.');
    }
}
