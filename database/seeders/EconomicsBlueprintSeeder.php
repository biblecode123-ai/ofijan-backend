<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconomicsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Economics Exit Exam Blueprint...');

        $deptName = 'Economics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Economics',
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
                'name' => 'Economics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Teferi Daba (PhD), Aleka Jeldu, Getachew Petros, Ayana Anteneh, Tessema Endalkachew',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basic Microeconomics' => [
                'share' => 23.07,
                'courses' => [
                    'Microeconomics I' => ['code' => 'ECON-101', 'weight' => 7, 'general_objective' => null],
                    'Microeconomics II' => ['code' => 'ECON-102', 'weight' => 8, 'general_objective' => null],
                    'Development planning & project analysis II' => ['code' => 'ECON-103', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Basic Macroeconomics' => [
                'share' => 53.83,
                'courses' => [
                    'Macroeconomics I' => ['code' => 'ECON-104', 'weight' => 7, 'general_objective' => null],
                    'Macroeconomics II' => ['code' => 'ECON-105', 'weight' => 8, 'general_objective' => null],
                    'Development economics I' => ['code' => 'ECON-106', 'weight' => 7, 'general_objective' => null],
                    'Development economics II' => ['code' => 'ECON-107', 'weight' => 7, 'general_objective' => null],
                    'International economics I' => ['code' => 'ECON-108', 'weight' => 8, 'general_objective' => null],
                    'International economics II' => ['code' => 'ECON-109', 'weight' => 8, 'general_objective' => null],
                    'Monetary economics' => ['code' => 'ECON-110', 'weight' => 9, 'general_objective' => null],
                ],
            ],
            'Quantitative Methods in Economics with application' => [
                'share' => 23.07,
                'courses' => [
                    'Mathematical economics' => ['code' => 'ECON-111', 'weight' => 7, 'general_objective' => null],
                    'Econometrics I' => ['code' => 'ECON-112', 'weight' => 8, 'general_objective' => null],
                    'Econometrics II' => ['code' => 'ECON-113', 'weight' => 8, 'general_objective' => null],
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

        $this->command->info('Economics Exit Exam Blueprint seeded successfully.');
    }
}