<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinanceAndDevelopmentEconomicsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Finance and Development Economics Exit Exam Blueprint...');

        $deptName = 'Finance and Development Economics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts in Finance and Development Economics',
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
                'name' => 'Finance and Development Economics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Eftah Hizkiel Zekarias (Arba Minch University), Mihretu Elias Churko (Arba Minch University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Micro and Macro Theory' => [
                'share' => 30,
                'courses' => [
                    'Microeconomics I' => [
                        'code' => 'FDEC-101',
                        'weight' => 7,
                        'general_objective' => 'Enables the student to make economic analysis & interpretation from firms & households perspective',
                    ],
                    'Microeconomics II' => [
                        'code' => 'FDEC-102',
                        'weight' => 8,
                        'general_objective' => 'Provide the students with detailed imperfect market structures, how firms interact with different strategies in factor and product market',
                    ],
                    'Macroeconomics I' => [
                        'code' => 'FDEC-103',
                        'weight' => 8,
                        'general_objective' => 'Introduce students with aggregate economic variables such as Saving, Investment, Money, Inflation, Income determination, Unemployment and others using various economic models',
                    ],
                    'Macroeconomics II' => [
                        'code' => 'FDEC-104',
                        'weight' => 7,
                        'general_objective' => 'To enable critically examine the macro neoclassical synthesis followed by theories discussed so far in the context of developing countries.',
                    ],
                ],
            ],
            'Quantitative Method for Economics and Finance' => [
                'share' => 26,
                'courses' => [
                    'Calculus for Economics & Finance' => [
                        'code' => 'FDEC-105',
                        'weight' => 6,
                        'general_objective' => 'This course is prepared to develop the topics of differential and integral calculus. More emphasis is placed on limits, continuity, derivatives and integrals of algebraic and transcendental functions of one variable',
                    ],
                    'Linear Algebra for Economics & Finance' => [
                        'code' => 'FDEC-106',
                        'weight' => 7,
                        'general_objective' => 'This course enables to understand matrix, linear algebra, input and output linear programming.',
                    ],
                    'Econometrics I' => [
                        'code' => 'FDEC-107',
                        'weight' => 7,
                        'general_objective' => 'To enable students, have a good background knowledge on cross-sectional econometric models',
                    ],
                    'Econometrics II' => [
                        'code' => 'FDEC-108',
                        'weight' => 6,
                        'general_objective' => 'to understand time series models, estimations and tests for stationarity of data will then be discussed. It also covers introduction to simultaneous equation modeling with alternative estimation methods',
                    ],
                ],
            ],
            'Accounting and Financial Management and Financial Institutions' => [
                'share' => 24,
                'courses' => [
                    'Principle of Accounting I' => [
                        'code' => 'FDEC-109',
                        'weight' => 7,
                        'general_objective' => 'Introducing students to the accounting basics, nature of business organizations, accounting basic principles and practices, and accounting procedures.',
                    ],
                    'Principle of Accounting II' => [
                        'code' => 'FDEC-110',
                        'weight' => 7,
                        'general_objective' => 'The course deals with receivables from current assets, and fixed assets and intangible assets. The course also deals with current liabilities and Ethiopian payroll systems. In addition, the course exposes students to basic accounting for partnerships, limited liability companies, and corporations',
                    ],
                    'Financial Management I' => [
                        'code' => 'FDEC-111',
                        'weight' => 6,
                        'general_objective' => 'To perform simple financial analysis, based on the concept of time value of money and the trade of between risk and return. They can determine the cost capital of the firm and demonstrate the skills they acquire by participating in a firm\'s effort to evaluate long term investment projects.',
                    ],
                    'Financial Management II' => [
                        'code' => 'FDEC-112',
                        'weight' => 4,
                        'general_objective' => 'To emphasizes on building and applying financial models, following the principle of financial management, for planning and decision-making purposes. It explains with the help of the language of financial accounting, how top management conducts systematic analysis, builds innovative plans, understands and manages risk, and creates more profit, cash and value for the organization.',
                    ],
                ],
            ],
            'Development Theory & Public Finance' => [
                'share' => 20,
                'courses' => [
                    'Development Economics I' => [
                        'code' => 'FDEC-113',
                        'weight' => 7,
                        'general_objective' => 'To explores the principles, concepts and theories of that have been developed and applied by economists for the study of the problems of developing nations',
                    ],
                    'Development Economics II' => [
                        'code' => 'FDEC-114',
                        'weight' => 6,
                        'general_objective' => 'To provide students with an exposure of the major theories and models that deal with growth and development',
                    ],
                    'Public Finance' => [
                        'code' => 'FDEC-115',
                        'weight' => 7,
                        'general_objective' => 'The course is to acquaint students with various concepts, theories and realities of public finance such as the rationale for state in the economy, the sources and types of revenue for the public, taxing system and types of taxes,',
                    ],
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

        $this->command->info('Finance and Development Economics Exit Exam Blueprint seeded successfully.');
    }
}