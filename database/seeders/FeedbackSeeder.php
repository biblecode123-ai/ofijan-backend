<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feedback;
use App\Models\Exam;
use App\Models\User;
use Faker\Factory;
use Carbon\Carbon;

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

        $faker = Factory::create();

        $positiveComments = [
            "Great exam experience, very helpful!",
            "Questions were challenging but fair.",
            "Good interface, easy to navigate.",
            "The timer feature is very helpful for pacing.",
            "Overall satisfied with the platform so far.",
            "Excellent content quality.",
            "Helped me prepare perfectly for my real test.",
        ];

        $mixedComments = [
            "Would like more practice questions.",
            "Needs more variety in topics.",
            "Some questions didn't load images properly for me.",
            "Good, but could be faster.",
        ];

        $feedbackEntries = [];
        foreach ($students as $student) {
            // Pick a random number of exams for this student to have taken and reviewed
            $randomExams = $exams->random(min(rand(1, 4), $exams->count()));
            foreach ($randomExams as $exam) {
                $rating = $faker->biasedNumberBetween(1, 5, 'sqrt'); // higher weights towards 4/5 generally
                
                $comment = null;
                if ($faker->boolean(70)) { // 70% chance of leaving a comment
                    if ($rating >= 4) {
                        $comment = $faker->randomElement($positiveComments) . " " . $faker->sentence(3);
                    } elseif ($rating == 3) {
                        $comment = $faker->randomElement($mixedComments);
                    } else {
                        $comment = $faker->realText(50);
                    }
                }

                $feedbackEntries[] = [
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'rating' => $rating,
                    'comment' => $comment,
                    'created_at' => Carbon::now()->subDays(rand(1, 60)),
                    'updated_at' => Carbon::now()->subDays(rand(1, 60)),
                ];
            }
        }

        foreach (array_chunk($feedbackEntries, 50) as $chunk) {
            Feedback::insert($chunk);
        }
    }
}
