<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeteorologyAndHydrologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Meteorology and Hydrology Exit Exam Blueprint...');

        $deptName = 'Meteorology and Hydrology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Meteorology and Hydrology',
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
                'name' => 'Meteorology and Hydrology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Berhanu Wegayehu (Arba Minch University), Tewodros Addisu (Arba Minch University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Applied Meteorology' => [
                'share' => 14,
                'courses' => [
                    'Agricultural Meteorology' => ['code' => 'METH-101', 'weight' => 7, 'general_objective' => 'Students will integrate the field of meteorology with plant physiology, plant pathology, hydrology and soil sciences.'],
                    'Satellite and Radar Meteorology' => ['code' => 'METH-102', 'weight' => 7, 'general_objective' => 'Students will develop a broader knowledge on the basic Satellite and Radar Meteorology principles such as data collection, processing, interpretation, digital images and their analysis.'],
                ],
            ],
            'Applied Hydrology' => [
                'share' => 16.3,
                'courses' => [
                    'Applied Hydrology' => ['code' => 'METH-109', 'weight' => 6.1, 'general_objective' => 'Students will develop a broader knowledge on hydrology as both a science and as an engineering practice, particularly as related to its application in water resources management and estimation.'],
                    'Irrigated Lands Hydrology' => ['code' => 'METH-110', 'weight' => 4.1, 'general_objective' => 'Students will develop a broader knowledge on the fundamental concepts of irrigation, soil-water-plant relationships, and application of hydrological knowledge to irrigation design and distributions.'],
                    'Groundwater Hydrology' => ['code' => 'METH-111', 'weight' => 6.1, 'general_objective' => 'Students will understand the occurrence, distribution and movement of water below the surface of the earth and develop skills in groundwater exploration and development.'],
                ],
            ],
            'Dynamic Meteorology' => [
                'share' => 18.6,
                'courses' => [
                    'Tropical Meteorology' => ['code' => 'METH-103', 'weight' => 4.6, 'general_objective' => 'Students will develop in-depth knowledge of meteorological processes occurring in the tropics.'],
                    'Atmospheric Dynamics' => ['code' => 'METH-104', 'weight' => 7, 'general_objective' => 'Students will develop understanding of the dynamical behavior of the atmosphere, the governing equations that govern atmospheric behavior and forces acting in the atmosphere.'],
                    'Atmospheric Thermodynamics' => ['code' => 'METH-105', 'weight' => 7, 'general_objective' => 'Students will develop a broader knowledge on the fundamental thermodynamic principles, laws and equations; and apply them to deal with atmospheric problems and determine the thermal structure of basic atmospheric phenomena.'],
                ],
            ],
            'Hydrological Extremes' => [
                'share' => 14,
                'courses' => [
                    'Hydrological Analysis and Forecasting' => ['code' => 'METH-112', 'weight' => 8.4, 'general_objective' => 'Students will develop a broader knowledge on hydrological analysis methods and forecasting techniques.'],
                    'Flood and Drought' => ['code' => 'METH-113', 'weight' => 5.6, 'general_objective' => 'Students will understand the basic knowledge of hydrologic extremes, i.e. floods and drought; their characteristics, impacts, and mitigation mechanisms.'],
                ],
            ],
            'Weather and Climate Forecasting' => [
                'share' => 18.6,
                'courses' => [
                    'Weather Analysis and Forecasting' => ['code' => 'METH-106', 'weight' => 7, 'general_objective' => 'Students will gain in-depth knowledge of practical experience in weather analysis techniques, forecasting techniques and interpretation of available numerical forecast products.'],
                    'Numerical Weather Prediction' => ['code' => 'METH-107', 'weight' => 4.6, 'general_objective' => 'Students will be introduced to the basic understanding of Numerical Weather Prediction (NWP), processes and components.'],
                    'The Science of Climate Change' => ['code' => 'METH-108', 'weight' => 7, 'general_objective' => 'Students will gain in-depth knowledge on the science of climate and the dynamics of the underlying components of the climate system.'],
                ],
            ],
            'River Basin Management' => [
                'share' => 18.6,
                'courses' => [
                    'River and Sediment Transport' => ['code' => 'METH-114', 'weight' => 7, 'general_objective' => 'Students will be familiar with the basic concept and engineering behavior of rivers and their sediment transport processes to address the practical challenges in river engineering.'],
                    'Soil and Water Conservation' => ['code' => 'METH-115', 'weight' => 4.6, 'general_objective' => 'Students will apply soil and water conservation knowledge to obtain the maximum sustained level of land by preventing soil degradation and environmental pollution.'],
                    'Water Resources Assessment and Planning' => ['code' => 'METH-116', 'weight' => 7, 'general_objective' => 'Students will be able to apply mathematical optimization methods and models to the planning, design, and operation of water resources development systems.'],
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

        $this->command->info('Meteorology and Hydrology Exit Exam Blueprint seeded successfully.');
    }
}