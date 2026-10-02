<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdvancedFinancialAccountingITutorialSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10053;
        $courseId = 2718;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'ACCT-503', 'name' => 'Advanced Financial Accounting I Tutorial Questions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Advanced Financial Accounting I Tutorial Questions (ACCT-503).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Advanced Financial Accounting I Tutorial Questions',
            'description' => 'Tutorial question set for Advanced Financial Accounting I covering IFRS 11 joint arrangements, IAS 28, IAS 19 employee benefits, IFRS 2 share-based payment, deferred tax, business combinations, IFRS 10 control, IFRS 12, IAS 36 impairment, IAS 41 agriculture, IFRS 8 segment reporting and IAS 34 interim reporting.',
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
                'question_text' => 'Which one of the following best expresses the objective of IFRS 11 in terms of its objective on entities that have an interest in joint arrangements?',
                'answer' => 'B',
                'explanation' => 'IFRS 11 Joint Arrangements sets out the principles for financial reporting by entities that have an interest in a joint arrangement. Its focus is establishing the accounting for such arrangements, so the correct objective is to establish principles for financial reporting. Regulating or unifying accounting policy and technique is the aim of standard-setting bodies such as the IASB and Accounting Standards Board, not of a single standard.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Regulate accounting policy to be applied', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Establish principles for financial reporting', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Achieve uniformity in the accounting policies used', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Unify the accounting techniques used', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which entities shall apply IFRS 11?',
                'answer' => 'C',
                'explanation' => 'IFRS 11 applies to every entity that is a party to a joint arrangement, whether or not that party has joint control. Joint control is relevant to how the arrangement is then classified and accounted for, but it is not a condition of applying the standard. Significant influence is the trigger for IAS 28 on associates, not IFRS 11.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Only those entities that have joint control over a joint arrangement', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Only those entities that have significant influence over a joint arrangement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Only those entities that are a party to a joint arrangement', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A joint arrangement can be either a:',
                'answer' => 'C',
                'explanation' => 'IFRS 11 classifies a joint arrangement into exactly two forms: a joint operation, where the parties have rights to the underlying assets and obligations for the liabilities, and a joint entity, where the arrangement is a separate vehicle whose net assets the parties share. "Joint subsidiary" and "joint venture" are not the terms used by IFRS 11, since a joint venture is described in IAS 28 as a form of joint arrangement accounted for using the equity method.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joint venture or joint subsidiary', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Joint operation or a joint venture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Joint operation or joint entity', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Joint entity or joint subsidiary', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Joint control is the contractually agreed sharing of control of an arrangement, which exists only when decisions about the relevant activities require the parties sharing control to have:',
                'answer' => 'C',
                'explanation' => 'Joint control under IFRS 11 exists only when the parties share control of the arrangement and decisions about the relevant activities require the unanimous consent of the parties. Where the parties instead exercise collective judgement, the arrangement is a joint operation rather than a joint entity. Professionalism, objectivity and unbiased decision-making are desirable qualities of the parties but are not the defining condition of joint control.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Highest level of professionalism', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Unanimous consent', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Collective judgement', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Unbiased decisions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following is not accounted for using the equity method?',
                'answer' => 'B',
                'explanation' => 'The equity method under IAS 28 applies to an investment in an associate and to an investment in a joint venture. A joint operation is not accounted for using the equity method: each party recognises its direct share of the assets, liabilities, revenue and expenses of the operation. A holding of between 20 and 50 per cent generally indicates an associate, and the equity method is used regardless of whether the investor is a company or an individual.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joint Venture', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Joint Operation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Associate', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Equity investment between 20 to 50%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to IAS 19 Employee Benefits, measurement of the long-term employee benefit obligation should be based on:',
                'answer' => 'A',
                'explanation' => 'IAS 19 requires defined benefit plans to be measured on the basis of the estimated present value of the total expected future benefits that will become payable in relation to the service provided by employees in return for the remuneration, discounted to present value. Unvested benefits relate to future service and are therefore not included, and the measurement uses future salary rates projected to the date of expected settlement rather than current rates. Accrued past service cost is recognised immediately as an expense.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'vested benefits at future salary rates', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'vested benefits at current salary rates', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'vested and non-vested benefits at future salary rates', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'vested and non-vested benefits at current salary rates', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'On 1 June 20X1 Bridget Ltd acquired an item of plant in return for an agreed consideration of 1,000 of its own shares. The plant was received on 1 June 20X1 and the obligation to transfer the shares was to be settled on 1 August 20X1. The fair value of the plant was $10,000 on 1 June 20X1. Bridget\'s share price was $8 on 1 June 20X1 and $9 on 30 June 20X1. In accordance with IFRS 2 Share-based Payment, Bridget should:',
                'answer' => 'D',
                'explanation' => 'For an equity-settled share-based payment, IFRS 2 requires the goods or services received and the corresponding increase in equity to be measured at the fair value of the equity instruments at the date the goods or services are received, which is the grant date. That date is 1 June 20X1, when the plant was received and the fair value of both the plant and the shares was known. The fair value of the plant of $10,000 and the equity settled of $10,000 are therefore recognised on 1 June 20X1. The later share price is irrelevant, and the entry cannot be deferred until the shares are actually transferred on 1 August 20X1 because a liability would then arise and the measurement basis would change to a cash-settled payment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'remeasure the equity to $9,000 on 30 June 20X1', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'initially recognize the plant and equity at $8,000 on 1 June 20X1', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'make no entry in relation to the transaction until 1 August 20X1', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'initially recognize the plant and equity at $10,000 on 1 June 20X1', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The following information relates to the affairs of Funny Money Ltd. At 30 June 20X2: trade receivables $150,000 debit; allowance for doubtful debts $8,000 credit. At 30 June 20X3: trade receivables $120,000 debit; allowance for doubtful debts $12,000 credit. For the year ended 30 June 20X3, sales revenue was $500,000 and doubtful debts expense was $15,000. Bad debts incurred during the year were written off against the allowance for doubtful debts. What is the amount of cash collected from trade receivables during 20X3?',
                'answer' => 'D',
                'explanation' => 'The allowance for doubtful debts is a contra asset, so the movement in the allowance identifies the bad debts written off: opening credit balance of $8,000 plus the doubtful debts expense of $15,000, less the closing credit balance of $12,000, gives bad debts written off of $11,000. The trade receivables ledger account then reconciles as opening $150,000 plus credit sales $500,000, less bad debts written off $11,000, less cash collected, giving closing $120,000. Therefore cash collected is $150,000 + $500,000 - $11,000 - $120,000 = $519,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$481,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$485,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$515,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$519,000', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The deferred tax account balances of Taxflow Ltd were: at 30 June 20X3, deferred tax liability $3,200 credit and deferred tax asset $2,650 debit; at 30 June 20X4, deferred tax liability $2,000 credit and deferred tax asset $1,900 debit. Income tax expense for the year ended 30 June 20X4 was $1,750. The current tax payable at 30 June 20X4 is $200 less than the current tax payable at the preceding year end. What was the amount of income tax paid during the year ended 30 June 20X4?',
                'answer' => 'C',
                'explanation' => 'Net deferred tax liability was $3,200 - $2,650 = $550 credit at the beginning and $2,000 - $1,900 = $100 credit at the end, so the net deferred tax balance decreased by $450. A decrease in net deferred tax is a credit to tax expense, so the deferred tax expense is negative $450. Since total income tax expense of $1,750 equals current tax expense plus deferred tax expense, the current tax expense is $1,750 + $450 = $2,200. Current tax payable fell by $200, so tax paid equals the current tax expense plus the decrease in the payable: $2,200 + $200 = $2,400.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nil', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$1,500', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$2,400', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$3,900', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following information relates to the activities of Cashin Ltd for a period; income tax may be ignored. Net cash inflows from operating activities $720,000; decrease in trade payables $23,000; decrease in inventory $11,500; increase in trade receivables $24,600; cash proceeds from the sale of plant (book value $25,000) $14,000; increase in allowance for doubtful debts $1,000. What is the profit for the period?',
                'answer' => 'D',
                'explanation' => 'Working backwards from net cash inflows from operating activities, the working capital movements already reflected in that figure must be reversed. The decrease in trade payables reduced cash by $23,000, the decrease in inventory added $11,500, and the increase in trade receivables reduced cash by $24,600, so the net effect on cash was -$36,100, which is added back to give $756,100. The plant was sold for $14,000 against a book value of $25,000, a $11,000 loss that is deducted in arriving at cash from operations and must be added back to determine profit. Profit is therefore $756,100 + $11,000 = $767,100.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$698,100', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$730,100', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$744,100', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$767,100', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'In relation to accounting for income taxes, which one of the following statements is correct?',
                'answer' => 'B',
                'explanation' => 'Income tax expense for the period is the sum of the current tax expense and the deferred tax expense, the latter being the movement in deferred tax assets and liabilities. A deferred tax liability arises from taxable temporary differences, not deductible ones, so option C reverses the correct treatment. Movements in deferred tax are normally recognised in profit or loss, but for a revaluation of a non-depreciable asset, or where the revaluation relates to an asset revalued through profit or loss, they may instead be recognised in other comprehensive income, so option D is too absolute.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Current tax expense is the sum of tax expense plus deferred tax expense', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tax expense is the sum of current tax expense plus deferred tax expense', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Deferred tax liabilities are determined from deductible temporary differences', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All movements in deferred tax assets and liabilities are recognized in the statement of profit or loss and other comprehensive income', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'At 30 June 20X3, the carrying amount of an asset is $100,000 and its tax base is $80,000. The tax rate is 30 per cent. At 30 June 20X3, in relation to this asset, which one of the following items would be recognized?',
                'answer' => 'B',
                'explanation' => 'Where the carrying amount of an asset exceeds its tax base, the difference is a taxable temporary difference of $100,000 - $80,000 = $20,000, which gives rise to a deferred tax liability of $20,000 x 30 per cent = $6,000. A deferred tax asset arises instead where the tax base exceeds the carrying amount, that is from a deductible temporary difference. The $24,000 in options C and D results from incorrectly applying the tax rate to the $80,000 tax base rather than to the $20,000 difference.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'deferred tax asset of $6,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'deferred tax liability of $6,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'deferred tax asset of $24,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'deferred tax liability of $24,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For the year ended 30 June 20X5, Hope Ltd had a taxable profit of $230,000. Comparative information from the tax calculations was: deferred tax asset $78,000 in 20X1 and $92,000 in 20X2; deferred tax liability $40,000 in 20X1 and $34,000 in 20X2. The tax rate is 30 per cent. What is the amount of the tax expense of Hope for the year ended 30 June 20X5?',
                'answer' => 'B',
                'explanation' => 'The current tax is 30 per cent of the taxable profit of $230,000, which is $69,000. The deferred tax asset increased by $14,000, which is a credit to tax expense, and the deferred tax liability decreased by $6,000, which is also a credit to tax expense. The total deferred tax credit is therefore $20,000. Total tax expense is the current tax expense of $69,000 less that deferred tax credit, giving $49,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$49,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$61,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$69,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For the year ended 30 June 20X5, Pringle Ltd had an accounting profit of $200,000 and a taxable profit of $170,000. The tax expense for the year was $60,000. At 30 June 20X5 it was determined that the company had a deferred tax liability of $27,000. Assume that there was no deferred tax asset at the beginning or end of the period. The tax rate is 30 per cent. Which one of the following statements is correct?',
                'answer' => 'B',
                'explanation' => 'The current tax is 30 per cent of the taxable profit of $170,000, which is $51,000. Since total tax expense of $60,000 equals current tax expense plus deferred tax expense, the deferred tax expense is $60,000 - $51,000 = $9,000, which is an increase in the deferred tax liability. As the closing deferred tax liability is $27,000, the opening deferred tax liability must be $27,000 - $9,000 = $18,000. Option C is wrong because the current tax expense is $51,000 rather than $33,000, and option D is wrong because the deferred tax expense is $9,000 rather than $27,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The deferred tax liability as at 30 June 20X4 was $0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The deferred tax liability as at 30 June 20X4 was $18,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The current tax expense for the year ended 30 June 20X5 was $33,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The deferred tax expense for the year ended 30 June 20X5 was $27,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'At 30 June 20X3, the gross amount of the accounts receivable of Atom Ltd was $10,000. At the same date, there was a related allowance for doubtful debts of $500. Revenue from sales is included in the statement of profit or loss and other comprehensive income in the same period as it is included in taxable profit. The tax rate is 30 per cent. At 30 June 20X3, Atom would recognize which one of the following items in its statement of financial position?',
                'answer' => 'A',
                'explanation' => 'The carrying amount of the receivable is the gross $10,000 less the allowance for doubtful debts of $500, which is $9,500. Since revenue is recognised in the accounting profit in the same period as it is taxable, the tax base of the receivable remains $10,000. The tax base therefore exceeds the carrying amount by $500, which is a deductible temporary difference, and it gives rise to a deferred tax asset of $500 x 30 per cent = $150. The $2,850 in options C and D results from incorrectly applying the tax rate to the $9,500 carrying amount rather than to the $500 difference.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'deferred tax asset of $150', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'deferred tax liability of $150', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'deferred tax asset of $2,850', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'deferred tax liability of $2,850', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The following information is available for Alpha Ltd. The taxable profit for the year ended 30 June 20X8 was $100,000. Deductible temporary differences were: accounts receivable $10,000 in 20X7 and $15,000 in 20X8; provision for employee benefits $65,000 in 20X7 and $80,000 in 20X8. Taxable temporary differences were: prepaid insurance $20,000 in 20X7 and $30,000 in 20X8. The tax rate is 30 per cent. What was the amount of the tax expense of Alpha for the year ended 30 June 20X8?',
                'answer' => 'B',
                'explanation' => 'The current tax is 30 per cent of the taxable profit of $100,000, which is $30,000. The accounts receivable deductible temporary difference increased by $5,000, giving a deferred tax credit of $1,500, and the provision for employee benefits increased by $15,000, giving a further credit of $4,500. The prepaid insurance taxable temporary difference increased by $10,000, giving a deferred tax charge of $3,000. The net deferred tax effect is therefore a credit of $3,000, so total tax expense is $30,000 - $3,000 = $27,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$24,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$27,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$30,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$33,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'On 31 December 20X9, SUFA Ltd revalued a depreciable asset to $160,000. The asset had not previously been revalued and the revaluation was recorded in accordance with IAS 16. Relevant data: cost of asset $101,250; statement of financial position carrying amount $90,000; tax written-down value $75,000; capital gains tax is not taxable; effective life of asset at 1 January 20Y0 is 8 years; tax rate 30 per cent. SUFA expects to recover the carrying amount of the asset by using it until the end of its useful life. Which one of the following journal entries should be processed to record the tax consequences of the revaluation?',
                'answer' => 'C',
                'explanation' => 'After the revaluation the carrying amount is $160,000 against a tax base of $75,000, giving a taxable temporary difference of $85,000 and a deferred tax liability of $85,000 x 30 per cent = $25,500. Before the revaluation the deferred tax liability was ($90,000 - $75,000) x 30 per cent = $4,500, so the increase in the deferred tax liability is $25,500 - $4,500 = $21,000. Because the revaluation was recognised in other comprehensive income through the revaluation surplus, the corresponding deferred tax increase is also recognised in other comprehensive income, debiting the revaluation surplus and crediting deferred tax liability for $21,000. Recognising the whole $25,500 in profit or loss, as in options A and D, would be incorrect.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Deferred tax expense $3,375 / Deferred tax liability $3,375', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Other comprehensive income - revaluation surplus $7,875 / Deferred tax liability $7,875', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Other comprehensive income - revaluation surplus $21,000 / Deferred tax liability $21,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Deferred tax expense $25,500 / Deferred tax liability $25,500', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'XYZ Company paid $4,000 in 20X1 for a piece of equipment with an expected life of four years and a residual value of zero. Straight-line depreciation was used for accounting purposes and diminishing value for tax purposes. Accounting profit before tax and taxable profit were: 20X1 $4,000 and $3,000; 20X2 $5,000 and $5,400; 20X3 $6,000 and $6,400; 20X4 $4,000 and $4,200. Assume a tax rate of 30 per cent applies, depreciation accounts for the difference between accounting profit before tax and taxable profit, and it is probable that future taxable profit will be sufficient to utilise any deductible temporary differences. From the information above, what item would be included in the books of XYZ at the end of 20X1?',
                'answer' => 'B',
                'explanation' => 'Accounting depreciation in 20X1 is $4,000 over four years with no residual value, which is $1,000, leaving an accounting carrying amount of $3,000. Taxable profit of $3,000 is $1,000 lower than accounting profit of $4,000 because the tax deduction in the first year is nil under the diminishing value method, so the tax base remains $4,000. The carrying amount of $3,000 is therefore $1,000 lower than the tax base, which is a taxable temporary difference, and it gives rise to a deferred tax liability of $1,000 x 30 per cent = $300 rather than a deferred tax asset.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'a deferred tax asset of $300', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'a deferred tax liability of $300', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'a deferred tax asset of $1,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'a deferred tax liability of $1,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'From the same information as the previous question about XYZ Company, when would the books of XYZ record a deferred tax asset of $180?',
                'answer' => 'D',
                'explanation' => 'Tracking the temporary difference year by year, the accounting carrying amount is $3,000, $2,000, $1,000 and nil while the tax base under the diminishing value method is $4,000, $2,000, $1,000 and $250. The taxable temporary differences are therefore $1,000, $1,000, $500 and negative $250, producing deferred tax liabilities of $300, $300, $150 and finally a deferred tax asset of only $75 in 20X4. A deferred tax asset of $180 never arises at any point, because only a single year produces a deductible temporary difference and that difference is $250 rather than $600.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '20X1', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '20X2', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '20X3', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Never', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'On 8 August 20X3, Alpha Ltd acquired 20,000 shares in Beta Ltd in return for an issue of 10,000 of its own shares. At that date, Alpha\'s shares had a current market value of $2.70 each. Shares of Beta have a current market value of $1.30 each. Fees paid to legal advisers for the transaction totalled $2,000. What is the amount of the consideration transferred?',
                'answer' => 'B',
                'explanation' => 'IFRS 3 requires the consideration transferred to be measured at the fair value of the shares issued, which is 10,000 shares x $2.70 = $27,000. The fair value of the 20,000 shares in Beta acquired is irrelevant because the consideration was settled in shares rather than in cash. The $2,000 of fees paid to legal advisers is not part of the consideration transferred: acquisition-related costs are recognised as an expense in profit or loss as incurred, under IFRS 3.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$26,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$27,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$28,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$29,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In relation to goodwill arising from a business combination, which one of the following statements is in accordance with IFRS 3 Business Combinations?',
                'answer' => 'C',
                'explanation' => 'IFRS 3 measures goodwill at the consideration transferred plus any non-controlling interest and any previously held equity interest, less the fair value of the identifiable net assets acquired. Goodwill is not amortised, because its useful life cannot be established, and it is instead tested for impairment at least annually. It is therefore measured at cost less accumulated impairment losses, and an impairment loss recognised in respect of goodwill is never reversed. The annual impairment test is required irrespective of whether circumstances suggest impairment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Goodwill should be measured at cost less accumulated amortization', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Goodwill should be amortized on a straight-line basis over its useful life', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Goodwill should be measured at cost less accumulated impairment losses', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Goodwill is only tested for impairment if circumstances indicate it may be impaired', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In accordance with IFRS 10 Consolidated Financial Statements and IFRS 12 Disclosure of Interests in Other Entities, a consolidated statement of financial position, or notes thereto, would not present information relating to which one of the following?',
                'answer' => 'C',
                'explanation' => 'A consolidated statement of financial position presents the group\'s assets and liabilities, which includes investments in subsidiaries, goodwill and any non-controlling interest arising on consolidation, together with the non-controlling interests\' share of the consolidated net assets. Loans to entities that are not related to the group are not group assets, because the group has no control over those counterparties, so they are neither consolidated nor presented in the consolidated statement of financial position. IFRS 12 requires disclosure of the group\'s interests in other entities, not of the group\'s dealings with unrelated parties.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'investments in subsidiaries', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'goodwill acquired by the group', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'loans to entities not related to the group', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'non-controlling interests\' share of consolidated net assets', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which one of the following statements is consistent with the principle of control as defined by IFRS 10 Consolidated Financial Statements?',
                'answer' => 'B',
                'explanation' => 'IFRS 10 defines control as the power of an investor to direct the relevant activities of an investee in order to obtain returns from that investee, which is both a power element and a returns element. Option B captures both limbs correctly. Exposure to a return on its own is insufficient, since some investors are exposed to returns without the power to obtain them. Power without returns does not constitute control either, so option C is incomplete. Option D describes the situation in which neither party has control rather than stating the definition of control.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The investor must be exposed to a return from the investee', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The investor has the ability to use its power over the investee to affect the investor\'s returns from the investee', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'An investor\'s power over an investee relates to their ability to determine the amount of returns received from the investee', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'If two or more investors have existing rights to direct different relevant activities, no investor can have control over the investee', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Alpha Ltd owns 25 per cent of the shares and voting rights in Beta Ltd but has no representation on the board of directors. In accordance with IAS 28 Investments in Associates and Joint Ventures, Alpha:',
                'answer' => 'C',
                'explanation' => 'IAS 28 presumes that an investment in 20 per cent or more of the voting power of an investee constitutes significant influence, and that presumption stands even without board representation. The presumption is rebuttable if there is clear evidence to the contrary. The decisive factor in option C is voting power, since significant influence is the ability to participate in decisions about the financial and operating policies of the investee. Option D is wrong because it refers to share capital rather than voting power, and option A is wrong because board representation is not required to establish significant influence.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'will need to have board representation to ensure it has significant influence over Beta', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'will have significant influence over Alpha if it has both 20 per cent of the share capital and board representation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'will be presumed to have significant influence over Beta as it holds more than 20 per cent of the voting power in that company', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'is presumed to have significant influence over Beta because it has greater than 20 per cent of the share capital of that company', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Raven Ltd is a parent entity that invested in an associate. In accordance with IFRS 3 Business Combinations, Raven determined that the acquisition involved a gain of $200,000. In accordance with IAS 28 Investments in Associates and Joint Ventures, the gain should be:',
                'answer' => 'D',
                'explanation' => 'The investment in the associate is accounted for using the equity method from the date the investor obtains significant influence. At that date the investment is recognised at cost, the investor\'s share of the investee\'s net assets is compared with that cost, and any resulting gain is recognised in profit or loss in the period in which the investment is acquired. The gain is therefore included in the determination of the investor\'s share of the associate\'s profit in the acquisition period and is not deferred, capitalised into the carrying amount of the investment, or amortised over the period the investment is held.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'included in the carrying amount of the investment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'deducted from the assets in the consolidated financial statements of Raven', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'amortized as income in the determination of the investor\'s share of the associate\'s profit over the period the investment is held', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'included as income in the determination of the investor\'s share of the associate\'s profit in the period the investment was acquired', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Roller Ltd is testing an asset for impairment. The carrying amount of the asset is $85,000. Future cash flows expected to be derived from the asset are $100,000; the estimated fair value of the asset is $80,000; the present value of future cash flows expected to be derived from the asset is $60,000; and costs of disposal for the asset are $2,000. In accordance with IAS 36 Impairment of Assets, what is the recoverable amount of the asset?',
                'answer' => 'B',
                'explanation' => 'IAS 36 defines recoverable amount as the higher of fair value less costs of disposal and value in use. Fair value less costs of disposal is $80,000 - $2,000 = $78,000, while value in use is the present value of the expected future cash flows, which is given directly as $60,000. The higher of the two is therefore $78,000. The undiscounted future cash flows of $100,000 are not value in use, and the carrying amount of $85,000 is not part of the definition of recoverable amount.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$60,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$78,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$80,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$100,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Hope Ltd has determined that one of its cash-generating units has sustained an impairment loss of $50,000. The carrying amounts of the assets within the CGU are Asset 1 $150,000, Asset 2 $200,000 and Asset 3 $50,000, a total of $400,000. The estimated fair value less costs of disposal of Asset 2 is $190,000, which is greater than its value in use. In accordance with IAS 16 and IAS 36, which of the following is the impairment loss allocated to the three assets?',
                'answer' => 'D',
                'explanation' => 'The $50,000 loss is first allocated pro rata on carrying amounts, which is 12.5 per cent of the $400,000 total, giving $18,750 to Asset 1, $25,000 to Asset 2 and $6,250 to Asset 3. However, an asset may not be reduced below its recoverable amount. Asset 2 has a fair value less costs of disposal of $190,000, which exceeds its value in use and is therefore its recoverable amount, so its carrying amount of $200,000 can absorb only a $10,000 loss. The $15,000 excess is reallocated to the remaining assets in proportion to their carrying amounts, $150,000 to $50,000 or 3 to 1, giving Asset 1 a further $11,250 and Asset 3 a further $3,750. The final allocation is therefore $30,000, $10,000 and $10,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Asset 1 $16,667, Asset 2 $16,667, Asset 3 $16,666, total $50,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Asset 1 $18,750, Asset 2 $25,000, Asset 3 $6,250, total $50,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Asset 1 $20,000, Asset 2 $10,000, Asset 3 $20,000, total $50,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Asset 1 $30,000, Asset 2 $10,000, Asset 3 $10,000, total $50,000', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Peaso is a farmer and is concerned about how to apply IAS 41 Agriculture. Which of the following assets owned by Peaso is subject to the standard?',
                'answer' => 'D',
                'explanation' => 'IAS 41 applies to biological assets, which are living animals and living plants, and to the produce of those assets. The head of 100 cows held for the production of milk is a living animal and is therefore a biological asset. Milk awaiting collection is not a biological asset, since it is the produce of a biological asset and is accounted for separately at fair value less costs to sell until harvest. Land on which the cows feed is not within IAS 41 because it is a non-biological asset, and a licence is intangible and outside the scope of the standard.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3,000 liters of milk waiting for collection by the local milk processing entity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'License from the government allowing to produce 2,500 liters of milk per day', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '200 hectares of land on which the cows feed', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A head of 100 cows held for the production of milk', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Veny is a viticulturalist who produces wine from grapes grown on her own property. Which of Veny\'s assets is subject to the standard on Agriculture?',
                'answer' => 'A',
                'explanation' => 'The 300,000 grape vines are living plants and are therefore biological assets within IAS 41, measured at fair value less costs to sell with changes recognised in profit or loss. Grapes in the holding bay awaiting processing have already been harvested, so they are agricultural produce rather than a biological asset. Land is a non-biological asset and is outside the scope of the standard. Bottles of wine are a processed output of a biological asset and are also outside the scope, being accounted for under IAS 2 Inventories.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The 300,000 grape vines that have been producing grapes for four generations of Veny\'s family', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The 4,000 tons of grapes in the holding bay waiting to be processed into wine', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The 400 hectares of land that was acquired by Veny\'s great grand father', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The 3,500,000 bottles of wine stored in a refrigerated warehouse holding the produce from last year\'s yield', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Wind plc is concerned about the correct way to record the gain or loss arising in the value of biological assets. Your advice about the change in value should be:',
                'answer' => 'B',
                'explanation' => 'IAS 41 requires a biological asset to be measured at fair value less costs to sell, with the resulting gain or loss recognised in profit or loss in the period of the change. Recognition in other comprehensive income is permitted only for a biological asset that relates to a bearer plant, which is a plant used in the production of produce over many years rather than one consumed in a single cycle. A revaluation reserve is not appropriate, and deferring the change in a deferred account is not permitted because the standard requires immediate recognition in profit or loss.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recognized through the statement of other comprehensive income', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Included in the statement of profit or loss for the year', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Double entered into a deferred account and amortized over the estimated useful life of the biological asset', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Recognized in a revaluation reserve', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'ABC Company operates in five segments. Data for the year ended 30 June 2013 is: external revenue Retail $800,000, Catering $360,000, Manufacturing $1,300,000, Publishing $860,000, Transport $340,000; intersegment revenue Retail nil, Catering $220,000, Manufacturing nil, Publishing nil, Transport $40,000; segment profit or loss Retail $50,000, Catering $345,000, Manufacturing $(30,000), Publishing $(450,000), Transport $45,000. According to IFRS 8, which components should be considered as reportable segments using only the revenue quantitative threshold as the criterion?',
                'answer' => 'C',
                'explanation' => 'IFRS 8 requires a segment to be reported when its revenue, whether external or intersegment, is 10 per cent or more of the combined revenue of all segments. Total external revenue is $3,660,000 and total intersegment revenue is $260,000, so the combined revenue is $3,920,000 and the threshold is $392,000. Measured on combined revenue, Retail at $800,000, Catering at $580,000, Manufacturing at $1,300,000 and Publishing at $860,000 all exceed the threshold, whereas Transport at $380,000 does not. Retail therefore also meets the threshold even though its external revenue alone would fall short, because intersegment revenue is included in the assessment.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All the five fulfill the criteria', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Retail; Manufacturing and Publishing only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Retail; Catering; Manufacturing and Publishing only', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Retail; Manufacturing; Publishing and Transport only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using only the profit or loss quantitative threshold as the criterion, which components should be considered as reportable segments of ABC as per IFRS 8?',
                'answer' => 'C',
                'explanation' => 'IFRS 8 sets a 10 per cent threshold on the absolute value of segment profit or loss, which is used to remove the effect of the sign of the result. The sum of the absolute values of the segment results is $50,000 + $345,000 + $30,000 + $450,000 + $45,000 = $920,000, so the threshold is $92,000. Only Catering at $345,000 and Publishing at $450,000 exceed it, using absolute values so that the Manufacturing loss of $30,000 is compared as $30,000. Retail at $50,000 and Transport at $45,000 both fall short. Note that Publishing and Manufacturing would both have been reportable if the combined revenue test were also applied, but this question restricts itself to the profit threshold.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'All the five fulfill the criteria', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Retail; Catering; Publishing and Transport only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Catering and Publishing only', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Retail; Catering and Publishing only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under IAS 34, interim financial reports should be published:',
                'answer' => 'C',
                'explanation' => 'IAS 34 requires an entity with a listed debt or equity instrument to prepare interim financial reports on a quarterly basis, reporting each interim period as a discrete reporting period, as an accumulated year-to-date period, or as a comparison with the corresponding prior-year period, depending on the reporting model chosen. Publishing only once a year, or whenever the entity wishes, would not satisfy the standard, and a fixed one-month deadline is not a requirement of IAS 34.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Once a year at any time in that year', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Within a month of the half-year-end', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'On a quarterly basis', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Whenever the entity wishes', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If an entity does not prepare interim financial reports, then:',
                'answer' => 'B',
                'explanation' => 'IAS 34 applies to an entity that has a listed debt or equity instrument on a recognised securities market, so an unlisted entity has no obligation under the standard. Compliance with IFRS in the annual financial statements is a separate matter and is not affected by the absence of interim reporting, since the annual statements are still prepared in full accordance with the relevant standards. Interim reports are not incorporated into the annual statements, and whether they are required by local legislation is a matter for the jurisdiction rather than for IFRS.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The year-end financial statements are deemed not to comply with IFRS', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The year-end financial statements\' compliance with IFRS is not affected', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The year-end financial statements will not be acceptable under local legislation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Interim financial reports should be included in the year-end financial statements', 'is_correct' => 0],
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

        $this->command->info('Advanced Financial Accounting I Tutorial Questions seeded successfully with '.($order - 1).' questions.');
    }
}

