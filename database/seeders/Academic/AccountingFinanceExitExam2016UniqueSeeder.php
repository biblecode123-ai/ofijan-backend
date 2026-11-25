<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountingFinanceExitExam2016UniqueSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'Accounting and Finance')->value('id')
            ?? DB::table('departments')->where('name', 'Accounting')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Accounting%')->value('id');

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        if (!$deptId) {
            $this->command->error('Accounting and Finance department not found.');
            return;
        }

        $courseCode = 'ACCT-2016-UQ';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Accounting and Finance Exit Exam 2016 (Unique Questions)',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        DB::table('course_department')->updateOrInsert(
            ['course_id' => $courseId, 'department_id' => $deptId],
            ['created_at' => now(), 'updated_at' => now()]
        );

        $examTitle = 'Accounting & Finance Exit Exam 2016 — Unique Questions';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10065, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => '2016 Ethiopian Higher Education Exit Examination for Accounting & Finance — curated unique questions covering Financial Accounting, Cost & Management Accounting, Auditing, Public Finance & Taxation, Financial Institutions, and Corporate Finance.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 150,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $questions = [
            [
                'question_text' => 'Which feature is not typical to for-profit businesses?',
                'answer' => 'C',
                'explanation' => 'For-profit businesses operate in competitive markets. Option (a) describes non-profit organizations. Options (b) and (d) are typical features of for-profit businesses.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Operating purposes that are other than to provide goods or services at a profit or profit equivalent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fund providers expect economic return from the fund they provide', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They not operate in a competitive market place', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'There is a defined ownership interest that entitles owners to a share of residual distributions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following indicates when the producer shifts the tax burden to the factors of production (the suppliers of raw materials)?',
                'answer' => 'C',
                'explanation' => 'Backward shifting occurs when the producer shifts the tax burden backward to suppliers of raw materials. Forward shifting shifts the burden to consumers. Tax incidence refers to the final distribution of the tax burden.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Forward shifting', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tax incidence', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Backward shifting', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Tax impact', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "Sweet Company's unadjusted trial balance includes Accounts Receivable of Birr 647,000. Also, the year-end balance of allowance for doubtful accounts based on an aging schedule of accounts receivable shows Birr 115,950. What amount of bad debt expense should Sweet Company report for the year assuming that the allowance account had a debit balance of Birr 15,800 before adjustment?",
                'answer' => 'B',
                'explanation' => 'Desired ending balance = Birr 115,950 (credit). Current balance = Birr 15,800 (debit). Bad debt expense = 15,800 + 115,950 = Birr 131,750.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Birr 115,950', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Birr 131,750', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Zero', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Birr 100,150', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "Assume XYZ is manufacturer of cotton yarn. It has 40% debt and 60% equity in its capital structure. The firm's estimated after-tax cost of debt is 7% and its estimated cost of equity is 12%. How much will be the firm's weighted average cost of capital (WACC)?",
                'answer' => 'B',
                'explanation' => 'WACC = (0.40 × 7%) + (0.60 × 12%) = 2.8% + 7.2% = 10%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '12%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '9.5%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '19%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following accounts is not the part of the acquisition and payment cycle?',
                'answer' => 'B',
                'explanation' => 'Sales Returns and Allowances is part of the revenue cycle, not the acquisition and payment cycle.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Property, plant, and equipment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sales returns and allowances', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Accounts payable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prepaid expenses', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'From the following one is not objectives of public enterprises:',
                'answer' => 'D',
                'explanation' => 'Public enterprises aim to reduce inequalities, not increase them.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To ensure balanced regional development', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To prevent the growth of monopoly', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To channelize resources', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To increase inequalities in income distribution', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The allocation base should result in more costs being allocated to the cost objectives that benefit most from incurring the cost, which allocation criteria the accountants use in this aspect?',
                'answer' => 'A',
                'explanation' => 'Relative benefits allocates costs based on benefits received. The cost objective that benefits most receives the largest allocation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Relative benefits', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ability to bear costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Equity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost objective', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "When a person with primary responsibility for reconciling the bank account and making all bank deposits is also the company's accountant, which one of the following control activities is violated?",
                'answer' => 'B',
                'explanation' => 'Segregation of duties requires separation between custody of assets and record-keeping. Combining these creates fraud risk.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Physical controls', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Segregation of duties', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Independent internal verification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Documentation procedures', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During July 2015, Jimma Company incurred 3,500 hours of direct labor at an average rate of Birr 50 per hour and Birr 185,000 of manufacturing overhead costs. It produced 1,000 units and the standard cost of its Product was 3 hours and the predetermined rate was Birr 60 per direct labor hour. Following the formula for overhead variance, which one of the following options is the overhead variance for Jimma Company?',
                'answer' => 'C',
                'explanation' => 'Standard hours = 1,000 × 3 = 3,000 hours. Applied overhead = 3,000 × 60 = Birr 180,000. Actual overhead = Birr 185,000. Variance = 180,000 − 185,000 = −5,000 (Unfavorable).',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Birr 5,000 Favorable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Birr 35,000 Favorable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Birr 5,000 Unfavorable', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Birr 35,000 Unfavorable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about an account is true?',
                'answer' => 'A',
                'explanation' => 'The effect of debits and credits depends on the account type. Left side is always debit; right side is always credit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To say debit or credit for increases and decreases depends on specific asset, liability, or equity items.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The left side of an account is the credit or decrease side', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The right side of an account is the debit or increase side.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'There are separate accounts for specific assets but only one account for liabilities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => "How much will be the return on common equity (ROE) if a company has Birr 20 billion of sales, Birr 2 billion of net income, and total assets of Birr 10 billion. The company's total assets equal total invested capital, and its capital consists of half debt and half common equity:",
                'answer' => 'B',
                'explanation' => 'Common equity = 10 billion / 2 = 5 billion. ROE = 2 billion / 5 billion = 40%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '40%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '35%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '10%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following options correctly describes the meaning of flexible budget variance?',
                'answer' => 'C',
                'explanation' => 'Flexible budget variance = Actual results − Flexible budget (adjusted for actual activity).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is the difference between the static budget amount and the flexible budgeted amount', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is the difference between total standard costs and total actual cost for the units produced', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is the difference between an actual result and the corresponding flexible-budget amount.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is the difference between the actual result and the corresponding budgeted amount in the static budget', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'State an internal impairment indicator from the given alternatives:',
                'answer' => 'B',
                'explanation' => 'Internal indicators come from within the entity. Obsolescence is internal. The others are external.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Changes in market interest rates', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Obsolescence of a physical asset', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => "Decline in asset's market value", 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Changes in legal environment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An approach, plant assets whose fair value can be measured reliably are carried after acquisition at their fair value less any subsequent accumulated depreciation and any subsequent impairment losses, this measurement method is:',
                'answer' => 'B',
                'explanation' => 'Under IAS 16, the revaluation model carries assets at fair value less subsequent depreciation and impairment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fair value model', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Revaluation model', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cost model', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Carrying amount', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'By examining the contents of an insurance contract, select the party that has a right to compensation if an insured event occurs:',
                'answer' => 'B',
                'explanation' => 'The policyholder owns the policy and has the right to compensation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Insurer', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Policyholder', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Reinsurer', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Issuer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Assume Mr. Solomon is an employee of ABC company, in computing payroll of employees his income after all deductions have been made is birr 9,725. This amount express as:',
                'answer' => 'C',
                'explanation' => 'Net pay = Gross earnings − all deductions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Gross earning', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Allowance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Net pay', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Overtime earning', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'All of the following are objective of cost accounting, except:',
                'answer' => 'D',
                'explanation' => 'Cost accounting objectives include cost ascertainment, cost control, and price determination—not assisting shareholders.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ascertainment of Cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cost Control and Cost reduction', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Determination of Selling Price', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Assisting Shareholders in decision making', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'One of the following is not the characteristics of Government Business Enterprise within the meaning of IPSASs:',
                'answer' => 'A',
                'explanation' => 'GBEs operate commercially and are not reliant on continuing government funding.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is reliant on continuing government funding to be a going concern', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It has been assigned the financial and operational authority to carry on a business', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It sells goods and services, in the normal course of its business, to other entities at profit or full cost recovery', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It is an entity with the power to contract in its own name', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Auditors are expected to do the audit task with due care and diligence. If they fail to uncover a misstatement, damages and losses can occur. Select the correct statement related to the level of seriousness of a misstatement:',
                'answer' => 'B',
                'explanation' => 'Larger misstatements have greater impact. Irregularities (fraud) are generally more serious than errors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A misstatement caused by error is more serious than one caused by irregularity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A large misstatement is more serious than small one.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A small misstatement is more serious than a large one.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A misstatement caused by mistake is more serious than one caused by irregularity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In consolidated financial statements group refers to:',
                'answer' => 'C',
                'explanation' => 'A group = parent + subsidiaries.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Subsidiary not controlled by parent', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Holding company', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Parent and its subsidiaries', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => "Portion of parent's ownership", 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'IAS 12 requires an entity to recognize any unpaid tax in respect of the current or prior periods as:',
                'answer' => 'D',
                'explanation' => 'Unpaid tax is a current tax liability under IAS 12.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An asset', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'An income', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'An equity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A liability', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'According to International Financial Reporting Standard (IFRS) 15, the revenue recognition principle state that:',
                'answer' => 'D',
                'explanation' => 'IFRS 15 core principle: recognize revenue when performance obligation is satisfied.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The fiscal year should correspond with the calendar year', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Expenses should be matched with revenues', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The economic life of a business can be divided into artificial time periods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Revenue should be recognized when a performance obligation is satisfied', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following institution is non-depository institution?',
                'answer' => 'C',
                'explanation' => 'Investment banks do not accept deposits from the public.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Commercial banks', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Saving and loan associations', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Investment banks', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Credit unions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Dimension in activity based management which provides cost information about resources, activities, and cost objects of interests such as products, customers, suppliers, and distribution channels is called:',
                'answer' => 'D',
                'explanation' => 'The cost dimension provides cost information about resources, activities, and cost objects.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Object dimension', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Process dimension', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Activity dimension', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost dimension', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'One of the following is not the common activity of public finance and private finance?',
                'answer' => 'D',
                'explanation' => 'Only government has the right to print currency.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Borrowing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Adjustment of income and expenditure', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Satisfaction of human want', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Right to print currency', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one is the correct match from the alternatives below?',
                'answer' => 'B',
                'explanation' => 'External auditors perform financial statement audits.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tax auditors - Operational audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'External auditors - Financial statement audit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Internal auditors - Examination of tax payers return', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal auditors - Financial statement audit', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A document prepared to initiate shipment of the goods sold by an independent shipper is the:',
                'answer' => 'C',
                'explanation' => 'Bill of lading is issued by the carrier and initiates shipment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Customer order', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sales invoice', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Bill of lading', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Sales order', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In applying variables sampling an auditor attempts to:',
                'answer' => 'C',
                'explanation' => 'Variables sampling estimates monetary amounts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Discover at least one instance of a critical deviation.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Determine various rates of occurrence for specified attributes.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Predict a monetary population value within a range of precision.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Estimate a qualitative characteristic of interest.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The reconciling item in a bank reconciliation that will result in an adjusting entry by the depositor is:',
                'answer' => 'A',
                'explanation' => 'NSF check requires an adjusting entry by the depositor.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'NSF check', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Deposit in transit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Outstanding checks', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A bank error', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The issuance of bonds to provide resources to construct a new courthouse should be recorded in a Capital Projects Fund by crediting which of the following accounts:',
                'answer' => 'B',
                'explanation' => 'Bond proceeds are recorded as Other Financing Sources in governmental funds.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bonds payable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Other financing sources—long-term debt issued', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Fund balance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Revenues—bonds', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One of the following regulations has been imposed on Commercial banks to protect depositors and borrowers against the risk of failure?',
                'answer' => 'D',
                'explanation' => 'Safety and soundness regulation protects against bank failure.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Consumer protection regulation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Credit allocation regulation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Entry and chartering regulation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Safety and soundness regulation', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The following items explain unique characteristics of biological assets, except:',
                'answer' => 'C',
                'explanation' => 'Biological assets often have long production cycles.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Many costs early in the life, economic benefits until many years later.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Natural capacity to grow or procreate poses an impact on value.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Generally, short production or growing cycle of assets.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Great deal of increase in value resulting from the input of goods.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The "completeness" assertion indicates that:',
                'answer' => 'A',
                'explanation' => 'Completeness = all transactions that should be recorded are recorded.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All transactions and events that should have been recorded have been recorded', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'All transactions and events that have been recorded have occurred.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'All transactions and events have been recorded in the proper accounts.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All transactions and events have been recorded in the correct accounting period.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Mr. Fetene, who is an independent auditor, decides to use stratified sampling method in test of detail of balance. The reason for using stratified sampling rather than unrestricted random sampling is to:',
                'answer' => 'A',
                'explanation' => 'Stratified sampling allows emphasis on larger items.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Allow the auditor to emphasize larger items from the population.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Reduce as much as possible the degree of variability in the overall population.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Give every element in the population an equal chance of being included in the sample.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Allow the person selecting the sample to use personal judgment in deciding which elements should be included in the sample.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Suppose you are a professional cost manager, suggests that which industry type is suitable for job order costing?',
                'answer' => 'C',
                'explanation' => 'Job order costing is for customized products like construction.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pharmaceutical industry', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Oil industry', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Construction industry', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Sugar industry', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What does the Modigliani and Miller (MM or M & M) proposition I (no taxes) states?',
                'answer' => 'B',
                'explanation' => 'MM Proposition I (no taxes): firm value is independent of capital structure.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It assumes that individuals and corporations borrow at different rate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The value of the leveraged firm is the same as the value of the unleveraged firm', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Individuals can duplicate the effect of leverage irrespective of the rate at which they can borrow compared to firms.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Levered firms do not imply greater risk for stockholders', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Commercial Code of Ethiopia which excludes founders and in-kind contributors from being:',
                'answer' => 'A',
                'explanation' => 'Founders cannot be auditors due to conflict of interest.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Elected as auditors of the company', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Benefits made as reward', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Considers the magnitude of roles played', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Required to bear liabilities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In a process costing system, manufacturing overhead is assigned to work in process by:',
                'answer' => 'B',
                'explanation' => 'Process costing assigns overhead to departments using predetermined rates.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Job based on actual overhead costs incurred', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Department based on predetermined overhead rates', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Job based on predetermined overhead rates', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Department based on actual overhead costs incurred', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'As a general rule, debt service expenditures in a Debt Service Fund are recognized:',
                'answer' => 'C',
                'explanation' => 'Debt service expenditures are recognized when due.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When resources to be used for the repayment are made available to a Debt Service Fund.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'When due for principal repayments but on an accrual basis for interest.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When the debt service payment is due.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'In accordance with the requirements of the original bond order that specifies the basis of expenditure recognition', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following financial data does change under alternative courses of action?',
                'answer' => 'A',
                'explanation' => 'Relevant costs differ between alternatives. Cost of new machine is relevant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cost of new machine', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Depreciation on old equipment.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Loss on disposal.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Book value of old machine.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following statements is correct about provision?',
                'answer' => 'C',
                'explanation' => 'Provision = liability of uncertain timing or amount (IAS 37).',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A present obligation for which a reliable estimate of the obligation cannot be made.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A portion of long-term indebtedness that matures within the next fiscal year.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is a liability of uncertain timing or amount.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'A present obligation for which it is not probable that payment will be made.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to the classical theory of interest rates, the rate of interest is determined by:',
                'answer' => 'C',
                'explanation' => 'Classical theory: interest rate = intersection of savings supply and investment demand.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The new and unexpected information in the market.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The supply of and demand for money', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The intersection of demand and supply of savings', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The demand for and supply of credit (loanable funds)', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In accordance with IFRS, if the share-based payment is for goods or services other than from employees, the share-based payment should be measured by reference to which of the following?',
                'answer' => 'A',
                'explanation' => 'IFRS 2: measure at fair value of goods/services received.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The fair value of goods and services received.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The carrying value of goods and services received.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The carrying value of the equity instruments granted.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The fair value of the equity instruments granted.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Short-term financial assets/which of these represents short term financing/financial market:',
                'answer' => 'C',
                'explanation' => 'Money market = short-term financial instruments.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Capital market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stock market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Money market', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Bond market', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under IFRS, which of the following valuation method should be used for inventory at reporting date?',
                'answer' => 'D',
                'explanation' => 'IAS 2: inventory at lower of cost or NRV.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Historical cost method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lower of cost or market value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Average cost method', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Lower of cost or net realizable value (NRV)', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'One of the following may not serve as a means of distribution/dividend to stockholders:',
                'answer' => 'B',
                'explanation' => 'Share buyback is not a dividend distribution.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stock dividend', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A target repurchase/share buyback', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cash dividend', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Liquidating dividend', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Suppose Mr. X wishes to determine the return on a stock he owned during 2023. At the beginning of the year, the stock was traded for Br. 1,050 per share. During the year, the stock paid Br. 25 per share in dividends. At the end of the year the stock was worth Br. 1,250. How much will be the annual rate of return for the stock? (Round figures to two decimal places)',
                'answer' => 'B',
                'explanation' => 'Return = (200 + 25) / 1,050 = 225 / 1,050 = 21.43%.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20.37%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '21.43%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '22.73%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '19.05%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'From the following degree of autonomy, choose the correct degree of sales agency comparing with branch?',
                'answer' => 'B',
                'explanation' => 'Sales agency has less autonomy than a branch.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'High', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Low', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Equal', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Moderate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one correctly indicates the PI (Profitability Index) decision rule?',
                'answer' => 'A',
                'explanation' => 'PI > 1.0 means project creates value.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'If PI > 1.0, the project is accepted/increases shareholder wealth', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'If PI = 1.0, the proposed investment is indifferent', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'If PI < 1.0, the proposed investment should be rejected', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Project accepted only if PI is negative', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Assume AB owns 80% of YZ Inc. The non-controlling interest of YZ owns 20% of the business. YZ reported birr 10 million in total revenue between January 1 & March 30 of 2022. How much revenue that excluded in AB\'s consolidated financial statement?',
                'answer' => 'C',
                'explanation' => 'NCI share = 20% × 10 million = 2 million.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2.2 million', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '20 million', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2 million', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '18 million', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The indirect method of statement of cash flows of operating activities:',
                'answer' => 'C',
                'explanation' => 'Indirect method starts with net income and adjusts for non-cash items.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Operations for the period with non-cash items', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Operations for the period with cash items', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Net income for the period adjusted for non-cash items', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Net income for the period with cash items', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Property, plant and equipment (PPE) are measured after acquisition at:',
                'answer' => 'B',
                'explanation' => 'IAS 16: cost model or revaluation model.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fair value', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cost or revaluation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Fair value or revaluation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost or fair value', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A place where buyers and sellers of securities (or their agents or brokers) meet in one central location to conduct trades is:',
                'answer' => 'C',
                'explanation' => 'Organized exchange = central location for trading securities.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Foreign exchange market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Security dealers market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Organized exchange market', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Over the counter market', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one is a market where buying and selling of different currencies takes places?',
                'answer' => 'D',
                'explanation' => 'Forex market = currencies traded.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Capital market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Derivative market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Money market', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Foreign exchange market', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which indicates an aggressive current asset financing policy?',
                'answer' => 'A',
                'explanation' => 'Aggressive policy uses short-term debt for permanent current assets.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Financing all fixed assets with long-term capital and part of permanent current assets with short-term debt', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Meeting part of seasonal needs with long-term debt', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Using long-term funds to finance all assets', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Financing entirely with equity capital', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If cell phone company bought a car manufacturing company, that would be an example of:',
                'answer' => 'A',
                'explanation' => 'Diagonal = unrelated industries.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Diagonal combination', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Horizontal combination', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Vertical combination', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Circular combination', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Repairs and maintenance of investment property should be recognized:',
                'answer' => 'A',
                'explanation' => 'IAS 40: repairs expensed in profit or loss.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In the statement of profit or loss', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'In the statement of cash flows', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In the notes to the financial statements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'In the statement of financial position', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Home Office shipped merchandise costing birr 10,000 to Branch B and paid freight costs of birr 600. Subsequently, the Home Office instructed Branch B to transfer this merchandise to Branch C. Freight costs of birr 300 were paid by Branch B to carry out this order. In what amount Investment in Branch B account to be recorded to record shipment of merchandise and payment of freight costs?',
                'answer' => 'B',
                'explanation' => '10,000 + 600 = 10,600.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10,600', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '10,900', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '10,300', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is a proprietary fund?',
                'answer' => 'C',
                'explanation' => 'Proprietary funds = enterprise + internal service funds.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Permanent fund', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Capital projects fund', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Internal service fund', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Special revenue fund', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following are contents of memorandum of association according to commercial code of Ethiopia, except:',
                'answer' => 'D',
                'explanation' => 'Profit distribution is in articles of association.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Period in which company will liquidate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Name of the company', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Business purpose and sectors', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Manner of distributing profits', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A joint arrangement in which parties have rights to the assets but not obligations for the liabilities is known as:',
                'answer' => 'B',
                'explanation' => 'Joint operation = rights to assets, obligations for liabilities.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joint venture', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Joint operation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Joint control', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sole proprietor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Exchange rate that measures how many units of foreign currency will be received for a unit of the domestic currency is:',
                'answer' => 'A',
                'explanation' => 'Indirect quote = foreign currency per domestic unit.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Indirect quote', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Direct quote', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Buying rate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Selling rate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Joint control exists only when decisions about the relevant activities:',
                'answer' => 'B',
                'explanation' => 'Joint control = unanimous consent required.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Parties with less than 20 percent control right', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Require the unanimous consent of the parties', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'No need to have joint control', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Single party is in a position to control the activity unilaterally', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one does not determine a firm\'s stock price and thus its value at current time:',
                'answer' => 'D',
                'explanation' => 'Current value = future cash flows, timing, and risk.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The expected time of cash flow', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The cash flows the firm is expected to provide in the future', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The risk associated with these cash flows', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => "The firm's prior periods stock price", 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In recording the budget of a city, when Appropriations exceeds Estimated Revenues:',
                'answer' => 'C',
                'explanation' => 'Appropriations > Estimated Revenues = budget deficit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Current year expenditures will be greater than previous year expenditures', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The debits and the credits will not be equal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The difference will decrease Budgetary Fund Balance', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'A credit will be made to Budgetary Fund Balance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which represents the length of time between the firm\'s actual cash expenditures and its cash collection/operating cycle?',
                'answer' => 'D',
                'explanation' => 'CCC = time between cash payment and cash collection.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cash payback method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Inventory conversion period', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Receivables collection period', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cash conversion cycle', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'On January 1, 2021, P Corporation purchased a new snow-grooming machine for birr 50,000. The machine is estimated to have a 10-year life with a birr 2,000 residual value. What is the amount of depreciation expense of the first year, if it uses the straight-line method of depreciation?',
                'answer' => 'A',
                'explanation' => '(50,000 − 2,000) / 10 = 4,800.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '4,800', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '4,500', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '5,200', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '5,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following document is used by auditors to identify policies in force related to prepaid insurance accounts?',
                'answer' => 'C',
                'explanation' => 'Insurance register lists all policies in force.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cash payment journal', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Payroll register', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Insurance register', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Acquisition journal', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What does a gain on disposal of equipment indicate?',
                'answer' => 'A',
                'explanation' => 'Gain = proceeds > book value.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The disposal value of the equipment at the disposal date is greater than its book value', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The disposal value of the equipment is less than its book value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The original cost of the equipment is equal to its book value', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The salvage value is greater than the book value', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The business that the acquirer obtains control of in a business combination is called:',
                'answer' => 'C',
                'explanation' => 'Acquiree = business acquired.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Acquisition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Acquirer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Acquiree', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Combinor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following indicates an increase in asset or decrease in liability that results in increases in equity, other than those relating to contributions from holders of equity claims?',
                'answer' => 'C',
                'explanation' => 'Income definition under IFRS Conceptual Framework.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Equity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Asset', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Income', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Contribution', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In the First-In, First-Out (FIFO) method of inventory valuation, which statement is true?',
                'answer' => 'A',
                'explanation' => 'FIFO = earliest goods sold first.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The earliest goods purchased are assumed to be the first goods sold', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Ending inventory reflects the oldest purchases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Inventory is priced at the latest costs incurred', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Costs allocated to cost of goods sold are the latest costs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which of the following sources the power of collection of revenue is given to regional governments in Ethiopia?',
                'answer' => 'D',
                'explanation' => 'Regional governments collect agricultural income tax from farmers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tax on income from inland water transportation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Taxes collected on income from air, train and postal communication services', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Profit and sales tax collected from monopoly enterprises', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Agricultural income tax collected from farmers not incorporated in organizations', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is a public insurance company in Ethiopia?',
                'answer' => 'C',
                'explanation' => 'Ethiopian Insurance Corporation is state-owned.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Lion Insurance Company', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tsehay Insurance Company', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ethiopian Insurance Corporation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Nile Insurance Company', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following piece of legislation/documentation relates to company minutes or records used by an auditor during an audit engagement?',
                'answer' => 'B',
                'explanation' => 'Minutes record decisions from meetings.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Banking and commercial law', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Minutes of meetings and boards of directors', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Corporate charters and bylaws', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Articles of association and regulations', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If a parent loses control of a subsidiary, the parent:',
                'answer' => 'A',
                'explanation' => 'Loss of control = derecognize assets and liabilities.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Derecognizes the assets and liabilities of the former subsidiary from the consolidated financial statements', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Derecognizes any investment retained in the former subsidiary', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Continues to consolidate the former subsidiary on a line-by-line basis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Recognizes all retained earnings directly into capital surplus', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which inventory system is the inventory record continuously adjusted for purchases and sales throughout the accounting period?',
                'answer' => 'B',
                'explanation' => 'Perpetual = continuous updates.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Periodic inventory system', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Perpetual inventory system', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Just-in-Time inventory system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Weighted average inventory system', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is most likely to be an allocated production overhead cost to the finishing cost center?',
                'answer' => 'A',
                'explanation' => 'Factory rates are allocated; others are direct or allocated to multiple centers.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Factory rates', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Power used on finishing cost center machines', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Salary of the finishing cost center supervisor', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Salary of the production manager', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'There was scope restriction during an audit engagement. The auditor has recognized that the matter compromises the fairness of the financial statements. Decide which type of audit opinion the auditor should issue in such situation:',
                'answer' => 'A',
                'explanation' => 'Scope restriction with material and pervasive effect = disclaimer.',
                'bloom_level' => 'evaluate',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Disclaimer of opinion', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Qualified opinion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unqualified opinion', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Adverse opinion', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify the correct statement from the given alternatives:',
                'answer' => 'B',
                'explanation' => 'IFRS 13: fair value = price received to sell.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Fair value refers to the price that would be paid to buy an asset.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fair value refers to the price that would be received to sell an asset.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Fair value refers to the price that would be paid to transfer an asset.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fair value refers to the price that would be received to buy an asset.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following indicates when goods are purchased for resale by a retail company under a perpetual inventory system?',
                'answer' => 'A',
                'explanation' => 'Perpetual system: purchases debited to Inventory.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Purchases on account are debited to Inventory', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Freight costs are debited to Freight-Out', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Purchases on account are debited to Purchases', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Purchase returns are debited to Purchase Returns and Allowances', 'is_correct' => 0],
                ],
            ],
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Accounting & Finance Exit Exam 2016 (Unique Questions) seeded successfully with ' . count($questions) . ' questions.');
    }
}
