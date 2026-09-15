<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaterResourcesAndIrrigationEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Water Resources and Irrigation Engineering Exit Exam Blueprint...');

        $deptName = 'Water Resources and Irrigation Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Water Resources and Irrigation Engineering',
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
                'name' => 'Water Resources and Irrigation Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Aweke Genene, Zigiybel Firiew',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Construction Technology Management' => [
                'share' => 10.45,
                'courses' => [
                    'Construction Planning and Management' => ['code' => 'WRIE-101', 'weight' => 0.57, 'general_objective' => 'Students will have a basic idea of financial, labor, material as well as time management from project planning up project completion.'],
                    'Construction Materials and Equipment' => ['code' => 'WRIE-102', 'weight' => 0.43, 'general_objective' => 'The student is required to understand the property of materials for construction under different conditions and acquired the Management of construction equipment, operation, maintenance, finance and safety of equipment.'],
                ],
            ],
            'Engineering Hydrology' => [
                'share' => 13.43,
                'courses' => [
                    'Surface Water Hydrology' => ['code' => 'WRIE-103', 'weight' => 0.56, 'general_objective' => 'Students will able to develop hydrographs, frequency analysis of rainfall and stream flow data, flood routing, reservoir capacity determination and statistical analysis of hydrological parameters.'],
                    'Groundwater Hydrology' => ['code' => 'WRIE-104', 'weight' => 0.44, 'general_objective' => 'Students will understand about basic theories, principles and mathematical model governing subsurface flow and deals with subsurface storage mechanism and flow pattern.'],
                ],
            ],
            'Fundamental of Hydraulics' => [
                'share' => 14.93,
                'courses' => [
                    'Hydraulics II' => ['code' => 'WRIE-105', 'weight' => 0.5, 'general_objective' => 'Students will understand the introduction to methods of solution of pipe flow, turbines and pumps, dimensional analysis and model studies.'],
                    'Open Channel Hydraulics' => ['code' => 'WRIE-106', 'weight' => 0.5, 'general_objective' => 'Students will understand the principles of open channels flows, use the available energy of flow wherever possible and at the same time they should be in a position to'],
                ],
            ],
            'Hydraulic Structures' => [
                'share' => 19.4,
                'courses' => [
                    'River Engineering' => ['code' => 'WRIE-107', 'weight' => 0.31, 'general_objective' => 'The students will able to discuss about the mechanisms of sediment transport and enable them to design stable channels and river training works.'],
                    'Dam Engineering -I' => ['code' => 'WRIE-108', 'weight' => 0.38, 'general_objective' => 'The students will understand about the basic concepts of dam, their applicability, importance and most suitable site that could be selected for design and construction of a dam, undertake the design, analysis and evaluation of different types of dams.'],
                    'Dam Engineering -II' => ['code' => 'WRIE-109', 'weight' => 0.31, 'general_objective' => 'Students will realize and be familiar with the ancillary components of dams or appurtenant structures which are provided for dam safety and environmental considerations and will also be understand the need of energy dissipation and outlet works in dam design and construction; explain the functions of intakes, gates, dam instrumentation and surveillance'],
                ],
            ],
            'Irrigation and Drainage Engineering' => [
                'share' => 29.85,
                'courses' => [
                    'Surface Irrigation' => ['code' => 'WRIE-110', 'weight' => 0.25, 'general_objective' => 'Students will have a knowledge of soil-water-plant relationship; crop water requirement using different approaches, understand planning and detail design of surface irrigation system components and miscellaneous irrigation Methods'],
                    'Pressurized Irrigation' => ['code' => 'WRIE-111', 'weight' => 0.2, 'general_objective' => 'Students who complete the course can analyze pressurized irrigation system and competent to understand the hydraulic, maintenance, adaptability and working principles of pressurized irrigation systems.'],
                    'Drainage Engineering' => ['code' => 'WRIE-112', 'weight' => 0.25, 'general_objective' => 'The is to aware students about the importance of drainage for Irrigated agriculture, to enable students to understand soil salinity, drainage for salinity control and land reclamation and students are able to know the different components of surface and sub-surface drainage systems.'],
                    'Irrigation Structures' => ['code' => 'WRIE-113', 'weight' => 0.3, 'general_objective' => 'The students will have sole knowledge about the irrigation system layout, analyze headwork structures for irrigation projects, conveyance and distribution structures for an irrigation scheme, deal with flow control structures, maintenance of irrigation schemes and rehabilitation of irrigation schemes.'],
                ],
            ],
            'Water Resources Study, Planning and Management' => [
                'share' => 5.97,
                'courses' => [
                    'Water Resources Planning and Management' => ['code' => 'WRIE-114', 'weight' => 1.0, 'general_objective' => 'The will introduced the planning, design, and operation of water resources systems for multiple societal objectives, with emphasis on technical tools and data available to analysts.'],
                ],
            ],
            'Water Supply and Sanitation Engineering' => [
                'share' => 5.97,
                'courses' => [
                    'Water Supply Engineering' => ['code' => 'WRIE-115', 'weight' => 1.0, 'general_objective' => 'Give students a broad understanding on planning, designing and construction of urban water supply engineering and will be able to apply the technical criteria and guidance on the assessment of demand, selection of source, collections, and transmission and distribution systems.'],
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

        $this->command->info('Water Resources and Irrigation Engineering Exit Exam Blueprint seeded successfully.');
    }
}