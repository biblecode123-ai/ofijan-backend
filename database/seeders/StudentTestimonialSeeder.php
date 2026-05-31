<?php

namespace Database\Seeders;

use App\Models\StudentTestimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Abebe Kebede', 'Sara Tadesse', 'Daniel Mekonnen', 'Meron Hailu', 'Yonas Assefa'];
        $rows = [
            ['testimonial' => 'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!', 'rating' => 5, 'course' => 'Exit Exam', 'featured' => true],
            ['testimonial' => 'I improved my Grade 8 scores significantly after using the study materials and practice exams here. Highly recommended!', 'rating' => 5, 'course' => 'Grade 8', 'featured' => true],
            ['testimonial' => 'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.', 'rating' => 4, 'course' => 'GAT', 'featured' => true],
            ['testimonial' => 'The daily quizzes keep me sharp and the progress tracking helps me see exactly where I need to improve. Best exam prep tool!', 'rating' => 5, 'course' => 'COC', 'featured' => false],
            ['testimonial' => 'I passed my job exam on the first try thanks to the comprehensive practice tests available on this platform. Very grateful!', 'rating' => 5, 'course' => 'Job Exam', 'featured' => false],
        ];

        $users = DB::table('users')->take(5)->get();
        while ($users->count() < 5) {
            $i = $users->count();
            DB::table('users')->insert([
                'name'     => $names[$i],
                'email'    => 'testimonial_' . $i . '_' . uniqid() . '@ofijan.com',
                'password' => bcrypt('password'),
            ]);
            $users = DB::table('users')->take(5)->get();
        }

        foreach ($rows as $i => $r) {
            StudentTestimonial::updateOrCreate(
                ['student_name' => $names[$i], 'course_or_exam' => $r['course']],
                [
                    'student_id'    => $users[$i]->id,
                    'student_name'  => $names[$i],
                    'testimonial'   => $r['testimonial'],
                    'rating'        => $r['rating'],
                    'is_approved'   => true,
                    'is_featured'   => $r['featured'],
                    'course_or_exam'=> $r['course'],
                ]
            );
        }
    }
}
