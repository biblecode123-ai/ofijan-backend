<?php

namespace Database\Seeders\Academic;

use Database\Seeders\Base\LegacyBaseSeeder;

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
        $categories   = ExamCategory::pluck('id', 'slug')->toArray();
        $departmentIds = \App\Models\Department::pluck('id')->flip()->toArray();
        $admin        = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();
        $adminId      = $admin ? $admin->id : 1;

        // Default fallback category
        $defaultCategoryId = $categories['exit-exam'] ?? $categories['real-exam'] ?? array_values($categories)[0] ?? 1;

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $batch     = [];
        $batchSize = 200;
        $total     = 0;

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'exams' => function ($data) use ($categories, $departmentIds, $adminId, $defaultCategoryId, &$batch, &$total, $batchSize) {
                $examTitle = $this->cleanFieldValue($data['exam_name'] ?? '');
                if (empty($examTitle)) {
                    return;
                }

                // Force category to exit-exam as requested by user
                $categoryId = $categories['exit-exam'] ?? $defaultCategoryId;

                $deptId = !empty($data['department_id']) ? (int) $data['department_id'] : null;
                if ($deptId && !isset($departmentIds[$deptId])) {
                    $deptId = null;
                }

                $batch[] = [
                    'id'          => (int) $data['id'],
                    'exam_title'  => $examTitle,
                    'description' => $data['description'] ?? null,
                    'category_id' => $categoryId,
                    'department_id' => $deptId,
                    'total_time'  => (int) ($data['exam_duration'] ?? 1440),
                    'password'    => $data['exam_password'] ?? null,
                    'is_active'   => ($data['status'] ?? 1) == 1,
                    'created_by'  => $adminId,
                    'created_at'  => $this->parseDate($data['created_at']),
                    'updated_at'  => $this->parseDate($data['updated_at']),
                ];

                if (count($batch) >= $batchSize) {
                    \Illuminate\Support\Facades\DB::table('exams')->upsert($batch, ['id'], ['exam_title', 'description', 'category_id', 'department_id', 'total_time', 'password', 'is_active', 'updated_at']);
                    $total += count($batch);
                    $batch  = [];
                }
            },
        ]);

        // Flush remaining
        if (!empty($batch)) {
            \Illuminate\Support\Facades\DB::table('exams')->insertOrIgnore($batch);
            $total += count($batch);
        }

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info("Exams migrated successfully! Total inserted: {$total}");
        $this->command->info("Exams in DB: " . Exam::count());
    }

    private function deriveCategorySlug($legacyType)
    {
        $type = strtolower($this->cleanFieldValue($legacyType));

        if (str_contains($type, 'quiz'))                         return 'quiz';
        if (str_contains($type, 'gat'))                          return 'gat';
        if (str_contains($type, 'exit'))                         return 'exit-exam';
        if (str_contains($type, 'coc'))                          return 'coc';
        if (str_contains($type, 'job'))                          return 'job-exam';
        if (str_contains($type, 'grade 12') || str_contains($type, 'grade12')) {
            return str_contains($type, 'social') ? 'grade-12-social' : 'grade-12-natural';
        }
        if (str_contains($type, 'grade 8')  || str_contains($type, 'grade8'))  return 'grade-8';
        if (str_contains($type, 'grade 6')  || str_contains($type, 'grade6'))  return 'grade-6';
        if (str_contains($type, 'real'))                         return 'real-exam';

        return 'real-exam'; // Default fallback
    }
}
