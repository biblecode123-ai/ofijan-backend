<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the five Construction Technology and Management (CoTM) exit-exam
 * past papers into the shared "Exit Exam" category for the CoTM department.
 *
 * Data source: database/seeders/data/cotm_exit_exams.json (parsed from the
 * original PDF/DOCX exam papers supplied by the department).
 *
 * Answer provenance:
 *  - "Wolaita Sodo University Model Exit Exam (CoTM Model Exam 100%)":
 *    official answer key printed in the paper.
 *  - The other four sets: answers documented by AI, not by an official key.
 *    Spot-check them before using these exams for graded practice.
 *
 * Idempotent: re-running replaces each exam's question set.
 *
 *   php artisan db:seed --class=COTMExitExamSeeder
 */
class COTMExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $dataFile = __DIR__ . '/data/cotm_exit_exams.json';
        if (!is_file($dataFile)) {
            $this->command->error('Missing data file: database/seeders/data/cotm_exit_exams.json');
            return;
        }

        $data = json_decode(file_get_contents($dataFile), true);
        if (!is_array($data) || empty($data['papers'])) {
            $this->command->error('cotm_exit_exams.json is invalid or contains no papers.');
            return;
        }

        // Exit exams live in the shared "Exit Exam" category (slug-based,
        // same convention as Academic/CivilEngineeringExitExamSeeder).
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'status' => 'active',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created exit-exam category (id ' . $categoryId . ').');
        }

        $deptName = 'Construction Technology and Management';
        $departmentId = DB::table('departments')
            ->where('name', $deptName)
            ->whereNull('deleted_at')
            ->value('id');
        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info("Created {$deptName} department (id {$departmentId}).");
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // questions.topic_id participates in topic listings (INNER JOIN), so
        // give every question a department topic instead of leaving it null.
        $topicId = DB::table('topics')->where('topic_name', $deptName)->value('id');
        if (!$topicId) {
            $topicId = DB::table('topics')->insertGetId([
                'topic_name' => $deptName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['papers'] as $paper) {
            $exam = Exam::updateOrCreate(
                ['exam_title' => $paper['exam_title']],
                [
                    'description' => $paper['description'],
                    'category_id' => $categoryId,
                    'department_id' => $departmentId,
                    'total_time' => 180,
                    'is_active' => true,
                    'created_by' => $userId,
                ]
            );

            DB::transaction(function () use ($exam, $paper, $topicId, $userId) {
                // Idempotent: drop the previous seed of this exam (options
                // cascade with their questions).
                $oldIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
                DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
                DB::table('questions')->whereIn('id', $oldIds)->delete();

                $order = 1;
                foreach ($paper['questions'] as $q) {
                    $correctIdx = ord(strtolower($q['answer'])) - 97;
                    $correctText = $q['options'][$correctIdx]['text'];

                    // Bank convention: questions.answer = correct option text,
                    // approved = 1, option labels unused.
                    $questionId = DB::table('questions')->insertGetId([
                        'topic_id' => $topicId,
                        'question_text' => $q['text'],
                        'question_type' => 'multiple_choice',
                        'answer' => $correctText,
                        'points' => 1,
                        'approved' => 1,
                        'created_by' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                        'explanation' => $q['explanation'] ?? null,
                    ]);

                    foreach ($q['options'] as $i => $opt) {
                        DB::table('question_options')->insert([
                            'question_id' => $questionId,
                            'option_text' => $opt['text'],
                            'is_correct' => ($i === $correctIdx) ? 1 : 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('exam_questions')->insert([
                        'exam_id' => $exam->id,
                        'question_id' => $questionId,
                        'order_number' => $order,
                        'points' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $order++;
                }
            });

            $count = DB::table('exam_questions')->where('exam_id', $exam->id)->count();
            $this->command->info("[{$paper['key']}] {$paper['exam_title']}: {$count} questions (exam #{$exam->id}).");
        }

        $this->command->info('CoTM exit-exam papers seeded successfully.');
    }
}
