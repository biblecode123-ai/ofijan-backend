<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemicalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Chemical Engineering Exit Exam Blueprint...');

        $deptName = 'Chemical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Chemical Engineering',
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
                'name' => 'Chemical Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Zenamarkos Bantie (PhD) - BDU',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Chemical Engineering Basics' => [
                'share' => 20,
                'courses' => [
                    'Fundamentals of Chemical Engineering' => ['code' => 'CHEM-101', 'weight' => 4, 'general_objective' => null],
                    'Chemical Engineering Thermodynamics I' => ['code' => 'CHEM-102', 'weight' => 4, 'general_objective' => null],
                    'Chemical Engineering Thermodynamics II' => ['code' => 'CHEM-103', 'weight' => 4, 'general_objective' => null],
                    'Mechanical Unit Operations' => ['code' => 'CHEM-104', 'weight' => 4, 'general_objective' => null],
                    'Fluid Mechanics for Chemical Engineers' => ['code' => 'CHEM-105', 'weight' => 4, 'general_objective' => null],
                ],
            ],
            'Chemical and Bio-chemical Reaction Engineering' => [
                'share' => 12,
                'courses' => [
                    'Chemical Reaction Kinetics' => ['code' => 'CHEM-106', 'weight' => 4, 'general_objective' => null],
                    'Chemical Reactor Design' => ['code' => 'CHEM-107', 'weight' => 5, 'general_objective' => null],
                    'Fundamentals of Biochemical Engineering' => ['code' => 'CHEM-108', 'weight' => 4, 'general_objective' => null],
                ],
            ],
            'Transport phenomena and separation processes' => [
                'share' => 12,
                'courses' => [
                    'Thermal Unit Operations' => ['code' => 'CHEM-109', 'weight' => 4, 'general_objective' => null],
                    'Heat and Mass Transfer' => ['code' => 'CHEM-110', 'weight' => 4, 'general_objective' => null],
                    'Mass Transfer Unit Operation' => ['code' => 'CHEM-111', 'weight' => 5, 'general_objective' => null],
                ],
            ],
            'Environmental Engineering' => [
                'share' => 4,
                'courses' => [
                    'Basic Environmental Engineering' => ['code' => 'CHEM-112', 'weight' => 4, 'general_objective' => null],
                ],
            ],
            'Process Industries and Control' => [
                'share' => 8,
                'courses' => [
                    'Process Industries' => ['code' => 'CHEM-113', 'weight' => 4, 'general_objective' => null],
                    'Process Dynamics and Control' => ['code' => 'CHEM-114', 'weight' => 4, 'general_objective' => null],
                ],
            ],
            'Chemical Engineering Design' => [
                'share' => 12,
                'courses' => [
                    'Fluid Machines in Chemical Engineering' => ['code' => 'CHEM-115', 'weight' => 4, 'general_objective' => null],
                    'Chemical Engineering Apparatus Design' => ['code' => 'CHEM-116', 'weight' => 4, 'general_objective' => null],
                    'Plant Design and Engineering Economics' => ['code' => 'CHEM-117', 'weight' => 4, 'general_objective' => null],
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

        $this->command->info('Chemical Engineering Exit Exam Blueprint seeded successfully.');
    }
}