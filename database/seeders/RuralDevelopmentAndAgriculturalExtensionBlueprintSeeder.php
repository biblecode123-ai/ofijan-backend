<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuralDevelopmentAndAgriculturalExtensionBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Rural Development and Agricultural Extension Exit Exam Blueprint...');

        $deptName = 'Rural Development and Agricultural Extension';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Rural Development and Agricultural Extension',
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
                'name' => 'Rural Development and Agricultural Extension National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Hakim Hashim (Haramaya University), Kefale Eniyew (University of Gondar), Zelalem Desalegn (Debre Markos University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Sustainable Rural Development and Livelihoods' => [
                'share' => 36,
                'courses' => [
                    'Introduction to Rural Development' => ['code' => 'RDAE 211', 'weight' => 8, 'general_objective' => 'To explain the basic concepts, principles, approaches and theories of rural development'],
                    'Rural Livelihoods and Social Welfare' => ['code' => 'RDAE 411', 'weight' => 7, 'general_objective' => 'To identify and analyze the concepts and determinants of rural livelihood for sustainable development'],
                    'Gender and Youth in Rural Development' => ['code' => 'RDAE 421', 'weight' => 7, 'general_objective' => 'To understand basic concepts, theories, and gender & development approaches.'],
                    'Rural Development Policies and Strategies' => ['code' => 'RDAE 432', 'weight' => 7, 'general_objective' => 'To understand and analyze rural development policies and strategies'],
                    'Environment and Sustainable Development' => ['code' => 'RDAE 431', 'weight' => 7, 'general_objective' => 'To explain the concepts and challenges of environment and development'],
                ],
            ],
            'Agricultural Extension and Communication' => [
                'share' => 29,
                'courses' => [
                    'Introduction to Agricultural extension' => ['code' => 'RDAE 221', 'weight' => 7, 'general_objective' => 'To describe the general overview of agricultural extension'],
                    'Extension Program Planning, Monitoring and Evaluation' => ['code' => 'RDAE 222', 'weight' => 8, 'general_objective' => 'To design an effective extension program planning'],
                    'Communication for Rural Innovation' => ['code' => 'RDAE 311', 'weight' => 7, 'general_objective' => 'To equip graduates with effective communication skill'],
                    'Agricultural Knowledge and Information System' => ['code' => 'RDAE 331', 'weight' => 7, 'general_objective' => 'To grasp necessary agricultural knowledge and innovation system'],
                ],
            ],
            'Agricultural Training and Innovation system' => [
                'share' => 21,
                'courses' => [
                    'Training for Capacity Development' => ['code' => 'RDAE 332', 'weight' => 4, 'general_objective' => 'To equip students with the need and importance of training'],
                    'Agricultural and Rural Innovation Systems' => ['code' => 'RDAE 232', 'weight' => 5, 'general_objective' => 'To understand agricultural innovation system'],
                    'Participatory Approaches and Methods for Rural Innovation' => ['code' => 'RDAE 322', 'weight' => 5, 'general_objective' => 'To understand and apply the concepts of participatory approaches in rural innovation'],
                    'Adult Learning and Audio-Visual Techniques' => ['code' => 'RDAE 321', 'weight' => 7, 'general_objective' => 'To apprehend the role of audio-visual techniques in adult learning'],
                ],
            ],
            'Rural Organization' => [
                'share' => 7,
                'courses' => [
                    'Rural Organizations and Cooperatives' => ['code' => 'RDAE 442', 'weight' => 7, 'general_objective' => 'Identify the contribution of rural organization and cooperatives for rural development'],
                ],
            ],
            'Research Methodology' => [
                'share' => 7,
                'courses' => [
                    'Research Method for Social Sciences' => ['code' => 'RDAE 361', 'weight' => 7, 'general_objective' => 'To understand problem identification, data collection and analysis, interpretation, and report writing'],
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

        $this->command->info('Rural Development and Agricultural Extension Exit Exam Blueprint seeded successfully.');
    }
}