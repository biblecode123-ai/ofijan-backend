<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhysicsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Physics Exit Exam Blueprint...');

        $deptName = 'Physics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Physics',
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
                'name' => 'Physics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Physics Curriculum Committee',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Classical Mechanics' => [
                'share' => 26,
                'courses' => [
                    'Mechanics' => ['code' => 'PHYS-101', 'weight' => 10.4, 'general_objective' => 'Acquire basic knowledge in mechanics; Acquire basic problem solving skills in mechanics; identify applications of mechanics in real life.'],
                    'Fluid and Thermal Physics' => ['code' => 'PHYS-102', 'weight' => 7.8, 'general_objective' => 'Acquire basic knowledge in Fluid and thermal physics; Acquire fundamental skills in Fluid and thermal physics; Identify applications of fluid and thermal physics'],
                    'Classical Mechanics' => ['code' => 'PHYS-103', 'weight' => 7.8, 'general_objective' => 'Acquire basic knowledge in classical mechanics; Acquire problem solving skills in classical mechanics'],
                ],
            ],
            'Electromagnetic theory' => [
                'share' => 26,
                'courses' => [
                    'Electromagnetism' => ['code' => 'PHYS-104', 'weight' => 10.4, 'general_objective' => 'Acquire basic knowledge in Electromagnetism; Acquire problem solving skills in Electromagnetism; Acquire skills in constructing electrical circuits'],
                    'Electrodynamics I' => ['code' => 'PHYS-105', 'weight' => 7.8, 'general_objective' => 'Acquire basic knowledge in Electrodynamics; Acquire problem solving skills in Electrodynamics'],
                    'Laser and Optics' => ['code' => 'PHYS-106', 'weight' => 7.8, 'general_objective' => 'Acquire basic knowledge in optics and laser physics; Acquire fundamental skills of solving problems related to optics and laser physics'],
                ],
            ],
            'Quantum Physics' => [
                'share' => 24,
                'courses' => [
                    'Modern Physics' => ['code' => 'PHYS-107', 'weight' => 8, 'general_objective' => 'Acquire basic knowledge in Modern Physics; Acquire problem solving skills to problems related to Modern Physics'],
                    'Quantum Mechanics I' => ['code' => 'PHYS-108', 'weight' => 8, 'general_objective' => 'Acquire basic knowledge in Quantum mechanics; Acquire fundamental skills of solving problem related to Quantum mechanics'],
                    'Nuclear Physics' => ['code' => 'PHYS-109', 'weight' => 8, 'general_objective' => 'Acquire basic knowledge in Nuclear physics; Acquire fundamental skills of solving problems related to Nuclear physics'],
                ],
            ],
            'Condensed matter Physics' => [
                'share' => 24,
                'courses' => [
                    'Statistical Physics' => ['code' => 'PHYS-110', 'weight' => 8, 'general_objective' => 'Acquire basic knowledge in Statistical physics; Acquire fundamental skills of solving problems related to Statistical physics'],
                    'Introduction to condensed matter Physics' => ['code' => 'PHYS-111', 'weight' => 8, 'general_objective' => 'Acquire basic knowledge in condensed matter Physics; Acquire fundamental skills of solving problems related to condensed matter physics'],
                    'Electronics' => ['code' => 'PHYS-112', 'weight' => 8, 'general_objective' => 'Acquire basic knowledge in Electronics; Acquire basic skills that enables him/her to design simple electronic devices'],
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

        $this->command->info('Physics Exit Exam Blueprint seeded successfully.');
    }
}