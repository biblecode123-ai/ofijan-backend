<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EDPMCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Educational Planning & Management'], ['abbreviation' => 'EDPM', 'college_id' => 1]);
        $courses = [
            ['code' => 'EDPM1001', 'name' => 'Principles of Educational Management', 'credit_hours' => 3],
            ['code' => 'EDPM1002', 'name' => 'Organizational Behavior in Education', 'credit_hours' => 3],
            ['code' => 'EDPM1003', 'name' => 'School Leadership & Governance', 'credit_hours' => 3],
            ['code' => 'EDPM2001', 'name' => 'Educational Planning Concepts & Approaches', 'credit_hours' => 3],
            ['code' => 'EDPM2002', 'name' => 'Educational Policy Formulation & Analysis', 'credit_hours' => 3],
            ['code' => 'EDPM2003', 'name' => 'Project Management in Education', 'credit_hours' => 3],
            ['code' => 'EDPM3001', 'name' => 'Educational Leadership Development', 'credit_hours' => 3],
            ['code' => 'EDPM3002', 'name' => 'Instructional Supervision & Quality Assurance', 'credit_hours' => 3],
            ['code' => 'EDPM4001', 'name' => 'Educational Finance & Economics', 'credit_hours' => 3],
            ['code' => 'EDPM4002', 'name' => 'Educational Material & Human Resource Mgmt', 'credit_hours' => 3],
            ['code' => 'EDPM5001', 'name' => 'Educational Research Methods', 'credit_hours' => 3],
            ['code' => 'EDPM5002', 'name' => 'Educational Statistics & Evaluation', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
