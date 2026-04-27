<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\QuestionOption;
        $batchSize = 500;
        $total = 0;

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'questions_options' => function (array $data) use ($validQuestionIds, &$batch, &$total, $batchSize) {
                $questionId = empty($data['question_id']) ? null : (int) $data['question_id'];

                // Skip options that reference non-existent questions
                if (!$questionId || !isset($validQuestionIds[$questionId])) {
                    return;
                }

                $batch[] = [
                    'id'          => (int) $data['id'],
                    'question_id' => $questionId,
                    'option_text' => empty($data['option']) ? '[Empty Option]' : $data['option'],
                    'is_correct'  => (bool) ($data['correct'] ?? false),
                ];

                // Flush in batches of 500
                if (count($batch) >= $batchSize) {
                    \Illuminate\Support\Facades\DB::table('question_options')->insertOrIgnore($batch);
                    $total += count($batch);
                    $batch = [];
                }
            }
        ]);

        // Insert any remaining records
        if (!empty($batch)) {
            \Illuminate\Support\Facades\DB::table('question_options')->insertOrIgnore($batch);
            $total += count($batch);
        }

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info("Question Options migrated successfully! Total inserted: {$total}");
    }
}
