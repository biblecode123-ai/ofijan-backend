<?php

/**
 * Scratch seeder: create exactly one real exam with questions so the
 * student frontend can be verified end-to-end against the real backend.
 * Safe to run repeatedly (idempotent by names).
 */

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LocalExamSeeder extends Seeder
{
    public function run(): void
    {
        // Department with an exam category (exit-exam).
        $category = ExamCategory::firstOrCreate(
            ['slug' => 'exit-exam'],
            ['name' => 'Exit Exam', 'description' => 'Final exit examinations']
        );

        $dept = Department::firstOrCreate(
            ['slug' => 'computer-science'],
            [
                'name' => 'Computer Science',
                'exam_category_id' => $category->id,
            ]
        );

        // One demo student.
        $student = User::firstOrCreate(
            ['email' => 'student@demo.test'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('Password123!'),
                'department_id' => $dept->id,
                'role' => 'student',
            ]
        );

        // One real exam in the availability window.
        $exam = Exam::firstOrCreate(
            ['title' => 'Demo Exit Exam - OOP Basics'],
            [
                'slug' => Str::slug('Demo Exit Exam - OOP Basics'),
                'exam_category_id' => $category->id,
                'department_id' => $dept->id,
                'created_by' => $student->id,
                'description' => 'A short demo examination integrated for end-to-end verification.',
                'duration_minutes' => 15,
                'total_marks' => 10,
                'passing_marks' => 6,
                'start_time' => now()->subHour(),
                'end_time' => now()->addDays(7),
                'is_published' => true,
                'status' => 'published',
                'question_count' => 5,
                'max_attempts' => 1,
                'show_results_immediately' => true,
                'randomize_questions' => false,
                'requires_proctoring' => false,
                'exam_type' => 'real',
                'mode' => 'real',
            ]
        );

        // Five MCQ questions.
        $questions = [
            ['Which keyword is used to inherit a class in C++?', ['extends', 'inherits', 'public', 'interface'], 2],
            ['What is the time complexity of binary search?', ['O(n)', 'O(log n)', 'O(n^2)', 'O(1)'], 1],
            ['Which of these is NOT an OOP pillar?', ['Encapsulation', 'Inheritance', 'Compilation', 'Polymorphism'], 2],
            ['In Java, which collection cannot contain duplicates?', ['List', 'Set', 'Queue', 'Stack'], 1],
            ['What does SQL stand for?', ['Structured Query Language', 'Simple Query Language', 'Sequential Query Logic', 'Strong Query Language'], 0],
        ];

        foreach ($questions as $i => [$text, $options, $correct]) {
            Question::firstOrCreate(
                ['exam_id' => $exam->id, 'question_number' => $i + 1],
                [
                    'question_text' => $text,
                    'question_type' => 'mcq',
                    'options' => $options,
                    'correct_answer' => $options[$correct],
                    'marks' => 2,
                    'order' => $i + 1,
                ]
            );
        }

        $this->command?->info("Seeded demo student student@demo.test / Password123! and exam '{$exam->title}' (id {$exam->id}).");
    }
}