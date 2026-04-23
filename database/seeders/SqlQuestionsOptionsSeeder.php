<?php

namespace Database\Seeders;

use App\Models\QuestionOption;

class SqlQuestionsOptionsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'questions_options' => function (array $data) {
                QuestionOption::withoutEvents(function () use ($data) {
                    // Many-to-One with Question
                    QuestionOption::updateOrCreate(
                        ['id' => $data['id']],
                        [
                            'question_id' => empty($data['question_id']) ? null : $data['question_id'],
                            'option_text' => empty($data['option']) ? '[Empty Option]' : $data['option'], // Handled by Model Encryption
                            'is_correct' => (bool) ($data['correct'] ?? false),
                        ]
                    );
                });
            }
        ]);

        $this->command->info("Question Options migrated successfully!");
    }
}
