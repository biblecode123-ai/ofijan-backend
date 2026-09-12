<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileChemicalProcessEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Textile Chemical Process Engineering Exit Exam Blueprint...');

        $deptName = 'Textile Chemical Process Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Textile Chemical Process Engineering (TCPE)',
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
                'name' => 'Textile Chemical Process Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Yalewlet Arega, Gemeda Gebino',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Textile materials' => [
                'share' => 29,
                'courses' => [
                    'Polymer science' => ['code' => 'TCPE-101', 'weight' => 6, 'general_objective' => null],
                    'Textile fibers' => ['code' => 'TCPE-102', 'weight' => 9, 'general_objective' => null],
                    'Textile manufacturing' => ['code' => 'TCPE-103', 'weight' => 9, 'general_objective' => null],
                    'Technical textiles' => ['code' => 'TCPE-104', 'weight' => 5, 'general_objective' => null],
                ],
            ],
            'Textile pre-treatment and dyeing' => [
                'share' => 26,
                'courses' => [
                    'Textile pre-treatment' => ['code' => 'TCPE-105', 'weight' => 6, 'general_objective' => null],
                    'Dyeing of natural fibers' => ['code' => 'TCPE-106', 'weight' => 6, 'general_objective' => null],
                    'Dyeing of man-made fibers and blends' => ['code' => 'TCPE-107', 'weight' => 5, 'general_objective' => null],
                    'Dyes and auxiliaries' => ['code' => 'TCPE-108', 'weight' => 9, 'general_objective' => null],
                ],
            ],
            'Textile printing & finishing' => [
                'share' => 21,
                'courses' => [
                    'Textile printing technology' => ['code' => 'TCPE-109', 'weight' => 8, 'general_objective' => null],
                    'Textile finishing technology' => ['code' => 'TCPE-110', 'weight' => 8, 'general_objective' => null],
                    'Wet processing machine design and maintenance' => ['code' => 'TCPE-111', 'weight' => 5, 'general_objective' => null],
                ],
            ],
            'Advances in textile processing' => [
                'share' => 24,
                'courses' => [
                    'Textile testing and quality control' => ['code' => 'TCPE-112', 'weight' => 9, 'general_objective' => null],
                    'Colour measurement and communication' => ['code' => 'TCPE-113', 'weight' => 8, 'general_objective' => null],
                    'Environmental engineering in textiles' => ['code' => 'TCPE-114', 'weight' => 7, 'general_objective' => null],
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

        $this->command->info('Textile Chemical Process Engineering Exit Exam Blueprint seeded successfully.');
    }
}