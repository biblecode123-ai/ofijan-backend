<?php

namespace Database\Seeders\Academic;

use Database\Seeders\Base\LegacyBaseSeeder;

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

        // Departments from departments.sql
        $sqlDepartments = [
            ['id' => 1, 'name' => 'Computer science', 'college_id' => 1],
            ['id' => 3, 'name' => 'Mathematics', 'college_id' => 4],
            ['id' => 4, 'name' => 'Information Science', 'college_id' => 1],
            ['id' => 5, 'name' => 'Sport Science ', 'college_id' => 4],
            ['id' => 6, 'name' => 'Management', 'college_id' => 7],
            ['id' => 7, 'name' => 'Information Systems', 'college_id' => 1],
            ['id' => 8, 'name' => 'History', 'college_id' => 5],
            ['id' => 9, 'name' => 'Marketing Managment', 'college_id' => 10],
            ['id' => 10, 'name' => 'Economics', 'college_id' => 10],
            ['id' => 11, 'name' => 'Civil Engineering', 'college_id' => 2],
            ['id' => 12, 'name' => 'Mechanical Egineering', 'college_id' => 2],
            ['id' => 13, 'name' => 'Water Resource ad Irrigation Engineering', 'college_id' => 2],
            ['id' => 14, 'name' => 'Surveying Engineering', 'college_id' => 2],
            ['id' => 15, 'name' => 'Construction Technology and Management', 'college_id' => 2],
            ['id' => 16, 'name' => 'Engineering Drawing and Design', 'college_id' => 2],
            ['id' => 17, 'name' => 'Statistics', 'college_id' => 4],
            ['id' => 18, 'name' => 'Physics', 'college_id' => 4],
            ['id' => 19, 'name' => 'Chemistry', 'college_id' => 4],
            ['id' => 20, 'name' => 'Biology', 'college_id' => 4],
            ['id' => 21, 'name' => 'Environmental Science', 'college_id' => 5],
            ['id' => 22, 'name' => 'Agricultural Economics', 'college_id' => 3],
            ['id' => 23, 'name' => 'Forestry', 'college_id' => 3],
            ['id' => 24, 'name' => 'Plant Science', 'college_id' => 3],
            ['id' => 25, 'name' => 'Biodiversity Conservation and Ecotourism', 'college_id' => 3],
            ['id' => 26, 'name' => 'Natural Resource Management', 'college_id' => 3],
            ['id' => 27, 'name' => 'Rural Development and Agricultural Extension', 'college_id' => 3],
            ['id' => 28, 'name' => 'Animal and Range Science', 'college_id' => 3],
            ['id' => 29, 'name' => 'Medicine', 'college_id' => 9],
            ['id' => 30, 'name' => 'Pharmacy', 'college_id' => 9],
            ['id' => 31, 'name' => 'Nursing', 'college_id' => 11],
            ['id' => 32, 'name' => 'Midwifery', 'college_id' => 11],
            ['id' => 33, 'name' => 'Public Health', 'college_id' => 11],
            ['id' => 34, 'name' => 'Afaan Oromo and Literature', 'college_id' => 5],
            ['id' => 35, 'name' => 'Amharic Language and Literature', 'college_id' => 5],
            ['id' => 36, 'name' => 'Civics and Ethical Education', 'college_id' => 7],
            ['id' => 37, 'name' => 'English Language and Literature ', 'college_id' => 5],
            ['id' => 38, 'name' => 'Sociology', 'college_id' => 7],
            ['id' => 39, 'name' => 'Geography and Environmental Study', 'college_id' => 5],
            ['id' => 40, 'name' => 'History and Heritage Management', 'college_id' => 5],
            ['id' => 41, 'name' => 'Journalism and Communication', 'college_id' => 1],
            ['id' => 42, 'name' => 'Law', 'college_id' => 8],
            ['id' => 43, 'name' => 'Adult Education and Community Development', 'college_id' => 5],
            ['id' => 44, 'name' => 'Educational Planning and Manegment ', 'college_id' => 7],
            ['id' => 45, 'name' => 'Psychology', 'college_id' => 7],
            ['id' => 46, 'name' => 'Medical Laboratory', 'college_id' => 11],
            ['id' => 47, 'name' => 'Gynecology ', 'college_id' => 11],
            ['id' => 49, 'name' => 'Tourism Managment', 'college_id' => 10],
            ['id' => 50, 'name' => 'Accounting', 'college_id' => 10],
            ['id' => 51, 'name' => 'Electrical and Computer Engineering', 'college_id' => 2],
        ];

        foreach ($sqlDepartments as $dept) {
            Department::withTrashed()->updateOrCreate(
                ['id' => $dept['id']],
                [
                    'name' => $dept['name'],
                    'college_id' => $dept['college_id'],
                ]
            );
        }

        $this->command->info('Departments seeded successfully!');
    }
}
