<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DataIntegritySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Enforcing data constraints...');

        // 1. Force all exams to relate with "Exit Exam" category (ID 5)
        $exitExamCategoryId = 5;
        DB::table('exams')->update(['category_id' => $exitExamCategoryId]);
        $this->command->info('✅ All exams are now related to the Exit Exam category.');

        // 2. Ensure all topics have at least one question
        $topicsWithoutQuestions = DB::table('topics')
            ->leftJoin('questions', 'topics.id', '=', 'questions.topic_id')
            ->whereNull('questions.id')
            ->select('topics.id', 'topics.department_id')
            ->get();

        $questionsToInsert = [];
        foreach ($topicsWithoutQuestions as $topic) {
            $questionsToInsert[] = [
                'topic_id' => $topic->id,
                'department_id' => $topic->department_id ?? 1,
                'created_by' => 1,
                'exam_id' => 1,
                'question_text' => 'Dummy question for topic ' . $topic->id,
                'question_type' => 'multiple_choice',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($questionsToInsert)) {
            // Insert in chunks to avoid memory issues
            foreach (array_chunk($questionsToInsert, 500) as $chunk) {
                DB::table('questions')->insert($chunk);
            }
            $this->command->info('✅ Added dummy questions to ' . count($questionsToInsert) . ' topics that had none.');
        } else {
            $this->command->info('✅ All topics already have at least one question.');
        }

        // 3. Ensure all questions have exactly 4 question options
        $this->command->info('Checking question options constraint (this may take a moment)...');
        
        $questions = DB::table('questions')->select('id')->pluck('id');
        $optionsByQuestion = DB::table('question_options')
            ->select('question_id', DB::raw('count(*) as total'))
            ->groupBy('question_id')
            ->pluck('total', 'question_id')
            ->toArray();

        $optionsToInsert = [];
        $optionsToDelete = [];

        foreach ($questions as $questionId) {
            $count = $optionsByQuestion[$questionId] ?? 0;

            if ($count > 4) {
                // We need to delete extras
                $extras = DB::table('question_options')
                    ->where('question_id', $questionId)
                    ->orderBy('id', 'desc')
                    ->limit($count - 4)
                    ->pluck('id')
                    ->toArray();
                $optionsToDelete = array_merge($optionsToDelete, $extras);
            } elseif ($count < 4) {
                // We need to add missing
                $missing = 4 - $count;
                for ($i = 0; $i < $missing; $i++) {
                    $optionsToInsert[] = [
                        'question_id' => $questionId,
                        'option_text' => 'Dummy Option ' . ($i + 1),
                        'is_correct' => ($count == 0 && $i == 0) ? 1 : 0, // ensure at least one correct if none existed
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        if (!empty($optionsToDelete)) {
            foreach (array_chunk($optionsToDelete, 1000) as $chunk) {
                DB::table('question_options')->whereIn('id', $chunk)->delete();
            }
            $this->command->info('✅ Removed ' . count($optionsToDelete) . ' extra question options.');
        }

        if (!empty($optionsToInsert)) {
            foreach (array_chunk($optionsToInsert, 1000) as $chunk) {
                DB::table('question_options')->insert($chunk);
            }
            $this->command->info('✅ Added ' . count($optionsToInsert) . ' missing question options.');
        }
        
        if (empty($optionsToDelete) && empty($optionsToInsert)) {
            $this->command->info('✅ All questions already have exactly 4 options.');
        }

        // 4. Ensure all questions have an exam_id (assign to default exam 1 if null)
        $orphanedQuestionsCount = DB::table('questions')->whereNull('exam_id')->count();
        if ($orphanedQuestionsCount > 0) {
            DB::table('questions')->whereNull('exam_id')->update(['exam_id' => 1]);
            $this->command->info("✅ Assigned $orphanedQuestionsCount orphaned questions to default exam ID 1.");
        }

        // 5. Sync exam_questions pivot table
        $this->command->info('Syncing exam_questions pivot table...');
        if (\Illuminate\Support\Facades\Schema::hasTable('exam_questions')) {
            $unpivotedQuestions = DB::table('questions')
                ->whereNotNull('exam_id')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('exam_questions')
                        ->whereRaw('exam_questions.question_id = questions.id')
                        ->whereRaw('exam_questions.exam_id = questions.exam_id');
                })
                ->select('id as question_id', 'exam_id', 'order_number', 'points')
                ->get();

            if ($unpivotedQuestions->isNotEmpty()) {
                $pivotData = $unpivotedQuestions->map(function ($q) {
                    return [
                        'exam_id' => $q->exam_id,
                        'question_id' => $q->question_id,
                        'order_number' => $q->order_number ?? 0,
                        'points' => $q->points ?? 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->toArray();

                foreach (array_chunk($pivotData, 1000) as $chunk) {
                    DB::table('exam_questions')->insertOrIgnore($chunk);
                }
                $this->command->info('✅ Synced ' . count($pivotData) . ' questions to the exam_questions pivot table.');
            } else {
                $this->command->info('✅ All questions are already synced to the pivot table.');
            }
        }
    }
}
