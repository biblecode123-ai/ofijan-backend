<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\User;

class ExamSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = ExamCategory::pluck('id', 'slug')->toArray();
        $departmentIds = \App\Models\Department::pluck('id')->toArray();
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();
        $adminId = $admin ? $admin->id : 1;

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'exams' => function ($data) use ($categories, $departmentIds, $adminId) {
                $examTitle = $data['exam_name'] ?? ('Exam '.$data['id']);
                if (empty($examTitle)) {
                    return;
                }

                $slug = $this->deriveCategorySlug($data['exam_type'] ?? '');
                $categoryId = $categories['exit-exam'] ?? 1; // Force all exams to 'Exit Exam'

                $deptId = ! empty($data['department_id']) ? (int) $data['department_id'] : null;
                if ($deptId && ! in_array($deptId, $departmentIds)) {
                    // Try to find if department existed but has different ID
                    // or just use null if it really doesn't exist
                    $deptId = null;
                }

                Exam::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'exam_title' => $examTitle,
                        'description' => $data['description'] ?? null,
                        'category_id' => $categoryId,
                        'department_id' => $deptId,
                        'total_time' => (int) ($data['exam_duration'] ?? 1440),
                        'password' => $data['exam_password'] ?? null,
                        'is_active' => ($data['status'] ?? 1) == 1,
                        'created_by' => $adminId,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            },
        ]);

        // Fallback exams if none seeded from SQL
        if (Exam::count() <= 0) {
            $categoryId = $categories['exit-exam'] ?? 1;
            $fallbacks = [
                ['id' => 1, 'exam_title' => 'Nursing Fundamentals Exit Exam', 'department_id' => 1],
                ['id' => 2, 'name' => 'Computer Science Exit Exam', 'department_id' => 3],
                ['id' => 3, 'name' => 'Economics Qualification Exam', 'department_id' => 6],
                ['id' => 4, 'name' => 'Civil Engineering Professional Exam', 'department_id' => 9],
            ];

            foreach ($fallbacks as $fb) {
                Exam::create([
                    'exam_title' => $fb['exam_title'] ?? $fb['name'],
                    'department_id' => $fb['department_id'],
                    'category_id' => $categoryId,
                    'created_by' => $adminId,
                    'total_time' => 1440,
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('Exams migrated successfully!');
    }

    private function deriveCategorySlug($legacyType)
    {
        $type = strtolower($this->cleanFieldValue($legacyType));
        if (str_contains($type, 'quiz')) {
            return 'quiz';
        }
        if (str_contains($type, 'gat')) {
            return 'gat';
        }
        if (str_contains($type, 'exit')) {
            return 'exit-exam';
        }
        if (str_contains($type, 'coc')) {
            return 'coc';
        }
        if (str_contains($type, 'job')) {
            return 'job-exam';
        }

        return 'real-exam'; // Default
    }
}
