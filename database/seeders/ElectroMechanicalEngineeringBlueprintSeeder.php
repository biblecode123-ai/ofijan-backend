<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectroMechanicalEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding ElectroMechanical Engineering Exit Exam Blueprint...');

        $deptName = 'ElectroMechanical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'B.Sc. In ElectroMechanical Engineering',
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
                'name' => 'ElectroMechanical Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Abuker Sirag (Bahirdar University), Demoz Lisanework (Hawassa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Engineering Mechanics' => [
                'share' => 7,
                'courses' => [
                    'Strength of Materials' => [
                        'code' => 'EME-101',
                        'weight' => 7,
                        'general_objective' => 'Calculate the induced stresses in a rigid body which is subjected to various load and loading conditions; & determine the allowable strength of components subjected to load.',
                    ],
                ],
            ],
            'Thermo-Fluid Engineering' => [
                'share' => 14,
                'courses' => [
                    'Fluid Mechanics' => [
                        'code' => 'EME-102',
                        'weight' => 7,
                        'general_objective' => 'provides basis for understanding fluid behavior for engineering design and control of fluid systems and to determine resultant interactions of flows and engineered and natural systems',
                    ],
                    'Engineering Thermodynamics' => [
                        'code' => 'EME-103',
                        'weight' => 7,
                        'general_objective' => 'Apply thermodynamic concepts to describe the performance of the individual components of an engineering system, e.g. a power plant, a jet engine, etc., and then relate that information to the overall performance of the entire system.',
                    ],
                ],
            ],
            'Machinery Design' => [
                'share' => 21,
                'courses' => [
                    'Design of Machine Elements' => [
                        'code' => 'EME-104',
                        'weight' => 14,
                        'general_objective' => 'Design, evaluate & select the composition, shape and dimensions of machine elements that fulfill functional and strength requirements.',
                    ],
                    'Theory of Machines and Mechanisms' => [
                        'code' => 'EME-105',
                        'weight' => 7,
                        'general_objective' => 'Modeling dynamic systems, and establish equations of motion for them to solve dynamic problems in electromechanical system.',
                    ],
                ],
            ],
            'Industrial Automation and Control' => [
                'share' => 43,
                'courses' => [
                    'Industrial Automation and Control' => [
                        'code' => 'EME-106',
                        'weight' => 8,
                        'general_objective' => 'Design, Model and implement Control systems with appropriate controller for various applications and systems.',
                    ],
                    'Measurement and Instrumentation Engineering' => [
                        'code' => 'EME-107',
                        'weight' => 7,
                        'general_objective' => 'Use various types of measurement, the functions of measuring sensors, transducers, instruments, and their usage',
                    ],
                    'Design of Electromechanical systems' => [
                        'code' => 'EME-108',
                        'weight' => 14,
                        'general_objective' => 'Design, prototype and development of electromechanical systems.',
                    ],
                    'Introduction to Electrical Machines' => [
                        'code' => 'EME-109',
                        'weight' => 14,
                        'general_objective' => 'Understand the basic principles of electromechanical energy conversion devices, understand inrush currents, harmonics and conditions for parallel operation and design aspects of transformers, Understand dynamic equations and control aspect of D.C machines and understand D.C. armature winding & A.C. windings.',
                    ],
                ],
            ],
            'Electronics and Embedded Systems' => [
                'share' => 15,
                'courses' => [
                    'Embedded Systems' => [
                        'code' => 'EME-110',
                        'weight' => 7,
                        'general_objective' => 'Understand fundamentals of digital system components and their design',
                    ],
                    'Power electronics and Electrical drives' => [
                        'code' => 'EME-111',
                        'weight' => 8,
                        'general_objective' => 'Introduce students to the basic concepts of Semiconductor Devices. And Discuss basic concepts of electronic circuits with the aid of characteristic curves.',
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

        $this->command->info('ElectroMechanical Engineering Exit Exam Blueprint seeded successfully.');
    }
}