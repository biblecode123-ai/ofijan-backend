<?php

namespace Database\Seeders;

use App\Models\StudentTestimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNull('deleted_at')
            ->take(20)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping StudentTestimonialSeeder.');
            return;
        }

        $testimonials = [
            ['testimonial' => 'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!', 'rating' => 5, 'course' => 'Exit Exam', 'featured' => true],
            ['testimonial' => 'I improved my Grade 8 scores significantly after using the study materials and practice exams here. Highly recommended!', 'rating' => 5, 'course' => 'Grade 8', 'featured' => true],
            ['testimonial' => 'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.', 'rating' => 4, 'course' => 'GAT', 'featured' => true],
            ['testimonial' => 'The daily quizzes keep me sharp and the progress tracking helps me see exactly where I need to improve. Best exam prep tool!', 'rating' => 5, 'course' => 'COC', 'featured' => false],
            ['testimonial' => 'I passed my job exam on the first try thanks to the comprehensive practice tests available on this platform. Very grateful!', 'rating' => 5, 'course' => 'Job Exam', 'featured' => false],
            ['testimonial' => 'The Grade 12 natural science materials are well organized. I felt fully prepared for my university entrance exam.', 'rating' => 4, 'course' => 'Grade 12 Natural', 'featured' => true],
            ['testimonial' => 'As a COC student, having all my department exams in one place is incredibly convenient. The interface is clean and easy to use.', 'rating' => 4, 'course' => 'COC', 'featured' => false],
            ['testimonial' => 'I use this platform every day for my freshman courses. The chapter-based structure makes it easy to follow along with lectures.', 'rating' => 5, 'course' => 'Freshman', 'featured' => true],
            ['testimonial' => 'The exit exam practice tests gave me the confidence I needed. I recommend this to every graduating student.', 'rating' => 5, 'course' => 'Exit Exam', 'featured' => false],
            ['testimonial' => 'Good platform overall. Would love to see more subjects added for Grade 11 social science students.', 'rating' => 3, 'course' => 'Grade 11 Social', 'featured' => false],
            ['testimonial' => 'The real exam mode is a game changer. It simulates the actual test environment perfectly. Helped me manage my time better.', 'rating' => 5, 'course' => 'Exit Exam', 'featured' => true],
            ['testimonial' => 'I have been using this for my GAT preparation and my practice scores have improved by 30%. Excellent resource!', 'rating' => 4, 'course' => 'GAT', 'featured' => false],
            ['testimonial' => 'The progress dashboard is very motivating. Seeing my improvement over time keeps me going. Love the gamification features!', 'rating' => 5, 'course' => 'Grade 10', 'featured' => false],
            ['testimonial' => 'Very helpful for my Grade 12 social track. The economics and history question banks are comprehensive.', 'rating' => 4, 'course' => 'Grade 12 Social', 'featured' => false],
            ['testimonial' => 'I shared this app with my entire class and now we all use it to prepare for exams together. Great study companion!', 'rating' => 5, 'course' => 'Grade 9', 'featured' => true],
            ['testimonial' => 'Solid platform for university students. The COC department exams are particularly well curated.', 'rating' => 4, 'course' => 'COC', 'featured' => false],
            ['testimonial' => 'I was struggling with physics until I found the practice sets here. The explanations after each question really help.', 'rating' => 4, 'course' => 'Grade 12 Natural', 'featured' => false],
            ['testimonial' => 'Best free exam preparation tool in Ethiopia. The variety of question categories is impressive.', 'rating' => 5, 'course' => 'Exit Exam', 'featured' => true],
            ['testimonial' => 'The job exam section helped me land my current position. Thank you Ofijan team!', 'rating' => 5, 'course' => 'Job Exam', 'featured' => false],
            ['testimonial' => 'Decent app. Works well on mobile. I wish the offline mode was available though.', 'rating' => 3, 'course' => 'Grade 8', 'featured' => false],
        ];

        $now = now();
        $rows = [];

        foreach ($testimonials as $index => $t) {
            $student = $students[$index % $students->count()];

            $rows[] = [
                'student_id' => $student->id,
                'testimonial' => $t['testimonial'],
                'rating' => $t['rating'],
                'is_approved' => true,
                'is_featured' => $t['featured'],
                'student_name' => $student->name,
                'student_avatar' => null,
                'course_or_exam' => $t['course'],
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('student_testimonials')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' student testimonials linked to real users.');
    }
}
