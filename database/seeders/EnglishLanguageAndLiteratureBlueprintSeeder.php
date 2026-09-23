<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnglishLanguageAndLiteratureBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding English Language and Literature Exit Exam Blueprint...');

        $deptName = 'English Language and Literature';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BA Degree in English Language and Literature',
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
                'name' => 'English Language and Literature National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'TayeRegassa (PhD), Addis Ababa University',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Major Language Skills and Associated Proficiency' => [
                'share' => 45.65,
                'courses' => [
                    'Listening Skills' => ['code' => 'ENLL-101', 'weight' => 6.52, 'general_objective' => null],
                    'Spoken English II' => ['code' => 'ENLL-102', 'weight' => 6.52, 'general_objective' => null],
                    'Advanced Speech' => ['code' => 'ENLL-103', 'weight' => 6.52, 'general_objective' => null],
                    'Reading Skills' => ['code' => 'ENLL-104', 'weight' => 6.52, 'general_objective' => null],
                    'Sophomore English' => ['code' => 'ENLL-105', 'weight' => 6.52, 'general_objective' => null],
                    'Advanced Writing II' => ['code' => 'ENLL-106', 'weight' => 6.52, 'general_objective' => null],
                    'English Grammar in Use' => ['code' => 'ENLL-107', 'weight' => 6.52, 'general_objective' => null],
                ],
            ],
            'Language and Linguistics' => [
                'share' => 19.57,
                'courses' => [
                    'Introduction to Language and Linguistics' => ['code' => 'ENLL-108', 'weight' => 6.52, 'general_objective' => null],
                    'Translation and Interpretation' => ['code' => 'ENLL-109', 'weight' => 6.52, 'general_objective' => null],
                    'Discourse Analysis' => ['code' => 'ENLL-110', 'weight' => 6.52, 'general_objective' => null],
                ],
            ],
            'Literature' => [
                'share' => 13.04,
                'courses' => [
                    'Fundamentals of Literature' => ['code' => 'ENLL-111', 'weight' => 6.52, 'general_objective' => null],
                    'Introduction to Literary Theory and Criticism' => ['code' => 'ENLL-112', 'weight' => 6.52, 'general_objective' => null],
                ],
            ],
            'Journalism and Communication' => [
                'share' => 13.04,
                'courses' => [
                    'Editing' => ['code' => 'ENLL-113', 'weight' => 6.52, 'general_objective' => null],
                    'English in Public Relations' => ['code' => 'ENLL-114', 'weight' => 6.52, 'general_objective' => null],
                ],
            ],
            'Research and Report Writing' => [
                'share' => 8.70,
                'courses' => [
                    'Fundamentals of Research and Report Writing' => ['code' => 'ENLL-115', 'weight' => 8.70, 'general_objective' => null],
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

        $this->command->info('English Language and Literature Exit Exam Blueprint seeded successfully.');
    }
}