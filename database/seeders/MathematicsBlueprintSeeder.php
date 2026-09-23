<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathematicsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Mathematics Exit Exam Blueprint...');

        $deptName = 'Mathematics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science (BSc) in Mathematics',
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
                'name' => 'Mathematics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Mathematics Curriculum Committee',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Analysis' => [
                'share' => 37,
                'courses' => [
                    'Calculus I' => ['code' => 'MATH-101', 'weight' => 9, 'general_objective' => 'To introduce the basic concepts of limit, continuity, differentiation, integration, and some of their applications.'],
                    'Calculus II' => ['code' => 'MATH-102', 'weight' => 9, 'general_objective' => 'The main objective of this course is to lay strong foundation to theoretical concepts and techniques in calculus that are needed for the advanced studies in pure and applied mathematics.'],
                    'Calculus of Functions of Several Variables' => ['code' => 'MATH-103', 'weight' => 10, 'general_objective' => 'The course extends the notion of differential and integral of functions of one variable to functions of several variables to develop more advanced ideas that are essential in pure and applied mathematics.'],
                    'Calculus of Function of Complex Variables' => ['code' => 'MATH-104', 'weight' => 9, 'general_objective' => 'To promote students to appreciate striking results and applications of complex analysis which are not revealed in the theory of functions of one variable and equips them with profound and elegant mathematical proofs.'],
                ],
            ],
            'Numerical Analysis/Optimization' => [
                'share' => 20,
                'courses' => [
                    'Numerical Analysis I' => ['code' => 'MATH-105', 'weight' => 7, 'general_objective' => 'The course aims at introducing students in finding numerical solutions to problems for which analytical solutions either do not exist or are not easily obtainable. It help student develop programming skills.'],
                    'Linear Optimization' => ['code' => 'MATH-106', 'weight' => 7, 'general_objective' => 'The course intends to introduce students to both theoretical and algorithmic aspects of linear optimization, like linear programming, geometric and simplex methods, duality theory and further variations of the simplex method, sensitivity analysis, interior point methods and transportation problems.'],
                    'Mathematical Modeling' => ['code' => 'MATH-107', 'weight' => 6, 'general_objective' => 'The course aims at providing a concise mathematical formulation of characteristic problems of real life with emphasis on quantitative aspects of the problems. It develops the basic concepts and methods in modeling focusing on forecasting relevant solutions to specified area problems.'],
                ],
            ],
            'Differential Equations' => [
                'share' => 22,
                'courses' => [
                    'Ordinary Differential Equations' => ['code' => 'MATH-108', 'weight' => 9, 'general_objective' => 'The course targets to introduce the basic theory of linear ODEs and systems of linear ODEs together with various techniques of solution methods.'],
                    'Partial Differential Equations' => ['code' => 'MATH-109', 'weight' => 7, 'general_objective' => 'To introduce students to the concepts and analytical methods for solving partial differential equations.'],
                    'Financial Mathematics I' => ['code' => 'MATH-110', 'weight' => 6, 'general_objective' => 'To discuss the basic concepts of Financial Mathematics which are useful for Financial Markets. Hence, to reach in to its goal the course contains the basic units of financial markets such as basic finance, probability spaces, random variables, options and arbitrage, Discrete-Time Portfolio Processes and expectations.'],
                ],
            ],
            'Algebra' => [
                'share' => 21,
                'courses' => [
                    'Modern Algebra I' => ['code' => 'MATH-111', 'weight' => 7, 'general_objective' => 'The course intends to provide students with a solid introduction to modern group theory, ring theory and fields and its extension.'],
                    'Linear Algebra I' => ['code' => 'MATH-112', 'weight' => 7, 'general_objective' => 'The objective of this course is to lay down a strong foundation for advanced studies in linear algebra and related courses.'],
                    'Number Theory' => ['code' => 'MATH-113', 'weight' => 7, 'general_objective' => 'The course intends to provide basic concepts in number theory, which mainly deals with properties of integers.'],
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

        $this->command->info('Mathematics Exit Exam Blueprint seeded successfully.');
    }
}