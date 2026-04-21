<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;

class CollegeSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $this->parseSqlStream('colleges.sql', [
            'colleges' => function ($data) {
                College::updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $data['name'],
                        'abbreviation' => $data['abrevation'] ?? null,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            }
        ]);

        // Add a fallback college for orphan departments
        College::updateOrCreate(
            ['id' => 999],
            ['name' => 'Miscellaneous / Other', 'abbreviation' => 'MISC']
        );

        $this->command->info('Colleges seeded successfully!');
    }
}
