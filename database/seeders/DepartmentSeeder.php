<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\College;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $colleges = College::all()->keyBy('id');

        $departments = [
            // College of Computing (ID: 1)
            ['name' => 'Computer Science', 'abbreviation' => 'CS', 'college_id' => 1],
            ['name' => 'Information Systems', 'abbreviation' => 'IS', 'college_id' => 1],
            ['name' => 'Software Engineering', 'abbreviation' => 'SE', 'college_id' => 1],
            ['name' => 'Data Science', 'abbreviation' => 'DS', 'college_id' => 1],
            ['name' => 'Network Engineering', 'abbreviation' => 'NE', 'college_id' => 1],

            // College of Engineering (ID: 2)
            ['name' => 'Civil Engineering', 'abbreviation' => 'CE', 'college_id' => 2],
            ['name' => 'Electrical Engineering', 'abbreviation' => 'EE', 'college_id' => 2],
            ['name' => 'Mechanical Engineering', 'abbreviation' => 'ME', 'college_id' => 2],
            ['name' => 'Chemical Engineering', 'abbreviation' => 'ChE', 'college_id' => 2],

            // College of Agriculture and Natural Science (ID: 3)
            ['name' => 'Agricultural Economics', 'abbreviation' => 'AgE', 'college_id' => 3],
            ['name' => 'Animal Science', 'abbreviation' => 'AS', 'college_id' => 3],
            ['name' => 'Plant Science', 'abbreviation' => 'PS', 'college_id' => 3],
            ['name' => 'Natural Resources', 'abbreviation' => 'NR', 'college_id' => 3],

            // College of Natural Science and Computational (ID: 4)
            ['name' => 'Mathematics', 'abbreviation' => 'MATH', 'college_id' => 4],
            ['name' => 'Physics', 'abbreviation' => 'PHYS', 'college_id' => 4],
            ['name' => 'Chemistry', 'abbreviation' => 'CHEM', 'college_id' => 4],
            ['name' => 'Biology', 'abbreviation' => 'BIOL', 'college_id' => 4],

            // College of Social Science and Humanities (ID: 5)
            ['name' => 'Sociology', 'abbreviation' => 'SOC', 'college_id' => 5],
            ['name' => 'Psychology', 'abbreviation' => 'PSY', 'college_id' => 5],
            ['name' => 'Political Science', 'abbreviation' => 'POL', 'college_id' => 5],
            ['name' => 'History', 'abbreviation' => 'HIST', 'college_id' => 5],

            // COC (ID: 6)
            ['name' => 'Computer Science', 'abbreviation' => 'CS', 'college_id' => 6],
            ['name' => 'Information Technology', 'abbreviation' => 'IT', 'college_id' => 6],

            // College of Education and Behavioral Studies (ID: 7)
            ['name' => 'Educational Psychology', 'abbreviation' => 'EDP', 'college_id' => 7],
            ['name' => 'Curriculum Studies', 'abbreviation' => 'CUR', 'college_id' => 7],
            ['name' => 'Special Education', 'abbreviation' => 'SPED', 'college_id' => 7],

            // School of Law (ID: 8)
            ['name' => 'Law', 'abbreviation' => 'LAW', 'college_id' => 8],
            ['name' => 'Criminal Justice', 'abbreviation' => 'CRJ', 'college_id' => 8],

            // College of Medicine (ID: 9)
            ['name' => 'Medicine', 'abbreviation' => 'MED', 'college_id' => 9],
            ['name' => 'Surgery', 'abbreviation' => 'SURG', 'college_id' => 9],
            ['name' => 'Public Health', 'abbreviation' => 'PH', 'college_id' => 9],

            // College of Business and Economics (ID: 10)
            ['name' => 'Accounting', 'abbreviation' => 'ACC', 'college_id' => 10],
            ['name' => 'Finance', 'abbreviation' => 'FIN', 'college_id' => 10],
            ['name' => 'Management', 'abbreviation' => 'MGT', 'college_id' => 10],
            ['name' => 'Economics', 'abbreviation' => 'ECO', 'college_id' => 10],

            // College of Health Science (ID: 11)
            ['name' => 'Nursing', 'abbreviation' => 'NURS', 'college_id' => 11],
            ['name' => 'Pharmacy', 'abbreviation' => 'PHARM', 'college_id' => 11],
            ['name' => 'Public Health', 'abbreviation' => 'PH', 'college_id' => 11],

            // MWU (ID: 12)
            ['name' => 'General Studies', 'abbreviation' => 'GS', 'college_id' => 12],

            // Job (ID: 13)
            ['name' => 'Vocational Training', 'abbreviation' => 'VT', 'college_id' => 13],

            // GAT (ID: 14)
            ['name' => 'General Aptitude Test', 'abbreviation' => 'GAT', 'college_id' => 14],

            // Freshman (ID: 19)
            ['name' => 'Freshman Program', 'abbreviation' => 'FR', 'college_id' => 19],

            // General Education / High School (ID: 111)
            ['name' => 'High School', 'abbreviation' => 'HS', 'college_id' => 111],
            ['name' => 'General Education', 'abbreviation' => 'GE', 'college_id' => 111],
        ];

        foreach ($departments as $dept) {
            // Only create if college exists
            if (isset($colleges[$dept['college_id']])) {
                Department::firstOrCreate(
                    ['name' => $dept['name'], 'college_id' => $dept['college_id']],
                    [
                        'abbreviation' => $dept['abbreviation'],
                        'college_id' => $dept['college_id'],
                    ]
                );
                $this->command->info("Created department: {$dept['name']}");
            }
        }

        $this->command->info('Department seeding completed.');
    }
}
