<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SociologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Sociology Exit Exam Blueprint...');

        $deptName = 'Sociology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Sociology in BA',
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
                'name' => 'Sociology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Fitsum Meseret, Birhanu Midakso, Mina Abubaker',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Social Institutions' => [
                'share' => 20.75,
                'courses' => [
                    'Social Institutions I: Sociology of Family, Education and Religion' => ['code' => 'SOCI-101', 'weight' => 0, 'general_objective' => null],
                    'Social institutions II: Political Sociology and Sociology of Law' => ['code' => 'SOCI-102', 'weight' => 0, 'general_objective' => null],
                    'Sociology of Work, Industry and Organization' => ['code' => 'SOCI-103', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Sociological theory' => [
                'share' => 15.09,
                'courses' => [
                    'Sociological Theories I: Classical Perspectives' => ['code' => 'SOCI-104', 'weight' => 0, 'general_objective' => null],
                    'Sociological Theories II: Contemporary Perspectives' => ['code' => 'SOCI-105', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Social Research Methods' => [
                'share' => 11.32,
                'courses' => [
                    'Social Research Methods I: Qualitative Research Methods' => ['code' => 'SOCI-106', 'weight' => 0, 'general_objective' => null],
                    'Social Research Methods II: Quantitative Research Methods' => ['code' => 'SOCI-107', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Social policy, Planning and Project Administration' => [
                'share' => 11.32,
                'courses' => [
                    'Social Policy and Planning' => ['code' => 'SOCI-108', 'weight' => 0, 'general_objective' => null],
                    'Project Design and Management' => ['code' => 'SOCI-109', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Social Problems, Issues, and Intervention Methods' => [
                'share' => 20.75,
                'courses' => [
                    'Social Problems and Methods of Intervention I' => ['code' => 'SOCI-110', 'weight' => 0, 'general_objective' => null],
                    'Social Identities: Class, Ethnicity and Nationalism' => ['code' => 'SOCI-111', 'weight' => 0, 'general_objective' => null],
                    'Criminology and Correctional Administration' => ['code' => 'SOCI-112', 'weight' => 0, 'general_objective' => null],
                ],
            ],
            'Social Change and Development' => [
                'share' => 20.75,
                'courses' => [
                    'Sociology of Modernization and Development' => ['code' => 'SOCI-113', 'weight' => 0, 'general_objective' => null],
                    'Rural Sociology and Rural Development' => ['code' => 'SOCI-114', 'weight' => 0, 'general_objective' => null],
                    'Urban Sociology' => ['code' => 'SOCI-115', 'weight' => 0, 'general_objective' => null],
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

        $this->command->info('Sociology Exit Exam Blueprint seeded successfully.');
    }
}