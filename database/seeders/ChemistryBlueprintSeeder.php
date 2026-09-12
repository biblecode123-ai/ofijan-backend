<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemistryBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Chemistry Exit Exam Blueprint...');

        $deptName = 'Chemistry';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Chemistry',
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
                'name' => 'Chemistry National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Chemistry Curriculum Committee',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Analytical Chemistry' => [
                'share' => 28,
                'courses' => [
                    'Analytical Chemistry' => ['code' => 'CHMY-101', 'weight' => 23, 'general_objective' => 'Understand chemical analysis (qualitative and quantitative) capacity by using various chemical analysis techniques'],
                    'Instrumental Analysis I' => ['code' => 'CHMY-102', 'weight' => 23, 'general_objective' => 'Know the operational principles of Scientific Instruments'],
                    'Instrumental Analysis II' => ['code' => 'CHMY-103', 'weight' => 23, 'general_objective' => 'Understand different spectroscopic techniques for structural elucidation of Compounds'],
                    'Practical Instrumental Analysis I' => ['code' => 'CHMY-104', 'weight' => 8, 'general_objective' => 'Acquires practical skills in carrying out chemical analysis using chromatographic and electroanalytical techniques'],
                    'Practical Instrumental Analysis II' => ['code' => 'CHMY-105', 'weight' => 8, 'general_objective' => 'Develop the practical skills in carrying out chemical analysis by using spectroscopic techniques'],
                    'Real Sample Analysis' => ['code' => 'CHMY-106', 'weight' => 15, 'general_objective' => 'Perform systematic analysis of real samples'],
                ],
            ],
            'Inorganic Chemistry' => [
                'share' => 19,
                'courses' => [
                    'Inorganic Chemistry I' => ['code' => 'CHMY-107', 'weight' => 33, 'general_objective' => 'Understand the chemistry of main group elements'],
                    'Inorganic Chemistry II' => ['code' => 'CHMY-108', 'weight' => 33, 'general_objective' => 'Understand the chemistry of d-block and f-block elements'],
                    'Practical Inorganic Chemistry I' => ['code' => 'CHMY-109', 'weight' => 11, 'general_objective' => 'Conduct experiments on selected transition elements'],
                    'Practical Inorganic Chemistry II' => ['code' => 'CHMY-110', 'weight' => 23, 'general_objective' => 'Synthesis and characterization of some inorganic metal complexes'],
                ],
            ],
            'Organic Chemistry' => [
                'share' => 17,
                'courses' => [
                    'Organic Chemistry I' => ['code' => 'CHMY-111', 'weight' => 38, 'general_objective' => 'understand the structures, reactivities, synthesis of simple organic compounds and the relationships between structure and properties'],
                    'Organic Chemistry II' => ['code' => 'CHMY-112', 'weight' => 38, 'general_objective' => 'Know the chemistry of aromatic compounds, amine, and carbonyl compounds'],
                    'Practical Organic Chemistry I' => ['code' => 'CHMY-113', 'weight' => 12, 'general_objective' => 'Develop basic laboratory skills in organic chemistry such as survey of some functional groups'],
                    'Practical Organic Chemistry II' => ['code' => 'CHMY-114', 'weight' => 12, 'general_objective' => 'Synthesis different organic molecules involving basic chemical reactions'],
                ],
            ],
            'Physical Chemistry' => [
                'share' => 17,
                'courses' => [
                    'Chemical Thermodynamics' => ['code' => 'CHMY-115', 'weight' => 38, 'general_objective' => 'enable students to describe chemical and physical changes mathematically by computing the change in properties of the system'],
                    'Kinetic and Electrochemistry' => ['code' => 'CHMY-116', 'weight' => 38, 'general_objective' => 'understand gaseous properties, rate of chemical reactions and electrochemistry,'],
                    'Practical Physical Chemistry I' => ['code' => 'CHMY-117', 'weight' => 12, 'general_objective' => 'Enable students develop skill of analysis and do independent work through prediction of various physical properties of substances.'],
                    'Practical Physical Chemistry II' => ['code' => 'CHMY-118', 'weight' => 12, 'general_objective' => 'Enable students develop skill of analysis of compounds based on the electrochemical and optical characteristics of substances'],
                ],
            ],
            'Applied Chemistry' => [
                'share' => 19,
                'courses' => [
                    'Industrial Chemistry I' => ['code' => 'CHMY-119', 'weight' => 33, 'general_objective' => 'Understand industrial process, unit operations, and production of some important chemicals'],
                    'Industrial Chemistry II' => ['code' => 'CHMY-120', 'weight' => 33, 'general_objective' => 'Know basic organic industrial processes such as coal, main petrochemicals, plastics, rubber agrochemicals, etc'],
                    'Environmental Chemistry and Toxicology/Environmental Chemistry(ASTU)' => ['code' => 'CHMY-121', 'weight' => 34, 'general_objective' => 'Understand the concept Environmental chemistry, common causes of environmental pollution and pollution mitigation methods.'],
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

        $this->command->info('Chemistry Exit Exam Blueprint seeded successfully.');
    }
}