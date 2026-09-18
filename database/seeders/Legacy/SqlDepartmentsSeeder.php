<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Department;

class SqlDepartmentsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'departments' => function (array $data) {
                Department::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $data['title'],
                        'college_id' => empty($data['college_id']) ? 1 : $data['college_id'],
                        'created_at' => empty($data['created_at']) ? now() : $data['created_at'],
                        'updated_at' => $data['updated_at'] ?? now(),
                        'deleted_at' => $data['deleted_at'] ?? null,
                    ]
                );
            }
        ]);

        $this->command->info("Departments migrated successfully!");
    }
}
