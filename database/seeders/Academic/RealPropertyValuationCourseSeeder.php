<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealPropertyValuationCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Real Property Valuation';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BSc Degree in Real Property Valuation',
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
            ['id' => 6000, 'code' => 'RPVL-101', 'name' => 'Architectural Drawing', 'credit_hours' => 5],
            ['id' => 6001, 'code' => 'RPVL-102', 'name' => 'Quantity Surveying', 'credit_hours' => 5],
            ['id' => 6002, 'code' => 'RPVL-103', 'name' => 'Land and Real estate economics', 'credit_hours' => 5],
            ['id' => 6003, 'code' => 'RPVL-104', 'name' => 'Real property market analysis', 'credit_hours' => 5],
            ['id' => 6004, 'code' => 'RPVL-105', 'name' => 'Property & Land Law', 'credit_hours' => 7],
            ['id' => 6005, 'code' => 'RPVL-106', 'name' => 'Real estate Investment and finance', 'credit_hours' => 5],
            ['id' => 6006, 'code' => 'RPVL-107', 'name' => 'Asset management', 'credit_hours' => 5],
            ['id' => 6007, 'code' => 'RPVL-108', 'name' => 'Real estate development', 'credit_hours' => 5],
            ['id' => 6008, 'code' => 'RPVL-109', 'name' => 'Value capturing and property taxation', 'credit_hours' => 5],
            ['id' => 6009, 'code' => 'RPVL-110', 'name' => 'Property Valuation I', 'credit_hours' => 5],
            ['id' => 6010, 'code' => 'RPVL-111', 'name' => 'Property Valuation II', 'credit_hours' => 7],
            ['id' => 6011, 'code' => 'RPVL-112', 'name' => 'Mass Valuation', 'credit_hours' => 5],
            ['id' => 6012, 'code' => 'RPVL-113', 'name' => 'Valuation for unique properties', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Real Property Valuation exit-exam courses (department ' . $deptId . ').');
    }
}
