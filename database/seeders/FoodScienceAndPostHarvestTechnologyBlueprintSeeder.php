<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodScienceAndPostHarvestTechnologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Food Science and Post-harvest Technology Exit Exam Blueprint...');

        $deptName = 'Food Science and Post-harvest Technology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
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

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $deptId],
            [
                'name' => 'Food Science and Post-harvest Technology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Gemechu Geleta Abdi (Jimma University), Alemgena Ayana (Wollega University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basics of Food Science' => [
                'share' => 27,
                'courses' => [
                    'Food Microbiology' => [
                        'code' => 'FSPT-101',
                        'weight' => 7,
                        'general_objective' => 'Students will develop a broader knowledge of microorganism and food materials, Factors Affecting the Growth and Survival of Microorganisms in Foods, microbiology of food preservation, and food microbiology and public health, methods of microbiological examination',
                    ],
                    'Food Chemistry' => [
                        'code' => 'FSPT-102',
                        'weight' => 7,
                        'general_objective' => 'Students will understand chemical and physical properties of major food components, enzymes as well as food color and flavor',
                    ],
                    'Food Analysis' => [
                        'code' => 'FSPT-103',
                        'weight' => 7,
                        'general_objective' => 'Students will develop skills on methods of food analysis, sampling methods, principles and methods of analytical techniques and food analysis parameters',
                    ],
                    'Human Nutrition' => [
                        'code' => 'FSPT-104',
                        'weight' => 7,
                        'general_objective' => 'Students will develop concrete knowledge on food digestion and absorption, energy, nutritional and health benefits of different nutrients, nutritional assessment and intervention',
                    ],
                ],
            ],
            'Food Processing and Postharvest Technology' => [
                'share' => 59,
                'courses' => [
                    'Meat, Poultry and Fish Processing Technology' => [
                        'code' => 'FSPT-105',
                        'weight' => 7,
                        'general_objective' => 'Students will develop knowledge on chemical composition and structure of meat, the slaughter of animals, meat quality, meat processing, preservation and storage, poultry and fish processing technology',
                    ],
                    'Sugar, Honey and Confectionary Technology' => [
                        'code' => 'FSPT-106',
                        'weight' => 7,
                        'general_objective' => 'Students will develop a broader knowledge on determination and analysis of sugar raw materials quality, extraction and refining of sugar, sugar and chocolate confectionaries as well as honey processing',
                    ],
                    'Fats and Oils Processing Technology' => [
                        'code' => 'FSPT-107',
                        'weight' => 5,
                        'general_objective' => 'Students will develop understanding of sources and chemistry of fats, handling and preparation of oil seeds, extraction and refining of fats and oils, modifications and products of fats and oils',
                    ],
                    'Dairy Product Processing Technology' => [
                        'code' => 'FSPT-108',
                        'weight' => 7,
                        'general_objective' => 'Students will develop the knowledge of sources and production of milk, composition and structure of milk, microbiological and hygienic aspects of milk, physicochemical properties of milk and other dairy products as well as dairy products processing',
                    ],
                    'Beverage Processing Technology' => [
                        'code' => 'FSPT-109',
                        'weight' => 7,
                        'general_objective' => 'Students will understand classification and importance of beverages, brewing technologies, winery technologies, distilled sprits, soft drinks as well as hot drinks',
                    ],
                    'Food Biotechnology and Fermentation' => [
                        'code' => 'FSPT-110',
                        'weight' => 7,
                        'general_objective' => 'Students will develop the knowledge of biotechnology based food production and processing, application of enzymes technology to food processing, food fermentation technology, microbiology of fermentation, bioreactors, uses and production of single cell protein',
                    ],
                    'Coffee, Tea, Spices and Herbs Processing Technology' => [
                        'code' => 'FSPT-111',
                        'weight' => 7,
                        'general_objective' => 'Students will understand postharvest processing and technology of coffee, tea, spices and herbs',
                    ],
                    'Grains Postharvest Handling and Processing Technology' => [
                        'code' => 'FSPT-112',
                        'weight' => 7,
                        'general_objective' => 'Students will have the knowledge of grain anatomy, chemical composition and uses, postharvest handling and management practices, quality assessment of grain and grain products',
                    ],
                    'Fruits and Vegetables Postharvest Handling and Processing Technology' => [
                        'code' => 'FSPT-113',
                        'weight' => 7,
                        'general_objective' => 'Students will cultivate the knowledge of composition and nutritional value of fruits and vegetables, physiology of ripening of fruits and vegetables, postharvest quality, handling and processing of fruits and vegetables',
                    ],
                ],
            ],
            'Food Product Development, Quality Control and Safety Standards' => [
                'share' => 14,
                'courses' => [
                    'Product Development and Sensory Evaluation' => [
                        'code' => 'FSPT-114',
                        'weight' => 7,
                        'general_objective' => 'Students will develop the knowledge of product development and innovation strategies, role consumer in product development, sensory evaluation of products and fortification',
                    ],
                    'Food Quality and Safety Management' => [
                        'code' => 'FSPT-115',
                        'weight' => 7,
                        'general_objective' => 'Students will understand principles food quality control, evaluation of food quality, food legislation, food standards and regulating bodies',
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

        $this->command->info('Food Science and Post-harvest Technology Exit Exam Blueprint seeded successfully.');
    }
}