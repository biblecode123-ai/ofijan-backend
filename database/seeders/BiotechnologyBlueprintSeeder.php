<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class BiotechnologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Biotechnology Exit Exam Blueprint...');

        $dept = Department::updateOrCreate(
            ['name' => 'Biotechnology'],
            ['college_id' => 1, 'exam_category_id' => 1]
        );

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'name' => 'Biotechnology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Ebrahim Mama, Mr. Sefinew Tilahun, Mr. Tegegne Bayih',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Microbial and Industrial Biotechnology' => [
                'share' => 27,
                'courses' => [
                    'Microbial Biotechnology' => ['code' => 'BT-101', 'weight' => 7.89, 'general_objective' => 'Assess the application of microbes in industrial, agricultural and environmental biotechnology'],
                    'Food Biotechnology' => ['code' => 'BT-102', 'weight' => 5.26, 'general_objective' => 'Applying the fundamental principle and processing of food technologies'],
                    'Industrial Biotechnology' => ['code' => 'BT-103', 'weight' => 7.89, 'general_objective' => 'Apply the principles of biotechnology industries to develop bio-based products'],
                    'Enzyme Technology' => ['code' => 'BT-104', 'weight' => 7.89, 'general_objective' => 'Apply the process of enzyme production and their wide application for different commercial products'],
                ],
            ],
            'Agricultural Biotechnology' => [
                'share' => 21,
                'courses' => [
                    'Plant Biotechnology' => ['code' => 'BT-105', 'weight' => 5.26, 'general_objective' => 'Understanding gene transfer, cloning, Crop improvement technology and GMO'],
                    'Animal Biotechnology' => ['code' => 'BT-106', 'weight' => 5.26, 'general_objective' => 'Assess fertilization and Embryogenesis, cell culture techniques and genetic engineering in animals'],
                    'Plant Cell and Tissue Culture' => ['code' => 'BT-107', 'weight' => 5.26, 'general_objective' => 'Understand the formulation and combination of media for the growth of different culture'],
                ],
            ],
            'Basic Biotechnology' => [
                'share' => 18,
                'courses' => [
                    'Molecular Biology' => ['code' => 'BT-108', 'weight' => 5.26, 'general_objective' => 'Know the central dogma of molecular biology - DNA replication, transcription and translation processes.'],
                    'Techniques in Molecular Biology' => ['code' => 'BT-109', 'weight' => 5.26, 'general_objective' => 'Acquire the basic skills in molecular biology'],
                ],
            ],
            'Medical Biotechnology' => [
                'share' => 16,
                'courses' => [
                    'Medical Biotechnology' => ['code' => 'BT-110', 'weight' => 7.89, 'general_objective' => 'To understand overall application of medical biotechnology in treatment of diseases'],
                    'Immunology and Immunotechnology' => ['code' => 'BT-111', 'weight' => 7.89, 'general_objective' => 'Know the basic principles of immunology and immunotechnology'],
                ],
            ],
            'Environmental Biotechnology' => [
                'share' => 14,
                'courses' => [
                    'Environmental Biotechnology' => ['code' => 'BT-112', 'weight' => 7.89, 'general_objective' => 'Know the methods used for removal of pollutants and wastes from the environment using biological methods'],
                    'Biosafety and Intellectual Property Right in Biotechnology' => ['code' => 'BT-113', 'weight' => 5.26, 'general_objective' => 'Understand environmental problems posed by human and natural phenomena'],
                ],
            ],
            'Genomics and Bioinformatics' => [
                'share' => 13,
                'courses' => [
                    'Genetic Engineering' => ['code' => 'BT-114', 'weight' => 7.89, 'general_objective' => 'Understand what genetic engineering is and its application in various discipline'],
                    'Bioinformatics' => ['code' => 'BT-115', 'weight' => 7.89, 'general_objective' => 'Know molecular data analysis and tools'],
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

        $this->command->info('Biotechnology Exit Exam Blueprint seeded successfully.');
    }
}