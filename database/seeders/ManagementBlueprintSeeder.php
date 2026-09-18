<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Management Exit Exam Blueprint...');

        $deptName = 'Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Management',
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
                'name' => 'Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Baldada Kepa (MBA) - Arba Minch University, Yonatan Mazengia (MBA) - Hawassa University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fundamentals of Management and Marketing' => [
                'share' => 22,
                'courses' => [
                    'Introduction to Management' => ['code' => 'MGMT-101', 'weight' => 8, 'general_objective' => 'Describe the basic concepts, the nature, principles, functions and practices of management. Ability to make rational decision by understanding decision-making process, and different classifications of decision-making settings and environments.'],
                    'Principles of Marketing' => ['code' => 'MGMT-102', 'weight' => 7, 'general_objective' => 'Apply fundamental marketing concepts and marketing management approaches in domestic as well as international markets.'],
                    'International Marketing' => ['code' => 'MGMT-103', 'weight' => 7, 'general_objective' => 'Apply fundamental marketing concepts and marketing management approaches in domestic as well as international markets.'],
                ],
            ],
            'Human Resource and Organizational Behaviour' => [
                'share' => 21,
                'courses' => [
                    'Human Resource Management' => ['code' => 'MGMT-104', 'weight' => 8, 'general_objective' => 'Capable of competently mange Human resource through understanding major principles and techniques of Human resource management system.'],
                    'Organizational Behaviour' => ['code' => 'MGMT-105', 'weight' => 7, 'general_objective' => 'Responsive and effective in explaining, predicting, influencing and managing human behaviour when working with and through others in the organization.'],
                    'Leadership and Change Management' => ['code' => 'MGMT-106', 'weight' => 6, 'general_objective' => 'Develop skills in communicating, influencing and negotiating with peers, subordinates and senior managers in an organization. Responsive in managing conflict through understanding the concept, nature, types, causes of conflict and Distinguish among different types of conflict management strategies in organizations.'],
                ],
            ],
            'Innovation, Strategy and Project Management' => [
                'share' => 22,
                'courses' => [
                    'Entrepreneurship' => ['code' => 'MGMT-107', 'weight' => 6, 'general_objective' => 'Design an effective business model/plan and explain the concept, components and importance of creativity and innovation in organizations. Appreciate the legal, social and ethical responsibilities of an organization to address the need of various stakeholders.'],
                    'Management information systems' => ['code' => 'MGMT-108', 'weight' => 4, 'general_objective' => 'Capable of using information communication technology in utilizing and managing organizational resources.'],
                    'Strategic Management' => ['code' => 'MGMT-109', 'weight' => 6, 'general_objective' => 'Explain the basic concepts, principles and practices associated with formulation and implementation of appropriate and robust strategies to shape or cope up with changing organizational environment.'],
                    'Project Management' => ['code' => 'MGMT-110', 'weight' => 6, 'general_objective' => 'Describe basic concepts of project planning and analysis.'],
                ],
            ],
            'Managerial Statistics and Business Research' => [
                'share' => 15,
                'courses' => [
                    'Business Research Methods' => ['code' => 'MGMT-111', 'weight' => 7, 'general_objective' => 'Perform various quantitative analysis techniques and tools for supporting managerial decisions.'],
                    'Statistics for Management I' => ['code' => 'MGMT-112', 'weight' => 4, 'general_objective' => 'Capable of identifying types of data, data collection methods, analysing and interpreting data using various statistical tools for managerial decisions.'],
                    'Statistics for Management II' => ['code' => 'MGMT-113', 'weight' => 4, 'general_objective' => 'Perform various quantitative analysis techniques and tools for supporting managerial decisions.'],
                ],
            ],
            'Management Science and Financial Management' => [
                'share' => 20,
                'courses' => [
                    'Operations Management' => ['code' => 'MGMT-114', 'weight' => 8, 'general_objective' => 'Comprehend the concepts, techniques and applications of materials, production and operations management.'],
                    'Financial Management' => ['code' => 'MGMT-115', 'weight' => 5, 'general_objective' => 'Understand financial resource acquisition and their effective utilization in managing an organization. Manage financial resources of any organization by applying financial principles.'],
                    'Operations Research' => ['code' => 'MGMT-116', 'weight' => 7, 'general_objective' => 'Perform various quantitative analysis techniques and tools for supporting managerial decisions.'],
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

        $this->command->info('Management Exit Exam Blueprint seeded successfully.');
    }
}