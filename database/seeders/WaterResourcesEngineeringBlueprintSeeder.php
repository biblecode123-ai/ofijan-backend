<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaterResourcesEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Water Resources Engineering Exit Exam Blueprint...');

        $deptName = 'Water Resources Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Water Resources Engineering',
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
                'name' => 'Water Resources Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Lamiso Shura',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Hydrology' => [
                'share' => 20,
                'courses' => [
                    'Engineering Hydrology' => ['code' => 'WRE2202', 'weight' => 0.1, 'general_objective' => 'To develop hydrographs, frequency analysis, flood routing, reservoir capacity determination and sedimentation, and statistical analysis of hydrological parameters and generation of random numbers.'],
                    'Groundwater Engineering' => ['code' => 'WRE3204', 'weight' => 0.1, 'general_objective' => 'To understand about ground water occurrence, movement, well hydraulics, pumping test and ground water modelling'],
                ],
            ],
            'Fundamental of Hydraulics' => [
                'share' => 18,
                'courses' => [
                    'Hydraulics' => ['code' => 'WRE2204', 'weight' => 0.09, 'general_objective' => 'To equip students with fundamental knowledge of different properties of fluid, hydrostatics, fluid kinematics, fluid dynamics, boundary layer theory, basics pump and turbine and skilled with analysis of pipe flow, making dimensional analysis.'],
                    'Open Channel Hydraulics' => ['code' => 'WRE3201', 'weight' => 0.09, 'general_objective' => 'To develop a mechanistic understanding of steady and unsteady fluid flow in channels, define the concepts of open channel flow, and flow properties in open channel, compute flow in different types of channels and different flow types, Application of Different GVF, and RVF flow methods, Design of Canals'],
                ],
            ],
            'Hydraulic Structures and Hydropower Development' => [
                'share' => 31,
                'courses' => [
                    'Hydraulic Structures' => ['code' => 'WRE3202', 'weight' => 0.103, 'general_objective' => 'To understand basic principles of design of dams, select appropriate type of dam for a given site, design different types of dam, check and appreciate safety of dams.'],
                    'Hydraulic Structures II' => ['code' => 'WRE4201', 'weight' => 0.103, 'general_objective' => 'To understand the basic principles of design of appurtenant structures of dams, need of energy dissipation and their design in dams and design diversion head work and canal structures design.'],
                    'Hydropower Engineering' => ['code' => 'WRE4203', 'weight' => 0.103, 'general_objective' => 'To introduce the fundamentals of design of hydropower systems and infrastructure, select appropriate site for hydropower development, understand different types of hydropower development arrangements, assess hydropower potential, design basic layout and elements of a hydropower plant'],
                ],
            ],
            'Irrigation and Drainage Engineering' => [
                'share' => 10,
                'courses' => [
                    'Irrigation and Drainage Engineering' => ['code' => 'WRE3205', 'weight' => 0.1, 'general_objective' => 'To equip students with the various types of Irrigation and drainage construction, differentiate methods of irrigation and irrigation system components, concepts of open channel flow and water conveyance are dealt in detail'],
                ],
            ],
            'Water Resources Planning and Management' => [
                'share' => 11,
                'courses' => [
                    'Water Resources Planning & Management' => ['code' => 'WRE5201', 'weight' => 0.11, 'general_objective' => 'To introduce the planning, design, and operation of water resources systems for multiple societal objectives, with emphasis on technical tools and data available to analysts.'],
                ],
            ],
            'Water Supply Engineering' => [
                'share' => 9,
                'courses' => [
                    'Water Supply and Sewerage' => ['code' => 'WRE3203', 'weight' => 0.09, 'general_objective' => 'To understanding on planning, designing and construction of urban water supply engineering and sewerage system'],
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

        $this->command->info('Water Resources Engineering Exit Exam Blueprint seeded successfully.');
    }
}