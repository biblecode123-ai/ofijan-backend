<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Agricultural Engineering Exit Exam Blueprint...');

        $deptName = 'Agricultural Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Agricultural Engineering',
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
                'name' => 'Agricultural Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Mr. Ashebir Shimelis (Haramaya University), Mr. Mustefa Jarso (Haramaya University), Mr. Abera Tesfaye (Hawassa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Applied Science for Agricultural Engineering' => [
                'share' => 13,
                'courses' => [
                    'Soil Physics & Mechanics' => ['code' => 'AGEG 2092', 'weight' => 7, 'general_objective' => 'To give students the required knowledge and skill in fundamentals of soil physics and Mechanics.'],
                    'Fluid Mechanics' => ['code' => 'AGEG 2101', 'weight' => 6, 'general_objective' => 'To learn how to calculate static and dynamic water pressure on structures; hydraulic phenomena in open and closed conduits; compute head losses and flows in simple pipes and channels.'],
                ],
            ],
            'Design' => [
                'share' => 19,
                'courses' => [
                    'Design of Machine Elements' => ['code' => 'AGEG 3132', 'weight' => 7, 'general_objective' => 'To introduce various types of machine elements that are commonly used as components, parts machines and equipment.'],
                    'Research Methods in Agricultural Engineering' => ['code' => 'AGEG 5141', 'weight' => 6, 'general_objective' => 'Introduce students into the basic principles of scientific research, sample size determination, experimental design, data collection and analysis, graphs.'],
                    'Farm Management' => ['code' => 'AREM 5144', 'weight' => 6, 'general_objective' => 'Working knowledge of farm machinery management, basic concepts of decision support system management and highlight the need to maintain economic viability of products and systems for affordability.'],
                ],
            ],
            'Manufacturing Engineering' => [
                'share' => 49,
                'courses' => [
                    'Agricultural Processing Eng. I' => ['code' => 'AGEG 3161', 'weight' => 4, 'general_objective' => 'Knowledge of post-harvest handling and small scale processing of agricultural produces.'],
                    'Agricultural Processing Eng. II' => ['code' => 'AGEG 3163', 'weight' => 6, 'general_objective' => 'Apply engineering and technology to agricultural product handling and processing.'],
                    'Alternative Energy Resources' => ['code' => 'AGEG 3181', 'weight' => 5, 'general_objective' => 'Get acquaintance with the working principle and applications of alternative energy source mainly solar, wind, hydro, biomass and geothermal energies.'],
                    'Farm Power Unit' => ['code' => 'AGEG 3182', 'weight' => 9, 'general_objective' => 'Give basic understanding of the operation of internal combustion engine, engine systems, test and evaluate power unit.'],
                    'Farm Implement & Machinery' => ['code' => 'AGEG 3191', 'weight' => 7, 'general_objective' => 'To comprehend the application of different types of tillage, planting, harvesting, and threshing machines on the farm.'],
                    'Selection and Management of Farm Machinery' => ['code' => 'AGEG 3192', 'weight' => 6, 'general_objective' => 'Make key management decisions such as when to replace mechanization inputs, comparing between hiring and owning a mechanization input and comparing between mechanization alternatives.'],
                    'Maintenance of Agricultural Machineries' => ['code' => 'AGEG 4193', 'weight' => 6, 'general_objective' => 'Understand the theoretical and practical aspects of maintenance practice in agricultural machineries.'],
                    'Performance Evaluation & Testing' => ['code' => 'AGEG 5204', 'weight' => 6, 'general_objective' => 'To acquire knowledge and skill of performance evaluation and testing of farm machineries.'],
                ],
            ],
            'Environmental Sciences' => [
                'share' => 19,
                'courses' => [
                    'Soil and Water Conservation Eng. I' => ['code' => 'AGEG 3211', 'weight' => 6, 'general_objective' => 'To contribute to the endeavors to combat soil degradation and better management of soil and water and introducing new technologies in the use of fertilizers and cultivation practices.'],
                    'Soil and Water Conservation Eng. II' => ['code' => 'AGEG 4212', 'weight' => 6, 'general_objective' => 'Know-how of soil and water conservation structures design, construction and management.'],
                    'Irrigation Engineering I' => ['code' => 'AGEG 3213', 'weight' => 7, 'general_objective' => 'To introduce students with the basic concepts of soils, water, plant, their interactions, as well as surface irrigation methods.'],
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

        $this->command->info('Agricultural Engineering Exit Exam Blueprint seeded successfully.');
    }
}