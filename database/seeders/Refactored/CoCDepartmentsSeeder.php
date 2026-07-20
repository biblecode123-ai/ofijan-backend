<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoCDepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $cocCollegeId = 6;

        $data = [
            ['id' => 84,  'name' => 'Accounting and Finance',                              'abbreviation' => 'ACC',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 85,  'name' => 'Cooperative Accounting and Auditing',                 'abbreviation' => 'CAA',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 86,  'name' => 'Cooperative Business Management',                     'abbreviation' => 'CBM',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 87,  'name' => 'Human Resource Management',                           'abbreviation' => 'HRM',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 88,  'name' => 'Marketing and Supply Management',                     'abbreviation' => 'MSM',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 132, 'name' => 'Purchasing and Supply Management',                    'abbreviation' => 'PSM',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 133, 'name' => 'Business Management',                                 'abbreviation' => 'BM',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 91,  'name' => 'Nursing',                                             'abbreviation' => 'NURS',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 92,  'name' => 'Pharmacy',                                            'abbreviation' => 'PHARM', 'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 93,  'name' => 'Medical Laboratory Technology',                       'abbreviation' => 'MLT',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 94,  'name' => 'Medical Radiography',                                 'abbreviation' => 'MRAD',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 95,  'name' => 'Emergency Medical Technician',                        'abbreviation' => 'EMED',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 96,  'name' => 'Environmental Health',                                'abbreviation' => 'ENVH',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 97,  'name' => 'Midwifery',                                           'abbreviation' => 'MID',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 98,  'name' => 'Anesthetic Nursing',                                  'abbreviation' => 'ANES',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 99,  'name' => 'Horticulture',                                        'abbreviation' => 'HORT',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 100, 'name' => 'Crop Production',                                     'abbreviation' => 'CP',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 101, 'name' => 'Animal Production',                                   'abbreviation' => 'AP',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 102, 'name' => 'Animal Health',                                       'abbreviation' => 'AH',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 103, 'name' => 'Natural Resource Conservation and Development',        'abbreviation' => 'NRCD',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 104, 'name' => 'Irrigation and Drainage',                             'abbreviation' => 'IRR',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 105, 'name' => 'Auto Mechanics',                                      'abbreviation' => 'AM',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 106, 'name' => 'Auto Electrical and Electronics',                     'abbreviation' => 'AEE',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 107, 'name' => 'Agricultural Machinery and Equipment Mechanics',      'abbreviation' => 'AMEM',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 108, 'name' => 'Building Electrical Installation',                    'abbreviation' => 'BEI',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 109, 'name' => 'Building Construction Technology',                    'abbreviation' => 'BCT',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 110, 'name' => 'Structural Construction Works',                       'abbreviation' => 'SCW',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 112, 'name' => 'Finishing Construction Works',                        'abbreviation' => 'FCW',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 113, 'name' => 'Electrical/Electronics Equipment Servicing',          'abbreviation' => 'EES',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 114, 'name' => 'Industrial Electrical/Electronic Control Technology','abbreviation' => 'IEECT', 'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 115, 'name' => 'Garment Technology',                                  'abbreviation' => 'GT',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 116, 'name' => 'Fashion Design',                                      'abbreviation' => 'FD',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 117, 'name' => 'Furniture Making',                                    'abbreviation' => 'FM',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 118, 'name' => 'Surveying',                                           'abbreviation' => 'SURV',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 119, 'name' => 'Information and Communication Technology',            'abbreviation' => 'ICT',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 120, 'name' => 'Database Administration',                             'abbreviation' => 'DB',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 121, 'name' => 'Networking and System Administration',                'abbreviation' => 'NS',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 122, 'name' => 'Software Development',                                'abbreviation' => 'SWD',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 123, 'name' => 'Web Development',                                     'abbreviation' => 'WD',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 124, 'name' => 'Hotel and Tourism Management',                        'abbreviation' => 'HTM',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 125, 'name' => 'Culinary Arts',                                       'abbreviation' => 'CA',    'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 126, 'name' => 'Food and Beverage Service',                           'abbreviation' => 'FBS',   'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 127, 'name' => 'Marketing and Sales Management',                      'abbreviation' => 'MSAM',  'college_id' => $cocCollegeId, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ];

        DB::table('departments')->insertOrIgnore($data);
        $this->command->info("Seeded " . count($data) . " COC departments.");
    }
}
