<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodScienceAndPostHarvestTechnologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Food Science and Post-harvest Technology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Food Science and Postharvest Technology',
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
            ['id' => 4200, 'code' => 'FSPT-101', 'name' => 'Food Microbiology', 'credit_hours' => 3],
            ['id' => 4201, 'code' => 'FSPT-102', 'name' => 'Food Chemistry', 'credit_hours' => 3],
            ['id' => 4202, 'code' => 'FSPT-103', 'name' => 'Food Analysis', 'credit_hours' => 3],
            ['id' => 4203, 'code' => 'FSPT-104', 'name' => 'Human Nutrition', 'credit_hours' => 3],
            ['id' => 4204, 'code' => 'FSPT-105', 'name' => 'Meat, Poultry and Fish Processing Technology', 'credit_hours' => 3],
            ['id' => 4205, 'code' => 'FSPT-106', 'name' => 'Sugar, Honey and Confectionary Technology', 'credit_hours' => 3],
            ['id' => 4206, 'code' => 'FSPT-107', 'name' => 'Fats and Oils Processing Technology', 'credit_hours' => 2],
            ['id' => 4207, 'code' => 'FSPT-108', 'name' => 'Dairy Product Processing Technology', 'credit_hours' => 3],
            ['id' => 4208, 'code' => 'FSPT-109', 'name' => 'Beverage Processing Technology', 'credit_hours' => 3],
            ['id' => 4209, 'code' => 'FSPT-110', 'name' => 'Food Biotechnology and Fermentation', 'credit_hours' => 3],
            ['id' => 4210, 'code' => 'FSPT-111', 'name' => 'Coffee, Tea, Spices and Herbs Processing Technology', 'credit_hours' => 3],
            ['id' => 4211, 'code' => 'FSPT-112', 'name' => 'Grains Postharvest Handling and Processing Technology', 'credit_hours' => 3],
            ['id' => 4212, 'code' => 'FSPT-113', 'name' => 'Fruits and Vegetables Postharvest Handling and Processing Technology', 'credit_hours' => 3],
            ['id' => 4213, 'code' => 'FSPT-114', 'name' => 'Product Development and Sensory Evaluation', 'credit_hours' => 3],
            ['id' => 4214, 'code' => 'FSPT-115', 'name' => 'Food Quality and Safety Management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Food Science and Post-harvest Technology exit-exam courses (department ' . $deptId . ').');
    }
}
