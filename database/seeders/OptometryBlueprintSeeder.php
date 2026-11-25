<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OptometryBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Optometry Exit Exam Blueprint...');

        $deptName = 'Optometry';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Optometry',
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
                'name' => 'Optometry National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Mr. Mohammed Seid Hussen, Mr. Abiy Maru Alemayehu',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Clinical Optometry' => [
                'share' => 59.16,
                'courses' => [
                    'Medical and Surgical Optometric Practice I-II' => ['code' => 'OPT-101', 'weight' => 0.41, 'general_objective' => 'Communicate with the patient properly, apply eye examination to diagnose eye disease, and plan appropriate management modalities for eye and/or visual conditions.'],
                    'Clinical Refraction Practice and Dispensing I-II' => ['code' => 'OPT-102', 'weight' => 0.41, 'general_objective' => 'Communicate with the patient properly, assess refractive status of the eye and visual function, and plan appropriate management modalities for refractive error and/or visual function disorders.'],
                    'Ocular Pharmacology' => ['code' => 'OPT-103', 'weight' => 0.07, 'general_objective' => 'Understand the therapeutics, adverse effect, indication and contraindication of drugs pertaining for treatment of eye disease.'],
                    'Clinical Refraction II' => ['code' => 'OPT-104', 'weight' => 0.11, 'general_objective' => 'Understand theories, principals, procedures and techniques of refraction.'],
                ],
            ],
            'Applied Optics' => [
                'share' => 5.0,
                'courses' => [
                    'Ophthalmic Dispensing' => ['code' => 'OPT-105', 'weight' => 1.0, 'general_objective' => 'Understand fundamental principles of ophthalmic lens and measure, interpret and dispense ophthalmic lens prescriptions.'],
                ],
            ],
            'Optometry Specialty' => [
                'share' => 16.67,
                'courses' => [
                    'Pediatric Optometry' => ['code' => 'OPT-106', 'weight' => 0.25, 'general_objective' => 'Apply the basic science, optics, pathological and clinical foundations to diagnose and manage childhood eye disorders or diseases properly.'],
                    'Contact Lens' => ['code' => 'OPT-107', 'weight' => 0.25, 'general_objective' => 'Understand basic optics and clinical application of contact lens.'],
                    'Low Vision and Rehabilitation' => ['code' => 'OPT-108', 'weight' => 0.25, 'general_objective' => 'Understand basics of low vision aids and its clinical application for low vision patients.'],
                    'Binocular Vision' => ['code' => 'OPT-109', 'weight' => 0.25, 'general_objective' => 'Understand the basic ophthalmic sciences, examination techniques, and interpretation of the findings for binocular vision disorders.'],
                ],
            ],
            'Medical Optometry' => [
                'share' => 16.67,
                'courses' => [
                    'Ocular Disease I-II' => ['code' => 'OPT-110', 'weight' => 0.50, 'general_objective' => 'Understand ocular and visual disorders of the eyes with their respective epidemiology, Pathophysiology, clinical presentation, mode of diagnosis, and mode of management.'],
                    'Ophthalmic Diagnostics Procedures and Instrument I-II' => ['code' => 'OPT-111', 'weight' => 0.50, 'general_objective' => 'Use knowledge and skills of ophthalmic diagnostics procedures and techniques to differentiate normal and abnormal conditions of the eye.'],
                ],
            ],
            'Surgical Optometry' => [
                'share' => 2.5,
                'courses' => [
                    'Ophthalmic Surgery and Operation Theatre' => ['code' => 'OPT-112', 'weight' => 1.0, 'general_objective' => 'Understand basic concepts and clinical entity of ophthalmic surgeries and operation theatre.'],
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

        $this->command->info('Optometry Exit Exam Blueprint seeded successfully.');
    }
}
