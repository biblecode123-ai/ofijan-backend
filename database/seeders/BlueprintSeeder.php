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
                'share' => 35,
                'courses' => [
                    'Calculus I' => 7,
                    'Calculus II' => 7,
                    'Calculus of Functions of Several Variables' => 7,
                    'Calculus of Functions of Complex Variables' => 7,
                    'Numerical Analysis I' => 7,
                ],
            ],
            'Differential Equations' => [
                'share' => 20,
                'courses' => [
                    'Ordinary Differential Equations' => 7,
                    'Partial Differential Equations' => 7,
                    'Financial Mathematics I' => 6,
                ],
            ],
            'Algebra' => [
                'share' => 25,
                'courses' => [
                    'Modern Algebra I' => 9,
                    'Linear Algebra I' => 8,
                    'Number Theory' => 8,
                ],
            ],
            'Numerical Analysis / Optimization' => [
                'share' => 20,
                'courses' => [
                    'Numerical Analysis I' => 7,
                    'Linear Optimization' => 7,
                    'Mathematical Modeling' => 6,
                ],
            ],
        ];

        $this->seedThemes($blueprint->id, $dept->id, $themes);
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
