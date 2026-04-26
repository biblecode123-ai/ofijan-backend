<?php

namespace Database\Seeders\Academic;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\College;

class CollegeSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $this->parseSqlStream('ofijancom_meeas.sql', [
            'colleges' => function ($data) {
                College::withTrashed()->updateOrCreate(
                    ['id' => $data['id']],
                    [
                        'name' => $data['name'],
                        'abbreviation' => $data['abrevation'] ?? null,
                        'created_at' => $this->parseDate($data['created_at']),
                        'updated_at' => $this->parseDate($data['updated_at']),
                    ]
                );
            },
        ]);

        // Colleges from colleges.sql
        $sqlColleges = [
            ['id' => 1, 'name' => 'College of Computing', 'abbreviation' => 'COMP'],
            ['id' => 2, 'name' => 'College of Engineering', 'abbreviation' => 'ENG'],
            ['id' => 3, 'name' => 'College of Agriculture and Natural Science', 'abbreviation' => 'AGRI'],
            ['id' => 4, 'name' => 'College of Natural Science and Computational', 'abbreviation' => 'APSc'],
            ['id' => 5, 'name' => 'College of Social Science and Humanities', 'abbreviation' => 'SScH'],
            ['id' => 7, 'name' => 'College of Education and Behavioral Studies', 'abbreviation' => 'EBS'],
            ['id' => 8, 'name' => 'School of Law', 'abbreviation' => 'Law'],
            ['id' => 9, 'name' => 'College of Medicine', 'abbreviation' => 'MED'],
            ['id' => 10, 'name' => 'College of Business and Economics', 'abbreviation' => 'FBE'],
            ['id' => 11, 'name' => 'College of Health Science', 'abbreviation' => 'HSc'],
            ['id' => 12, 'name' => 'MWU', 'abbreviation' => 'MWU'],
        ];

        foreach ($sqlColleges as $college) {
            College::withTrashed()->updateOrCreate(
                ['id' => $college['id']],
                [
                    'name' => $college['name'],
                    'abbreviation' => $college['abbreviation'],
                ]
            );
        }

        // Keep existing fallbacks that don't conflict with SQL data
        $fallbacks = [
            ['id' => 13, 'name' => 'job', 'abbreviation' => 'job'],
            ['id' => 14, 'name' => 'Gat', 'abbreviation' => 'gat'],
            ['id' => 15, 'name' => 'Grade6', 'abbreviation' => 'g6'],
            ['id' => 16, 'name' => 'Grade8', 'abbreviation' => 'g8'],
        ];

        foreach ($fallbacks as $fb) {
            College::withTrashed()->updateOrCreate(['id' => $fb['id']], $fb);
        }

        // Add a fallback college for orphan departments
        College::withTrashed()->updateOrCreate(
            ['id' => 999],
            ['name' => 'Miscellaneous / Other', 'abbreviation' => 'MISC']
        );

        $this->command->info('Colleges seeded successfully!');
    }
}
