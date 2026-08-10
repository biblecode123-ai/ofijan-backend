<?php

namespace Database\Seeders\Quiz;

use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Models\QuizEngine\League;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizLeaderboard;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class QuizFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first(); // Assuming at least one user exists
        $createdBy = $admin ? $admin->id : 1;

        // 1. Create Sample Leagues
        League::create(['name' => 'Bronze', 'slug' => 'bronze', 'tier_order' => 1, 'min_xp' => 0, 'is_active' => true]);
        League::create(['name' => 'Silver', 'slug' => 'silver', 'tier_order' => 2, 'min_xp' => 1000, 'is_active' => true]);
        League::create(['name' => 'Gold', 'slug' => 'gold', 'tier_order' => 3, 'min_xp' => 5000, 'is_active' => true]);

        // 2. Create Sample Quizzes
        $quiz1 = Quiz::create([
            'title' => 'General Knowledge Quiz 1',
            'description' => 'A fun quiz to test your general knowledge.',
            'status' => Quiz::STATUS_PUBLISHED,
            'published_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(7),
            'duration_minutes' => 30,
            'created_by' => $createdBy,
            'league_id' => League::where('slug', 'bronze')->first()->id,
        ]);

        $quiz2 = Quiz::create([
            'title' => 'Science Quiz 1',
            'description' => 'Test your science knowledge.',
            'status' => Quiz::STATUS_PUBLISHED,
            'published_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addDays(7),
            'duration_minutes' => 45,
            'created_by' => $createdBy,
            'league_id' => League::where('slug', 'silver')->first()->id,
        ]);

        // 3. Create Sample Questions
        $questions = [
            [
                'text' => 'What is the capital of France?',
                'type' => 'multiple_choice',
                'explanation' => 'Paris is the capital of France.',
                'options' => [
                    ['text' => 'Paris', 'is_correct' => true],
                    ['text' => 'London', 'is_correct' => false],
                    ['text' => 'Berlin', 'is_correct' => false],
                ]
            ],
            [
                'text' => 'Write a short summary of the theory of relativity.',
                'type' => 'essay',
                'explanation' => 'Theory of relativity overview...',
            ],
        ];

        foreach ($questions as $i => $qData) {
            $question = Question::create([
                'question_text' => $qData['text'],
                'question_type' => $qData['type'],
                'created_by' => $createdBy,
                'approved' => true,
                'explanation' => $qData['explanation'],
                'difficulty' => 'easy',
                'points' => 10,
            ]);

            if ($qData['type'] === 'multiple_choice' && isset($qData['options'])) {
                foreach ($qData['options'] as $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $option['text'],
                        'is_correct' => $option['is_correct'],
                        'option_label' => Str::random(1),
                    ]);
                }
            }

            // 4. Link Questions to Quizzes
            QuizQuestion::create([
                'quiz_id' => $quiz1->id,
                'question_id' => $question->id,
                'position' => $i + 1,
                'points' => 10,
            ]);

            QuizQuestion::create([
                'quiz_id' => $quiz2->id,
                'question_id' => $question->id,
                'position' => $i + 1,
                'points' => 10,
            ]);
        }

        // 5. Create Sample Leaderboard Entries
        $user = User::inRandomOrder()->first() ?? $admin;
        
        QuizLeaderboard::create([
            'user_id' => $user->id,
            'total_points' => 100,
            'correct_answers' => 10,
            'incorrect_answers' => 0,
            'quizzes_attempted' => 1,
            'accuracy_rate' => 100.00,
            'period_start' => Carbon::now()->startOfWeek(),
            'period_end' => Carbon::now()->endOfWeek(),
            'period_type' => 'weekly',
            'rank' => 1,
        ]);
    }
