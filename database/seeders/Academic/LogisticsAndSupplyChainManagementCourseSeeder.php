<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LogisticsAndSupplyChainManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Logistics and Supply Chain Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Logistics and Supply Chain Management BA Program',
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
            ['id' => 5400, 'code' => 'LSCM-101', 'name' => 'Essentials of Supply Chain Management', 'credit_hours' => 3],
            ['id' => 5401, 'code' => 'LSCM-102', 'name' => 'E-Commerce and Supply Chain Information System', 'credit_hours' => 3],
            ['id' => 5402, 'code' => 'LSCM-103', 'name' => 'Strategic Supply Chain Management', 'credit_hours' => 3],
            ['id' => 5403, 'code' => 'LSCM-104', 'name' => 'Sustainable Supply Chain Management', 'credit_hours' => 2],
            ['id' => 5404, 'code' => 'LSCM-105', 'name' => 'Negotiation and Contract Management', 'credit_hours' => 3],
            ['id' => 5405, 'code' => 'LSCM-106', 'name' => 'Government Procurement', 'credit_hours' => 2],
            ['id' => 5406, 'code' => 'LSCM-107', 'name' => 'Foreign Procurement', 'credit_hours' => 2],
            ['id' => 5407, 'code' => 'LSCM-108', 'name' => 'Fundamentals of Logistics Management', 'credit_hours' => 3],
            ['id' => 5408, 'code' => 'LSCM-109', 'name' => 'Transportation Management', 'credit_hours' => 3],
            ['id' => 5409, 'code' => 'LSCM-110', 'name' => 'Customs Clearing and Freight Forwarding Management', 'credit_hours' => 3],
            ['id' => 5410, 'code' => 'LSCM-111', 'name' => 'Inventory Management', 'credit_hours' => 3],
            ['id' => 5411, 'code' => 'LSCM-112', 'name' => 'Operations Management', 'credit_hours' => 4],
            ['id' => 5412, 'code' => 'LSCM-113', 'name' => 'Introduction to Management', 'credit_hours' => 3],
            ['id' => 5413, 'code' => 'LSCM-114', 'name' => 'Organizational Behaviour', 'credit_hours' => 3],
            ['id' => 5414, 'code' => 'LSCM-115', 'name' => 'Research Methods in Logistics and Supply Chain Management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Logistics and Supply Chain Management exit-exam courses (department ' . $deptId . ').');
    }
}
