<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemistryCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Chemistry';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Chemistry',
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
            ['id' => 2900, 'code' => 'CHMY-101', 'name' => 'Analytical Chemistry', 'credit_hours' => 3],
            ['id' => 2901, 'code' => 'CHMY-102', 'name' => 'Instrumental Analysis I', 'credit_hours' => 3],
            ['id' => 2902, 'code' => 'CHMY-103', 'name' => 'Instrumental Analysis II', 'credit_hours' => 3],
            ['id' => 2903, 'code' => 'CHMY-104', 'name' => 'Practical Instrumental Analysis I', 'credit_hours' => 1],
            ['id' => 2904, 'code' => 'CHMY-105', 'name' => 'Practical Instrumental Analysis II', 'credit_hours' => 1],
            ['id' => 2905, 'code' => 'CHMY-106', 'name' => 'Real Sample Analysis', 'credit_hours' => 2],
            ['id' => 2906, 'code' => 'CHMY-107', 'name' => 'Inorganic Chemistry I', 'credit_hours' => 3],
            ['id' => 2907, 'code' => 'CHMY-108', 'name' => 'Inorganic Chemistry II', 'credit_hours' => 3],
            ['id' => 2908, 'code' => 'CHMY-109', 'name' => 'Practical Inorganic Chemistry I', 'credit_hours' => 1],
            ['id' => 2909, 'code' => 'CHMY-110', 'name' => 'Practical Inorganic Chemistry II', 'credit_hours' => 2],
            ['id' => 2910, 'code' => 'CHMY-111', 'name' => 'Organic Chemistry I', 'credit_hours' => 3],
            ['id' => 2911, 'code' => 'CHMY-112', 'name' => 'Organic Chemistry II', 'credit_hours' => 3],
            ['id' => 2912, 'code' => 'CHMY-113', 'name' => 'Practical Organic Chemistry I', 'credit_hours' => 1],
            ['id' => 2913, 'code' => 'CHMY-114', 'name' => 'Practical Organic Chemistry II', 'credit_hours' => 1],
            ['id' => 2914, 'code' => 'CHMY-115', 'name' => 'Chemical Thermodynamics', 'credit_hours' => 3],
            ['id' => 2915, 'code' => 'CHMY-116', 'name' => 'Kinetic and Electrochemistry', 'credit_hours' => 3],
            ['id' => 2916, 'code' => 'CHMY-117', 'name' => 'Practical Physical Chemistry I', 'credit_hours' => 1],
            ['id' => 2917, 'code' => 'CHMY-118', 'name' => 'Practical Physical Chemistry II', 'credit_hours' => 1],
            ['id' => 2918, 'code' => 'CHMY-119', 'name' => 'Industrial Chemistry I', 'credit_hours' => 3],
            ['id' => 2919, 'code' => 'CHMY-120', 'name' => 'Industrial Chemistry II', 'credit_hours' => 3],
            ['id' => 2920, 'code' => 'CHMY-121', 'name' => 'Environmental Chemistry and Toxicology/Environmental Chemistry(ASTU)', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Chemistry exit-exam courses (department ' . $deptId . ').');
    }
}
