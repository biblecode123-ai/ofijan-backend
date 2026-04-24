<?php

namespace Database\Seeders;

use App\Models\Department;

class DepartmentSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $collegeIds = \App\Models\College::pluck('id')->toArray();

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'departments' => function ($data) use ($collegeIds) {
                // Ensure name is clean (title in legacy = name in new)
                $name = $data['title'] ?? null;
                if (! $name || $name === '.') {
                    return;
                }

                $collegeId = $data['college_id'] ?? null;
                if (empty($collegeId) || ! in_array($collegeId, $collegeIds)) {
                    $collegeId = 999; // Fallback to Miscellaneous
                }

                Department::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $name,
                        'college_id' => $collegeId,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                        'deleted_at' => $this->parseDate($data['deleted_at']),
                    ]
                );
            },
        ]);

        // Fallback departments if none seeded from SQL
        if (Department::count() <= 0) {
            $fallbacks = [
                ['id' => 1, 'name' => 'Nursing', 'college_id' => 1],
                ['id' => 2, 'name' => 'Public Health', 'college_id' => 1],
                ['id' => 3, 'name' => 'Computer Science', 'college_id' => 2],
                ['id' => 4, 'name' => 'Biology', 'college_id' => 2],
                ['id' => 5, 'name' => 'Accounting and Finance', 'college_id' => 3],
                ['id' => 6, 'name' => 'Economics', 'college_id' => 3],
                ['id' => 7, 'name' => 'Law', 'college_id' => 4],
                ['id' => 8, 'name' => 'Sociology', 'college_id' => 4],
                ['id' => 9, 'name' => 'Civil Engineering', 'college_id' => 5],
                ['id' => 10, 'name' => 'Electrical Engineering', 'college_id' => 5],
            ];

            foreach ($fallbacks as $fb) {
                Department::withTrashed()->updateOrCreate(['id' => $fb['id']], $fb);
            }
        }

        $this->command->info('Departments seeded successfully!');
    }
}
