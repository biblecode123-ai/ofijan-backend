<?php

namespace Database\Seeders;

use App\Models\StudentTestimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentTestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $studentRoleId = DB::table('roles')->where('slug', 'student')->value('id') ?? 4;

        $students = DB::table('users')->where('role_id', $studentRoleId)->take(5)->get();

        while ($students->count() < 5) {
            $i = $students->count();
            $names = ['Abebe Kebede', 'Sara Tadesse', 'Daniel Mekonnen', 'Meron Hailu', 'Yonas Assefa'];
            DB::table('users')->insert([
                'name'     => $names[$i],
                'email'    => 'testimonial_' . $i . '_' . uniqid() . '@ofijan.com',
                'password' => bcrypt('password'),
                'role_id'  => $studentRoleId,
            ]);
            $students = DB::table('users')->where('role_id', $studentRoleId)->take(5)->get();
        }

        $data = [
            ['name' => $students[0]->name, 'testimonial' => 'This platform helped me prepare for my exit exam efficiently. The practice questions were very close to the actual exam!', 'rating' => 5, 'course' => 'Exit Exam', 'featured' => true],
            ['name' => $students[1]->name, 'testimonial' => 'I improved my Grade 8 scores significantly after using the study materials and practice exams here. Highly recommended!', 'rating' => 5, 'course' => 'Grade 8', 'featured' => true],
            ['name' => $students[2]->name, 'testimonial' => 'Great variety of exams and the gaming mode makes studying fun. My confidence has grown a lot since I started practicing here.', 'rating' => 4, 'course' => 'GAT', 'featured' => true],
            ['name' => $students[3]->name, 'testimonial' => 'The daily quizzes keep me sharp and the progress tracking helps me see exactly where I need to improve. Best exam prep tool!', 'rating' => 5, 'course' => 'COC', 'featured' => false],
            ['name' => $students[4]->name, 'testimonial' => 'I passed my job exam on the first try thanks to the comprehensive practice tests available on this platform. Very grateful!', 'rating' => 5, 'course' => 'Job Exam', 'featured' => false],
        ];

        foreach ($data as $i => $item) {
            StudentTestimonial::updateOrCreate(
                ['student_name' => $item['name'], 'course_or_exam' => $item['course']],
                [
                    'student_id'    => $students[$i]->id,
                    'student_name'  => $item['name'],
                    'testimonial'   => $item['testimonial'],
                    'rating'        => $item['rating'],
                    'is_approved'   => true,
                    'is_featured'   => $item['featured'],
                    'course_or_exam'=> $item['course'],
                ]
            );
        }
    }
}
