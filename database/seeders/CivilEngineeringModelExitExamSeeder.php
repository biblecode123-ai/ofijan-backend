<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        // Exit exams live in the shared "Exit Exam" category and are linked to
        // their department (same convention as Academic/AccountingExitExamSeeder).
        // The exams table has no exam_category_id/title columns: it uses
        // category_id and exam_title.
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $this->command->error('Exit Exam category (slug: exit-exam) not found! Run a category seeder first.');
            return;
        }

        $departmentId = DB::table('departments')->where('name', 'Civil Engineering')->value('id');

        $attributes = [
            'category_id' => $categoryId,
            'total_time' => 120,
            'is_active' => true,
            'created_by' => 1, // required FK (users.id) on exams.created_by
        ];
        if ($departmentId) {
            $attributes['department_id'] = $departmentId;
        }

        Exam::updateOrCreate(
            ['exam_title' => 'Civil Engineering Model Exit Exam 2 June 2023'],
            $attributes
        );

        $this->command->info('Civil Engineering Model Exit Exam seeded (department: ' . ($departmentId ?: 'none found') . ').');
    }
}
