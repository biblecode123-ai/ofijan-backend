<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feedback;
use App\Models\Exam;
use App\Models\User;

class FeedbackSeeder extends Seeder
{
    public function run()
    {
        $students = User::where('role', 'student')->get();
        $exams = Exam::all();
        
        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');
            return;
        }

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');
            return;
        }

        $comments = [
            "Great exam experience!",
            "Questions were challenging but fair.",
            "Good interface, easy to navigate.",
            "Would like more practice questions.",
            "The timer feature is very helpful.",
            "Overall satisfied with the platform.",
            "Excellent content quality.",
            "Needs more variety in topics.",
            "User-friendly design.",
            "Good preparation materials.",
        ];

        $feedbackEntries = [];
        foreach ($students as $student) {
            $randomExams = $exams->random(min(2, $exams->count()));
            foreach ($randomExams as $exam) {
                $feedbackEntries[] = [
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'rating' => rand(1, 5),
                    'comment' => $comments[rand(0, count($comments) - 1)],
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ];
            }
        }

        foreach (array_chunk($feedbackEntries, 50) as $chunk) {
            Feedback::insert($chunk);
        }
    }
}
