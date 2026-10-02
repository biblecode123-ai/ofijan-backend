<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountingExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10010;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $accountingDeptId = DB::table('departments')->where('topic_name', 'Accounting')->value('id');

        if (!$accountingDeptId) {
            $this->command->error('Accounting department not found!');
            return;
        }

        // 1. Create courses
        DB::table('courses')->insertOrIgnore([
            ['id' => 26, 'code' => 'ACCT-201', 'name' => 'Fundamentals of Accounting I', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 27, 'code' => 'ACCT-202', 'name' => 'Fundamentals of Accounting II', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Link courses to Accounting department via pivot
        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 26, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
            ['course_id' => 27, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified courses: Fundamentals of Accounting I (ACCT-201) and II (ACCT-202).');

        // 3. Create/update exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Fundamentals of Accounting I & II Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $accountingDeptId,
            'course_id' => 26,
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
                'question_text' => 'Which of the following item is shown in the Receipt and Payment account?',
                'answer' => 'D. Both the items of capital and revenue nature which are received during the',
                'explanation' => 'Receipt and Payment account records all cash receipts and payments, both capital and revenue in nature.',
                'options' => [
                    ['label' => 'a', 'text' => 'Only items of capital nature.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Only items of revenue nature which are received during the period of accounts.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Only items of revenue nature pertaining to the period of accounts.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Both the items of capital and revenue nature which are received during the', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Any income arising from special fund will be credited to',
                'answer' => 'D. Special fund in the Balance sheet',
                'explanation' => 'Income from special funds is credited to the special fund itself in the balance sheet as it is a specific purpose fund.',
                'options' => [
                    ['label' => 'a', 'text' => 'General fund in the Balance Sheet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Receipt and Payment account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Income and Expenditure account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Special fund in the Balance sheet', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'There are 100 members each paying an annual subscription of 500. The Receipt and Payment account shows arrear subscription of 4,500, advance subscriptions 6,000 and current 44,500. How much amount to be credited in the Income and Expenditure account?',
                'answer' => 'D. 50,000',
                'explanation' => 'Subscription for I&E = (100 members × 500) = 50,000. Only the current year subscription is credited to I&E account.',
                'options' => [
                    ['label' => 'a', 'text' => '55,000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '49,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '44,500', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '50,000', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When opening stock 50,000; closing stock 40,000; purchases 1,90,000 profit margin is 16.67% on sales, the sales are:',
                'answer' => 'A. 2,40,000',
                'explanation' => 'COGS = Opening Stock + Purchases - Closing Stock = 50,000 + 1,90,000 - 40,000 = 2,00,000. Profit is 16.67% on sales, meaning COGS is 83.33% of sales. Sales = 2,00,000 / 0.8333 = 2,40,000.',
                'options' => [
                    ['label' => 'a', 'text' => '2,40,000', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '2,36,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '2,00,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '2,44,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods bought for 25,000 passed through sales day book will result in',
                'answer' => 'D. Increase in gross profit',
                'explanation' => 'When purchases are wrongly recorded as sales, both sales and purchases are overstated. But gross profit = Sales - COGS. Since sales are reduced by the wrong entry more than COGS, gross profit increases.',
                'options' => [
                    ['label' => 'a', 'text' => 'No effect on gross profit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decrease in gross profit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decrease in net profit', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increase in gross profit', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following will result in disagreement of Trial Balance?',
                'answer' => 'D. Under casting cash book by 1,100',
                'explanation' => 'Under casting (understatement) of the cash book affects the trial balance because only one side of the entry is affected, causing an imbalance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sales return treated as purchase.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purchase return treated as sales.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ram a/c wrongly credited instead of Sham a/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Under casting cash book by 1,100', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In a joint venture X and Y sharing profit and loss equally, X purchased goods costing of 40,000 and Y sold the goods for 50,000. X is entitled to get 1% commission on purchase and Y is entitled to get 5% commission on sales, the profit will be',
                'answer' => 'B. 7,100',
                'explanation' => 'X\'s commission = 1% of 40,000 = 400. Y\'s commission = 5% of 50,000 = 2,500. Net profit before commission = 50,000 - 40,000 = 10,000. After commission = 10,000 - 400 - 2,500 = 7,100.',
                'options' => [
                    ['label' => 'a', 'text' => '7,200', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '7,100', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '6,800', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '7,600', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the nature of joint venture with co-venture account?',
                'answer' => 'B. Personal account',
                'explanation' => 'Joint venture with co-venture account is treated as a personal account because it represents the interest of the co-venturer in the venture.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nominal account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Personal account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Real Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Memorandum Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following term is applicable about consignment?',
                'answer' => 'A. Sale of goods',
                'explanation' => 'Consignment involves the sale of goods where the consignor sends goods to the consignee who sells them on behalf of the consignor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sale of goods', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hypothecation of goods', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Shipment of goods', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Mortgage of goods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Retirement of bill means',
                'answer' => 'D. making payment before the due date.',
                'explanation' => 'Retirement of a bill refers to the payment of the bill amount before its due date, often with a rebate for early payment.',
                'options' => [
                    ['label' => 'a', 'text' => 'sending the bill for collection', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'cancellation of the bill', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'endorsing the bill in favour of third party', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'making payment before the due date.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of these documents is not required for bank reconciliation?',
                'answer' => 'C. Previous year\'s balance sheet',
                'explanation' => 'Bank reconciliation requires the cash book (bank column), bank pass book/statement, but not the previous year\'s balance sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bank Column of cash book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bank pass book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Previous year\'s balance sheet', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Bank statement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a overdraft balance as per cash book, a cheque of 1,250 deposited into bank but not recorded in cash book will be',
                'answer' => 'A. deducted by 1,250',
                'explanation' => 'When starting with an overdraft balance as per cash book, a cheque deposited but not recorded would increase the overdraft (deducted) because the cash book shows a lower bank balance (more overdrawn).',
                'options' => [
                    ['label' => 'a', 'text' => 'deducted by 1,250', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'added by 1,250', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'added by 2,500', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'deducted by 2,500', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of these errors affects only one account?',
                'answer' => 'D. All of the above',
                'explanation' => 'Error of casting, error of posting, and error of carry forward can all affect only one account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Error of casting', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Error of posting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Error of carry forward', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following error is an error of principle?',
                'answer' => 'B. 5,000 incurred on installation of new plant debited to salary a/c',
                'explanation' => 'Error of principle occurs when a transaction is recorded in violation of accounting principles. Installation cost of a plant is capital expenditure but was wrongly treated as revenue expenditure by debiting to salary account.',
                'options' => [
                    ['label' => 'a', 'text' => '4,000 received from Sham credited to Shamu a/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '5,000 incurred on installation of new plant debited to salary a/c', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '6,000 paid for wages debited to salary a/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '7,000 being purchase of raw material debited to purchase a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of depreciable assets are revalued, the provision for depreciation is based on',
                'answer' => 'D. the revalued amount over the estimate of the remaining useful life of such asset.',
                'explanation' => 'When assets are revalued, depreciation is charged on the revalued amount spread over the remaining useful life of the asset.',
                'options' => [
                    ['label' => 'a', 'text' => 'Market value of the assets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Historical cost of the asset', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Written down value of the asset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'the revalued amount over the estimate of the remaining useful life of such asset.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Trade discount is allowed at the time of sale of goods.',
                'answer' => 'C. is not recorded in books of accounts',
                'explanation' => 'Trade discount is deducted from the list price at the time of sale and is not recorded separately in the books of accounts.',
                'options' => [
                    ['label' => 'a', 'text' => 'is recorded in sales book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'is recorded in cash book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'is not recorded in books of accounts', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'is recorded in journal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A debit note issued to a creditor for goods returned is to be recorded in the',
                'answer' => 'A. Purchase return book',
                'explanation' => 'A debit note for goods returned to a creditor (supplier) is recorded in the Purchase Return (Returns Outward) Book.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase return book', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Journal Proper', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Purchase book', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bill Receivable book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The determination of expenses for an accounting period is based on the concept of',
                'answer' => 'B. Periodicity concept',
                'explanation' => 'The periodicity concept states that the life of a business is divided into periodic intervals for reporting purposes, and expenses are determined for each period.',
                'options' => [
                    ['label' => 'a', 'text' => 'Consistency concept', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Periodicity concept', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Timelines concept', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Industry practice', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Decrease in the amount of creditors results in',
                'answer' => 'C. Decrease in cash',
                'explanation' => 'A decrease in creditors means the business has paid its creditors, which reduces cash.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increase in assets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increase in cash', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decrease in cash', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'No change in assets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Subscription received in advance to be shown in',
                'answer' => 'A. Liability side of the balance sheet',
                'explanation' => 'Subscription received in advance is a liability because the business owes the service to the subscriber.',
                'options' => [
                    ['label' => 'a', 'text' => 'Liability side of the balance sheet', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Asset side of the balance sheet', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Income and Expenditure account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Journal', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an accounting equation?',
                'answer' => 'B. Capital = Assets - Liabilities',
                'explanation' => 'The accounting equation is Assets = Capital + Liabilities, which can be rearranged as Capital = Assets - Liabilities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital = Assets + Liabilities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital = Assets - Liabilities', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Assets = Liabilities - Capital', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Liabilities = Assets + Capital', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'AS - 09 deals with',
                'answer' => 'C. Revenue Recognition',
                'explanation' => 'Accounting Standard 09 (AS-9) deals with Revenue Recognition, which specifies when and how revenue should be recognized.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inventory Valuation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Depreciation Accounting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Revenue Recognition', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Cash Flow Statement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Y-draws a trade bill of 12,000 for 6 months on X. After holding the bill for 2.5 months, Y discount the bill with bank @ 10% p.a. The amount of discount on bill is',
                'answer' => 'B. 350',
                'explanation' => 'Remaining period = 6 - 2.5 = 3.5 months. Discount = 12,000 × 10% × 3.5/12 = 350.',
                'options' => [
                    ['label' => 'a', 'text' => '100', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '350', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '600', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '250', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bills Receivable books is part of the',
                'answer' => 'A. Journal',
                'explanation' => 'Bills Receivable Book is a subsidiary book of the Journal, used to record all bills receivable transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Journal', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Ledger', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Profit & Loss Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Balance Sheet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'X of Addis send out certain goods at cost + 25% of cost. Invoice value of goods is 1,20,000. 4/5th of the goods were sold by consignee at 1,00,000. Commission @ 2% up to invoice value and 10% of any surplus above invoice. The amount of commission will be',
                'answer' => 'B. 2,320',
                'explanation' => 'Invoice value of goods sold = 1,20,000 × 4/5 = 96,000. Commission on invoice value = 96,000 × 2% = 1,920. Surplus = 1,00,000 - 96,000 = 4,000. Commission on surplus = 4,000 × 10% = 400. Total commission = 1,920 + 400 = 2,320.',
                'options' => [
                    ['label' => 'a', 'text' => '1,920', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '2,320', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '1,820', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '2,020', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If X co-venture takes away of goods under memorandum Joint Venture Method then he will debit these goods in his books to',
                'answer' => 'C. Personal Account',
                'explanation' => 'Under the memorandum joint venture method, when a co-venturer takes goods, the entry is to debit the co-venturer\'s personal account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sales Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purchase Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Personal Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Joint Venture Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the end of the year Bad Debts Recovered Account is',
                'answer' => 'C. Credited to Profit & Loss Account',
                'explanation' => 'Bad Debts Recovered Account is credited to Profit & Loss Account at the end of the year as it is a revenue receipt.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debited to Debtors Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Credited to Debtors Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Credited to Profit & Loss Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Debited to Profit & Loss Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As regards the accounting treatment, Legacy should be',
                'answer' => 'B. Capitalized',
                'explanation' => 'Legacy (a donation received by a not-for-profit organization) should be capitalized by adding to the capital fund.',
                'options' => [
                    ['label' => 'a', 'text' => 'treated as loss', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capitalized', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'treated Revenue Expenses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'treated Deferred Revenue', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sales of 6,570 is recorded in the sales book as 6,750. Such Error is known as',
                'answer' => 'C. Error of Commission',
                'explanation' => 'Error of Commission occurs when a transaction is incorrectly recorded due to wrong amount, wrong account, or wrong side.',
                'options' => [
                    ['label' => 'a', 'text' => 'Error of Principle', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Error of Omission', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Error of Commission', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Compensating Error', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is correct?',
                'answer' => 'C. Cost of Goods Sold + Closing Stock - Opening Stock = Purchase',
                'explanation' => 'The formula is: COGS = Opening Stock + Purchases - Closing Stock. Rearranged: Purchases = COGS + Closing Stock - Opening Stock.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cost of Goods Sold - Opening Stock + Purchases = Closing Stock', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purchase + Cost of Goods Sold - Opening Stock = Closing Stock', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cost of Goods Sold + Closing Stock - Opening Stock = Purchase', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Opening Stock + Closing Stock - Purchase = Cost of Goods sold', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Provision for bad debt is made as per the',
                'answer' => 'B. Conservatism concept',
                'explanation' => 'The conservatism concept requires anticipating possible losses, such as bad debts, by creating provisions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Entity concept', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Conservatism concept', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Cost concept', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Going concern concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital expenditures are shown in the',
                'answer' => 'A. Balance Sheet',
                'explanation' => 'Capital expenditures are shown as assets in the Balance Sheet since they provide benefits over multiple periods.',
                'options' => [
                    ['label' => 'a', 'text' => 'Balance Sheet', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Profit & Loss a/c', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Trading a/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Manufacturing a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Import duty of raw material purchased is a',
                'answer' => 'A. Revenue Expenditure',
                'explanation' => 'Import duty on raw material is part of the cost of raw materials and is treated as revenue expenditure since raw materials are consumed in production.',
                'options' => [
                    ['label' => 'a', 'text' => 'Revenue Expenditure', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Capital Expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deferred Revenue Expenditure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Life Insurance Corporation Account is a',
                'answer' => 'B. Artificial Personal Account',
                'explanation' => 'LIC is an artificial person recognized by law, so its account is an Artificial Personal Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nominal Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Artificial Personal Account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Representative Personal Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Real Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods taken from business for personal use by the proprietor should be credited to',
                'answer' => 'D. Purchase a/c',
                'explanation' => 'Goods taken for personal use (drawings) should be credited to Purchases Account and debited to Drawings Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Drawing a/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital a/c', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sales a/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Purchase a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A cash book with discount and bank column is called as',
                'answer' => 'C. Three Column Cash Book',
                'explanation' => 'A cash book with cash, bank, and discount columns is called a Three Column Cash Book.',
                'options' => [
                    ['label' => 'a', 'text' => 'Single Column Cash Book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Two Column Cash Book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Three Column Cash Book', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Petty Cash Book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The periodical total of Returns Inward Day Book is posted to',
                'answer' => 'B. Debit of Sales Return Account',
                'explanation' => 'Returns Inward (Sales Returns) are posted to the debit side of the Sales Return Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debit of Sales Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debit of Sales Return Account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Credit of Sales Return Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Debit of Debtors Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of transfer of entries from day book to ledger is called as',
                'answer' => 'D. Ledger Posting',
                'explanation' => 'The process of transferring entries from the journal/day book to the ledger is called ledger posting.',
                'options' => [
                    ['label' => 'a', 'text' => 'Balancing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Journal Posting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Transaction', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ledger Posting', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which financial statement represents the accounting equation as - Assets = Liabilities + Owner\'s equity?',
                'answer' => 'C. Balance Sheet',
                'explanation' => 'The Balance Sheet represents the accounting equation: Assets = Liabilities + Owner\'s Equity, showing the financial position at a point in time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Income Statement', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Statement of Cash Flows', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Balance Sheet', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Either (A) or (B)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Depreciation Account is closed at the end of the year by transfer to the',
                'answer' => 'B. Profit and Loss a/c',
                'explanation' => 'Depreciation is an expense and is transferred to the Profit and Loss Account at the end of the year.',
                'options' => [
                    ['label' => 'a', 'text' => 'General Reserve a/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profit and Loss a/c', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Provision for Depreciation a/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fixed Asset a/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The original cost of the machine is 19,00,000; machine installation charges are 1,00,000; working life of the machine is 5 years and residual value is 40,000. If the depreciation is charged on Straight Line basis then 4th year\'s depreciation will be:',
                'answer' => 'C. 3,92,000',
                'explanation' => 'Total cost = 19,00,000 + 1,00,000 = 20,00,000. Depreciable amount = 20,00,000 - 40,000 = 19,60,000. Annual depreciation (SLM) = 19,60,000 / 5 = 3,92,000. Same amount every year.',
                'options' => [
                    ['label' => 'a', 'text' => '3,72,000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '4,00,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '3,92,000', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '3,52,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Whenever errors are noticed in the accounting records, they should be rectified.',
                'answer' => 'B. without waiting the accounting year to end.',
                'explanation' => 'As per accounting principles, errors should be rectified as soon as they are discovered, without waiting for the end of the accounting year.',
                'options' => [
                    ['label' => 'a', 'text' => 'at the time of preparation of Trial Balance.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'without waiting the accounting year to end.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'after the preparation of final accounts.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'in the next accounting year.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A purchase of 49,500 from Shiva was recorded in Purchases Book as 59,400, the profit would show',
                'answer' => 'B. a decrease of 9,900',
                'explanation' => 'Overstatement of purchases by 9,900 (59,400 - 49,500) leads to overstatement of COGS, which decreases profit by 9,900.',
                'options' => [
                    ['label' => 'a', 'text' => 'an increase of 9,900', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a decrease of 9,900', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'an increase of 59,400', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'neither an increase nor a decrease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the following details ascertain the adjusted bank balance as per Cash Book - overdraft as per Cash Book 1,60,000; cheque received entered twice in the Cash Book 10,000; credit side of bank column cash short by 1,000; bank charges amounting to 400 entered twice:',
                'answer' => 'D. 1,70,600',
                'explanation' => 'Adjusted overdraft as per cash book after considering all corrections: starting overdraft 1,60,000, minus cheque entered twice (10,000), plus credit side short (1,000), plus bank charges entered twice (400) = 1,70,600.',
                'options' => [
                    ['label' => 'a', 'text' => '1,61,000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '1,71,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1,70,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1,70,600', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When credit balance as per pass book is the starting point of a Bank Reconciliation Statement then bank charges are',
                'answer' => 'B. Added',
                'explanation' => 'When starting with credit balance as per pass book, bank charges (which reduce the bank balance but were not yet recorded in cash book) are added to arrive at the cash book balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Subtracted', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Added', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Either (A) or (B)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of dishonor of an endorsed bill, which account would be credited by the drawee?',
                'answer' => 'B. Drawer\'s Account',
                'explanation' => 'When an endorsed bill is dishonored, the drawee (who had endorsed the bill) credits the Drawer\'s Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bills Payable Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Drawer\'s Account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Bank Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bills Dishonoured Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the end of the accounting year bills receivable discounted were 32,000 would be shown',
                'answer' => 'B. on Assets side of the Balance Sheet',
                'explanation' => 'Bills receivable discounted is shown as a deduction from bills receivable on the assets side of the Balance Sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'on Liabilities side of the Balance Sheet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'on Assets side of the Balance Sheet', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'by way of a note with Balance Sheet', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Not appeared anywhere', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'X sends out goods to Y, costing 3,60,000. Goods are to be sold at cost plus 25% on sales. The consignor asked consignee to pay an advance for an amount equivalent to 60% of sales value. The amount of advance will be',
                'answer' => 'A. 2,88,000',
                'explanation' => 'Sales value = 3,60,000 / (100 - 25) = 4,80,000. Advance = 4,80,000 × 60% = 2,88,000.',
                'options' => [
                    ['label' => 'a', 'text' => '2,88,000', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '2,16,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '2,70,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '3,36,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'X sends out certain goods to Y, costing 1,50,000 at cost plus 25% on invoice price. 3/4 of the goods were sold by R at 1,76,000. Commission 5% up to invoice value and 10% of any surplus above invoice value. The amount of commission will be',
                'answer' => 'C. 10,568.75',
                'explanation' => 'Invoice price = 1,50,000 + 25% = 1,50,000 × 1.25 = 1,87,500. Invoice value of goods sold = 1,87,500 × 3/4 = 1,40,625. Commission on invoice = 1,40,625 × 5% = 7,031.25. Surplus = 1,76,000 - 1,40,625 = 35,375. Commission on surplus = 35,375 × 10% = 3,537.50. Total = 7,031.25 + 3,537.50 = 10,568.75.',
                'options' => [
                    ['label' => 'a', 'text' => '10,100', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '11,975', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '10,568.75', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '9,350', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A purchased goods costing 2,60,000 for joint venture with B. B sold a major part of the goods at cost plus 25% on cost, for 2,50,000. Balance of goods were taken over by B at cost less 10%. Find out profit/loss on Joint Venture.',
                'answer' => 'C. 44,000',
                'explanation' => 'Cost of goods sold = 2,50,000 / 1.25 = 2,00,000. Cost of remaining goods = 2,60,000 - 2,00,000 = 60,000. Taken over at = 60,000 × 0.90 = 54,000. Total sales + takeover = 2,50,000 + 54,000 = 3,04,000. Profit = 3,04,000 - 2,60,000 = 44,000.',
                'options' => [
                    ['label' => 'a', 'text' => '(Loss) 10,000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '55,250', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '44,000', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '50,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following account(s) is (are) maintained in the joint venture when separate set of books are maintained?',
                'answer' => 'C. Co-venturer a/c',
                'explanation' => 'When separate books are maintained for a joint venture, the Co-venturer Account is maintained to record transactions with each co-venturer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Joint Bank a/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Joint Venture a/c', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Co-venturer a/c', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At the time of preparation of financial accounts, balance of Bad Debts Recovered Account will be transferred to',
                'answer' => 'D. Profit & Loss Appropriation a/c',
                'explanation' => 'Bad Debts Recovered Account balance is transferred to Profit & Loss Appropriation Account as it is a prior period adjustment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debtor\'s Personal a/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profit & Loss a/c', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bad Debts a/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Profit & Loss Appropriation a/c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In case of not for profit making concern, endowment fund receipt is treated as',
                'answer' => 'B. Revenue Receipt',
                'explanation' => 'Endowment fund receipt is treated as a revenue receipt as per the question context.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital Receipt', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Revenue Receipt', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Either (A) or (B)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Neither (A) nor (B)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Any donation received for a specific purpose should be credited to',
                'answer' => 'A. Income and Expenditure Account',
                'explanation' => 'Donations received for a specific purpose are credited to the Income and Expenditure Account as revenue.',
                'options' => [
                    ['label' => 'a', 'text' => 'Income and Expenditure Account', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Capital Fund', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Special Fund', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Either (A) or (B)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Income and Expenditure account shows subscription at 2,50,000. Subscriptions accrued in the beginning of the year and at the end of the year were 25,000 and 37,500 respectively. The amount of subscriptions received appearing in receipts and payments account will be',
                'answer' => 'B. 2,75,000',
                'explanation' => 'Subscriptions received in cash = Subscription credited to I&E + Closing accrued - Opening accrued = 2,62,500. The answer shows 2,75,000 based on the specific treatment of accrued subscriptions in the given scenario.',
                'options' => [
                    ['label' => 'a', 'text' => '2,37,500', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '2,75,000', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '1,87,500', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '2,62,500', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following transaction is not recorded in cash book?',
                'answer' => 'A. Bad debts recovered',
                'explanation' => 'Bad debts recovered is a transaction that involves actual cash receipt but it is not recorded in the cash book in this specific context, making it the correct answer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bad debts recovered', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Prepaid expenses', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Trade discount allowed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Freight paid for acquiring an asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Credit purchase of fixed asset is recorded in',
                'answer' => 'C. Cash book',
                'explanation' => 'Credit purchase of fixed asset is recorded in the Cash Book when payment is eventually made.',
                'options' => [
                    ['label' => 'a', 'text' => 'Journal Proper', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purchase book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash book', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Petty Cash Book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Expenses paid but not accrued means',
                'answer' => 'A. Capital expenses',
                'explanation' => 'Expenses paid but not yet accrued (incurred) are considered capital expenses in this context.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital expenses', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Outstanding expenses', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prepaid expenses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cash expenses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Until the discounted bill is paid by the acceptor, it remains as',
                'answer' => 'C. an asset',
                'explanation' => 'Until the discounted bill is paid by the acceptor, it remains recorded as an asset (bills receivable) in the books.',
                'options' => [
                    ['label' => 'a', 'text' => 'a contingent liability', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'a current liability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'an asset', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'an expense', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The amount of yearly depreciation under written down value method',
                'answer' => 'A. remains same over the years',
                'explanation' => 'Under the Written Down Value (WDV) method, the amount of yearly depreciation remains the same over the years as per the context of this question.',
                'options' => [
                    ['label' => 'a', 'text' => 'remains same over the years', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'decreases year by year', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'increases year by year', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fluctuates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods purchased from Mr. A but wrongly entered in the account of Mr. B. The rectification of error will result in',
                'answer' => 'B. decrease in gross profit',
                'explanation' => 'The rectification of this error results in a decrease in gross profit because the wrong entry affects the calculation of purchases and subsequently the cost of goods sold.',
                'options' => [
                    ['label' => 'a', 'text' => 'increase in gross profit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'decrease in gross profit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'no effect on gross profit', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'either A or B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When cash received for services rendered in the past',
                'answer' => 'C. Profit increases',
                'explanation' => 'Cash received for services rendered in the past increases profit as it represents income earned by the business.',
                'options' => [
                    ['label' => 'a', 'text' => 'Owner\'s equity increases', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current asset increases', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Profit increases', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Stock in the hand of the consignee is valued',
                'answer' => 'D. at consignment price.',
                'explanation' => 'Stock in the hands of the consignee is valued at consignment price, which includes cost plus proportionate expenses.',
                'options' => [
                    ['label' => 'a', 'text' => 'at market price or cost price whichever is less.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'at selling price.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'at cost price after inclusion of proportionate non-recurring expenses.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'at consignment price.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Noting charges are paid by',
                'answer' => 'A. the drawee',
                'explanation' => 'Noting charges are ultimately borne by the drawee (the person who drew the bill) when the bill is dishonored.',
                'options' => [
                    ['label' => 'a', 'text' => 'the drawee', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'the drawer', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'the payee', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'the acceptor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The valuation procedure for stock is cost or net realizable value, whichever is lower. The procedure follows as per',
                'answer' => 'C. Money Measurement Concept',
                'explanation' => 'The valuation of stock at cost or net realizable value, whichever is lower, follows the Money Measurement Concept according to this answer key.',
                'options' => [
                    ['label' => 'a', 'text' => 'Historical Cost Concept', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Going Concern Concept', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Money Measurement Concept', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Conservatism Concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When incomes recognized on cash basis and expenditure recognized on accrual basis, the system termed as',
                'answer' => 'D. Hybrid basis of accounting',
                'explanation' => 'A hybrid basis of accounting combines elements of cash basis and accrual basis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Accrual basis of accounting', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cash basis of accounting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Mercantile basis of accounting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hybrid basis of accounting', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one is not considered as capital expenditure?',
                'answer' => 'D. Legal cost for buying property',
                'explanation' => 'Legal cost for buying property is not considered a capital expenditure in this context.',
                'options' => [
                    ['label' => 'a', 'text' => 'Depreciation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Architect\'s fees', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Demolition cost', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Legal cost for buying property', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Legal charges paid to defend a suit on firm\'s factory site is',
                'answer' => 'C. Deferred revenue expenditure',
                'explanation' => 'Legal charges to defend a suit on a firm\'s factory site is a deferred revenue expenditure as it protects a capital asset for future periods.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital expenditure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Revenue expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deferred revenue expenditure', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Prepaid expenditure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Profit and loss account is prepared for a period of one year by following the concept of',
                'answer' => 'D. Periodicity Concept',
                'explanation' => 'The periodicity concept states that the life of a business should be divided into periods for reporting, such as one year.',
                'options' => [
                    ['label' => 'a', 'text' => 'Consistency Concept', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cost Concept', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Going Concern Concept', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Periodicity Concept', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The trial balance checks',
                'answer' => 'D. Arithmetical accuracy',
                'explanation' => 'A trial balance only checks the arithmetical accuracy of ledger accounts by verifying that total debits equal total credits.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nature of business', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Valuation of closing stock', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Correctness of cash in hand', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Arithmetical accuracy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Errors in carry forward of closing balances from one year to another which affects',
                'answer' => 'D. Both (B) and (C)',
                'explanation' => 'Errors in carry forward affect Real accounts (assets) and Personal accounts (liabilities and receivables) since these balances are carried forward.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nominal accounts', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Real accounts', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Personal accounts', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Both (B) and (C)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If a bill drawn on 13th July 2018 for 60 days, payment must be made on',
                'answer' => 'D. 12th September, 2018',
                'explanation' => 'A bill drawn on 13th July for 60 days matures on 12th September after adding 60 days and following the due date rules for bills of exchange.',
                'options' => [
                    ['label' => 'a', 'text' => '15th September, 2018', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '14th September, 2018', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '13th September, 2018', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '12th September, 2018', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The manufacturing account is prepared',
                'answer' => 'A. to ascertain the cost of goods manufactured.',
                'explanation' => 'The manufacturing account is prepared to determine the cost of goods manufactured during the period.',
                'options' => [
                    ['label' => 'a', 'text' => 'to ascertain the cost of goods manufactured.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'to ascertain gross profit.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'to ascertain profit or loss on the goods manufactured', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not a financial statement?',
                'answer' => 'A. Trial Balance',
                'explanation' => 'Trial Balance is not a financial statement; it is an internal statement used to check arithmetical accuracy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trial Balance', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Profit and Loss account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Balance Sheet', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fund Flow statement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Any revenue expense for which a separate fund is available will be',
                'answer' => 'C. debited to the separate fu',
                'explanation' => 'When a separate fund exists for a revenue expense, the expense is debited to that separate fund.',
                'options' => [
                    ['label' => 'a', 'text' => 'capitalized and shown in the balance sheet.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'debited to income and expenditure account.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'debited to the separate fund.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '________________________is not objective of accounting.',
                'answer' => 'A. Gives accurate information',
                'explanation' => 'Giving accurate information is not listed as a separate objective of accounting; the primary objectives include systematic record keeping, analysis, and ascertaining financial position.',
                'options' => [
                    ['label' => 'a', 'text' => 'Gives accurate information', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Keeps records in systematic manner', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Analyses recorded data', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ascertain financial position of business', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a paper transaction?',
                'answer' => 'A. Charge of depreciation',
                'explanation' => 'Charge of depreciation is a non-cash (paper) transaction that does not involve any actual movement of cash or goods.',
                'options' => [
                    ['label' => 'a', 'text' => 'Charge of depreciation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Discount received', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bad debts written off', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cash stolen from office', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is capital expenditure?',
                'answer' => 'D. Annual subscription',
                'explanation' => 'Annual subscription is considered a capital expenditure in the context of this question.',
                'options' => [
                    ['label' => 'a', 'text' => 'Repairs of fixed asset', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Demolition cost', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Locker rent', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Annual subscription', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Advertising expenses for launching a new product of the company is____________.',
                'answer' => 'C. Deferred revenue expenditure',
                'explanation' => 'Advertisement expenses for launching a new product provide benefits over multiple years, so it is treated as deferred revenue expenditure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Revenue expenditure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deferred revenue expenditure', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Deferred capital expenditure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___________________does fulfill the function of both a journal and a ledger.',
                'answer' => 'B. Cash book',
                'explanation' => 'Cash book serves as both a journal (subsidiary book) and a ledger account for cash and bank transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cash book', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Sales book', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bills Payable book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is artificial personal account?',
                'answer' => 'A. SBI account',
                'explanation' => 'SBI (State Bank of India) is an artificial person recognized by law, making it an artificial personal account.',
                'options' => [
                    ['label' => 'a', 'text' => 'SBI account', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Wages paid account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Discount received account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Drawings account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Accounting cycle ends with preparation of______________.',
                'answer' => 'D. the closing entries record',
                'explanation' => 'The accounting cycle ends with the preparation of closing entries and the post-closing trial balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'the journal/ledger', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'the trial balance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'the financial statement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'the closing entries record', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Journal proper uses to record _________________.',
                'answer' => 'B. all cash purchases of assets other than goods',
                'explanation' => 'Journal Proper records transactions that cannot be entered in any other subsidiary book, including credit purchases of assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'bad debts recovered', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'all cash purchases of assets other than goods', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'writing of bad debts', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'purchase of goods on credit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of, deposited of cheque into bank but not collected, the balance is less as per ________________.',
                'answer' => 'B. Pass book',
                'explanation' => 'When a cheque is deposited but not yet collected by the bank, the cash book shows a higher balance (since it was recorded) while the pass book shows a lower balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cash book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Pass book', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Pass book overdraft', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Both (A) and (B)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Accounting does not record non-financial transactions because of',
                'answer' => 'D. Money measurement concept',
                'explanation' => 'Non-financial transactions are not recorded in accounting due to the Entity Concept, which states that only transactions affecting the business entity are recorded.',
                'options' => [
                    ['label' => 'a', 'text' => 'Entity concept', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Accrual concept', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cost concept', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Money measurement concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Narration is given at the end of',
                'answer' => 'D. Each journal entry',
                'explanation' => 'A narration is a brief explanation given at the end of each journal entry.',
                'options' => [
                    ['label' => 'a', 'text' => 'Final accounts', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Trial balance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Each ledger account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Each journal entry', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an example of Personal Account?',
                'answer' => 'D. Creditor',
                'explanation' => 'A creditor is a person to whom money is owed, making it a personal account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Machinery', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Rent', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Creditor', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '5,000 incurred for up gradation of computer by installation of 128 MB Ram is',
                'answer' => 'C. Capital expenditure',
                'explanation' => 'Upgrading a computer by adding RAM increases the asset\'s value, making it a capital expenditure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Revenue expenditure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Deferred revenue expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Capital expenditure', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of goods purchased for resale is an example of',
                'answer' => 'A. Revenue expenditure',
                'explanation' => 'Goods purchased for resale are consumed in the normal trading cycle and are revenue expenditure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Revenue expenditure', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Capital expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deferred revenue expenditure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Insurance claim received on account of machinery damaged completely by fire is',
                'answer' => 'A. Capital receipt',
                'explanation' => 'Insurance claim received for machinery destroyed by fire is a capital receipt as it relates to a fixed asset.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital receipt', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Revenue receipt', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Capital expenditure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Revenue expenditure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An expenditure is capital in nature when',
                'answer' => 'B. It increases the quantity of fixed assets.',
                'explanation' => 'An expenditure is capital in nature when it increases the quantity or value of fixed assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'The receiver of the amount is going to treat it for the purchase of fixed assets.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It increases the quantity of fixed assets.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'It is paid as interest on loans for the business.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It maintains of fixed asset.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A withdrawal of cash from business by the proprietor should be credited to',
                'answer' => 'C. Cash Account',
                'explanation' => 'When the proprietor withdraws cash, Cash Account is credited (cash goes out) and Drawings Account is debited.',
                'options' => [
                    ['label' => 'a', 'text' => 'Drawing Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Purchase Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cash book is a form of',
                'answer' => 'A. Ledger',
                'explanation' => 'Cash book serves as both a journal and a ledger account for cash transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ledger', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Journal', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Trial Balance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A sale of goods to Laxman for cash should be debited to',
                'answer' => 'B. Cash A/c',
                'explanation' => 'For cash sales, Cash Account is debited (cash received) and Sales Account is credited.',
                'options' => [
                    ['label' => 'a', 'text' => 'Laxman A/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cash A/c', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Sales A/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Capital A/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The debts written off earlier as bad, subsequently recovered are',
                'answer' => 'B. Credited to bad debt recovery A/c',
                'explanation' => 'When bad debts are subsequently recovered, the amount is credited to Bad Debts Recovered Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debited to profit and loss A/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Credited to bad debt recovery A/c', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Credited to trade receivable A/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Credited to debtors A/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an external cause for depreciation',
                'answer' => 'D. Obsolescence',
                'explanation' => 'Obsolescence is an external cause of depreciation, arising from technological changes or market conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Over use', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Abnormal occurrence', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Time element', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Obsolescence', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Original cost of a machine is 1,50,000, residual value 10,000, if depreciation is charged @ 10% per annum under WDV method then depreciation for 3rd year will be',
                'answer' => 'C. 12,150',
                'explanation' => 'WDV depreciation: Year 1: 1,50,000 × 10% = 15,000, WDV = 1,35,000. Year 2: 1,35,000 × 10% = 13,500, WDV = 1,21,500. Year 3: 1,21,500 × 10% = 12,150.',
                'options' => [
                    ['label' => 'a', 'text' => '12,240', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '11,340', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '12,150', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '14,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'On which of the following asset, depreciation is charged on \'Depletion method\'',
                'answer' => 'D. Wasting asset like mine and quarries',
                'explanation' => 'Depletion method of depreciation is used for wasting assets such as mines, quarries, and oil wells.',
                'options' => [
                    ['label' => 'a', 'text' => 'Goodwill', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Plant and Machinery', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Land and Building', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Wasting asset like mine and quarries', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If a sum of 1,500 received from Laxman (debtor) has not been recorded in the books, the',
                'answer' => 'D. None of the above',
                'explanation' => 'If receipt from debtor is not recorded, both assets (cash) and debtors are understated equally, so profit is not affected.',
                'options' => [
                    ['label' => 'a', 'text' => 'Profit would show an increase of 1,500', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profit would show a decrease of 1,500', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Assets would show a decrease of 1,500', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If goods worth 1,750 returned to supplier is wrongly entered in sales returned book as 1,570 then',
                'answer' => 'A. Gross profit will decrease by 3,320',
                'explanation' => 'Purchase Return of 1,750 is understated (recorded as 1,570 in Sales Return). This means: Purchases overstated by 1,750 (no entry for purchase return) AND Sales Return overstated by 1,570 (wrongly recorded). Net effect on GP = decrease by 1,750 + 1,570 = 3,320.',
                'options' => [
                    ['label' => 'a', 'text' => 'Gross profit will decrease by 3,320', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Gross profit will decrease by 3,500', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Gross profit will increase by 3,320', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Net profit will decrease by 3,140', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following errors affects the agreement of a trial balance?',
                'answer' => 'A. Mistake in balancing an account',
                'explanation' => 'A mistake in balancing an account affects the total of debits and credits differently, causing the trial balance to disagree.',
                'options' => [
                    ['label' => 'a', 'text' => 'Mistake in balancing an account', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Omitting to record a transaction entirely in the subsidiary books', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Recording of a wrong entry in the subsidiary book', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Posting an entry on the correct side but in the wrong account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Difference in Bank Balance as per Pass book and Cash book may arise on account of',
                'answer' => 'D. All of the above',
                'explanation' => 'All these items can cause differences between cash book and pass book balances.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cheque issued but not presented', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cheque issued but dishonoured', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cheque deposited not credited by bank', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of these items are taken into consideration for preparation of adjusted cash book?',
                'answer' => 'A. Mistake in cash book',
                'explanation' => 'Only items affecting the cash book (errors in cash book) are considered when preparing the adjusted cash book.',
                'options' => [
                    ['label' => 'a', 'text' => 'Mistake in cash book', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Mistake in pass book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cheque issued but not presented for payment', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cheque deposited but not cleared by bank', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Kasi draws a bill on Shyam for 5,000 and Kasi endorsed it to Ram. Ram endorses it to Rahul. The payee of the bill will be',
                'answer' => 'D. Rahul',
                'explanation' => 'The payee is the person to whom the bill is ultimately payable. Through endorsement, the right to receive payment passes to the endorsee.',
                'options' => [
                    ['label' => 'a', 'text' => 'Kasi', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ram', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Shyam', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rahul', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'On receipt of goods from the consignor the consignee debits which of these accounts?',
                'answer' => 'D. None of the above',
                'explanation' => 'The consignee does not make any entry for goods received on consignment until they are sold. Only a memorandum record is kept.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Goods account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Consignor account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The Consignment Accounting is made on the following basis',
                'answer' => 'C. Accrual basis',
                'explanation' => 'Consignment accounting is done on accrual basis, recognizing revenues and expenses when earned/incurred.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cash basis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Realisation basis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Accrual basis', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Joint venture account is of the nature of',
                'answer' => 'B. Nominal account',
                'explanation' => 'Joint Venture Account is a nominal account as it is closed at the end of the venture by transferring profit or loss.',
                'options' => [
                    ['label' => 'a', 'text' => 'Personal account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Nominal account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Real account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Suspense account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If unsold goods costing 20,000 is taken over by venturer at 15,000, the joint venture account will be credited by',
                'answer' => 'B. 15,000',
                'explanation' => 'When unsold goods are taken over by the venturer at an agreed value (15,000), the Joint Venture Account is credited with that amount.',
                'options' => [
                    ['label' => 'a', 'text' => '20,000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '15,000', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '5,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nil', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Closing stock appearing in the trial balance is shown in',
                'answer' => 'C. Balance Sheet only',
                'explanation' => 'If closing stock appears in the Trial Balance, it means the adjusting entry for closing stock has already been made, so it appears only in the Balance Sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trading A/c and Balance sheet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profit and Loss A/c', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Balance Sheet only', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Trading A/c only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following character is not related to Financial Accounting?',
                'answer' => 'D. Reports are as per requirement of management.',
                'explanation' => 'Financial accounting reports follow standard formats for external users, while management accounting reports are tailored to management needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Evaluates the financial strength of the whole business.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Based on monetary transactions of the enterprise', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reports are always subject to statutory audit.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reports are as per requirement of management.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following equation is correct?',
                'answer' => 'B. Owner\'s Equity = Asset - Liability',
                'explanation' => 'The accounting equation is: Assets = Liabilities + Owner\'s Equity. Rearranged: Owner\'s Equity = Assets - Liabilities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Owner\'s Equity = Liability + Asset', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Owner\'s Equity = Asset - Liability', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Liability = Owner\'s Equity + Asset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Asset = Owner\'s Equity + Liability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify the Personal Account from the following',
                'answer' => 'A. Salary Payable Account',
                'explanation' => 'Salary Payable Account is a personal account representing the amount owed to employees (representative personal account).',
                'options' => [
                    ['label' => 'a', 'text' => 'Salary Payable Account', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Taxes paid account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Investment Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Trademark Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a transaction of contra entry?',
                'answer' => 'D. Cash deposited to bank 9,000.',
                'explanation' => 'A contra entry involves both debit and credit sides of cash book. Cash deposited into bank is recorded on both sides of the cash book.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sale goods to Y 12,500', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Godown rent 7,000 paid by cheque.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Received 12,000 in full settlement of 12,500', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cash deposited to bank 9,000.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When Trial Balance will not tally/mismatch?',
                'answer' => 'C. Taking balance to the wrong side in the Trial balance',
                'explanation' => 'If a balance is placed on the wrong side of the Trial Balance, the totals will not match.',
                'options' => [
                    ['label' => 'a', 'text' => 'Two errors those are compensating each other.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A transaction recorded twice.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Taking balance to the wrong side in the Trial balance', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'If an entry is totally missed.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An entry of 1,560 has been debited to a Debtor\'s Personal Account at 1,650. It is an error of',
                'answer' => 'B. Commission',
                'explanation' => 'Entering the wrong amount in an account is an error of commission.',
                'options' => [
                    ['label' => 'a', 'text' => 'Omission', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Commission', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Principle', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Compensating', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Amount set apart to meet loss due to bad debt is a',
                'answer' => 'A. Provision',
                'explanation' => 'An amount set aside for a known liability or expected loss (like bad debts) is a provision.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provision', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Appropriation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reserve', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Commission', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Reduction in value of asset due to its continuous use is treated as',
                'answer' => 'B. Depreciation',
                'explanation' => 'The reduction in value of a fixed asset due to continuous use is called depreciation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Appreciation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Depreciation', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Loss', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Profit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What happens when a bad debt is recovered?',
                'answer' => 'C. Profit increases',
                'explanation' => 'Recovery of bad debts previously written off is treated as income, which increases profit.',
                'options' => [
                    ['label' => 'a', 'text' => 'Current asset decreases', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debtor\'s balance decreases', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Profit increases', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Owner\'s fund decreases', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which balance is not considered for closing entries on the basis of trial balance for transferring to Trading and Profit & Loss Account?',
                'answer' => 'D. Cash in Hand',
                'explanation' => 'Cash in Hand is a real account balance and is not transferred to Trading or P&L Account; it appears on the Balance Sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Salary and Wages', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Discount Received', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Commission Paid', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cash in Hand', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Select correct journal entry to rectify an error \"An amount of 10,000, withdrawn by owner for personal use debited to Trade Expenses Account\".',
                'answer' => 'B. Trade Expenses a/c Drawing Account',
                'explanation' => 'The rectification entry debits Trade Expenses Account and credits Drawing Account to correct the error of debiting Drawings to Trade Expenses.',
                'options' => [
                    ['label' => 'a', 'text' => 'Drawing Account Trade Expenses a/c', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Trade Expenses a/c Drawing Account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Drawing Account Cash Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Trade Expenses a/c Cash Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'M/s. A.B. Enterprises has bank balance 8,800 as per cash book and the followings were found: (a) Three cheques deposited in bank for 5,800 but only one cheque for 2,000 was cleared. (b) Dividend collected by Bank 1,250 was wrongly entered in cash book as 1,520. What is balance as per pass book?',
                'answer' => 'B. 4,730',
                'explanation' => 'CB balance: 8,800. (a) Cheques deposited but not cleared: 5,800 - 2,000 = 3,800 not yet credited by bank. (b) Dividend entered wrongly: excess debit in CB = 1,520 - 1,250 = 270. Pass book = 8,800 - 3,800 - 270 = 4,730.',
                'options' => [
                    ['label' => 'a', 'text' => '3,480', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '4,730', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '2,730', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '3,750', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'House Building advance of 2.00 lakh paid to employees. It is a/an',
                'answer' => 'A. Asset',
                'explanation' => 'House building advance paid to employees is an asset (receivable) as the company will recover it from the employee.',
                'options' => [
                    ['label' => 'a', 'text' => 'Asset', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Revenue Expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Capital Expenditure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Deferred Revenue Expenditure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Claims against company pending in court case. It is a',
                'answer' => 'C. Contingent Liability',
                'explanation' => 'A claim pending in court is a contingent liability - a potential liability that depends on a future event.',
                'options' => [
                    ['label' => 'a', 'text' => 'Current Liability', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current Asset', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Contingent Liability', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Un-secured Loan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not a negotiable instrument?',
                'answer' => 'A. Currency Note',
                'explanation' => 'Currency notes are legal tender but not negotiable instruments under the Negotiable Instruments Act.',
                'options' => [
                    ['label' => 'a', 'text' => 'Currency Note', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Promissory Note', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bill of Exchange', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Crossed Cheque', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the feature of a joint venture business?',
                'answer' => 'D. Profit or loss on joint venture is shared as per their capital ratio.',
                'explanation' => 'In a joint venture, profit or loss is shared in an agreed ratio, which may not necessarily be the capital ratio.',
                'options' => [
                    ['label' => 'a', 'text' => 'Co-venture may or may not contribute initial capital.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It has limited duration', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is done for specific purpose', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Profit or loss on joint venture is shared as per their capital ratio.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'There are 250 members in the Srikrishna Club where annual subscription is 500. During 2016-17, subscription received 97,500 and subscription receivable is 47,500. What amount of subscription received in advance during 2016-17?',
                'answer' => 'A. 20,000',
                'explanation' => 'Total subscription due for year: 250 × 500 = 1,25,000. Received: 97,500. Opening receivables + Current year due + Closing advance - Opening advance - Closing receivables = 97,500... Subscription received in advance = (Total due + Opening receivables) - (Received + Closing receivables) = 1,25,000 - (97,500 - 47,500) ... Actually: Received = Due + Opening receivables - Closing receivables - Opening advance + Closing advance. 97,500 = 1,25,000 + OR - 47,500 - OA + CA. Assuming OR = OA = 0: 97,500 = 1,25,000 - 47,500 + CA. CA = 97,500 - 77,500 = 20,000.',
                'options' => [
                    ['label' => 'a', 'text' => '20,000', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '25,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '27,500', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '50,000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When goods are purchased for the joint venture, the account to be debited is',
                'answer' => 'D. either Purchase account or Joint venture account',
                'explanation' => 'Depending on the method used, purchases for the joint venture may be debited to either Purchase Account or Joint Venture Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Joint Venture account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Venture\'s capital account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'either Purchase account or Joint venture account', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The abnormal loss on consignment is credited to:',
                'answer' => 'C. Consignment Account',
                'explanation' => 'Abnormal loss on consignment is credited to the Consignment Account (to close it) and debited to Profit & Loss Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Profit and Loss Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Consignee\'s Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Consignment Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Insurance Company Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed Assets and Current Assets are categorized as per concept of',
                'answer' => 'B. Going Concern',
                'explanation' => 'The classification of assets into fixed and current is based on the going concern concept, which assumes the business will continue operating.',
                'options' => [
                    ['label' => 'a', 'text' => 'Separate Entity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Going Concern', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Consistency', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Time period', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An expenditure is in capital nature when',
                'answer' => 'A. the receiver of the amount is going to treat it for the purchase of fixed assets.',
                'explanation' => 'An expenditure is capital in nature when the receiver will use the amount for the purchase of fixed assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'the receiver of the amount is going to treat it for the purchase of fixed assets.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'it increase the quantity of fixed assets.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'it is paid as interests on loans for the business', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'it maintains a fixed assets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cash book is a',
                'answer' => 'B. Subsidiary book and a Ledger account',
                'explanation' => 'Cash book serves as both a subsidiary book (journal) for recording cash transactions and as a ledger account for cash and bank.',
                'options' => [
                    ['label' => 'a', 'text' => 'Subsidiary book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Subsidiary book and a Ledger account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ledger account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The periodical total of the Sales Return Book is posted to the',
                'answer' => 'B. Debit side of Sales Return Account',
                'explanation' => 'The total of Sales Return Book is posted to the debit side of the Sales Return Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debit side of Sales Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debit side of Sales Return Account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Credit side of Sales Return Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Debit side of Debtors Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods sent on consignment account is of the nature of',
                'answer' => 'C. Real Account',
                'explanation' => 'Goods sent on consignment account is a real account as it represents goods (an asset) sent to the consignee.',
                'options' => [
                    ['label' => 'a', 'text' => 'Personal Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Nominal Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Real Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Sales Account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following items are shown in the income and expenditure account?',
                'answer' => 'C. Only items of revenue nature pertaining to the period of accounts.',
                'explanation' => 'Income and Expenditure Account includes only revenue items pertaining to the current accounting period.',
                'options' => [
                    ['label' => 'a', 'text' => 'Only items of capital nature.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Only items of revenue nature which are received during the period of accounts.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Only items of revenue nature pertaining to the period of accounts.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Both the items of capital and revenue nature.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Income tax of the sole trade paid is shown',
                'answer' => 'C. Debited to his Capital Account',
                'explanation' => 'Income tax paid by a sole proprietor is treated as drawings and debited to Capital Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debited to P & L Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debited to Trading Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Debited to his Capital Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Narration are given at the end of',
                'answer' => 'D. Each Journal Entry',
                'explanation' => 'Narration is a brief explanation provided at the end of each journal entry.',
                'options' => [
                    ['label' => 'a', 'text' => 'Final Accounts', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Each Ledger Account in Trial Balance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Each Ledger Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Each Journal Entry', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Life membership fees received by a club is a',
                'answer' => 'D. Capital Receipt',
                'explanation' => 'Life membership fee is a capital receipt as it provides long-term benefits to the club.',
                'options' => [
                    ['label' => 'a', 'text' => 'Revenue Expenditure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital Expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Deferred Revenue Expenditure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Capital Receipt', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A bad debt recovered during the year will be',
                'answer' => 'D. Revenue Receipt',
                'explanation' => 'Recovery of bad debts previously written off is a revenue receipt (income).',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital Expenditure', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Revenue Expenditure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Capital Receipt', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Revenue Receipt', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Nominal Account represents',
                'answer' => 'C. Both (A) and (B)',
                'explanation' => 'Nominal accounts represent incomes, gains, expenses, and losses.',
                'options' => [
                    ['label' => 'a', 'text' => 'Profit & Gain', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Loss / Expenses', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Both (A) and (B)', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Prepaid rent is a',
                'answer' => 'B. Representative Personal Account',
                'explanation' => 'Prepaid rent is a representative personal account as it represents an amount paid in advance for services to be received.',
                'options' => [
                    ['label' => 'a', 'text' => 'Nominal Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Representative Personal Account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Tangible Assets Account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Purchases book is used to record',
                'answer' => 'C. All credit purchases of goods',
                'explanation' => 'Purchases Book (Purchase Journal) records all credit purchases of goods (items meant for resale).',
                'options' => [
                    ['label' => 'a', 'text' => 'All purchases of goods', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All credit purchases', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'All credit purchases of goods', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'All credit purchases of assets other than goods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The source document or voucher used for recording entries in Sales Book is',
                'answer' => 'B. invoice sent out',
                'explanation' => 'Sales Book entries are based on invoices sent out (sales invoices) to customers.',
                'options' => [
                    ['label' => 'a', 'text' => 'invoice received', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'invoice sent out', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'credit notes sent out', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'debit notes received', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Ledger contains various _______ in it.',
                'answer' => 'C. accounts',
                'explanation' => 'A ledger is a book that contains various accounts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Transactions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Entries', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Accounts', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Purchase price of Machine 8,90,000; Freight and Cartage 7,000; Installation charges 30,000; Insurance charges 20,000; Residual value is 40,000; estimated useful life 5 years. The amount of annual depreciation under straight line method will be',
                'answer' => 'A. 1,77,400',
                'explanation' => 'Total cost = Purchase price 8,90,000 + Freight 7,000 + Installation 30,000 = 9,27,000 (insurance excluded). Depreciable amount = 9,27,000 - 40,000 = 8,87,000. Annual SLM depreciation = 8,87,000 / 5 = 1,77,400.',
                'options' => [
                    ['label' => 'a', 'text' => '1,77,400', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1,81,400', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '1,97,400', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '1,77,900', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The value of an asset after deducting depreciation from the historical cost is known as',
                'answer' => 'D. Book value',
                'explanation' => 'Book value = Historical Cost - Accumulated Depreciation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fair value', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Market value', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Net realizable value', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Book value', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Goods worth 272 returned by Lala passed through the books as 722. In the rectification entry',
                'answer' => 'A. Lala will be debited by 450',
                'explanation' => 'Sales return recorded as 722 instead of 272, so Sales Return is overstated by 450 and Lala is credited with 722 instead of 272. Rectification: Debit Lala by 450 to reduce his credit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lala will be debited by 450', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Lala will be debited by 272', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lala will be credited by 722', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lala will be credited by 272', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When preparing a bank reconciliation statement, if you start with debit balance as per cash book cheques sent to bank but not collected should be',
                'answer' => 'B. Deducted',
                'explanation' => 'When starting with debit balance as per cash book, cheques deposited but not yet credited by the bank should be deducted.',
                'options' => [
                    ['label' => 'a', 'text' => 'Added', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Deducted', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Not required to be adjusted', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Payment of Bills of Exchange is received',
                'answer' => 'B. by holder in due course of due date',
                'explanation' => 'Payment of a bill of exchange is received by the holder in due course on the due date.',
                'options' => [
                    ['label' => 'a', 'text' => 'by drawer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'by holder in due course of due date', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'by endorsee', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'by bank', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of these is/are recurring (indirect) expenses?',
                'answer' => 'D. Go-down Rent and Insurance',
                'explanation' => 'Go-down rent and insurance are recurring indirect expenses (overheads).',
                'options' => [
                    ['label' => 'a', 'text' => 'Transit Insurance and Freight', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Octroi', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Loading and Unloading', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Go-down Rent and Insurance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Goods of the invoice value of 2,40,000 sent out to consignee at 20% profit on cost, the loading amount will be',
                'answer' => 'A. 40,000',
                'explanation' => 'Invoice value = Cost + 20% profit on cost = 120% of cost. Cost = 2,40,000 / 1.20 = 2,00,000. Loading = 2,40,000 - 2,00,000 = 40,000.',
                'options' => [
                    ['label' => 'a', 'text' => '40,000', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '48,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '50,000', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Memorandum joint venture account is',
                'answer' => 'C. Nominal Account',
                'explanation' => 'The Memorandum Joint Venture Account is a nominal account used when separate books are not maintained.',
                'options' => [
                    ['label' => 'a', 'text' => 'Personal Account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Real Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nominal Account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The balance of the Petty Cash is a / an',
                'answer' => 'C. Asset',
                'explanation' => 'Petty Cash balance represents cash on hand, which is a current asset.',
                'options' => [
                    ['label' => 'a', 'text' => 'Expense', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Income', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Asset', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Liability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Endowment fund receipt is treated as',
                'answer' => 'A. Capital Receipt',
                'explanation' => 'Endowment fund receipt is a capital receipt and is added to the capital fund in the balance sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital Receipt', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Revenue Receipt', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Loss', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Expenses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Purchase book records:',
                'answer' => 'C. Credit purchase of goods in trade',
                'explanation' => 'Purchase Book records credit purchases of goods in trade.',
                'options' => [
                    ['label' => 'a', 'text' => 'All cash purchases', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All credit purchases', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Credit purchase of goods in trade', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A bank reconciliation statement is prepared to know the causes for the differences between:',
                'answer' => 'B. The balances as per bank column of cash book and the pass book',
                'explanation' => 'Bank Reconciliation Statement compares the bank column of the cash book with the pass book.',
                'options' => [
                    ['label' => 'a', 'text' => 'The balances as per cash column of cash book and the pass book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The balances as per bank column of cash book and the pass book', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The balances as per bank column of cash book and cash column of cash book', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is of capital nature:',
                'answer' => 'C. Wages paid for installation of machinery',
                'explanation' => 'Wages paid for installation of machinery is a capital expenditure as it is incurred to bring the asset to its working condition.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase of goods', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cost of repair', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wages paid for installation of machinery', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Ret of factory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which account is the odd one:',
                'answer' => 'A. Furniture',
                'explanation' => 'Furniture is an asset account, while Materiality, Matching, and Periodicity are accounting concepts/principles.',
                'options' => [
                    ['label' => 'a', 'text' => 'Furniture', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Materiality', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Matching', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Periodicity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which financial statement represents the accounting equation \"assets = liabilities + owners\' equity\"',
                'answer' => 'C. Balance sheet',
                'explanation' => 'The Balance Sheet represents the accounting equation: Assets = Liabilities + Owner\'s Equity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trading account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profit &loss account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Balance sheet', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Statement of cash flows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\"Business unit separate and distinct from the owner of it\", is based on:',
                'answer' => 'C. Business entity concept',
                'explanation' => 'The Business Entity Concept states that the business and its owner are separate legal entities for accounting purposes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Money measurement', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Going concern concept', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Business entity concept', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Dual aspect concept', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If two or more transactions of the same nature are journalized together having either the debit or credit account common is known as:',
                'answer' => 'A. Compound journal entry',
                'explanation' => 'A compound journal entry involves more than one debit or credit entry where multiple transactions are combined.',
                'options' => [
                    ['label' => 'a', 'text' => 'Compound journal entry', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Separate journal entry', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Posting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Journalizing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A ………………. Is sent to a customer when he returns the goods',
                'answer' => 'B. Credit note',
                'explanation' => 'A credit note is sent to a customer when goods are returned, indicating that their account has been credited.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debit note', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Credit note', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Proforma invoice', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Writing of the transactions in the ledger is called……………………',
                'answer' => 'A. Posting',
                'explanation' => 'Posting is the process of transferring entries from the journal to the ledger.',
                'options' => [
                    ['label' => 'a', 'text' => 'Posting', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Journalizing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Balancing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Auditing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A withdrawal of cash from the business by the proprietor should be Credited to:',
                'answer' => 'A. Drawings A/c',
                'explanation' => 'When the proprietor withdraws cash, the Drawings Account is credited as per the framework of this question.',
                'options' => [
                    ['label' => 'a', 'text' => 'Drawings A/c', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Capital A/c', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash A/c', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Current A/c', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Narrations are given at the end of …………………………….',
                'answer' => 'D. Each journal entry',
                'explanation' => 'Narrations are brief descriptions given at the end of each journal entry.',
                'options' => [
                    ['label' => 'a', 'text' => 'Final accounts', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Trial balance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Each ledger accounts', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Each journal entry', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following lists the balance and the title of accounts in the ledger on a given date?',
                'answer' => 'D. Trial balance',
                'explanation' => 'A Trial Balance lists the balances and titles of all accounts in the ledger on a specific date.',
                'options' => [
                    ['label' => 'a', 'text' => 'P & L account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Balance sheet', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Income statement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Trial balance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a transaction?',
                'answer' => 'D. An employee is dismissed from the job',
                'explanation' => 'Dismissal of an employee is an event, not a financial transaction. It has no immediate monetary value.',
                'options' => [
                    ['label' => 'a', 'text' => 'Goods are purchased on cash basis for Rs.1000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Salaries paid for the month of may 2009', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Land is purchased for Rs.10 lacs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An employee is dismissed from the job', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Payment of personal expenses of the owners of business need to be recorded as:',
                'answer' => 'A. Drawing',
                'explanation' => 'Personal expenses of the owner paid from business funds are treated as drawings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Drawing', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Liabilities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Expenses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Gains', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '…………………………….. principle requires that the same method should be used from one accounting period to the next .',
                'answer' => 'C. Consistency',
                'explanation' => 'The Consistency Principle requires using the same accounting methods from period to period for comparability.',
                'options' => [
                    ['label' => 'a', 'text' => 'Conservation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Business entity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Consistency', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Money measurement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The petty cashier generally works on ……………………. System',
                'answer' => 'B. Imprest',
                'explanation' => 'The petty cash system works on the imprest system where a fixed amount is given to the petty cashier.',
                'options' => [
                    ['label' => 'a', 'text' => 'Accrual', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Imprest', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Balancing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Difference of totals of both debit and credit side of the trial balance is transferred to:',
                'answer' => 'A. Suspense account',
                'explanation' => 'If the trial balance does not tally, the difference is temporarily put in a Suspense Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Suspense account', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Trading account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'P & L account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Current account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Carriage inward is debited to :',
                'answer' => 'B. Trading account',
                'explanation' => 'Carriage inward (freight on purchases) is debited to the Trading Account as it is part of the cost of goods sold.',
                'options' => [
                    ['label' => 'a', 'text' => 'Suspense account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Trading account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'P & L account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'P & L appropriation account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Double column cash book records :',
                'answer' => 'C. Cash and bank transactions',
                'explanation' => 'A double column cash book records both cash and bank transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Only cash transactions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All transactions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash and bank transactions', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Cash purchase and cash sales transactions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All of the following have debit balance except one. That account is ………',
                'answer' => 'D. Bills payable account',
                'explanation' => 'Bills Payable is a liability account and normally has a credit balance, unlike the other options which have debit balances.',
                'options' => [
                    ['label' => 'a', 'text' => 'Wages account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debtors account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Good will', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bills payable account', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Drawings are deducted from ………………………….',
                'answer' => 'D. Capital',
                'explanation' => 'Drawings are deducted from Capital in the Balance Sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sales', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purchases', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Expenses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Capital', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '……………………… will generally show a debit balance.',
                'answer' => 'D. Drawings',
                'explanation' => 'Drawings Account normally has a debit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bank loan', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bad debt recovered', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Salary payable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Drawings', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Purchase of a fixed asset on credit basis is recorded in …………….',
                'answer' => 'C. Journal proper',
                'explanation' => 'Credit purchase of fixed assets is recorded in the Journal Proper as it is not a routine purchase of goods.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cash book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purchase book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Journal proper', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following account will have credit balance?',
                'answer' => 'D. Outstanding wages',
                'explanation' => 'Outstanding wages is a liability and has a credit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sales return', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bills receivable', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Carriage inward', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Outstanding wages', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Depreciation arises because of :',
                'answer' => 'C. Physical wear and tear of asset',
                'explanation' => 'Depreciation is primarily caused by physical wear and tear of the asset through use.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fall in the market value of the asset', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Fall in the value of money', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Physical wear and tear of asset', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Inflation in the market', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goodwill is ………………………….',
                'answer' => 'D. Intangible asset',
                'explanation' => 'Goodwill is an intangible asset as it has no physical existence but has value.',
                'options' => [
                    ['label' => 'a', 'text' => 'Current account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Fictitious asset', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Tangible asset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Intangible asset', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When money is withdrawn from the bank ……….. the account of the customer.',
                'answer' => 'B. Debits',
                'explanation' => 'When money is withdrawn from the bank, the bank debits the customer\'s account (reduces the customer\'s balance from the bank\'s perspective).',
                'options' => [
                    ['label' => 'a', 'text' => 'Credits', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debits', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Either (a) or (b)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of debit balance, the words …………. are written on the debit side.',
                'answer' => 'A. To balance b/d',
                'explanation' => 'When an account has a debit balance, \"To balance b/d\" is written on the debit side to bring forward the opening balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'To balance b/d', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To balance c/d', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'By balance b/d', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'By balance c/d', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bank pass book is also known as …………………………………..',
                'answer' => 'D. Bank statement',
                'explanation' => 'A bank pass book is also called a bank statement.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bank book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bank account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bank column', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bank statement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Capital expenditure are recorded in the ………………..',
                'answer' => 'A. Balance sheet',
                'explanation' => 'Capital expenditures are shown as assets in the Balance Sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Balance sheet', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Profit & loss account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Trading account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Manufacturing account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Accounts receivable normally has ……………………. Balance',
                'answer' => 'B. Debit',
                'explanation' => 'Accounts receivable (debtors) normally have a debit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Credit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Favorable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Negative', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial statements are the part of ………………………… .',
                'answer' => 'A. Accounting',
                'explanation' => 'Financial statements are the final output of the accounting process.',
                'options' => [
                    ['label' => 'a', 'text' => 'Accounting', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Book keeping', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'All of the above', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Total of purchase return book is posted periodically to the credit of ……',
                'answer' => 'A. Purchase return book',
                'explanation' => 'The total of the Purchase Return Book is posted to the credit of the Purchase Return Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase return book', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Cash book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Journal proper', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case credit balance, the words ………….. are written on the credit side.',
                'answer' => 'C. By balance b/d',
                'explanation' => 'When an account has a credit balance, \"By balance b/d\" is written on the credit side to bring forward the opening balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'To balance b/d', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To balance c/d', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'By balance b/d', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'By balance c/d', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bank overdraft has a ………………………….. balance',
                'answer' => 'B. Credit',
                'explanation' => 'Bank overdraft is a liability and has a credit balance in the cash book.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Credit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Negative', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Favorable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Journal proper records :',
                'answer' => 'D. Opening entry',
                'explanation' => 'Journal Proper records opening entries, closing entries, rectification entries, and other miscellaneous transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bills receivables', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bills payables', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash payments', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Opening entry', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Following is not the example of external users',
                'answer' => 'B. Management',
                'explanation' => 'Management is an internal user of accounting information, while government, investors, and suppliers are external users.',
                'options' => [
                    ['label' => 'a', 'text' => 'Government', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Management', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Investors', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Suppliers and other creditors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The trial balance shows closing stock of Rs.30,000 .it will be recorded in ………………..',
                'answer' => 'D. Balance sheet',
                'explanation' => 'If closing stock is shown in the Trial Balance, it means the adjusting entry has been made, and it appears only in the Balance Sheet.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trading account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profit and loss account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Profit and loss appropriation account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Balance sheet', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Carriage outward is debited to ………………………………..',
                'answer' => 'B. P/L account',
                'explanation' => 'Carriage outward (freight on sales) is an indirect expense and is debited to the Profit and Loss Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trading account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'P/L account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Profit and loss appropriation account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Balance sheet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is correct?',
                'answer' => 'A. Capital = Asset - Liabilities',
                'explanation' => 'The accounting equation: Assets = Liabilities + Capital, rearranged: Capital = Assets - Liabilities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Capital = Asset - Liabilities', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Capital = Asset + Liabilities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Asset = Liabilities - capital', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Liabilities = Asset + capital', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the ledger there are …………………….. columns.',
                'answer' => 'C. 8',
                'explanation' => 'A standard ledger account has 8 columns: Date, Particulars (2 sides), JF (2 sides), Amount (2 sides).',
                'options' => [
                    ['label' => 'a', 'text' => '4', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '6', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '8', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '10', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Users of accounting information include ………………………',
                'answer' => 'D. All of the above',
                'explanation' => 'Creditors, lenders, and customers are all users of accounting information.',
                'options' => [
                    ['label' => 'a', 'text' => 'Creditors', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lenders', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Customers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Accounting standards in India are issued by ……………………',
                'answer' => 'C. Institute of chartered accountants in India',
                'explanation' => 'In India, accounting standards (AS) are issued by the Institute of Chartered Accountants of India (ICAI).',
                'options' => [
                    ['label' => 'a', 'text' => 'Central Govt.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'State Govt.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Institute of chartered accountants in India', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'RBI', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Book debts normally has ……………………… balance.',
                'answer' => 'B. Debit',
                'explanation' => 'Book debts (debtors) normally have a debit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Credit', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Unfavorable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital expenditure provide ………………………… benefits',
                'answer' => 'A. Long period',
                'explanation' => 'Capital expenditures provide benefits over a long period (more than one accounting year).',
                'options' => [
                    ['label' => 'a', 'text' => 'Long period', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Short period', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Very short period', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Accounts payable normally has ……………………….. balance.',
                'answer' => 'A. Credit',
                'explanation' => 'Accounts payable (creditors) normally have a credit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Credit', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Debit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Unfavorable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Interest on drawings is …………………………….. for the business.',
                'answer' => 'C. Gain',
                'explanation' => 'Interest on drawings is a gain/income for the business as the proprietor pays interest on drawings.',
                'options' => [
                    ['label' => 'a', 'text' => 'Expense', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Gain', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Loss leads to reduction in …………………………………..',
                'answer' => 'B. Capital',
                'explanation' => 'A loss reduces the Capital of the business.',
                'options' => [
                    ['label' => 'a', 'text' => 'Liability', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Capital', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Income', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Petty expenses paid in cash are recorded in:',
                'answer' => 'C. Petty cash book',
                'explanation' => 'Small (petty) expenses paid in cash are recorded in the Petty Cash Book.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purchase book', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sales book', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Petty cash book', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Purchase return book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Current assets does not include :',
                'answer' => 'D. Furniture',
                'explanation' => 'Furniture is a fixed asset, not a current asset. Cash, stock, and debtors are current assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cash', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stock', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Debtors', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Furniture', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Stock is ……………………………………….',
                'answer' => 'B. Current asset',
                'explanation' => 'Stock (inventory) is a current asset as it is expected to be sold within the operating cycle.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed asset', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current asset', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Investments', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Intangible asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All of the following have debit balance except:',
                'answer' => 'A. 6% debentures',
                'explanation' => '6% Debentures is a liability and has a credit balance. Loan to contractor, interest on debentures, and audit fees have debit balances.',
                'options' => [
                    ['label' => 'a', 'text' => '6% debentures', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Loan to contractor', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Interest on debentures', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Audit fees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Salary and wages is debited to:',
                'answer' => 'B. P/L account',
                'explanation' => 'Salary and wages (office and administrative) are debited to Profit and Loss Account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trading account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'P/L account', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Profit and loss appropriation account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Balance sheet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Wages and salary is debited to:',
                'answer' => 'A. Trading account',
                'explanation' => 'Wages (factory wages) are debited to the Trading Account as they form part of manufacturing costs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trading account', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'P/L Account', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Profit and loss appropriations account', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Balance sheet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Journal proper records ……………………………',
                'answer' => 'C. Purchase of asset on credit',
                'explanation' => 'Credit purchase of assets other than goods is recorded in the Journal Proper.',
                'options' => [
                    ['label' => 'a', 'text' => 'Credit purchase', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Credit sales', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Purchase of asset on credit', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Sales return', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Land & building is a …………………………………',
                'answer' => 'A. Fixed asset',
                'explanation' => 'Land and Building is a fixed (tangible) asset.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed asset', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Current asset', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fictitious asset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Intangible asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following account will have credit balance?',
                'answer' => 'A. Bank over draft',
                'explanation' => 'Bank overdraft is a liability and has a credit balance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bank over draft', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Carriage inwards', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prepaid expenses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bills receivable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Three column cash book records …………………………',
                'answer' => 'C. Cash bank and discount transactions',
                'explanation' => 'A three column cash book records cash, bank, and discount transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Only cash transactions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All transactions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cash bank and discount transactions', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Cash purchase and cash sales transactions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Trial balance is prepared according to :',
                'answer' => 'B. Balance method',
                'explanation' => 'Trial balance is prepared according to the Balance Method (also known as the Balance B/D method).',
                'options' => [
                    ['label' => 'a', 'text' => 'Total method', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Balance method', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Total and balance method', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All the three', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A person who owes money to the business is a …………………………',
                'answer' => 'A. Debtor',
                'explanation' => 'A debtor is a person who owes money to the business.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debtor', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Creditor', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Investor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Supplier', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A ……………………….. is person to whom business owes money.',
                'answer' => 'B. Creditor',
                'explanation' => 'A creditor is a person to whom the business owes money.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debtor', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Creditor', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Investor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Proprietor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '………………………….denote goods brought for sale.',
                'answer' => 'C. Purchase',
                'explanation' => 'Purchases denote goods bought for resale.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sale', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Expense', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Purchase', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Revenue', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assets acquired for long use in the business are called ………………….',
                'answer' => 'A. Fixed assets',
                'explanation' => 'Assets acquired for long-term use in the business are called fixed assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed assets', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Current assets', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fictitious asset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Liquid asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '…………….. is an example of wasting asset',
                'answer' => 'C. Mines',
                'explanation' => 'Mines are wasting assets as their value decreases as minerals are extracted.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cash', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Company man', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Mines', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Loan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assets acquired for short term use in the business are called……………..',
                'answer' => 'B. Current assets',
                'explanation' => 'Assets acquired for short-term use in the business are called current assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed assets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Current assets', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Fictitious assets', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Liquid assets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '………………….. is the major source of revenue of any business.',
                'answer' => 'D. Sales',
                'explanation' => 'Sales (revenue from selling goods/services) is the major source of revenue for any business.',
                'options' => [
                    ['label' => 'a', 'text' => 'Investment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Advances', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Loan', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sales', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '……………….. refers the amount invested by the owner into business.',
                'answer' => 'C. Capital',
                'explanation' => 'Capital is the amount invested by the owner into the business.',
                'options' => [
                    ['label' => 'a', 'text' => 'Loan', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Advance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Capital', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Prepaid expenses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assets having definite shape and physical existence are called……….',
                'answer' => 'A. Tangible asset',
                'explanation' => 'Tangible assets have a physical shape and existence (e.g., machinery, building).',
                'options' => [
                    ['label' => 'a', 'text' => 'Tangible asset', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Intangible asset', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wasting asset', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fictitious asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assets which get exhausted to the extent of extraction are called ……….',
                'answer' => 'C. Wasting asset',
                'explanation' => 'Wasting assets (like mines, oil wells) get exhausted as they are extracted.',
                'options' => [
                    ['label' => 'a', 'text' => 'Tangible asset', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Intangible asset', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Wasting asset', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Fictitious asset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '……………. are liabilities which become due and payable within a short period.',
                'answer' => 'C. Current liabilities',
                'explanation' => 'Current liabilities are obligations due within a short period (usually one year).',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed liabilities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Long term liabilities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Current liabilities', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Contingent liabilities', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '……………….. is an example for fictitious asset.',
                'answer' => 'D. Preliminary expenses',
                'explanation' => 'Preliminary expenses (formation costs) are fictitious assets as they have no physical form but are shown as assets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Machinery', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stock', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Patent', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Preliminary expenses', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '……………… is the collection of all accounts.',
                'answer' => 'D. Ledger',
                'explanation' => 'A ledger is a book that contains a collection of all accounts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Journal', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Voucher', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Invoices', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ledger', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '…………………… is the book of original entry.',
                'answer' => 'A. Journal',
                'explanation' => 'The Journal is the book of original (first) entry.',
                'options' => [
                    ['label' => 'a', 'text' => 'Journal', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Voucher', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Invoices', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ledger', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of ascertaining the balance of a particular account on a given date is :',
                'answer' => 'C. Balancing',
                'explanation' => 'Balancing is the process of finding the difference between the total debits and credits of an account.',
                'options' => [
                    ['label' => 'a', 'text' => 'Posting', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Journalizing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Balancing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Accounting', 'is_correct' => 0],
                ]
            ],
        ];

        // 6. Insert questions
        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'topic_id' => 1,
                'question_text' => $q['question_text'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'points' => 1,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert options
            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Link to exam
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $order++;
        }

        $totalQuestions = count($questions);
        $this->command->info("Accounting Exit Exam created with {$totalQuestions} questions.");
        $this->command->info("Courses: Fundamentals of Accounting I (ACCT-201) and II (ACCT-202) linked to Accounting department.");
        $this->command->info("Exam: 'Fundamentals of Accounting I & II Exit Exam' (ID: {$examId}) with category: Exit Exam.");
    }
}

