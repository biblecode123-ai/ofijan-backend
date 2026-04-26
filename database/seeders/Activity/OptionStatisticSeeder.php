<?php

namespace Database\Seeders\Activity;

use App\Models\OptionStatistic;
use App\Models\Question;
use Illuminate\Database\Seeder;

class OptionStatisticSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $questions = Question::all();

        if ($questions->isEmpty()) {
            $this->command->warn('No questions found. Please run QuestionSeeder first.');

            return;
        }

        foreach ($questions as $question) {
            $options = $question->options()->get();

            if ($options->isEmpty()) {
                continue;
            }

            // Generate selection counts for each option
            // Total selections should add up to something reasonable
            $totalSelections = rand(30, 150);

            foreach ($options as $option) {
                // Correct options get selected more often
                $baseCount = $option->is_correct ? rand(20, 60) : rand(5, 25);
                $selectedCount = min($baseCount, $totalSelections);
                $totalSelections -= $selectedCount;

                // Ensure at least 1 selection per option if it's correct
                if ($option->is_correct && $selectedCount < 1) {
                    $selectedCount = 1;
                }

                OptionStatistic::firstOrCreate(
                    [
                        'question_id' => $question->id,
                        'option_id' => $option->id,
                    ],
                    [
                        'selected_count' => $selectedCount,
                    ]
                );
            }
        }

        $this->command->info('Option statistics seeded successfully!');
    }
}
