<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApparelAndFashionDesignBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Apparel & Fashion Design Exit Exam Blueprint...');

        $deptName = 'Apparel & Fashion Design';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BSc Degree in Apparel and Fashion Design',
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
                'name' => 'Apparel & Fashion Design National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Mr. Amare Worku (Dire Dawa University); Mrs. Bethelhem Hassen (Dire Dawa University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Fashion Design and Visualization' => [
                'share' => 24,
                'courses' => [
                    'Fashion Illustration (I and II)' => ['code' => 'APFD-101', 'weight' => 9, 'general_objective' => 'To determine the ability to illustrate human figure proportion, anatomy, and various garment anatomy'],
                    'Elements and Principles of Design' => ['code' => 'APFD-102', 'weight' => 5, 'general_objective' => 'Understanding of element and principles of design to generate harmonies design'],
                    'History of Fashion (I&II)' => ['code' => 'APFD-103', 'weight' => 6, 'general_objective' => 'Create understanding to identify fashions from different time periods.'],
                    'Fashion forecasting' => ['code' => 'APFD-104', 'weight' => 4, 'general_objective' => 'Learn to recognize and analyze predictive fashion trends that affect retail merchandising and marketing decisions.'],
                ],
            ],
            'Pattern Making and Computing' => [
                'share' => 32,
                'courses' => [
                    'Fashion Designing CAD(I & II)' => ['code' => 'APFD-105', 'weight' => 9, 'general_objective' => 'Perceive Computer-aided-Design software\'s for Design visualization.'],
                    'Pattern CAD' => ['code' => 'APFD-106', 'weight' => 5, 'general_objective' => 'Perceive Computer-aided-Design software\'s for pattern making of children, Female and Male fashion figure.'],
                    'Pattern Making (I,II, III)' => ['code' => 'APFD-107', 'weight' => 18, 'general_objective' => 'Learn how to draft children, Female and Male bodice block in accordance with standard sizes.'],
                ],
            ],
            'Apparel Production' => [
                'share' => 30,
                'courses' => [
                    'Garment Construction Techniques(I, II, &III)' => ['code' => 'APFD-108', 'weight' => 15, 'general_objective' => 'To have a deeper knowledge of Garment construction techniques. To develop a complete garment'],
                    'Apparel Machinery and Equipment' => ['code' => 'APFD-109', 'weight' => 4, 'general_objective' => 'To gain basic understanding of garments, machines and their use in apparel and fashion industry.'],
                    'Apparel Industry and Career Guidance' => ['code' => 'APFD-110', 'weight' => 5, 'general_objective' => 'To introduce the students to the Departments of Apparel Industry and Career Opportunities in apparel industry'],
                    'Apparel production planning and control' => ['code' => 'APFD-111', 'weight' => 6, 'general_objective' => 'Imparting knowledge about various production systems as well as methodologies for production scheduling, planning, and process control.'],
                ],
            ],
            'Merchandizing & Fashion marketing' => [
                'share' => 14,
                'courses' => [
                    'Apparel Merchandising' => ['code' => 'APFD-112', 'weight' => 5, 'general_objective' => 'Demonstrate the process of buying and selling of fashion products.'],
                    'Branding and E-marketing' => ['code' => 'APFD-113', 'weight' => 5, 'general_objective' => 'To acquire knowledge for making a brand known and to unite around a brand community.'],
                    'Consumer Behavior and Marketing' => ['code' => 'APFD-114', 'weight' => 4, 'general_objective' => 'Know the basic elements of marketing mix and marketing segmentation.'],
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

        $this->command->info('Apparel & Fashion Design Exit Exam Blueprint seeded successfully.');
    }
}