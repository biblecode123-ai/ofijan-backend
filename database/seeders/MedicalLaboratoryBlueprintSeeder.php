<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalLaboratoryBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Medical Laboratory Exit Exam Blueprint...');

        $deptName = 'Medical Laboratory';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Medical Laboratory Sciences',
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
                'name' => 'Medical Laboratory National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Zemenu Tamir (Addis Ababa University), Dejene Gebre (Jimma University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Basic medical Laboratory Science' => [
                'share' => 24,
                'courses' => [
                    'Molecular Biology and Applied Genetics' => ['code' => 'MLS-101', 'weight' => 0.27, 'general_objective' => 'To understand and apply the principles of genetics and molecular biology techniques in producing accurate results in the diagnosis and treatment of disease.'],
                    'Basic to Medical Laboratory Sciences' => ['code' => 'MLS-102', 'weight' => 0.4, 'general_objective' => 'To equip students with the fundamentals of medical laboratory practice including principles of specimen management; ethical and legal principles of medical laboratory science profession; Medical Laboratory Organization; basic principles of instruments; quality management principles and safety issues.'],
                    'Immunology and serology' => ['code' => 'MLS-103', 'weight' => 0.33, 'general_objective' => 'Enable to understand the basic concepts of the immune system components and functions; associated disorders, principles and procedures of immunological and serological techniques required to perform Immunological and serological tests for the diagnosis of infectious and non-infectious diseases.'],
                ],
            ],
            'Hematology' => [
                'share' => 18,
                'courses' => [
                    'Hematology and Immunohematology' => ['code' => 'MLS-104', 'weight' => 0.86, 'general_objective' => 'To enable students understand, perform, and interpret the basic hematological and immunohematological procedures.'],
                    'Histopathology' => ['code' => 'MLS-105', 'weight' => 0.14, 'general_objective' => 'Understand the basic concepts of histopathology and cytotechnology, and apply histopathological and cytohistopathlogical techniques in the diagnosis of tissue abnormality.'],
                ],
            ],
            'Microbiology and Parasitology' => [
                'share' => 34,
                'courses' => [
                    'Medical Parasitology and Vector Biology' => ['code' => 'MLS-106', 'weight' => 0.4, 'general_objective' => 'To understand and practice the basic concepts of medically important vectors, medical parasitology including medically important helminths and protozoa; the principles of different diagnostic techniques of medical parasitology.'],
                    'Medical Bacteriology and Public Health Microbiology' => ['code' => 'MLS-107', 'weight' => 0.4, 'general_objective' => 'To understand and practice the basic concepts of medical bacteriology and public health microbiology, the basic principles in bacteriological investigations and apply them in diagnosis and treatment of bacterial infections.'],
                    'Medical Virology' => ['code' => 'MLS-108', 'weight' => 0.12, 'general_objective' => 'To explain important features of viruses, transmission, clinical feature, pathogenesis, diagnosis, treatment prevention and control methods of infections due to pathogenic virus.'],
                    'Medical Mycology' => ['code' => 'MLS-109', 'weight' => 0.07, 'general_objective' => 'To understand basics of mycology; classification of fungi; morphological features of fungi; pathogenesis and virulence of fungi; diagnostic modalities in the isolation of fungal pathogens in clinical specimens, and quality assurance in Medical Mycology.'],
                ],
            ],
            'Clinical Chemistry' => [
                'share' => 19,
                'courses' => [
                    'Clinical Chemistry and Toxin Analysis' => ['code' => 'MLS-110', 'weight' => 0.71, 'general_objective' => 'To equip students with the physiological basis, major principles, and skills to perform clinical chemistry and toxin analysis procedures.'],
                    'Urine and Body Fluid Analysis' => ['code' => 'MLS-111', 'weight' => 0.29, 'general_objective' => 'To equip students with basic knowledge and skills on overview of anatomy and physiology of urinary system, urine and body fluid formation and composition; collection and preservation of urine and body fluid specimen; physical, chemical and microscopic examination of urine and body fluids; application of quality assurance for laboratory examination of urine and body fluids.'],
                ],
            ],
            'Laboratory Management and Quality Assurance' => [
                'share' => 5,
                'courses' => [
                    'Quality Assurance in Medical Laboratory' => ['code' => 'MLS-112', 'weight' => 0.5, 'general_objective' => 'To equip students with the basic concepts of quality assurance and the ability to apply the concept of quality assurance in the health laboratory to provide quality laboratory services.'],
                    'Health Laboratory Management' => ['code' => 'MLS-113', 'weight' => 0.5, 'general_objective' => 'To understand the level of laboratory organizations and their roles, principle of laboratory management and management of time, resource, troubleshooting laboratory supplies and quality of laboratory services.'],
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

        $this->command->info('Medical Laboratory Exit Exam Blueprint seeded successfully.');
    }
}