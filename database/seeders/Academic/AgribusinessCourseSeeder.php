<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgribusinessCourseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Agribusiness courses...');
        $dept = Department::firstOrCreate(['name' => 'Agribusiness & Value Chain Management'], ['abbreviation' => 'AGVC', 'college_id' => 1]);

        $courses = [
            ['code' => 'AGVC1001', 'name' => 'Value Chain Analysis and Development', 'credit_hours' => 3],
            ['code' => 'AGVC1002', 'name' => 'Logistics in Agribusiness Value Chain', 'credit_hours' => 3],
            ['code' => 'AGVC1003', 'name' => 'Crop Value Chain Management', 'credit_hours' => 3],
            ['code' => 'AGVC1004', 'name' => 'Livestock Value Chain Management', 'credit_hours' => 3],
            ['code' => 'AGVC2001', 'name' => 'Introduction to Agribusiness Management', 'credit_hours' => 3],
            ['code' => 'AGVC2002', 'name' => 'Farm Management', 'credit_hours' => 3],
            ['code' => 'AGVC2003', 'name' => 'Agricultural Marketing', 'credit_hours' => 3],
            ['code' => 'AGVC2004', 'name' => 'Agricultural Credit and Finance', 'credit_hours' => 3],
            ['code' => 'AGVC2005', 'name' => 'Microeconomics', 'credit_hours' => 3],
            ['code' => 'AGVC2006', 'name' => 'Financial Management', 'credit_hours' => 3],
            ['code' => 'AGVC3001', 'name' => 'Agribusiness Policy and Strategy', 'credit_hours' => 3],
            ['code' => 'AGVC3002', 'name' => 'Project Planning and Analysis', 'credit_hours' => 3],
            ['code' => 'AGVC3003', 'name' => 'Operations Research in Agribusiness', 'credit_hours' => 3],
            ['code' => 'AGVC3004', 'name' => 'Research Methods in Agribusiness & VC', 'credit_hours' => 3],
            ['code' => 'AGVC3005', 'name' => 'Econometrics', 'credit_hours' => 3],
        ];

        foreach ($courses as $courseData) {
            $course = Course::updateOrCreate(['code' => $courseData['code']], ['name' => $courseData['name'], 'credit_hours' => $courseData['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
