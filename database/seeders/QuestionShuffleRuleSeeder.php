<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionShuffleRule;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionShuffleRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@ofijan.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // Get some exams and questions
        $exam = Exam::first();
        $questions = Question::where('question_type', 'multiple_choice')->take(5)->get();

        foreach ($questions as $index => $question) {
            $strategy = ['random', 'weighted', 'pattern', 'fixed'][$index % 4];
            
            QuestionShuffleRule::updateOrCreate(
                ['exam_id' => $exam->id, 'question_id' => $question->id],
                [
                    'shuffle_options' => true,
                    'shuffle_strategy' => $strategy,
                    'shuffle_notes' => "Advanced shuffle using {$strategy} strategy",
                    'created_by' => $admin->id,
                    // Add advanced MCQ controls based on strategy
                    $this->getAdvancedShuffleConfig($strategy, $index),
                ]
            );
        }

        $this->command->info('Question shuffle rules seeded successfully!');
    }

    /**
     * Get advanced shuffle configuration based on strategy.
     */
    private function getAdvancedShuffleConfig(string $strategy, int $index): array
    {
        $config = [];

        switch ($strategy) {
            case 'random':
                $config = [
                    'position_constraints' => [
                        '0' => ['is_correct' => false], // Correct answer never first
                        '3' => ['exclude_from_last' => true], // Wrong answer never last
                    ],
                    'fixed_positions' => [
                        ($index * 10 + 101) => 0, // Fix first option position
                    ],
                ];
                break;

            case 'weighted':
                $config = [
                    'shuffle_weights' => [
                        ($index * 10 + 101) => 3, // Higher weight for specific options
                        ($index * 10 + 102) => 2,
                        ($index * 10 + 103) => 1,
                        ($index * 10 + 104) => 4,
                    ],
                    'position_constraints' => [
                        '1' => ['min_position' => 1], // Minimum position constraint
                    ],
                ];
                break;

            case 'pattern':
                $config = [
                    'position_patterns' => [
                        '0' => ['style' => 'bold'], // First option bold
                        '2' => ['prefix' => '★'], // Third option gets star
                    ],
                    'preserve_relative_order' => true,
                ];
                break;

            case 'fixed':
                $config = [
                    'choice_positions' => [
                        ($index * 10 + 101) => 0, // Exact position control
                        ($index * 10 + 102) => 2,
                        ($index * 10 + 103) => null, // Can be shuffled
                        ($index * 10 + 104) => 3,
                    ],
                    'enable_adaptive_shuffling' => false,
                ];
                break;
        }

        return $config;
    }
}
