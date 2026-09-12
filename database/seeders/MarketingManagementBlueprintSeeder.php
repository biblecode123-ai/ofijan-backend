<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketingManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Marketing Management Exit Exam Blueprint...');

        $deptName = 'Marketing Management';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Marketing Management',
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
                'name' => 'Marketing Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Yonas Admasu (MA), Dire Dawa University; Worku Alemu (PhD), Hawassa University; Andinet Worku (PhD), Addis Ababa University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fundamentals of Marketing' => [
                'share' => 29,
                'courses' => [
                    'Principles of Marketing' => ['code' => 'MKTG-101', 'weight' => 11, 'general_objective' => null],
                    'Consumer Behaviour' => ['code' => 'MKTG-102', 'weight' => 9, 'general_objective' => null],
                    'Marketing research' => ['code' => 'MKTG-103', 'weight' => 9, 'general_objective' => null],
                ],
            ],
            'Promotion & Brand Management' => [
                'share' => 17,
                'courses' => [
                    'Integrated Marketing Communication' => ['code' => 'MKTG-104', 'weight' => 8, 'general_objective' => null],
                    'Product & Brand Management' => ['code' => 'MKTG-105', 'weight' => 9, 'general_objective' => null],
                ],
            ],
            'Services and E-Marketing' => [
                'share' => 17,
                'courses' => [
                    'Services Marketing' => ['code' => 'MKTG-106', 'weight' => 9, 'general_objective' => null],
                    'E-Marketing' => ['code' => 'MKTG-107', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Sales & Channel Management' => [
                'share' => 20,
                'courses' => [
                    'Marketing Channel &Logistics Management' => ['code' => 'MKTG-108', 'weight' => 9, 'general_objective' => null],
                    'Sales Management' => ['code' => 'MKTG-109', 'weight' => 11, 'general_objective' => null],
                ],
            ],
            'Strategic & International Marketing' => [
                'share' => 37,
                'courses' => [
                    'Strategic Marketing Management' => ['code' => 'MKTG-110', 'weight' => 11, 'general_objective' => null],
                    'International Marketing' => ['code' => 'MKTG-111', 'weight' => 9, 'general_objective' => null],
                    'Business Marketing' => ['code' => 'MKTG-112', 'weight' => 8, 'general_objective' => null],
                    'Agricultural & commodity Marketing' => ['code' => 'MKTG-113', 'weight' => 9, 'general_objective' => null],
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

        $this->command->info('Marketing Management Exit Exam Blueprint seeded successfully.');
    }
}