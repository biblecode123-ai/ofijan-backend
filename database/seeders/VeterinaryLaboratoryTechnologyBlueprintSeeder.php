<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VeterinaryLaboratoryTechnologyBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Veterinary Laboratory Technology Exit Exam Blueprint...');

        $deptName = 'Veterinary Laboratory Technology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Veterinary Laboratory Technology',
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
                'name' => 'Veterinary Laboratory Technology National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'January, 2023',
                'compiled_by' => 'Dr. Eyob Hirpa, Debella Taweya, Dr. Dasalew Habtie, Dr. Liuel Yizengaw',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Laboratory management and biosafety' => [
                'share' => 20,
                'courses' => [
                    'Laboratory and quality management system' => ['code' => 'VELT2034', 'weight' => 0.06, 'general_objective' => 'Familiar with laboratory management system, organization policies and different laboratory management principles'],
                    'Laboratory Instrumentation' => ['code' => 'VELT2032', 'weight' => 0.08, 'general_objective' => 'To provide the basic knowledge on principles and applications of laboratory instrumentations'],
                    'Introduction to veterinary laboratory and Biosafety' => ['code' => 'VELT2033', 'weight' => 0.06, 'general_objective' => 'Familiar with different veterinary laboratory construction, organization and safe way of collecting, handling and processing of different types of specimens'],
                ],
            ],
            'Diagnostic techniques of animal pathogens and host defense' => [
                'share' => 47,
                'courses' => [
                    'Diagnostic veterinary Helminthology' => ['code' => 'VELT3081', 'weight' => 0.08, 'general_objective' => 'Perform identification of Helminthes'],
                    'Diagnostic veterinary Protozoology' => ['code' => 'VELT3082', 'weight' => 0.08, 'general_objective' => 'Perform identification of Hemoprasite'],
                    'Diagnostic Veterinary Entomology' => ['code' => 'VELT3083', 'weight' => 0.06, 'general_objective' => 'Identify the ectoparasites to genus level'],
                    'Diagnostic Veterinary bacteriology & mycology' => ['code' => 'VELT3091', 'weight' => 0.11, 'general_objective' => 'Isolation and Identification of Major veterinary importance Bacteria and fungi'],
                    'Diagnostic Veterinary Virology' => ['code' => 'VELT3092', 'weight' => 0.08, 'general_objective' => 'Be able to diagnose viral disease using Different diagnostic techniques'],
                    'Diagnostic Veterinary Immunology' => ['code' => 'VELT3093', 'weight' => 0.06, 'general_objective' => 'Understanding Basic principle of immunological test'],
                ],
            ],
            'Diagnostic Veterinary Pathology' => [
                'share' => 19,
                'courses' => [
                    'Veterinary Histopathology and immunohistochemistry' => ['code' => 'VELT3102', 'weight' => 0.08, 'general_objective' => 'Preparation of Histopathologiacal Slide, Microscopic Examination of lesion and demonstrate extracellular substance'],
                    'Veterinary Clinical Pathology' => ['code' => 'VELT3103', 'weight' => 0.11, 'general_objective' => 'Performing hematology and Organ function tests.'],
                ],
            ],
            'Food safety, Zoonosis and toxicology' => [
                'share' => 14,
                'courses' => [
                    'Techniques in food safety and zoonosis' => ['code' => 'VELT4141', 'weight' => 0.08, 'general_objective' => 'Familiarize with major zoonotic diseases, source of food Contaminants, food spoilage and demonstrate detection of food borne pathogens.'],
                    'Analytical toxicology' => ['code' => 'VELT3112', 'weight' => 0.06, 'general_objective' => 'Know the concept, principle of poisoning caused by various class of toxicant and Identification of major toxic agents affecting livestock.'],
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

        $this->command->info('Veterinary Laboratory Technology Exit Exam Blueprint seeded successfully.');
    }
}