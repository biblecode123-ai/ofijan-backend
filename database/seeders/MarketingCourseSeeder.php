<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Marketing Management'], ['abbreviation' => 'MARK', 'college_id' => 1]);
        $courses = [
            ['code' => 'MARK1001', 'name' => 'Principles of Marketing Management', 'credit_hours' => 4],
            ['code' => 'MARK1002', 'name' => 'Strategic Marketing Management', 'credit_hours' => 4],
            ['code' => 'MARK1003', 'name' => 'Product & Brand Management', 'credit_hours' => 3],
            ['code' => 'MARK2001', 'name' => 'Consumer Behavior', 'credit_hours' => 3],
            ['code' => 'MARK2002', 'name' => 'Integrated Marketing Communications (IMC)', 'credit_hours' => 3],
            ['code' => 'MARK2003', 'name' => 'International Marketing', 'credit_hours' => 3],
            ['code' => 'MARK3001', 'name' => 'Marketing Research', 'credit_hours' => 4],
            ['code' => 'MARK3002', 'name' => 'Marketing Metrics & Business Analytics', 'credit_hours' => 4],
            ['code' => 'MARK4001', 'name' => 'Digital Marketing & E-Commerce', 'credit_hours' => 4],
            ['code' => 'MARK4002', 'name' => 'Channel & Logistics Management', 'credit_hours' => 4],
            ['code' => 'MARK5001', 'name' => 'Services Marketing & Relationship Mgmt', 'credit_hours' => 3],
            ['code' => 'MARK5002', 'name' => 'Salesmanship & Sales Management', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
