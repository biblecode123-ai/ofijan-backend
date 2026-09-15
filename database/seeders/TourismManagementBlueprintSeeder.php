<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TourismManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Tourism Management Exit Exam Blueprint...');

        $deptName = 'Tourism Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts degree in Tourism Management Program',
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
                'name' => 'Tourism Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Resom Hailekiros, Fenet Mideksa',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basics of Tourism' => [
                'share' => 30,
                'courses' => [
                    'Introduction to Travel And Tourism' => ['code' => 'TOUR-101', 'weight' => 8, 'general_objective' => null],
                    'Introduction to Hotel Management' => ['code' => 'TOUR-102', 'weight' => 7, 'general_objective' => null],
                    'Natural Tourism Resources of Ethiopia' => ['code' => 'TOUR-103', 'weight' => 8, 'general_objective' => null],
                    'Cultural Tourism Resources of Ethiopia' => ['code' => 'TOUR-104', 'weight' => 7, 'general_objective' => null],
                ],
            ],
            'Tourism Development and Management' => [
                'share' => 23,
                'courses' => [
                    'Sustainable Tourism Management' => ['code' => 'TOUR-105', 'weight' => 8, 'general_objective' => null],
                    'Tourism Destination Development and Management' => ['code' => 'TOUR-106', 'weight' => 7, 'general_objective' => null],
                    'Tourism Development Policy and Planning' => ['code' => 'TOUR-107', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Tourism Business Operation' => [
                'share' => 27,
                'courses' => [
                    'Travel Agency and Tour Operation Management' => ['code' => 'TOUR-108', 'weight' => 7, 'general_objective' => null],
                    'Event Management' => ['code' => 'TOUR-109', 'weight' => 7, 'general_objective' => null],
                    'Tourism Legislation' => ['code' => 'TOUR-110', 'weight' => 5, 'general_objective' => null],
                    'Principles and Practices of Tour Guiding' => ['code' => 'TOUR-111', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Tourism Marketing and Communication' => [
                'share' => 20,
                'courses' => [
                    'Tourism Marketing' => ['code' => 'TOUR-112', 'weight' => 8, 'general_objective' => null],
                    'Front Office Management' => ['code' => 'TOUR-113', 'weight' => 7, 'general_objective' => null],
                    'Customer care and Services' => ['code' => 'TOUR-114', 'weight' => 5, 'general_objective' => null],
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

        $this->command->info('Tourism Management Exit Exam Blueprint seeded successfully.');
    }
}