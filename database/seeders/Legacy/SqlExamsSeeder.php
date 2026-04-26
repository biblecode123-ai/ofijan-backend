<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Exam;

class SqlExamsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'exams' => function (array $data) {
                Exam::withoutEvents(function () use ($data) {
                    Exam::updateOrCreate(
                        ['id' => $data['id']],
                        [
                            'exam_title' => $data['exam_name'] ?? 'Unnamed Exam',
                            'description' => $data['description'] ?? null,
                            'category_id' => 1, // Defaulting to Exit Exam category
                            'department_id' => empty($data['department_id']) ? 1 : $data['department_id'],
                            'created_by' => empty($data['teacher_id']) ? 1 : $data['teacher_id'],
                            'password' => $data['exam_password'] ?? null,
                            'total_time' => (int) ($data['exam_duration'] ?? 1440),
                            'is_active' => (bool) ($data['status'] ?? true),
                            'is_premium' => true,
                            'created_at' => $data['created_at'] ?? now(),
                            'updated_at' => $data['updated_at'] ?? now(),
                            'deleted_at' => $data['deleted_at'] ?? null,
                        ]
                    );
                });
            },
        ]);

        $this->command->info('Exams migrated successfully!');
    }
}
