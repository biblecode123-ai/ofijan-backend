<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Blueprints...');

        $biotech = Department::where('name', 'BSc Biotechnology')->first();
        $math = Department::where('name', 'BSc Mathematics')->first();

        if ($biotech) {
            $this->seedBiotechnologyBlueprint($biotech);
        } else {
            $this->command->warn('BSc Biotechnology department not found. Run CurriculumSeeder first.');
        }

        if ($math) {
            $this->seedMathematicsBlueprint($math);
        } else {
            $this->command->warn('BSc Mathematics department not found. Run CurriculumSeeder first.');
        }

        $this->command->info('Blueprints seeded successfully.');
    }

    private function seedBiotechnologyBlueprint(Department $dept): void
    {
        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'academic_year_ec' => '2018 E.C.',
                'published_date' => 'January, 2026',
                'compiled_by' => 'BSc Biotechnology Curriculum Committee',
            ]
        );

        $themes = [
            'Industrial & Microbial Biotechnology' => [
                'share' => 25,
                'courses' => [
                    'Microbial Biotechnology' => 8,
                    'Food Biotechnology' => 8,
                    'Industrial Biotechnology' => 5,
                    'Enzyme Technology' => 4,
                ],
            ],
            'Agricultural Biotechnology' => [
                'share' => 20,
                'courses' => [
                    'Plant Biotechnology' => 8,
                    'Animal Biotechnology' => 6,
                    'Plant Cell and Tissue Culture' => 6,
                ],
            ],
            'Basic & Molecular Biotechnology' => [
                'share' => 15,
                'courses' => [
                    'Molecular Biology' => 8,
                    'Techniques in Molecular Biology' => 7,
                ],
            ],
            'Medical Biotechnology' => [
                'share' => 15,
                'courses' => [
                    'Medical Biotechnology' => 8,
                    'Immunology and Immunotechnology' => 7,
                ],
            ],
            'Environmental Biotechnology' => [
                'share' => 15,
                'courses' => [
                    'Environmental Biotechnology' => 8,
                    'Biosafety and Intellectual Property Rights' => 7,
                ],
            ],
            'Genomics & Bioinformatics' => [
                'share' => 10,
                'courses' => [
                    'Genetic Engineering' => 5,
                    'Bioinformatics' => 5,
                ],
            ],
        ];

        $this->seedThemes($blueprint->id, $dept->id, $themes);
    }

    private function seedMathematicsBlueprint(Department $dept): void
    {
        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'academic_year_ec' => '2018 E.C.',
                'published_date' => 'January, 2026',
                'compiled_by' => 'BSc Mathematics Curriculum Committee',
            ]
        );

        $themes = [
            'Analysis' => [
                'share' => 37,
                'courses' => [
                    'Calculus I' => ['weight' => 9, 'credits' => 4, 'cognitive' => 6, 'attitude' => 1, 'psychomotor' => 2],
                    'Calculus II' => ['weight' => 9, 'credits' => 4, 'cognitive' => 5, 'attitude' => 2, 'psychomotor' => 2],
                    'Calculus of Functions of Complex Variables' => ['weight' => 9, 'credits' => 4, 'cognitive' => 7, 'attitude' => 0, 'psychomotor' => 2],
                    'Calculus of Functions of Several Variables' => ['weight' => 10, 'credits' => 4, 'cognitive' => 7, 'attitude' => 1, 'psychomotor' => 2],
                ],
            ],
            'Numerical Analysis / Optimization' => [
                'share' => 20,
                'courses' => [
                    'Numerical Analysis I' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1],
                    'Linear Optimization' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 0, 'psychomotor' => 2],
                    'Mathematical Modeling' => ['weight' => 6, 'credits' => 3, 'cognitive' => 3, 'attitude' => 1, 'psychomotor' => 2],
                ],
            ],
            'Differential Equations' => [
                'share' => 22,
                'courses' => [
                    'Ordinary Differential Equations' => ['weight' => 9, 'credits' => 4, 'cognitive' => 7, 'attitude' => 0, 'psychomotor' => 2],
                    'Partial Differential Equations' => ['weight' => 7, 'credits' => 3, 'cognitive' => 6, 'attitude' => 0, 'psychomotor' => 1],
                    'Financial Mathematics I' => ['weight' => 6, 'credits' => 3, 'cognitive' => 3, 'attitude' => 1, 'psychomotor' => 2],
                ],
            ],
            'Algebra' => [
                'share' => 21,
                'courses' => [
                    'Modern Algebra I' => ['weight' => 7, 'credits' => 3, 'cognitive' => 6, 'attitude' => 0, 'psychomotor' => 1],
                    'Linear Algebra I' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1],
                    'Number Theory' => ['weight' => 7, 'credits' => 3, 'cognitive' => 5, 'attitude' => 1, 'psychomotor' => 1],
                ],
            ],
        ];

        $courses = Course::whereHas('departments', fn ($q) => $q->where('departments.id', $dept->id))->get();

        foreach ($themes as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprint->id, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $courseInfo) {
                $course = $courses->firstWhere('name', $courseName);
                if (!$course) {
                    $this->command->warn("    Course not found: {$courseName}");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    [
                        'weight_percentage' => $courseInfo['weight'],
                        'credit_hours' => $courseInfo['credits'],
                    ]
                );

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $courseInfo['cognitive'],
                        'attitude_items' => $courseInfo['attitude'],
                        'psychomotor_items' => $courseInfo['psychomotor'],
                        'total_items' => $courseInfo['cognitive'] + $courseInfo['attitude'] + $courseInfo['psychomotor'],
                    ]
                );

                $total = $courseInfo['cognitive'] + $courseInfo['attitude'] + $courseInfo['psychomotor'];
                $this->command->info("    [{$themeName}] {$courseName}: {$courseInfo['credits']}cr {$courseInfo['weight']}% ({$courseInfo['cognitive']}C + {$courseInfo['attitude']}A + {$courseInfo['psychomotor']}P = {$total})");
            }
        }
    }

    private function seedThemes(int $blueprintId, int $departmentId, array $themesData): void
    {
        $courses = Course::whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId))->get();

        foreach ($themesData as $themeName => $themeInfo) {
            $theme = BlueprintTheme::updateOrCreate(
                ['blueprint_id' => $blueprintId, 'name' => $themeName],
                ['theme_share_percentage' => $themeInfo['share']]
            );

            foreach ($themeInfo['courses'] as $courseName => $weight) {
                $course = $courses->firstWhere('name', $courseName);
                if (!$course) {
                    $this->command->warn("    Course not found: {$courseName}");
                    continue;
                }

                $bc = BlueprintCourse::updateOrCreate(
                    ['blueprint_theme_id' => $theme->id, 'course_id' => $course->id],
                    ['weight_percentage' => $weight]
                );

                $cognitive = rand(12, 20);
                $attitude = rand(3, 8);
                $psychomotor = rand(2, 5);

                BlueprintItemDistribution::updateOrCreate(
                    ['blueprint_course_id' => $bc->id],
                    [
                        'cognitive_items' => $cognitive,
                        'attitude_items' => $attitude,
                        'psychomotor_items' => $psychomotor,
                        'total_items' => $cognitive + $attitude + $psychomotor,
                    ]
                );

                $this->command->info("    [{$themeName}] {$courseName}: {$weight}% ({$cognitive}C + {$attitude}A + {$psychomotor}P = " . ($cognitive + $attitude + $psychomotor) . " items)");
            }
        }
    }
}
