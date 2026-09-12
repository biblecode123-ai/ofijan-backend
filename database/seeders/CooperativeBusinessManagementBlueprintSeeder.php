<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CooperativeBusinessManagementBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Cooperative Business Management Exit Exam Blueprint...');

        $deptName = 'Cooperative Business Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Cooperative Business Management',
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
                'name' => 'Cooperative Business Management National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Tefera Tashome (MBA) - Wallaga University, Abera Gebru (MA) - Hawassa University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Cooperative Organization, Management and Legal Framework' => [
                'share' => 22,
                'courses' => [
                    'Cooperative Theory and Practice' => ['code' => 'CPBM-101', 'weight' => 6, 'general_objective' => 'Comprehend the basic cooperatives philosophies, theories, principles, values and practices'],
                    'Introduction to Management' => ['code' => 'CPBM-102', 'weight' => 6, 'general_objective' => 'Describe the basic concepts, the nature, principles, functions and practices of management in business project planning and analysis'],
                    'Cooperative Organization and Management' => ['code' => 'CPBM-103', 'weight' => 6, 'general_objective' => 'Grasp different methods of cooperative awareness creation, cooperative promotion, organization and Management Conduct need assessments and feasibility study to establish new cooperatives and strengthen existing once'],
                    'Cooperative Legal System' => ['code' => 'CPBM-104', 'weight' => 4, 'general_objective' => 'Comprehend basic cooperative laws, cooperatives legal system and international cooperatives recommendations'],
                ],
            ],
            'Fundamental & Managerial Accounting' => [
                'share' => 18,
                'courses' => [
                    'Fundamentals of Accounting I' => ['code' => 'CPBM-105', 'weight' => 6, 'general_objective' => 'Record, journalize, post business transaction and prepare trail balance, financial statements, and bank reconciliation to produce relevant information'],
                    'Fundamentals of Accounting II' => ['code' => 'CPBM-106', 'weight' => 6, 'general_objective' => 'Calculate the cost of current and plant assets, intangible and natural resources with appropriate depreciation, amortization, and depletion expenses'],
                    'Cost and Management Accounting II' => ['code' => 'CPBM-107', 'weight' => 6, 'general_objective' => 'Understanding and use different accounting tools and techniques those are relevant to manage day to day activities of the business'],
                ],
            ],
            'Financial and Project Management' => [
                'share' => 18,
                'courses' => [
                    'Financial Management I' => ['code' => 'CPBM-108', 'weight' => 6, 'general_objective' => 'Understanding investment, financing and dividend decisions in cooperatives and other business enterprises;'],
                    'Financial Management II' => ['code' => 'CPBM-109', 'weight' => 6, 'general_objective' => 'It deals with the concept leverage and capital structure, dividend policy, financial forecasting, and a review of the management of working capital'],
                    'Project Management' => ['code' => 'CPBM-110', 'weight' => 6, 'general_objective' => 'Identify and analyze business and investment opportunities, appraise and implement development projects and programs'],
                ],
            ],
            'Marketing and Strategic Management' => [
                'share' => 18,
                'courses' => [
                    'Principles of Marketing' => ['code' => 'CPBM-111', 'weight' => 6, 'general_objective' => 'Conduct product, price, placing and promotion decisions and market research'],
                    'Advanced Entrepreneurship and Business Development' => ['code' => 'CPBM-112', 'weight' => 6, 'general_objective' => 'Develop the spirit of job creation and willingness to apply entrepreneurial; to run small and micro business enterprises'],
                    'Strategic Management' => ['code' => 'CPBM-113', 'weight' => 6, 'general_objective' => 'Understand environment dynamics, SWOT analysis, design, implement and evaluate appropriate business strategies;'],
                ],
            ],
            'Statistics and Research Methodology' => [
                'share' => 12,
                'courses' => [
                    'Business Statistics' => ['code' => 'CPBM-114', 'weight' => 6, 'general_objective' => 'Apply statistical techniques in managerial and administrative decision making processes'],
                    'Research Methods in Cooperatives' => ['code' => 'CPBM-115', 'weight' => 6, 'general_objective' => 'Collect and analyze data to conduct problem solving research activities'],
                ],
            ],
            'Human Resource and Organization Management' => [
                'share' => 12,
                'courses' => [
                    'Human Resource Management' => ['code' => 'CPBM-116', 'weight' => 6, 'general_objective' => 'Understand financial and material resource acquisition and their effective utilization in managing an organization and Understand procedures to plan, recruit, select, induct, train and manage human resource in an organizations;'],
                    'Organizational Behaviors' => ['code' => 'CPBM-117', 'weight' => 6, 'general_objective' => 'Able to create conducive working environment and resolve organizational conflict if any; Analyze the dynamics of individual, group and organizational behavior in an organization for organizational efficiency and effectiveness; Resolve conflict in organizational setting and manage organizational politics; Responsiveness and effectiveness in explaining, predicting, influencing and managing human behavior when working with and through others in the organization'],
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

        $this->command->info('Cooperative Business Management Exit Exam Blueprint seeded successfully.');
    }
}