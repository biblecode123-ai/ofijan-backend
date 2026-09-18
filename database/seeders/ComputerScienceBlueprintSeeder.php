<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Computer Science Exit Exam Blueprint...');

        $deptName = 'Computer Science';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Computer Science',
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
                'name' => 'Computer Science National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Shumet Tadesse, shumet.nigatu@gmail.com, University of Gondar',
                'is_active' => true,
            ]
        );

        $themesData = [
            'System Development' => [
                'share' => 27,
                'courses' => [
                    'Software Engineering' => ['code' => 'COSC-101', 'weight' => 6, 'general_objective' => 'Identifying a problem, studying the problem, gathering data and relevant materials and an open presentation of the development of the project work'],
                    'Web Programming' => ['code' => 'COSC-102', 'weight' => 9, 'general_objective' => 'Develop the ability to plan, develop, test, and debug web pages logically.'],
                    'Fundamental of Database Systems' => ['code' => 'COSC-103', 'weight' => 6, 'general_objective' => 'Introduce database management systems, with a focus on how to organize, maintain, and retrieve data efficiently and effectively'],
                    'Advance Database Systems' => ['code' => 'COSC-104', 'weight' => 6, 'general_objective' => 'Introduce the concepts of database system architecture, query optimization, parallel and distributed database systems.'],
                ],
            ],
            'Programming and Algorithms' => [
                'share' => 25,
                'courses' => [
                    'Computer Programming' => ['code' => 'COSC-105', 'weight' => 6, 'general_objective' => 'Introduce a disciplined approach to problem solving methods and algorithm development, as well as to teach the syntax and vocabulary of a modern programming language'],
                    'Object Oriented Programming' => ['code' => 'COSC-106', 'weight' => 6, 'general_objective' => 'Demonstrate how real-world entities such as inheritance, hiding, polymorphism, and son can be implemented in programming'],
                    'Design and Analysis of Algorithms' => ['code' => 'COSC-107', 'weight' => 6, 'general_objective' => 'Understanding of algorithm design and analysis for a variety of problems, as well as developing skills to reason about and prove algorithm properties such as correctness and running time.'],
                    'Data Structure and Algorithms' => ['code' => 'COSC-108', 'weight' => 7, 'general_objective' => 'Combine fundamental data structures and algorithmic techniques to create a complete algorithmic solution to a given problem.'],
                ],
            ],
            'Computer Networking and Security' => [
                'share' => 18,
                'courses' => [
                    'Data Communication and Computer Networking' => ['code' => 'COSC-109', 'weight' => 6, 'general_objective' => 'Understand the fundamentals of data communications networks, including protocol operation and the concepts and operation of local and IP -based networks.'],
                    'Computer Security' => ['code' => 'COSC-110', 'weight' => 6, 'general_objective' => 'Plan, implement, and monitor computer security mechanisms to help ensure the protection of information technology assets, as well as to protect and defend computer systems.'],
                    'Network and System Administration' => ['code' => 'COSC-111', 'weight' => 6, 'general_objective' => 'Prepare learners to manage the computer operations and control the system configurations emanating from a specific site or network hub.'],
                ],
            ],
            'Intelligent Systems' => [
                'share' => 6,
                'courses' => [
                    'Introduction to Artificial Intelligence' => ['code' => 'COSC-112', 'weight' => 6, 'general_objective' => 'Describe the fundamental principles, techniques, and applications of artificial intelligence.'],
                ],
            ],
            'Computer Architecture and Operating Systems' => [
                'share' => 12,
                'courses' => [
                    'Operating System' => ['code' => 'COSC-113', 'weight' => 6, 'general_objective' => 'Provide an overview of how modern operating systems work on the inside, focusing on processes and threads, mutual exclusion, CPU scheduling, deadlock, memory management, and file systems'],
                    'Computer organization and architecture' => ['code' => 'COSC-114', 'weight' => 6, 'general_objective' => 'Examine the structure and functions of the components comprising a contemporary computer system.'],
                ],
            ],
            'Compiler and Complexity' => [
                'share' => 12,
                'courses' => [
                    'Automata and Complexity Theory' => ['code' => 'COSC-115', 'weight' => 6, 'general_objective' => 'Understand methods for describing and analyzing the dynamic behavior of discrete systems, as well as concepts and methods for determining complexity in both time and space.'],
                    'Compiler Design' => ['code' => 'COSC-116', 'weight' => 6, 'general_objective' => 'Understand the fundamental principles of compiler design, its various constituent parts, algorithms, and data structures that must be used in the compiler, and provide the skills required for building compilers for various situations encountered in a computer science career.'],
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

        $this->command->info('Computer Science Exit Exam Blueprint seeded successfully.');
    }
}