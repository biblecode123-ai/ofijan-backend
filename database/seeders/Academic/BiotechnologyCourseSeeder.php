<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiotechnologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('topic_name', 'Biotechnology')->whereNull('deleted_at')->value('id');

        if (! $deptId) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => 'Biotechnology',
                'description' => 'Bachelor of Science Degree in Biotechnology',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created "Biotechnology" department (id ' . $deptId . ').');
        }

        $courses = [
            ['id' => 1021, 'code' => 'BT-101', 'name' => 'Microbial Biotechnology', 'credit_hours' => 3],
            ['id' => 1022, 'code' => 'BT-102', 'name' => 'Food Biotechnology', 'credit_hours' => 2],
            ['id' => 1023, 'code' => 'BT-103', 'name' => 'Industrial Biotechnology', 'credit_hours' => 3],
            ['id' => 1024, 'code' => 'BT-104', 'name' => 'Enzyme Technology', 'credit_hours' => 3],
            ['id' => 1025, 'code' => 'BT-105', 'name' => 'Plant Biotechnology', 'credit_hours' => 2],
            ['id' => 1026, 'code' => 'BT-106', 'name' => 'Animal Biotechnology', 'credit_hours' => 2],
            ['id' => 1027, 'code' => 'BT-107', 'name' => 'Plant Cell and Tissue Culture', 'credit_hours' => 2],
            ['id' => 1028, 'code' => 'BT-108', 'name' => 'Molecular Biology', 'credit_hours' => 2],
            ['id' => 1029, 'code' => 'BT-109', 'name' => 'Techniques in Molecular Biology', 'credit_hours' => 2],
            ['id' => 1030, 'code' => 'BT-110', 'name' => 'Medical Biotechnology', 'credit_hours' => 3],
            ['id' => 1031, 'code' => 'BT-111', 'name' => 'Immunology and Immunotechnology', 'credit_hours' => 3],
            ['id' => 1032, 'code' => 'BT-112', 'name' => 'Environmental Biotechnology', 'credit_hours' => 3],
            ['id' => 1033, 'code' => 'BT-113', 'name' => 'Biosafety and Intellectual Property Right in Biotechnology', 'credit_hours' => 2],
            ['id' => 1034, 'code' => 'BT-114', 'name' => 'Genetic Engineering', 'credit_hours' => 3],
            ['id' => 1035, 'code' => 'BT-115', 'name' => 'Bioinformatics', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Biotechnology exit-exam courses (department ' . $deptId . ').');
    }
}
