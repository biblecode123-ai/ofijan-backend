<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Seeder;

class BiologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Biology Exit Exam Blueprint...');

        $dept = Department::updateOrCreate(
            ['name' => 'Biology'],
            ['college_id' => 1, 'exam_category_id' => 1]
        );

        $blueprint = Blueprint::updateOrCreate(
            ['department_id' => $dept->id],
            [
                'name' => 'Biology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Biology Curriculum Committee',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Cell Biology and Genetics' => [
                'share' => 14,
                'courses' => [
                    'Cell Biology' => ['code' => 'BIO-101', 'weight' => 7, 'general_objective' => 'Understand basic knowledge concerning cellular biology'],
                    'Genetics' => ['code' => 'BIO-102', 'weight' => 7, 'general_objective' => 'To build knowledge on the fundamentals of genetics, heredity, or inheritance.'],
                ],
            ],
            'Botanical and Zoological Sciences' => [
                'share' => 46,
                'courses' => [
                    'Seed Plants' => ['code' => 'BIO-103', 'weight' => 7, 'general_objective' => 'Identify and characterize seed plants based on the morphological, physiological and adaptation features'],
                    'Plant Anatomy and Physiology' => ['code' => 'BIO-104', 'weight' => 9, 'general_objective' => 'Comprehend the concepts of anatomy, morphology, physiology and adaptation of plants to different environmental conditions.'],
                    'Vertebrate Zoology' => ['code' => 'BIO-105', 'weight' => 9, 'general_objective' => 'Identify organisms based on the morphological, physiological and behavioral characteristics'],
                    'Mammalian Anatomy & Physiology' => ['code' => 'BIO-106', 'weight' => 9, 'general_objective' => 'Comprehend the concepts of anatomy, morphology, physiology and adaptation of animals to different environmental conditions.'],
                    'Applied Entomology' => ['code' => 'BIO-107', 'weight' => 7, 'general_objective' => 'To make students aware of the applications of entomology to understand the economic losses and benefits of insects.'],
                    'Fisheries and Aquaculture' => ['code' => 'BIO-108', 'weight' => 5, 'general_objective' => null],
                ],
            ],
            'Microbiology and Biomedical Science' => [
                'share' => 19,
                'courses' => [
                    'General Microbiology' => ['code' => 'BIO-109', 'weight' => 7, 'general_objective' => 'To impart knowledge of the basic principles of bacteriology, virology, mycology, immunology and parasitology including the nature of pathogenic microorganisms, pathogenesis, laboratory diagnosis, transmission, prevention and control of diseases common in the country.'],
                    'Mycology' => ['code' => 'BIO-110', 'weight' => 5, 'general_objective' => 'To examine the biology of the true fungi and other groups of organisms traditionally classified with the fungi.'],
                    'Parasitology' => ['code' => 'BIO-111', 'weight' => 7, 'general_objective' => 'To provide students with knowledge concerning biological, epidemiological and ecological aspects of parasites causing diseases to humans and other animals.'],
                ],
            ],
            'Ecological and Environmental Biology' => [
                'share' => 12,
                'courses' => [
                    'Principles of Ecology' => ['code' => 'BIO-112', 'weight' => 7, 'general_objective' => 'To understand the distribution of biotic and abiotic factors of living things in the environment.'],
                    'Conservation and Management of Natural Resources' => ['code' => 'BIO-113', 'weight' => 5, 'general_objective' => 'To protect and preserve the flora and fauna to maintain the balance in the ecosystem.'],
                ],
            ],
            'Lab and Field Techniques and Scientific Writing' => [
                'share' => 9,
                'courses' => [
                    'Biological Laboratory & Field Techniques' => ['code' => 'BIO-114', 'weight' => 5, 'general_objective' => 'To apply traditional and modern biological techniques to identify potential pathogens and solve aspects of scientific problems.'],
                    'Research Methods and Report Writing in Science' => ['code' => 'BIO-115', 'weight' => 5, 'general_objective' => 'Carry out basic practical researches and their presentation'],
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

        $this->command->info('Biology Exit Exam Blueprint seeded successfully.');
    }
}