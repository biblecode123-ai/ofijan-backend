<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicAdministrationAndDevelopmentManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Public Administration and Development Management Exit Exam Blueprint...');

        $deptName = 'Public Administration and Development Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Public Administration and Development Management (Public Administration)',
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
                'name' => 'Public Administration and Development Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'ChallaAmdissa (PhD), (AAU), Emebet Abebe (UoG), Aman Gutema (HU), Tatasha Takaye, (WSU)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fundamentals of Public Administration and Development Management' => [
                'share' => 30,
                'courses' => [
                    'Introduction to Public Administration' => ['code' => 'PADM-101', 'weight' => 8, 'general_objective' => 'To familiarize students in the discipline of public administration and introduce various concepts, growth and related challenges in the different societies from different parts of the world.'],
                    'Introduction to Development Management' => ['code' => 'PADM-102', 'weight' => 8, 'general_objective' => 'To highlight major paradigm changes, concerns and approaches in the theories and practices of the discipline, particularly in the context of development and development administration.'],
                    'Project Planning and Management' => ['code' => 'PADM-103', 'weight' => 7, 'general_objective' => 'To provide a systematic and introduction to all aspects of project planning and management.'],
                    'Theories and Politics of Development' => ['code' => 'PADM-104', 'weight' => 7, 'general_objective' => 'To describe the development strategies adopted by the developing countries'],
                ],
            ],
            'Administrative Policy Formulation and Legal Framework' => [
                'share' => 20,
                'courses' => [
                    'Ethics in Public Administration' => ['code' => 'PADM-105', 'weight' => 5, 'general_objective' => 'Introduces the concepts of ethics and morals; integrity; compromise; ethical citizenship and civic virtue.'],
                    'Public Financial Administration and Budgeting' => ['code' => 'PADM-106', 'weight' => 7, 'general_objective' => 'To develop an understanding of public budgeting and control.'],
                    'Public Policy Analysis and Implementation' => ['code' => 'PADM-107', 'weight' => 8, 'general_objective' => 'To understand public policy process, the institutional and non-institutional actors, the policy analysis, implementation and evaluation.'],
                ],
            ],
            'Public Service Operations and Administration' => [
                'share' => 42,
                'courses' => [
                    'Public Service Delivery and E-Governance' => ['code' => 'PADM-108', 'weight' => 5, 'general_objective' => 'To deliver a range of learning experiences that students develop their knowledge, understanding and applied skills in the delivery of public services.'],
                    'Human Resource Management' => ['code' => 'PADM-109', 'weight' => 8, 'general_objective' => null],
                    'Governance and Management of NGOs' => ['code' => 'PADM-110', 'weight' => 7, 'general_objective' => 'To solve community problems, how such organizations can be more effective by using services of various stakeholders i.e. building capacity of NGOs, raising fund to enable the organizations obtain the resources required to achieve their objectives and so on.'],
                    'Governance and Management of Public Enterprises' => ['code' => 'PADM-111', 'weight' => 7, 'general_objective' => 'Familiarize the various issues involved in the management of public enterprises such as the meaning, rationales, objectives, dimensions, performance yardsticks, organizational arrangements and inter-linkages, management forms, corporate autonomies and public accountabilities, both from the theoretical/conceptual and pragmatic perspectives.'],
                    'Strategic Planning and Management' => ['code' => 'PADM-112', 'weight' => 7, 'general_objective' => 'To understand the challenges and the environment in which it operates, the direction the management intends to head, the strategic plans to for getting the organization moving in the intended direction and the tasks of implementing the chosen strategy successfully.'],
                    'Urban Governance and Administration' => ['code' => 'PADM-113', 'weight' => 8, 'general_objective' => 'Introduces the principles of urban governance and administration and examines the political, social, and economic environment in which decisions pertaining to urban centers occur.'],
                ],
            ],
            'Behavioral Management Skill' => [
                'share' => 8,
                'courses' => [
                    'Organization Theory and Behavior' => ['code' => 'PADM-114', 'weight' => 8, 'general_objective' => 'To boost knowledge of behavior in organizational settings by systematically studying individual, group and organizational process, and then it applies that knowledge to make organizations work more effectively.'],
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

        $this->command->info('Public Administration and Development Management Exit Exam Blueprint seeded successfully.');
    }
}