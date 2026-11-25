<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeatherProductEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Leather Product Engineering Exit Exam Blueprint...');

        $deptName = 'Leather Product Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Leather Product Engineering',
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
                'name' => 'Leather Product Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Mr. Biniyam Solomon, Mr. Zerihun Teshome',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Introduction to Leather material and process' => [
                'share' => 20,
                'courses' => [
                    'Basic Leather Processing' => ['code' => 'LEAT-101', 'weight' => 7, 'general_objective' => null],
                    'Tanning and post tanning' => ['code' => 'LEAT-102', 'weight' => 7, 'general_objective' => null],
                    'Leather Dyeing and finishing' => ['code' => 'LEAT-103', 'weight' => 6, 'general_objective' => null],
                ],
            ],
            'Fundamentals of Leather Product Design' => [
                'share' => 8,
                'courses' => [
                    'Creative Design' => ['code' => 'LEAT-104', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Pattern Making' => [
                'share' => 31,
                'courses' => [
                    'Leather Goods Pattern Making' => ['code' => 'LEAT-105', 'weight' => 9, 'general_objective' => null],
                    'Footwear Pattern Making' => ['code' => 'LEAT-106', 'weight' => 9, 'general_objective' => null],
                    'Leather Garment Pattern Making' => ['code' => 'LEAT-107', 'weight' => 7, 'general_objective' => null],
                    'Cutting technology' => ['code' => 'LEAT-108', 'weight' => 7, 'general_objective' => null],
                ],
            ],
            'Closing Technology' => [
                'share' => 24,
                'courses' => [
                    'Footwear Closing technology' => ['code' => 'LEAT-109', 'weight' => 7, 'general_objective' => null],
                    'Leather Goods Construction' => ['code' => 'LEAT-110', 'weight' => 8, 'general_objective' => null],
                    'Leather Garment Construction' => ['code' => 'LEAT-111', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Footwear Finishing Technology' => [
                'share' => 11,
                'courses' => [
                    'Bottom Component Technology' => ['code' => 'LEAT-112', 'weight' => 4, 'general_objective' => null],
                    'Lasting and Finishing Technology' => ['code' => 'LEAT-113', 'weight' => 7, 'general_objective' => null],
                ],
            ],
            'Leather Quality Management and Testing' => [
                'share' => 6,
                'courses' => [
                    'Physical Testing of Leather and leather products' => ['code' => 'LEAT-114', 'weight' => 6, 'general_objective' => null],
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

        $this->command->info('Leather Product Engineering Exit Exam Blueprint seeded successfully.');
    }
}