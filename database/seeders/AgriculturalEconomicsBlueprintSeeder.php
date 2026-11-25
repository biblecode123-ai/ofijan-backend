<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEconomicsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Agricultural Economics Exit Exam Blueprint...');

        $deptName = 'Agricultural Economics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Agricultural Economics',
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
                'name' => 'Agricultural Economics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Abdulkarim Yahiya (Samara University), Beyan Ahmed (Haramaya University), Tekalign Tuluka (Haramaya University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Economics' => [
                'share' => 41.86,
                'courses' => [
                    'Microeconomics I' => ['code' => 'AGEC-101', 'weight' => 7, 'general_objective' => 'Understand theories of costs and production and apply economic principles in resource optimization.'],
                    'Microeconomics II' => ['code' => 'AGEC-102', 'weight' => 7, 'general_objective' => 'Understand theories of elasticities and market failures.'],
                    'Macroeconomics I' => ['code' => 'AGEC-103', 'weight' => 7, 'general_objective' => 'Understand and apply national income account.'],
                    'Macroeconomics II' => ['code' => 'AGEC-104', 'weight' => 7, 'general_objective' => 'Analyze monetary and fiscal policy and growth and development issues.'],
                    'Development Economics' => ['code' => 'AGEC-105', 'weight' => 7, 'general_objective' => 'Explain economic growth and development theories and evaluate economic development policy.'],
                    'Natural Resources and Environmental Economics' => ['code' => 'AGEC-106', 'weight' => 7, 'general_objective' => 'Economic valuation and management of natural and environmental resources.'],
                ],
            ],
            'Research' => [
                'share' => 23.25,
                'courses' => [
                    'Econometrics' => ['code' => 'AGEC-107', 'weight' => 9, 'general_objective' => 'Understand, estimate and predict economic variables using regression.'],
                    'Operational Research' => ['code' => 'AGEC-108', 'weight' => 7, 'general_objective' => 'Apply linear and non-linear programming model for optimal resource allocation.'],
                    'Research Methods in Agricultural Economics' => ['code' => 'AGEC-109', 'weight' => 7, 'general_objective' => 'Prepare appropriate research design.'],
                ],
            ],
            'Marketing' => [
                'share' => 13.95,
                'courses' => [
                    'International Agricultural Trade' => ['code' => 'AGEC-110', 'weight' => 7, 'general_objective' => 'Understand international trade, economic growth and international trade agreements.'],
                    'Agricultural Marketing' => ['code' => 'AGEC-111', 'weight' => 7, 'general_objective' => 'Understand market, pricing decision and marketing margins of agricultural products.'],
                ],
            ],
            'Agriculture and Policy' => [
                'share' => 20.93,
                'courses' => [
                    'Agricultural Project Planning and Analysis' => ['code' => 'AGEC-112', 'weight' => 7, 'general_objective' => 'Understand agricultural project preparation, appraisal and cost benefits analysis.'],
                    'Farming System and Livelihood Analysis' => ['code' => 'AGEC-113', 'weight' => 7, 'general_objective' => 'Apply system approach and sustainable livelihood framework and farming system research and extension.'],
                    'Farm Management' => ['code' => 'AGEC-114', 'weight' => 7, 'general_objective' => 'Farm business management and optimum resources allocations.'],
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

                // K: 85%, S: 11%, A: 4%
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

        $this->command->info('Agricultural Economics Exit Exam Blueprint seeded successfully.');
    }
}