<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuditingPrinciplesAndPracticesExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10019;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $accountingDeptId = DB::table('departments')->where('topic_name', 'Accounting')->value('id');

        if (!$accountingDeptId) {
            $this->command->error('Accounting department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 32, 'code' => 'ACCT-307', 'name' => 'Auditing Principles and Practices', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 32, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Auditing Principles and Practices (ACCT-307).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Auditing Principles and Practices Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $accountingDeptId,
            'course_id' => 32,
            'total_time' => 180,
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
                'question_text' => 'Goods purchased but not recorded in the purchase register is ________________',
                'answer' => 'A. an error of omission',
                'explanation' => 'When goods are purchased but not recorded, it is an error of omission.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'an error of omission', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'to reduce profits', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'an error of commission', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'affect on agreement of trial balance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Working papers are the property of the ________________',
                'answer' => 'B. auditor',
                'explanation' => 'Working papers are the property of the auditor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'client and auditor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'auditor', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'client', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'equity shareholders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following documents is not relevant for vouching of sales ________________',
                'answer' => 'D. sales department attendance record',
                'explanation' => 'The sales department attendance record is not relevant for vouching sales.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'daily cash sales summary', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'credit memos', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'delivery challans', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sales department attendance record', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The main object of an Audit is ________________',
                'answer' => 'B. expression of an opinion on true and fair view of accounts',
                'explanation' => 'The main objective of an audit is to express an opinion on whether financial statements give a true and fair view.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'to ensure that final accounts are prepared', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'expression of an opinion on true and fair view of accounts', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'to ensure the future viability of the enterprise', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'detection and prevention of frauds and errors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An Audit Programme must be prepared ________________',
                'answer' => 'A. before commencement of an audit',
                'explanation' => 'An audit programme must be prepared before the commencement of the audit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'before commencement of an audit', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'after completion of an audit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'after submission of an audit report', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'during the conduct of an audit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Analytical Review is ________________',
                'answer' => 'A. an audit technique',
                'explanation' => 'Analytical review is an audit technique used to evaluate financial information.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'an audit technique', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'audit in depth', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'a compliance procedure', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'reporting requirement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Audit in Depth means ________________',
                'answer' => 'D. detailed examination of selected transactions',
                'explanation' => 'Audit in depth means detailed examination of selected transactions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'none of the above', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'detailed examination of all transactions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'investigation of all transactions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'detailed examination of selected transactions', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Audit programme should be ________________',
                'answer' => 'A. flexible',
                'explanation' => 'An audit programme should be flexible to accommodate changes in circumstances.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'flexible', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'rigid', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'oral and flexible', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'oral', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________________ incorporates both Accounting and Administrative Controls.',
                'answer' => 'A. internal control',
                'explanation' => 'Internal control incorporates both accounting and administrative controls.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'internal control', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'internal check', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'statutory audit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'internal audit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Debtors are valued at ________________',
                'answer' => 'C. book value',
                'explanation' => 'Debtors are valued at book value (the amount receivable).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'realizable value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'as per articles of association', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'book value', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'decided by the customer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The main objective of Window Dressing is ________________',
                'answer' => 'B. to mislead investors',
                'explanation' => 'Window dressing is done to mislead investors by presenting a more favorable financial position.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increase liability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'to mislead investors', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'to reduce tax liability', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'to understate profits', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________________ document is not relevant for vouching cash purchases',
                'answer' => 'D. attendance record of cashier',
                'explanation' => 'The attendance record of the cashier is not relevant for vouching cash purchases.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'purchase order', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'goods inward register', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'purchase invoice', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'attendance record of cashier', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'To select a sample for Audit, the auditor should consider ________________',
                'answer' => 'A. all the above',
                'explanation' => 'To select a sample, the auditor should consider the size of the sample, volume of transactions, and adequacy of internal control.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all the above', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'the size of the sample', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the volume of transactions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'adequacy of internal control system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Secret reserves are shown on ________________',
                'answer' => 'B. none of the above',
                'explanation' => 'Secret reserves are not shown on the balance sheet as they are hidden.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'assets side of balance sheet', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'none of the above', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'liabilities side of balance sheet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'credit side of trading account', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Stock of goods on consignment should be valued at ________________',
                'answer' => 'C. cost of realizable value whichever is lower',
                'explanation' => 'Stock on consignment should be valued at cost or net realizable value, whichever is lower.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'none of the above', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'invoice price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost of realizable value whichever is lower', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'cost price', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________________ is not an error of Commission',
                'answer' => 'B. compensating error',
                'explanation' => 'A compensating error is not an error of commission.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'mathematical error', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'compensating error', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'posting error', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Telephone charges should be examined on the basis of ________________',
                'answer' => 'B. telephone bill',
                'explanation' => 'Telephone charges should be vouched with the help of the telephone bill.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cash memo', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'telephone bill', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'all the above', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'agreement with telephone department', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Auditor examines Bill of Lading in order to vouch ________________',
                'answer' => 'D. sales outside the country',
                'explanation' => 'A Bill of Lading is examined when vouching sales outside the country (export sales).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'sales within the state', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'all the above', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sales outside the state', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sales outside the country', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '________________ Asset, which is not subject to physical verification',
                'answer' => 'D. debtors',
                'explanation' => 'Debtors are not subject to physical verification as they are amounts receivable.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cash', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'furniture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'debtors', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Goods sold but not recorded in Sales Register is ________________',
                'answer' => 'B. an error of commission',
                'explanation' => 'Goods sold but not recorded in the sales register is an error of commission.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'compensating error', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'an error of commission', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'an error of omission', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Audit plan should be based on knowledge of the ________________',
                'answer' => 'D. client\'s business',
                'explanation' => 'The audit plan should be based on knowledge of the client\'s business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'client\'s reputation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'client\'s family', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'client\'s share capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'client\'s business', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Confirmation is ________________',
                'answer' => 'B. an audit technique',
                'explanation' => 'Confirmation is an audit technique used to verify account balances.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a compliance procedure', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'an audit technique', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'a principle of audit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________________ should be checked by the Auditor in verification of Machinery',
                'answer' => 'A. all the above',
                'explanation' => 'The auditor should check charges/liens, possession, and ownership during verification of machinery.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all the above', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'charge/liens', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the possession', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'ownership', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Closing stock with the consignee is to be shown as the Asset of ________________',
                'answer' => 'D. consignor',
                'explanation' => 'Closing stock with the consignee is shown as an asset of the consignor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'consignee', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'customer', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'all the above', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'consignor', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An auditor is like a',
                'answer' => 'B. Watch dog',
                'explanation' => 'An auditor is like a watch dog, not a bloodhound.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Blood hound', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Watch dog', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'May both according to situation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The term \'Audit\' is derived from a Latin word "audire" which means;',
                'answer' => 'C. To hear',
                'explanation' => 'The term audit is derived from the Latin word "audire" which means "to hear".',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To inspect', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To examine', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To hear', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To investigate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Process of verifying the documentary evidences of transactions are known as:',
                'answer' => 'C. Vouching',
                'explanation' => 'The process of verifying documentary evidence of transactions is known as vouching.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Auditing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Vouching', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Verification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Auditing is compulsory for',
                'answer' => 'C. Joint stock Companies',
                'explanation' => 'Auditing is compulsory for joint stock companies under the Companies Act.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Small scale business', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Partnership firms', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Joint stock Companies', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Proprietary Concerns', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The main object of an audit is ___',
                'answer' => 'D. Depends on the type of audit.',
                'explanation' => 'The main objective of an audit depends on the type of audit being conducted.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expression of expert opinion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Detection and Prevention of fraud and error', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both (a) and (b)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Depends on the type of audit.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Concealment of shortage by delaying the recording of cash receipts is known as',
                'answer' => 'C. Lapping',
                'explanation' => 'Lapping is the concealment of cash shortage by delaying the recording of cash receipts.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Embezzlement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Misappropriation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lapping', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Lapping is also known as:',
                'answer' => 'A. Teeming and lading',
                'explanation' => 'Lapping is also known as teeming and lading.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Teeming and lading', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Embezzlement', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Looping', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Hacking', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about opinion on financial statements?',
                'answer' => 'C. He is responsible for detection and prevention of frauds and errors in financial statements',
                'explanation' => 'The auditor is not primarily responsible for detection and prevention of frauds and errors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The auditor should express an opinion on financial statements.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'His opinion is no guarantee to future viability of business', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'He is responsible for detection and prevention of frauds and errors in financial statements', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'He should examine whether recognised accounting principle have been consistently', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A sale of Rs. 25,000 to A was entered as a sale to B. This is an example of _',
                'answer' => 'B. Error of commission',
                'explanation' => 'Recording a transaction in the wrong account is an error of commission.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Error of omission', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Error of commission', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Compensating error', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Error of principle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Goods sent on approval basis\' have been recorded as \'Credit sales\'. This is an example of _',
                'answer' => 'A. Error of principle',
                'explanation' => 'Recording goods sent on approval as credit sales is an error of principle.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Error of principle', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Error of commission', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Error of omission', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Error of duplication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is not true?',
                'answer' => 'B. Internal control system reduces the possibility of occurrence of employee fraud and management fraud',
                'explanation' => 'Internal control may reduce employee fraud but management fraud can override controls.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Management fraud is more difficult to detect than employee fraud', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Internal control system reduces the possibility of occurrence of employee fraud and management fraud', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The auditor\'s responsibility for detection and prevention of errors and frauds is similar.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All statements are correct.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As per AAS4, if auditor detects an error then -',
                'answer' => 'D. Both (b) and (c)',
                'explanation' => 'If an auditor detects an error, they should communicate it to management if material and ensure financial statements are adjusted.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'He should inform the management.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'He should communicate it to the management if it is material', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The auditor should ensure financial statements are adjusted for detected errors.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (b) and (c)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a limitation of audit as per AAS4?',
                'answer' => 'A. Objectivity of auditor\'s judgment',
                'explanation' => 'Objectivity is not a limitation but a requirement of audit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Objectivity of auditor\'s judgment', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Selective testing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Persuasiveness of evidence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Limitations of internal control system.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Internal audit is undertaken',
                'answer' => 'C. By a person appointed by the management',
                'explanation' => 'Internal audit is carried out by a person appointed by the management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'By independent auditor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Statutorily appointed auditor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'By a person appointed by the management', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'By a government auditor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The scope of internal audit is decided by the :',
                'answer' => 'B. Management',
                'explanation' => 'The scope of internal audit is decided by management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Shareholders', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Management', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Government', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Law', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Audit of banks is an example of -',
                'answer' => 'D. All of the above',
                'explanation' => 'Bank audit can be statutory audit, balance sheet audit, and concurrent audit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Statutory audit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Balance sheet audit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Concurrent audit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Concurrent audit is a part of',
                'answer' => 'C. Internal audit system',
                'explanation' => 'Concurrent audit is a part of the internal audit system.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Internal check system', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Continuous audit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Internal audit system', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Audit in depth is synonymous for',
                'answer' => 'D. Detailed audit',
                'explanation' => 'Audit in depth is synonymous with detailed audit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Complete audit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Completed audit', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Final audit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Detailed audit', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is not true about continuous audit?',
                'answer' => 'C. It is needed when the organization has a good internal control system',
                'explanation' => 'Continuous audit is needed when internal control is weak, not when it is good.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is conducted at regular interval', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It may be carried out on daily basis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is needed when the organization has a good internal control system', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'It is expensive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Internal check is carried on by',
                'answer' => 'D. Members of the staff',
                'explanation' => 'Internal check is carried out by members of the staff themselves.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Staff specially appointed for the purpose', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Internal auditor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Supervisor of the staff', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Members of the staff', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Errors of Omission are',
                'answer' => 'A. Technical errors',
                'explanation' => 'Errors of omission are technical errors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Technical errors', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Errors of principle', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compensating errors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Window dressing implies:',
                'answer' => 'D. Over Valuation of assets',
                'explanation' => 'Window dressing involves over-valuation of assets to present a better financial position.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Curtailment of expenses', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Checking of Wastages', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Under valuation of assets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Over Valuation of assets', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Test Checking refers to',
                'answer' => 'B. Checking of selected number of transactions',
                'explanation' => 'Test checking refers to checking a selected number of transactions rather than all.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Testing of accounts and records', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Checking of selected number of transactions', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Examination of adjusting and closing entries', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Checking of all transactions recorded', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is not correct about materiality?',
                'answer' => 'D. At the planning state, the auditor considers materiality at the financial statement level only',
                'explanation' => 'At the planning stage, materiality is considered at both the financial statement level and individual account level.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Materiality is a relative concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Materiality judgments involve both quantitative and qualitative judgments', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Auditor\'s consideration of materiality is influenced by the auditor\'s perception of the needs of an informed decision maker', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'At the planning state, the auditor considers materiality at the financial statement level only', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '…...the audit risks… the materiality and ……the audit effort',
                'answer' => 'A. Lower, Higher, Lower',
                'explanation' => 'Lower audit risk means higher materiality and lower audit effort.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Lower, Higher, Lower', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Lower, Lower, Higher', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Higher, Lower, Lower', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Lower, Higher, Higher', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When issuing unqualified opinion, the auditor who evaluates the audit findings should be satisfied that the',
                'answer' => 'C. Estimate of the total likely misstatement is more than materially level',
                'explanation' => 'For an unqualified opinion, the auditor should be satisfied that the total likely misstatement is less than materiality level.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Amount of known misstatement is documented in working papers', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Estimates of the total likely misstatement is less than materiality level', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Estimate of the total likely misstatement is more than materially level', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Estimates of the total likely misstatement cannot be made', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In determining the level of materiality for an audit, what should not be considered?',
                'answer' => 'B. The auditor\'s remuneration',
                'explanation' => 'The auditor\'s remuneration should not be considered when determining materiality.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Prior year\'s errors', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The auditor\'s remuneration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Adjusted interim financial statements', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Prior year\'s financial statements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Analytical procedures issued in the planning stage of an audit, generally',
                'answer' => 'D. All of the above',
                'explanation' => 'Analytical procedures in planning help determine the nature, timing, and extent of other procedures; direct attention to risk areas; and indicate important aspects of the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Helps to determine the nature, timing and extent of other audit procedures', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Directs attention to potential risk areas', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Indicates important aspects of business', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is most closely associated with analytical procedure applied at substantive stage?',
                'answer' => 'D. It helps to accumulate evidence supporting the validity of a specific account balance',
                'explanation' => 'At the substantive stage, analytical procedures help accumulate evidence supporting specific account balances.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It helps to study relationship among balance sheet accounts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It helps to discover material misstatements in the financial statements', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It helps to identify possible oversights', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It helps to accumulate evidence supporting the validity of a specific account balance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'For all audits of financial statements made in accordance with AAS14, the use of analytical procedures is at the discretion of the auditor in which stage?',
                'answer' => 'A. Substantive testing',
                'explanation' => 'The use of analytical procedures is at the auditor\'s discretion during substantive testing.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Substantive testing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Planning stage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Overall review stage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Verification refers to:',
                'answer' => 'A. Examining the physical existence and valuation of assets.',
                'explanation' => 'Verification involves examining the physical existence and valuation of assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Examining the physical existence and valuation of assets.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Examining the journal and ledger', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Examination of vouchers related to assets.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Stock should be valued at',
                'answer' => 'C. Cost or Market price whichever is lower.',
                'explanation' => 'Stock is valued at cost or market price, whichever is lower.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Market price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cost or Market price whichever is lower.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cost less depreciation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Auditor is not a valuer\', was stated in',
                'answer' => 'A. Kingston Cotton Mills case',
                'explanation' => 'The statement "Auditor is not a valuer" was established in the Kingston Cotton Mills case.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Kingston Cotton Mills case', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'London Oil Storage Co. Case', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'London and General Bank case', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Floating assets are valued at',
                'answer' => 'C. Cost or market price whichever is lower',
                'explanation' => 'Floating assets (current assets) are valued at cost or market price, whichever is lower.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Market price', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cost or market price whichever is lower', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cost less depreciation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Goods sold on the basis of \'sales or return\' should',
                'answer' => 'A. Be included in the stock',
                'explanation' => 'Goods sent on a sales or return basis should be included in the stock of the seller until accepted by the buyer.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Be included in the stock', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Not be included in the stock', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Not be checked by auditor', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Of the following, which is the least persuasive type of audit evidence?',
                'answer' => 'C. Carbon copies of sales invoices inspected by the auditor',
                'explanation' => 'Carbon copies of sales invoices are less persuasive as they are internal documents that can be manipulated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bank statements obtained from the client', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Documents obtained by auditor from third parties directly.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Carbon copies of sales invoices inspected by the auditor', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Computations made by the auditor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is, generally, correct about the reliability of audit evidence?',
                'answer' => 'B. Effective internal control system provides reliable audit evidence',
                'explanation' => 'An effective internal control system provides more reliable audit evidence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To be reliable, evidence should conclusive rather than persuasive', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Effective internal control system provides reliable audit evidence', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Evidence obtained from outside sources routed through the client', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All are correct.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In an audit of financial statements, substantive tests are audit procedures that __',
                'answer' => 'D. May be test of transactions, test of balance and analytical procedures',
                'explanation' => 'Substantive tests may include tests of transactions, tests of balances, and analytical procedures.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'May be eliminated for an account balance under certain conditions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Are designed to discover significant subsequent events', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Will increase proportionately when the auditor decreases the assessed level of control risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'May be test of transactions, test of balance and analytical procedures', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The nature, timing and extent of substantive procedures is related to assessed level of control risk',
                'answer' => 'C. Directly',
                'explanation' => 'The nature, timing, and extent of substantive procedures are directly related to the assessed level of control risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Randomly', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Disproportionately', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Directly', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Inversely', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following factors is most important in determining the appropriateness of audit evidence?',
                'answer' => 'A. The reliability of audit evidence and its relevance in meeting the audit objective',
                'explanation' => 'The reliability and relevance of audit evidence are most important in determining its appropriateness.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The reliability of audit evidence and its relevance in meeting the audit objective', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The objectivity and integrity of the auditor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The quantity of audit evidence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The independence of the source of evidence', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When is evidential matter, generally, considered sufficient?',
                'answer' => 'B. When it is enough to provide a basis for giving reasonable assurance regarding truthfulness',
                'explanation' => 'Evidence is sufficient when it provides a basis for reasonable assurance regarding the truthfulness of financial statements.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'When it constitutes entire population', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'When it is enough to provide a basis for giving reasonable assurance regarding truthfulness', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'When it is objective and relevant', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'When auditor collects and evaluates it independently', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not corroborative evidence?',
                'answer' => 'D. Worksheet supporting consolidated financial statements',
                'explanation' => 'A worksheet supporting consolidated financial statements is not corroborative evidence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Minutes of meetings', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Confirmations from debtors', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Information gathered by auditor through observation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Worksheet supporting consolidated financial statements', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is not true with respect to management representations obtained as per AAS11?',
                'answer' => 'B. It should always be in working',
                'explanation' => 'Management representations should always be in writing (not "in working").',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Authenticated copy of relevant minutes of meetings may be regarded as management representation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It should always be in working', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'It may be dated prior to the report date', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It should be addressed to the auditor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What would most appropriately describe the risk of incorrect rejection in terms of substantive testing?',
                'answer' => 'B. The auditor concludes that the balance is materially misstated when in actual fact it not',
                'explanation' => 'Risk of incorrect rejection is when the auditor concludes a balance is materially misstated when it is not.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The auditor concludes balance is materially correct when in actual fact it is not', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The auditor concludes that the balance is materially misstated when in actual fact it not', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The auditor has rejected an item for sample which was material', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following affects audit effectiveness?',
                'answer' => 'D. Both (a) and (c)',
                'explanation' => 'Both the risk of over-reliance and the risk of incorrect acceptance affect audit effectiveness.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk of over reliance', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Risk of incorrect rejection', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Risk of incorrect acceptance', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (a) and (c)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What would most effectively describe the risk of incorrect acceptance in terms of substantive audit testing?',
                'answer' => 'A. The auditor has ascertained that the balance is materially correct when in actual fact it is not',
                'explanation' => 'Risk of incorrect acceptance is when the auditor concludes a balance is correct when it is materially misstated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The auditor has ascertained that the balance is materially correct when in actual fact it is not', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The auditor concludes the balance is materially misstated when in actual fact is not', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The auditor has rejected an item from sample which was not supported by documentary evidence', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'He applies random sampling on data which is inaccurate and inconsistent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following Auditing Assurance Standard deals with Audit Planning?',
                'answer' => 'B. AAS8',
                'explanation' => 'AAS8 deals with Audit Planning.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'AAS7', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'AAS8', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'AAS9', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'AAS3', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Audit programme is prepared by',
                'answer' => 'D. The auditor and his audit assistants',
                'explanation' => 'The audit programme is prepared by the auditor and their audit assistants.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The auditor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The client', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The audit assistants', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The auditor and his audit assistants', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The working papers which auditor prepares for financial statements audit are: _',
                'answer' => 'C. Owned by the auditor',
                'explanation' => 'Working papers prepared by the auditor are owned by the auditor.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Evidence for audit conclusions', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Owned by the client', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Owned by the auditor', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Retained in auditor\'s office until a change in auditors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The quantity of audit working papers complied on engagement would most be affected by',
                'answer' => 'B. Auditor\'s experience and professional judgment',
                'explanation' => 'The quantity of working papers is most affected by the auditor\'s experience and professional judgment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Management\'s integrity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Auditor\'s experience and professional judgment', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Auditor\'s qualification', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Control risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best describes the primary purpose of audit programme preparation?',
                'answer' => 'C. To gather sufficient appropriate evidence',
                'explanation' => 'The primary purpose of an audit programme is to gather sufficient appropriate evidence.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To detect errors or fraud.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To comply with GAAP', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To gather sufficient appropriate evidence', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'To assess audit risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not an advantage of the preparation of working paper?',
                'answer' => 'D. To provide a guide for advising another client on similar issues',
                'explanation' => 'Working papers should not be used as a guide for advising other clients due to confidentiality.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'To provide a basis for review of audit work', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'To provide a basis for subsequent audits', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'To ensure audit work is being carried out as per programme', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To provide a guide for advising another client on similar issues', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The auditor\'s permanent working paper file should not normally, include',
                'answer' => 'A. Extracts from client\'s bank statements',
                'explanation' => 'Bank statements are current file items, not permanent file items.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Extracts from client\'s bank statements', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Past year\'s financial statements', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Attorney\'s letters', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Debt agreements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'For what minimum period should audit working papers be retained by audit firm?',
                'answer' => 'C. For a period auditor opines them to be useful in servicing the client',
                'explanation' => 'Working papers should be retained as long as they are useful in servicing the client.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'For the time period the entity remains a client of the audit firm.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'For a period of ten years', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'For a period auditor opines them to be useful in servicing the client', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'For the period the audit firm is in existence.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following factors would least likely affect the quantity and content of an auditor\'s working papers',
                'answer' => 'D. The content of management representation letter',
                'explanation' => 'The content of the management representation letter least affects the quantity and content of working papers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The assessed level of control risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The possibility of peer review', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The nature of auditor\'s report', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The content of management representation letter', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is true regarding an auditor\'s working papers?',
                'answer' => 'B. They should be considered as the principle support for the auditor\'s report',
                'explanation' => 'Working papers are the principal support for the auditor\'s report.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'They document the level of independence maintained by the auditor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'They should be considered as the principle support for the auditor\'s report', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'They should not contain details regarding weaknesses in the internal control system', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'They help the auditor to monitor the effectiveness of the audit firm\'s quality control', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement best describes the understanding with respect to ownership and custody of working papers prepared by an auditor?',
                'answer' => 'A. The working papers may be obtained by third parties when they appear to be relevant to issues raised in litigation',
                'explanation' => 'Working papers may be obtained by third parties when relevant to litigation issues.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The working papers may be obtained by third parties when they appear to be relevant to issues raised in litigation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'The safe custody of working papers is the responsibility of client, if kept at his premises', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'The working papers must be retained by an audit firm for a period of 10 years', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Successor auditors may have access to working papers of the predecessor auditors. The approval of client is not required.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The current file of the auditor\'s working papers, generally, should include',
                'answer' => 'C. A copy of financial statements',
                'explanation' => 'The current file of working papers should include a copy of the current year\'s financial statements.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A flowchart of the internal controls', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Organisation charts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'A copy of financial statements', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Copies of bond and debentures', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Knowledge of the entity\'s business does not help the auditor to',
                'answer' => 'A. Reduce inherent risk',
                'explanation' => 'Knowledge of the business helps identify, not reduce, inherent risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reduce inherent risk', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Identify problem areas', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Evaluate reasonableness of estimates', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Evaluate appropriateness of GAAP.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Payment for wage should be vouched with the help of',
                'answer' => 'B. Wage sheets',
                'explanation' => 'Wage payments should be vouched with the help of wage sheets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Piece Work Statement.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Wage sheets', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Minutes book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Bank pass book.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Payment for building purchased should be vouched with the help of',
                'answer' => 'A. Title Deed',
                'explanation' => 'Payment for building purchase should be vouched with the help of the title deed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Title Deed', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Correspondence with the brokers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Building Account', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cash book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Purchase returns should be vouched with the help of',
                'answer' => 'B. Credit notes',
                'explanation' => 'Purchase returns are vouched with the help of credit notes received from suppliers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Bought notes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Credit notes', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Goods inward book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cash book', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Receipts from sale of investments should be vouched with the help of',
                'answer' => 'B. Brokers Sold notes',
                'explanation' => 'Receipts from sale of investments should be vouched with brokers\' sold notes.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Brokers bought notes', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Brokers Sold notes', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Minutes book', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inventory of investment', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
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
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->command->info('Auditing Principles and Practices Exit Exam created with ' . count($questions) . ' questions.');
    }
}

