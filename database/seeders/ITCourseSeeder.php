<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Information Technology'], ['abbreviation' => 'IT', 'college_id' => 1]);
        $courses = [
            ['code' => 'IT1001', 'name' => 'Object-Oriented Programming (Java/C++)', 'credit_hours' => 4],
            ['code' => 'IT1002', 'name' => 'Web Programming & Development', 'credit_hours' => 4],
            ['code' => 'IT1003', 'name' => 'Software Engineering Principles', 'credit_hours' => 4],
            ['code' => 'IT2001', 'name' => 'Data Communication & Networking', 'credit_hours' => 4],
            ['code' => 'IT2002', 'name' => 'Information Assurance & Security', 'credit_hours' => 4],
            ['code' => 'IT2003', 'name' => 'Wireless & Mobile Networks', 'credit_hours' => 3],
            ['code' => 'IT3001', 'name' => 'Fundamentals of Database Systems', 'credit_hours' => 4],
            ['code' => 'IT3002', 'name' => 'Advanced Database Systems', 'credit_hours' => 4],
            ['code' => 'IT4001', 'name' => 'System Administration & Maintenance', 'credit_hours' => 4],
            ['code' => 'IT4002', 'name' => 'Operating Systems Concepts', 'credit_hours' => 3],
            ['code' => 'IT5001', 'name' => 'IT Project Management & Ethics', 'credit_hours' => 3],
            ['code' => 'IT5002', 'name' => 'Enterprise Architecture & Emerging Tech', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
