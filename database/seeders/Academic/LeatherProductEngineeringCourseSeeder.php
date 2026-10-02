<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeatherProductEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Leather Product Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Leather Product Engineering',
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
            ['id' => 5300, 'code' => 'LEAT-101', 'name' => 'Basic Leather Processing', 'credit_hours' => 5],
            ['id' => 5301, 'code' => 'LEAT-102', 'name' => 'Tanning and post tanning', 'credit_hours' => 5],
            ['id' => 5302, 'code' => 'LEAT-103', 'name' => 'Leather Dyeing and finishing', 'credit_hours' => 4],
            ['id' => 5303, 'code' => 'LEAT-104', 'name' => 'Creative Design', 'credit_hours' => 5],
            ['id' => 5304, 'code' => 'LEAT-105', 'name' => 'Leather Goods Pattern Making', 'credit_hours' => 6],
            ['id' => 5305, 'code' => 'LEAT-106', 'name' => 'Footwear Pattern Making', 'credit_hours' => 6],
            ['id' => 5306, 'code' => 'LEAT-107', 'name' => 'Leather Garment Pattern Making', 'credit_hours' => 5],
            ['id' => 5307, 'code' => 'LEAT-108', 'name' => 'Cutting technology', 'credit_hours' => 5],
            ['id' => 5308, 'code' => 'LEAT-109', 'name' => 'Footwear Closing technology', 'credit_hours' => 5],
            ['id' => 5309, 'code' => 'LEAT-110', 'name' => 'Leather Goods Construction', 'credit_hours' => 6],
            ['id' => 5310, 'code' => 'LEAT-111', 'name' => 'Leather Garment Construction', 'credit_hours' => 6],
            ['id' => 5311, 'code' => 'LEAT-112', 'name' => 'Bottom Component Technology', 'credit_hours' => 3],
            ['id' => 5312, 'code' => 'LEAT-113', 'name' => 'Lasting and Finishing Technology', 'credit_hours' => 5],
            ['id' => 5313, 'code' => 'LEAT-114', 'name' => 'Physical Testing of Leather and leather products', 'credit_hours' => 4],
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

        $this->command->info('Seeded ' . count($courses) . ' Leather Product Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
