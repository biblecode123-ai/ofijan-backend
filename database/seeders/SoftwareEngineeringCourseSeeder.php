<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwareEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Software Engineering'], ['abbreviation' => 'SEng', 'college_id' => 1]);
        $courses = [
            ['code' => 'SEng1001', 'name' => 'Fundamental of Programming', 'credit_hours' => 8],
            ['code' => 'SEng1002', 'name' => 'Fundamental of Data Structure and Algorithm', 'credit_hours' => 4],
            ['code' => 'SEng1003', 'name' => 'Object Oriented Programming', 'credit_hours' => 3],
            ['code' => 'SEng1004', 'name' => 'Internet Programming / Web Programming', 'credit_hours' => 6],
            ['code' => 'SEng1005', 'name' => 'Mobile Application Development', 'credit_hours' => 3],
            ['code' => 'SEng1006', 'name' => 'Fundamentals of Database Systems', 'credit_hours' => 4],
            ['code' => 'SEng1007', 'name' => 'Operating Systems', 'credit_hours' => 4],
            ['code' => 'SEng2001', 'name' => 'Fundamentals of Software Engineering', 'credit_hours' => 4],
            ['code' => 'SEng2002', 'name' => 'Software Requirement Engineering', 'credit_hours' => 3],
            ['code' => 'SEng2003', 'name' => 'Software Architecture and Design', 'credit_hours' => 3],
            ['code' => 'SEng3001', 'name' => 'Software Project Management', 'credit_hours' => 3],
            ['code' => 'SEng3002', 'name' => 'Software Testing and Quality Assurance', 'credit_hours' => 3],
            ['code' => 'SEng3003', 'name' => 'Software Evolution and Maintenance', 'credit_hours' => 3],
            ['code' => 'SEng4001', 'name' => 'Fundamentals of Networking', 'credit_hours' => 4],
            ['code' => 'SEng4002', 'name' => 'Software and Information Security', 'credit_hours' => 3],
            ['code' => 'SEng5001', 'name' => 'Artificial Intelligence', 'credit_hours' => 3],
            ['code' => 'SEng5002', 'name' => 'Big Data Modeling', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
