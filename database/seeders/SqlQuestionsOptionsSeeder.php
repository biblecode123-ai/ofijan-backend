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
        // Pre-fetch all valid question IDs to skip orphaned options
        $validQuestionIds = \App\Models\Question::pluck('id')->flip()->toArray();

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'questions_options' => function (array $data) use ($validQuestionIds) {
                $questionId = empty($data['question_id']) ? null : (int) $data['question_id'];

                // Skip options that reference non-existent questions
                if (!$questionId || !isset($validQuestionIds[$questionId])) {
                    return;
                }

                QuestionOption::withoutEvents(function () use ($data, $questionId) {
                    QuestionOption::updateOrCreate(
                        ['id' => $data['id']],
                        [
                            'question_id' => $questionId,
                            'option_text'  => empty($data['option']) ? '[Empty Option]' : $data['option'],
                            'is_correct'   => (bool) ($data['correct'] ?? false),
                        ]
                    );
                });
            }
        ]);

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $count = \App\Models\QuestionOption::count();
        $this->command->info("Question Options migrated successfully! Total: {$count}");
    }
}
