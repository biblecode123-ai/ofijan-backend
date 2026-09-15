<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Medicine Exit Exam Blueprint...');

        $deptName = 'Medicine';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Doctor of Medicine Degree Program',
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
                'name' => 'Medicine National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Melaku Taye Amogne (MD), Addis Ababa University; Alemseged Woretaw Agmassie (MD), Jhpiego',
                'is_active' => true,
            ]
        );

        $themesData = [
            'General Medicine and Internal Medicine' => [
                'share' => 50,
                'courses' => [
                    'Cardiovascular System and Lymphatic System' => ['code' => 'CVLS 2062', 'weight' => 6, 'general_objective' => 'Apply basic cardiovascular physiologic function and homeostasis; identify etiology/risk factors for common cardiovascular diseases; discuss pathophysiology of diseases of the cardiovascular system; perform and interpret cardiovascular investigations; diagnose and treat diseases of the cardiovascular system including acute chest pain; and plan follow-up of patients with cardiovascular diseases.'],
                    'Nervous System' => ['code' => 'NERV 3112', 'weight' => 6, 'general_objective' => 'Apply basic nervous system physiologic function and homeostasis; identify etiology/risk factors for common neurologic diseases; discuss pathophysiology of diseases of the nervous system; perform and interpret neurologic investigations; diagnose and treat common neurologic diseases; and plan follow-up of patients with neurologic diseases.'],
                    'Gastrointestinal System' => ['code' => 'GITS 3071', 'weight' => 5, 'general_objective' => 'Apply basic gastroenterology system physiologic function and homeostasis; identify etiology/risk factors for common gastrointestinal diseases; discuss pathophysiology of diseases of the GI system; perform and interpret GI investigations; diagnose and treat common GI and liver diseases; and plan follow-up of patients with GI and liver diseases.'],
                    'Musculoskeletal and Integumentary System' => ['code' => 'MSKI 2042', 'weight' => 4, 'general_objective' => 'Apply basic musculoskeletal and integumentary system physiologic function and homeostasis; discuss pathophysiology of diseases of the musculoskeletal and integumentary systems; perform and interpret investigations; and diagnose and treat common rheumatologic and dermatologic diseases.'],
                    'Respiratory System' => ['code' => 'RESP 2052', 'weight' => 3, 'general_objective' => 'Apply basic respiratory system physiologic function and homeostasis; identify etiology/risk factors for common respiratory diseases; discuss pathophysiology of diseases of the respiratory system; perform and interpret respiratory investigations; diagnose and treat common respiratory diseases; and plan follow-up of patients with respiratory diseases.'],
                    'Renal System' => ['code' => 'RENA 3081', 'weight' => 3, 'general_objective' => 'Apply basic renal system physiologic function and homeostasis; identify etiology/risk factors for common renal diseases; discuss pathophysiology of diseases of the renal system; perform and interpret renal investigations; diagnose and treat common renal diseases; and plan follow-up of patients with renal diseases.'],
                    'Endocrine System' => ['code' => 'ENDO 3091', 'weight' => 3, 'general_objective' => 'Apply basic endocrine system physiologic function and homeostasis; identify etiology/risk factors for common endocrine diseases; discuss pathophysiology of diseases of the endocrine system; perform and interpret endocrine investigations; diagnose and treat common endocrine diseases; and plan follow-up of patients with endocrine diseases.'],
                    'Infectious Diseases and Rural Medicine' => ['code' => 'INFD 3122', 'weight' => 3, 'general_objective' => 'Discuss pathophysiology of common infectious diseases; perform and interpret investigations for infectious diseases; diagnose, treat and plan follow-up of patients with common infectious diseases.'],
                    'Hematology System' => ['code' => 'HEMA 2032', 'weight' => 1.5, 'general_objective' => 'Apply basic hematologic system physiologic function and homeostasis; discuss pathophysiology of diseases of the hematologic system; perform and interpret hematologic investigations; diagnose and treat common hematologic diseases.'],
                    'Internal Medicine I and II' => ['code' => 'INME 4011', 'weight' => 15, 'general_objective' => 'Integrated into the organ-system courses; apply medical knowledge to diagnose, treat and plan follow-up of common diseases of the cardiovascular, nervous, gastrointestinal, respiratory, infectious, endocrine, renal, hematologic, musculoskeletal and integumentary systems.'],
                    'Dermatology' => ['code' => 'DERM 5011', 'weight' => 0.5, 'general_objective' => 'Apply basic integumentary system physiologic function and homeostasis; discuss pathophysiology of diseases of the integumentary system; perform and interpret integumentary investigations; diagnose and treat common dermatologic diseases.'],
                ],
            ],
            'Pediatrics and Child Health' => [
                'share' => 10,
                'courses' => [
                    'Pediatrics I and II' => ['code' => 'PEDI 4011', 'weight' => 10, 'general_objective' => 'Diagnose, treat and plan follow-up for common neonatal conditions, infectious diseases, non-infectious congenital and acquired pediatric diseases and pediatric hemato-oncology diseases, including growth/development assessment and vaccination of sick or well children.'],
                ],
            ],
            'Surgery' => [
                'share' => 15,
                'courses' => [
                    'Surgery I and II' => ['code' => 'SURG 4011', 'weight' => 12, 'general_objective' => 'Identify etiology/risk factors for common surgical diseases; perform and interpret diagnostic tests and imaging; diagnose common surgical diseases including acute abdomen; discuss management principles of common surgical diseases; optimize perioperative care and detect postoperative complications across surgical subspecialties (general, orthopedic, cardiothoracic, urologic, pediatric and neurosurgery).'],
                    'ENT' => ['code' => 'ENT 5011', 'weight' => 1, 'general_objective' => 'Diagnose and discuss management principles of common ENT diseases.'],
                    'Ophthalmology' => ['code' => 'OPHT 5011', 'weight' => 2, 'general_objective' => 'Diagnose and discuss management principles of common ophthalmologic diseases.'],
                ],
            ],
            'Gynaecology and Obstetrics' => [
                'share' => 10,
                'courses' => [
                    'Gynecology/Obstetrics I and II' => ['code' => 'OBGY 4011', 'weight' => 10, 'general_objective' => 'Discuss elements of preconception and antenatal care; identify high-risk pregnancy; establish ANC care and fetomaternal monitoring; diagnose and treat common obstetric complications; assess and manage labor; provide postpartum care; and address reproductive endocrinology, infertility, menopause, urogynecology and gynecologic tumors.'],
                ],
            ],
            'Mental Health and Medical Ethics' => [
                'share' => 5,
                'courses' => [
                    'Psychiatry' => ['code' => 'PSYC 5011', 'weight' => 5, 'general_objective' => 'Discuss relevant psychosocial theories and the biopsychosocial causes of psychiatric disorders; and plan biopsychosocial management for common psychiatric disorders including those with medical comorbidities.'],
                ],
            ],
            'Public Health' => [
                'share' => 10,
                'courses' => [
                    'SPH I: Determinants of Health' => ['code' => 'SPH-401/1', 'weight' => 2.5, 'general_objective' => 'Identify the determinants of the health of populations, including barriers to access to care and resources; and identify and interpret the impact of modifiable and non-modifiable risk factors.'],
                    'SPH II: Measurement of Health and Disease' => ['code' => 'SPH-401/2', 'weight' => 2.5, 'general_objective' => 'Demonstrate a basic understanding of research methods; interpret research findings; and appraise the quality of evidence in the literature.'],
                    'SPH III: Health Promotion and Disease Prevention' => ['code' => 'SPH-402/2', 'weight' => 2.5, 'general_objective' => 'Engage in health promotion activities with the patient; contribute to the maintenance of a healthy environment for the public; promote and implement disease prevention; and discuss the steps of outbreak investigation and management.'],
                    'SPH IV: Health Economics, Policy and Management' => ['code' => 'SPH-403/9', 'weight' => 2.5, 'general_objective' => 'Contribute to the improvement of healthcare delivery in teams, organizations and systems; engage in the stewardship of healthcare resources; and demonstrate leadership in professional practice.'],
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

        $this->command->info('Medicine Exit Exam Blueprint seeded successfully.');
    }
}