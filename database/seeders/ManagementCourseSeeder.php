<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Management'], ['abbreviation' => 'MGMT', 'college_id' => 1]);
        $courses = [
            ['code' => 'MGMT1001', 'name' => 'Introduction to Management', 'credit_hours' => 3],
            ['code' => 'MGMT1002', 'name' => 'Principles of Marketing', 'credit_hours' => 3],
            ['code' => 'MGMT1003', 'name' => 'International Marketing', 'credit_hours' => 3],
            ['code' => 'MGMT2001', 'name' => 'Human Resource Management', 'credit_hours' => 3],
            ['code' => 'MGMT2002', 'name' => 'Organizational Behaviour', 'credit_hours' => 3],
            ['code' => 'MGMT2003', 'name' => 'Leadership and Change Management', 'credit_hours' => 3],
            ['code' => 'MGMT3001', 'name' => 'Entrepreneurship', 'credit_hours' => 3],
            ['code' => 'MGMT3002', 'name' => 'Management Information Systems', 'credit_hours' => 3],
            ['code' => 'MGMT3003', 'name' => 'Strategic Management', 'credit_hours' => 3],
            ['code' => 'MGMT3004', 'name' => 'Project Management', 'credit_hours' => 3],
            ['code' => 'MGMT4001', 'name' => 'Business Research Methods', 'credit_hours' => 3],
            ['code' => 'MGMT4002', 'name' => 'Statistics for Management I', 'credit_hours' => 3],
            ['code' => 'MGMT4003', 'name' => 'Statistics for Management II', 'credit_hours' => 3],
            ['code' => 'MGMT5001', 'name' => 'Operations Management', 'credit_hours' => 4],
            ['code' => 'MGMT5002', 'name' => 'Financial Management', 'credit_hours' => 3],
            ['code' => 'MGMT5003', 'name' => 'Operations Research', 'credit_hours' => 4],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
