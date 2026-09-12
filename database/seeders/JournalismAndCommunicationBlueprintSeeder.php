<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalismAndCommunicationBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Journalism and Communication Exit Exam Blueprint...');

        $deptName = 'Journalism and Communication';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BA in Journalism and Communication',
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
                'name' => 'Journalism and Communication National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dawit W/Eyesus',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Journalism (Fundamental, Print, Broad cast & Web Journalism)' => [
                'share' => 40,
                'courses' => [
                    'Development Journalism' => ['code' => 'JCOM-101', 'weight' => 0, 'general_objective' => null],
                    'Media and information literacy' => ['code' => 'JCOM-102', 'weight' => 0, 'general_objective' => null],
                    'News Writing and Reporting for Print' => ['code' => 'JCOM-103', 'weight' => 0, 'general_objective' => null],
                    'Investigative Journalism' => ['code' => 'JCOM-104', 'weight' => 0, 'general_objective' => null],
                    'Feature Writing' => ['code' => 'JCOM-105', 'weight' => 0, 'general_objective' => null],
                    'Broadcast News Writing and Reporting' => ['code' => 'JCOM-106', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Communication' => [
                'share' => 30,
                'courses' => [
                    'Intercultural Communication' => ['code' => 'JCOM-107', 'weight' => 0, 'general_objective' => null],
                    'Communication Theories' => ['code' => 'JCOM-108', 'weight' => 0, 'general_objective' => null],
                    'International Communication' => ['code' => 'JCOM-109', 'weight' => 0, 'general_objective' => null],
                    'Communication and Conflict Management' => ['code' => 'JCOM-110', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Public Relations and Advertising' => [
                'share' => 15,
                'courses' => [
                    'Introduction to Public Relations' => ['code' => 'JCOM-111', 'weight' => 0, 'general_objective' => null],
                    'Advertising and Social Marketing' => ['code' => 'JCOM-112', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Media (Media Language and Translation and Media Law, Ethics and Management)' => [
                'share' => 15,
                'courses' => [
                    'Media Translation' => ['code' => 'JCOM-113', 'weight' => 0, 'general_objective' => null],
                    'Media Law and Ethics' => ['code' => 'JCOM-114', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Journalism and Communication Exit Exam Blueprint seeded successfully.');
    }
}