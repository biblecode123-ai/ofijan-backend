<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconomicsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Economics'], ['abbreviation' => 'Econ', 'college_id' => 1]);
        $courses = [
            ['code' => 'Econ2021', 'name' => 'Microeconomics I', 'credit_hours' => 3],
            ['code' => 'Econ2022', 'name' => 'Microeconomics II', 'credit_hours' => 3],
            ['code' => 'Econ4132', 'name' => 'Development Planning & Project Analysis II', 'credit_hours' => 3],
            ['code' => 'Econ2031', 'name' => 'Macroeconomics I', 'credit_hours' => 3],
            ['code' => 'Econ2032', 'name' => 'Macroeconomics II', 'credit_hours' => 3],
            ['code' => 'Econ3071', 'name' => 'Development Economics I', 'credit_hours' => 3],
            ['code' => 'Econ3072', 'name' => 'Development Economics II', 'credit_hours' => 3],
            ['code' => 'Econ3081', 'name' => 'International Economics I', 'credit_hours' => 3],
            ['code' => 'Econ3082', 'name' => 'International Economics II', 'credit_hours' => 3],
            ['code' => 'Econ4121', 'name' => 'Monetary Economics', 'credit_hours' => 3],
            ['code' => 'Econ3051', 'name' => 'Mathematical Economics', 'credit_hours' => 3],
            ['code' => 'Econ3061', 'name' => 'Econometrics I', 'credit_hours' => 3],
            ['code' => 'Econ3062', 'name' => 'Econometrics II', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
