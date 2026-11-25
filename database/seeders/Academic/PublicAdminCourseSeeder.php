<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicAdminCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Public Administration'], ['abbreviation' => 'PADM', 'college_id' => 1]);
        $courses = [
            ['code' => 'PADM1001', 'name' => 'Introduction to Public Administration', 'credit_hours' => 3],
            ['code' => 'PADM1002', 'name' => 'Introduction to Development Management', 'credit_hours' => 3],
            ['code' => 'PADM1003', 'name' => 'Project Planning & Management', 'credit_hours' => 3],
            ['code' => 'PADM1004', 'name' => 'Theories & Politics of Development', 'credit_hours' => 3],
            ['code' => 'PADM2001', 'name' => 'Ethics in Public Administration', 'credit_hours' => 3],
            ['code' => 'PADM2002', 'name' => 'Public Financial Administration & Budgeting', 'credit_hours' => 3],
            ['code' => 'PADM2003', 'name' => 'Public Policy Analysis & Implementation', 'credit_hours' => 3],
            ['code' => 'PADM3001', 'name' => 'Public Service Delivery & E-Governance', 'credit_hours' => 3],
            ['code' => 'PADM3002', 'name' => 'Human Resource Management', 'credit_hours' => 3],
            ['code' => 'PADM3003', 'name' => 'Governance & Management of NGOs', 'credit_hours' => 3],
            ['code' => 'PADM3004', 'name' => 'Governance & Management of Public Enterprises', 'credit_hours' => 3],
            ['code' => 'PADM3005', 'name' => 'Strategic Planning & Management', 'credit_hours' => 3],
            ['code' => 'PADM3006', 'name' => 'Urban Governance & Administration', 'credit_hours' => 3],
            ['code' => 'PADM4001', 'name' => 'Organization Theory & Behavior', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
