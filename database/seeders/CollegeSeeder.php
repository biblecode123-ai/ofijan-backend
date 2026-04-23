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

        // Fallback standard colleges if none seeded from SQL
        if (College::count() <= 1) { // 1 because of the catch-all below
            $fallbacks = [
                ['id' => 1, 'name' => 'College of Health Sciences', 'abbreviation' => 'CHS'],
                ['id' => 2, 'name' => 'College of Natural and Computational Sciences', 'abbreviation' => 'CNCS'],
                ['id' => 3, 'name' => 'College of Business and Economics', 'abbreviation' => 'CBE'],
                ['id' => 4, 'name' => 'College of Social Sciences and Humanities', 'abbreviation' => 'CSSH'],
                ['id' => 5, 'name' => 'College of Engineering ', 'abbreviation' => 'CE'],
                ['id' => 6, 'name' => 'College of computing', 'abbreviation' => 'coc'],
                ['id' => 7, 'name' => 'school of law', 'abbreviation' => 'schl'],
                ['id' => 8, 'name' => 'College of Agriculture', 'abbreviation' => 'cagr'],
                ['id' => 9, 'name' => 'College of eductaion an behaviorial studies', 'abbreviation' => 'edu'],
                ['id' => 10, 'name' => 'Grade12 social science stream', 'abbreviation' => 'sss'],
                ['id' => 11, 'name' => 'Grade12 Natural science stream', 'abbreviation' => 'sss'],

                ['id' => 12, 'name' => 'coc', 'abbreviation' => 'coc'],
                ['id' => 13, 'name' => 'job', 'abbreviation' => 'job'],
                ['id' => 14, 'name' => 'Gat', 'abbreviation' => 'gat'],
                ['id' => 15, 'name' => 'Grade6', 'abbreviation' => 'g6'],
                ['id' => 16, 'name' => 'Grade8', 'abbreviation' => 'g8'],







            ];

            foreach ($fallbacks as $fb) {
                College::updateOrCreate(['id' => $fb['id']], $fb);
            }
        }

        // Add a fallback college for orphan departments
        College::updateOrCreate(
            ['id' => 999],
            ['name' => 'Miscellaneous / Other', 'abbreviation' => 'MISC']
        );

        $this->command->info('Colleges seeded successfully!');
    }
}
