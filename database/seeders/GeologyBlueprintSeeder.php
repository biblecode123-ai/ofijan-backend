<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Geology Exit Exam Blueprint...');

        $deptName = 'Geology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Geology',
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
                'name' => 'Geology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Prof. Gezahegn Yirgu and Dr. Worash Getaneh',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Earth materials (crystals, minerals, rocks, sediments)' => [
                'share' => 40,
                'courses' => [
                    'Crystallography & Mineral optics' => ['code' => 'GEOL-103', 'weight' => 0, 'general_objective' => null],
                    'Mineralogy' => ['code' => 'GEOL-104', 'weight' => 0, 'general_objective' => null],
                    'Sedimentary Petrology' => ['code' => 'GEOL-106', 'weight' => 0, 'general_objective' => null],
                    'Igneous Petrology' => ['code' => 'GEOL-107', 'weight' => 0, 'general_objective' => null],
                    'Metamorphic Petrology' => ['code' => 'GEOL-108', 'weight' => 0, 'general_objective' => null],
                    'Geochemistry' => ['code' => 'GEOL-111', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Historical geology' => [
                'share' => 5,
                'courses' => [
                    'Paleontology' => ['code' => 'GEOL-101', 'weight' => 0, 'general_objective' => null],
                    'Stratigraphy & Earth History' => ['code' => 'GEOL-102', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Earth structure and tectonics' => [
                'share' => 10,
                'courses' => [
                    'Structural Geology' => ['code' => 'GEOL-105', 'weight' => 0, 'general_objective' => null],
                    'Geophysics' => ['code' => 'GEOL-112', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Mapping' => [
                'share' => 20,
                'courses' => [
                    'Mapping Techniques and Report Writing' => ['code' => 'GEOL-109', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Geological resources' => [
                'share' => 15,
                'courses' => [
                    'Principles of Hydrogeology' => ['code' => 'GEOL-113', 'weight' => 0, 'general_objective' => null],
                    'Economic Geology' => ['code' => 'GEOL-115', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Engineering and environment' => [
                'share' => 5,
                'courses' => [
                    'Engineering Geology' => ['code' => 'GEOL-114', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Geology of Ethiopia' => [
                'share' => 5,
                'courses' => [
                    'Geology of Ethiopia' => ['code' => 'GEOL-110', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Geology Exit Exam Blueprint seeded successfully.');
    }
}