<?php

namespace Database\Seeders;

use App\Models\StudentTestimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Abebe Kebede', 'Sara Tadesse', 'Daniel Mekonnen', 'Meron Hailu', 'Yonas Assefa'];
        $testimonials = [
            'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!',
            'I improved my Grade 8 scores significantly after using the study materials and practice exams here. Highly recommended!',
            'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.',
            'The daily quizzes keep me sharp and the progress tracking helps me see exactly where I need to improve. Best exam prep tool!',
            'I passed my job exam on the first try thanks to the comprehensive practice tests available on this platform. Very grateful!',
        ];
        $courses = ['Exit Exam', 'Grade 8', 'GAT', 'COC', 'Job Exam'];

        foreach ($names as $i => $name) {
            $user = User::create([
                'name' => $name,
                'email' => 'testimonial_' . $i . '_' . uniqid() . '@ofijan.com',
                'password' => bcrypt('password'),
            ]);
            StudentTestimonial::updateOrCreate(
                ['student_name' => $name, 'course_or_exam' => $courses[$i]],
                [
                    'student_id'    => $user->id,
                    'student_name'  => $name,
                    'testimonial'   => $testimonials[$i],
                    'rating'        => $i === 2 ? 4 : 5,
                    'is_approved'   => true,
                    'is_featured'   => $i < 3,
                    'course_or_exam'=> $courses[$i],
                ]
            );
        }
    }
}
