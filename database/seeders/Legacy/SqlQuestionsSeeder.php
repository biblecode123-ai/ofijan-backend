<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Question;
use App\Models\Exam;
use Illuminate\Database\Eloquent\Factories\Sequence;

class SqlQuestionsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'questions' => function (array $data) {
                // Map legacy type to Laravel type
                $typeMap = [
                    1 => 'multiple_choice',
                    2 => 'essay',
                    3 => 'blank',
                    4 => 'matching',
                ];

                $questionType = $typeMap[$data['type']] ?? 'multiple_choice';

                // Create the question. question_text, explanation, etc are already encrypted in old DB.
                // Laravel's 'encrypted' cast will handle them if they are in the correct format.
                Question::withoutEvents(function () use ($data, $questionType) {
                    Question::updateOrCreate(
                        ['id' => $data['id']],
                        [
                            'exam_id' => empty($data['exam_id']) ? null : $data['exam_id'],
                            'created_by' => empty($data['teacher_id']) ? 1 : $data['teacher_id'],
                            'question_text' => empty($data['question_text']) ? '[Empty Question]' : $data['question_text'], // Already encrypted in dump
                            'question_type' => $questionType,
                            'points' => empty($data['grade']) ? 1 : (int)$data['grade'],
                            'explanation' => $data['answer_description'], // Already encrypted in dump
                            'topic_id' => empty($data['topic_id']) ? 1 : $data['topic_id'],
                            'approved' => true,
                            'order_number' => 0, // Fallback
                            'created_at' => empty($data['created_at']) ? now() : $data['created_at'],
                            'updated_at' => empty($data['updated_at']) ? now() : $data['updated_at'],
                            'deleted_at' => empty($data['deleted_at']) ? null : $data['deleted_at'],
                        ]
                    );
                });
            }
        ]);

        $this->command->info("Questions migrated successfully!");
    }
}
