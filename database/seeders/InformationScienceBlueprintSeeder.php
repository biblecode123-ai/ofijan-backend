<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationScienceBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Information Science Exit Exam Blueprint...');

        $deptName = 'Information Science';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Information Science',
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
                'name' => 'Information Science National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Solomon Alemu and Girma Aweke',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Foundation of Information Science' => [
                'share' => 17,
                'courses' => [
                    'Introduction to Information Science' => ['code' => 'ISCI-101', 'weight' => 9, 'general_objective' => 'Introduce basic issues in information science, including the nature of information & overview of information science'],
                    'Information Storage & Retrieval system' => ['code' => 'ISCI-102', 'weight' => 8, 'general_objective' => 'Giving sufficient information for processing, indexing, querying, organization, and classification of textual documents.'],
                ],
            ],
            'Programming' => [
                'share' => 33,
                'courses' => [
                    'Fundamental of Programming I' => ['code' => 'ISCI-103', 'weight' => 9, 'general_objective' => 'Describe and apply the basics of C++ programming (syntax and semantic elements of the programming)'],
                    'Fundamental of Programming II' => ['code' => 'ISCI-104', 'weight' => 8, 'general_objective' => 'Describe and implement the basic data structure elements in C++ that serve as holding homogenous data primitives'],
                    'Visual Basic Programming' => ['code' => 'ISCI-105', 'weight' => 8, 'general_objective' => 'Create Windows applications using the Visual C# or other recent visual programming languages.'],
                    'Internet Programming' => ['code' => 'ISCI-106', 'weight' => 8, 'general_objective' => 'Introduce the fundamentals of web site creation concepts, develop, manage, and maintain professional web sites using HTML, JavaScript and Cascading Style Sheets.'],
                ],
            ],
            'Data Management & Networking' => [
                'share' => 17,
                'courses' => [
                    'Fundamentals of database' => ['code' => 'ISCI-107', 'weight' => 9, 'general_objective' => 'Analyse and apply the concepts of design and implementation of database systems'],
                    'Data Communication and Networking' => ['code' => 'ISCI-108', 'weight' => 8, 'general_objective' => 'Explore the various types of data communication systems, networks and their applications.'],
                ],
            ],
            'Knowledge Management' => [
                'share' => 28,
                'courses' => [
                    'Knowledge Organization and management' => ['code' => 'ISCI-109', 'weight' => 12, 'general_objective' => 'Provide techniques for Subject analysis, classification and control of information resources of all kinds'],
                    'Automation of library and Information Systems' => ['code' => 'ISCI-110', 'weight' => 8, 'general_objective' => 'Identify and implement the library automation requirements'],
                    'Multimedia System' => ['code' => 'ISCI-111', 'weight' => 8, 'general_objective' => 'Identify & Manage different formats of information'],
                ],
            ],
            'Scientific Studies & Communication' => [
                'share' => 5,
                'courses' => [
                    'Scholarly Communication' => ['code' => 'ISCI-112', 'weight' => 5, 'general_objective' => 'Examine the ways in which scholarly information is produced, disseminated, and evaluated'],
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

        $this->command->info('Information Science Exit Exam Blueprint seeded successfully.');
    }
}