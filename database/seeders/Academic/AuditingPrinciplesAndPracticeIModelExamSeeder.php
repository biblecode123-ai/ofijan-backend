<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuditingPrinciplesAndPracticeIModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10054;
        $courseId = 2719;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'AUD-504', 'name' => 'Auditing Principles and Practice I Model Examination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Auditing Principles and Practice I Model Examination (AUD-504).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Auditing Principles and Practice I Model Examination',
            'description' => 'Model examination question bank for Auditing Principles and Practice I (Questions 1-50), covering the meaning and types of audit, statutory and internal audit, internal control and internal check, audit programme and audit working papers, errors of accounting, verification, valuation, investigation, auditor liability, government audit, materiality, audit evidence and audit risk.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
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
                'question_text' => 'Audit is a systematic examination of ______.',
                'answer' => 'A',
                'explanation' => 'Auditing is the systematic examination and evaluation of an entity\'s accounting records, financial statements and related evidence in order to form an independent conclusion. Vouching, verification and checking are individual audit procedures or techniques rather than the overall activity, so the correct answer is auditing.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Auditing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Vouching', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Verification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Checking', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is not a kind of audit?',
                'answer' => 'D',
                'explanation' => 'Statutory and private audit, government and continuous audit, and the classification of continuous, final, interim, cash, cost and management audit are all recognised ways of classifying audit. Since each group consists of recognised classifications, none of them is necessarily excluded, so the correct answer is none of these.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Statutory and private audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Government and continuous audit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Continuous, final, interim, cash, cost and management audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of these', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'An audit which is compulsory by law is called ______.',
                'answer' => 'D',
                'explanation' => 'A statutory audit is an audit required by legislation or other applicable law. Whether a particular entity is subject to a statutory audit depends on the jurisdiction and the type of entity, but the audit required by law is the statutory audit.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Government audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Internal audit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cost audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Statutory audit', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'An audit done by employees of the business undertaking is called ______.',
                'answer' => 'D',
                'explanation' => 'Internal audit is performed by personnel working within the organisation, or by an internal audit function established by the organisation, to evaluate controls, risk management, governance and operations. A management audit is performed by external consultants, while a final audit is conducted at the end of the financial year.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Final audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Management audit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Government audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal audit', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Management audit is otherwise called ______.',
                'answer' => 'B',
                'explanation' => 'Management auditing evaluates the efficiency and effectiveness of management and of the organisation\'s operations, so it is commonly referred to as an efficiency audit or operational audit. Cost audit examines cost records and a cash audit examines cash receipts and payments, neither of which describes a management audit.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Final audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Efficiency audit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Cost audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cash audit', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A number of checks and controls exercised in a business to ensure its efficient working are known as ______.',
                'answer' => 'A',
                'explanation' => 'Internal check is an arrangement of duties and procedures under which the work of one employee is automatically checked by another employee, and it forms part of the broader internal control system. Internal audit is a separate function that evaluates the system, while an interim check is not a recognised control term.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Internal check', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Internal control', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Internal audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Interim check', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An internal auditor is appointed by ______.',
                'answer' => 'A',
                'explanation' => 'Internal auditors are generally appointed by the organisation\'s management or governing body, depending on the organisation\'s governance structure. This differs from the appointment of an external statutory auditor, who is appointed for the entity by the members or by the body empowered under the applicable law.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The management', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The shareholders', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The government', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The statutory body', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An audit conducted for a part of the accounting year is called ______.',
                'answer' => 'D',
                'explanation' => 'An interim audit is performed during the accounting period, before the financial year has ended, and it may cover transactions and balances for part of the year. A periodical audit is repeated at regular intervals, and a partial or cost audit has a different focus.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Periodical audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Partial audit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Cost audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Interim audit', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Audit means ______.',
                'answer' => 'C',
                'explanation' => 'Auditing involves examining accounting records, vouchers and supporting evidence in order to obtain sufficient appropriate evidence for forming an audit conclusion. Recording transactions is the function of bookkeeping, and preparing final accounts is the function of accounting, not auditing.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recording business transactions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Preparing final accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Examination of books, accounts, vouchers, etc.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Preparing final accounts', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An audit programme is prepared ______.',
                'answer' => 'A',
                'explanation' => 'An audit programme is a structured list of the audit procedures to be performed. It helps the auditor and the audit staff organise, supervise and document the audit work, so it is prepared for that purpose.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To help the auditor and audit staff know the work to be done', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'To help the accountant prepare the balance sheet', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To help the company submit its accounts', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To help shareholders file returns', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The auditor shall report on the accounts examined by him/her ______.',
                'answer' => 'A',
                'explanation' => 'For a company statutory audit, the external auditor\'s report is ordinarily addressed to the shareholders or members of the entity, subject to the applicable legal framework. A report addressed to the court, the bank or the general public would not be the ordinary form of an auditor\'s report.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To the shareholders', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'To the court', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To the bank', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To the general public', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When a transaction has not been recorded in the books of account either wholly or partially, the error is called ______.',
                'answer' => 'B',
                'explanation' => 'An error of omission occurs when a transaction is completely or partly omitted from the accounting records. An error of commission occurs when a transaction is recorded but with the wrong amount, party or particulars, and an error of principle occurs when a transaction is recorded contrary to an accounting principle.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Error of commission', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Error of omission', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compensating error', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Error of principle', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Verification of the value of assets and liabilities, reserves, provisions and the amount of profit or loss is called ______.',
                'answer' => 'B',
                'explanation' => 'A balance sheet audit focuses particularly on verifying assets, liabilities and related balances, including reserves, provisions and the amounts that determine the reported profit or loss. Continuous, interim and partial audits describe timing or scope rather than this particular focus.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Continuous audit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Balance sheet audit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Interim audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Partial audit', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A sale of Rs. 50,000 to Mr. A was entered as a sale to Mr. B. This is an example of:',
                'answer' => 'B',
                'explanation' => 'The transaction was recorded, but it was posted to the wrong customer\'s account. That is an error of commission. An error of omission would have been no record at all, and an error of principle would involve applying the wrong accounting treatment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Error of omission', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Error of commission', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compensating error', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Error of principle', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Recording a transaction twice in the books of original entry is an error of ______.',
                'answer' => 'C',
                'explanation' => 'Recording the same transaction twice results in an error of duplication, which overstates the affected transaction and the related balances. An error of commission concerns wrong particulars within a single entry, and duplication is a distinct defect.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Principle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Commission', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Duplication', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Omission', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Errors and frauds already committed can be discovered under the system of ______.',
                'answer' => 'A',
                'explanation' => 'Internal audit independently reviews controls, transactions, records and processes, and it is therefore specifically capable of detecting errors and frauds that have already occurred. Internal control and internal check are broader preventive systems that form part of normal operations and do not, in themselves, constitute an independent review function.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Internal audit', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Internal check', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Internal control', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Goods sent on an approval basis have been recorded as credit sales. This is an example of:',
                'answer' => 'A',
                'explanation' => 'Goods sent on approval are not normally treated as completed sales until the conditions for recognising the sale are satisfied. Recording them as credit sales therefore applies an accounting principle incorrectly, which makes it an error of principle rather than an error of commission, omission or duplication.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Error of principle', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Error of commission', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Error of omission', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Error of duplication', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Errors of principle are due to ______.',
                'answer' => 'B',
                'explanation' => 'An error of principle occurs when a transaction is recorded contrary to an applicable accounting principle, such as treating a capital expenditure as revenue expenditure, so it is caused by a wrong allocation between capital and revenue. Wrong particulars in the books of original entry describe an error of commission.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Wrong entry of the transaction in the books of original entry', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Wrong allocation of expenditure between capital and revenue', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Mistake in payment of a commission', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mistake in payment of salary', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The auditor of a government company shall be appointed by ______.',
                'answer' => 'B',
                'explanation' => 'Under the specific statutory framework that this question refers to, the auditor of a government company is appointed by the central government rather than by the company itself or its shareholders. The exact appointment mechanism is jurisdiction-specific and depends on the applicable company law.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The government company itself', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The central government', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The shareholders', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The debenture holders', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An auditor of a company will be held liable under company law ______.',
                'answer' => 'A',
                'explanation' => 'Deliberately destroying, concealing or mutilating documents, vouchers and books with the intention of deceiving any person can create legal liability. Merely being an auditor, or having examined all company documents, does not of itself establish liability.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'If he/she destroys, mutilates, conceals, etc., documents, vouchers, books, etc., with a view to deceiving any person', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'If he/she has examined all company documents', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'If he/she has not contravened the relevant statutory provisions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'If he/she is an auditor of the company', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The main objective of auditing the cash book may be ______.',
                'answer' => 'B',
                'explanation' => 'Examination of the cash book primarily establishes whether all cash receipts and cash payments have been completely and accurately recorded and properly supported. Checking the bank balance is only one consequence of that work, and internal control is examined separately.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To verify assets and liabilities', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To ensure that all receipts and payments have been properly recorded', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'To check the internal control system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To check the bank balance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A good audit report should at least meet one of the following qualifications ______.',
                'answer' => 'A',
                'explanation' => 'An audit communication should communicate relevant findings clearly and on a timely basis, and where appropriate it may include constructive recommendations concerning weaknesses identified by the audit. A good report does not conceal mistakes, and it must be based on factual information and on the financial statements rather than being independent of them.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It should offer constructive and timely suggestions to management', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'It should not point out mistakes', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It should not be based on factual information', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It should not be based on the balance sheet', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Verification is ______.',
                'answer' => 'C',
                'explanation' => 'Verification involves obtaining evidence about the existence, ownership or rights, completeness and other relevant attributes of assets and liabilities recorded in the books. It is therefore broader than simply examining the books, which is only one part of the process.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The art of recording business transactions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'An examination of books of accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The act of establishing the accuracy and existence/rights of items recorded in the books of accounts', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The main object of investigation is ______.',
                'answer' => 'A',
                'explanation' => 'An investigation is undertaken for a specific purpose, and its principal object is to discover errors, frauds, irregularities or particular facts relating to a defined matter. Prevention of errors and frauds is primarily associated with controls, so it is not the main object of an investigation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To discover errors and frauds', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'To prevent errors and frauds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To verify statements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Internal controls and internal check are ______.',
                'answer' => 'C',
                'explanation' => 'Internal control is the broader system of policies, procedures and processes designed to achieve the organisation\'s objectives, and internal check is one component or technique within that broader control system. They are therefore not one and the same.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'One and the same', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Different', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Internal control includes internal check', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The liabilities of an auditor can be ______.',
                'answer' => 'C',
                'explanation' => 'Depending on the jurisdiction and the circumstances, an auditor may face civil liability for losses caused by negligence or breach of duty, and criminal liability where an applicable law establishes an offence. Official liability is not a recognised category of auditor liability.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Civil', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Criminal', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Civil and criminal', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Official', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Special audit is necessary for ______.',
                'answer' => 'A',
                'explanation' => 'In traditional auditing texts, a special audit or investigation is undertaken when there is a specific concern requiring detailed examination, such as suspected inefficiency, irregularities or a particular problem affecting the entity. It is triggered by the circumstance and the purpose rather than automatically by the type of business.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An inefficient concern', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A processing concern', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A trading concern', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A manufacturing concern', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Audit of company accounts is ______.',
                'answer' => 'A',
                'explanation' => 'Where company law requires an audit, the company\'s financial statements must be audited by an appropriately qualified independent auditor. The exact legal requirement depends on the jurisdiction and the type of company, but where it applies it is compulsory.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compulsory', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Unnecessary', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Avoidable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dependent upon directors', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The company\'s auditor is expected to give ______.',
                'answer' => 'A',
                'explanation' => 'The auditor expresses an independent professional opinion on whether the financial statements are prepared, in all material respects, in accordance with the applicable financial reporting framework. Merely giving a factual position or a critical review would not meet the requirement of an audit opinion.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'His/her expert opinion about the accounts', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A factual position about the accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A critical review of the accounts', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Financial assistance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company auditor can be removed by ______.',
                'answer' => 'D',
                'explanation' => 'In the traditional company-law framework that this question refers to, removal of a company auditor is carried out through the prescribed shareholder or general-meeting process and is subject to the applicable legal requirements. The board, the managing director or an individual director cannot remove the auditor unilaterally. The precise procedure is jurisdiction-specific.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Board of directors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Managing director', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Any director', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'General meeting', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Audit in depth means ______.',
                'answer' => 'C',
                'explanation' => 'Audit in depth means tracing selected transactions in detail through the various stages of the accounting system in order to test the effectiveness of controls and the reliability of recording. Audit in depth is therefore intensive but selective, and is different from a detailed or item-by-item audit of every balance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Audit of each and every item', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Intensive audit of each and every item', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Intensive audit of a few items', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Audit of a few selected items', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The most difficult type of misstatement to detect may involve ______.',
                'answer' => 'D',
                'explanation' => 'An omitted sales transaction may be difficult to detect because there is no accounting entry to trace. It is a completeness problem, so the auditor must use procedures such as examining sequential invoices, shipping documents, customer receipts and subsequent cash collections to identify it.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Related-party purchases', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Related-party sales', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Overstatement of sales', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Omission of a sales transaction from being recorded', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Balance sheet audit includes verification of ______.',
                'answer' => 'D',
                'explanation' => 'A financial statement audit encompasses the financial statements as a whole, and verification procedures cover assets and liabilities and, where applicable, the related income and expenditure balances. Excluding any of these would not represent a complete balance sheet audit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Liabilities', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Income and expenditure accounts where appropriate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is not true about continuous audit?',
                'answer' => 'C',
                'explanation' => 'A continuous audit involves audit work performed throughout the accounting period at regular or frequent intervals, and it can be relatively costly. An effective internal control system tends to reduce the extent of continuous audit work required, so it does not create a need for continuous audit. The other three statements are true.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is conducted at regular intervals', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It may be carried out on a daily basis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is needed when the organization has a good internal control system', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is expensive', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In determining the level of materiality for an audit, what should not be considered?',
                'answer' => 'B',
                'explanation' => 'Materiality is determined using factors such as the nature and magnitude of misstatements, the needs of financial statement users and relevant financial information, including prior period information. The auditor\'s remuneration is a fee for services and it must not influence the materiality level set for the audit.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Prior year\'s errors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Auditor remuneration', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Adjusted interim financial statements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prior year\'s financial statements', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Analytical procedures used at the planning stage of an audit generally ______.',
                'answer' => 'D',
                'explanation' => 'Planning-stage analytical procedures help the auditor understand the entity and identify unusual relationships or trends that may indicate areas of increased audit risk. That understanding influences the planned nature, timing and extent of the other audit procedures and indicates important aspects of the business, so all of the statements are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Help determine the nature, timing, and extent of other audit procedures', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Direct attention to potential risk areas', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Indicate important aspects of the business', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is generally the least persuasive type of audit evidence?',
                'answer' => 'C',
                'explanation' => 'Evidence generated and retained by the client is generally less reliable than evidence obtained directly from an independent external source or evidence independently generated by the auditor. A carbon copy of a sales invoice inspected by the auditor is client-generated, so it is generally the least persuasive of the four.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Bank statements obtained from the client', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Documents obtained directly by the auditor from third parties', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Carbon copies of sales invoices inspected by the auditor', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Computations made by the auditor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement is generally correct about the reliability of audit evidence?',
                'answer' => 'B',
                'explanation' => 'Evidence generated within a system that has effective relevant internal controls is generally more reliable, because those controls reduce the risk of error and fraud. Audit evidence is normally persuasive rather than conclusive, and evidence routed through the client is not necessarily reliable, so only the second statement is correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To be reliable, evidence should be conclusive rather than persuasive', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'An effective internal control system generally increases the reliability of evidence generated within the system', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Evidence obtained from outside sources but routed through the client is necessarily highly reliable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All are correct', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An audit programme is prepared by ______.',
                'answer' => 'D',
                'explanation' => 'The audit programme is prepared under the responsibility of the auditor, and it may be developed with input from audit assistants. The auditor remains responsible for directing and supervising the audit work, so the programme is properly attributed to the auditor and his or her audit assistants.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The auditor', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The client', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The audit assistants', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The auditor and his/her audit assistants', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following best describes the primary purpose of preparing an audit programme?',
                'answer' => 'C',
                'explanation' => 'The audit programme sets out the procedures designed to obtain sufficient appropriate audit evidence, which is the central purpose of the audit procedures. Detecting errors or fraud and assessing audit risk are important considerations, but risk assessment informs the design of the programme rather than being its primary purpose.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To detect errors or fraud', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To comply with GAAP', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'To gather sufficient appropriate audit evidence', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'To assess audit risk', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The auditor has a right to ______.',
                'answer' => 'D',
                'explanation' => 'Subject to applicable law, an auditor is entitled to obtain the information and explanations necessary for the purpose of the audit, and that information may be sought from the relevant employees and officers of the entity. Both statements are therefore correct, which makes both B and C the answer.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Obtain information and explanations', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Obtain information and explanations from employees and officers', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Obtain information and explanations necessary for the purpose of the audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both B and C', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The part of government audit concerned with examining whether money has been spent for the purpose specified in the appropriation legislation is called ______.',
                'answer' => 'D',
                'explanation' => 'The audit of financial propriety examines whether public money has been used properly, economically and for authorised purposes. Audits of sanctions, of the provision of funds, and of compliance with rules and orders address different aspects of government expenditure, so they are not the correct answer.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Audit of sanctions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Audit of provisions of funds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Audit of rules and orders', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Audit of financial propriety', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Who is the custodian of audit working papers?',
                'answer' => 'B',
                'explanation' => 'Audit working papers are generally prepared and retained by the auditor. They document the audit procedures performed, the evidence obtained and the conclusions reached, and they remain the property of the auditor even though they relate to the entity that was audited.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shareholders', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Auditor', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Auditee', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managing director', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The term "audit" originated from the Latin word ______.',
                'answer' => 'A',
                'explanation' => 'The term audit is derived from the Latin word "audire", meaning "to hear". Historically, accounts were examined by hearing them read aloud to the auditor before written records became customary.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Audire', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Adhere', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Adihere', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is correct?',
                'answer' => 'A',
                'explanation' => 'In traditional auditing terminology, verification includes examining the existence, ownership, rights and valuation of assets and liabilities, so valuation forms an important part of verification. Valuation is not the wider concept, and an auditor\'s function does not extend to acting as a valuer.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Valuation is a part of verification', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Verification is a part of valuation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Valuation has nothing to do with verification', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Auditor is a valuer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Examination of accounting records undertaken for a special purpose is called ______.',
                'answer' => 'C',
                'explanation' => 'An investigation is a detailed examination conducted for a particular purpose, such as investigating suspected fraud, determining a financial position for a transaction, or examining specific irregularities. Internal check and internal control are elements of the control system rather than examinations for a special purpose.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Auditing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Internal check', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Investigation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Internal control', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Demand for audit involves all of the following except one. Which one is it?',
                'answer' => 'E',
                'explanation' => 'Audits may be demanded because they provide assurance, help address information asymmetry and conflicts of interest, support control and accountability, simplify complex financial information for users, and satisfy regulatory requirements. None of options A to D is excluded, so the correct answer is none of the above.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Control mechanism', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Resolving conflicts of interest', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Simplifying complexity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Regulatory requirements', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which type of audit evaluates efficiency and effectiveness?',
                'answer' => 'B',
                'explanation' => 'An operational audit evaluates the efficiency and effectiveness of an organisation\'s operations and processes. A financial statement audit primarily addresses whether the financial statements are fairly presented, and a compliance audit focuses on adherence to applicable requirements, so the correct answer is operational audit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Audit of financial statements', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Operational audit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compliance audit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a situation that impairs auditor independence?',
                'answer' => 'E',
                'explanation' => 'A financial interest in an audit client, certain litigation relationships with the client, improper acceptance of hospitality, goods or services from the client, and undue dependence on income from a single client can each create a threat to auditor independence. The exact treatment depends on the applicable ethical and professional requirements, but all four impair independence.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Investment interest in an audit client', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Litigation between the auditor and the client', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Improper acceptance of hospitality, goods, or services from the client', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Undue dependence on income from the client', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => '______ is the risk that occurs when an auditor fails to detect a material misstatement in the company\'s financial statements.',
                'answer' => 'B',
                'explanation' => 'Detection risk is the risk that the audit procedures performed will fail to detect a material misstatement that exists in the financial statements. Inherent risk is the susceptibility of an assertion to misstatement before controls are considered, and control risk is the risk that the entity\'s controls will fail to prevent, detect or correct a material misstatement.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Control risk', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Detection risk', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Inherent risk', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All', 'is_correct' => 0],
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

        $this->command->info('Auditing Principles and Practice I Model Examination seeded successfully with '.($order - 1).' questions.');
    }
}

