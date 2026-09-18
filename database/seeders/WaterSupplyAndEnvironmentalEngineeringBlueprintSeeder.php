<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaterSupplyAndEnvironmentalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Water Supply and Environmental Engineering Exit Exam Blueprint...');

        $deptName = 'Water Supply and Environmental Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Water Supply and Environmental Engineering',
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
                'name' => 'Water Supply and Environmental Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Kindeneh Bekele Emiru, Zenebe Amele Sahile, Tadese Gindo Kebebe',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Water Supply' => [
                'share' => 21,
                'courses' => [
                    'Water supply Engineering' => ['code' => 'WSEE-101', 'weight' => 0.38, 'general_objective' => 'Students will understand the design of water supply system'],
                    'Water treatment' => ['code' => 'WSEE-102', 'weight' => 0.38, 'general_objective' => 'Students will understand the various methods of water treatment systems.'],
                    'Community water supply and Sanitation' => ['code' => 'WSEE-103', 'weight' => 0.25, 'general_objective' => 'Students will have a broad knowledge of community water supply and sanitation system'],
                ],
            ],
            'Wastewater Engineering' => [
                'share' => 18,
                'courses' => [
                    'Sewer system' => ['code' => 'WSEE-104', 'weight' => 0.43, 'general_objective' => 'Students will be able to plan, design and construction of sewerage system.'],
                    'Wastewater treatment' => ['code' => 'WSEE-105', 'weight' => 0.57, 'general_objective' => 'Students will understand various types of wastewater treatment systems'],
                ],
            ],
            'Industrial waste and Environmental protection' => [
                'share' => 13,
                'courses' => [
                    'Solid and hazardous waste management' => ['code' => 'WSEE-106', 'weight' => 0.4, 'general_objective' => 'Students will able to understand the basics of Solid and hazardous waste management system'],
                    'Air, noise and soil pollution and management' => ['code' => 'WSEE-107', 'weight' => 0.6, 'general_objective' => 'Students will understand various mechanism of Air, noise and soil pollution control and its management'],
                ],
            ],
            'Water Resources and Environment' => [
                'share' => 24,
                'courses' => [
                    'Introduction to Environmental Engineering' => ['code' => 'WSEE-108', 'weight' => 0.22, 'general_objective' => 'Students will understand essential science and engineering principles needed for environmental engineering'],
                    'Environmental Impact Assessment' => ['code' => 'WSEE-109', 'weight' => 0.22, 'general_objective' => 'Students will understand philosophy and methodology to assess environmental impacts of development projects'],
                    'Groundwater Hydrology' => ['code' => 'WSEE-110', 'weight' => 0.33, 'general_objective' => 'Students will understand basic concept of Groundwater Hydrology'],
                    'Water and Environmental law' => ['code' => 'WSEE-111', 'weight' => 0.22, 'general_objective' => 'Students will understand the basic knowledge of relevant Ethiopian, regional and international legal considerations for water law, efficient environmental protection.'],
                ],
            ],
            'Water Quality and Sanitation' => [
                'share' => 19,
                'courses' => [
                    'Water supply and sanitation Installation' => ['code' => 'WSEE-112', 'weight' => 0.43, 'general_objective' => 'Students will be able to design water supply and sanitation system installation for buildings'],
                    'Water Quality Management and Modeling' => ['code' => 'WSEE-113', 'weight' => 0.29, 'general_objective' => 'Students will understand the basic knowledge of water quality management and modelling'],
                    'Sanitation' => ['code' => 'WSEE-114', 'weight' => 0.29, 'general_objective' => 'Students will understand the basic knowledge of Sanitation system'],
                ],
            ],
            'Construction Material' => [
                'share' => 5,
                'courses' => [
                    'Construction materials' => ['code' => 'WSEE-115', 'weight' => 1.0, 'general_objective' => 'Students will identify and utilization of different construction materials.'],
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

        $this->command->info('Water Supply and Environmental Engineering Exit Exam Blueprint seeded successfully.');
    }
}