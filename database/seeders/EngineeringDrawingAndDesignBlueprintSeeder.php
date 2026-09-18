<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngineeringDrawingAndDesignBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Engineering Drawing & Design Exit Exam Blueprint...');

        $deptName = 'Engineering Drawing & Design';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Education in Engineering Drawing & Design',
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
                'name' => 'Engineering Drawing & Design National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Gessessew Likeleh (Bahir Dar University), Henos Ejigu (Bahir Dar University), Addisu Alamirew (Bahir Dar University), Kassahun Jemberu (Debre Markos University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Engineering Drawing' => [
                'share' => 55,
                'courses' => [
                    'Engineering Drawing I' => [
                        'code' => 'EGD-101',
                        'weight' => 11,
                        'general_objective' => 'To make understand all about techniques used to represent a three-dimensional object on a two-dimensional piece of drawing paper.',
                    ],
                    'Engineering Drawing II' => [
                        'code' => 'EGD-102',
                        'weight' => 11,
                        'general_objective' => 'To make understand all about auxiliary view, intersection and development of different geometrical shapes.',
                    ],
                    'Pattern development' => [
                        'code' => 'EGD-103',
                        'weight' => 11,
                        'general_objective' => 'To make understand all about intersection and development of geometrical surfaces',
                    ],
                    'Machine Drawing' => [
                        'code' => 'EGD-104',
                        'weight' => 11,
                        'general_objective' => 'To make understand about machine drawing of different machine parts.',
                    ],
                    'Building construction and working drawing' => [
                        'code' => 'EGD-105',
                        'weight' => 11,
                        'general_objective' => 'To make understand all about building working drawing of different building features.',
                    ],
                ],
            ],
            'Pedagogical Science' => [
                'share' => 36,
                'courses' => [
                    'Psychological Foundation of learning and development' => [
                        'code' => 'EGD-106',
                        'weight' => 11,
                        'general_objective' => 'This course is intended to provide students an introduction to concepts, theories, and research in educational and learning.',
                    ],
                    'Teaching Technical Drawing I' => [
                        'code' => 'EGD-107',
                        'weight' => 7,
                        'general_objective' => 'This course is envisioned to enable students know and acquainted with basic principles and philosophies of teaching',
                    ],
                    'Teaching Technical Drawing II' => [
                        'code' => 'EGD-108',
                        'weight' => 7,
                        'general_objective' => 'This course is proposed to enable students to value the possibilities of technical drawing as an instrument for investigation, understanding the universality of the objective language in the transmission and comprehension of information.',
                    ],
                    'Assessment and Evaluation of Learning' => [
                        'code' => 'EGD-109',
                        'weight' => 11,
                        'general_objective' => 'The course is designed to provide students useful information feedback that will aid in decision making about improving learning.',
                    ],
                ],
            ],
            'Machine Design' => [
                'share' => 29,
                'courses' => [
                    'Engineering material' => [
                        'code' => 'EGD-110',
                        'weight' => 11,
                        'general_objective' => 'To make understand all about properties of ferrous and nonferrous metal',
                    ],
                    'Machine Design' => [
                        'code' => 'EGD-111',
                        'weight' => 7,
                        'general_objective' => 'To make understand all about machine design of different machine parts,',
                    ],
                    'Strength of Materials' => [
                        'code' => 'EGD-112',
                        'weight' => 11,
                        'general_objective' => 'To make understand all about material properties',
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

        $this->command->info('Engineering Drawing & Design Exit Exam Blueprint seeded successfully.');
    }
}