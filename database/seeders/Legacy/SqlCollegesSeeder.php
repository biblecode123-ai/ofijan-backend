<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\College;

class SqlCollegesSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'colleges' => function (array $data) {
                College::updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $data['name'],
                        'abbreviation' => $data['abrevation'] ?? 'N/A', // Mapping 'abrevation' to 'abbreviation'
                        'created_at' => $data['created_at'] ?? now(),
                        'updated_at' => $data['updated_at'] ?? now(),
                        'deleted_at' => $data['deleted_at'] ?? null,
                    ]
                );
            }
        ]);

        $this->command->info("Colleges migrated successfully!");
    }
}
