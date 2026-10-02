<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnglishLanguageAndLiteratureCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'English Language and Literature';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BA Degree in English Language and Literature',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $courses = [
            ['id' => 3800, 'code' => 'ENLL-101', 'name' => 'Listening Skills', 'credit_hours' => 3],
            ['id' => 3801, 'code' => 'ENLL-102', 'name' => 'Spoken English II', 'credit_hours' => 3],
            ['id' => 3802, 'code' => 'ENLL-103', 'name' => 'Advanced Speech', 'credit_hours' => 3],
            ['id' => 3803, 'code' => 'ENLL-104', 'name' => 'Reading Skills', 'credit_hours' => 3],
            ['id' => 3804, 'code' => 'ENLL-105', 'name' => 'Sophomore English', 'credit_hours' => 3],
            ['id' => 3805, 'code' => 'ENLL-106', 'name' => 'Advanced Writing II', 'credit_hours' => 3],
            ['id' => 3806, 'code' => 'ENLL-107', 'name' => 'English Grammar in Use', 'credit_hours' => 3],
            ['id' => 3807, 'code' => 'ENLL-108', 'name' => 'Introduction to Language and Linguistics', 'credit_hours' => 3],
            ['id' => 3808, 'code' => 'ENLL-109', 'name' => 'Translation and Interpretation', 'credit_hours' => 3],
            ['id' => 3809, 'code' => 'ENLL-110', 'name' => 'Discourse Analysis', 'credit_hours' => 3],
            ['id' => 3810, 'code' => 'ENLL-111', 'name' => 'Fundamentals of Literature', 'credit_hours' => 3],
            ['id' => 3811, 'code' => 'ENLL-112', 'name' => 'Introduction to Literary Theory and Criticism', 'credit_hours' => 3],
            ['id' => 3812, 'code' => 'ENLL-113', 'name' => 'Editing', 'credit_hours' => 3],
            ['id' => 3813, 'code' => 'ENLL-114', 'name' => 'English in Public Relations', 'credit_hours' => 3],
            ['id' => 3814, 'code' => 'ENLL-115', 'name' => 'Fundamentals of Research and Report Writing', 'credit_hours' => 4],
        ];

        foreach ($courses as $course) {
            $course['is_active'] = 1;
            $course['created_at'] = now();
            $course['updated_at'] = now();

            DB::table('courses')->insertOrIgnore([$course]);

            DB::table('course_department')->insertOrIgnore([
                'course_id' => $course['id'],
                'department_id' => $deptId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeded ' . count($courses) . ' English Language and Literature exit-exam courses (department ' . $deptId . ').');
    }
}
