<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicHealthCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Public Health'], ['abbreviation' => 'PUBH', 'college_id' => 1]);
        $courses = [
            ['code' => 'PUBH1001', 'name' => 'General Epidemiology', 'credit_hours' => 5],
            ['code' => 'PUBH1002', 'name' => 'Communicable Disease Control', 'credit_hours' => 5],
            ['code' => 'PUBH1003', 'name' => 'Non-Communicable Disease Epidemiology', 'credit_hours' => 3],
            ['code' => 'PUBH2001', 'name' => 'Maternal & Reproductive Health', 'credit_hours' => 4],
            ['code' => 'PUBH2002', 'name' => 'Child Health & IMNCI', 'credit_hours' => 4],
            ['code' => 'PUBH2003', 'name' => 'Public Health Nutrition', 'credit_hours' => 3],
            ['code' => 'PUBH3001', 'name' => 'Health Service Management & Leadership', 'credit_hours' => 5],
            ['code' => 'PUBH3002', 'name' => 'Health Economics & Policy', 'credit_hours' => 3],
            ['code' => 'PUBH4001', 'name' => 'Environmental Health & Hygiene', 'credit_hours' => 5],
            ['code' => 'PUBH4002', 'name' => 'Occupational Health & Safety', 'credit_hours' => 3],
            ['code' => 'PUBH5001', 'name' => 'Health Promotion & Behavioral Sciences', 'credit_hours' => 3],
            ['code' => 'PUBH5002', 'name' => 'Biostatistics & Public Health Research', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
