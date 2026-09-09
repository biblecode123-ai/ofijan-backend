<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Law'], ['abbreviation' => 'LAW', 'college_id' => 1]);
        $courses = [
            ['code' => 'Laws-2022', 'name' => 'Law of Successions', 'credit_hours' => 3],
            ['code' => 'Laws-2021', 'name' => 'Family Law', 'credit_hours' => 3],
            ['code' => 'Laws-2023', 'name' => 'Law of Contracts', 'credit_hours' => 6],
            ['code' => 'Laws-3032', 'name' => 'Law of Extra-contractual Liabilities', 'credit_hours' => 3],
            ['code' => 'Laws-2025', 'name' => 'General Property Law', 'credit_hours' => 4],
            ['code' => 'Laws-3036', 'name' => 'Law of Traders and Business Organizations', 'credit_hours' => 5],
            ['code' => 'Laws-2015', 'name' => 'Constitutional Law', 'credit_hours' => 4],
            ['code' => 'Laws-3034', 'name' => 'Criminal Law', 'credit_hours' => 6],
            ['code' => 'Laws-4022', 'name' => 'Tax Law', 'credit_hours' => 5],
            ['code' => 'Laws-3044', 'name' => 'Public International Law', 'credit_hours' => 5],
            ['code' => 'Laws-4024', 'name' => 'Human Rights Law', 'credit_hours' => 4],
            ['code' => 'Laws-3041', 'name' => 'Law of Civil Procedure', 'credit_hours' => 6],
            ['code' => 'Laws-3042', 'name' => 'Law of Criminal Procedure', 'credit_hours' => 3],
            ['code' => 'Laws-3043', 'name' => 'Law of Evidence', 'credit_hours' => 3],
            ['code' => 'Laws-4033', 'name' => 'Employment Law', 'credit_hours' => 4],
            ['code' => 'Laws-5022', 'name' => 'Legal Ethics', 'credit_hours' => 3],
            ['code' => 'Laws-2013', 'name' => 'Jurisprudence', 'credit_hours' => 3],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
