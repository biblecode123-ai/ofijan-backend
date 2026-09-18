<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HydraulicAndWaterResourcesEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Hydraulic and Water Resources Engineering Exit Exam Blueprint...');

        $deptName = 'Hydraulic and Water Resources Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Hydraulic and Water Resources Engineering',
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
                'name' => 'Hydraulic and Water Resources Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January 13, 2023',
                'compiled_by' => 'Sufiyan Abdulmenan, Asegdew Gashaw, Abebe Temesgen',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fluid Mechanics' => [
                'share' => 23.08,
                'courses' => [
                    'Hydraulics I' => ['code' => 'HWRE-101', 'weight' => 0.33, 'general_objective' => 'Understand the properties and principles of fluid mechanics at a fundamental level with a mathematical approach'],
                    'Hydraulics II' => ['code' => 'HWRE-102', 'weight' => 0.33, 'general_objective' => 'Familiarize with types of flows, its phenomenon and applications in physical modelling'],
                    'Open Channel Hydraulics' => ['code' => 'HWRE-103', 'weight' => 0.33, 'general_objective' => 'Develop advanced understanding of water flow in open channels'],
                ],
            ],
            'Hydrology' => [
                'share' => 13.85,
                'courses' => [
                    'Engineering Hydrology' => ['code' => 'HWRE-104', 'weight' => 0.56, 'general_objective' => 'Understand engineering aspect of hydrology for design of water resources projects'],
                    'Groundwater Engineering' => ['code' => 'HWRE-105', 'weight' => 0.44, 'general_objective' => 'Understand groundwater resource, scope and occupancy of groundwater'],
                ],
            ],
            'Hydraulic Structures' => [
                'share' => 12.31,
                'courses' => [
                    'Hydraulic Structures I' => ['code' => 'HWRE-106', 'weight' => 0.5, 'general_objective' => 'Know the basic design principle of Hydraulic structures'],
                    'Hydraulic Structures II' => ['code' => 'HWRE-107', 'weight' => 0.5, 'general_objective' => 'Know the basic design principle of appurtenant structures'],
                ],
            ],
            'Hydropower Engineering' => [
                'share' => 13.85,
                'courses' => [
                    'Hydropower Engineering I' => ['code' => 'HWRE-108', 'weight' => 0.44, 'general_objective' => 'The students will be introduced the fundamentals of design, construction, operation, and maintenance of hydropower systems and infrastructure.'],
                    'Hydropower Engineering II' => ['code' => 'HWRE-109', 'weight' => 0.56, 'general_objective' => 'Design, plan, supervise and maintenance of hydropower scheme in general; power house and transmission lines in particular.'],
                ],
            ],
            'Water, soil and Environmental management' => [
                'share' => 27.69,
                'courses' => [
                    'Water Supply & Treatment' => ['code' => 'HWRE-110', 'weight' => 0.29, 'general_objective' => 'Plan, design and construct water supply system and water treatment plants'],
                    'Irrigation Engineering' => ['code' => 'HWRE-111', 'weight' => 0.24, 'general_objective' => 'Design irrigation system and analyze irrigation suitability'],
                    'Water Resources Planning & Management' => ['code' => 'HWRE-112', 'weight' => 0.24, 'general_objective' => 'Design and optimize water resources systems'],
                    'River Engineering and Sediment Transport' => ['code' => 'HWRE-113', 'weight' => 0.24, 'general_objective' => 'Know mechanisms of sediment transport, design stable channels and river training works.'],
                ],
            ],
            'Building and Construction Engineering' => [
                'share' => 10.77,
                'courses' => [
                    'Construction Materials' => ['code' => 'HWRE-114', 'weight' => 0.43, 'general_objective' => 'Understand the physical and chemical property of construction materials under different conditions'],
                    'Construction Planning and Management' => ['code' => 'HWRE-115', 'weight' => 0.57, 'general_objective' => 'Students will know the basic techniques of construction planning and management of water resources project'],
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

        $this->command->info('Hydraulic and Water Resources Engineering Exit Exam Blueprint seeded successfully.');
    }
}