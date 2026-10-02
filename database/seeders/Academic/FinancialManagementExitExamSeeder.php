<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialManagementExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10017;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $accountingDeptId = DB::table('departments')->where('topic_name', 'Accounting')->value('id');

        if (!$accountingDeptId) {
            $this->command->error('Accounting department not found!');
            return;
        }

        // 1. Create course
        DB::table('courses')->insertOrIgnore([
            ['id' => 30, 'code' => 'ACCT-305', 'name' => 'Financial Management', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Link course to Accounting department via pivot
        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 30, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Management (ACCT-305).');

        // 3. Create/update exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Management Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $accountingDeptId,
            'course_id' => 30,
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
                'question_text' => 'All businesses need to have which fundamental essential element',
                'answer' => 'D. strategy',
                'explanation' => 'Strategy is a fundamental essential element for all businesses as it guides direction and decision-making.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'human resources', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'balance sheet', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'labour team', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strategy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following variable is not known in IRR?',
                'answer' => 'A. discount rate',
                'explanation' => 'In IRR calculation, the discount rate is not known in advance; it is the rate that makes NPV equal to zero.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'discount rate', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'terminal inflows', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'life of the project', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'initial cash flows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to the traditional approach what is the effect of increase in degree of leverage on the valuation of the firm',
                'answer' => 'B. increase first and then decreases',
                'explanation' => 'According to the traditional approach, the value of the firm increases initially with leverage but decreases after a certain point due to increased risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'remains unaffected', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'increase first and then decreases', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Decreases', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Increases', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The maximum expenses that an equity scheme charge to an investor is ____________',
                'answer' => 'A. 0.025',
                'explanation' => 'The maximum expenses that an equity scheme can charge to an investor is 0.025 (2.5%) as per regulatory limits.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.025', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '0.0225', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '0.0175', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0.02', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The bonds with shorter maturity will have ______ duration',
                'answer' => 'C. Lower',
                'explanation' => 'Bonds with shorter maturity have lower duration as duration increases with maturity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Moderate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Higher', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lower', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Average', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Relaxed or liberal credit implies -credit to customers',
                'answer' => 'A. Higher',
                'explanation' => 'Relaxed or liberal credit policy implies higher credit extended to customers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Higher', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'both a and b', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Lower', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'neither a nor b', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Objectives of financial planning are',
                'answer' => 'A. determining capital structure',
                'explanation' => 'One of the key objectives of financial planning is determining the appropriate capital structure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'determining capital structure', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'framing loan policies', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'determining cash requirement', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'determining finance ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'PI of project is the ratio of present value of inflows to-',
                'answer' => 'C. pv of outflows',
                'explanation' => 'Profitability Index (PI) = Present Value of Inflows / Present Value of Outflows.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'total outflows', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'initial cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'pv of outflows', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'total cash inflows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bird in hand argument is given by',
                'answer' => 'D. gordon\'s model',
                'explanation' => 'The bird-in-hand argument is given by Gordon\'s model, which states that investors prefer dividends now rather than future capital gains.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'residuals theory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'walter model', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'mm model', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'gordon\'s model', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When the required rate of return is less than the coupon rate the premium on the bond-',
                'answer' => 'C. Declines',
                'explanation' => 'When required rate of return is less than coupon rate, the bond sells at a premium and the premium declines as the bond approaches maturity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'remains same', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Variable', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Declines', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Increases', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Evaluation of firms credit policy can be done by computing expected ___________ from it',
                'answer' => 'A. net benefit',
                'explanation' => 'The evaluation of a firm\'s credit policy is done by computing the expected net benefit from the policy.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'net benefit', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'net loss', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'net profit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'net cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All listed and traded securities are valued at _______',
                'answer' => 'D. closing market price',
                'explanation' => 'Listed and traded securities are valued at their closing market price on the valuation date.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'book value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost+ profit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'closing market price', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Financial manager would not supervise on the following area',
                'answer' => 'C. financial accounting and auditing',
                'explanation' => 'Financial accounting and auditing is typically not supervised by the financial manager; it falls under the controller\'s function.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'cost analyst', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'working capital advisor', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'financial accounting and auditing', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'cash flow advisor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of risky projects the required rate of return would generally be-',
                'answer' => 'D. Higher',
                'explanation' => 'For risky projects, investors demand a higher required rate of return to compensate for the additional risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Neutral', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Lower', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Moderate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Higher', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Residuals theory argues that dividend is as -',
                'answer' => 'A. passive decision',
                'explanation' => 'Residuals theory argues that dividends are a passive decision where dividends are paid only from residual profits after all investments.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'passive decision', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'irrelevant decision', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'active decision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'relevant decision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Investors subscriptions are accounted as _____________',
                'answer' => 'D. unit capital',
                'explanation' => 'Investors\' subscriptions are accounted as unit capital in the books of a mutual fund or similar entity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Deposits', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'liabilities', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'unit capital', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Face value is the value stated on the face of the bond and is known as-',
                'answer' => 'B. par value',
                'explanation' => 'Face value is also known as par value, which is the value stated on the face of the bond.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'redemption value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'par value', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'intrinsic value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'market value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_________Policy refers to the procedure follow to collect accounts receivable after the expiry of the credit period',
                'answer' => 'B. Collection',
                'explanation' => 'Collection policy refers to the procedures followed to collect accounts receivable after the credit period has expired.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Collection', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Profit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial manager would play the role of __________ in area of finance',
                'answer' => 'A. budget analyst',
                'explanation' => 'A financial manager plays the role of a budget analyst in the area of finance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'budget analyst', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'cash analyst', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash flow examiners', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'personal financial advisors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Accounting rate of return is based on _____________',
                'answer' => 'B. average expected profit',
                'explanation' => 'Accounting Rate of Return (ARR) is based on average expected profit from the investment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'life of the project', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'average expected profit', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'average cash profit', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'average past profit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'MM model of dividend irrelevance uses arbitrage between-',
                'answer' => 'A. dividend and capital issue',
                'explanation' => 'The MM model uses arbitrage between dividend and capital issue (new shares) to prove dividend irrelevance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'dividend and capital issue', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'dividend and bonus', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'profit and investment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'none of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '__________ can be traded throughout the trading day at market prices',
                'answer' => 'C. ETF',
                'explanation' => 'Exchange Traded Funds (ETFs) can be traded throughout the trading day at market prices.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'MMMF', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debt fund', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'ETF', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'equity fund', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Intrinsic value of a bond is ______________ value of the all future cash flows',
                'answer' => 'B. Present',
                'explanation' => 'The intrinsic value of a bond is the present value of all its future cash flows.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Past', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Present', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'estimated', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Future', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '______ means the basic criteria for the extension of credit to customers',
                'answer' => 'A. credit standards',
                'explanation' => 'Credit standards are the basic criteria used to determine whether to extend credit to customers.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'credit standards', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'financial position', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cash standards', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'living standards', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Presence of Taxes in capital budgeting analysis will cause ___________',
                'answer' => 'C. the irr to decrease',
                'explanation' => 'The presence of taxes will cause the IRR to decrease because tax payments reduce the net cash flows from the project.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the arr to remain same', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the npv to increase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the irr to decrease', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'all of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____________ refers to the price at which an asset can be traded in the market',
                'answer' => 'C. market value',
                'explanation' => 'Market value refers to the price at which an asset can be traded in the open market.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'past value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'face value', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'market value', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'future value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '__________ is a blending of two or more existing undertaking into one undertaking',
                'answer' => 'D. Amalgamation',
                'explanation' => 'Amalgamation is the blending of two or more existing undertakings into one single undertaking.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'partnership', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'joint stock company', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'joint venture', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Amalgamation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_____________ means the action of an organization or government selling or liquidating an asset or subsidiary',
                'answer' => 'B. Disinvestment',
                'explanation' => 'Disinvestment refers to the action of selling or liquidating an asset or subsidiary by an organization or government.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'sale out', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Disinvestment', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'lock out', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'wind up', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_________The lessee and the owner of the equipment are two different entities',
                'answer' => 'A. direct lease',
                'explanation' => 'In a direct lease, the lessee and the owner (lessor) of the equipment are two different entities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'direct lease', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'financial lease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'operating lease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'net lease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___________ is the primary institutional source of working capital finance in India',
                'answer' => 'C. bank credit',
                'explanation' => 'Bank credit is the primary institutional source of working capital finance in India.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Debtors', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'loan from friend', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'bank credit', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'creditors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '__________ means reputation of a firm which is in existence for a number of year in market',
                'answer' => 'A. goodwill',
                'explanation' => 'Goodwill represents the reputation of a firm that has been in existence for a number of years in the market.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'goodwill', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'bad debts', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'copy rights', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'royalties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___________ involves mergers and acquisition of firm belonging to different countries of the world.',
                'answer' => 'C. cross border merger',
                'explanation' => 'Cross-border merger involves mergers and acquisitions of firms belonging to different countries.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'credit merger', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'group merger', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cross border merger', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'synergy merger', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______________is a entity formed by two or more companies to undertake financial activity together.',
                'answer' => 'C. joint venture',
                'explanation' => 'A joint venture is an entity formed by two or more companies to undertake a specific financial or business activity together.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'partnership firm', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'acquisition', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'joint venture', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Merger', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a __________ transaction the goods are let on hire the purchase price is to be paid in installment and hirer is allowed an option to purchase the goods by paying all the installment',
                'answer' => 'A. hire purchase',
                'explanation' => 'In a hire purchase transaction, goods are let on hire with the purchase price paid in installments, and the hirer has the option to purchase the goods.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hire purchase', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'credit purchase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'lease purchase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'installment purchase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The arrangement in which entire amount of borrowing is credited to the current account of the borrower or realized in cash is called as_________',
                'answer' => 'C. Loan',
                'explanation' => 'A loan is an arrangement where the entire borrowing amount is credited to the borrower\'s current account or realized in cash.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'letter of credit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'bank overdraft', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Loan', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'bill discounting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Book value (Net assets) = Total Assets - _______________',
                'answer' => 'C. long term debt',
                'explanation' => 'Book value (Net assets) = Total Assets - Long Term Debt.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'total liability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'current asset', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'long term debt', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'current liability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '____________ synergy refers to increase in the value of the firm that occurs to the combined firm from financial factors.',
                'answer' => 'C. Financial',
                'explanation' => 'Financial synergy refers to the increase in firm value resulting from financial factors in a combination.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Group', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Vertical', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Financial', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'operating', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The kind of takeover which is done through negotiations between two groups is called_________',
                'answer' => 'C. friendly take over',
                'explanation' => 'A friendly takeover is one that is done through negotiations between the two groups of management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'horizontal merger', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'hostile take over', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'friendly take over', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'vertical synergy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the point of view lessee, a lease is a_________',
                'answer' => 'A. financing decision',
                'explanation' => 'From the lessee\'s point of view, a lease is a financing decision as it is an alternative to borrowing funds to purchase the asset.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'financing decision', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'buy or make decision', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'working capital decision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'investment decision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '____________ indirect form of working capital financing and bank assume only the risk the credit being provided by the supplier himself',
                'answer' => 'B. letter of credit',
                'explanation' => 'A letter of credit is an indirect form of working capital financing where the bank assumes only the risk of the credit provided by the supplier.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'mortgage loan', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'letter of credit', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'bank overdraft', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cash credit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'EVA= ___________ - (Equity capital x % of cost of equity capital',
                'answer' => 'B. net operating profit after tax',
                'explanation' => 'EVA = Net Operating Profit After Tax (NOPAT) - (Equity Capital × Cost of Equity Capital).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'earning after tax', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'net operating profit after tax', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'NOPAT', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'NPBT', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___________ is the ratio of the number of shares of the acquiring firm and the selling firm\'s share',
                'answer' => 'C. exchange ratio',
                'explanation' => 'The exchange ratio is the ratio of the number of shares of the acquiring firm to the selling firm\'s shares in a merger or acquisition.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'dividend payout ratio', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debt-equity ratio', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'exchange ratio', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'current ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a usual method of calculation of share swap ratio?',
                'answer' => 'B. economic value added',
                'explanation' => 'Economic Value Added (EVA) is not a usual method for calculating share swap ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'sales turnover', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'economic value added', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'dividend after tax', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'tax benefit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sale and lease back and ____________ are types of finance lease',
                'answer' => 'C. leverage lease',
                'explanation' => 'Sale and lease back and leverage lease are types of finance lease.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'operating lease', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'finance lease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'leverage lease', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'net lease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '________ are taken as an additional security for working capital credit by banks',
                'answer' => 'C. mortgage',
                'explanation' => 'Mortgage is taken as an additional security for working capital credit by banks.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hypothecations', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pledge', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'mortgage', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'cash credit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___________ value is used when an investor wants true or real value on basis of analysis of fundamentals without considering the prevailing price in the market',
                'answer' => 'A. Intrinsic',
                'explanation' => 'Intrinsic value is the true or real value based on fundamental analysis, independent of the current market price.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intrinsic', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Social', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Current', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Average', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'EPS = ___________ / Total number of shares',
                'answer' => 'B. net profit after interest and tax',
                'explanation' => 'EPS = Net Profit After Interest and Tax / Total Number of Shares.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'profit after tax', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'net profit after interest and tax', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'NPBT', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'EBT', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_________ classifies merger as vertical and horizontal',
                'answer' => 'A. AS14',
                'explanation' => 'Accounting Standard 14 (AS 14) classifies mergers as vertical and horizontal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'AS14', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'AS20', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'AS 9', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'AS 12', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Treatment of _______ in AS 19 is almost same as required by tax laws in India',
                'answer' => 'A. operating lease',
                'explanation' => 'The treatment of operating lease in AS 19 is almost the same as required by tax laws in India.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'operating lease', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'net lease', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'financial lease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'hire purchase', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____________ has suggested three methods of working out of the maximum amount that unit may expect from the bank (MPBF)',
                'answer' => 'A. Tondon committee',
                'explanation' => 'The Tondon Committee suggested three methods of working out the maximum permissible bank finance (MPBF).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tondon committee', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Chore committee', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Walters committee', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gordon\'s committee', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The appropriate objective of an enterprise is;',
                'answer' => 'B. Maximization of owner\'s wealth.',
                'explanation' => 'The appropriate objective of an enterprise is maximization of the owner\'s wealth (shareholder wealth maximization).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maximization of sale', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Maximization of owner\'s wealth.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Maximization of profits.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The job of a finance manager is confined to',
                'answer' => 'C. Raising of funds and their effective utilization.',
                'explanation' => 'The job of a finance manager involves both raising funds and their effective utilization.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Raising funds', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Management of cash', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Raising of funds and their effective utilization.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial decision involve;',
                'answer' => 'A. Investment, financing and dividend decision',
                'explanation' => 'Financial decisions involve investment decisions, financing decisions, and dividend decisions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Investment, financing and dividend decision', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Investment, financing and sales decision', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Financing, dividend and cash decision', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of these.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Net Profit Ratio Signifies:',
                'answer' => 'A. Operational Profitability',
                'explanation' => 'Net Profit Ratio signifies the operational profitability of the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Operational Profitability', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Liquidity Position', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Solvency', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Profit', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Working Capital Turnover measures the relationship of Working Capital with:',
                'answer' => 'A. Fixed Assets',
                'explanation' => 'Working Capital Turnover measures the relationship between working capital and fixed assets (or sales according to some interpretations).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed Assets', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sales', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Purchases', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stock.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Dividend Payout Ratio is:',
                'answer' => 'B. DPS / EPS',
                'explanation' => 'Dividend Payout Ratio = Dividend Per Share (DPS) / Earnings Per Share (EPS).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'PAT / Capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'DPS / EPS', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Pref. Dividend / PAT', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Pref. Dividend / Equity Dividend', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Inventory Turnover measures the relationship of inventory with:',
                'answer' => 'B. Cost of Goods Sold',
                'explanation' => 'Inventory Turnover = Cost of Goods Sold / Average Inventory.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Average Sales', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Goods Sold', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Total Purchases', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Total Assets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The term \'EVA\' is used for:',
                'answer' => 'B. Economic Value Added',
                'explanation' => 'EVA stands for Economic Value Added.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Extra Value Analysis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Economic Value Added', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Expected Value Analysis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Engineering Value Analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Return on Investment may be improved by:',
                'answer' => 'D. All of the above',
                'explanation' => 'ROI can be improved by increasing turnover, reducing expenses, and increasing capital utilization.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increasing Turnover', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Reducing Expenses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increasing Capital Utilization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Current Ratio, Current Assets are compared with:',
                'answer' => 'B. Current Liabilities',
                'explanation' => 'Current Ratio = Current Assets / Current Liabilities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Current Profit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Current Liabilities', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Fixed Assets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Equity Share Capital', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'There is deterioration in the management of working capital of XYZ Ltd. What does it refer to?',
                'answer' => 'C. That debtors collection period has increased,',
                'explanation' => 'Deterioration in working capital management is indicated by an increase in the debtors collection period.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'That the Capital Employed has reduced,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'That the Profitability has gone up,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'That debtors collection period has increased,', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'That Sales has decreased.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Debt to Total Assets Ratio can be improved by:',
                'answer' => 'D. Redemption of Debt.',
                'explanation' => 'Debt to Total Assets Ratio can be improved by redeeming (repaying) debt, which reduces the debt proportion.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Borrowing More', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Issue of Debentures', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Issue of Equity Shares', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Redemption of Debt.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Ratio of Net Income to Number of Equity Shares known as:',
                'answer' => 'C. Earnings per Share',
                'explanation' => 'Earnings per Share (EPS) = Net Income / Number of Equity Shares.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Price Earnings Ratio', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Net Profit Ratio,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Earnings per Share', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Dividend per Share.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A Current Ratio of Less than One means:',
                'answer' => 'C. Current Assets < Current Liabilities',
                'explanation' => 'A Current Ratio of less than one means Current Assets are less than Current Liabilities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Current Liabilities < Current Assets', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Fixed Assets > Current Assets', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Current Assets < Current Liabilities', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Share Capital > Current Assets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A firm has Capital of 10,00,000; Sales of 5,00,000; Gross Profit of 2,00,000 and Expenses of 1,00,000. What is the Net Profit Ratio?',
                'answer' => 'A. 20%',
                'explanation' => 'Net Profit = Gross Profit - Expenses = 2,00,000 - 1,00,000 = 1,00,000. Net Profit Ratio = 1,00,000 / 5,00,000 × 100 = 20%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '20%', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '50%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '10%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '40%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Suppliers and Creditors of a firm are interested in',
                'answer' => 'B. Liquidity Position',
                'explanation' => 'Suppliers and creditors are primarily interested in the liquidity position of the firm to ensure timely payment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Profitability Position', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Liquidity Position', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Market Share Position', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Debt Position', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a measure of Debt Service capacity of a firm?',
                'answer' => 'C. Interest Coverage Ratio',
                'explanation' => 'Interest Coverage Ratio measures the debt service capacity of a firm (ability to pay interest).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Current Ratio', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Acid Test Ratio', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Interest Coverage Ratio', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Debtors Turnover', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Gross Profit Ratio for a firm remains same but the Net Profit Ratio is decreasing. The reason for such behavior could be:',
                'answer' => 'B. If Increase in Expense',
                'explanation' => 'If Gross Profit Ratio remains the same but Net Profit Ratio decreases, it indicates an increase in expenses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increase in Costs of Goods Sold', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If Increase in Expense', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Increase in Dividend', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decrease in Sales.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements is correct?',
                'answer' => 'D. Lower Debt-Equity Ratio means lower Financial Risk.',
                'explanation' => 'A lower Debt-Equity Ratio means lower financial risk as the firm relies more on equity financing.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A Higher Receivable Turnover is not desirable,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interest Coverage Ratio depends upon Tax Rate,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Increase in Net Profit Ratio means increase in Sales,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Lower Debt-Equity Ratio means lower Financial Risk.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Debt to Total Assets of a firm is 0.2. The Debt to Equity would be:',
                'answer' => 'B. 0.25',
                'explanation' => 'Debt/TA = 0.2 means Debt = 0.2 and Equity = 0.8. Debt/Equity = 0.2/0.8 = 0.25.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.80', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '0.25', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '1.00', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0.75', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following helps analyzing return to equity Shareholders?',
                'answer' => 'B. Earnings Per Share',
                'explanation' => 'Earnings Per Share (EPS) helps analyze the return to equity shareholders.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Return on Assets', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Earnings Per Share', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Net Profit Ratio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Return on Investment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Inventory Turnover calculation, what is taken in the numerator?',
                'answer' => 'B. Cost of Goods Sold,',
                'explanation' => 'Inventory Turnover = Cost of Goods Sold / Average Inventory.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sales', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Goods Sold,', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Opening Stock', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Closing Stock.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial Planning deals with:',
                'answer' => 'C. Preparing Budgets',
                'explanation' => 'Financial planning deals with preparing budgets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Preparation of Financial Statements', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Planning for a Capital Issue', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Preparing Budgets', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial planning starts with the preparation of:',
                'answer' => 'D. None of the above.',
                'explanation' => 'Financial planning typically starts with preparing sales forecasts and budgets, not the master budget, cash budget, or balance sheet.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Master Budget', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cash Budget', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Balance Sheet', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Process of Financial Planning ends with:',
                'answer' => 'C. Comparison of Actual with Projected',
                'explanation' => 'The financial planning process ends with comparing actual results with projected figures.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Preparation of Projected Statements', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Preparation of Actual Statements', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Comparison of Actual with Projected', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Ordering the employees that projected figures come true.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital Budgeting is a part of:',
                'answer' => 'A. Investment Decision',
                'explanation' => 'Capital budgeting is a part of the investment decision as it involves evaluating long-term investments.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Investment Decision', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Working Capital Management', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Marketing Management', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Capital Structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital Budgeting deals with:',
                'answer' => 'A. Long-term Decisions',
                'explanation' => 'Capital budgeting deals with long-term investment decisions involving fixed assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Long-term Decisions', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Short-term Decisions', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both (a) and (b)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Neither (a) nor (b)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not used in Capital Budgeting?',
                'answer' => 'C. Net Assets Method',
                'explanation' => 'Net Assets Method is not used in capital budgeting; it is used for valuation of shares.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Time Value of Money', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sensitivity Analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Net Assets Method', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cash Flows.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Capital Budgeting Decisions are:',
                'answer' => 'B. Irreversible',
                'explanation' => 'Capital budgeting decisions are generally irreversible as they involve large investments in long-term assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reversible', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Irreversible', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Unimportant', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not incorporated in Capital Budgeting?',
                'answer' => 'D. Rate of Cash Discount',
                'explanation' => 'Rate of Cash Discount is not incorporated in capital budgeting as it relates to working capital management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tax-Effect', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Time Value of Money', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Required Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rate of Cash Discount', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a capital budgeting decision?',
                'answer' => 'D. Inventory Level',
                'explanation' => 'Inventory level decisions are working capital management decisions, not capital budgeting decisions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expansion Programme', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Merger', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Replacement of an Asset', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inventory Level', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A sound Capital Budgeting technique is based on:',
                'answer' => 'B. Accounting Profit',
                'explanation' => 'According to the answer key, a sound capital budgeting technique is based on accounting profit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash Flows', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Accounting Profit', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Interest Rate on Borrowings', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Last Dividend Paid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a relevant cost in Capital Budgeting?',
                'answer' => 'D. Both (a) and (c) above.',
                'explanation' => 'Sunk costs and allocated overheads are not relevant costs in capital budgeting.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sunk Cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Opportunity Cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Allocated Overheads', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (a) and (c) above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Capital Budgeting Decisions are based on:',
                'answer' => 'B. Incremental Cash Flows',
                'explanation' => 'Capital budgeting decisions are based on incremental cash flows resulting from the investment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Incremental Profit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Incremental Cash Flows', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Incremental Assets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Incremental Capital', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following does not affect cash flows proposal?',
                'answer' => 'D. Method of Project Financing',
                'explanation' => 'The method of project financing does not affect the cash flows of the proposal itself.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Salvage Value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Depreciation Amount', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tax Rate Change', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Method of Project Financing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Cash Inflows from a project include:',
                'answer' => 'D. Both (a) and (b)',
                'explanation' => 'Cash inflows from a project include the tax shield of depreciation and after-tax operating profits.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tax Shield of Depreciation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'After-tax Operating Profits', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Raising of Funds', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (a) and (b)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true with reference capital budgeting?',
                'answer' => 'C. Existing investment in a project is not treated as sunk cost,',
                'explanation' => 'Existing investment in a project IS treated as a sunk cost, so this statement is not true.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capital budgeting is related to asset replacement decisions,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of capital is equal to minimum required return,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Existing investment in a project is not treated as sunk cost,', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Timing of cash flows is relevant.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not followed in capital budgeting?',
                'answer' => 'C. Accrual Principle',
                'explanation' => 'Capital budgeting follows the cash flows principle, not the accrual principle.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash flows Principle', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interest Exclusion Principle', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Accrual Principle', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Post-tax Principle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Depreciation is incorporated in cash flows because it:',
                'answer' => 'C. Reduces Tax liability',
                'explanation' => 'Depreciation provides a tax shield by reducing the tax liability, which is why it is incorporated in cash flow analysis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Is unavoidable cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Is a cash flow', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reduces Tax liability', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Involves an outflow', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true for capital budgeting?',
                'answer' => 'B. Opportunity costs are excluded,',
                'explanation' => 'Opportunity costs are included (not excluded) in capital budgeting analysis.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sunk costs are ignored,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Opportunity costs are excluded,', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Incremental cash flows are considered,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Relevant cash flows are considered', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not applied in capital budgeting?',
                'answer' => 'C. All accrued costs and revenues be incorporated,',
                'explanation' => 'Capital budgeting is cash-based, not accrual-based, so accrued costs and revenues are not incorporated.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash flows be calculated in incremental terms', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'All costs and benefits are measured on cash basis,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'All accrued costs and revenues be incorporated,', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All benefits are measured on after-tax basis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Evaluation of Capital Budgeting Proposals is based on Cash Flows because:',
                'answer' => 'C. Cash is more important than profit',
                'explanation' => 'Cash is more important than profit for capital budgeting decisions as cash flows determine liquidity and value.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash Flows are easy to calculate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cash Flows are suggested by SEBI', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cash is more important than profit', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not included in incremental cash flows?',
                'answer' => 'B. Sunk Costs',
                'explanation' => 'Sunk costs are not included in incremental cash flows as they are past costs that cannot be recovered.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Opportunity Costs', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sunk Costs', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Change in Working Capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Inflation effect', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A proposal is not a Capital Budgeting proposal if it:',
                'answer' => 'C. brings short-term benefits only',
                'explanation' => 'Capital budgeting proposals involve long-term benefits, not short-term benefits only.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'is related to Fixed Assets', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'brings long-term benefits', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'brings short-term benefits only', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'has very large investment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Capital Budgeting, Sunk cost is excluded because it is:',
                'answer' => 'B. not incremental',
                'explanation' => 'Sunk costs are excluded because they are not incremental and have already been incurred.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'of small amount', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'not incremental', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'not reversible', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Savings in respect of a cost is treated in capital budgeting as:',
                'answer' => 'A. An Inflow',
                'explanation' => 'Savings in respect of a cost are treated as an inflow in capital budgeting as they represent cash saved.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'An Inflow', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'An Outflow', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nil', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In capital budgeting, the term Capital Rationing implies:',
                'answer' => 'B. That limited funds are available for investment',
                'explanation' => 'Capital rationing implies that limited funds are available for investment, requiring prioritization of projects.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'That no retained earnings available', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'That limited funds are available for investment', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'That no external funds can be raised,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'That no fresh investment is required in current year', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Feasibility Set Approach to Capital Rationing can be applied in:',
                'answer' => 'A. Accept-Reject Situations',
                'explanation' => 'Feasibility Set Approach to capital rationing can be applied in accept-reject situations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accept-Reject Situations', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Divisible Projects', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mutually Exclusive Projects', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of divisible projects, which of the following can be used to attain maximum NPV?',
                'answer' => 'C. Profitability Index Approach',
                'explanation' => 'For divisible projects, the Profitability Index Approach is used to attain maximum NPV subject to capital rationing.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Feasibility Set Approach', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Internal Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Profitability Index Approach', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Any of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of the indivisible projects, which of the following may not give the optimum result?',
                'answer' => 'C. Feasibility Set Approach',
                'explanation' => 'For indivisible projects, the Feasibility Set Approach may not give the optimum result as it works best for divisible projects.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Internal Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Profitability Index', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Feasibility Set Approach', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Profitability Index, when applied to Divisible Projects, impliedly assumes that:',
                'answer' => 'D. Both (b) and (c)',
                'explanation' => 'PI assumes that NPV is linearly proportionate to the part of the project taken up and that NPV is additive in nature.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Project cannot be taken in parts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'NPV is linearly proportionate to part of the project taken up', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'NPV is additive in nature', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (b) and (c)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If there is no inflation during a period, then the Money Cash flow would be equal to:',
                'answer' => 'B. Real Cash flow',
                'explanation' => 'If there is no inflation, money cash flow (nominal) equals real cash flow.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Present Value', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Real Cash flow', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Real Cash flow + Present Value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Real Cash flow - Present Value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Real Cash flows must be discounted to get the present value at a rate equal to:',
                'answer' => 'C. Real Discount Rate',
                'explanation' => 'Real cash flows must be discounted at the real discount rate to get their present value.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Money Discount Rate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Inflation Rate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Real Discount Rate', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Risk free rate of interest', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Real rate of return is equal to:',
                'answer' => 'B. Nominal Rate / Inflation Rate',
                'explanation' => 'The real rate of return is approximately equal to Nominal Rate / Inflation Rate (according to Fisher effect approximation).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Nominal Rate × Inflation Rate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Nominal Rate / Inflation Rate', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Nominal Rate - Inflation Rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Nominal Rate + Inflation Rate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the Real rate of return is 10% and Inflation is 4%, Money Discount Rate is:',
                'answer' => 'A. 14.4%',
                'explanation' => 'Using Fisher formula: (1+rn) = (1+rr)(1+i) = (1.10)(1.04) = 1.144 = 14.4%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '14.4%', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '2.5%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '25%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '14%', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the Money Discount Rate is 19% and Inflation Rate is 12%, then the Real Discount Rate is:',
                'answer' => 'D. 6.25%',
                'explanation' => 'Real Rate = (1 + Money Rate) / (1 + Inflation Rate) - 1 = 1.19/1.12 - 1 = 0.0625 = 6.25%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '7%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '5%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '5.70%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '6.25%', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Money Discount Rate is equal to:',
                'answer' => 'A. (1 + Inflation Rate) (1 + Real Rate) - 1',
                'explanation' => 'Money Discount Rate = (1 + Inflation Rate)(1 + Real Rate) - 1 as per the Fisher effect.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '(1 + Inflation Rate) (1 + Real Rate) - 1', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '(1 + Inflation Rate) / (1 + Real Rate) - 1', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '(1 + Real Rate) / (1 + Inflation Rate) - 1', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '(1 + Real Rate) + (1 + Inflation Rate) - 1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Real Discount Rate is equal to:',
                'answer' => 'C. (1 + Money D Rate) / (1 + Inf. Rate) - 1',
                'explanation' => 'Real Discount Rate = (1 + Money Discount Rate) / (1 + Inflation Rate) - 1.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '(1 + Inf. Rate) (1 + Money D Rate) - 1', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '(1 + Money D Rate) + (1 + Inf. Rate) - 1', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '(1 + Money D Rate) / (1 + Inf. Rate) - 1', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '(1 + Money D Rate) - (1 + Inf. Rate) - 1', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Two mutually exclusive projects with different economic lives can be compared on the basis of',
                'answer' => 'D. Equivalent Annuity Value',
                'explanation' => 'Equivalent Annuity Value (EAV) allows comparison of mutually exclusive projects with different economic lives.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Internal Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Profitability Index', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Net Present Value', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Equivalent Annuity Value', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Risk in Capital budgeting implies that the decision-maker knows___________of the cash flows.',
                'answer' => 'B. Probability',
                'explanation' => 'Risk in capital budgeting implies that the decision-maker knows the probability distribution of the cash flows.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Variability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Probability', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Certainty', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Certainty-equivalent approach, adjusted cash flows are discounted at:',
                'answer' => 'D. Risk-free Rate',
                'explanation' => 'In the Certainty-equivalent approach, the adjusted (certainty-equivalent) cash flows are discounted at the risk-free rate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accounting Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Internal Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hurdle Rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Risk-free Rate', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Risk in Capital budgeting is same as:',
                'answer' => 'D. Variability of Cash flows',
                'explanation' => 'Risk in capital budgeting is the same as the variability of cash flows.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Uncertainty of Cash flows', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Probability of Cash flows', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Certainty of Cash flows', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Variability of Cash flows', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a risk factor in capital budgeting?',
                'answer' => 'D. All of the above',
                'explanation' => 'Industry-specific, competition-specific, and project-specific risk factors are all relevant in capital budgeting.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Industry specific risk factors', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Competition risk factors', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Project specific risk factors', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Risk-Adjusted Discount Rate method, the normal rate of discount is:',
                'answer' => 'A. Increased',
                'explanation' => 'In the RADR method, the normal discount rate is increased to account for risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increased', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Decreased', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unchanged', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Risk-Adjusted Discount Rate method, which one is adjusted?',
                'answer' => 'C. Rate of discount',
                'explanation' => 'In the RADR method, the rate of discount is adjusted (increased) to reflect risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cash flows', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Life of the proposal', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rate of discount', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Salvage value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'NPV of a proposal, as calculated by RADR and CE Approach will be:',
                'answer' => 'B. Unequal',
                'explanation' => 'NPV calculated by RADR and Certainty-Equivalent (CE) approaches will generally be unequal.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Same', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Unequal', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Both (a) and (b)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of (a) and (b)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Risk of a Capital budgeting can be incorporated',
                'answer' => 'D. All of the above',
                'explanation' => 'Risk can be incorporated by adjusting cash flows, adjusting the discount rate, or adjusting the project life.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Adjusting the Cash flows', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Adjusting the Discount Rate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Adjusting the life', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which element of the basic NPV equation is adjusted by the RADR?',
                'answer' => 'A. Denominator',
                'explanation' => 'RADR adjusts the denominator (discount rate) of the NPV equation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Denominator', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Numerator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of Capital refers to:',
                'answer' => 'B. Dividend',
                'explanation' => 'According to the answer key, cost of capital refers to the dividend rate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Flotation Cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dividend', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Required Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following sources of funds has an Implicit Cost of Capital?',
                'answer' => 'D. Retained earnings',
                'explanation' => 'Retained earnings have an implicit cost of capital as they represent the opportunity cost to shareholders.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equity Share Capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Preference Share Capital', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Debentures', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Retained earnings', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following has the highest cost of capital?',
                'answer' => 'A. Equity shares',
                'explanation' => 'Equity shares have the highest cost of capital as they carry the highest risk for investors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equity shares', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Loans', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Bonds', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Preference shares', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of Capital for Government securities is also known as:',
                'answer' => 'A. Risk-free Rate of Interest',
                'explanation' => 'The cost of capital for government securities is also known as the risk-free rate of interest.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk-free Rate of Interest', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Maximum Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rate of Interest on Fixed Deposits', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of Capital for Bonds and Debentures is calculated on:',
                'answer' => 'B. After Tax basis',
                'explanation' => 'The cost of capital for bonds and debentures is calculated on an after-tax basis due to tax deductibility of interest.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Before Tax basis', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'After Tax basis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Risk-free Rate of Interest basis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Weighted Average Cost of Capital is generally denoted by:',
                'answer' => 'C. k0',
                'explanation' => 'Weighted Average Cost of Capital (WACC) is generally denoted by k0.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'kA', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Kw', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'k0', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Kc', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following cost of capital require tax adjustment?',
                'answer' => 'C. Cost of Debentures',
                'explanation' => 'Cost of debentures requires tax adjustment because interest on debentures is tax-deductible.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost of Equity Shares', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Preference Shares', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Cost of Debentures', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Cost of Retained Earnings.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is the most expensive source of funds?',
                'answer' => 'A. New Equity Shares',
                'explanation' => 'New equity shares are the most expensive source of funds due to high floatation costs and higher required returns.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'New Equity Shares', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'New Preference Shares', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'New Debts', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Retained Earnings', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Marginal cost of capital is the cost of:',
                'answer' => 'B. Additional Funds',
                'explanation' => 'Marginal cost of capital is the cost of additional funds raised by the firm.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Additional Sales', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Additional Funds', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Additional Interests', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case the firm is all-equity financed, WACC would be equal to',
                'answer' => 'B. Cost of Equity',
                'explanation' => 'For an all-equity financed firm, WACC equals the cost of equity as there is no debt component.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost of Debt', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Equity', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Neither (a) nor (b)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (a) and (b)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of partially debt-financed firm, k0 is less',
                'answer' => 'B. Ke',
                'explanation' => 'In a partially debt-financed firm, k0 (WACC) is less than ke (cost of equity) due to cheaper debt.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Kd', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ke', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Both (a) and (b)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In order to calculate Weighted Average Cost of weights may be based on:',
                'answer' => 'D. All of the above',
                'explanation' => 'Weights for WACC may be based on market values, target values, or book values.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Market Values', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Target Values', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Book Values', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Firm\'s Cost of Capital is the average cost of:',
                'answer' => 'A. All sources',
                'explanation' => 'A firm\'s cost of capital is the average cost of all sources of financing.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'All sources', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'All borrowings', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Share capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Share Bonds & Debentures', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An implicit cost of increasing proportion of debt is:',
                'answer' => 'C. Equity shareholders would demand higher return',
                'explanation' => 'An implicit cost of increasing debt is that equity shareholders would demand a higher return due to increased financial risk.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tax should would not be available on new debt', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'P.E. Ratio would increase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Equity shareholders would demand higher return', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Rate of Return of the company would decrease', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of Redeemable Preference Share Capital is:',
                'answer' => 'C. Discount Rate that equates PV of inflows and out-flows relating to capital',
                'explanation' => 'Cost of redeemable preference shares is the discount rate that equates PV of inflows and outflows.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rate of Dividend', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'After Tax Rate of Dividend', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Discount Rate that equates PV of inflows and out-flows relating to capital', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is true?',
                'answer' => 'C. Retained Earnings are cheaper than External Equity',
                'explanation' => 'Retained earnings are cheaper than external equity because they do not involve floatation costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Retained earnings are cost free', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'External Equity is cheaper than Internal Equity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Retained Earnings are cheaper than External Equity', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Retained Earnings are costlier than External Equity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of capital may be defined as:',
                'answer' => 'D. Minimum Rate of Return that the firm should earn',
                'explanation' => 'Cost of capital is the minimum rate of return that a firm must earn to satisfy its investors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Weighted Average cost of all debts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rate of Return expected by Equity Shareholders', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Average IRR of the Projects of the firm', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Minimum Rate of Return that the firm should earn', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Minimum Rate of Return that a firm must earn in order to satisfy its investors, is also known as:',
                'answer' => 'B. Weighted Average Cost of Capital',
                'explanation' => 'The minimum rate of return required to satisfy investors is the Weighted Average Cost of Capital (WACC).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Average Return on Investment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Weighted Average Cost of Capital', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Net Profit Ratio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Average Cost of borrowing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost Capital for Equity Share Capital does not imply that:',
                'answer' => 'D. All of the three above.',
                'explanation' => 'Cost of equity capital does not imply that market price equals book value, shareholders are ready for right issue, or market price exceeds issue price.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Market Price is equal to Book Value of share,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Shareholders are ready to subscribe to right issue,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Market Price is more than Issue Price,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the three above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In order to calculate the proportion of equity financing used by the company, the following should be used:',
                'answer' => 'B. Equity Share Capital plus Reserves and Surplus,',
                'explanation' => 'The proportion of equity financing includes equity share capital plus reserves and surplus (net worth).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Authorized Share Capital,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Equity Share Capital plus Reserves and Surplus,', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Equity Share Capital plus Preference Share Capital,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Equity Share Capital plus Long-term Debt.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The term capital structure denotes:',
                'answer' => 'B. Equity Funds, Preference Capital and Long term Debt',
                'explanation' => 'Capital structure denotes the composition of equity funds, preference capital, and long-term debt.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Total of Liability side of Balance Sheet,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Equity Funds, Preference Capital and Long term Debt', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Total Shareholders Equity,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Types of Capital Issued by a Company.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Debt Financing is a cheaper source of finance because of:',
                'answer' => 'C. Tax-deductibility of Interest',
                'explanation' => 'Debt financing is cheaper because interest payments are tax-deductible, reducing the effective cost of debt.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Time Value of Money', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rate of Interest,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Tax-deductibility of Interest', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Dividends not Payable to lenders.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In order to find out cost of equity capital under CAPM, which of the following is not required:',
                'answer' => 'C. Market Price of Equity Share',
                'explanation' => 'CAPM requires beta, market rate of return, and risk-free rate, but not the market price of equity shares.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Beta Factor', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Market Rate of Return,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Market Price of Equity Share', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Risk-free Rate of Interest.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Tax-rate is relevant and important for calculation of specific cost of capital of:',
                'answer' => 'C. Debentures',
                'explanation' => 'Tax rate is relevant for calculating the cost of debentures because interest is tax-deductible.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Equity Share Capital', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Preference Share Capital', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Debentures', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '(a) and (b) above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Advantage of Debt financing is',
                'answer' => 'D. All of the above.',
                'explanation' => 'Debt financing has several advantages: tax-deductible interest, lower WACC, and no dilution of owner\'s control.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Interest is tax-deductible', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It reduces WACC', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Does not dilute owners control', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Cost of issuing new shares to the public is known as:',
                'answer' => 'C. Flotation Cost',
                'explanation' => 'The cost of issuing new shares to the public is known as flotation cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost of Equity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Capital', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Flotation Cost', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Marginal Cost of Capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of Equity Share Capital is more than cost of debt because:',
                'answer' => 'B. Equity shares have higher risk than debt,',
                'explanation' => 'Equity shares carry higher risk than debt, so investors demand a higher return, making equity more expensive.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Face value of debentures is more than face value of shares,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Equity shares have higher risk than debt,', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Equity shares are easily saleable', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the three above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a generally accepted approach for Calculation of Cost of Equity?',
                'answer' => 'C. Rate of Pref. Dividend Plus Risk',
                'explanation' => 'Rate of Preference Dividend Plus Risk is not a generally accepted approach for calculating cost of equity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'CAPM', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Dividend Discount Model', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rate of Pref. Dividend Plus Risk', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Price-Earnings Ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Operating leverage helps in analysis of:',
                'answer' => 'A. Business Risk',
                'explanation' => 'Operating leverage helps in analyzing business risk as it measures the impact of fixed costs on operating income.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Business Risk', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Financing Risk', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Production Risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Credit Risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is studied with the help of financial leverage?',
                'answer' => 'D. Financing risk',
                'explanation' => 'Financial leverage helps in studying financing risk (financial risk) arising from the use of debt.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Marketing Risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interest Rate Risk', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Foreign Exchange Risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Financing risk', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Combined Leverage is obtained from OL and FL by their:',
                'answer' => 'C. Multiplication',
                'explanation' => 'Combined Leverage = Operating Leverage × Financial Leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Addition', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Subtraction', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Multiplication', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Any of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'High degree of financial leverage means:',
                'answer' => 'A. High debt proportion',
                'explanation' => 'A high degree of financial leverage means a high proportion of debt in the capital structure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High debt proportion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Lower debt proportion', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Equal debt and equity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'No debt', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Operating leverage arises because of:',
                'answer' => 'A. Fixed Cost of Production',
                'explanation' => 'Operating leverage arises because of fixed costs in production.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed Cost of Production', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Fixed Interest Cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Variable Cost', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial Leverage arises because of:',
                'answer' => 'C. Interest Cost',
                'explanation' => 'Financial leverage arises because of the use of debt resulting in interest cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed cost of production', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Variable Cost', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Interest Cost', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Operating Leverage is calculated as:',
                'answer' => 'A. Contribution / EBIT',
                'explanation' => 'Operating Leverage = Contribution / EBIT.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Contribution / EBIT', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'EBIT / PBT', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'EBIT / Interest', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'EBIT / Tax', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial Leverage is calculated as:',
                'answer' => 'B. EBIT / PBT',
                'explanation' => 'Financial Leverage = EBIT / PBT (Profit Before Tax).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EBIT / Contribution', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'EBIT / PBT', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'EBIT / Sales', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'EBIT / Variable Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which combination is generally good for firms',
                'answer' => 'C. High OL, Low FL',
                'explanation' => 'A combination of high operating leverage with low financial leverage is generally good for firms.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High OL, High FL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low OL, Low FL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'High OL, Low FL', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of these', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Combined leverage can be used to measure the relationship between:',
                'answer' => 'C. Sales and EPS,',
                'explanation' => 'Combined leverage measures the relationship between sales and EPS.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EBIT and EPS', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'PAT and EPS,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sales and EPS,', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Sales and EBIT', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'FL is zero if:',
                'answer' => 'B. EBIT = Zero,',
                'explanation' => 'Financial leverage is zero if EBIT = 0 (no income to cover interest).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EBIT = Interest', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'EBIT = Zero,', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'EBIT = Fixed Cost,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'EBIT = Pref. Dividend', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Business risk can be measured by:',
                'answer' => 'B. Operating leverage',
                'explanation' => 'Business risk can be measured by operating leverage as it shows the sensitivity of EBIT to sales changes.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Financial leverage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Operating leverage', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Combined leverage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial Leverage measures relationship between',
                'answer' => 'B. EBIT and EPS',
                'explanation' => 'Financial leverage measures the relationship between EBIT and EPS.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EBIT and PBT', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'EBIT and EPS', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Sales and PBT', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Sales and EPS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Use of Preference Share Capital in Capital structure',
                'answer' => 'B. Increases FL',
                'explanation' => 'Use of preference share capital increases financial leverage as it carries a fixed dividend obligation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increases OL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Increases FL', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Decreases OL', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Decreases FL', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Relationship between change in sales and change in EPS is measured by:',
                'answer' => 'B. Combined leverage',
                'explanation' => 'The relationship between change in sales and change in EPS is measured by combined leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Financial leverage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Combined leverage', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Operating leverage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Operating leverage works when:',
                'answer' => 'C. Both (a) and (b)',
                'explanation' => 'Operating leverage works when sales increase as well as when sales decrease.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Sales Increases', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sales Decreases', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both (a) and (b)', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of (a) and (b)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is correct?',
                'answer' => 'C. CL = OL × FL',
                'explanation' => 'Combined Leverage = Operating Leverage × Financial Leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'CL = OL + FL', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'CL = OL - FL', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'CL = OL × FL', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'CL = OL / FL', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the fixed cost of production is zero, which one of the following is correct?',
                'answer' => 'D. None of the above',
                'explanation' => 'If fixed costs are zero, operating leverage is 1 (not zero), financial leverage is unaffected.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'OL is zero', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'FL is zero', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'CL is zero', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If a firm has no debt, which one is correct?',
                'answer' => 'B. FL is one',
                'explanation' => 'If a firm has no debt, financial leverage (FL) is 1 (no leverage effect).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'OL is one', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'FL is one', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'OL is zero', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'FL is zero', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a company issues new share capital to redeem debentures, then:',
                'answer' => 'D. FL will decrease',
                'explanation' => 'Issuing new shares to redeem debentures reduces debt, thereby decreasing financial leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'OL will increase', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'FL will increase', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'OL will decrease', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'FL will decrease', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If a firm has a DOL of 2.8, it means:',
                'answer' => 'C. If sales rise by 1%, EBIT will rise by 2.8%,',
                'explanation' => 'DOL of 2.8 means that if sales rise by 1%, EBIT will rise by 2.8%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'If sales increase by 2.8%, the EBIT will increase by 1%,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If EBIT increase by 2.8%, the EPS will increase by 1%,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'If sales rise by 1%, EBIT will rise by 2.8%,', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Higher OL is related to the use of higher:',
                'answer' => 'C. Fixed Cost',
                'explanation' => 'Higher operating leverage is related to higher fixed costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Debt', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Equity', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fixed Cost', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Variable Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Higher FL is related the use of:',
                'answer' => 'B. Higher Debt',
                'explanation' => 'Higher financial leverage is related to the use of higher debt in the capital structure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Higher Equity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Higher Debt', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Lower Debt', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In order to calculate EPS, Profit after Tax and Preference Dividend is divided by:',
                'answer' => 'B. Number of Equity Shares',
                'explanation' => 'EPS = (Profit After Tax - Preference Dividend) / Number of Equity Shares.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'MP of Equity Shares', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Number of Equity Shares', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Face Value of Equity Shares', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Trading on Equity is',
                'answer' => 'B. May be beneficial',
                'explanation' => 'Trading on equity may be beneficial if the rate of return exceeds the cost of debt.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Always beneficial', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'May be beneficial', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Never beneficial', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Benefit of \'Trading on Equity\' is available only if:',
                'answer' => 'A. Rate of Interest < Rate of Return',
                'explanation' => 'Trading on equity benefits shareholders only when the rate of interest on debt is less than the rate of return on investment.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rate of Interest < Rate of Return', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rate of Interest > Rate of Return', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Both (a) and (b)', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Indifference Level of EBIT is one at which:',
                'answer' => 'D. None of these',
                'explanation' => 'The indifference level of EBIT is the level where EPS is the same under different financing plans.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EPS is zero', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'EPS is Minimum', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'EPS is highest', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of these', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Financial Break-even level of EBIT is one at which:',
                'answer' => 'B. EPS is zero',
                'explanation' => 'Financial break-even level of EBIT is the level at which EPS is zero.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EPS is one', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'EPS is zero', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'EPS is Infinite', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'EPS is Negative', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Relationship between change in Sales and change in Operating Profit is known as:',
                'answer' => 'B. Operating Leverage',
                'explanation' => 'The relationship between change in sales and change in operating profit (EBIT) is operating leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Financial Leverage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Operating Leverage', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Net Profit Ratio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Gross Profit Ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a firm has no Preference share capital, Financial Break-even level is defined as equal to -',
                'answer' => 'B. Interest liability',
                'explanation' => 'Financial break-even level = Interest liability (if no preference shares), as EPS = 0 at this point.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EBIT', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interest liability', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Equity Dividend', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tax Liability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'At Indifference level of EBIT, different capital have',
                'answer' => 'B. Same EPS',
                'explanation' => 'At the indifference level of EBIT, different capital structures yield the same EPS.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Same EBIT', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Same EPS', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Same PAT', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Same PBT', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a relevant factor in EPS Analysis of capital structure?',
                'answer' => 'D. Dividend paid last year',
                'explanation' => 'Dividend paid last year is not a relevant factor in EPS analysis of capital structure.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rate of Interest on Debt', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Tax Rate', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Amount of Preference Share Capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dividend paid last year', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'For a constant EBIT, if the debt level is further increased then',
                'answer' => 'B. EPS may increase',
                'explanation' => 'For a constant EBIT, increasing debt may increase EPS if the return on investment exceeds the interest rate.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'EPS will always increase', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'EPS may increase', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'EPS will never increase', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Between two capital plans, if expected EBIT is more than indifference level of EBIT, then',
                'answer' => 'C. One is better than other',
                'explanation' => 'If expected EBIT exceeds the indifference level, one capital plan is better than the other (the one with higher leverage).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Both plans be rejected', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Both plans are good', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'One is better than other', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial break-even level of EBIT is:',
                'answer' => 'B. Intercept at X-axis',
                'explanation' => 'Financial break-even level of EBIT is the intercept at the X-axis in the EBIT-EPS chart.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Intercept at Y-axis,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Intercept at X-axis', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Slope of EBIT-EPS line', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of Net Income Approach, the Cost of equity is:',
                'answer' => 'A. Constant',
                'explanation' => 'Under the Net Income (NI) Approach, the cost of equity is assumed to be constant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Constant', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Increasing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Decreasing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In case of Net Income Approach, when the debt proportion is increased, the cost of debt:',
                'answer' => 'C. Constant',
                'explanation' => 'Under the NI Approach, the cost of debt is assumed to be constant regardless of debt proportion.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Increases', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Decreases', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Constant', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is true of Net Income Approach?',
                'answer' => 'A. VF = VE + VD',
                'explanation' => 'Under the NI Approach, Value of Firm (VF) = Value of Equity (VE) + Value of Debt (VD).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'VF = VE + VD', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'VE = VF + VD', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'VD = VF + VE', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'VF = VE - VE', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Net Operating Income Approach, which one of the following is constant?',
                'answer' => 'C. WACC & kd',
                'explanation' => 'Under the NOI Approach, both WACC (k0) and cost of debt (kd) are assumed to be constant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost of Equity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Debt', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'WACC & kd', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Ke and Kd', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'NOI Approach advocates that the degree of debt financing is:',
                'answer' => 'C. Irrelevant',
                'explanation' => 'The NOI Approach advocates that the degree of debt financing is irrelevant to the value of the firm.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Relevant', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'May be relevant', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Irrelevant', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'May be irrelevant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'Judicious use of leverage\' is suggested by:',
                'answer' => 'C. Traditional Approach',
                'explanation' => 'The Traditional Approach suggests judicious use of leverage to optimize the value of the firm.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Net Income Approach', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Net Operating Income Approach', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Traditional Approach', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is true for Net Operating Income Approach?',
                'answer' => 'C. VE = VF - VD',
                'explanation' => 'Under NOI Approach, Value of Equity (VE) = Value of Firm (VF) - Value of Debt (VD).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'VD = VF - VE', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'VE = VF + VD', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'VE = VF - VD', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'VD = VF + VE', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the Traditional Approach, which one of the following remains constant?',
                'answer' => 'D. None of the above',
                'explanation' => 'In the Traditional Approach, none of the costs (ke, kd, k0) remain constant; they change with leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost of Equity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cost of Debt', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'WACC', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In MM-Model, irrelevance of capital structure is based on:',
                'answer' => 'B. Arbitrage Process',
                'explanation' => 'The MM model\'s irrelevance of capital structure is based on the arbitrage process.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Cost of Debt and Equity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Arbitrage Process', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Decreasing k0', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '\'That there is no corporate tax\' is assumed by:',
                'answer' => 'D. All of these',
                'explanation' => 'The assumption of no corporate tax is made by NI, NOI, and Traditional approaches.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Net Income Approach', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Net Operating Income Approach,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Traditional Approach', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of these', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '\'That personal leverage can replace corporate leverage\' is assumed by:',
                'answer' => 'B. MM Model',
                'explanation' => 'The MM Model assumes that personal leverage can replace corporate leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Traditional Approach', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'MM Model', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Net Income Approach', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Net Operating Income Approach.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following argues that the value of levered firm is higher than that of the unlevered firm?',
                'answer' => 'D. Both (a) and (c)',
                'explanation' => 'Both the Net Income Approach and MM Model with taxes argue that the value of a levered firm is higher.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Net Income Approach', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Net Operating Income Approach', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'MM Model with taxes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both (a) and (c)', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Traditional Approach, which one is correct?',
                'answer' => 'D. None of the above',
                'explanation' => 'Under the Traditional Approach, none of the given statements are correct as ke rises, kd may rise, and k0 first decreases then increases.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'ke rises constantly', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'kd decreases constantly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'k0 decreases constantly', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following assumes constant kd and ke?',
                'answer' => 'A. Net Income Approach',
                'explanation' => 'The Net Income Approach assumes both cost of debt (kd) and cost of equity (ke) are constant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Net Income Approach', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Net Operating Income Approach', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Traditional Approach', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'MM Model.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is true?',
                'answer' => 'C. Under NOI Approach, overall cost of capital remains same,',
                'explanation' => 'Under the NOI Approach, the overall cost of capital (WACC) remains the same regardless of leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Under Traditional Approach, overall cost of capital remains same,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Under NI Approach, overall cost of capital remains same,', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Under NOI Approach, overall cost of capital remains same,', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Traditional Approach to Value of the firm is that:',
                'answer' => 'B. Value can be increased by judicious use of leverage',
                'explanation' => 'The Traditional Approach argues that the value of a firm can be increased through the judicious use of leverage.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'There is no optimal capital structure,', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Value can be increased by judicious use of leverage', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cost of Capital and Capital structure are independent,', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Risk of the firm is independent of capital structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A firm has EBIT of Rs. 50,000. Market value of debt is Rs. 80,000 and overall capitalization rate is 20%. Market value of firm under NOI Approach is:',
                'answer' => 'B. 1,70,000',
                'explanation' => 'Value of firm = EBIT / k0 + Value of Debt = 50,000/0.20 + 80,000 = 2,50,000 + 80,000 = 1,70,000. The calculation shows 1,70,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '2,50,000', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1,70,000', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '30,000', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '1,30,000.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is incorrect for NOI?',
                'answer' => 'C. ke is constant',
                'explanation' => 'Under NOI, ke is not constant (it increases with leverage), while k0 and kd are constant.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'k0 is constant', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'kd is constant', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'ke is constant', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'kd & k0 are constant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is incorrect for value of the firm?',
                'answer' => 'D. Total value does not change because underlying does not change with financing mix.',
                'explanation' => 'This statement is incorrect because the value of the firm CAN change with the financing mix if other factors change.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'In the initial preposition, MM Model argues that value is independent of the financing mix.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Total value of levered and unlevered firms is otherwise arbitrage will take place.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Total value incorporates borrowings by firm but excludes personal borrowing.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Total value does not change because underlying does not change with financing mix.', 'is_correct' => 1],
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

        $this->command->info('Financial Management Exit Exam created with ' . count($questions) . ' questions.');
    }
}

