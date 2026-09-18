<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsychiatryBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Psychiatry Exit Exam Blueprint...');

        $deptName = 'Psychiatry';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Psychiatry',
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
                'name' => 'Psychiatry National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Jerman Dereje (Haramaya University, Department of Psychiatry); Dawed Ali (University of Gondar, Department of Psychiatry)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Promotion/ prevention' => [
                'share' => 26.3,
                'courses' => [
                    'Health promotion & disease prevention' => ['code' => 'SPH 2042', 'weight' => 8.7, 'general_objective' => 'Understand epidemiological principles, approaches and methods to promote mental health and prevent mental illness.'],
                    'Community psychiatry' => ['code' => 'PSYC 3043', 'weight' => 8.7, 'general_objective' => 'Understand the role of community in improving mental health.'],
                    'Research Methodology' => ['code' => 'SPH 4032', 'weight' => 8.7, 'general_objective' => 'Understand the basic apply basic research method to investigate health problems at as it applies to undergraduate Psychiatry students to the improve quality of service; promote the health status of patients and families and communities.'],
                ],
            ],
            'Curative' => [
                'share' => 49.1,
                'courses' => [
                    'Foundation of Psychiatry I' => ['code' => 'PSYC 2053', 'weight' => 3.44, 'general_objective' => 'The course is designed to introduce psychiatry services by applying knowledge of biomedical sciences and psychiatry code of ethics and moral obligations'],
                    'Foundation of Psychiatry II' => ['code' => 'PSYC 2063', 'weight' => 3.44, 'general_objective' => 'The course is intended to equip students with adequate opportunity to learn the theoretical background of psychiatry professional, basic biomedical science, and basic psychiatry service; introduce and demonstrate the related skills to acquire the fundamental knowledge, skills and attitudes'],
                    'Major Psychiatry I' => ['code' => 'PSYC 3023', 'weight' => 10.31, 'general_objective' => 'The aim of this course is to make students acquainted with definitions diagnosis and basic concepts of Major psychiatry I disorders'],
                    'Major Psychiatry II' => ['code' => 'PSYC 3033', 'weight' => 12.28, 'general_objective' => 'The purpose of this course is to make graduates equip with definition, diagnosis and management of different major psychiatry disorders'],
                    'Minor Psychiatry' => ['code' => 'PSYC 3063', 'weight' => 10.31, 'general_objective' => 'The aim of the course is to make the graduates acquainted with definitions and basic concepts of minor psychiatric disorders.'],
                    'Child & Adolescent Psychiatry' => ['code' => 'PSYC 3073', 'weight' => 8.34, 'general_objective' => 'Understand, diagnose and manage and differentiate various common childhood disorders'],
                ],
            ],
            'Psychiatric Rehabilitation' => [
                'share' => 22.8,
                'courses' => [
                    'Substance related and Addictive disorders' => ['code' => 'PSYC 3053', 'weight' => 12.31, 'general_objective' => 'The main purpose of this course is to understand, diagnose, manage, and differentiate various common substance use and addictive disorders.'],
                    'Consultation liaison psychiatry' => ['code' => 'PSYC 4053', 'weight' => 10.49, 'general_objective' => 'This course is intended to help students to develop skills in therapeutic communication and in developing client-clinician relationship and to manage, support and rehabilitate patients with mental illness as well as medical illness in the hospital and in the community.'],
                ],
            ],
            'Professional, ethical/legal practice' => [
                'share' => 1.8,
                'courses' => [
                    'Ethics and Forensic psychiatry' => ['code' => 'PSYC 3033', 'weight' => 1.8, 'general_objective' => 'The objective of this course is to train professionals with basic principles of ethics and forensic psychiatry.'],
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

        $this->command->info('Psychiatry Exit Exam Blueprint seeded successfully.');
    }
}