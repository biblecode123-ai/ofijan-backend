<?php

namespace Database\Seeders;

use App\Models\StudentTestimonial;
use Illuminate\Database\Seeder;

class StudentTestimonialSeeder extends Seeder
{
    /**
     * Seed the student_testimonials table with sample approved testimonials.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'student_id'    => null,
                'student_name'  => 'Abebe Kebede',
                'testimonial'   => 'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!',
                'rating'        => 5,
                'is_approved'   => true,
                'is_featured'   => true,
                'course_or_exam'=> 'Exit Exam',
            ],
            [
                'student_id'    => null,
                'student_name'  => 'Sara Tadesse',
                'testimonial'   => 'I improved my Grade 8 scores significantly after using the study materials and practice exams here. Highly recommended!',
                'rating'        => 5,
                'is_approved'   => true,
                'is_featured'   => true,
                'course_or_exam'=> 'Grade 8',
            ],
            [
                'student_id'    => null,
                'student_name'  => 'Daniel Mekonnen',
                'testimonial'   => 'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.',
                'rating'        => 4,
                'is_approved'   => true,
                'is_featured'   => true,
                'course_or_exam'=> 'GAT',
            ],
            [
                'student_id'    => null,
                'student_name'  => 'Meron Hailu',
                'testimonial'   => 'The daily quizzes keep me sharp and the progress tracking helps me see exactly where I need to improve. Best exam prep tool!',
                'rating'        => 5,
                'is_approved'   => true,
                'is_featured'   => false,
                'course_or_exam'=> 'COC',
            ],
            [
                'student_id'    => null,
                'student_name'  => 'Yonas Assefa',
                'testimonial'   => 'I passed my job exam on the first try thanks to the comprehensive practice tests available on this platform. Very grateful!',
                'rating'        => 5,
                'is_approved'   => true,
                'is_featured'   => false,
                'course_or_exam'=> 'Job Exam',
            ],
        ];

        foreach ($testimonials as $data) {
            StudentTestimonial::updateOrCreate(
                ['student_name' => $data['student_name'], 'course_or_exam' => $data['course_or_exam']],
                $data
            );
        }
    }
}
