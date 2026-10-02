<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceDesignAnalysisSeeder extends Seeder
{
    public function run(): void
    {
        // Resolve Exit Exam category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (! $categoryId) {
            $categoryId = DB::table('exam_categories')->where('topic_name', 'Exit Exam')->value('id');
        }
        if (! $categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Resolve Computer Science department
        $csDeptId = DB::table('departments')->where('topic_name', 'Computer Science')->whereNull('deleted_at')->value('id');
        if (! $csDeptId) {
            $csDeptId = DB::table('departments')->where('topic_name', 'Computer Science')->value('id');
        }
        if (! $csDeptId) {
            $csDeptId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // Create or update exam record
        $examTitle = 'Computer Science Design and Analysis of Algorithms Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
            DB::table('exams')->where('id', $examId)->update([
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Design and Analysis of Algorithms exam.',
                'total_time' => 120,
                'is_active' => 1,
                'updated_at' => now(),
            ]);
        } else {
            $examId = DB::table('exams')->insertGetId([
                'exam_title' => $examTitle,
                'category_id' => $categoryId,
                'department_id' => $csDeptId,
                'description' => 'Design and Analysis of Algorithms exam.',
                'total_time' => 120,
                'is_active' => 1,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Remove old questions for idempotency
        $existingQIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        if ($existingQIds->isNotEmpty()) {
            DB::table('exam_questions')->where('exam_id', $examId)->delete();
            DB::table('question_options')->whereIn('question_id', $existingQIds)->delete();
            DB::table('questions')->whereIn('id', $existingQIds)->delete();
        }

        $questions = [
            // ... (Insert the 50 question arrays here as previously defined) ...
        ];

        $order = 1;
        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'],
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => $order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $order++;
        }
    }
}
?>

