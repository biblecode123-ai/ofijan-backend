<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Hotel Management Exit Exam Blueprint...');

        $deptName = 'Hotel Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Hotel Management',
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
                'name' => 'Hotel Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Thamimul Ansari.P',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basics of Hotel Management' => [
                'share' => 50,
                'courses' => [
                    'Introduction to Hotel Operation' => ['code' => 'HTLM-101', 'weight' => 8, 'general_objective' => null],
                    'Introduction to Travel and Tourism' => ['code' => 'HTLM-102', 'weight' => 5, 'general_objective' => null],
                    'Front Office Management' => ['code' => 'HTLM-103', 'weight' => 8, 'general_objective' => null],
                    'Housekeeping Management' => ['code' => 'HTLM-104', 'weight' => 7, 'general_objective' => null],
                    'Food and Beverage Preparation Management' => ['code' => 'HTLM-105', 'weight' => 7, 'general_objective' => null],
                    'Food and Beverage Service Management' => ['code' => 'HTLM-106', 'weight' => 8, 'general_objective' => null],
                    'Food nutrition and hygiene' => ['code' => 'HTLM-107', 'weight' => 7, 'general_objective' => null],
                ],
            ],
            'Hotel business operation' => [
                'share' => 30,
                'courses' => [
                    'Customer Care and Service' => ['code' => 'HTLM-108', 'weight' => 5, 'general_objective' => null],
                    'Event management' => ['code' => 'HTLM-109', 'weight' => 7, 'general_objective' => null],
                    'Training and Development in Hotel' => ['code' => 'HTLM-110', 'weight' => 5, 'general_objective' => null],
                    'Hotel engineering and maintenance' => ['code' => 'HTLM-111', 'weight' => 5, 'general_objective' => null],
                    'Food and Beverage Control' => ['code' => 'HTLM-112', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Hotel Marketing and Communication' => [
                'share' => 20,
                'courses' => [
                    'Marketing for Hotel Management' => ['code' => 'HTLM-113', 'weight' => 7, 'general_objective' => null],
                    'Hotel English' => ['code' => 'HTLM-114', 'weight' => 5, 'general_objective' => null],
                    'Administrative and business communication' => ['code' => 'HTLM-115', 'weight' => 8, 'general_objective' => null],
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

        $this->command->info('Hotel Management Exit Exam Blueprint seeded successfully.');
    }
}