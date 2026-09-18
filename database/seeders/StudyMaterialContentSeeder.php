<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seed a few realistic study materials so the Short Notes page (/short-notes)
 * has cards to render for Accounting, Computer Science, and Nursing.
 *
 * Safe to run more than once: rows are matched on `title` and skipped when
 * they already exist.
 *
 *   php artisan db:seed --class=StudyMaterialContentSeeder
 */
class StudyMaterialContentSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::first();
        if (! $creator) {
            $this->command->warn('No user found — nothing seeded. Create a user first.');
            return;
        }

        $rows = [
            'Accounting' => [
                [
                    'title' => 'Financial Accounting: Adjusting Entries & Closing Process',
                    'description' => 'High-yield revision note on the accounting cycle, adjusting entries, and the closing process for exit exam prep.',
                    'type' => 'short_note', 'material_type' => 'pdf',
                    'content' => "Adjusting entries: accruals vs. deferrals with worked examples\nClosing process: revenue, expense, income summary and retained earnings\nHow to prepare and verify the adjusted trial balance\nCommon exit-exam traps on prepaid expenses and unearned revenue",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.6, 'download_count' => 214, 'view_count' => 1305,
                ],
                [
                    'title' => 'Auditing Principles - Key Concepts for Exit Exam',
                    'description' => 'Concise auditing revision covering evidence, independence, materiality, and internal control.',
                    'type' => 'short_note', 'material_type' => 'pdf',
                    'content' => "Audit evidence: sufficiency and appropriateness\nIndependence rules and the auditor code of ethics\nMateriality: planning vs. performance materiality\nInternal control components (COSO framework)",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.8, 'download_count' => 187, 'view_count' => 980,
                ],
                [
                    'title' => 'Cost & Management Accounting Formula Sheet',
                    'description' => 'Quick-reference formula sheet for break-even, variances, and inventory costing.',
                    'type' => 'short_note', 'material_type' => 'docx',
                    'content' => "Break-even point (units) = Fixed costs / Contribution margin per unit\nVariance = Actual cost - Standard cost\nInventory turnover = Cost of goods sold / Average inventory\nContribution margin ratio = Contribution margin / Sales",
                    'is_active' => 1, 'is_recommended' => 0,
                    'rating' => 4.4, 'download_count' => 322, 'view_count' => 1500,
                ],
                [
                    'title' => 'IFRS Financial Reporting Cheat Sheet',
                    'description' => 'Book-style quick reference for key IFRS/IAS standards tested in the Accounting exit exam.',
                    'type' => 'book', 'material_type' => 'pdf',
                    'content' => "IFRS 15: five-step revenue recognition model\nIAS 16: property, plant and equipment measurement\nIAS 36: impairment of assets indicators\nIAS 2: inventories and net realisable value",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.7, 'download_count' => 98, 'view_count' => 640,
                ],
                [
                    'title' => 'Accounting Exit Exam Blueprint - Chapter Weighting',
                    'description' => 'Chapter-by-chapter weighting so students can prioritise Accounting exit exam revision.',
                    'type' => 'blueprint', 'material_type' => 'pdf',
                    'content' => "Financial accounting chapter weighting and question distribution\nCost & management accounting priority topics\nAuditing and tax high-yield areas",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.9, 'download_count' => 1503, 'view_count' => 4110,
                ],
                [
                    'title' => 'Journal Entries - Practice Drills',
                    'description' => 'Premium drill pack with 100 common journal-entry scenarios and answers.',
                    'type' => 'short_note', 'material_type' => 'pdf',
                    'content' => "100 drill scenarios covering purchases, sales, payroll and depreciation\nFull answer key with explanations",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.9, 'download_count' => 400, 'view_count' => 2210,
                    'audience' => 'premium',
                ],
                [
                    'title' => 'Balance Sheet Deep Dive - Video Series',
                    'description' => 'Tutorial-exclusive video walkthrough of every balance sheet line item with real examples.',
                    'type' => 'short_note', 'material_type' => 'video',
                    'content' => "Assets, liabilities and equity line-by-line\nDeferred tax and provisions explained",
                    'is_active' => 1, 'is_recommended' => 0,
                    'rating' => 4.8, 'download_count' => 55, 'view_count' => 740,
                    'audience' => 'tutorial',
                ],
            ],
            'Computer Science' => [
                [
                    'title' => 'Database Systems - Normalization Notes',
                    'description' => 'Short notes on functional dependencies and normal forms for Database Systems (CS-311).',
                    'type' => 'short_note', 'material_type' => 'pdf',
                    'content' => "Functional dependencies and keys\nFirst, second and third normal forms with examples\nBoyce-Codd normal form vs. 3NF\nDenormalisation trade-offs",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.5, 'download_count' => 140, 'view_count' => 830,
                ],
                [
                    'title' => 'Data Structures - Big O Cheat Sheet',
                    'description' => 'Complexity cheat sheet for arrays, lists, trees and common algorithms.',
                    'type' => 'short_note', 'material_type' => 'docx',
                    'content' => "Array vs. linked list operation complexities\nBinary search tree and heap complexities\nSorting algorithm time and space complexity",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.3, 'download_count' => 88, 'view_count' => 410,
                ],
            ],
            'Nursing' => [
                [
                    'title' => 'Fundamentals of Nursing - Vital Signs Notes',
                    'description' => 'Quick revision notes on measuring and interpreting adult vital signs.',
                    'type' => 'short_note', 'material_type' => 'pdf',
                    'content' => "Normal adult ranges: temperature, pulse, respirations, blood pressure\nCorrect technique and common documentation errors\nWhen vital signs indicate an emergency",
                    'is_active' => 1, 'is_recommended' => 1,
                    'rating' => 4.6, 'download_count' => 176, 'view_count' => 1120,
                ],
            ],
        ];

        $seeded = 0;
        foreach ($rows as $departmentName => $materials) {
            $department = Department::where('name', $departmentName)->first();
            if (! $department) {
                $this->command->warn("Department '{$departmentName}' not found — skipping its materials.");
                continue;
            }

            foreach ($materials as $material) {
                $exists = StudyMaterial::where('title', $material['title'])->exists();
                if ($exists) {
                    $this->command->warn("Skipping existing material: {$material['title']}");
                    continue;
                }

                StudyMaterial::create(array_merge($material, [
                    // The v1 list endpoint intentionally strips `content`, so the
                    // bullet points must also live in `description` for the card UI.
                    'description' => $material['content'],
                    'level' => 'department',
                    'status' => 'published',
                    'file_path' => 'study-materials/' . strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9 ]/', '', $material['title']))) . '.pdf',
                    'original_filename' => $material['title'] . '.pdf',
                    'file_extension' => 'pdf',
                    'file_size' => 1048576,
                    'department_id' => $department->id,
                    'audience' => $material['audience'] ?? 'public',
                    'created_by' => $creator->id,
                ]));
                $seeded++;
            }
        }

        $this->command->info("Seeded {$seeded} new study material(s).");
    }
}
