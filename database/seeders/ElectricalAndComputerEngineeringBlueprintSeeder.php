<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectricalAndComputerEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Electrical and Computer Engineering Exit Exam Blueprint...');

        $deptName = 'Electrical and Computer Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Electrical and Computer Engineering',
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
                'name' => 'Electrical and Computer Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Bisrat Derebssa, PhD, AAU, Tadie Birhan, Wehib Abubeker',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Core' => [
                'share' => 50,
                'courses' => [
                    'Fundamental of Electrical Engineering' => ['code' => 'ECE-101', 'weight' => 9, 'general_objective' => null],
                    'Computer programming (Introduction to computing)' => ['code' => 'ECE-102', 'weight' => 8, 'general_objective' => null],
                    'Applied Electronics (I)' => ['code' => 'ECE-103', 'weight' => 9, 'general_objective' => null],
                    'Signals and system analysis' => ['code' => 'ECE-104', 'weight' => 8, 'general_objective' => null],
                    'Digital Logic Design' => ['code' => 'ECE-105', 'weight' => 8, 'general_objective' => null],
                    'Network analysis and synthesis' => ['code' => 'ECE-106', 'weight' => 8, 'general_objective' => null],
                ],
            ],
            'Computer Engineering Specialization' => [
                'share' => 50,
                'courses' => [
                    'Object oriented programming' => ['code' => 'ECE-107', 'weight' => 8, 'general_objective' => null],
                    'Computer architecture and organization' => ['code' => 'ECE-108', 'weight' => 9, 'general_objective' => null],
                    'Microcomputers and Interfacing' => ['code' => 'ECE-109', 'weight' => 8, 'general_objective' => null],
                    'Data Communication and Computer Networks' => ['code' => 'ECE-110', 'weight' => 9, 'general_objective' => null],
                    'Embedded Systems' => ['code' => 'ECE-111', 'weight' => 8, 'general_objective' => null],
                    'Data structure' => ['code' => 'ECE-112', 'weight' => 8, 'general_objective' => null],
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

        $this->command->info('Electrical and Computer Engineering Exit Exam Blueprint seeded successfully.');
    }
}