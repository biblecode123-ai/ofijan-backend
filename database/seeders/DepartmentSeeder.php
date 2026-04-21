<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $collegeIds = \App\Models\College::pluck('id')->toArray();

        $this->parseSqlStream('departments.sql', [
            'departments' => function ($data) use ($collegeIds) {
                // Ensure name is clean (title in legacy = name in new)
                $name = $data['title'] ?? null;
                if (!$name || $name === '.') return;

                $collegeId = $data['college_id'] ?? null;
                if (empty($collegeId) || !in_array($collegeId, $collegeIds)) {
                    $collegeId = 999; // Fallback to Miscellaneous
                }

                Department::updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $name,
                        'college_id' => $collegeId,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                        'deleted_at' => $this->parseDate($data['deleted_at']),
                    ]
                );
            }
        ]);

        $this->command->info('Departments seeded successfully!');
    }
}
