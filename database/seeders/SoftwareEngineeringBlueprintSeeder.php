<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwareEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Software Engineering Exit Exam Blueprint...');

        $deptName = 'Software Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Software Engineering',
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
                'name' => 'Software Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Abel Adane, Berhanu Sisay, Bikila Alemu',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Problem analysis and programming' => [
                'share' => 41.38,
                'courses' => [
                    'Computer Programming' => ['code' => 'SOFT-101', 'weight' => 0.19, 'general_objective' => 'Conduct investigation of complex problems using research-based knowledge and research methods including design of experiments, analysis and interpretation of data, and synthesis of information to provide valid conclusions.'],
                    'Fundamental of Data structure and analysis' => ['code' => 'SOFT-102', 'weight' => 0.19, 'general_objective' => 'Apply knowledge of mathematics, and software engineering specialization to address complex and large-scale problems'],
                    'Object Oriented Programming' => ['code' => 'SOFT-103', 'weight' => 0.14, 'general_objective' => 'Understand major concepts of object-oriented programming with the basic object-oriented principles and its application'],
                    'Web Design and Programming' => ['code' => 'SOFT-104', 'weight' => 0.19, 'general_objective' => 'Understand web framework using front-end and back-end technology'],
                    'Mobile Application Development' => ['code' => 'SOFT-105', 'weight' => 0.14, 'general_objective' => 'Describe basic components and lifecycle methods of an Android application'],
                    'Fundamentals of Database' => ['code' => 'SOFT-106', 'weight' => 0.14, 'general_objective' => 'Explain a Database System, identify its characteristics and applications, differentiate models of database'],
                ],
            ],
            'Networking and Software Security' => [
                'share' => 11.49,
                'courses' => [
                    'Fundamentals of Networking' => ['code' => 'SOFT-107', 'weight' => 0.5, 'general_objective' => 'Apply ethical principles and commit to professional ethics and responsibilities and norms of software engineering practice.'],
                    'Software and information security' => ['code' => 'SOFT-108', 'weight' => 0.5, 'general_objective' => 'Understand Principles, methods & technologies to make software more secure'],
                ],
            ],
            'Software requirement, Design, and construction' => [
                'share' => 16.09,
                'courses' => [
                    'Fundamentals of Software Engineering' => ['code' => 'SOFT-109', 'weight' => 0.42, 'general_objective' => 'Adopt, innovate, select, and apply appropriate state of the art software design and development tools, methodologies, resources, and emerging technologies including simulation, prediction and modelling for complex business process with understanding of their potential capabilities, limitations and associated risks.'],
                    'Requirement Engineering, Architecture and Design' => ['code' => 'SOFT-110', 'weight' => 0.58, 'general_objective' => 'Communicate effectively on complex business and system activities with the software engineering community and with a society at large; such as being able to comprehend and write effective reports, articles and design documentations using various tools, make effective presentations and give and receive clear instructions. Design integrated and efficient software solutions, component, or processes to address complex problems and implement them to meet the specified needs with appropriate consideration for public health and safety, cultural, societal (local and international) and environmental considerations'],
                ],
            ],
            'Software project management and quality assurance' => [
                'share' => 13.79,
                'courses' => [
                    'Software Project Management' => ['code' => 'SOFT-111', 'weight' => 0.42, 'general_objective' => 'Demonstrate knowledge and skill on software project management principles and apply these to manage software development processes and its resource requirements, costs in multidisciplinary projects'],
                    'Software Testing, Verification and Quality Assurance' => ['code' => 'SOFT-112', 'weight' => 0.58, 'general_objective' => 'Identify, formulate, research literature, and analyze complex problems, reaching substantiated (justifiable, validated) conclusions using software development principles, methodologies, and tools.'],
                ],
            ],
            'Operating system and computer organization' => [
                'share' => 5.75,
                'courses' => [
                    'Operating System and System Programming' => ['code' => 'SOFT-113', 'weight' => 1.0, 'general_objective' => null],
                ],
            ],
            'Miscellaneous' => [
                'share' => 11.49,
                'courses' => [
                    'Artificial Intelligence' => ['code' => 'SOFT-114', 'weight' => 0.5, 'general_objective' => 'Apply logical reasoning and informed decision to assess societal, health, safety, privacy, security, legal and cultural issues, and the consequent responsibilities relevant to software engineering application'],
                    'Big data Modeling' => ['code' => 'SOFT-115', 'weight' => 0.5, 'general_objective' => null],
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

        $this->command->info('Software Engineering Exit Exam Blueprint seeded successfully.');
    }
}