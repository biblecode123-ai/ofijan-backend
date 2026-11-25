<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Textile Engineering Exit Exam Blueprint...');

        $deptName = 'Textile Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Textile Engineering',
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
                'name' => 'Textile Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Molla Tadesse, Muluken Jemberie',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fiber Science and Technology' => [
                'share' => 9,
                'courses' => [
                    'Polymer Science and Textile Fibres' => ['code' => 'TE-101', 'weight' => 1.0, 'general_objective' => 'To know and analyse the properties, processing methods and end-use application of polymers and fibres'],
                ],
            ],
            'Spinning Technology' => [
                'share' => 17,
                'courses' => [
                    'Yarn Manufacturing I' => ['code' => 'TE-102', 'weight' => 0.5, 'general_objective' => 'To know and evaluate the properties and processing methods fibres up to sliver formation'],
                    'Yarn Manufacturing II' => ['code' => 'TE-103', 'weight' => 0.5, 'general_objective' => 'To acquire the way of different yarn production systems and mechanisms of machinery'],
                ],
            ],
            'Fabric Manufacturing Technology' => [
                'share' => 44,
                'courses' => [
                    'Woven Fabric Manufacturing I' => ['code' => 'TE-104', 'weight' => 0.2, 'general_objective' => 'Know and recognize the purpose of weaving preparatory machinery and their working mechanisms'],
                    'Woven Fabric Manufacturing II' => ['code' => 'TE-105', 'weight' => 0.2, 'general_objective' => 'Understand the advantages of the modern shuttleless loom compared to the oldest shuttle loom.'],
                    'Fabric Structure and Design' => ['code' => 'TE-106', 'weight' => 0.2, 'general_objective' => 'Know the way of woven fabric structure design related to end-use application'],
                    'Knitting Technology I' => ['code' => 'TE-107', 'weight' => 0.15, 'general_objective' => 'Know the production method and properties of weft-knitted fabrics related to different parameters'],
                    'Knitting Technology II' => ['code' => 'TE-108', 'weight' => 0.15, 'general_objective' => 'Know the production method and properties of warp-knitted fabrics related to different parameters'],
                    'Non-woven Technology' => ['code' => 'TE-109', 'weight' => 0.1, 'general_objective' => 'Demonstrate the raw material type, production method and end-use application of nonwoven fabrics'],
                ],
            ],
            'Textile Wet Processing' => [
                'share' => 15,
                'courses' => [
                    'Textile Pre-treatment and Finishing' => ['code' => 'TE-110', 'weight' => 0.4, 'general_objective' => 'Know the types, machinery and principles of textile pre-treatment and finishing process'],
                    'Textile coloration and Analysis' => ['code' => 'TE-111', 'weight' => 0.6, 'general_objective' => 'Know the types and the way how to apply Textile coloration and analysis the colour effect on the fabric'],
                ],
            ],
            'Textile Testing and Quality Management' => [
                'share' => 15,
                'courses' => [
                    'Textile Materials Testing' => ['code' => 'TE-112', 'weight' => 0.7, 'general_objective' => 'Identify and know the types of textile testing equipment related to endues applications and its analysis of the result'],
                    'Quality Management and Control' => ['code' => 'TE-113', 'weight' => 0.3, 'general_objective' => 'Know the different techniques of process and product quality assessments'],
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

        $this->command->info('Textile Engineering Exit Exam Blueprint seeded successfully.');
    }
}