<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialsScienceEngineeringBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Materials Science and Engineering Exit Exam Blueprint...');

        $deptName = 'Materials Science and Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Materials Science and Engineering',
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
                'name' => 'Materials Science and Engineering National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Femi Emmanuel Olu, Addisu Alemayehu Assegie',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Material Science Basic' => [
                'share' => 39.5,
                'courses' => [
                    'Fundamentals of Materials science and Engineering' => ['code' => 'MSE-101', 'weight' => 0.2, 'general_objective' => 'The primary objective of the course is to equip the student with a number of fundamental materials theories as well as some area of application. The student will learn the basics en general knowledge about Materials Science en Engineering.'],
                    'Thermodynamics of Materials' => ['code' => 'MSE-102', 'weight' => 0.2, 'general_objective' => 'The primary objective of the course is to equip the student with the essential competence to understand thermodynamics of materials and chemical reactions in MS&E, taking in account the size of the system in order to apply the classical thermodynamics or the statistical thermodynamics'],
                    'Crystal Structures of Materials' => ['code' => 'MSE-103', 'weight' => 0.2, 'general_objective' => 'To understand fundamental theory of the structure of crystalline solids, crystalline changes, their influences on the properties of crystals and the basics for microscopic examination of crystal structures.'],
                    'Solid State Physics for Materials' => ['code' => 'MSE-104', 'weight' => 0.2, 'general_objective' => 'To understand crystal structures, interatomic forces, X-ray/ Neutron/ Electron diffraction in crystals, lattice vibrations, the free-electron model, energy band in solids, semiconductors, and dielectric & optical properties of solids'],
                    'Fundamentals of Semiconductors' => ['code' => 'MSE-105', 'weight' => 0.2, 'general_objective' => 'To understand the basic properties of semiconductors, elements of quantum mechanics, energy band theory, equilibrium carrier statistics, recombination-generation processes, and carrier transport.'],
                ],
            ],
            'Metals' => [
                'share' => 21,
                'courses' => [
                    'Fundamentals of Metallurgy' => ['code' => 'MSE-106', 'weight' => 0.375, 'general_objective' => 'The primary objective of the course is to equip the student with the essential knowledge to understand the metallurgy and fundamental concept in with respect to materials properties in MS&E'],
                    'Principle of Extractive Metallurgy' => ['code' => 'MSE-107', 'weight' => 0.375, 'general_objective' => 'To understand processing methods and technologies of extractive metallurgy to remove valuable metals from an ore and to refine the extracted raw metals into a purer form.'],
                    'Metal Processing with Lab' => ['code' => 'MSE-108', 'weight' => 0.25, 'general_objective' => 'To deepen the student understanding of metals processing chain, from the ore beneficiation process until the metallurgical-mechanical process engineering.'],
                ],
            ],
            'Ceramics' => [
                'share' => 23.7,
                'courses' => [
                    'Fundamentals of Ceramics' => ['code' => 'MSE-109', 'weight' => 0.33, 'general_objective' => 'To introduce the student to the basic knowledge of  ceramic materials and the subject ceramics engineering and equipped the student with the required understanding needed for probable higher studies and specialization in ceramic engineering.'],
                    'Glasses and Glass-Ceramics' => ['code' => 'MSE-110', 'weight' => 0.33, 'general_objective' => 'Understand the basic principles of the glass formation, structure of glasses, and various properties including thermal, optical and chemical properties of glasses. In addition student will understand the relaxation phenomenon in glasses and spectroscopic properties of rare-earth doped glasses and their applications.'],
                    'Ceramic Processing with Lab' => ['code' => 'MSE-111', 'weight' => 0.33, 'general_objective' => 'To introduce the basic knowledge of the Processing techniques of ceramics, testing of ceramics, inspection of ceramics, and near net shape manufacturing processes of ceramics with process flow sheet starting with powder and finishing with the near net shape of product for the student  to gain hands-on  experience in this area.'],
                ],
            ],
            'Polymers' => [
                'share' => 15.8,
                'courses' => [
                    'Fundamentals of Polymers' => ['code' => 'MSE-112', 'weight' => 0.5, 'general_objective' => 'This course is designed to help student understand how the polymer can be synthesized, characterized, and how those polymers are applied in our lives and science as well'],
                    'Polymer Processing with Lab' => ['code' => 'MSE-113', 'weight' => 0.5, 'general_objective' => 'To introduce the  student to the basic knowledge of the Processing techniques of polymers and the synthesis of ploymers with specific properties.The student will develop an understanding of the relationship between the process/synthesis paramaters and the properties of the polymer obtained. The student will gain a hands-on  experience in this area.'],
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

        $this->command->info('Materials Science and Engineering Exit Exam Blueprint seeded successfully.');
    }
}