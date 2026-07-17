<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\College;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\BlueprintCompetency;
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Blueprints...');

        $departments = Department::all();
        if ($departments->isEmpty()) {
            $this->command->warn('No departments found. Skipping BlueprintSeeder.');
            return;
        }

        $blueprintData = [
            'Nursing' => [
                'name' => 'Nursing Exit Exam Blueprint',
                'description' => 'Comprehensive blueprint for the nursing exit examination covering all core competency areas.',
                'areas' => [
                    ['name' => 'Anatomy & Physiology', 'weight' => 25, 'competencies' => [
                        'Identify body systems and their functions',
                        'Describe normal physiological processes',
                        'Apply anatomical knowledge to clinical scenarios',
                        'Interpret diagnostic indicators based on anatomical understanding',
                    ]],
                    ['name' => 'Fundamentals of Nursing', 'weight' => 20, 'competencies' => [
                        'Apply nursing process in patient care',
                        'Demonstrate proper vital signs assessment',
                        'Implement infection control measures',
                        'Administer medications safely',
                        'Provide patient hygiene and comfort',
                    ]],
                    ['name' => 'Medical-Surgical Nursing', 'weight' => 20, 'competencies' => [
                        'Manage patients with cardiovascular disorders',
                        'Care for patients with respiratory conditions',
                        'Support patients with gastrointestinal diseases',
                        'Plan post-operative nursing care',
                        'Monitor and manage fluid electrolyte balance',
                    ]],
                    ['name' => 'Maternal & Child Health', 'weight' => 15, 'competencies' => [
                        'Provide antenatal care',
                        'Assist during labor and delivery',
                        'Care for the newborn',
                        'Support breastfeeding and postnatal care',
                        'Promote child health and immunization',
                    ]],
                    ['name' => 'Mental Health Nursing', 'weight' => 10, 'competencies' => [
                        'Assess mental health status',
                        'Apply therapeutic communication techniques',
                        'Manage patients with common psychiatric disorders',
                    ]],
                    ['name' => 'Community Health Nursing', 'weight' => 10, 'competencies' => [
                        'Conduct community health assessment',
                        'Implement health promotion programs',
                        'Manage communicable disease control',
                    ]],
                ],
            ],
            'Medicine' => [
                'name' => 'Medicine Exit Exam Blueprint',
                'description' => 'Blueprint for the medical exit exam covering clinical sciences and practice.',
                'areas' => [
                    ['name' => 'Pathology', 'weight' => 20, 'competencies' => [
                        'Interpret histopathological findings',
                        'Apply pathological concepts to disease diagnosis',
                        'Differentiate between disease mechanisms',
                    ]],
                    ['name' => 'Pharmacology', 'weight' => 20, 'competencies' => [
                        'Prescribe appropriate drug regimens',
                        'Manage drug interactions and side effects',
                        'Apply pharmacokinetic principles in dosing',
                        'Select antimicrobial agents appropriately',
                    ]],
                    ['name' => 'Internal Medicine', 'weight' => 25, 'competencies' => [
                        'Diagnose common medical conditions',
                        'Develop treatment plans for chronic diseases',
                        'Manage medical emergencies',
                        'Interpret laboratory and imaging results',
                    ]],
                    ['name' => 'Surgery', 'weight' => 15, 'competencies' => [
                        'Assess surgical patients preoperatively',
                        'Manage post-operative complications',
                        'Apply basic surgical techniques',
                    ]],
                    ['name' => 'Pediatrics', 'weight' => 10, 'competencies' => [
                        'Manage common pediatric conditions',
                        'Monitor child growth and development',
                        'Apply pediatric emergency care',
                    ]],
                    ['name' => 'Obstetrics & Gynecology', 'weight' => 10, 'competencies' => [
                        'Manage normal and high-risk pregnancies',
                        'Diagnose and treat gynecological conditions',
                        'Provide family planning counseling',
                    ]],
                ],
            ],
        ];

        foreach ($departments as $dept) {
            $blueprintInfo = null;

            foreach ($blueprintData as $key => $data) {
                if (stripos($dept->name, $key) !== false) {
                    $blueprintInfo = $data;
                    break;
                }
            }

            if (!$blueprintInfo) {
                $blueprintInfo = [
                    'name' => "{$dept->name} General Blueprint",
                    'description' => "General exam blueprint for {$dept->name} department.",
                    'areas' => [
                        ['name' => 'Core Theory', 'weight' => 30, 'competencies' => [
                            'Demonstrate understanding of fundamental concepts',
                            'Apply theoretical knowledge to problem-solving',
                        ]],
                        ['name' => 'Applied Knowledge', 'weight' => 30, 'competencies' => [
                            'Solve practical problems in the field',
                            'Analyze real-world scenarios',
                            'Evaluate outcomes critically',
                        ]],
                        ['name' => 'Research & Analysis', 'weight' => 20, 'competencies' => [
                            'Interpret research data',
                            'Apply evidence-based approaches',
                        ]],
                        ['name' => 'Professional Practice', 'weight' => 20, 'competencies' => [
                            'Demonstrate professional ethics',
                            'Apply standards in practice settings',
                            'Collaborate effectively in teams',
                        ]],
                    ],
                ];
            }

            $blueprint = Blueprint::updateOrCreate(
                ['department_id' => $dept->id, 'name' => $blueprintInfo['name']],
                [
                    'description' => $blueprintInfo['description'],
                    'status' => 'active',
                ]
            );

            $orderIndex = 0;
            foreach ($blueprintInfo['areas'] as $areaData) {
                $area = BlueprintArea::updateOrCreate(
                    ['blueprint_id' => $blueprint->id, 'name' => $areaData['name']],
                    [
                        'weight_percentage' => $areaData['weight'],
                        'order_index' => $orderIndex++,
                        'description' => "{$areaData['name']} competency area covering {$areaData['weight']}% of the exam.",
                    ]
                );

                $compOrder = 0;
                foreach ($areaData['competencies'] as $compName) {
                    BlueprintCompetency::updateOrCreate(
                        ['blueprint_area_id' => $area->id, 'name' => $compName],
                        [
                            'order_index' => $compOrder++,
                        ]
                    );
                }

                $this->command->info("  [{$dept->name}] Area: {$area->name} ({$areaData['weight']}%) — " . count($areaData['competencies']) . " competencies");
            }
        }

        $this->command->info('Blueprints seeded successfully.');
    }
}
