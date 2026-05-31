<?php

namespace Database\Seeders;

use App\Models\StudentTestimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::inRandomOrder()->take(5)->get();
        while ($users->count() < 5) {
            User::factory()->create();
            $users = User::inRandomOrder()->take(5)->get();
        }

        $names = ['Abebe Kebede', 'Sara Tadesse', 'Daniel Mekonnen', 'Meron Hailu', 'Yonas Assefa'];
        $data = [
            ['testimonial' => 'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!', 'rating' => 5, 'course_or_exam' => 'Exit Exam'],
            ['testimonial' => 'I improved my Grade 8 scores significantly after using the study materials and practice exams here. Highly recommended!', 'rating' => 5, 'course_or_exam' => 'Grade 8'],
            ['testimonial' => 'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.', 'rating' => 4, 'course_or_exam' => 'GAT'],
            ['testimonial' => 'The daily quizzes keep me sharp and the progress tracking helps me see exactly where I need to improve. Best exam prep tool!', 'rating' => 5, 'course_or_exam' => 'COC'],
            ['testimonial' => 'I passed my job exam on the first try thanks to the comprehensive practice tests available on this platform. Very grateful!', 'rating' => 5, 'course_or_exam' => 'Job Exam'],
        ];

        foreach ($data as $i => $item) {
            StudentTestimonial::updateOrCreate(
                ['student_name' => $names[$i], 'course_or_exam' => $item['course_or_exam']],
                [
                    'student_id'   => $users[$i]->id,
                    'student_name' => $names[$i],
                    'testimonial'  => $item['testimonial'],
                    'rating'       => $item['rating'],
                    'is_approved'  => true,
                    'is_featured'  => $i < 3,
                    'course_or_exam' => $item['course_or_exam'],
                ]
            );
        }
    }
}
