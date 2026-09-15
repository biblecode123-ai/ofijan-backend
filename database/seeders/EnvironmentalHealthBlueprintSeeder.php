<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnvironmentalHealthBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Environmental Health Exit Exam Blueprint...');

        $deptName = 'Environmental Health';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Environmental Health',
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
                'name' => 'Environmental Health National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Yohannes Mulugeta, Leykun Berhanu',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Water supply, health promotion and disease control' => [
                'share' => 22.2,
                'courses' => [
                    'Water supply' => ['code' => 'ENVH 3131', 'weight' => 0.25, 'general_objective' => 'Determine water quality parameters and its public health importance and design drinking water safety plan.'],
                    'Medical entomology and vector control' => ['code' => 'ENVH 3083', 'weight' => 0.25, 'general_objective' => 'To explain different orders of Arthropod and vectors of medical importance, describe their public health problems, and Synthesize integrated vector and rodent prevention and control mechanisms.'],
                    'Food safety management' => ['code' => 'ENVH 3086', 'weight' => 0.50, 'general_objective' => 'Explain food safety and quality management techniques develop checklist for sanitary inspection, explain the heath impacts of GMO, and design food born disease management mechanisms.'],
                ],
            ],
            'Waste management' => [
                'share' => 27.8,
                'courses' => [
                    'Solid waste management' => ['code' => 'ENVH 3151', 'weight' => 0.30, 'general_objective' => 'Explain integrated solid waste management systems and effectively implementation of hierarchies of solid water management.'],
                    'Hazardous waste management' => ['code' => 'ENVH 3152', 'weight' => 0.10, 'general_objective' => 'Explain the source and types of hazardous water, its health impact and apply appropriate management options.'],
                    'Wastewater management and engineering' => ['code' => 'ENVH 3133', 'weight' => 0.30, 'general_objective' => 'To characterize wastewaters, identify its health impact, and design the appropriate treatment options.'],
                    'Air pollution management' => ['code' => 'ENVH 3142', 'weight' => 0.30, 'general_objective' => 'To identify the sources and types of air pollutant, determine its environmental impact; perform air sampling and analysis to design possible prevention and control options.'],
                ],
            ],
            'Environmental risk and impact assessment' => [
                'share' => 16.7,
                'courses' => [
                    'Environmental and social impact assessment' => ['code' => 'ENVH 4172', 'weight' => 0.333, 'general_objective' => 'To comprehend the concept of EIA and perform full EIA report before and during the implementation of the project to avoid/reduce its negative impacts on the environment.'],
                    'Toxicology' => ['code' => 'ENVH 4094', 'weight' => 0.333, 'general_objective' => 'To explain toxic substances, differentiate acute and chronic effect of toxicants, and describe their fates on the environment (soil, air, water).'],
                    'Health emergency and disaster risk management' => ['code' => 'ENVH 4095', 'weight' => 0.334, 'general_objective' => 'To apply appropriate disaster management mechanisms based on the national policy and legal frameworks, identify the role of environmental experts during pre, and post disaster situation.'],
                ],
            ],
            'Ecology and environmental pollution management' => [
                'share' => 13.9,
                'courses' => [
                    'Environmental sampling and quality analysis' => ['code' => 'ENVH 3144', 'weight' => 0.60, 'general_objective' => 'To describe environmental standards for water, wastewater, air and soil, apply appropriate environmental sample collection and analysis methods to perform physical, chemical, and biological analysis.'],
                    'Ecology' => ['code' => 'ENVH 2141', 'weight' => 0.40, 'general_objective' => 'To describe ecological organization, identify ecologic impacts of human being, apply appropriate ecosystem conservation, and monitor water quality using bio-indictors.'],
                ],
            ],
            'Residential and occupational health' => [
                'share' => 13.9,
                'courses' => [
                    'Residential and institutional health' => ['code' => 'ENVH 3161', 'weight' => 0.40, 'general_objective' => 'To describe the principles of healthful housing, identify the health impacts of poor housing condition, implement institutional health standards (health facility, recreational areas, school, prison etc).'],
                    'Occupational health and safety' => ['code' => 'ENVH 4162', 'weight' => 0.60, 'general_objective' => 'To determine occupational hazards and apply appropriate prevention and control strategies to create conducive working environment.'],
                ],
            ],
            'Environmental health law, policy and ethics' => [
                'share' => 5.6,
                'courses' => [
                    'Environmental health professional ethics' => ['code' => 'ENVH 4183', 'weight' => 0.50, 'general_objective' => 'To describe the concepts of environmental health professional ethics and apply their professional oath.'],
                    'Environmental health law and policy' => ['code' => 'ENVH 4171', 'weight' => 0.50, 'general_objective' => 'Differentiate law, environmental health law and policy, and public heath laws and identify proclamations, rules, and regulations relevant to the environmental health.'],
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

        $this->command->info('Environmental Health Exit Exam Blueprint seeded successfully.');
    }
}