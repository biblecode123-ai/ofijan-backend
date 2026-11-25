<?php
// AccountingFinanceExitExam2016Seeder.php - 2016 Ethiopian Accounting and Finance Exit Examination
// Generated from corrected master answer key

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountingFinanceExitExam2016Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10037;
        $deptId = DB::table('departments')->where('name', 'Accounting and Finance')->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Accounting and Finance department not found.');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 241, 'code' => 'ACCT-501', 'name' => 'Accounting and Finance Exit Exam 2016', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 241, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Accounting and Finance Exit Exam 2016',
            'description' => '2016 Ethiopian Accounting and Finance Exit Examination covering Financial Accounting, Management Accounting, Auditing, Taxation, Public Finance, and Corporate Finance.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 241,
            'total_time' => 120,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which of the following statements about an account is true?',
                'answer' => 'A',
                'explanation' => 'Whether a debit or credit increases or decreases an account depends on the type of account (asset, liability, equity, revenue, expense).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To say debit or credit for increases and decreases depends on specific asset, liability, or equity items.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The left side of an account is the credit or decrease side.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The right side of an account is the debit or increase side.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'There are separate accounts for specific assets but only one account for liabilities.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not a characteristic of Government Business Enterprise within the meaning of IPSASs.',
                'answer' => 'A',
                'explanation' => 'A Government Business Enterprise (GBE) under IPSASs is NOT reliant on continuing government funding. It must be financially self-sustaining.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is reliant on continuing government funding to be a going concern.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It has been assigned the financial and operational authority to carry on a business.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It sells goods and services, in the normal course of its business, to other entities at profit/full cost recovery.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It is an entity with the power to contract in its own name.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An approach in which plant assets whose fair value can be measured reliably are carried after acquisition at their fair value less subsequent accumulated depreciation and subsequent impairment losses is called:',
                'answer' => 'B',
                'explanation' => 'The revaluation model carries plant assets at fair value less subsequent accumulated depreciation and impairment losses.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fair value model', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Revaluation model', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cost model', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Carrying amount', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In consolidated financial statements, "group" refers to:',
                'answer' => 'C',
                'explanation' => 'A group in consolidated financial statements refers to a parent and its subsidiaries.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Subsidiary not controlled by parent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Holding company', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Parent and its subsidiaries', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Portion of parent\'s ownership', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following options correctly describes the meaning of flexible budget variance?',
                'answer' => 'C',
                'explanation' => 'Flexible budget variance is the difference between an actual result and the corresponding flexible-budget amount.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is the difference between the static budget amount and the flexible budgeted amount.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is the difference between total standard costs and total actual cost for the units produced.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is the difference between an actual result and the corresponding flexible-budget amount.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is the difference between the actual result and the corresponding budgeted amount in the static budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Dimension in activity-based management which provides cost information about resources, activities, and cost objects of interest such as products, customers, suppliers, and distribution channels is called:',
                'answer' => 'D',
                'explanation' => 'The cost dimension in activity-based management provides cost information about resources, activities, and cost objects.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Object dimension', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Process dimension', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Activity dimension', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost dimension', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'According to International Financial Reporting Standard (IFRS) 15, the revenue recognition principle states that:',
                'answer' => 'D',
                'explanation' => 'IFRS 15\'s core principle: recognize revenue when (or as) the entity satisfies a performance obligation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The fiscal year should correspond with the calendar year', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Expenses should be matched with revenues', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The economic life of a business can be divided into artificial time periods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Revenue should be recognized when a performance obligation is satisfied', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Assume Mr. Solomon is an employee of ABC company. In computing payroll of employees, his income after all deductions have been made is Birr 9,725. This amount expresses as:',
                'answer' => 'C',
                'explanation' => 'Net pay = Gross earnings - Total deductions. It is the amount actually received by the employee.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Gross earning', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Allowance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Net pay', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Overtime earning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is the correct match from the alternatives below?',
                'answer' => 'B',
                'explanation' => 'External auditors perform financial statement audits. Tax auditors examine tax returns; internal auditors perform operational/internal audits.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tax auditors - Operational audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'External auditors - Financial statement audit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Internal auditors - Examination of tax payers return', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal auditors - Financial statement audit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sweet Company\'s unadjusted trial balance includes Accounts Receivable of Birr 647,000. The year-end balance of allowance for doubtful accounts based on an aging schedule shows Birr 115,950. What amount of bad debt expense should Sweet Company report for the year, assuming the allowance account had a debit balance of Birr 15,800 before adjustment?',
                'answer' => 'B',
                'explanation' => 'Desired ending AFDA = 115,950. Existing balance = 15,800 debit. Bad debt expense = 115,950 + 15,800 = 131,750.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Birr 115,950', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Birr 131,750', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Zero', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Birr 100,150', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which feature is not typical to for-profit businesses?',
                'answer' => 'C',
                'explanation' => 'For-profit businesses DO operate in competitive markets. The other options are typical features.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Operating purposes that are other than to provide goods or services at a profit or profit equivalent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fund providers expect economic return from the fund they provide', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They do not operate in a competitive market place', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'There is a defined ownership interest that entitles owners to a share of residual distributions', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Successfully seeded ' . count($questions) . ' questions for Accounting and Finance Exit Exam 2016.');
    }
}
