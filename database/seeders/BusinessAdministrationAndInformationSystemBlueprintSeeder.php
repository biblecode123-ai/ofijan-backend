<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessAdministrationAndInformationSystemBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Business Administration and Information System Exit Exam Blueprint...');

        $deptName = 'Business Administration and Information System';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Business Administration and Information Systems (BAIS)',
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
                'name' => 'Business Administration and Information System National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Wasihun Mohammed (PhD), Addis Ababa University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Business Information Systems Application & Management' => [
                'share' => 29,
                'courses' => [
                    'Information Systems Management' => ['code' => 'BAIS-101', 'weight' => 7, 'general_objective' => '1. Understand the principles and theories of Management Information System (MIS) and its impact on organizations.'],
                    'SAD I: Fundamentals of System Analysis and Design' => ['code' => 'BAIS-102', 'weight' => 7, 'general_objective' => '1. Understand the design and development of Computer Based Information System (CBIS) in an organization. 2. Knows about the various aspects and components of System Life Cycle in a CBIS. 3. Apply the general concept of System Analysis.'],
                    'E-commerce' => ['code' => 'BAIS-103', 'weight' => 7, 'general_objective' => '1. Understand e-commerce and its unique features and significance 2. Develop E-commerce business plans, which include managing risk and selecting appropriate technology solutions'],
                    'Web page development' => ['code' => 'BAIS-104', 'weight' => 6, 'general_objective' => '1. Comprehend web page development and use web page 2. Design and develop Web page'],
                    'Business Intelligence and Decision Support System' => ['code' => 'BAIS-105', 'weight' => 8, 'general_objective' => '1. Understand the meaning, characteristics, capabilities, types & importance of Decision Support Systems. 2. Appreciate the role of emerging information technologies and systems in business organizations 3. Develop various decision support systems to help business managers in decision making'],
                ],
            ],
            'Application of Mathematics and Statistics in Business' => [
                'share' => 18,
                'courses' => [
                    'Business Statistics' => ['code' => 'BAIS-106', 'weight' => 7, 'general_objective' => '1. Familiarize with use & application of various statistical tools in the field of managerial decision making 2. Apply statistical analysis in decision making'],
                    'Operations Research' => ['code' => 'BAIS-107', 'weight' => 7, 'general_objective' => '1. Understand the different models of OR. 2. Know decision making techniques, principles and rules under different decision making situations. 3. Utilize quantitative and qualitative tools to identify business problems'],
                    'Risk Management and Insurance' => ['code' => 'BAIS-108', 'weight' => 8, 'general_objective' => '1. Comprehend basic concepts of risk 2. Apply different risk analysis techniques in decision making'],
                ],
            ],
            'Database Design and Implementation' => [
                'share' => 6,
                'courses' => [
                    'Database Systems & Database Design and Programming Using SQL' => ['code' => 'BAIS-109', 'weight' => 6, 'general_objective' => '1. Evaluate the design and development of databases and commercial web applications 2. Design, develop, and put to use a small database system.'],
                ],
            ],
            'Resource and Process Management' => [
                'share' => 35,
                'courses' => [
                    'Operations Management' => ['code' => 'BAIS-110', 'weight' => 8, 'general_objective' => '1. Understand operations management strategy and competitiveness 3. Know the concept of product and service designing, process and layout selections, capacity planning 2. Apply facility location and layout system selections'],
                    'Project Management' => ['code' => 'BAIS-111', 'weight' => 6, 'general_objective' => '1. Know basic concepts of project analysis and planning, 2. Understand sources of project ideas and project identification, 3. Prepare project documentation & project appraisal,'],
                    'Principles of Marketing' => ['code' => 'BAIS-112', 'weight' => 7, 'general_objective' => '1. Familiarize with the concepts and principles of marketing and the significance of different forces that influence the marketing effort'],
                    'Human Resource Management' => ['code' => 'BAIS-113', 'weight' => 7, 'general_objective' => '1. Understand the dynamic nature and applications of human resource management in business and other organizations 2. Familiarize with human resource handling mechanisms 3. Value HRM current practices and challenges'],
                    'Organizational Behavior' => ['code' => 'BAIS-114', 'weight' => 8, 'general_objective' => '1. Understand individual differences, group behavior and organization level behavior in people management 2. Appreciate individual differences, group behavior and organization level behavior 3. Develop interpersonal and communication skills to effectively interact with various information systems'],
                    'Strategic Management' => ['code' => 'BAIS-115', 'weight' => 7, 'general_objective' => '1. Understand meaning of strategy, levels at which strategy operates & strategic management process 2. Design appropriate and robust strategies to shape or cope up with changing organizational environment'],
                ],
            ],
            'Financial Management and Budgeting' => [
                'share' => 12,
                'courses' => [
                    'Cost and Managerial Accounting' => ['code' => 'BAIS-116', 'weight' => 7, 'general_objective' => '1. Comprehend the concept of cost and managerial accounting 2. Apply relevant costing to different decisions;'],
                    'Financial management' => ['code' => 'BAIS-117', 'weight' => 7, 'general_objective' => '1. Understanding of corporate finance and to improve their ability to make decisions 2. Apply financial analysis to make decision'],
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

        $this->command->info('Business Administration and Information System Exit Exam Blueprint seeded successfully.');
    }
}