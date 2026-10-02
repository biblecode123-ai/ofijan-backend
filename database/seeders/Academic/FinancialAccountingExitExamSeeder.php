<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialAccountingExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10015;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $accountingDeptId = DB::table('departments')->where('topic_name', 'Accounting')->value('id');

        if (!$accountingDeptId) {
            $this->command->error('Accounting department not found!');
            return;
        }

        // 1. Create course
        DB::table('courses')->insertOrIgnore([
            ['id' => 28, 'code' => 'ACCT-203', 'name' => 'Financial Accounting', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Link course to Accounting department via pivot
        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 28, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Accounting (ACCT-203).');

        // 3. Create/update exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Accounting Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $accountingDeptId,
            'course_id' => 28,
            'total_time' => 180,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Delete existing questions for this exam
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        // 5. Questions data
        $questions = [
            [
                'question_text' => 'All the transactions measurable in the terms of money are recorded in accounts is according to',
                'answer' => 'C. money measurement concept',
                'explanation' => 'The money measurement concept states that only transactions measurable in monetary terms are recorded in accounting.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'business entity concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'going concern concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'money measurement concept', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'accounting period concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Dividing the expenditure into capital and revenue is according to',
                'answer' => 'D. accounting period concept',
                'explanation' => 'The accounting period concept requires dividing the life of a business into periods, and expenditure is classified as capital or revenue accordingly.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'business entity concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'going concern concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'money measurement concept', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'accounting period concept', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'While putting the value or price of an entity in financial records the lowest price is recorded not the current price or current market value. This is known as',
                'answer' => 'B. Conservatism',
                'explanation' => 'Conservatism concept dictates that while valuing assets, the lowest price should be recorded to anticipate losses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'business entity concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Conservatism', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'cost concept', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'money measurement concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Co-operative societies is an example of',
                'answer' => 'A. personal account',
                'explanation' => 'Co-operative societies are artificial persons recognized by law, hence their account is a personal account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'representative personal account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Outstanding salary account is a',
                'answer' => 'C. representative personal account',
                'explanation' => 'Outstanding salary represents salary due but not paid, and is a representative personal account as it represents a person or entity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'natural personal account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'artificial personal account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'representative personal account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'real account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Interest earned is a',
                'answer' => 'C. nominal account',
                'explanation' => 'Interest earned is an income, and all incomes are classified as nominal accounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'representative personal account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Commission paid is a',
                'answer' => 'C. nominal account',
                'explanation' => 'Commission paid is an expense, and all expenses are classified as nominal accounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'representative personal account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Trading account is a',
                'answer' => 'C. nominal account',
                'explanation' => 'Trading account is a nominal account as it is used to calculate gross profit or loss.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'representative personal account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Profit and loss account is a',
                'answer' => 'C. nominal account',
                'explanation' => 'Profit and loss account is a nominal account as it summarizes revenues and expenses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'representative personal account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All revenue incomes are credited to',
                'answer' => 'C. profit and loss account',
                'explanation' => 'All revenue incomes are ultimately credited to the profit and loss account to compute net profit or loss.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'manufacturing account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'trading account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'profit and loss account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'balance sheet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In profit and loss account, if credit is more than the debit, the difference is',
                'answer' => 'A. net profit',
                'explanation' => 'When total credits (incomes) exceed total debits (expenses), the difference is net profit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'net profit', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'net loss', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'gross profit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'gross loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of recording financial data up to trial balance is',
                'answer' => 'A. book keeping',
                'explanation' => 'Book keeping involves the systematic recording of financial transactions up to the preparation of the trial balance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'book keeping', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Classifying', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Summarizing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Analyzing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In income measurement & recognition of assets & liabilities which of the following concepts goes together?',
                'answer' => 'A. periodicity, accrual, matching',
                'explanation' => 'Periodicity, accrual, and matching concepts work together for income measurement and recognition of assets and liabilities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'periodicity, accrual, matching', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'cost, accrual, matching', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'going concern, cost, realization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'going concern, periodicity, reliability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Interpretation means',
                'answer' => 'A. explanation of meaning and significance of the data in financial statements.',
                'explanation' => 'Interpretation involves explaining the meaning and significance of financial data.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'explanation of meaning and significance of the data in financial statements.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'concerned with preparation and presentation of classified data', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'systematic analysis of recorded data', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'methodical classification of data given in financial statements.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is wrong?',
                'answer' => 'D. rent is a personal account, outstanding rent is nominal account',
                'explanation' => 'Rent is a nominal account (expense), and outstanding rent is a representative personal account (liability).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all real and personal accounts are transferred to balance sheet', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'nominal accounts are transferred to p & l account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'each account is opened separately in ledger', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rent is a personal account, outstanding rent is nominal account', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_______ is root cause for financial accounting',
                'answer' => 'A. stewardship accounting',
                'explanation' => 'Stewardship accounting, which involves managing resources on behalf of others, is the root cause for financial accounting.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stewardship accounting', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'social accounting', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'management accounting', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'human resource accounting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The proprietor of the business is treated as creditor for the capital introduced by him due to_____ concept.',
                'answer' => 'C. Entity',
                'explanation' => 'The entity concept treats the business as separate from its owner, so capital introduced by the proprietor is treated as a liability.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'money measurement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Entity', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'dual aspect', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed assets are held by business for _____',
                'answer' => 'B. generating revenue',
                'explanation' => 'Fixed assets are acquired for long-term use in the business to generate revenue, not for resale.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'converting into cash', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'generating revenue', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Resale', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which accounting concept specifies the practice of crediting closing stock to the trading account?',
                'answer' => 'D. Matching',
                'explanation' => 'The matching concept requires matching revenues with the expenses incurred to generate them, and closing stock is credited to the trading account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Realization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'going concern', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Matching', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Amount spent to increasing the earning capacity is a ______ expenditure',
                'answer' => 'A. Capital',
                'explanation' => 'Expenditure that increases earning capacity provides benefits over multiple periods and is classified as capital expenditure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capital', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Revenue', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'deferred revenue', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'capital loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Human resources will not appear in the balance sheet according to ______ concept.',
                'answer' => 'C. money measurement concept',
                'explanation' => 'Human resources cannot be measured in monetary terms reliably, so they are not recorded in the balance sheet according to the money measurement concept.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accrual', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'going concern', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'money measurement concept', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Provision for discount on debtors is calculated on the amount of debtors.',
                'answer' => 'B. after deducting provision for doubtful debts.',
                'explanation' => 'Provision for discount on debtors is calculated after deducting the provision for doubtful debts from the total debtors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'before deducting provision for doubtful debts.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'after deducting provision for doubtful debts.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'before deducting actual debts and provision for doubtful debts.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'after adding actual bad and doubtful debts.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a Real Account?',
                'answer' => 'C. outstanding rent a/c',
                'explanation' => 'Outstanding rent is a representative personal account, not a real account as it represents a liability.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'investments a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'outstanding rent a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'purchases a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Value of goods withdrawn by the proprietor for his personal use should be credited to ____',
                'answer' => 'D. purchases a/c',
                'explanation' => 'Goods withdrawn for personal use are drawings and are credited to purchases account to reduce the cost of goods available for sale.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'capital a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'sales a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'drawings a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'purchases a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is incorrect?',
                'answer' => 'D. outstanding expenses – current asset',
                'explanation' => 'Outstanding expenses are current liabilities, not current assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'good will – intangible asset', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'sundry debtors – current asset', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'loose tools - tangible fixed asset', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'outstanding expenses – current asset', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'M/s Stationery Mart will debit the purchase of stationery to _______',
                'answer' => 'A. purchases a/c',
                'explanation' => 'A stationery mart dealing in stationery will debit purchases account for stationery purchased for resale.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'purchases a/c', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'general expenses a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'stationery a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Small items like, pencils, pens, files, etc. are written off within a year according to ___ concept.',
                'answer' => 'A. Materiality',
                'explanation' => 'The materiality concept allows writing off small items immediately rather than capitalizing them, as their value is immaterial.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Materiality', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Consistency', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Conservatism', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Realization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Business enterprise is separate from its owner according to _____ concept.',
                'answer' => 'C. entity concept',
                'explanation' => 'The entity concept treats the business as a separate legal entity distinct from its owners.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'money measurement concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'matching concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'entity concept', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'dual aspect concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The policy of anticipate no profit and provide for all possible losses arise due to the concept of _____',
                'answer' => 'C. Conservatism',
                'explanation' => 'Conservatism concept dictates that profits should not be anticipated but all possible losses should be provided for.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Consistency', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Disclosure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Conservatism', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Matching', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to which concept, the proprietor pays interest on drawings',
                'answer' => 'C. entity concept',
                'explanation' => 'According to the entity concept, the business is separate from its owner, so interest on drawings is charged to the proprietor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'accrual concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'conservatism concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'entity concept', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'dual aspect concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost concept basically recognizes ____',
                'answer' => 'B. historical cost',
                'explanation' => 'The cost concept states that assets should be recorded at their historical cost (original purchase price).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fair market value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'historical cost', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'realizable value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'replacement cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the Market value of closing Inventory is less than its cost price, inventory will he shown at ____',
                'answer' => 'A. marketable value',
                'explanation' => 'As per conservatism, inventory is valued at cost or market value whichever is lower.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'marketable value', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'fair market value', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Market price of good declined than the cost price. Then the concept that plays a key role is ____',
                'answer' => 'C. Realization',
                'explanation' => 'The realization concept determines when revenue should be recognized, which is key when market prices decline.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Materiality', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'going concern concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Realization', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Consistency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed assets are double the current assets and half the capital. The current assets are Rs.3,00,000 and investments are Rs.4,00,000. Then the current liabilities recorded in balance sheet will be',
                'answer' => 'B. 1,00,000',
                'explanation' => 'Current assets = 3,00,000. Fixed assets = 2 × 3,00,000 = 6,00,000. Capital = 2 × 6,00,000 = 12,00,000. Total assets = 3,00,000 + 6,00,000 + 4,00,000 = 13,00,000. By accounting equation: Capital + Liabilities = Assets. 12,00,000 + CL = 13,00,000. CL = 1,00,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '2,00,000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1,00,000', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '3,00,000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '4,00,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following provide frame work and accounting policies so that the financial statements of different enterprises become comparable.',
                'answer' => 'B. accounting standards',
                'explanation' => 'Accounting standards provide a framework and uniform policies to ensure comparability of financial statements across enterprises.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'business standards', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'accounting standards', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'market standards', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following factor is not considered while selecting accounting policies?',
                'answer' => 'C. Accountancy',
                'explanation' => 'Prudence, substance over form, and materiality are considered when selecting accounting policies, but accountancy is not a factor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prudence', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'substance over form', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accountancy', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Materiality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Debit the receiver & credit the giver is _____ account',
                'answer' => 'A. Personal',
                'explanation' => 'The rule "Debit the receiver, credit the giver" applies to personal accounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Personal', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Real', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nominal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'all the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cash a/c is a ______',
                'answer' => 'A. real a/c',
                'explanation' => 'Cash account is a real account because it represents an asset of the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'real a/c', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Nominal', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Personal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As per accrual concept, which of the followings is not true',
                'answer' => 'C. sales + gross profit = revenue',
                'explanation' => 'Sales plus gross profit does not equal revenue. Gross profit is derived from revenue minus cost of goods sold.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'revenue – expenditure = profit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'revenue – profit = expenditure', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sales + gross profit = revenue', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'revenue = profit + expenditure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. X sold goods to Mr. Y ask Mr. X to keep the goods with him for some time',
                'answer' => 'A. symbolic delivery',
                'explanation' => 'When goods are sold but kept by the seller at the request of the buyer, it is known as symbolic delivery.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'symbolic delivery', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'actual delivery', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'constructive delivery', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If nothing is written about the accounting assumption to be followed it is presumed that',
                'answer' => 'B. they have not been followed',
                'explanation' => 'If no mention is made about accounting assumptions, it is presumed they have not been followed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'they have been followed', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'they have not been followed', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'they are followed to some extent', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital A/c is a _______ A/c.',
                'answer' => 'A. Personal',
                'explanation' => 'Capital account is a personal account as it represents the owner\'s interest in the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Personal', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Real', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nominal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cash A/c is a ________ A/c.',
                'answer' => 'B. Real',
                'explanation' => 'Cash account is a real account as it represents an asset of the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Personal', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Real', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Nominal', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The principle "Debit the receiver and credit the giver" is related to_____',
                'answer' => 'A. personal a/c',
                'explanation' => 'The rule "Debit the receiver, credit the giver" applies to personal accounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal a/c', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'real a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a Real A/c?',
                'answer' => 'A. building a/c',
                'explanation' => 'Building account is a real account as it represents a tangible asset.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'building a/c', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'capital a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'shyam a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rent a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Valuation of stock in accounting follows the principle of cost price or ____ whichever is lower.',
                'answer' => 'C. net realizable value',
                'explanation' => 'Stock is valued at cost or net realizable value, whichever is lower, as per the conservatism principle.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'market price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'average price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'net realizable value', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a nominal Account?',
                'answer' => 'A. outstanding salaries account',
                'explanation' => 'Outstanding salaries account is a representative personal account, not a nominal account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'outstanding salaries account', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'salaries account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'interest paid', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'commission received', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For every debit there will be an equal credit according to',
                'answer' => 'D. dual aspect concept',
                'explanation' => 'The dual aspect concept states that every transaction has two aspects: debit and credit of equal amounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'matching concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cost concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'money measurement concept', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'dual aspect concept', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Historical cost concept requires the valuation of an asset at',
                'answer' => 'A. original cost',
                'explanation' => 'The historical cost concept requires assets to be recorded at their original cost of acquisition.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'original cost', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'replacement value', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'net realizable value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'market value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The comparison of financial statement of one year with that of another is possible only when _______ concept is followed',
                'answer' => 'C. Consistency',
                'explanation' => 'Consistency concept requires using the same accounting methods from year to year, enabling comparison of financial statements.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'going concern', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accrual', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Consistency', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Materiality', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Profit and loss is calculated at the stage of',
                'answer' => 'D. Summarizing',
                'explanation' => 'Profit and loss is determined at the summarizing stage when financial statements are prepared.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Recording', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Posting', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Classifying', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Summarizing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not the main objective of accounting?',
                'answer' => 'D. solving tax disputes with tax authorities',
                'explanation' => 'Solving tax disputes is not a main objective of accounting; it involves systematic recording, ascertaining profit/loss, and financial position.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'systematic recording of transactions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'ascertaining profit or loss', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'ascertainment of financial position', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'solving tax disputes with tax authorities', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The rule debit all expenses and losses and credit all income and gains relates to',
                'answer' => 'C. nominal accounts',
                'explanation' => 'The rule "debit all expenses and losses, credit all incomes and gains" applies to nominal accounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal accounts', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Matching concept means',
                'answer' => 'D. expenses should be matched with the revenue of the period. branch accounts',
                'explanation' => 'The matching concept requires that expenses incurred to generate revenue should be matched with the revenue of the same period.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'assets = capital + liabilities', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'transactions recorded at accrual concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'anticipate no profit but recognize all losses', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'expenses should be matched with the revenue of the period. branch accounts', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When Branch pays expenses for H.O. the following account is debited in the books of the branch _______',
                'answer' => 'B. h.o. a/c is debited',
                'explanation' => 'When branch pays expenses on behalf of head office, the head office account is debited in the branch books.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'expenses is debited', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'h.o. a/c is debited', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'branch is debited', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under the stock and debtor system, Branch A/c is treated as ______',
                'answer' => 'D. real a/c',
                'explanation' => 'Under the stock and debtor system, the Branch Account is treated as a real account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'joint a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'nominal a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'personal a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'real a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Goods are sent to branch at cost plus 20%. If closing stock of the branch is Rs 60,000 at invoice price, Rs ______ will be credited to stock reserve a/c.',
                'answer' => 'A. rs 10000',
                'explanation' => 'Loading = 20/120 × 60,000 = 10,000. Stock reserve = loading on closing stock = 10,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs 10000', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'rs 12000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs 6000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs 12600', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'HO sends goods to branch at 20% profit on invoice price, therefore the percentage of profit on cost comes to ______',
                'answer' => 'B. 25%',
                'explanation' => 'If profit is 20% on invoice price, then cost = 80% of invoice price. Profit on cost = 20/80 = 25%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '15%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '25%', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '33.33%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '20%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'HO sends goods to branch at invoice price after adding 25% on cost price, so profit would be ___ % of invoice price',
                'answer' => 'C. 20%',
                'explanation' => 'If cost = 100, invoice price = 125. Profit on invoice price = 25/125 = 20%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '33.33%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '40%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '20%', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '25%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For finding the amount of sundry expenses paid by the branch, the following a/c should be prepared.',
                'answer' => 'C. petty cash a/c',
                'explanation' => 'Sundry expenses paid by branch are tracked through the petty cash account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'computer a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Creditors', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'petty cash a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Debtors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the opening balance of petty cash is Rs 1000, closing balance is Rs 500 and the petty cash received from HO is Rs 700, then what will be the amount of sundry expenses _____',
                'answer' => 'A. rs 1200',
                'explanation' => 'Sundry expenses = Opening balance + Received - Closing balance = 1000 + 700 - 500 = 1200.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs 1200', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'rs 800', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs 700', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs 500', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'H.O. sent Rs 5000 as petty cash to branch during the year. Opening and closing balances of petty cash was Rs 1400 and Rs 400 respectively. Then petty expenses of the branch during the year will be ______',
                'answer' => 'D. rs 6000',
                'explanation' => 'Petty expenses = Opening + Received - Closing = 1400 + 5000 - 400 = 6000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs 5000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'rs 6400', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs 4600', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs 6000', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following branches, taking into consideration the scope of authority and responsibility, prepares its own independent final accounts?',
                'answer' => 'A. independent branch',
                'explanation' => 'An independent branch has the authority to maintain its own complete set of books and prepare independent final accounts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'independent branch', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'foreign branch', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'dependent branch', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'independent and foreign branch both', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Opening balance of debtors a/c is Rs 1,40,000. Credit sales is Rs 10,74,000 and closing balance of Debtors a/c is Rs 1,90,000. What is the amount of cash collection from the debtors?',
                'answer' => 'A. rs 10,24,000',
                'explanation' => 'Cash collection = Opening debtors + Credit sales - Closing debtors = 1,40,000 + 10,74,000 - 1,90,000 = 10,24,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs 10,24,000', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'rs 8,84,000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs 11,52,000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs 8,42,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods in transit are shown in the balance sheet at ______',
                'answer' => 'A. head office',
                'explanation' => 'Goods in transit appear in the balance sheet of the head office as they have not yet reached the branch.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'head office', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Branch', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'H.O. has sent goods on invoice price worth Rs 2,40,000 which are 25% above cost price. What is the loading element?',
                'answer' => 'C. rs 48000',
                'explanation' => 'If invoice price is 125% of cost, loading = 25/125 × 2,40,000 = 48,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs 60000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'rs 240000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs 48000', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'rs 160000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The adjusting entry for difference between the invoice price and cost price of goods are shown in ________',
                'answer' => 'C. branch adjustment a/c',
                'explanation' => 'The branch adjustment account is used to adjust the loading (difference between invoice price and cost price).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'balance sheet', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'p & l a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'branch adjustment a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Stock and debtors system is generally used when goods are sent to the branch at _____',
                'answer' => 'B. invoice price',
                'explanation' => 'The stock and debtors system is used when goods are sent to the branch at invoice price to track loading.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cost price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'invoice price', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Both', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'H.O. sent goods to branch at invoice price 50% plus on original price. How many percentage of profit will be on Invoice price?',
                'answer' => 'C. 33.33%',
                'explanation' => 'If cost = 100, invoice price = 150. Profit on invoice price = 50/150 = 33.33%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '20%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '25%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '33.33%', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '16.67%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods sent by HO but not received by branch before the end of the year, by debiting it to goods in transit, which account should be credited?',
                'answer' => 'D. branch a/c',
                'explanation' => 'When goods sent by HO are in transit, goods in transit is debited and branch account is credited.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'h.o. a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'trading a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'branch a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If the opening balance of debtors is Rs 16,000 and closing balance is Rs 80,000, cash received from debtors is Rs 35,000 and bad debts is Rs 1,000, then what will be the amount of credit sales?',
                'answer' => 'C. rs 100000',
                'explanation' => 'Credit sales = Closing debtors + Cash received + Bad debts - Opening debtors = 80,000 + 35,000 + 1,000 - 16,000 = 1,00,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs 95000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'rs 105000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs 100000', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'rs 110000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The system of keeping accounts generally adopted by small size branches are:',
                'answer' => 'A. debtors system',
                'explanation' => 'Small branches typically use the debtors system for simplicity in accounting.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'debtors system', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'stock & debtors system', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'wholesale branch system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'final account system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods are supplied by the head office to dependent branches are at:',
                'answer' => 'D. cost or invoice price',
                'explanation' => 'Head office may supply goods to dependent branches either at cost price or at invoice price.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cost price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'invoice price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'market price', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost or invoice price', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Under debtors system which account is prepared by head office to calculate profit or loss of each branch:',
                'answer' => 'C. branch account',
                'explanation' => 'Under the debtors system, the head office prepares a Branch Account to determine each branch\'s profit or loss.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'capital account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debtors account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'branch account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'branch adjustment account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under debtors system depreciation on fixed asset is ________',
                'answer' => 'C. not shown in branch a/c',
                'explanation' => 'Under the debtors system, depreciation on fixed assets is not shown in the branch account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'credited to branch a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debited to branch a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'not shown in branch a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'shown in debtors a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Branch Trading & Profit & Loss A/c is only a _________ account not forming part of the full accounting system.',
                'answer' => 'B. Memorandum',
                'explanation' => 'The Branch Trading & P&L Account is a memorandum account prepared for internal purposes.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Single', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Memorandum', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Double', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In final account system, Branch Trading and Profit & Loss A/c is prepared at ________',
                'answer' => 'C. cost & invoice price',
                'explanation' => 'The final account system prepares the Branch Trading and P&L Account considering both cost price and invoice price.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'invoice price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cost price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost & invoice price', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'market price', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under Final A/c system, the profit or loss made by the branch is determined by preparing',
                'answer' => 'D. branch trading & profit &loss a/c',
                'explanation' => 'Under the final account system, the Branch Trading & Profit & Loss Account is used to determine profit or loss.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'branch stock a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'branch debtors a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'branch adjustment a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'branch trading & profit &loss a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The Branch Account prepared under Final Account System is the nature of:',
                'answer' => 'A. nominal account',
                'explanation' => 'The Branch Account under the final account system is treated as a nominal account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'nominal account', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'personal account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'general account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Dependent branch makes:',
                'answer' => 'C. cash & credit sales',
                'explanation' => 'Dependent branches can make both cash and credit sales, though credit sales may be limited.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash sales only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credit sales only', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash & credit sales', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'instalment sales', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All branch expenses such as rent, salary are paid by H.O in case of:',
                'answer' => 'C. dependent branch',
                'explanation' => 'In the case of a dependent branch, all expenses such as rent and salary are paid by the Head Office.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'independent branch', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'local branch', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'dependent branch', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'foreign branch', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Branch Trading & Profit & Loss A/c is prepared to incorporate all _____',
                'answer' => 'A. revenue items',
                'explanation' => 'Branch Trading & P&L Account incorporates all revenue items for the branch.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'revenue items', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'capital items', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'asset items', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'past items', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The difference between goods sent by H.O. and received by branch is known as _______',
                'answer' => 'A. goods in transit',
                'explanation' => 'The difference between goods sent by HO and received by branch is called goods in transit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'goods in transit', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'goods in warehouse', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'goods in production', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'goods in go-down', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The stock reserve for unrealized profit will be ________ to the H.O profit & Loss A/C',
                'answer' => 'D. not shown',
                'explanation' => 'Stock reserve for unrealized profit is not directly shown in the HO Profit & Loss Account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Debited', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Credited', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'first credited then debited', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'not shown', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '____________ account is prepared to adjust the loads included in the value of opening stock and closing stock.',
                'answer' => 'B. branch adjustment',
                'explanation' => 'Branch adjustment account is prepared to adjust the loading in opening and closing stock.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'branch stock', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'branch adjustment', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'stock reserve', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'branch p&l', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '____________ account shows the shortage or surplus of stock.',
                'answer' => 'B. branch stock',
                'explanation' => 'Branch stock account shows any shortage or surplus of stock at the branch.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'branch adjustment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'branch stock', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'goods sent to branch', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'branch p&l', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The profit included in surplus or shortage of stock is transferred to ______ account',
                'answer' => 'C. branch adjustment',
                'explanation' => 'Profit on surplus or shortage of stock is transferred to the branch adjustment account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'branch stock', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'branch expenses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'branch adjustment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'branch p&l', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The balance of branch adjustment account is transferred to _________ account',
                'answer' => 'B. branch p&l',
                'explanation' => 'The balance of branch adjustment account is transferred to the branch profit and loss account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'branch stock', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'branch p&l', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'branch debtors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'branch expenses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An ordinary partnership business can have:',
                'answer' => 'B. not more than 20 partners.',
                'explanation' => 'An ordinary partnership business can have a maximum of 20 partners (10 for banking businesses).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'not more than 50 partners', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'not more than 20 partners.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'any number of partners.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'any number than 2 partners.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the absence of an agreement profit and loss are divided by partners in the ratio of:',
                'answer' => 'B. Equally',
                'explanation' => 'In the absence of an agreement, profits and losses are shared equally among partners.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Equally', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'time devoted by each partners', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the absence of an agreement, Interest on loan advanced by the partner to the firm is allowed at the rate of:',
                'answer' => 'A. 6%',
                'explanation' => 'In the absence of an agreement, interest on a partner\'s loan to the firm is allowed at 6% per annum.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '6%', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '5%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '12%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '9%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Current accounts of the partners should be opened when the capitals are:',
                'answer' => 'B. Fixed',
                'explanation' => 'Under the fixed capital method, current accounts are maintained to record transactions other than capital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fluctuating', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fixed', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'either fixed or fluctuating', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Investment in partnership is made by introducing:',
                'answer' => 'C. cash or non - cash assets',
                'explanation' => 'A partner can invest in a partnership through cash or non-cash assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'none - cash assets', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash or non - cash assets', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Partnership is formed by the partners by:',
                'answer' => 'C. written or oral',
                'explanation' => 'A partnership may be formed through a written agreement (partnership deed) or an oral agreement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'written agreement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'oral agreement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'written or oral', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Any partner who invests in the business but does not take active part in the business is:',
                'answer' => 'B. sleeping partner',
                'explanation' => 'A sleeping partner contributes capital but does not take an active part in the business operations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'secret partner', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'sleeping partner', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'active partner', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'nominal partner', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The written agreement of partnership is called:',
                'answer' => 'A. partnership deed',
                'explanation' => 'The written agreement that outlines the terms of a partnership is called a partnership deed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'partnership deed', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'articles of association', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'memorandum of association', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'certificate of incorporation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under fixed capital methods, profit will be credited to:',
                'answer' => 'C. current a/c',
                'explanation' => 'Under the fixed capital method, profits are credited to the partner\'s current account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'capital account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Drawings', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'current a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'profit & loss', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The members of partnership firm are individually called as:',
                'answer' => 'C. Partner',
                'explanation' => 'Members of a partnership firm are individually known as partners.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Director', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Investor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Partner', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Manager', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Liability of partners in a partnership business is:',
                'answer' => 'B. un-limited',
                'explanation' => 'Partners in a general partnership have unlimited liability for the firm\'s debts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Limited', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'un-limited', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'limited & unlimited', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital of the partners are maintained by:',
                'answer' => 'C. by any two above methods',
                'explanation' => 'Partners\' capital can be maintained either by the fixed capital method or the fluctuating capital method.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fixed capital method', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'fluctuating capital methods', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'by any two above methods', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of them.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Drawings of the partners are:',
                'answer' => 'D. debited to capital a/c',
                'explanation' => 'Drawings made by partners are debited to the capital account (or current account under the fixed capital method).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'debited to profit & loss a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credited to profit & loss a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'credited to capital a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'debited to capital a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A partner has to pay interest on drawings what is the entry in the personal A/c of the partner?',
                'answer' => 'D. debit partners current a/c',
                'explanation' => 'Interest on drawings is debited to the partner\'s current account as it reduces the partner\'s claim.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'credit partners capital a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credit partners current a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'debit the partners current a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'debit partners current a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Salary paid to partner should be:',
                'answer' => 'D. none of above',
                'explanation' => 'Salary paid to a partner is debited to Profit & Loss Appropriation Account, not to the current account directly.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'debited to his current a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credited to his current a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'credited to profit & loss appropriation a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Interest on capital Account:',
                'answer' => 'C. debit to profit & loss and credited to partners capital a/c',
                'explanation' => 'Interest on capital is debited to Profit & Loss Appropriation Account and credited to the partner\'s capital (or current) account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'debited to profit & loss a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credit to profit & loss a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'debit to profit & loss and credited to partners capital a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'only credited to partners capital a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of admission of a new partner the firm is:',
                'answer' => 'A. dissolved',
                'explanation' => 'With the admission of a new partner, the old partnership is dissolved and a new partnership comes into existence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Dissolved', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Continued', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'not effected', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 're-organized', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of admission an incoming partner contributes as goodwill:',
                'answer' => 'C. may or may not pay cash for goodwill',
                'explanation' => 'An incoming partner may contribute goodwill in cash or may not, depending on the partnership agreement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'in cash', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'does not pay cash', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'may or may not pay cash for goodwill', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goodwill is valued as two years purchase of the average profits of three previous years are Rs. 15000, the value of goodwill be:',
                'answer' => 'B. rs. 30000',
                'explanation' => 'Goodwill = Average profit × Years of purchase = 15,000 × 2 = 30,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs. 15000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'rs. 30000', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'rs. 20000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs. 50000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Value of goodwill agreed upon Rs. 30000 on C, S admission and allowing him 1/4 share of total profit Goodwill is brought in cash, the amount of goodwill be as:',
                'answer' => 'B. rs. 7500',
                'explanation' => 'New partner\'s share of goodwill = 30,000 × 1/4 = 7,500.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs. 30000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'rs. 7500', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'rs. 150000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs. 120000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goodwill of the firm is valued Rs. 30000. C an incoming partner purchase 1/4 share of total profit Goodwill be raised in the books.',
                'answer' => 'A. rs. 30000',
                'explanation' => 'When goodwill is raised in the books, the full value of goodwill (30,000) is recorded.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'rs. 30000', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'rs. 7500', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'rs. 120000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'rs. 7000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An incoming partner pays his share of goodwill in cash, and profit sharing ration of old partner is changed, Goodwill be distributed among old partners:',
                'answer' => 'C. according to sacrifice ratio',
                'explanation' => 'Goodwill brought in by the new partner is distributed among old partners in their sacrificing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'as their old profit ratio', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'according to new ration', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'according to sacrifice ratio', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of admission of a new partner, general reserve is:',
                'answer' => 'B. credited to capital of old partners',
                'explanation' => 'General reserve is credited to the capital accounts of the old partners in their profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'debited to capital of old partners', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credited to capital of old partners', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'allowed to remain is balance sheet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'debited to current account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A new partner may be admitted to a partnership:',
                'answer' => 'A. with the consent of all partners',
                'explanation' => 'A new partner can be admitted only with the consent of all existing partners.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'with the consent of all partners', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'with the consent of two third of old partners', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'with the consent of any one of the partners', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'without consent of old partners', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of a new partner Goodwill:',
                'answer' => 'C. belongs only to the old partner who have credited it',
                'explanation' => 'Goodwill at the time of new partner admission belongs to the old partners who have earned it.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'belongs to all partners, new and old', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'belongs only to the new partners who is going to be admitted', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'belongs only to the old partner who have credited it', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the revaluation account a decrease in the value of plant and machinery:',
                'answer' => 'A. appears on the debit side',
                'explanation' => 'A decrease in asset value is a loss and appears on the debit side of the revaluation account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'appears on the debit side', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'appears on the credit side', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'appears on the debit side of good will account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'does not appear at all', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the revaluation account an increase in the value of land and building:',
                'answer' => 'B. appears on the credit side',
                'explanation' => 'An increase in asset value is a gain and appears on the credit side of the revaluation account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'appears on the debit side', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'appears on the credit side', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'appears on the credit side of good will account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'does not appear at all', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The partnership may come to an end due to the:',
                'answer' => 'D. all of the above',
                'explanation' => 'A partnership may end due to the death, insolvency of a partner, or by giving notice.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'death of a partner', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'insolvency of partner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'by giving notice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'all of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In case of retirement of a partner full good will is credited to the accounts of:',
                'answer' => 'A. all partners',
                'explanation' => 'On retirement, goodwill is credited to all partners in their old profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all partners', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'only retiring partner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'only remaining partner', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Revaluation account is operated to find out gain or loss at the time of:',
                'answer' => 'D. all of above',
                'explanation' => 'Revaluation account is prepared at the time of admission, retirement, or death of a partner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'admission of a partner', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'retirement of a partner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'death of a partner', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'all of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Partners equity is effected due to:',
                'answer' => 'D. all of above',
                'explanation' => 'Partners\' equity is affected at the time of admission, retirement, or death of a partner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'retirement of a partner', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'admission of a partner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'death of a partner', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'all of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The accounting procedure at the retirement of partner is valued:',
                'answer' => 'D. all of above',
                'explanation' => 'At retirement, assets and liabilities are revalued, goodwill is ascertained, and the amount due to the retiring partner is calculated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'revaluation of assets and liabilities', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'ascertaining his share of goodwill', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'finding the amount due to him', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'all of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If the remaining partner want to continue the business, after the retirement of a partner, a new partnership agreement:',
                'answer' => 'A. Necessary',
                'explanation' => 'A new partnership agreement is necessary when remaining partners want to continue after a partner\'s retirement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Necessary', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'not necessary', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Optioned', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An account operated to ascertain the loss or gain at the death of a partner is called:',
                'answer' => 'B. revaluation account',
                'explanation' => 'A revaluation account is prepared to ascertain loss or gain at the death of a partner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'realization account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'revaluation account', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'execution account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'deceased partner a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Amount due to outgoing partner is shown in the balance sheet as his:',
                'answer' => 'D. Loan',
                'explanation' => 'The amount due to an outgoing partner is shown as a loan in the balance sheet until it is paid.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Liability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Asset', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Loan', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The loss or gain an account of revaluation at the time of retirement of a partner is shared by:',
                'answer' => 'C. all partners',
                'explanation' => 'Revaluation profit or loss at the time of retirement is shared by all partners in their old profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'remaining partners', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'retiring partner', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'all partners', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'On the retirement of a partner any reserve should be transferred to the capital account of:',
                'answer' => 'A. all partners in the old profit sharing ratio',
                'explanation' => 'Reserves are transferred to the capital accounts of all partners in their old profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all partners in the old profit sharing ratio', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'remaining partners in the new profit sharing ratio', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'neither the retiring partner, nor the remaining partner', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Retirement or death of a partner.',
                'answer' => 'A. is dissolution of partnership agreement',
                'explanation' => 'Retirement or death of a partner results in the dissolution of the existing partnership agreement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'is dissolution of partnership agreement', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'is dissolution of a firm', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'may or may not be a dissolution of partnership agreement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If all the partners, but one are insolvent it is:',
                'answer' => 'B. dissolution of firm',
                'explanation' => 'If all partners except one are insolvent, the firm is dissolved.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'dissolution of an agreement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'dissolution of firm', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'may or may not cause dissolution', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If all the partners, but one, are solvent it is:',
                'answer' => 'B. dissolution of firm',
                'explanation' => 'If all partners except one are solvent... Actually, if all but one are solvent, it may still lead to dissolution of the firm.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'dissolution of partnership agreement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'dissolution of firm', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'may or may not cause dissolution', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of dissolution:',
                'answer' => 'C. non cash assets are transferred to realization a/c',
                'explanation' => 'At the time of dissolution, all non-cash assets are transferred to the realization account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all the assets are transferred to realization a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'only current assets are transferred to realization a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'non cash assets are transferred to realization a/c', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'only liquid and current asset are transferred to realization a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of dissolution non - cash assets are credited with:',
                'answer' => 'B. book value',
                'explanation' => 'At the time of dissolution, non-cash assets are credited to the realization account at their book value.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'market value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'book value', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'as the agreed amount among the partners', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost or market whichever is low', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a partner takes over an asset of the firm, his capital account:',
                'answer' => 'A. will be debited with the amount as agreed',
                'explanation' => 'If a partner takes over an asset, his capital account is debited with the agreed value.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'will be debited with the amount as agreed', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'will be credited with the market value of the asset', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'will be debited with book value of the asset', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Loss on realization is distributed among partners:',
                'answer' => 'A. according to profit and loss ratio',
                'explanation' => 'Loss on realization is distributed among partners in their profit and loss sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'according to profit and loss ratio', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'according to capital ratio', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'as decided among them', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Loss on realization is:',
                'answer' => 'A. debited to partners capital a/c',
                'explanation' => 'Loss on realization is debited to the partners\' capital accounts in their profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'debited to partners capital a/c', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'credited to partners capital a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'debited to realization a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'credited to realization a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When all partners are insolvent creditors will be:',
                'answer' => 'B. paid rate ably',
                'explanation' => 'When all partners are insolvent, creditors are paid rateably (proportionately) from the available assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'paid fully', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'paid rate ably', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'taken over by the partners', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'paid by government', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The persons who have entered into a partnership business are individually called:',
                'answer' => 'A. realization a/c',
                'explanation' => 'The persons who have entered into a partnership business are individually called partners, not realization account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'realization a/c', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'partners capital a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sundry debtors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'provision for bad debts a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The persons who have entered into a partnership business are individually called:',
                'answer' => 'C. Partners',
                'explanation' => 'The persons who have entered into a partnership business are individually called partners.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Vender', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Agents', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Partners', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'a firm', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If no provision is made in agreement regarding the duration of the partnership:',
                'answer' => 'B. partnership at will',
                'explanation' => 'A partnership with no fixed duration is called a partnership at will.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'limited partnership', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'partnership at will', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'None', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'particular partnership', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A person who receives a share of profits from one of the regular partner is called:',
                'answer' => 'D. sub - partner',
                'explanation' => 'A person who receives a share of profits from a regular partner is called a sub-partner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'secret partner', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Quasi', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'partner in profit only', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sub - partner', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The agreement among partners which set out the terms on which they had agreed to form a partnership is called:',
                'answer' => 'A. partnership deed',
                'explanation' => 'A partnership deed is the written agreement that sets out the terms of partnership.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'partnership deed', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'partnership at will', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'none of these', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'arbitration clause', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Every partner has a right to be consulted in all matters affecting the business of:',
                'answer' => 'B. Partnership',
                'explanation' => 'Every partner has the right to be consulted in all matters affecting the partnership business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'sole-tradership', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Partnership', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Jsc', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'both (a) and (b)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For the firm interest on drawing is:',
                'answer' => 'B. Income',
                'explanation' => 'Interest on drawings is income for the firm as it charges the partner for drawings made.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expense', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Income', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Liability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A credit balance on a partner\'s current A/c is.',
                'answer' => 'B. part of capital',
                'explanation' => 'A credit balance on a partner\'s current account is part of the partner\'s capital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fixed capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'part of capital', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'a current asset', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'long - term liability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Old profit sharing ratio minus new profit sharing ration is equal to:',
                'answer' => 'A. sacrificing ratio',
                'explanation' => 'Sacrificing ratio = Old profit-sharing ratio - New profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'sacrificing ratio', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'ratio of gain', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'capital ratio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A is drawing Rs. 500 regularly on the 16th of every month, he will have to pay interest in a year on Rs. 6000 for the total period of @ given rate of interest):',
                'answer' => 'B. 6 months',
                'explanation' => 'When drawings are made on the 16th of each month, the average period is 6 months (monthly drawings mid-month).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '5 months', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '6 months', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '7 months', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '12 months', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For any decrease in the value of liability, revaluation A/c is to be:',
                'answer' => 'B. Credited',
                'explanation' => 'A decrease in liability is a gain, so the revaluation account is credited.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Debited', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Credited', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'both (cr.) & (dr.)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'neither (dr.) & (cr.)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Revaluation A/c is a:',
                'answer' => 'D. nominal a/c',
                'explanation' => 'Revaluation account is a nominal account as it records gains and losses from revaluation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'real a/c', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'personal a/c', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash a/c', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'nominal a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When goodwill is brought in cash by new partner, method is known as:',
                'answer' => 'A. premium method',
                'explanation' => 'When goodwill is brought in cash by the new partner, it is called the premium method.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'premium method', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'revaluation method', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'memorandum revaluation method', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Section 37 of partnership act provided interest on the amount left by retiring or decreased partner at:',
                'answer' => 'C. 6%',
                'explanation' => 'Section 37 of the Partnership Act provides interest at 6% on the amount left by a retiring or deceased partner.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '5%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '10%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '6%', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'bank rate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a partner dies, firm will receive the:',
                'answer' => 'D. full amount of policy',
                'explanation' => 'When a partner dies, the firm receives the full amount of the joint life insurance policy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1/2 amount of policy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1/4 amount of policy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '3/4 amount of policy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'full amount of policy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'At the time of dissolution all the assets of firm are transferred to the realization A/c:',
                'answer' => 'B. book value',
                'explanation' => 'At dissolution, assets are transferred to the realization account at their book values.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'market value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'book value', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'cost value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'bale value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Balance of realization A/c is transferred to the capital A/c of the partners in:',
                'answer' => 'B. profit sharing ratio',
                'explanation' => 'The balance of the realization account is transferred to partners\' capital accounts in their profit-sharing ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'capital ratio', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'profit sharing ratio', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'interest ratio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Equally', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When an asset is acquired on hire purchase system, the asset account is debited with _______ of the assets in the books of the hire purchaser.',
                'answer' => 'B. cash price',
                'explanation' => 'Under the hire purchase system, the asset account is debited with the cash price (not the hire purchase price).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cash price', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'instalment price', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the firm stops making repayments and the goods or assets are taken away from them as a result, this is known as:',
                'answer' => 'C. Repossession',
                'explanation' => 'When goods are taken back by the seller due to default in payments, it is called repossession.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cancellation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Forfeiture', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Repossession', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Annulment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'On the balance sheet of a company, the value of the asset bought through hire purchase will appear as:',
                'answer' => 'D. cost less depreciation to date',
                'explanation' => 'Assets bought through hire purchase appear at cost less depreciation to date in the balance sheet.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cost less depreciation to date less amount owing on hire purchase less interest owing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cost less amounts owing on hire purchase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost less depreciation to date less amount owing on hire purchase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost less depreciation to date', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The depreciation on an asset purchased through hire purchase should be:',
                'answer' => 'B. based on the cost price of the asset only',
                'explanation' => 'Depreciation on hire purchase assets is based on the cash price (cost price) of the asset.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'should be straight line only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'based on the cost price of the asset only', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'based on the total cost including interest', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'no depreciation should be provide until the final payment is made', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The interest charged on the hire purchase should appear in the profit and loss account in what manner?',
                'answer' => 'B. the interest charged in that period only should be included',
                'explanation' => 'Only the interest relating to the current accounting period should be charged to the profit and loss account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the total interest levied should be divided equally over the total period the for purchase agreement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the interest charged in that period only should be included', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'interest should instead be capitalised on the balance sheet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'interest should be apportioned in proportion to the repayment totals', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Ownership of goods under hire purchase agreement is transferred at the time of:',
                'answer' => 'C. payment of last instalment',
                'explanation' => 'Ownership is transferred to the hirer only upon payment of the last installment under a hire purchase agreement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'payment of down payment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'payment of first instalment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'payment of last instalment', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following does not give a difference between a hire purchase and a normal purchase?',
                'answer' => 'C. quality of asset purchased',
                'explanation' => 'The quality of the asset purchased is not a distinguishing factor between hire purchase and normal purchase.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'timing of payment for asset', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'legal ownership of asset', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'quality of asset purchased', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'total cost of asset.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The act of buying an asset without having to make full payment in the immediate future is known as:',
                'answer' => 'A. hire purchase',
                'explanation' => 'Hire purchase allows buying an asset by paying in installments over time without full immediate payment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'finance lease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'operating lease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sale and leaseback', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The amount of interest is credited by the buyer to ________',
                'answer' => 'B. hire vendor account',
                'explanation' => 'Interest is credited to the hire vendor account by the buyer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'hire vendor account', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'interest account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cash account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The depreciation in the books of buyer is charged on _________',
                'answer' => 'D. cash price',
                'explanation' => 'Depreciation is charged on the cash price of the asset in the books of the buyer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'market price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'total instalment amount', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cash price', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Hirer charges depreciation on:',
                'answer' => 'B. cash price',
                'explanation' => 'The hirer charges depreciation on the cash price of the asset.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cash price', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'lower of the two', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is transferred to Hirer under hire purchase system:',
                'answer' => 'B. possession of asset',
                'explanation' => 'Under hire purchase, only possession (not ownership) is transferred to the hirer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'ownership of assets', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'possession of asset', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'ownership and possession of asset', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hire Purchase Act is passed in the year',
                'answer' => 'C. 1972',
                'explanation' => 'The Hire Purchase Act was passed in 1972.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1932', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1956', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '1972', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '1872', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Sale of Goods Act is applicable in:',
                'answer' => 'A. credit purchases',
                'explanation' => 'The Sale of Goods Act is applicable to credit purchases.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'credit purchases', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'cash purchases', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash sales', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under which system, ownership is transferred on payment of final installment',
                'answer' => 'A. installment system',
                'explanation' => 'Under the installment system, ownership is transferred upon payment of the final installment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'installment system', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'credit system', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'hire purchase system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cash system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under hire purchase system the buyer is called _________',
                'answer' => 'C. hire vendor',
                'explanation' => 'Under hire purchase, the buyer is called the hirer, and the seller is called the hire vendor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Buyer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hirer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'hire vendor', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'debtor.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under hire purchase system who has the right of sell __________',
                'answer' => 'C. hire vendor',
                'explanation' => 'The hire vendor (seller) has the right to sell the goods under a hire purchase agreement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Buyer', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hirer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'hire vendor', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Debtor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under hire purchase system, the agreement can be _________',
                'answer' => 'C. Terminated',
                'explanation' => 'A hire purchase agreement can be terminated by the hirer by returning the goods.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Renewed', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Registered', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Terminated', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'endorsed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Installment system is governed by _______',
                'answer' => 'B. sale of goods act',
                'explanation' => 'The installment system is governed by the Sale of Goods Act.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase act', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'sale of goods act', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'installment act', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'properties registration act', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under hire purchase system, the retail price of the articles is called ________',
                'answer' => 'C. retail price',
                'explanation' => 'The retail price of articles under hire purchase is called the retail price.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Mrp', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'wholesale price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'retail price', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'cash price', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The advance amount under hire purchase system is called __________',
                'answer' => 'D. down payment',
                'explanation' => 'The initial advance payment under hire purchase is called the down payment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'retail price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Interest', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'down payment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Under hire purchase system, interest is calculated on _______',
                'answer' => 'D. outstanding balance.',
                'explanation' => 'Under the hire purchase system, interest is calculated on the outstanding balance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'hire purchase price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mrp', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'outstanding balance.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If the hire purchaser fails to make payment of any installment, it is called _______',
                'answer' => 'A. Default',
                'explanation' => 'Failure to make payment of an installment is called default.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Default', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Repossession', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sale', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Purchase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the hire vendor may take away all the goods on which there is default of installment it is called____________',
                'answer' => 'C. complete repossession',
                'explanation' => 'Taking away all goods due to default is called complete repossession.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Repossession', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'partial repossession', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'complete repossession', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'purchase.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The hire vendor takes away only a portion of the goods on which there is default of Installments it is called _________',
                'answer' => 'B. partial repossession',
                'explanation' => 'Taking away only a portion of goods due to default is called partial repossession.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Repossession', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'partial repossession', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'complete repossession', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Purchase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the books of hirer, for payment of installment hire vendor account will be ________',
                'answer' => 'A. Debited',
                'explanation' => 'When installment is paid, the hire vendor account is debited in the books of the hirer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Debited', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Credited', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rectified', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reversed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the books of hirer, for interest due at the end of the year hire vendor account will be _______',
                'answer' => 'B. Credited',
                'explanation' => 'For interest due, the hire vendor account is credited in the books of the hirer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Debited', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Credited', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Rectified', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Reversed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the books of Hirer, the interest and depreciation account will be transferred to ______.',
                'answer' => 'B. p & l account',
                'explanation' => 'Interest and depreciation accounts are transferred to the profit and loss account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'trading account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'p & l account', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'p & l appropriation account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'balance sheet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Nature of hire purchase agreement is __________.',
                'answer' => 'C. option to buy',
                'explanation' => 'A hire purchase agreement gives the hirer an option to buy the asset at the end of the term.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'agreement of sale', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'option to transfer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'option to buy', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'option to sell', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of Hire-Purchase the total sum payable by the hire-purchaser as per terms in order to complete the transactions is',
                'answer' => 'C. hire-purchase price',
                'explanation' => 'The total sum payable under a hire purchase agreement is called the hire-purchase price.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'net cash price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'net hire-purchase charges', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'hire-purchase price', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'cash price instalment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under ______ system the buyer does not get ownership of goods immediately',
                'answer' => 'B. hp',
                'explanation' => 'Under the hire purchase (HP) system, ownership is not transferred immediately.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Installment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Hp', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'installment and hp', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________ means the price at which the goods can be purchased by the hirer for ready cash.',
                'answer' => 'C. cash price',
                'explanation' => 'Cash price is the price at which goods can be purchased for immediate cash payment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hp price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'installment price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash price', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'down payment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________ is the initial payment made at the time of signing the hire purchase agreement',
                'answer' => 'D. down payment',
                'explanation' => 'The initial payment made when signing the hire purchase agreement is called the down payment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hp price', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'installment price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash price', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'down payment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The difference between hire purchase price and the cash price is called ______',
                'answer' => 'A. hire charges',
                'explanation' => 'The difference between the hire purchase price and cash price represents the hire charges (interest).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire charges', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'cost of the asset', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'installment price', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cash price', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In order to deal with the re possession the hire vendor operates an account called _______',
                'answer' => 'C. goods repossessed account',
                'explanation' => 'The hire vendor operates a Goods Repossessed Account to deal with repossessed goods.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'asset account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'goods account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'goods repossessed account', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'none of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Hire Purchase price =',
                'answer' => 'B. cash price + total interest',
                'explanation' => 'Hire purchase price = Cash price + Total interest (hire charges).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash price + down payment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cash price + total interest', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'cash price', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sum of total instalments', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cash Price =',
                'answer' => 'A. hire purchase price - total interest',
                'explanation' => 'Cash price = Hire purchase price - Total interest.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase price - total interest', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'down payment in cash', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'down payment + interest', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is false:',
                'answer' => 'C. a shareholder is the agent of the company',
                'explanation' => 'A shareholder is not an agent of the company; they are owners of the company.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a company is a legal entity quite distinct from its members', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'a company can buy its own share', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'a shareholder is the agent of the company', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'same person can agent and creditor of the company', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are the characteristics of a company',
                'answer' => 'C. a company is a separate body can sue and be sued in its own name',
                'explanation' => 'A company is a separate legal entity that can sue and be sued in its own name.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'liability of the members is limited up to the face value of shares held by them', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'it is a voluntary association of persons', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'a company is a separate body can sue and be sued in its own name', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'perpetual succession', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Share application and allotment account is a:',
                'answer' => 'A. personal account',
                'explanation' => 'Share application and allotment account is a personal account as it represents amounts due from/to applicants.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'personal account', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'real account', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'nominal account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Securities premium account is shown on the liabilities side of the balance sheet under the head:',
                'answer' => 'B. reserves and surplus',
                'explanation' => 'Securities premium account is shown under Reserves and Surplus on the liabilities side of the balance sheet.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'share capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'reserves and surplus', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'current liabilities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'non-current liabilities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The portion of the authorized capital which can be called-up only on the liquidation of the company is called',
                'answer' => 'B. reserve capital',
                'explanation' => 'Reserve capital is the portion of authorized capital that can only be called up on liquidation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'authorized capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'reserve capital', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'issued capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'called up capital', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is false:',
                'answer' => 'C. shares can be partly paid up',
                'explanation' => 'Shares cannot be partly paid up when buying back; this statement is false in the context of buy-back rules.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'buy back must be authorized by articles of company', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'a special resolution must be passed for buy back', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'shares can be partly paid up', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'the ratio of debt owed by the company is not more than twice the capital and its', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If shares are bought back out of free reserves then a sum equal to nominal value of the shares so bought back is transferred to:',
                'answer' => 'B. capital redemption reserve account (crr)',
                'explanation' => 'When shares are bought back out of free reserves, an amount equal to the nominal value is transferred to Capital Redemption Reserve Account.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'capital reserve account', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'capital redemption reserve account (crr)', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'general reserve account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'statutory reserve account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Maximum buy back limit in any year is ______ of total paid up equity capital and free reserves.',
                'answer' => 'A. 25%',
                'explanation' => 'The maximum buy-back limit in any financial year is 25% of total paid-up equity capital and free reserves.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '25%', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '10%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '20%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'no limit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is false:',
                'answer' => 'B. bonus shares can be issued out revaluation profit',
                'explanation' => 'Bonus shares cannot be issued out of revaluation profits; this statement is false.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'bonus issue is made out of free reserves or securities premium collected in cash only', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'bonus shares can be issued out revaluation profit', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'no bonus issue shall be made within 12 months of any public or right issue', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'company can issue bonus shares in any ratio.', 'is_correct' => 0],
                ]
            ],
        ];

        // 6. Insert questions and link to exam
        foreach ($questions as $index => $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert options
            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Link question to exam
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Financial Accounting Exit Exam created with ' . count($questions) . ' questions.');
    }
}

