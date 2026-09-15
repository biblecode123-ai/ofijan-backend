<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Computer Science'], ['abbreviation' => 'CoSc', 'college_id' => 1]);
        $courses = [
            ['code' => 'CoSc1012', 'name' => 'Computer Programming', 'credit_hours' => 3],
            ['code' => 'CoSc2041', 'name' => 'Fundamentals of Database Systems', 'credit_hours' => 3],
            ['code' => 'CoSc2042', 'name' => 'Advanced Database Systems', 'credit_hours' => 3],
            ['code' => 'CoSc1001', 'name' => 'Software Engineering', 'credit_hours' => 3],
            ['code' => 'CoSc1002', 'name' => 'Web Programming', 'credit_hours' => 4],
            ['code' => 'CoSc1003', 'name' => 'Fundamental of Database Systems', 'credit_hours' => 3],
            ['code' => 'CoSc1004', 'name' => 'Advance Database Systems', 'credit_hours' => 3],
            ['code' => 'CoSc2001', 'name' => 'Computer Programming', 'credit_hours' => 3],
            ['code' => 'CoSc2002', 'name' => 'Object Oriented Programming', 'credit_hours' => 3],
            ['code' => 'CoSc2003', 'name' => 'Design and Analysis of Algorithms', 'credit_hours' => 3],
            ['code' => 'CoSc2004', 'name' => 'Data Structure and Algorithms', 'credit_hours' => 3],
            ['code' => 'CoSc3001', 'name' => 'Data Communication and Computer Networking', 'credit_hours' => 3],
            ['code' => 'CoSc3002', 'name' => 'Computer Security', 'credit_hours' => 3],
            ['code' => 'CoSc3003', 'name' => 'Network and System Administration', 'credit_hours' => 3],
            ['code' => 'CoSc4001', 'name' => 'Introduction to Artificial Intelligence', 'credit_hours' => 3],
            ['code' => 'CoSc5001', 'name' => 'Operating System', 'credit_hours' => 3],
            ['code' => 'CoSc5002', 'name' => 'Computer Organization and Architecture', 'credit_hours' => 3],
            ['code' => 'CoSc6001', 'name' => 'Automata and Complexity Theory', 'credit_hours' => 3],
            ['code' => 'CoSc6002', 'name' => 'Compiler Design', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
