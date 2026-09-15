<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatisticsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Statistics Exit Exam Blueprint...');

        $deptName = 'Statistics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Statistics',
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
                'name' => 'Statistics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Statistics Curriculum Committee',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fundamental of Statistics' => [
                'share' => 16,
                'courses' => [
                    'Basic Statistics' => ['code' => 'STAT-101', 'weight' => 7, 'general_objective' => 'Know methods of data collection, presentation, and analysis required in various discipline.'],
                    'Statistical Methods' => ['code' => 'STAT-102', 'weight' => 9, 'general_objective' => 'Know the basic concepts of parameter estimation, sampling distributions, sample size determination and hypothesis testing and ability to use these concepts for performing estimation and hypothesis testing.'],
                ],
            ],
            'Statistical Computing And Research Method' => [
                'share' => 20,
                'courses' => [
                    'Statistical Computing I' => ['code' => 'STAT-103', 'weight' => 6, 'general_objective' => 'Skills to perform data management and analysis using SPSS software and interpret outputs.'],
                    'Statistical Computing II' => ['code' => 'STAT-104', 'weight' => 6, 'general_objective' => 'Skills to perform data management and analysis using R and SAS packages and interpret outputs.'],
                    'Research Method and Sample Survey Practice' => ['code' => 'STAT-105', 'weight' => 7, 'general_objective' => 'Skills to plan and formulate statistical research and conduct sample survey.'],
                ],
            ],
            'Statistical Modeling' => [
                'share' => 38,
                'courses' => [
                    'Regression Analysis' => ['code' => 'STAT-106', 'weight' => 7, 'general_objective' => 'Ability to build a linear regression model and solve real world problems.'],
                    'Time Series Analysis' => ['code' => 'STAT-107', 'weight' => 9, 'general_objective' => 'Ability to demonstrate basic time series concepts, theories, components, methods and making forecasting and interpret the results.'],
                    'Design and Analysis of Experiments' => ['code' => 'STAT-108', 'weight' => 9, 'general_objective' => 'Understand the basic concepts of various experimental designs and their applications.'],
                    'Categorical Data Analysis' => ['code' => 'STAT-109', 'weight' => 7, 'general_objective' => 'Ability to identify and apply statistical methods and models appropriate to the categorical data.'],
                    'Statistical Quality Control' => ['code' => 'STAT-110', 'weight' => 6, 'general_objective' => 'Apply SQC techniques and procedures for quality monitoring and improvement'],
                ],
            ],
            'Statistical Theories' => [
                'share' => 13,
                'courses' => [
                    'Statistical Theory of Distribution' => ['code' => 'STAT-111', 'weight' => 6, 'general_objective' => 'Demonstrate the real world problem with statistical distributions'],
                    'Statistical Inference' => ['code' => 'STAT-112', 'weight' => 7, 'general_objective' => 'Ability to make statistical inference about the parameter value using estimation and hypothesis testing.'],
                ],
            ],
            'Social Statistics' => [
                'share' => 13,
                'courses' => [
                    'Demography' => ['code' => 'STAT-113', 'weight' => 7, 'general_objective' => 'Ability to demonstrate the techniques used in the collection of demographic data.'],
                    'Social and Economic Statistics' => ['code' => 'STAT-114', 'weight' => 6, 'general_objective' => 'Ability to use statistical methods for solving social and economic problems.'],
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

        $this->command->info('Statistics Exit Exam Blueprint seeded successfully.');
    }
}