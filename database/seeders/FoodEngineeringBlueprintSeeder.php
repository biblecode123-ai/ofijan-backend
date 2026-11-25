<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Food Engineering Exit Exam Blueprint...');

        $deptName = 'Food Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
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

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $deptId],
            [
                'name' => 'Food Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Birhanu Ayitegeb (Bahir Dar Institute of Technology-Bahir Dar University), Marema Urgessa (Gambela University), Moti Dinsa (Haramaya Institute of Technology, Haramaya University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Applied Sciences for Food Engineering' => [
                'share' => 13,
                'courses' => [
                    'Food Chemistry' => [
                        'code' => 'FOOD-101',
                        'weight' => 6,
                        'general_objective' => 'Enabling students to understand the different components of foods and the effects of processing conditions on reactivity of food component',
                    ],
                    'Food Analysis' => [
                        'code' => 'FOOD-102',
                        'weight' => 7,
                        'general_objective' => 'Equipping students with the knowledge of assessing different food components and familiarizing them with different food analysis instruments.',
                    ],
                ],
            ],
            'Bioprocess and Basics of Food Engineering' => [
                'share' => 20,
                'courses' => [
                    'Fundamentals of Biochemical Engineering' => [
                        'code' => 'FOOD-103',
                        'weight' => 6,
                        'general_objective' => 'To understand the basic concept biologically (enzymatically) induced reaction and the scale up of bioreactors and developed the skill on the bioreactors\' design using enzymatic kinetics',
                    ],
                    'Mechanical Unit Operation' => [
                        'code' => 'FOOD-104',
                        'weight' => 7,
                        'general_objective' => 'Understanding working principle of different food processing unit operations and develop skills in solving different food unit operation problems',
                    ],
                    'Engineering Properties of Food Materials' => [
                        'code' => 'FOOD-105',
                        'weight' => 7,
                        'general_objective' => 'To understand and identify different kinds of food properties and apply the knowledge in process design',
                    ],
                ],
            ],
            'Plant Based Food Processing Technology' => [
                'share' => 27,
                'courses' => [
                    'Cereals and Pulses Processing Technology' => [
                        'code' => 'FOOD-106',
                        'weight' => 7,
                        'general_objective' => 'To understand the quality parameters cereal grains and legumes and production of different extruded products along with its characterization.',
                    ],
                    'Beverage Processing Technology' => [
                        'code' => 'FOOD-107',
                        'weight' => 7,
                        'general_objective' => 'To gain knowledge on different products of alcoholic and non-alcoholic beverages and acquire skills on the up grading the indigenous beverages on to large scale',
                    ],
                    'Sugar and Coffee Processing Technology' => [
                        'code' => 'FOOD-108',
                        'weight' => 7,
                        'general_objective' => 'To understand the basic concept of sugar production and sugar by-products utilizing and coffee anatomy and its quality standard',
                    ],
                    'Fruits and Vegetable Processing Technology' => [
                        'code' => 'FOOD-109',
                        'weight' => 6,
                        'general_objective' => 'To know the conversion of fruits and vegetables into various shelf-stable, value added, safe and nutritious foods and beverages and characterize its quality parameters',
                    ],
                ],
            ],
            'Animal Based Food Processing Technology' => [
                'share' => 20,
                'courses' => [
                    'Dairy Processing Technology' => [
                        'code' => 'FOOD-110',
                        'weight' => 7,
                        'general_objective' => 'To get knowledge of processes involved in production of milk, and milk products and understand milk composition along with its analysis',
                    ],
                    'Fat and Oil Processing Technology' => [
                        'code' => 'FOOD-111',
                        'weight' => 6,
                        'general_objective' => 'To understand the production of fats and oil from different raw food materials and determine its quality',
                    ],
                    'Meat, Poultry and Fish Processing Technology' => [
                        'code' => 'FOOD-112',
                        'weight' => 7,
                        'general_objective' => 'To enable students understand the production process of meat, poultry and fish and characterize the quality of their products',
                    ],
                ],
            ],
            'Food Packaging, Quality and Safety' => [
                'share' => 20,
                'courses' => [
                    'Food Quality and Safety Management' => [
                        'code' => 'FOOD-113',
                        'weight' => 7,
                        'general_objective' => 'To understand the food quality monitoring system and analysis its role, and implementation in processing.',
                    ],
                    'Food Packaging Technology' => [
                        'code' => 'FOOD-114',
                        'weight' => 7,
                        'general_objective' => 'Enabling students to understand the properties different types of food packaging and identify the compatible packaging materials to different food items',
                    ],
                    'Human Nutrition and Food Fortification' => [
                        'code' => 'FOOD-115',
                        'weight' => 6,
                        'general_objective' => 'To identify the sources and types of malnutrition and address it through fortifying different food items',
                    ],
                ],
            ],
        ];

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $info) {
                $course = Course::where('code', $info['code'])->first();
                if (! $course) {
                    $this->command->error("Course {$info['code']} not found, skipping.");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $info['weight'],
                        'general_objective' => $info['general_objective'],
                    ]
                );

                $cognitive = round($info['weight'] * 0.85);
                $psychomotor = round($info['weight'] * 0.11);
                $affective = $info['weight'] - $cognitive - $psychomotor;

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'affective_items' => $affective,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $info['weight'],
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$info['weight']}% ({$cognitive}C + {$affective}A + {$psychomotor}P)");
            }
        }

        $this->command->info('Food Engineering Exit Exam Blueprint seeded successfully.');
    }
}