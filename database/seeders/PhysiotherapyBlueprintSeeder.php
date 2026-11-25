<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhysiotherapyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Physiotherapy Exit Exam Blueprint...');

        $deptName = 'Physiotherapy';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Physiotherapy',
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
                'name' => 'Physiotherapy National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Haimanot Melese Bizuneh, Sisay Deme Dabi',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basics of Physiotherapy' => [
                'share' => 34.0,
                'courses' => [
                    'Introduction to Physiotherapy' => ['code' => 'PHY-101', 'weight' => 0.07, 'general_objective' => 'Able to introduce the students to their profession, patient safety, and professional practice.'],
                    'Fundamentals of Physiotherapy' => ['code' => 'PHY-102', 'weight' => 0.28, 'general_objective' => 'Enable the student to understand how core physiotherapy approaches relating to exercise therapy, manual therapy and other modalities are used in clinical practice.'],
                    'Scientific Foundation of Physiotherapy I' => ['code' => 'PHY-103', 'weight' => 0.445, 'general_objective' => 'Enables the student to the clinical practice of physiotherapy by exploring issues such as basic physiotherapy assessment techniques, measurement in physiotherapy, and revisiting and enhancing understanding of Neuromuscular anatomy.'],
                    'Disability Inclusion and Community Rehabilitation' => ['code' => 'PHY-104', 'weight' => 0.035, 'general_objective' => 'Ables to understand the multifactorial nature of disability, its range and challenges.'],
                    'Scientific Foundation of Physiotherapy II' => ['code' => 'PHY-105', 'weight' => 0.17, 'general_objective' => 'Exploring issues such as basic physiotherapy assessment techniques, measurement in physiotherapy, and revisiting and enhancing understanding of Neuromuscular anatomy.'],
                ],
            ],
            'Musculoskeletal Physiotherapy' => [
                'share' => 26.0,
                'courses' => [
                    'Musculoskeletal Physiotherapy I' => ['code' => 'PHY-106', 'weight' => 0.36, 'general_objective' => 'Enable students to develop competence in the physiotherapeutic assessment, differential diagnosis and management of musculoskeletal conditions of the upper extremity, pelvic girdle and lower extremity, including sports injuries.'],
                    'Musculoskeletal Physiotherapy II' => ['code' => 'PHY-107', 'weight' => 0.45, 'general_objective' => 'Enables to assess, diagnose and treat patients with conditions affecting the cervical, thoracic and lumbosacral spine, head, face conditions and major gynecological and obstetric conditions.'],
                    'Kinesiology' => ['code' => 'PHY-108', 'weight' => 0.18, 'general_objective' => 'Enables students to develop fundamental skills (observation, measurement, recording and moving and handling) required for the practice of physiotherapy.'],
                ],
            ],
            'Paediatrics Physiotherapy' => [
                'share' => 13.0,
                'courses' => [
                    'Paediatrics Rehabilitation' => ['code' => 'PHY-109', 'weight' => 1.0, 'general_objective' => 'Perform safe and effective physiotherapy assessment and treatment for paediatrics conditions and prepare graduate physiotherapists who are competent providers of management, consultancy and education role in the promotion, prevention and rehabilitation of physical disabilities in the community.'],
                ],
            ],
            'Orthopaedics and Trauma Physiotherapy' => [
                'share' => 8.0,
                'courses' => [
                    'Physiotherapy in Trauma and Orthopedics' => ['code' => 'PHY-110', 'weight' => 0.71, 'general_objective' => 'Enables to identify the pathology, mechanisms of trauma, medical/surgical management and physiotherapy in trauma and orthopaedics.'],
                    'Advanced Physiotherapy Care' => ['code' => 'PHY-111', 'weight' => 0.3, 'general_objective' => 'Enables the students to apply physical therapy to mental health conditions, spinal injury, burns, chronic fatigue, long covid, chronic pain syndromes and palliative care.'],
                ],
            ],
            'Neurological Physiotherapy' => [
                'share' => 12.0,
                'courses' => [
                    'Neurological Rehabilitation' => ['code' => 'PHY-112', 'weight' => 1.0, 'general_objective' => 'Discuss the applied anatomy and pathophysiology of the central and peripheral nervous systems and the role of physiotherapy in the management of acute, degenerative and infective conditions of the nervous system.'],
                ],
            ],
            'Cardiopulmonary Physiotherapy' => [
                'share' => 7.0,
                'courses' => [
                    'Cardiopulmonary Rehabilitation' => ['code' => 'PHY-113', 'weight' => 1.0, 'general_objective' => 'Explain the pathophysiology of infective, surgical and obstructive respiratory and common cardiac conditions and discuss their medical and surgical management.'],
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

        $this->command->info('Physiotherapy Exit Exam Blueprint seeded successfully.');
    }
}