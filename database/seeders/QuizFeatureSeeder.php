<?php

namespace Database\Seeders;

use App\Models\ExamCategory;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuizLeaderboard;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Ensure a user exists to be the creator
        $user = User::factory()->create();

        // 2. Create exam category
        $category = ExamCategory::factory()->create(['name' => 'Daily Quiz', 'slug' => 'daily-quiz']);

        // 3. Create exam
        $exam = Exam::factory()->create([
            'exam_title' => 'Daily Challenge',
            'category_id' => $category->id,
            'created_by' => $user->id,
            'is_active' => true,
        ]);

        // 4. Create questions
        for ($i = 1; $i <= 5; $i++) {
            Question::create([
                'question_text' => "Sample Question $i",
                'question_type' => 'multiple-choice',
                'created_by' => $user->id,
                'approved' => true,
                'points' => 10,
                'exam_id' => $exam->id, // This will trigger the pivot creation in Question::created
            ]);
        }

        // 5. Create leaderboard entries
        QuizLeaderboard::create([
            'user_id' => $user->id,
            'total_points' => 100,
            'correct_answers' => 10,
            'incorrect_answers' => 0,
            'quizzes_attempted' => 1,
            'accuracy_rate' => 100.00,
            'period_start' => now()->startOfDay(),
            'period_end' => now()->endOfDay(),
            'period_type' => 'daily',
            'rank' => 1,
        ]);
    }
}
