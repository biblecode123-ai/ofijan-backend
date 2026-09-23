<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Creates all exam categories, restores all departments, and aligns
 * exam_category_id on every department according to these rules:
 *
 *  • Freshman Natural dept  → Freshman Exam category
 *  • Freshman Social dept   → Freshman Exam category
 *  • Grade 12 Natural dept  → Grade 12-natural category
 *  • Grade 12 Social dept   → Grade 12-social category
 *  • Grade 8 dept           → Grade 8 category
 *  • Grade 6 dept           → Grade 6 category
 *  • Job dept               → Job Exam category
 *  • GAT dept               → GAT category
 *  • All CoC college depts  → COC category
 *  • Everything else        → Exit Exam category
 */
class ExamCategoryDepartmentAlignmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // ── 1. Exam Categories ──────────────────────────────────────
        $categories = [
            ['id' => 1,  'name' => 'Grade 6',          'slug' => 'grade-6',          'description' => 'Grade 6 examinations'],
            ['id' => 2,  'name' => 'Grade 8',          'slug' => 'grade-8',          'description' => 'Grade 8 examinations'],
            ['id' => 3,  'name' => 'Grade 12-natural',  'slug' => 'grade-12-natural',  'description' => 'Grade 12 Natural Science'],
            ['id' => 4,  'name' => 'COC',              'slug' => 'coc',              'description' => 'College of Cooperatives'],
            ['id' => 5,  'name' => 'Exit Exam',        'slug' => 'exit-exam',        'description' => 'University exit examinations'],
            ['id' => 6,  'name' => 'Job Exam',         'slug' => 'job-exam',         'description' => 'Job placement exams'],
            ['id' => 7,  'name' => 'GAT',              'slug' => 'gat',              'description' => 'Graduate Admission Test'],
            ['id' => 8,  'name' => 'Real Exam',        'slug' => 'real-exam',        'description' => 'Real/proctored exams'],
            ['id' => 9,  'name' => 'Quiz',             'slug' => 'quiz',             'description' => 'Quiz competitions'],
            ['id' => 10, 'name' => 'Grade 12-social',   'slug' => 'grade-12-social',   'description' => 'Grade 12 Social Science'],
            ['id' => 11, 'name' => 'Freshman Exam',    'slug' => 'freshman-exam',    'description' => 'Freshman course examinations'],
        ];

        foreach ($categories as $cat) {
            DB::table('exam_categories')->updateOrInsert(
                ['id' => $cat['id']],
                array_merge($cat, [
                    'status'          => 'active',
                    'is_active'       => 1,
                    'time_limit_minutes' => null,
                    'has_countdown'   => 0,
                    'countdown_type'  => null,
                    'is_real_exam'    => 0,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ])
            );
        }
        $this->command->info('Exam categories ensured (11 categories).');

        // Resolve IDs by slug (safe even if auto-increment shifted)
        $catId = fn(string $slug) => DB::table('exam_categories')->where('slug', $slug)->value('id');

        // ── 2. Colleges ─────────────────────────────────────────────
        // CoC college (College of Cooperatives — NOT College of Computing)
        DB::table('colleges')->updateOrInsert(
            ['id' => 6],
            ['name' => 'College of Cooperatives', 'created_at' => now(), 'updated_at' => now()]
        );
        $this->command->info('CoC college ensured (id: 6).');

        // ── 3. Departments ──────────────────────────────────────────
        $exitExamId   = $catId('exit-exam');
        $cocId        = $catId('coc');
        $freshmanId   = $catId('freshman-exam');
        $g12NatId     = $catId('grade-12-natural');
        $g12SocId     = $catId('grade-12-social');
        $g8Id         = $catId('grade-8');
        $g6Id         = $catId('grade-6');
        $jobId        = $catId('job-exam');
        $gatId        = $catId('gat');

        $departments = [
            // ── Freshman ──
            ['id' => 89,  'name' => 'Freshman - Natural',                    'college_id' => 19, 'exam_category_id' => $freshmanId],
            ['id' => 90,  'name' => 'Freshman - Social',                     'college_id' => 19, 'exam_category_id' => $freshmanId],

            // ── Grade 12 ──
            ['id' => 53,  'name' => 'Grade 12 - Natural Science',            'college_id' => 19, 'exam_category_id' => $g12NatId],
            ['id' => 54,  'name' => 'Grade 12 - Social Science',             'college_id' => 19, 'exam_category_id' => $g12SocId],

            // ── Grade 8 ──
            ['id' => 55,  'name' => 'Grade 8',                               'college_id' => 19, 'exam_category_id' => $g8Id],

            // ── Grade 6 ──
            ['id' => 56,  'name' => 'Grade 6',                               'college_id' => 19, 'exam_category_id' => $g6Id],

            // ── Job ──
            ['id' => 138, 'name' => 'Job',                                   'college_id' => 13, 'exam_category_id' => $jobId],

            // ── GAT ──
            ['id' => 57,  'name' => 'GAT',                                   'college_id' => 14, 'exam_category_id' => $gatId],

            // ── Regular university departments → Exit Exam ──
            ['id' => 1,   'name' => 'Computer Science',                      'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 2,   'name' => 'Civil Engineering',                     'college_id' => 2,  'exam_category_id' => $exitExamId],
            ['id' => 4,   'name' => 'Information Science',                   'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 5,   'name' => 'Sport Science',                         'college_id' => 3,  'exam_category_id' => $exitExamId],
            ['id' => 6,   'name' => 'Management',                            'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 7,   'name' => 'Information Systems',                   'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 8,   'name' => 'History',                               'college_id' => 5,  'exam_category_id' => $exitExamId],
            ['id' => 9,   'name' => 'Marketing Management',                  'college_id' => 9,  'exam_category_id' => $exitExamId],
            ['id' => 10,  'name' => 'Economics',                             'college_id' => 9,  'exam_category_id' => $exitExamId],
            ['id' => 12,  'name' => 'Mechanical Engineering',                'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 13,  'name' => 'Water Resource and Irrigation Engineering', 'college_id' => 1, 'exam_category_id' => $exitExamId],
            ['id' => 14,  'name' => 'Surveying Engineering',                 'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 15,  'name' => 'Construction Technology and Management','college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 16,  'name' => 'Engineering Drawing and Design',        'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 17,  'name' => 'Statistics',                            'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 18,  'name' => 'Physics',                               'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 19,  'name' => 'Chemistry',                             'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 20,  'name' => 'Biology',                               'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 21,  'name' => 'Environmental Science',                 'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 22,  'name' => 'Agricultural Economics',                'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 23,  'name' => 'Forestry',                              'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 24,  'name' => 'Plant Science',                         'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 25,  'name' => 'Biodiversity Conservation and Ecotourism', 'college_id' => 1, 'exam_category_id' => $exitExamId],
            ['id' => 26,  'name' => 'Natural Resource Management',           'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 27,  'name' => 'Rural Development and Agricultural Extension', 'college_id' => 1, 'exam_category_id' => $exitExamId],
            ['id' => 28,  'name' => 'Animal and Range Science',             'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 29,  'name' => 'Medicine',                              'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 30,  'name' => 'Pharmacy',                              'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 31,  'name' => 'Nursing',                               'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 32,  'name' => 'Midwifery',                             'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 33,  'name' => 'Public Health Officer',                 'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 34,  'name' => 'Afaan Oromo and Literature',            'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 35,  'name' => 'Amharic Language and Literature',       'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 37,  'name' => 'English Language and Literature',       'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 38,  'name' => 'Sociology',                             'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 39,  'name' => 'Geography and Environmental Study',    'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 40,  'name' => 'History and Heritage Management',       'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 41,  'name' => 'Journalism and Communication',          'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 43,  'name' => 'Adult Education and Community Development', 'college_id' => 1, 'exam_category_id' => $exitExamId],
            ['id' => 44,  'name' => 'Educational Planning and Management',   'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 45,  'name' => 'Psychology',                            'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 46,  'name' => 'Medical Laboratory',                    'college_id' => 11, 'exam_category_id' => $exitExamId],
            ['id' => 47,  'name' => 'Gynecology',                            'college_id' => 11, 'exam_category_id' => $exitExamId],
            ['id' => 48,  'name' => 'English',                               'college_id' => 13, 'exam_category_id' => $exitExamId],
            ['id' => 49,  'name' => 'Tourism Management',                    'college_id' => 9,  'exam_category_id' => $exitExamId],
            ['id' => 50,  'name' => 'Accounting',                            'college_id' => 9,  'exam_category_id' => $exitExamId],
            ['id' => 51,  'name' => 'Electrical and Computer Engineering',   'college_id' => 2,  'exam_category_id' => $exitExamId],
            ['id' => 52,  'name' => 'Civics and Ethical Studies',            'college_id' => 5,  'exam_category_id' => $exitExamId],
            ['id' => 58,  'name' => 'Developmental Economics',               'college_id' => 1,  'exam_category_id' => $exitExamId],
            ['id' => 59,  'name' => 'Chemical Engineering',                  'college_id' => null,'exam_category_id' => $exitExamId],
            ['id' => 71,  'name' => 'GIS (Geographic Information Systems)',  'college_id' => 1,  'exam_category_id' => $exitExamId],
        ];

        foreach ($departments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['id' => $dept['id']],
                array_merge($dept, [
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ])
            );
        }
        $this->command->info('Departments ensured (' . count($departments) . ' departments).');

        // ── 4. CoC College Departments → COC category ───────────────
        $cocDepts = [
            ['id' => 84,  'name' => 'Accounting and Finance',                           'abbreviation' => 'ACC'],
            ['id' => 85,  'name' => 'Cooperative Accounting and Auditing',              'abbreviation' => 'CAA'],
            ['id' => 86,  'name' => 'Cooperative Business Management',                  'abbreviation' => 'CBM'],
            ['id' => 87,  'name' => 'Human Resource Management',                        'abbreviation' => 'HRM'],
            ['id' => 88,  'name' => 'Marketing and Supply Management',                  'abbreviation' => 'MSM'],
            ['id' => 132, 'name' => 'Purchasing and Supply Management',                 'abbreviation' => 'PSM'],
            ['id' => 133, 'name' => 'Business Management',                              'abbreviation' => 'BM'],
            ['id' => 91,  'name' => 'Nursing (CoC)',                                    'abbreviation' => 'NURS'],
            ['id' => 92,  'name' => 'Pharmacy (CoC)',                                   'abbreviation' => 'PHARM'],
            ['id' => 93,  'name' => 'Medical Laboratory Technology',                    'abbreviation' => 'MLT'],
            ['id' => 94,  'name' => 'Medical Radiography',                              'abbreviation' => 'MRAD'],
            ['id' => 95,  'name' => 'Emergency Medical Technician',                     'abbreviation' => 'EMED'],
            ['id' => 96,  'name' => 'Environmental Health (CoC)',                       'abbreviation' => 'ENVH'],
            ['id' => 97,  'name' => 'Midwifery (CoC)',                                  'abbreviation' => 'MID'],
            ['id' => 98,  'name' => 'Anesthetic Nursing',                               'abbreviation' => 'ANES'],
            ['id' => 99,  'name' => 'Horticulture',                                     'abbreviation' => 'HORT'],
            ['id' => 100, 'name' => 'Crop Production',                                  'abbreviation' => 'CP'],
            ['id' => 101, 'name' => 'Animal Production',                                'abbreviation' => 'AP'],
            ['id' => 102, 'name' => 'Animal Health',                                    'abbreviation' => 'AH'],
            ['id' => 103, 'name' => 'Natural Resource Conservation and Development',     'abbreviation' => 'NRCD'],
            ['id' => 104, 'name' => 'Irrigation and Drainage',                          'abbreviation' => 'IRR'],
            ['id' => 105, 'name' => 'Auto Mechanics',                                   'abbreviation' => 'AM'],
            ['id' => 106, 'name' => 'Auto Electrical and Electronics',                  'abbreviation' => 'AEE'],
            ['id' => 107, 'name' => 'Agricultural Machinery and Equipment Mechanics',   'abbreviation' => 'AMEM'],
            ['id' => 108, 'name' => 'Building Electrical Installation',                 'abbreviation' => 'BEI'],
            ['id' => 109, 'name' => 'Building Construction Technology',                 'abbreviation' => 'BCT'],
            ['id' => 110, 'name' => 'Structural Construction Works',                    'abbreviation' => 'SCW'],
            ['id' => 112, 'name' => 'Finishing Construction Works',                     'abbreviation' => 'FCW'],
            ['id' => 113, 'name' => 'Electrical/Electronics Equipment Servicing',       'abbreviation' => 'EES'],
            ['id' => 114, 'name' => 'Industrial Electrical/Electronic Control Technology', 'abbreviation' => 'IEECT'],
            ['id' => 115, 'name' => 'Garment Technology',                               'abbreviation' => 'GT'],
            ['id' => 116, 'name' => 'Fashion Design',                                   'abbreviation' => 'FD'],
            ['id' => 117, 'name' => 'Furniture Making',                                 'abbreviation' => 'FM'],
            ['id' => 118, 'name' => 'Surveying (CoC)',                                  'abbreviation' => 'SURV'],
            ['id' => 119, 'name' => 'Information and Communication Technology',         'abbreviation' => 'ICT'],
            ['id' => 120, 'name' => 'Database Administration',                          'abbreviation' => 'DB'],
            ['id' => 121, 'name' => 'Networking and System Administration',             'abbreviation' => 'NS'],
            ['id' => 122, 'name' => 'Software Development',                             'abbreviation' => 'SWD'],
            ['id' => 123, 'name' => 'Web Development',                                  'abbreviation' => 'WD'],
            ['id' => 124, 'name' => 'Hotel and Tourism Management',                     'abbreviation' => 'HTM'],
            ['id' => 125, 'name' => 'Culinary Arts',                                    'abbreviation' => 'CA'],
            ['id' => 126, 'name' => 'Food and Beverage Service',                        'abbreviation' => 'FBS'],
            ['id' => 127, 'name' => 'Marketing and Sales Management',                   'abbreviation' => 'MSAM'],
        ];

        foreach ($cocDepts as $dept) {
            DB::table('departments')->updateOrInsert(
                ['id' => $dept['id']],
                [
                    'name'              => $dept['name'],
                    'abbreviation'      => $dept['abbreviation'],
                    'college_id'        => 6,
                    'exam_category_id'  => $cocId,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                    'deleted_at'        => null,
                ]
            );
        }
        $this->command->info('CoC departments ensured (' . count($cocDepts) . ' departments, all → COC category).');

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── 5. Summary ──────────────────────────────────────────────
        $this->command->info('');
        $this->command->info('=== ALIGNMENT SUMMARY ===');
        $this->command->info('');

        $groups = DB::table('departments')
            ->join('exam_categories', 'departments.exam_category_id', '=', 'exam_categories.id')
            ->whereNull('departments.deleted_at')
            ->select('exam_categories.name as cat', DB::raw('count(*) as cnt'))
            ->groupBy('exam_categories.name')
            ->orderBy('exam_categories.name')
            ->get();

        foreach ($groups as $g) {
            $this->command->info('  ' . str_pad($g->cat, 22) . ' → ' . $g->cnt . ' departments');
        }

        $total = DB::table('departments')->whereNull('deleted_at')->count();
        $withCat = DB::table('departments')->whereNull('deleted_at')->whereNotNull('exam_category_id')->count();
        $withoutCat = $total - $withCat;

        $this->command->info('');
        $this->command->info('  Total departments: ' . $total);
        $this->command->info('  With category:     ' . $withCat);
        $this->command->info('  Without category:  ' . $withoutCat);
    }
}
