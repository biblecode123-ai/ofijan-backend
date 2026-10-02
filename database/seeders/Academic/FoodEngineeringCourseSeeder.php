<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Food Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor science in Food Engineering/ Food Technology and Process Engineering',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $courses = [
            ['id' => 4100, 'code' => 'FOOD-101', 'name' => 'Food Chemistry', 'credit_hours' => 3],
            ['id' => 4101, 'code' => 'FOOD-102', 'name' => 'Food Analysis', 'credit_hours' => 3],
            ['id' => 4102, 'code' => 'FOOD-103', 'name' => 'Fundamentals of Biochemical Engineering', 'credit_hours' => 3],
            ['id' => 4103, 'code' => 'FOOD-104', 'name' => 'Mechanical Unit Operation', 'credit_hours' => 3],
            ['id' => 4104, 'code' => 'FOOD-105', 'name' => 'Engineering Properties of Food Materials', 'credit_hours' => 3],
            ['id' => 4105, 'code' => 'FOOD-106', 'name' => 'Cereals and Pulses Processing Technology', 'credit_hours' => 3],
            ['id' => 4106, 'code' => 'FOOD-107', 'name' => 'Beverage Processing Technology', 'credit_hours' => 3],
            ['id' => 4107, 'code' => 'FOOD-108', 'name' => 'Sugar and Coffee Processing Technology', 'credit_hours' => 3],
            ['id' => 4108, 'code' => 'FOOD-109', 'name' => 'Fruits and Vegetable Processing Technology', 'credit_hours' => 3],
            ['id' => 4109, 'code' => 'FOOD-110', 'name' => 'Dairy Processing Technology', 'credit_hours' => 3],
            ['id' => 4110, 'code' => 'FOOD-111', 'name' => 'Fat and Oil Processing Technology', 'credit_hours' => 3],
            ['id' => 4111, 'code' => 'FOOD-112', 'name' => 'Meat, Poultry and Fish Processing Technology', 'credit_hours' => 3],
            ['id' => 4112, 'code' => 'FOOD-113', 'name' => 'Food Quality and Safety Management', 'credit_hours' => 3],
            ['id' => 4113, 'code' => 'FOOD-114', 'name' => 'Food Packaging Technology', 'credit_hours' => 3],
            ['id' => 4114, 'code' => 'FOOD-115', 'name' => 'Human Nutrition and Food Fortification', 'credit_hours' => 3],
        ];

        foreach ($courses as $course) {
            $course['is_active'] = 1;
            $course['created_at'] = now();
            $course['updated_at'] = now();

            DB::table('courses')->insertOrIgnore([$course]);

            DB::table('course_department')->insertOrIgnore([
                'course_id' => $course['id'],
                'department_id' => $deptId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeded ' . count($courses) . ' Food Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
