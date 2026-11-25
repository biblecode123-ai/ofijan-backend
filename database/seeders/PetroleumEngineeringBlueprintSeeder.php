<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PetroleumEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Petroleum Engineering Exit Exam Blueprint...');

        $deptName = 'Petroleum Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Petroleum Engineering',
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
                'name' => 'Petroleum Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Muhiyadin Moalin, Sadam Habib',
                'is_active' => true,
            ]
        );

        $themesData = [
            'HSE, Sustainability and General Petroleum Engineering' => [
                'share' => 25,
                'courses' => [
                    'Petroleum HSE (Health, Safety and Environment)' => ['code' => 'PETR-101', 'weight' => 0.32, 'general_objective' => 'This course covers one of the most important aspects of the petroleum industry; namely HSE (health, safety and environment) stewardship in all phase petroleum resources exploitations.'],
                    'Mechanics of Materials- (Statics & Dynamics)' => ['code' => 'PETR-102', 'weight' => 0.32, 'general_objective' => 'This course outlines the principles of mechanics applied to different materials and to develop solving skills through the applications of this principles to basics engineering problems'],
                    'Fluid Mechanics' => ['code' => 'PETR-103', 'weight' => 0.32, 'general_objective' => 'This course outlines reservoir management two phase flow in pipes occurs and also covers pressure hydrostatics and buoyance'],
                ],
            ],
            'Drilling and Completions Engineering' => [
                'share' => 25,
                'courses' => [
                    'Drilling Engineering' => ['code' => 'PETR-104', 'weight' => 0.32, 'general_objective' => 'Its aim is to provide students with a fundamental understanding of petroleum well drilling procedures, it\'s mechanics and design methodology'],
                    'Introductory Applied Structural Geology' => ['code' => 'PETR-105', 'weight' => 0.32, 'general_objective' => 'This course student will be introduced to technique of recording and analyzing structural data'],
                    'Well Completion and Design' => ['code' => 'PETR-106', 'weight' => 0.32, 'general_objective' => 'This course covers major considerations for well completions from near-wellbore to oilfield facilities\' interface'],
                ],
            ],
            'Reservoir Engineering' => [
                'share' => 25,
                'courses' => [
                    'Reservoir Engineering' => ['code' => 'PETR-107', 'weight' => 0.32, 'general_objective' => 'This course introduces students to reservoir rock properties such as porosity permeability, wettability, capillary pressure, etc. and their relation to storage and production of oil and gas wells'],
                    'Petroleum Economics and Asset Evaluation' => ['code' => 'PETR-108', 'weight' => 0.32, 'general_objective' => 'This course introduces students to an overview of petroleum economics and asset valuation, including importance cashflow and net present value'],
                    'Enhanced Oil Recovery (EOR)' => ['code' => 'PETR-109', 'weight' => 0.32, 'general_objective' => 'This course introduces students to practical application of water flooding as a method of secondary recovery to enhance oilfield production'],
                ],
            ],
            'Production Engineering, Facilities Design and Projects' => [
                'share' => 21,
                'courses' => [
                    'Production Engineering' => ['code' => 'PETR-110', 'weight' => 0.33, 'general_objective' => 'This course introduces students to the oil and gas industry. The course offers petroleum and natural gas engineering students the opportunity to gain technical and commercial understanding of the industry'],
                    'Fundamentals of Liquefied Natural Gas (LNG)' => ['code' => 'PETR-111', 'weight' => 0.33, 'general_objective' => 'This course provides on presenting through understanding of LNG liquefaction and regasification facility operations from the process side and the reasons rapid expansion and evaluation industry.'],
                    'Petroleum Surface Facilities Design and Operations' => ['code' => 'PETR-113', 'weight' => 0.33, 'general_objective' => 'This course introduces students to oilfield surface facilities used in oil and gas production'],
                ],
            ],
            'Data Science and Engineering Analytics' => [
                'share' => 4,
                'courses' => [
                    'Data Science in Petroleum Using Python' => ['code' => 'PETR-114', 'weight' => 0.5, 'general_objective' => 'This course will help petroleum engineers in petroleum data analytics tools gain insight into how best to develop tools and solve practical problems using data science'],
                    'Numerical Methods for Engineers' => ['code' => 'PETR-115', 'weight' => 0.5, 'general_objective' => 'This is an introductory course into reservoir simulations. Major topics covered are numerical methods like finite difference method, and building blocks for constructing representative reservoir model for a given oilfield'],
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

        $this->command->info('Petroleum Engineering Exit Exam Blueprint seeded successfully.');
    }
}