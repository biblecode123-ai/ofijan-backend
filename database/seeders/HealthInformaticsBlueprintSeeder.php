<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HealthInformaticsBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Health Informatics Exit Exam Blueprint...');

        $deptName = 'Health Informatics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Health Informatics',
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
                'name' => 'Health Informatics National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Girma Gilano (Arba Minch University); Wondwossen Zemene (University of Gondar)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Data Sources, standards and health information system' => [
                'share' => 17.02,
                'courses' => [
                    'eHealth' => ['code' => 'HEIN3024', 'weight' => 9, 'general_objective' => 'Understand eHealth system, eHealth and Clinical Information systems, mHealth, and eHealth architecture and standards'],
                    'Routine Health Information System' => ['code' => 'HEIN3023', 'weight' => 9, 'general_objective' => 'Equip students with fundamental knowledge of RHIS and enable them to apply principles of disease surveillance, data management, information dissemination and demonstrate DHIS2'],
                ],
            ],
            'Basic Computer Skill And Computer programming' => [
                'share' => 34.02,
                'courses' => [
                    'System analysis and design' => ['code' => 'HEIN2071', 'weight' => 9, 'general_objective' => 'Explore the structural and object-oriented system analysis and design concepts, structural and OO system development methodologies, models and software development approaches'],
                    'Computer maintenance and troubleshooting' => ['code' => 'HEIN2072', 'weight' => 6, 'general_objective' => 'Explore the types and installation, RAM types and installation, expanding computer using cards, troubleshooting computer problems, and installing OS and application packages'],
                    'Health Informatics project management' => ['code' => 'HEIN3073', 'weight' => 6, 'general_objective' => 'Prepare IT project managers, novice or experienced, with project management skills needed to better manage IT projects'],
                    'Fundamental of programming' => ['code' => 'HEIN2041', 'weight' => 6, 'general_objective' => 'Describe, design, compile and execute C++ programs to solve basic problems'],
                    'Object oriented programming' => ['code' => 'HEIN3042', 'weight' => 6, 'general_objective' => 'To develop business applications using object-oriented design methodology with (Java, C#, Python) as an illustration programming language'],
                ],
            ],
            'Database Management Systems, Computer networking and Health Informatics Ethics and Standards' => [
                'share' => 23.40,
                'courses' => [
                    'Advanced database management and administration' => ['code' => 'HEIN3062', 'weight' => 6, 'general_objective' => 'Data File and Database options, Transactions, Concurrency Control Techniques, Database Security and Authorization, Designing SQL Server Indexes, Backing up and Restoring a Database and Object-Based Databases and XML'],
                    'System and network configuration and administration' => ['code' => 'HEIN4113', 'weight' => 6, 'general_objective' => 'Introducing students to different network devices and their characteristics'],
                    'Mobile Computing' => ['code' => 'HEIN3132', 'weight' => 6, 'general_objective' => 'Make students understand types, trends, applications of wireless technologies'],
                    'Health Informatics professional ethics' => ['code' => 'HEIN3151', 'weight' => 4, 'general_objective' => 'Introduced students to the major ethical principles and legal issues and regulations that guide health information management decision making'],
                ],
            ],
            'Web development programming' => [
                'share' => 6.38,
                'courses' => [
                    'Advanced web programming' => ['code' => 'HEIN4122', 'weight' => 7, 'general_objective' => 'Understand concepts, techniques, server, of web page and connect to databases'],
                ],
            ],
            'Measurement of Health and Disease II and Health care Management II' => [
                'share' => 19.14,
                'courses' => [
                    'GIS and disease mapping' => ['code' => 'HEIN3082', 'weight' => 7, 'general_objective' => 'Understanding the fundamental principles and elements of GIS; and basic practical skills working on GIS functions employing ArcGIS Desktop software tools to visualize geographic data, create maps, query a GIS database, and analyze data using common analysis tools.'],
                    'Health Data analytics' => ['code' => 'HEIN4084', 'weight' => 7, 'general_objective' => 'Understand the basics of raw data reading, data cleaning and management, data analysis, data mining, predictive analytics, social media analytics and data visualization'],
                    'Monitoring and Evaluation' => ['code' => 'HEIN4034', 'weight' => 6, 'general_objective' => 'Understand monitoring and Evaluation concepts, design and implementation of evaluation and M&E system'],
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

        $this->command->info('Health Informatics Exit Exam Blueprint seeded successfully.');
    }
}