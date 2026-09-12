<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiomedicalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Biomedical Engineering Exit Exam Blueprint...');

        $deptName = 'Biomedical Engineering';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Biomedical Engineering',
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
                'name' => 'Biomedical Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Bruihtesfa Muhabaw (University of Gondar); Hundessa Daba (Assistant Professor, Jimma University); Muliye Kibabew (Addis Ababa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basic Biomedical Engineering' => [
                'share' => 21,
                'courses' => [
                    'Biomaterials' => ['code' => 'BIOM-101', 'weight' => 8, 'general_objective' => 'Using the principles of materials science and engineering to select appropriate biomaterials for particular engineering applications, using specified design criteria.'],
                    'Biomechanics' => ['code' => 'BIOM-102', 'weight' => 8, 'general_objective' => 'To introduce and analyze biomechanical principles using stress and strain, load and deformation, and material properties.'],
                    'Biofluid Mechanics' => ['code' => 'BIOM-103', 'weight' => 6, 'general_objective' => 'To provide a basis for understanding biological fluid behavior for engineering design and control of fluid systems'],
                ],
            ],
            'Biomedical Instrumentation and Processing' => [
                'share' => 37,
                'courses' => [
                    'Biomedical Signal Processing' => ['code' => 'BIOM-104', 'weight' => 10, 'general_objective' => 'To familiarize students with the various biomedical signal processing concept'],
                    'Biomedical Instrumentation' => ['code' => 'BIOM-105', 'weight' => 18, 'general_objective' => 'To equip students with various biomedical instrumentation concepts and principles of selected medical equipment'],
                    'Biomedical Workshop Practice' => ['code' => 'BIOM-106', 'weight' => 8, 'general_objective' => 'To introduce students with hands -on practice with various healthcare technologies and procedures'],
                ],
            ],
            'Biomedical Imaging' => [
                'share' => 10,
                'courses' => [
                    'Biomedical Imaging Systems' => ['code' => 'BIOM-107', 'weight' => 10, 'general_objective' => 'To introduce students with different medical imaging modalities'],
                ],
            ],
            'Biomedical System Design' => [
                'share' => 12,
                'courses' => [
                    'Biomedical Design' => ['code' => 'BIOM-108', 'weight' => 12, 'general_objective' => 'To acquire the knowledge to carry out research for design and implementation of biomedical system'],
                ],
            ],
            'Healthcare Technology Management and Hospital Engineering' => [
                'share' => 20,
                'courses' => [
                    'Healthcare Technology Management' => ['code' => 'BIOM-109', 'weight' => 10, 'general_objective' => 'To present the essential tools and methods needed to effectively manage biomedical medical equipment that plays an essential role within a health service facility.'],
                    'Hospital Engineering' => ['code' => 'BIOM-110', 'weight' => 10, 'general_objective' => 'To work effectively as a biomedical engineer in a hospital setting'],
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

        $this->command->info('Biomedical Engineering Exit Exam Blueprint seeded successfully.');
    }
}