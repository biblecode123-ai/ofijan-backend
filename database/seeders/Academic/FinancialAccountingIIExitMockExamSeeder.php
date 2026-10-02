<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialAccountingIIExitMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10057;
        $courseId = 2722;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'FAC-506', 'name' => 'Financial Accounting II Exit Mock Examination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Accounting II Exit Mock Examination (FAC-506).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Accounting II Exit Mock Examination',
            'description' => 'Mock exit examination for Financial Accounting II (Questions 1-50), covering inventory valuation, errors and their effects, plant asset measurement and depreciation, disposal of assets, borrowing costs and bond accounting, current and contingent liabilities, provisions, investment classification under IFRS 9, share capital and share premium, treasury shares, leases under IFRS 16, and changes in accounting policy and estimate.',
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
                'question_text' => 'Under which inventory costing method is ending inventory based on the costs of the most recent purchases?',
                'answer' => 'D',
                'explanation' => 'Under FIFO the earliest costs are assigned to goods sold first, so the units remaining in ending inventory carry the costs of the most recent purchases. Under LIFO the most recent costs are assigned to goods sold, so ending inventory would carry the earliest costs. Specific identification and weighted-average both assign costs from a blend of purchases rather than from the most recent purchase layer.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Specific identification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Weighted-average', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Last-in, first-out', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'First-in, first-out', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A company purchased 500 units at Br.30 and later purchased 550 units at Br.33, giving 1,050 units available. It sold 650 units during the period. What is the value of ending inventory under FIFO?',
                'answer' => 'A',
                'explanation' => 'Units available are 1,050 and units sold are 650, so ending inventory is 400 units. Under FIFO the earliest costs are assigned to goods sold first, so all 500 units of the first purchase are sold and the remaining 400 units come from the second purchase at Br.33 each. Multiplying 400 by Br.33 gives ending inventory of Br.13,200.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.13,200', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br.10,200', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.12,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.1,800', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Seven units of inventory with a cost of Br.180 per unit have a net realisable value of Br.178 per unit. What is the effect of the required write-down on cost of goods sold?',
                'answer' => 'D',
                'explanation' => 'Inventory must be measured at the lower of cost and net realisable value, so the difference of Br.2 per unit is written off. The total write-down is 7 multiplied by Br.2, which is Br.14. Writing inventory down increases expense, so cost of goods sold increases by Br.14 when the write-down is recorded in the period.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'COGS would increase by Br.2', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'COGS would not be affected', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'COGS would decrease by Br.14', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'COGS would increase by Br.14', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Under the perpetual weighted-average method, a company purchased 130 units at Br.20 and later 190 units at Br.25, and then sold 190 units. What is the cost of goods sold?',
                'answer' => 'B',
                'explanation' => 'Total cost is 130 multiplied by Br.20 plus 190 multiplied by Br.25, which is Br.7,350 for 320 units. The weighted-average cost is Br.7,350 divided by 320, which is Br.22.96875 per unit. Because both purchases occurred before the sale, the average applies to the 190 units sold, giving Br.4,364 approximately.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.7,350', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.4,364', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br.2,600', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.4,750', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'If ending inventory is understated, which of the following statements is INCORRECT?',
                'answer' => 'B',
                'explanation' => 'Cost of goods sold equals beginning inventory plus purchases less ending inventory, so understating ending inventory overstates cost of goods sold. Because gross profit equals sales less cost of goods sold, gross profit is understated rather than overstated. Net income is also understated, and income tax expense and payable are generally understated as a result, so this statement is the incorrect one.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'COGS is overstated', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Gross profit is overstated', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Net income is understated', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Income tax is understated', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An inventory error normally affects how many accounting periods?',
                'answer' => 'C',
                'explanation' => 'An inventory error normally affects two periods. For example, an understatement of ending inventory understates first-period income, and that same understated balance becomes the next period\'s beginning inventory, which overstates second-period income. The effects therefore reverse in the following period, assuming no other complications.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '3', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Goods are in transit on the inventory count date. Which of the following statements about ownership of those goods is correct?',
                'answer' => 'A',
                'explanation' => 'Under FOB destination, title passes to the buyer only when the goods reach the buyer, so goods still in transit at the count date remain the property of the seller and must be excluded from the buyer\'s inventory. Under FOB shipping point, title passes on shipment, so goods in transit belong to the seller\'s customer and must be included in the buyer\'s inventory. Ownership therefore depends on the shipping terms, not solely on the date of any document.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Goods shipped FOB destination that are in transit at the count date are owned by the seller.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Goods shipped FOB shipping point that are in transit at the count date are owned by the seller.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Goods in transit are always owned by the purchaser regardless of the shipping terms.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ownership of goods in transit depends only on the date shown on the shipping document.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The carrying amount of an asset is:',
                'answer' => 'B',
                'explanation' => 'Carrying amount is the amount at which an asset is recognised in the statement of financial position, that is cost less accumulated depreciation and accumulated impairment losses. Cost less residual value describes the depreciable amount, the higher of net selling price and value in use describes recoverable amount, and revaluation less subsequent impairment describes the revalued amount only for revalued assets.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cost less residual value', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Amount recognized in the statement of financial position after accumulated depreciation and impairment losses', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Higher of net selling price and value in use', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fair value at revaluation date less subsequent impairment losses', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A change in accounting estimate should be:',
                'answer' => 'B',
                'explanation' => 'Changes in accounting estimate are recognised prospectively, meaning the effect is recognised in the current period and, when relevant, in future periods. Prior-period financial statements are not restated, because the estimate reflects the best information available at the time, so retrospective or retroactive treatment would misstate earlier periods.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Restate prior periods', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Handled in current and future periods', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Handled in future periods only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Applied retroactively', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An asset has a cost of Br.150,000, a residual value of Br.10,000 and a useful life of 8 years. What is the second-year depreciation charge under the double-declining-balance method?',
                'answer' => 'C',
                'explanation' => 'The straight-line rate is 100 per cent divided by 8, which is 12.5 per cent, and doubling it gives a double-declining rate of 25 per cent. First-year depreciation is Br.150,000 multiplied by 25 per cent, which is Br.37,500, leaving a carrying amount of Br.112,500. Second-year depreciation is Br.112,500 multiplied by 25 per cent, which is Br.28,125. The residual value is not deducted in computing the charge, because the method ignores residual value until the final year.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.17,500', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.26,250', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.28,125', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br.37,500', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about the disposal of a plant asset is FALSE?',
                'answer' => 'A',
                'explanation' => 'A gain or loss is recognised on disposal whenever the proceeds differ from the carrying amount of the asset. If the selling price exceeds the carrying amount a gain is recognised, and if it is below the carrying amount a loss is recognised. It is therefore incorrect to state that no gain is ever recognised on disposal by selling.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'No gain is recognized on disposal by selling', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Loss is recognized when selling price is less than book value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gain is recognized when selling price exceeds book value', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both B and C are correct', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An asset has a cost of Br.600,000, a residual value of Br.30,000, total estimated hours of use of 10,000 and 1,100 hours of use in the current year. What is the current-year depreciation under the activity method?',
                'answer' => 'B',
                'explanation' => 'The depreciable amount is Br.600,000 less Br.30,000, which is Br.570,000. The depreciation rate is Br.570,000 divided by 10,000 estimated hours, which is Br.57 per hour. Applying this to 1,100 hours of actual use gives depreciation of Br.62,700 for the year.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.57,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.62,700', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br.66,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.570,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An asset has a cost of Br.27,000 and annual straight-line depreciation of Br.6,750. What is the annual straight-line depreciation rate?',
                'answer' => 'B',
                'explanation' => 'The straight-line rate is annual depreciation divided by cost, which is Br.6,750 divided by Br.27,000. Expressed as a percentage this is 25 per cent. The rate is unaffected by the residual value under this presentation, because the given depreciation figure already reflects the depreciable amount being used.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '67.5%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '25%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '40%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '6.75%', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which component is always required in the journal entry that records the disposal of a depreciable asset?',
                'answer' => 'B',
                'explanation' => 'When a depreciable asset is disposed of, its accumulated depreciation must be removed from the accounts by debiting Accumulated Depreciation. A gain or loss is recognised only when the proceeds differ from the carrying amount, so neither the gain nor the loss entry is always present, and the asset is not debited because it is credited for its cost.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recognition of gain', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Debit accumulated depreciation', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Recognition of loss', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Debit asset for book value', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'A and C', 'is_correct' => 0],
                    ['option_label' => 'F', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Removing an asset or a liability from the statement of financial position is called:',
                'answer' => 'A',
                'explanation' => 'Derecognition is the removal of an asset or a liability from the statement of financial position, which for an asset on disposal also normally requires any related gain or loss to be recognised. Impairment is a reduction in recoverable amount, a write-off is the removal of an amount already provided for, and depreciation is the systematic allocation of cost over the asset\'s useful life.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Derecognition', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Impairment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Write-off', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Depreciation', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under the effective-interest method of accounting for bonds, interest expense for a period is computed as:',
                'answer' => 'D',
                'explanation' => 'Under the effective-interest method, interest expense equals the beginning carrying amount of the debt multiplied by the effective or market interest rate for the period. The stated rate is used to determine the cash interest payment, which is deducted from interest expense to give the amortisation of any premium or discount, so using the stated rate or face value would produce the wrong expense.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stated rate × face value', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Market rate × face value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stated rate × beginning carrying amount', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Market rate × beginning carrying amount', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following describes the effect on the carrying amount of a bond of amortising a bond premium over its life?',
                'answer' => 'B',
                'explanation' => 'A bond issued at a premium has an initial carrying amount above face value, and the premium is amortised so that the carrying amount declines toward face value over the life of the bond. Interest expense under the effective-interest method is less than the cash interest payment, and the difference is the premium amortisation that reduces the carrying amount.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The carrying amount increases toward face value.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The carrying amount decreases toward face value.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The carrying amount increases above face value.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The carrying amount is unaffected by the amortisation.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When bonds are issued between interest dates, which of the following entries does the issuer normally record for the accrued interest collected from the bond purchaser?',
                'answer' => 'B',
                'explanation' => 'When bonds are issued between interest dates, the issuer collects the accrued interest from the purchaser for the period the bonds were outstanding before issue. The issuer therefore debits Cash and credits Interest Payable for the accrued amount, recognising a liability until the next interest date. Crediting Interest Revenue or debiting Interest Payable would be incorrect, because the cash received is an interest collection and not income earned by the issuer.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Debit Interest Payable and credit Interest Revenue', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Credit Interest Payable for the accrued interest collected from the purchaser', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Credit Interest Revenue for the full semiannual interest amount', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'No entry is recorded until the next interest date', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following describes income bonds?',
                'answer' => 'D',
                'explanation' => 'Income bonds are bonds on which interest is payable only when the issuing entity has sufficient earnings or when the conditions specified in the bond agreement are met. Collateral trust bonds are secured by specific securities, and debenture bonds are unsecured bonds of a general corporation, so neither depends on periodic earnings.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Collateral trust bonds', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Debenture bonds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Revenue bonds', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Income bonds', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Bonds with a face value of Br.1,500,000, a stated rate of 10 per cent and an effective rate of 12 per cent were issued for Br.1,389,600. What is the total interest expense for the first full year?',
                'answer' => 'B',
                'explanation' => 'The bonds were issued at a discount, so interest expense exceeds the cash interest payment. The semiannual effective rate is 6 per cent, giving first-period interest expense of Br.1,389,600 multiplied by 6 per cent, which is Br.83,376. Cash interest is Br.1,500,000 multiplied by 10 per cent divided by two, which is Br.75,000, so the discount amortisation of Br.8,376 raises the carrying amount to Br.1,397,976. Second-period interest expense is Br.1,397,976 multiplied by 6 per cent, which is Br.83,878.56, and the two periods together give Br.167,254.56, approximately Br.167,255.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.172,080', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.167,255', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br.166,750', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.166,250', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following would NOT normally be classified as a current liability?',
                'answer' => 'C',
                'explanation' => 'A short-term obligation that is expected to be refinanced on a long-term basis may qualify for non-current classification when the relevant conditions are satisfied, including an unconditional intention and ability to refinance. Current maturities of long-term debt, sales taxes payable and unearned revenues are all obligations due within the operating cycle or the year, so they remain current liabilities.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Current maturities of long-term debt', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sales taxes payable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Short-term obligations expected to be refinanced on a long-term basis', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Unearned revenues', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under IAS 37, a provision is recognised when the outflow of resources is:',
                'answer' => 'D',
                'explanation' => 'Under IAS 37 a provision is recognised when there is a present obligation, the outflow of economic resources is probable and a reliable estimate can be made. Possible indicates the outflow is not yet likely and remote indicates it is very unlikely, so neither of those recognition thresholds is sufficient.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Possible', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Likely', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Remote', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Probable', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'A contingent liability is:',
                'answer' => 'B',
                'explanation' => 'A contingent liability is a possible obligation arising from past events that is not confirmed because its existence depends on future events outside the entity\'s control. It is generally disclosed unless the possibility of an outflow is remote, and if the outflow becomes probable and estimable it must be recognised as a provision instead of merely disclosed.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Always disclosed', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Disclosed unless the possibility of an outflow is remote', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Accounted for if the occurrence is certain', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Always ignored', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under IFRS 9, a debt investment is measured at amortized cost when:',
                'answer' => 'A',
                'explanation' => 'Under IFRS 9 a debt investment is measured at amortized cost when the entity\'s business model objective is to hold the asset in order to collect contractual cash flows and those cash flows consist only of payments of principal and interest on the principal amount. If the business model instead involves selling the asset or the cash flows do not meet that test, other measurement bases such as fair value apply, and equity investments are never measured at amortized cost.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The business model objective is to hold the asset to collect contractual cash flows, and those cash flows are only payments of principal and interest.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The investment is an equity instrument that management intends to sell in the near future.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The entity must measure the investment at fair value with changes recognised in profit or loss.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The investment is classified as held-to-maturity.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An investor obtains control of an investee, normally by acquiring more than 50 per cent of the voting rights. Which of the following is required?',
                'answer' => 'B',
                'explanation' => 'Obtaining control normally makes the investor the parent and the controlled entity the subsidiary, and the parent is generally required to prepare consolidated financial statements. The investor is not the subsidiary, the investee does not prepare the consolidated statements, and the parent equity interest is measured at cost in the separate financial statements rather than at fair value through profit or loss.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The investee prepares consolidated financial statements.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The investor, as parent, prepares consolidated financial statements.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The investor measures the investee at fair value through profit or loss.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The investee\'s shares must be listed on a securities market.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bond is purchased with the intention of selling it when its value increases. Under IFRS 9 this investment is classified as:',
                'answer' => 'B',
                'explanation' => 'The investment is a bond, so it is a debt investment rather than an equity investment. Because it is acquired with the intention of selling it as its value increases, the business model objective is not to hold the asset to collect contractual cash flows, and the investment must be measured at fair value with changes recognised in profit or loss.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Debt investment at amortized cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Debt investment at fair value', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Trading equity investment', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Non-trading equity investment', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A debt investment is held under a business model whose objective is to collect contractual cash flows that are only payments of principal and interest. It is measured at:',
                'answer' => 'A',
                'explanation' => 'A debt investment satisfies both the business-model test and the contractual-cash-flow test, so it is classified as a debt investment measured at amortized cost, with interest calculated using the effective interest method. Measurement at fair value would apply only if the business model involved selling the asset or if the cash flows failed the principal-and-interest test.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Amortized cost', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Fair value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fair value through other comprehensive income', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost less impairment only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A holding of ordinary shares is acquired with no intention of trading and is expected to be held indefinitely. Under IFRS 9 this investment is measured at:',
                'answer' => 'D',
                'explanation' => 'Ordinary shares are equity instruments, not debt instruments, so amortized-cost measurement is never available to them. Because the holding is not intended for short-term trading, it is presented as a non-trading equity investment measured at fair value through profit or loss, unless the irrevocable election to measure it at fair value through other comprehensive income is made at initial recognition.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Amortized cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fair value with changes recognised in other comprehensive income only', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Trading equity investment measured at cost', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fair value with changes recognised in profit or loss', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a characteristic of ordinary shares?',
                'answer' => 'E',
                'explanation' => 'Ordinary shareholders hold a residual interest in the company, bear the greatest residual risk of loss, participate in the benefits of the company\'s success, and have no guaranteed dividend and only a residual claim on dissolution. Statements A to D are therefore all true characteristics, so none of them is the statement that is not a characteristic.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They represent the residual interest in the company.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They bear the ultimate residual risk of loss.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They receive the benefits of the company\'s success.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They have no guaranteed dividends and no guaranteed assets on dissolution.', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'HBM Corporation issues 500 ordinary shares with a market value of Br.200 each and 200 preference shares with a market value of Br.3,500 each, for total consideration of Br.720,000. Using the relative fair value method, how much of the consideration is allocated to the ordinary shares?',
                'answer' => 'C',
                'explanation' => 'The fair value of the ordinary shares is 500 multiplied by Br.200, which is Br.100,000, and the fair value of the preference shares is 200 multiplied by Br.3,500, which is Br.700,000, giving a total fair value of Br.800,000. The ordinary shares therefore represent Br.100,000 divided by Br.800,000, which is 12.5 per cent, and Br.720,000 multiplied by 12.5 per cent gives Br.90,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.50,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.100,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.90,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br.710,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same HBM Corporation data, how much of the Br.720,000 consideration is allocated to the preference shares under the relative fair value method?',
                'answer' => 'C',
                'explanation' => 'The preference shares represent Br.700,000 of the Br.800,000 total fair value, which is 87.5 per cent. Applying this to the Br.720,000 consideration gives Br.630,000. Together with the Br.90,000 allocated to the ordinary shares, the two allocations reconcile exactly to the Br.720,000 received.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.710,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.100,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.630,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br.400,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same HBM Corporation data, what is the total share premium recognised on the issue of the ordinary and preference shares?',
                'answer' => 'A',
                'explanation' => 'Total share capital is the ordinary share capital of 500 multiplied by Br.100, which is Br.50,000, plus the preference share capital of 200 multiplied by Br.2,000, which is Br.400,000, giving Br.450,000. Total consideration is Br.720,000, so the share premium is Br.720,000 less Br.450,000, which is Br.270,000. This consists of Br.40,000 of premium on the ordinary shares and Br.230,000 of premium on the preference shares.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.270,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br.720,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.450,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.40,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company reissues treasury shares for an amount that is less than the cost at which they were acquired. This transaction:',
                'answer' => 'D',
                'explanation' => 'Treasury shares are carried as a deduction from equity, and when they are reissued the difference between the proceeds and the treasury share cost is absorbed by the related share premium or retained earnings. A reissue below cost therefore reduces the relevant equity balance rather than increasing it, so this statement is the correct one.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sale below cost decreases total assets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sale above cost increases total assets', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sale above cost increases total equity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sale below cost reduces total equity', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under IFRS 16, which of the following is required of a lessee for most leases?',
                'answer' => 'D',
                'explanation' => 'For most leases IFRS 16 requires the lessee to recognise a right-of-use asset and a corresponding lease liability, to depreciate the right-of-use asset over the shorter of the lease term and the useful life, and to recognise interest expense on the lease liability. The single lease payment is therefore disaggregated into a principal element that reduces the liability and an interest element that is expensed, so all of these requirements apply.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recognise a right-of-use asset and lease liability based initially on the present value of lease payments, subject to the IFRS 16 measurement rules', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Recognise depreciation of the right-of-use asset', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Recognise interest expense on the lease liability, so lease payments include both principal and interest components', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a required disclosure when changing an accounting policy?',
                'answer' => 'D',
                'explanation' => 'A change in accounting policy requires disclosure of the nature of the change, the reasons for applying the new policy, and the effect on the current and prior periods. A required change in the structure of the company is an organisational matter that has no bearing on the accounting policy and its financial effects, so it is not a disclosure requirement.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The nature of the change', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The reasons for applying the new accounting policy', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The amount of the adjustment for the current and prior periods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A required change in the structure of the company', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about a change in accounting estimate is correct?',
                'answer' => 'D',
                'explanation' => 'Changes in accounting estimate are applied prospectively: current and future periods use the new estimate, prior-period statements remain as previously reported, and no adjustment is made to current-period opening balances for the effects relating to prior periods. Each of these three statements is therefore correct, so all of them are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Current and future statements are reported using the new estimate', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Prior-period statements remain as previously reported', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No adjustment is made to current-period opening balances for effects relating to prior periods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about a counterbalancing error is correct?',
                'answer' => 'B',
                'explanation' => 'A counterbalancing error distorts the trial balance but may reverse automatically in a later period once the second side of the error posts. Even so, when the error is discovered before it has naturally reversed and the financial statements have not yet been issued, a correcting journal entry is still required, because relying on automatic reversal may not correct the affected balances by the reporting date. The error can affect both the balance sheet and the income statement.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A counterbalancing error automatically reverses, so no correcting entry is ever required.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A correcting journal entry is still required if the error is discovered before it reverses naturally and the financial statements have not yet been issued.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A counterbalancing error never affects the income statement.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A counterbalancing error never distorts the trial balance.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is an example of a debt security?',
                'answer' => 'D',
                'explanation' => 'A debt security represents a contractual obligation to repay borrowed money, and corporate bonds are debt issued by a corporation. Preferred shares and common shares are equity securities, because they represent ownership interests rather than obligations to repay, and real estate is a tangible asset rather than a security.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Preferred shares', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Real estate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Common shares', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Corporate bonds', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Greene Corporation acquires 40 per cent of the voting stock of Universal Technologies. The interest is classified as a:',
                'answer' => 'C',
                'explanation' => 'An ownership interest of between 20 and 50 per cent of voting stock is generally presumed to give significant influence, although the nature of the investment and the circumstances must also be considered. A held-to-maturity classification is available only for qualifying debt instruments, and trading and available-for-sale classifications do not reflect the influence implied by a 40 per cent holding.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Trading equity investment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Available-for-sale equity investment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Equity investment carrying significant influence', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Held-to-maturity debt investment', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An investor holds Br.68,000 of 10 per cent corporate bonds. At the six-month interest date, what is the semiannual interest revenue?',
                'answer' => 'C',
                'explanation' => 'Annual interest on Br.68,000 at 10 per cent is Br.6,800, and the semiannual amount is Br.6,800 divided by two, which is Br.3,400. Interest revenue is earned by the investor, so the entry credits Interest Revenue for Br.3,400 and debits Cash or Interest Receivable for the same amount.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Credit Interest Revenue Br.6,800', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Debit Interest Revenue Br.6,800', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Credit Interest Revenue Br.3,400', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Debit Interest Revenue Br.3,400', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A long-term note has a principal of Br.15,000, annual instalments of Br.5,000 and an interest rate of 3 per cent. What is the total cash payment required at the end of the first year?',
                'answer' => 'B',
                'explanation' => 'Interest for the first year is computed on the full principal outstanding at the start of the year, which is Br.15,000 multiplied by 3 per cent, giving Br.450. The cash payment must also include the Br.5,000 principal instalment, so total cash paid is Br.5,000 plus Br.450, which is Br.5,450. In later years interest falls because it is computed on the reduced principal.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.5,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.5,450', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br.15,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.5,225', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under IFRS 16, the right-of-use asset is initially measured at:',
                'answer' => 'A',
                'explanation' => 'The right-of-use asset is initially measured at cost, which comprises the initial measurement of the lease liability, plus qualifying initial direct costs, prepayments made at or before commencement, and restoration or dismantling costs, less any lease incentives received. The present value of lease payments determines the initial measurement of the lease liability, not of the right-of-use asset itself.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cost', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Fair value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Present value of lease payments', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Value in use', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company acquires land with a fair value of Br.430,000 by issuing 6,000 shares with a par value of Br.6 each. What is the correct entry?',
                'answer' => 'B',
                'explanation' => 'When shares are issued to acquire an asset, the asset is recorded at its fair value, so Land is debited Br.430,000. The share capital credited is the par value of 6,000 multiplied by Br.6, which is Br.36,000, and the excess of Br.430,000 less Br.36,000, which is Br.394,000, is credited to share premium. No cash is involved, so debiting Cash would be incorrect.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Debit Share Capital Br.36,000 and debit Share Premium Br.394,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Credit Share Capital Br.36,000 and credit Share Premium Br.394,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Credit Share Capital Br.430,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Debit Cash Br.430,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bonds with a face value of Br.205,000 are issued at 110. What is the issue price of the bonds?',
                'answer' => 'D',
                'explanation' => 'Issued at 110 means the bonds are issued at 110 per cent of face value, so the issue price is Br.205,000 multiplied by 110 per cent, which is Br.225,500. The excess of Br.20,500 over face value is a bond premium, which means the bonds were issued at a rate below the prevailing market rate.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.225,390', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br.205,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.186,364', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.225,500', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A company purchases 16,000 of its own shares for Br.460 per share. What is the correct entry?',
                'answer' => 'D',
                'explanation' => 'Treasury shares are measured at the cost of reacquiring them, which is 16,000 multiplied by Br.460, giving Br.7,360,000. Treasury Shares is debited and Cash is credited for that amount. The par value of the shares is irrelevant to the measurement of treasury shares, and no share capital or share premium is credited on acquisition.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Debit Share Capital Br.7,360,000; Credit Cash Br.7,360,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Debit Cash Br.7,328,000; Credit Share Premium Br.7,328,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Debit Cash Br.7,328,000; Credit Treasury Shares Br.7,328,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Debit Treasury Shares Br.7,360,000; Credit Cash Br.7,360,000', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Applying a new accounting policy to transactions and events as though that policy had always been applied is called:',
                'answer' => 'A',
                'explanation' => 'Retrospective application means applying a new accounting policy to prior periods as though the policy had always been used, which normally requires prior periods to be restated. Prospective application instead uses the new policy from the date of adoption without restating prior periods, and the term retrospective restatement is not a separate method.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Retrospective application', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Retrospective restatement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Prospective application', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Prospective restatement', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bonds with a carrying amount of Br.832,000 and a face value of Br.800,000 are retired at 104 per cent of face value. Ignoring accrued interest and taxes, what gain or loss is recognised?',
                'answer' => 'A',
                'explanation' => 'The retirement price is Br.800,000 multiplied by 104 per cent, which is Br.832,000. Because this equals the carrying amount of the bonds, the proceeds exactly offset the amount removed from the accounts, so neither a gain nor a loss arises on extinguishment. Any difference between the retirement price and the carrying amount would instead be recognised as a gain or a loss.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br.0', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br.6,400', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br.9,920', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br.32,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For bonds issued at a discount, the carrying amount is determined by:',
                'answer' => 'A',
                'explanation' => 'Bonds issued at a discount start below face value, and the discount is amortised over the bond\'s life so that the carrying amount increases toward face value. Each period the amortised discount is added to the beginning carrying amount to obtain the ending carrying amount, and interest expense exceeds the cash interest payment by the amount of that amortisation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Adding the amortized discount to the beginning carrying amount', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Deducting the amortized discount from the beginning carrying amount', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Adding the amortized premium to the beginning carrying amount', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Applying the fair value option', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Bonds are issued at an amount greater than their face value. Which of the following is true?',
                'answer' => 'D',
                'explanation' => 'An issue price above face value means the bonds were issued at a premium, which happens when the stated rate exceeds the market rate. The initial carrying amount is therefore greater than face value, and interest expense computed on the carrying amount at the market rate is less than the cash interest payment based on the higher stated rate. The premium is then amortised over the life of the bonds, so all three statements are correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The market rate is less than the stated rate.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The carrying amount at issuance is greater than face value.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Interest expense is less than the cash interest payment.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For bonds issued at a discount, which of the following statements is correct?',
                'answer' => 'B',
                'explanation' => 'A discount arises when the market rate exceeds the stated rate, so the effective-interest expense computed on the carrying amount exceeds the cash interest payment based on the stated rate, and the difference is the amortisation of the discount. The carrying amount therefore increases toward face value rather than declining, and because the carrying amount grows each period the discount amortisation also grows rather than becoming smaller.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Interest expense is less than the cash interest payment.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Interest expense is greater than the cash interest payment.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The carrying amount declines to face value.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The discount reduction becomes smaller with each successive interest payment.', 'is_correct' => 0],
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

        $this->command->info('Financial Accounting II Exit Mock Examination seeded successfully with '.($order - 1).' questions.');
    }
}

