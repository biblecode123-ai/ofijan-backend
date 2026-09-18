<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsychologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Psychology'], ['abbreviation' => 'PSYC', 'college_id' => 1]);
        $courses = [
            ['code' => 'PSYC1001', 'name' => 'General Psychology', 'credit_hours' => 3],
            ['code' => 'PSYC1002', 'name' => 'Personality Psychology', 'credit_hours' => 4],
            ['code' => 'PSYC1003', 'name' => 'Psychology of Childhood', 'credit_hours' => 3],
            ['code' => 'PSYC1004', 'name' => 'Psychology of Adolescence', 'credit_hours' => 3],
            ['code' => 'PSYC2001', 'name' => 'Educational Assessment and Evaluation', 'credit_hours' => 3],
            ['code' => 'PSYC2002', 'name' => 'Educational Psychology', 'credit_hours' => 3],
            ['code' => 'PSYC3001', 'name' => 'Statistical Methods in Psychology', 'credit_hours' => 3],
            ['code' => 'PSYC3002', 'name' => 'Research Methods in Psychology', 'credit_hours' => 4],
            ['code' => 'PSYC4001', 'name' => 'Introduction to Social Psychology', 'credit_hours' => 3],
            ['code' => 'PSYC4002', 'name' => 'Industrial/Organizational Psychology', 'credit_hours' => 3],
            ['code' => 'PSYC5001', 'name' => 'Introduction to Guidance and Counseling', 'credit_hours' => 3],
            ['code' => 'PSYC5002', 'name' => 'Theories and Techniques of Counseling', 'credit_hours' => 3],
            ['code' => 'PSYC5003', 'name' => 'Psychopathology', 'credit_hours' => 4],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
