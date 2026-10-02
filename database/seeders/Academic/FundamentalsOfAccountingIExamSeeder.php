<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FundamentalsOfAccountingIExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10062;
        $courseId = 2727;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'ACCT-201', 'name' => 'Fundamentals of Accounting I', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Fundamentals of Accounting I (ACCT-201).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Fundamentals of Accounting I Model Exit Examination',
            'description' => 'Question bank for Fundamentals of Accounting I (Questions 1-50), covering the accounting equation and its application, the accounting concepts and principles, the double-entry system, the journal, the ledger, the trial balance, adjusting and closing entries, the statement of profit or loss and the statement of financial position, merchandising cost of goods sold, internal control, subsidiary ledgers, bank reconciliation and petty cash, receivables under the allowance method, notes receivable, and shipping terms.',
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

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $merchData = 'Use the following information: Merchandise inventory, March 1 = $35,000; Merchandise inventory, March 31 = $40,000; Purchases = $384,000; Purchase returns and allowances = $11,000; Purchase discounts = $3,000; Freight-in = $6,000. ';

        $questions = [
            [
                'question_text' => 'The liabilities and owner\'s equity of Ajaib Co. are $65,000 and $79,500, respectively. What is the amount of the company\'s assets?',
                'answer' => 'C',
                'explanation' => 'The accounting equation states that assets equal liabilities plus owner\'s equity. Adding the liabilities of $65,000 to owner\'s equity of $79,500 gives total assets of $144,500.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$14,500', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$79,500', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$144,500', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$65,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The liabilities of Rain Company equal one-fifth of its total assets. The owner\'s equity is $40,000. What is the amount of liabilities?',
                'answer' => 'B',
                'explanation' => 'Let liabilities be L. Since liabilities equal one-fifth of assets, and assets equal liabilities plus equity, then L equals one-fifth of (L plus $40,000). Multiplying both sides by five gives 5L equals L plus $40,000, so 4L equals $40,000 and liabilities are $10,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$10,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$50,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$100,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following are the only accounts of a small business owned by Cloud: Accounts Receivable = $1,600; Wages Payable = $700; Owner\'s Capital = $28,700; Building = $22,000; Cash = ? What is the amount of cash?',
                'answer' => 'C',
                'explanation' => 'Total assets equal liabilities plus owner\'s equity, which is $700 plus $28,700, giving $29,400. The known assets are accounts receivable of $1,600 plus a building of $22,000, or $23,600. Cash is therefore $29,400 minus $23,600, which is $5,800.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$22,900', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$8,500', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$5,800', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$4,800', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A debit may signify a(n):',
                'answer' => 'A',
                'explanation' => 'Assets normally carry debit balances, so a debit increases an asset account. Debits, by contrast, decrease liabilities, owner\'s equity, and revenues, while credits increase those accounts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Increase in an asset account', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Decrease in an asset account', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increase in a liability account', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Increase in owner\'s capital account', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The financial statement that shows the resources of a business and the sources of those resources is known as the:',
                'answer' => 'B',
                'explanation' => 'The statement of financial position, commonly called the balance sheet, reports assets, liabilities, and equity at a particular date. Assets represent the resources of the business, while liabilities and equity represent the sources of those resources.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Statement of profit or loss', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Statement of financial position', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Statement of changes in equity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cash flow statement', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If revenue was $50,000, expenses were $30,000, and the owner\'s withdrawals were $10,000, what is the amount of net income?',
                'answer' => 'A',
                'explanation' => 'Net income equals revenue minus expenses, which is $50,000 minus $30,000, giving $20,000 of net income. Owner withdrawals do not affect the calculation of net income because they represent a distribution of equity rather than an expense of the period.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20,000 net income', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$20,000 net loss', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$10,000 net loss', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$10,000 net income', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Amen Company\'s assets and liabilities were: beginning of year, assets $180,000 and liabilities $70,000; end of year, assets $350,000 and liabilities $150,000. During the year, the owner invested $25,000 and withdrew $30,000. What was the company\'s net income?',
                'answer' => 'D',
                'explanation' => 'Beginning equity was $180,000 minus $70,000, or $110,000, and ending equity was $350,000 minus $150,000, or $200,000, so equity increased by $90,000. Because ending equity equals beginning equity plus investment plus net income minus withdrawals, net income is $90,000 minus $25,000 plus $30,000, which is $95,000.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$25,000 net loss', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$95,000 net loss', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$30,000 net income', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$95,000 net income', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Mr. Rain owns three separate businesses and also has personal financial affairs. He records the financial activities of all three businesses and his personal affairs in one set of accounting records. Which accounting concept is violated?',
                'answer' => 'B',
                'explanation' => 'The business entity concept requires the financial affairs of a business to be kept separate from those of its owner, and where there are several businesses, separate from one another as well. Combining all of them in one set of records violates that concept.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Historical cost concept', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Business/economic entity concept', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Monetary measurement concept', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Accrual basis', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The accrual accounting concept that requires expenses to be recognized in the accounting period in which they help generate revenues is known as the:',
                'answer' => 'A',
                'explanation' => 'The matching principle associates expenses with the revenues they help generate, so both are recognized in the same accounting period. The revenue recognition principle, by contrast, determines when revenue itself is recognized.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Matching principle', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Revenue recognition principle', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Historical cost principle', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Going-concern principle', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT correct about the double-entry accounting system?',
                'answer' => 'D',
                'explanation' => 'Double-entry accounting does not mean recording a transaction twice as two separate transactions. It means that each transaction has at least two effects on accounts, recorded with equal total debits and total credits, which is what preserves the accounting equation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Every transaction affects at least two accounts.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Total debits must equal total credits.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The accounting equation is maintained through double-entry recording.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Each transaction must be recorded more than once as a separate transaction.', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which sequence correctly shows the flow of accounting data?',
                'answer' => 'D',
                'explanation' => 'A transaction occurs first, and a source document then provides documentary evidence of it. The transaction is recorded in the journal in chronological order and is subsequently posted to the ledger, where individual account balances are maintained.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Journal, Ledger, Source document, Transaction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Source document, Transaction, Journal, Ledger', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Transaction, Source document, Ledger, Journal', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transaction, Source document, Journal, Ledger', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A journal contains all of the following information EXCEPT:',
                'answer' => 'C',
                'explanation' => 'The journal records transactions in chronological order, showing the date, the accounts affected, an explanation, and the debit and credit amounts. The running or current balance of each individual account is maintained in the ledger rather than in the journal.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chronological recording of transactions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The date and accounts affected by transactions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The current balance of each account', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Debit and credit amounts for accounts affected by transactions', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following are the normal account balances of Cloud Company: Cash = $5,000; Service Revenue = $85,000; Salaries and Wages Payable = $4,000; Salaries and Wages Expense = $40,000; Rent Expense = $10,000; Owner\'s Capital = $42,000; Owner\'s Drawings = $15,000; Equipment = $61,000. What is the total of the debit column of the trial balance?',
                'answer' => 'A',
                'explanation' => 'The debit balances are cash of $5,000, salaries and wages expense of $40,000, rent expense of $10,000, owner\'s drawings of $15,000, and equipment of $61,000. Adding these gives $5,000 plus $40,000 plus $10,000 plus $15,000 plus $61,000, which is $131,000, equal to the credit column of service revenue, wages payable, and owner\'s capital.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$131,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$216,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$91,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$116,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Posting refers to:',
                'answer' => 'C',
                'explanation' => 'Posting is the process of transferring information from the journal to the individual accounts in the ledger. Recording transactions in the journal is journalizing, while classifying items by their nature is part of preparing the financial statements.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recording transactions in the journal', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Classifying transactions based on their nature', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Transferring journal entries to the appropriate ledger accounts', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Transferring ledger entries to the journal', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A financial statement that reports the financial performance of a business for a period is the:',
                'answer' => 'C',
                'explanation' => 'The statement of profit or loss reports revenues, expenses, and the resulting profit or loss for a specified accounting period. The statement of financial position and the statement of changes in equity are prepared for a point in time, while the statement of cash flows explains movements in cash.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Statement of cash flows', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Statement of financial position', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Statement of profit or loss', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Statement of changes in equity', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following normally does NOT result in a cash outflow?',
                'answer' => 'C',
                'explanation' => 'Depreciation is a non-cash expense. It allocates the cost of a long-lived asset over its useful life and reduces reported profit, but it involves no current cash payment. Paying a liability, repaying a loan, and paying a dividend all require an outflow of cash.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Payment of a liability', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Repayment of a loan', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Depreciation expense', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Payment of a dividend', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following events is NOT recorded in the accounting records?',
                'answer' => 'B',
                'explanation' => 'An inquiry by a customer does not create a measurable financial transaction and normally has no accounting entry, because it neither exchanges value nor creates an obligation. Paying an employee, performing a service, and a customer purchasing a service all give rise to recordable transactions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A company pays an employee for work performed.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A customer inquires about the availability of a service.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A customer purchases a service.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A company performs a service for a customer.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following accounts normally has a credit balance rather than a debit balance?',
                'answer' => 'C',
                'explanation' => 'Unearned revenue is a liability, because the business has received payment before providing the related goods or services, and liabilities normally carry credit balances. Accounts receivable, dividends and drawings, and expenses all normally carry debit balances.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accounts Receivable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dividends/Drawings', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unearned Revenue', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Supplies Expense', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT an asset with a limited useful life?',
                'answer' => 'B',
                'explanation' => 'Land normally has an indefinite useful life and is therefore not depreciated, unlike other natural resources which are depleted. Buildings, office equipment, and prepaid expenses all have limited periods of use or benefit and are subject to depreciation or amortisation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Office equipment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Land', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Building', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prepaid expenses', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT included in the asset section of a corporation\'s statement of financial position?',
                'answer' => 'C',
                'explanation' => 'Common stock is a component of shareholders\' equity, because it represents owners\' claims on the corporation, not a resource owned by it. Buildings, inventory, and investments are all assets and appear in the asset section.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Building', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Inventory', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Common stock', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Investment', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a characteristic of the cash basis of accounting rather than the accrual basis?',
                'answer' => 'C',
                'explanation' => 'Under the cash basis, revenue is recognized when cash is received and expenses when cash is paid, so recognition follows the movement of cash. Under the accrual basis, revenue is recognized when earned and expenses when incurred, which requires adjusting entries to record accrued and deferred items.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Revenues are recognized when earned.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Expenses are recognized when incurred.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Revenues and expenses are recognized primarily when cash is received or paid.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Adjusting entries are required to recognize all accrued revenues and expenses.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Receivables that are no longer expected to be collected because of circumstances such as bankruptcy or disappearance of the debtor are commonly referred to as:',
                'answer' => 'B',
                'explanation' => 'When a receivable is determined to be uncollectible it is described as a bad debt or an uncollectible account, and the loss is reported as bad debt expense. Insurance, repair, and other operating expenses are unrelated to the collectability of a receivable.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Insurance expense', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Bad debts/uncollectible accounts', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Repair expense', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Operating expenses', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following accounts is classified as a current asset?',
                'answer' => 'D',
                'explanation' => 'Accounts receivable are amounts expected to be collected within the operating cycle or within one year, so they are reported as current assets. Office furniture and land are non-current assets, while accumulated depreciation is a contra-asset rather than an asset in its own right.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Office furniture', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Land', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Accumulated depreciation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Accounts receivable', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an example of an asset created by payment that expires as it is used?',
                'answer' => 'C',
                'explanation' => 'Prepaid rent represents a future economic benefit obtained by paying in advance, and as the rental period passes the prepaid amount is recognized as rent expense. Accounts receivable arise from credit sales, a promissory note is a claim, and an investment in bonds is a financial asset rather than a prepaid service.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accounts receivable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Promissory note', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prepaid rent', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Investment in bonds', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Unearned revenue is normally reported on the:',
                'answer' => 'B',
                'explanation' => 'Unearned revenue represents an obligation to provide goods or services in the future, so it is recorded as a liability on the statement of financial position. It is not an expense or a revenue item, and it is not reported on the statement of profit or loss.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Statement of profit or loss', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Statement of financial position', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Statement of changes in equity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The main purpose of adjusting entries is to:',
                'answer' => 'C',
                'explanation' => 'Adjusting entries ensure that revenues and expenses are recognized in the appropriate accounting period and that asset and liability balances are properly stated at the period end. Correcting errors and recording the initial investment are separate functions, and transferring temporary balances to permanent accounts is the function of closing entries.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Correct errors in journalizing and posting', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Record the initial investment by owners', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Measure assets, liabilities, revenues, and expenses accurately for the accounting period', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Transfer temporary account balances to permanent accounts', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Supplies account began the year with a balance of $1,000. During the year, supplies costing $4,000 were purchased. At December 31, supplies on hand were $600. What is the correct year-end adjusting entry?',
                'answer' => 'C',
                'explanation' => 'Supplies available during the year were the beginning balance of $1,000 plus purchases of $4,000, which is $5,000. With $600 of supplies still on hand, the amount used is $5,000 minus $600, or $4,400. The adjusting entry therefore debits Supplies Expense $4,400 and credits Supplies $4,400.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dr. Supplies $4,000; Cr. Cash/Accounts Payable $4,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dr. Supplies Expense $600; Cr. Supplies $600', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dr. Supplies Expense $4,400; Cr. Supplies $4,400', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Dr. Supplies $4,400; Cr. Supplies Expense $4,400', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'During January, a company received $120,000 in advance for services to be performed and recorded the amount as unearned service revenue. By December 31, services worth $100,000 had been performed. What adjusting entry is required?',
                'answer' => 'B',
                'explanation' => 'The company has now earned $100,000 of the amount previously recorded as a liability, so the unearned service revenue decreases by $100,000 and service revenue increases by the same amount. The remaining $20,000 stays in unearned service revenue, and no cash moves at the adjusting date.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dr. Accounts Receivable $100,000; Cr. Service Revenue $100,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dr. Unearned Service Revenue $100,000; Cr. Service Revenue $100,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Dr. Cash $120,000; Cr. Unearned Service Revenue $120,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dr. Unearned Service Revenue $120,000; Cr. Service Revenue $120,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT true about closing entries?',
                'answer' => 'B',
                'explanation' => 'Closing entries clear temporary accounts such as revenues, expenses, and withdrawals, and they close out Income Summary in order to determine the period profit or loss and update equity. Permanent accounts such as assets, liabilities, and capital are not closed and are never transferred to temporary accounts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They clear the balances of temporary accounts.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They transfer the balances of permanent accounts to temporary accounts.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'They transfer revenues and expenses through Income Summary to determine the period\'s profit or loss.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They update owner\'s equity for profit or loss and withdrawals.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Gross profit results when:',
                'answer' => 'B',
                'explanation' => 'Gross profit equals net sales revenue minus cost of goods sold, so it arises when net sales exceed the cost of the goods sold. Income tax expense, changes in inventory, and the relationship between operating and non-operating income are all dealt with after gross profit is determined.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sales revenue exceeds income tax expense', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Net sales revenue exceeds cost of goods sold', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Ending inventory exceeds beginning inventory', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Operating income exceeds non-operating income', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following accounts would NOT appear in a post-closing trial balance?',
                'answer' => 'B',
                'explanation' => 'Service revenue is a temporary account that is closed at the end of the accounting period, so it carries a zero balance after closing and does not appear in a post-closing trial balance. Permanent accounts such as cash, accumulated depreciation, and retained earnings continue to appear.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cash', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Service Revenue', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Accumulated Depreciation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Retained Earnings', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => $merchData.'Determine the cost of goods purchased for March.',
                'answer' => 'A',
                'explanation' => 'Net purchases equal purchases of $384,000 less purchase returns and allowances of $11,000 and purchase discounts of $3,000, which gives $370,000. Adding freight-in of $6,000 produces a cost of goods purchased of $376,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$376,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$384,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$370,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$405,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => $merchData.'Determine the cost of goods available for sale during March.',
                'answer' => 'C',
                'explanation' => 'Cost of goods available for sale equals beginning inventory plus cost of goods purchased. Adding beginning inventory of $35,000 to the cost of goods purchased of $376,000 gives $411,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$405,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$371,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$411,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$384,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => $merchData.'Determine the cost of goods sold for March.',
                'answer' => 'B',
                'explanation' => 'Cost of goods sold equals cost of goods available for sale minus ending inventory. Deducting ending inventory of $40,000 from the cost of goods available for sale of $411,000 gives cost of goods sold of $371,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$370,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$371,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$405,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$384,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The policies and procedures used by management to safeguard assets, ensure reliable accounting information, and promote compliance with laws and regulations are called:',
                'answer' => 'A',
                'explanation' => 'Internal controls are the policies and procedures designed to safeguard assets, improve the reliability of accounting information, promote operational effectiveness, and support compliance with laws and regulations. Systems analysis, design, and implementation are information-systems activities rather than control structures.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Internal controls', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Systems analysis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Systems design', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Systems implementation', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When there are a large number of individual accounts with a common characteristic, they are commonly maintained in a separate ledger called a:',
                'answer' => 'A',
                'explanation' => 'A subsidiary ledger holds detailed records that support a related general ledger control account, such as an accounts receivable ledger supporting Accounts Receivable. Creditors ledger and accounts payable ledger are simply particular examples of a subsidiary ledger, and they are not the general term sought here.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Subsidiary ledger', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Creditors ledger', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Accounts payable ledger', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Accounts receivable ledger', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In preparing a bank reconciliation, a deposit in transit is:',
                'answer' => 'B',
                'explanation' => 'A deposit in transit has already been recorded by the company but has not yet been credited by the bank, so it appears on the bank statement side only. It is therefore added to the balance per the bank statement in order to arrive at the adjusted cash balance, and it requires no journal entry.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Added to the balance per the depositor\'s books', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Added to the balance per the bank statement', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Deducted from the balance per the depositor\'s books', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deducted from the balance per the bank statement', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In preparing a bank reconciliation, a credit memo issued by the bank for an amount such as a note collected by the bank is:',
                'answer' => 'A',
                'explanation' => 'A bank credit memo increases the bank balance above the balance shown on the depositor\'s books. If the company has not yet recorded the collection, interest, or other credit, the amount must be added to the balance per the depositor\'s books.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Added to the balance per the depositor\'s books', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Added to the balance per the bank statement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deducted from the balance per the depositor\'s books', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deducted from the balance per the bank statement', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In preparing a bank reconciliation, a nonsufficient-funds (NSF) check is:',
                'answer' => 'C',
                'explanation' => 'An NSF check was previously recorded by the company as a cash receipt and has now been returned unpaid by the bank. Because the bank balance already reflects the deduction, the amount must be deducted from the balance per the depositor\'s books, and a journal entry is required to reinstate Accounts Receivable and reduce Cash.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Added to the balance per the depositor\'s books', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Added to the balance per the bank statement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deducted from the balance per the depositor\'s books', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Deducted from the balance per the bank statement', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In preparing a bank reconciliation, an outstanding check is:',
                'answer' => 'D',
                'explanation' => 'An outstanding check has been recorded by the company but has not yet been presented to and paid by the bank, so it is still shown as a deduction on the bank statement. It is therefore deducted from the balance per the bank statement, and no journal entry is needed because the company has already recorded the payment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Added to the balance per the depositor\'s books', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Added to the balance per the bank statement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Deducted from the balance per the depositor\'s books', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Deducted from the balance per the bank statement', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A petty cash fund is:',
                'answer' => 'D',
                'explanation' => 'A petty cash fund is established to handle relatively small payments that would be inconvenient to process through the normal disbursement system, based on the estimated need for such payments over a specified period. The fund is then replenished whenever the remaining cash falls to a predetermined level or at the end of the period, depending on the system used, so all three statements are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Used to pay relatively small amounts.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Established based on the estimated need for small cash disbursements during a specified period.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Replenished when the amount of cash remaining reaches a predetermined level or at the end of a specified period, depending on the system.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Journal entries resulting from a bank reconciliation are generally required for:',
                'answer' => 'C',
                'explanation' => 'Journal entries are required for reconciling items that affect the company\'s own books, whether they increase cash, such as interest earned or a note collected by the bank, or decrease cash, such as service charges or NSF checks. Items such as outstanding checks and deposits in transit need no journal entry because the company has already recorded them.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Items that require an increase to the company\'s book cash balance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Items that require a decrease to the company\'s book cash balance', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both A and B', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Items already recorded by the company but merely not yet cleared by the bank', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'At the end of the fiscal year, Accounts Receivable has a balance of $200,000 and Allowance for Doubtful Accounts has a credit balance of $14,000. What is the expected net realizable value of accounts receivable?',
                'answer' => 'B',
                'explanation' => 'The amount expected to be realized is the gross accounts receivable less the allowance, because the allowance is a contra-asset representing the portion estimated to be uncollectible. Deducting $14,000 from $200,000 gives a net realizable value of $186,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$14,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$186,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$200,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$214,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'At December 31, 2022, Star Company\'s management estimates uncollectible accounts expense at 1% of net credit sales of $2,000,000. The Allowance for Uncollectible Accounts currently has a credit balance of $5,000. What is the correct adjusting entry?',
                'answer' => 'A',
                'explanation' => 'Under the percentage-of-credit-sales method, bad debt expense is computed directly as a percentage of net credit sales, so one per cent of $2,000,000 is $20,000. The existing allowance balance is disregarded in this calculation, and the adjusting entry debits Uncollectible Accounts Expense $20,000 and credits the Allowance for Uncollectible Accounts $20,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dr. Uncollectible Accounts Expense $20,000; Cr. Allowance for Uncollectible Accounts $20,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Dr. Uncollectible Accounts Expense $15,000; Cr. Allowance for Uncollectible Accounts $15,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dr. Uncollectible Accounts Expense $25,000; Cr. Allowance for Uncollectible Accounts $25,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dr. Uncollectible Accounts Expense $20,000; Cr. Accounts Receivable $20,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An aging analysis on December 31, 2022 indicates that Northern Company\'s uncollectible accounts should total $90,000. The Allowance for Uncollectible Accounts currently has a credit balance of $30,000. What adjusting entry is required?',
                'answer' => 'C',
                'explanation' => 'The aging method determines the required ending balance of the allowance rather than the expense itself. Since the required ending allowance is $90,000 and the existing credit balance is $30,000, an additional $60,000 is needed, so the entry debits Uncollectible Accounts Expense $60,000 and credits the Allowance for Uncollectible Accounts $60,000.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dr. Uncollectible Accounts Expense $30,000; Cr. Allowance for Uncollectible Accounts $30,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dr. Uncollectible Accounts Expense $90,000; Cr. Allowance for Uncollectible Accounts $90,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dr. Uncollectible Accounts Expense $60,000; Cr. Allowance for Uncollectible Accounts $60,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Dr. Uncollectible Accounts Expense $120,000; Cr. Accounts Receivable $120,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bright Light Co. uses the allowance method. Accounts Receivable is $50,000 and the Allowance for Uncollectible Accounts has a credit balance of $8,000. A $3,000 receivable from Kehadi is determined to be uncollectible and is written off. What is the correct journal entry?',
                'answer' => 'B',
                'explanation' => 'Under the allowance method, the expense was recognized when the allowance was established, so writing off a specific account does not create a new bad debt expense. The entry therefore debits the Allowance for Uncollectible Accounts $3,000 and credits Accounts Receivable of Kehadi $3,000, which reduces both sides of the balance sheet equally.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Dr. Uncollectible Accounts Expense $3,000; Cr. Accounts Receivable-Kehadi $3,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Dr. Allowance for Uncollectible Accounts $3,000; Cr. Accounts Receivable-Kehadi $3,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Dr. Allowance for Uncollectible Accounts $8,000; Cr. Accounts Receivable-Kehadi $8,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dr. Accounts Receivable-Kehadi $3,000; Cr. Allowance for Uncollectible Accounts $3,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the maturity value of a 90-day, 12% note for $10,000? Assume a 360-day year.',
                'answer' => 'C',
                'explanation' => 'The interest is the face value multiplied by the annual rate and the time fraction, so $10,000 at 12 per cent for 90 of 360 days is $300. The maturity value is the face value plus that interest, giving $10,300.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$8,800', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$10,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$10,300', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$11,200', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the due date of a $12,000, 90-day, 8% note receivable dated November 8? Assume the date of the note is excluded when counting the 90 days.',
                'answer' => 'C',
                'explanation' => 'Excluding the date of the note, the remaining days in November are 30 minus 8, which is 22 days, and December and January contribute 31 days each, giving 84 days in total. The remaining 6 days of the 90-day term fall in February, so the note is due on February 6.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'January 31', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'December 31', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'February 6', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'February 5', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For April, sales were $500,000, sales discounts were $10,000, sales returns and allowances were $40,000, and cost of merchandise sold was $150,000. What was the gross profit?',
                'answer' => 'D',
                'explanation' => 'Net sales equal sales less sales discounts and sales returns and allowances, so $500,000 minus $10,000 minus $40,000 gives net sales of $450,000. Gross profit is net sales minus cost of merchandise sold, which is $450,000 minus $150,000, or $300,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$350,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$200,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$400,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$300,000', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'On April 5, 2022, merchandise is sold on account for $10,000, FOB shipping point, with credit terms of 1/10, n/30. Freight is $500. Which statement is NOT correct?',
                'answer' => 'A',
                'explanation' => 'Under FOB shipping point, ownership passes to the buyer when the goods are shipped, so the buyer is responsible for paying the $500 freight and the seller is not. The discount for payment within the discount period is one per cent of $10,000, which is $100, and with terms of 1/10 counted from the April 5 invoice date, April 15 is the last day on which the discount is available.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The seller is responsible for paying the freight cost.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The buyer is responsible for paying the freight cost.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The discount for payment within the discount period is $100.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'If the invoice is paid after April 15, 2022, the 1% discount is no longer available.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
        ];

        $order = 1;
        DB::beginTransaction();
        try {
            foreach ($questions as $q) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['question_text'],
                    'question_type' => 'mcq',
                    'answer' => $q['answer'],
                    'explanation' => $q['explanation'],
                    'bloom_level' => $q['bloom_level'],
                    'approved' => 1,
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_label' => $opt['option_label'],
                        'option_text' => $opt['option_text'],
                        'is_correct' => $opt['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $examId,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $order++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->command->info('Fundamentals of Accounting I Model Exit Examination seeded successfully with '.($order - 1).' questions.');
    }
}

