<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AfanOromoAndLiteratureBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Afan Oromo and Literature Exit Exam Blueprint...');

        $deptName = 'Afan Oromo and Literature';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts in Afan Oromo and Literature',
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
                'name' => 'Afan Oromo and Literature National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Taye Gudeta (PhD), Jimma University; Tariku Birhanu (MA), Haramaya University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Skill' => [
                'share' => 0,
                'courses' => [
                    'Afan Oromo Writing II' => ['code' => 'AFOR-101', 'weight' => 0, 'general_objective' => null],
                    'Reading Skills' => ['code' => 'AFOR-102', 'weight' => 0, 'general_objective' => null],
                    'Language Research Methodology' => ['code' => 'AFOR-103', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Linguistics' => [
                'share' => 0,
                'courses' => [
                    'Phonetics and Afan Oromo Phonology' => ['code' => 'AFOR-104', 'weight' => 0, 'general_objective' => null],
                    'Afan Oromo Syntax' => ['code' => 'AFOR-105', 'weight' => 0, 'general_objective' => null],
                    'Afan Oromo Morphology' => ['code' => 'AFOR-106', 'weight' => 0, 'general_objective' => null],
                    'Afan Oromo Semantics' => ['code' => 'AFOR-107', 'weight' => 0, 'general_objective' => null],
                    'Language Planning and Standardization' => ['code' => 'AFOR-108', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Literature' => [
                'share' => 0,
                'courses' => [
                    'Oromo Novel' => ['code' => 'AFOR-109', 'weight' => 0, 'general_objective' => null],
                    'Oromo Poetry' => ['code' => 'AFOR-110', 'weight' => 0, 'general_objective' => null],
                    'Oromo Drama' => ['code' => 'AFOR-111', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Communication' => [
                'share' => 0,
                'courses' => [
                    'Fundamentals of Journalism' => ['code' => 'AFOR-112', 'weight' => 0, 'general_objective' => null],
                    'Introduction to Communication' => ['code' => 'AFOR-113', 'weight' => 0, 'general_objective' => null],
                    'Public Relations' => ['code' => 'AFOR-114', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Afan Oromo and Literature Exit Exam Blueprint seeded successfully.');
    }
}