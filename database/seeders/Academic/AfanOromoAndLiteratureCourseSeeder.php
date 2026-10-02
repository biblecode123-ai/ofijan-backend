<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AfanOromoAndLiteratureCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Afan Oromo and Literature';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts in Afan Oromo and Literature',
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
            ['id' => 2000, 'code' => 'AFOR-101', 'name' => 'Afan Oromo Writing II', 'credit_hours' => 3],
            ['id' => 2001, 'code' => 'AFOR-102', 'name' => 'Reading Skills', 'credit_hours' => 3],
            ['id' => 2002, 'code' => 'AFOR-103', 'name' => 'Language Research Methodology', 'credit_hours' => 3],
            ['id' => 2003, 'code' => 'AFOR-104', 'name' => 'Phonetics and Afan Oromo Phonology', 'credit_hours' => 3],
            ['id' => 2004, 'code' => 'AFOR-105', 'name' => 'Afan Oromo Syntax', 'credit_hours' => 3],
            ['id' => 2005, 'code' => 'AFOR-106', 'name' => 'Afan Oromo Morphology', 'credit_hours' => 3],
            ['id' => 2006, 'code' => 'AFOR-107', 'name' => 'Afan Oromo Semantics', 'credit_hours' => 3],
            ['id' => 2007, 'code' => 'AFOR-108', 'name' => 'Language Planning and Standardization', 'credit_hours' => 3],
            ['id' => 2008, 'code' => 'AFOR-109', 'name' => 'Oromo Novel', 'credit_hours' => 3],
            ['id' => 2009, 'code' => 'AFOR-110', 'name' => 'Oromo Poetry', 'credit_hours' => 3],
            ['id' => 2010, 'code' => 'AFOR-111', 'name' => 'Oromo Drama', 'credit_hours' => 3],
            ['id' => 2011, 'code' => 'AFOR-112', 'name' => 'Fundamentals of Journalism', 'credit_hours' => 3],
            ['id' => 2012, 'code' => 'AFOR-113', 'name' => 'Introduction to Communication', 'credit_hours' => 3],
            ['id' => 2013, 'code' => 'AFOR-114', 'name' => 'Public Relations', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Afan Oromo and Literature exit-exam courses (department ' . $deptId . ').');
    }
}
