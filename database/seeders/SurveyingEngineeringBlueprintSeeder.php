<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SurveyingEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Surveying Engineering Exit Exam Blueprint...');

        $deptName = 'Surveying Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Surveying Engineering',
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
                'name' => 'Surveying Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2022',
                'compiled_by' => 'Abel Daniel, Shimelis Girma',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basics of Surveying' => [
                'share' => 29,
                'courses' => [
                    'Fundamentals of Surveying' => ['code' => 'SVE-101', 'weight' => 0.2, 'general_objective' => 'Basic concepts of surveying, applications, instruments, angles and distance measurement and traversing.'],
                    'Route Surveying' => ['code' => 'SVE-102', 'weight' => 0.2, 'general_objective' => 'Student will understand and perform route surveying, types of curves, setting out and earth work.'],
                    'Topographic Surveying' => ['code' => 'SVE-103', 'weight' => 0.2, 'general_objective' => 'Students will understand and perform in collecting natural and man-made features and topographic mapping.'],
                    'Construction Surveying' => ['code' => 'SVE-104', 'weight' => 0.2, 'general_objective' => 'Students will use the surveying knowledge for linear engineering and construction.'],
                    'Cadastral Surveying' => ['code' => 'SVE-105', 'weight' => 0.2, 'general_objective' => 'Understand the need for efficient and effective land administration systems and spatial data infrastructures.'],
                ],
            ],
            'GIS and Cartography' => [
                'share' => 29,
                'courses' => [
                    'Cartography' => ['code' => 'SVE-106', 'weight' => 0.4, 'general_objective' => 'Able to design and compile different purpose maps and to project and compile maps using recommended software programs.'],
                    'GIS' => ['code' => 'SVE-107', 'weight' => 0.4, 'general_objective' => 'Student will understand basic concepts, data models and GIS data analysis techniques for decision making process.'],
                    'Spatial Database Management System' => ['code' => 'SVE-108', 'weight' => 0.2, 'general_objective' => 'Students will understand and develop spatial and attribute data organization, manipulation, and storing using different database system.'],
                ],
            ],
            'Remote Sensing and Photogrammetry' => [
                'share' => 23,
                'courses' => [
                    'Remote Sensing' => ['code' => 'SVE-109', 'weight' => 0.25, 'general_objective' => 'Student will be able to understand concepts of remote sensing, and basic image processing.'],
                    'Digital Image Analysis' => ['code' => 'SVE-110', 'weight' => 0.25, 'general_objective' => 'Student will be able to understand and perform image restoration and analysis.'],
                    'Photogrammetry' => ['code' => 'SVE-111', 'weight' => 0.5, 'general_objective' => 'Read, interpret and use aerial photographs for various purposes, photo resection and orientation and creating an orthophoto and vector map.'],
                ],
            ],
            'Geodesy' => [
                'share' => 18,
                'courses' => [
                    'Geodesy (Introduction and Control Surveying)' => ['code' => 'SVE-112', 'weight' => 0.33, 'general_objective' => 'Students will be able to compute fundamental components of the ellipsoid and parameters in geodesy.'],
                    'Global Positioning System (GPS)' => ['code' => 'SVE-113', 'weight' => 0.33, 'general_objective' => 'The student will be able to determine the position of points using satellite positioning system.'],
                    'Adjustment of Surveying Measurements' => ['code' => 'SVE-114', 'weight' => 0.33, 'general_objective' => 'Student will perform statistical concept of error propagation and adjustment.'],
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

        $this->command->info('Surveying Engineering Exit Exam Blueprint seeded successfully.');
    }
}