<?php

namespace Database\Seeders;

use App\Models\Blueprint;
use App\Models\BlueprintCourse;
use App\Models\BlueprintItemDistribution;
use App\Models\BlueprintTheme;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnesthesiaBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Anesthesia Exit Exam Blueprint...');

        $deptName = 'Anesthesia';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Anesthesia',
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
                'name' => 'Anesthesia National Exit Exam Blueprint (2015 E.C.)',
                'academic_year_ec' => '2015 E.C.',
                'published_date' => 'February, 2023',
                'compiled_by' => 'Yohannes Molla (Jhpiego, Ethiopia), Astemamagn Achule (Arba Minch University), Tadese Tamire (Debre Tabor University)',
                'is_active' => true,
            ]
        );

        $themesData = [
            'Patient Care' => [
                'share' => 85,
                'courses' => [
                    'Preoperative and Postoperative assessment and care' => ['code' => 'ANES-101', 'weight' => 0.053, 'general_objective' => 'Perform comprehensive pre-anesthetic patient assessment, prepare and optimize patients for Anesthesia and surgery, and manage patients at the post-Anesthesia care unit (PACU).'],
                    'Airway Management' => ['code' => 'ANES-102', 'weight' => 0.053, 'general_objective' => 'Check and prepare airway equipment, assess patient airways, and manage airways using basic and advanced airway management techniques.'],
                    'Obstetrics and Gynecologic Anesthesia' => ['code' => 'ANES-103', 'weight' => 0.125, 'general_objective' => 'Provide perioperative anesthetic care for obstetrics and gynecologic surgical clients and manage Anesthesia related complications during obstetrics and gynecologic surgeries.'],
                    'Neonatal and Pediatrics Anesthesia' => ['code' => 'ANES-104', 'weight' => 0.107, 'general_objective' => 'Manage perioperative anesthesia for pediatrics and newborns, manage related complications, and perform neonatal resuscitation.'],
                    'Geriatrics Anesthesia' => ['code' => 'ANES-105', 'weight' => 0.053, 'general_objective' => 'Provide anesthesia for geriatric patients and manage Anesthesia related complications for geriatric patients undergoing surgeries.'],
                    'Anesthesia for General, Urologic and thoracic emergency Surgeries' => ['code' => 'ANES-106', 'weight' => 0.125, 'general_objective' => 'Manage Anesthesia for different general and urologic emergency surgical procedures and for emergency thoracic surgeries.'],
                    'Anesthesia for Trauma and Orthopedics Surgeries' => ['code' => 'ANES-107', 'weight' => 0.089, 'general_objective' => 'Manage Anesthesia for trauma, orthopedic surgeries and burn, and manage patients with different types of shock.'],
                    'Anesthesia for Neurosurgery' => ['code' => 'ANES-108', 'weight' => 0.071, 'general_objective' => 'Manage Anesthesia for neurosurgeries.'],
                    'Anesthesia for EENT and Maxillofacial surgery' => ['code' => 'ANES-109', 'weight' => 0.071, 'general_objective' => 'Manage Anesthesia for maxillofacial and ENT (EENT) surgeries.'],
                    'Pharmacology for Anesthetists' => ['code' => 'ANES-110', 'weight' => 0.071, 'general_objective' => 'Select and administer appropriate anesthetic drugs, adjuvants, and other classes of drugs used in Anesthesia practice.'],
                    'Anesthesia for Patients with Coexisting disease' => ['code' => 'ANES-111', 'weight' => 0.071, 'general_objective' => 'Manage Anesthesia for patients with common co-existing disorders.'],
                    'Regional Anesthesia and Pain management' => ['code' => 'ANES-112', 'weight' => 0.053, 'general_objective' => 'Manage regional Anesthesia, assess acute and chronic pain, manage acute pain, and participate in the management of chronic and cancer pain.'],
                    'Emergency and Critical Care' => ['code' => 'ANES-113', 'weight' => 0.053, 'general_objective' => 'Engage in the initial assessment, stabilization, and management of emergency and critically ill patients, and perform effective Basic and Advanced Life Support.'],
                ],
            ],
            'Professionalism and Ethics' => [
                'share' => 8,
                'courses' => [
                    'Introduction to Anesthesia II' => ['code' => 'ANES-114', 'weight' => 1, 'general_objective' => 'Apply standard safety measures to manage perioperative hazards; prepare and utilize Anesthesia machines, medical gas sources, monitoring and ancillary equipment; and apply ethical and legal principles to Anesthesia practice.'],
                ],
            ],
            'Education, Research and Evidence based Practice' => [
                'share' => 2.5,
                'courses' => [
                    'Research Methods, Evidence Based Medicine and Clinical Audit' => ['code' => 'ANES-115', 'weight' => 1, 'general_objective' => 'Conduct research relevant to peri-operative medicine and critical care, apply the principles of evidence-based practice, and conduct clinical audit and need assessment.'],
                ],
            ],
            'Leadership and management' => [
                'share' => 3,
                'courses' => [
                    'Leadership and management' => ['code' => 'ANES-116', 'weight' => 1, 'general_objective' => 'Plan, implement and monitor the overall Anesthesia service plan in a facility and report Anesthesia service deliveries including risks and incidents.'],
                ],
            ],
            'Health promotion and disease prevention' => [
                'share' => 1.5,
                'courses' => [
                    'Health promotion and disease prevention' => ['code' => 'ANES-117', 'weight' => 1, 'general_objective' => 'Assess and diagnose community health problems, create community awareness on topics relevant to Anesthesia practice, and implement infection prevention and control protocols.'],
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

        $this->command->info('Anesthesia Exit Exam Blueprint seeded successfully.');
    }
}