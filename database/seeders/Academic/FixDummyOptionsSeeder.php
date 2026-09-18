<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixDummyOptionsSeeder extends Seeder
{
    /**
     * Export questions with dummy options to a file for manual review
     */
    public function run(): void
    {
        $this->command->info('Finding questions with issues (dummy options, missing explanations, missing topics)...');

        // Find all questions that have dummy options OR missing explanation OR missing topic
        $questionsWithIssues = DB::table('questions')
            ->leftJoin('question_options', 'questions.id', '=', 'question_options.question_id')
            ->leftJoin('topics', 'questions.topic_id', '=', 'topics.id')
            ->where(function ($query) {
                $query->where('question_options.option_text', 'like', 'Dummy Option%')
                      ->orWhereNull('questions.explanation')
                      ->orWhere('questions.explanation', '')
                      ->orWhereNull('questions.topic_id')
                      ->orWhere('questions.topic_id', 0);
            })
            ->select(
                'questions.id',
                'questions.question_text',
                'questions.question_type',
                'questions.topic_id',
                'questions.explanation',
                'topics.topic_name as topic_name'
            )
            ->distinct()
            ->get();

        if ($questionsWithIssues->isEmpty()) {
            $this->command->info('✅ No questions with issues found.');
            return;
        }

        $this->command->info('Found ' . $questionsWithIssues->count() . ' questions with issues.');

        // Export to a CSV file for manual review
        $csvFile = fopen(database_path('seeders/questions_needing_fix.csv'), 'w');
        
        // Write CSV header
        fputcsv($csvFile, [
            'Question ID',
            'Question Text',
            'Question Type',
            'Topic ID',
            'Topic Name',
            'Explanation',
            'Option 1',
            'Option 2',
            'Option 3',
            'Option 4',
            'Correct Option'
        ]);

        foreach ($questionsWithIssues as $question) {
            // Get current options for this question
            $currentOptions = DB::table('question_options')
                ->where('question_id', $question->id)
                ->orderBy('id')
                ->pluck('option_text', 'is_correct')
                ->toArray();

            // Write to CSV
            fputcsv($csvFile, [
                $question->id,
                $question->question_text,
                $question->question_type,
                $question->topic_id,
                $question->topic_name ?? '',
                $question->explanation ?? '',
                $currentOptions[0] ?? '',
                $currentOptions[1] ?? '',
                $currentOptions[2] ?? '',
                $currentOptions[3] ?? '',
                array_search(1, $currentOptions) ?? ''
            ]);
        }

        fclose($csvFile);

        $this->command->info('✅ Exported questions to: database/seeders/questions_needing_fix.csv');
        $this->command->info('⚠️  Please review the CSV file and:');
        $this->command->info('   - Add real options (replace Dummy Option)');
        $this->command->info('   - Add explanation for questions without one');
        $this->command->info('   - Assign correct topic ID for questions without topic');
        $this->command->info('⚠️  After filling in the data, run: php artisan db:seed --class=Database\\Seeders\\Academic\\ImportQuestionFixesSeeder');
    }
}
