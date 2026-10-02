<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialManagementIExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10059;
        $courseId = 2724;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'ACFN-3041', 'name' => 'Financial Management I', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Management I (ACFN-3041).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Management I',
            'description' => 'Question bank for Financial Management I (ACFN 3041, Questions 1-47), covering the scope of finance, financial markets and institutions, interest rate determinants, financial statement and ratio analysis, time value of money, risk and the CAPM, cost of capital and WACC, and capital budgeting techniques including payback period, NPV, ARR and IRR.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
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
                'question_text' => 'Finance is concerned with all of the following EXCEPT:',
                'answer' => 'D',
                'explanation' => 'Finance deals with managing the sources and uses of funds, making investment decisions, and managing assets and equity. Managing people is primarily a human-resource management function, so it falls outside the field of finance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Managing the sources and uses of funds', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Making investment decisions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managing assets and equity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managing people', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which one of the following is NOT part of the field of finance?',
                'answer' => 'D',
                'explanation' => 'Investment decisions, financial markets and institutions, and corporate finance are all major areas within the field of finance. Human resource management is a separate functional area, so it is the item that does not belong to finance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Investment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Financial markets and institutions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Corporate finance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Human resource management', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a very common responsibility of a financial manager?',
                'answer' => 'C',
                'explanation' => 'Financial managers concentrate on investment, financing and risk-management decisions. Preparing and issuing general-purpose financial statements for external users is primarily an accounting responsibility, so it is not one of the common responsibilities of a financial manager.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Making investment decisions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Making financing decisions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Gathering and reporting the financial performance of a firm to outsiders through financial statements', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Managing the firm\'s risk exposure', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A market for short-term debt securities is usually known as the:',
                'answer' => 'A',
                'explanation' => 'The money market is the market for short-term financial instruments, generally with maturities of one year or less. The capital market deals with longer-term instruments, so it is not the market for short-term debt.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Money market', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Capital market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Primary market', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Secondary market', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT an advantage of financial markets and financial institutions?',
                'answer' => 'E',
                'explanation' => 'Financial markets and institutions facilitate the transfer of funds from savers to borrowers, provide liquidity, help transfer and manage risk, and promote the efficient allocation of capital. All of the listed items are therefore genuine advantages, so none of them is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They facilitate the transfer of funds from savers to borrowers', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They provide liquidity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They help transfer and manage risk', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They promote the efficient allocation of capital', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following factors generally increases the interest rate?',
                'answer' => 'D',
                'explanation' => 'Interest rates rise with the default risk borne by the lender, with the real risk-free rate, and with expected inflation, which erodes the real return on lending. All three of these factors therefore generally increase the interest rate, so all of the above is correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A higher degree of default risk', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A higher real risk-free rate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Higher expected inflation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which financial management decision deals with the mix of debt and equity used to finance a firm?',
                'answer' => 'B',
                'explanation' => 'Capital structure decisions determine the combination of debt and equity financing that a firm employs. Investment decisions concern the use of the funds raised, and payout decisions concern how returns are distributed to owners, so neither addresses the debt-equity mix.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Investment decisions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Capital structure decisions', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Dividend decisions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Working capital decisions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is profit maximization considered an inappropriate goal for the firm?',
                'answer' => 'D',
                'explanation' => 'Profit maximization does not adequately consider the timing of returns, the risk associated with earning them, or the amount of capital invested to generate them. It also fails to account for the welfare of other claimants. Financial management therefore generally emphasises maximising shareholder wealth, which incorporates timing, risk and the value invested.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It does not consider the timing of returns', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It does not consider risk', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It does not consider the amount of resources invested', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Financial ratios are used for all of the following purposes EXCEPT:',
                'answer' => 'E',
                'explanation' => 'Financial ratios are used to evaluate a firm\'s financial condition, to compare firms with one another, to assess creditworthiness, and to analyse financial performance over time. All of the listed purposes are valid uses of ratios, so none of them is the exception.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Evaluating a firm\'s financial condition', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Comparing firms with one another', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Assessing creditworthiness', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Analysing financial performance', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'What type of analysis compares a firm with many other firms in a particular year?',
                'answer' => 'B',
                'explanation' => 'Cross-sectional analysis compares many different firms at the same point in time or for the same period, which allows industry benchmarking. Time-series analysis instead compares the same firm across different periods, so it does not involve comparison with other firms.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Time-series analysis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cross-sectional analysis', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Common-size analysis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ratio analysis', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is the most conservative measure of short-term solvency?',
                'answer' => 'B',
                'explanation' => 'The cash ratio counts only cash and cash equivalents, the most liquid assets, against current liabilities, and excludes inventory and receivables entirely. It is therefore more conservative than the quick ratio, which also includes receivables, and than the current ratio, which also includes inventory.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Current ratio', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cash ratio', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Quick ratio', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Working capital', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a more comprehensive measure of a firm\'s ability to service debt?',
                'answer' => 'C',
                'explanation' => 'The fixed charge coverage ratio measures the firm\'s ability to meet interest and all other fixed financial obligations such as lease and rental payments. It is therefore broader than the times interest earned ratio, which covers interest alone, and broader still than the interest coverage ratio alone.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Interest coverage ratio', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Times interest earned ratio', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fixed charge coverage ratio', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Current ratio', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which ratio is the most direct measure of asset-use efficiency?',
                'answer' => 'C',
                'explanation' => 'Total asset turnover is sales divided by total assets, so it measures directly how efficiently the firm uses all of its assets to generate sales. The asset turnover ratio uses only fixed assets, and the fixed asset turnover ratio uses net fixed assets, so neither is as direct a measure of overall asset-use efficiency.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Inventory turnover', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fixed asset turnover', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Total asset turnover', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Accounts receivable turnover', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'ZEMENAY Company has a net profit margin of 10 per cent, a total asset turnover of 4, and a total debt ratio of 60 per cent. What is the firm\'s return on assets?',
                'answer' => 'B',
                'explanation' => 'Return on assets is decomposed using the DuPont relationship as net profit margin multiplied by total asset turnover. Multiplying 10 per cent by 4 gives a return on assets of 40 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '40%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '25%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '60%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same ZEMENAY Company data (net profit margin 10 per cent, total asset turnover 4, total debt ratio 60 per cent), what is the firm\'s return on equity?',
                'answer' => 'A',
                'explanation' => 'A total debt ratio of 60 per cent implies an equity ratio of 40 per cent. Under the DuPont relationship, return on equity equals return on assets divided by the equity ratio, so 40 per cent divided by 40 per cent gives a return on equity of 100 per cent. The high return reflects the substantial financial leverage employed.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '100%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '40%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '66.7%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '150%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'ZEMENAY Company has credit sales of Br 2,920,000 and average accounts receivable of Br 160,000. What is the average collection period?',
                'answer' => 'C',
                'explanation' => 'The average collection period is average accounts receivable divided by credit sales, multiplied by 365. Dividing Br 160,000 by Br 2,920,000 and multiplying by 365 gives 20 days, meaning the firm takes about 20 days on average to collect its credit sales.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10 days', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '15 days', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '20 days', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '30 days', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'ZEMENAY Company has credit sales of Br 2,920,000, a cost of goods sold rate of 40 per cent, and days\' sales in inventory of 15 days. What is the average inventory?',
                'answer' => 'A',
                'explanation' => 'Cost of goods sold is Br 2,920,000 multiplied by 40 per cent, which is Br 1,168,000. Average inventory is days\' sales in inventory divided by 365, multiplied by cost of goods sold, so 15 divided by 365 multiplied by Br 1,168,000 gives approximately Br 48,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 48,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br 96,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 160,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 240,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a superior measure for evaluating management performance in maximising owners\' wealth in a particular year?',
                'answer' => 'C',
                'explanation' => 'Economic Value Added measures the difference between the return earned on invested capital and the cost of that capital, so a positive EVA indicates that value has been created after charging for the use of capital. Accounting ratios such as ROA and ROE do not deduct the cost of capital, so they cannot establish whether value was created.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Return on assets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Return on equity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Economic Value Added', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Gross profit margin', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Future value would be lowest when:',
                'answer' => 'C',
                'explanation' => 'Future value increases as either the interest rate or the number of compounding periods increases, because more interest is earned over more frequent compounding. Reducing both the compounding period and the rate therefore produces the lowest future value.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The compounding period increases and the rate decreases', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The rate increases and the compounding period decreases', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both the compounding period and the rate decrease', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Both the compounding period and the rate increase', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the value of a house that generates 20 annual payments of Br 12,000 at an interest rate of 4 per cent?',
                'answer' => 'A',
                'explanation' => 'The value is the present value of an ordinary annuity of Br 12,000 for 20 years discounted at 4 per cent. Applying the annuity present-value factor of approximately 13.5903 gives Br 163,083.90, which is the amount a buyer would pay today for the rental stream.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 163,083.90', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br 240,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 163,000.00', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 190,000.00', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same house that generates 20 annual payments of Br 12,000 at 4 per cent, what is its value today if no rent can be generated for the first five years?',
                'answer' => 'D',
                'explanation' => 'The first rent payment occurs at the end of year six, so the value of the 20 payments is first computed at the beginning of year six as Br 163,083.90 and then discounted back five years. Dividing by 1.04 raised to the fifth power gives approximately Br 134,043.09 as the value today.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 163,083.90', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 142,000.00', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 133,000.00', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 134,043.09', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'How long will it take Br 10,000 to grow to approximately Br 19,672 at 7 per cent interest?',
                'answer' => 'A',
                'explanation' => 'Future value equals present value multiplied by one plus the rate raised to the power of the number of periods. Br 10,000 compounded at 7 per cent for 10 years gives Br 19,671.51, which is approximately Br 19,672, so the required time is 10 years.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10 years', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '7 years', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '12 years', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '15 years', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A building is purchased for Br 500,000 and sold for Br 701,300 after five years. What is the approximate annual rate of return?',
                'answer' => 'C',
                'explanation' => 'The compound annual growth rate satisfies Br 500,000 multiplied by one plus r raised to the fifth power equalling Br 701,300. Raising the ratio of 1.4026 to the power of one fifth and subtracting one gives 7.00 per cent, so the annual rate of return is approximately 7 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '5%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '6%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '7%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '8%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the effective annual rate for a nominal interest rate of 8 per cent compounded quarterly?',
                'answer' => 'D',
                'explanation' => 'The effective annual rate is one plus the nominal rate divided by the number of compounding periods, all raised to the number of periods, less one. One plus 0.08 divided by 4 is 1.02, and 1.02 raised to the fourth power is 1.08243, so the effective annual rate is 8.24 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '8.00%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '8.16%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '8.32%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8.24%', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about risk is correct?',
                'answer' => 'A',
                'explanation' => 'Systematic risk arises from factors that affect the economy or the whole market as a whole, such as war, inflation, high interest rates and recession, and it cannot be eliminated by diversification. Diversification reduces only firm-specific or unsystematic risk, so the first statement is correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A risk caused by factors such as war, inflation and high interest rates is systematic risk', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Systematic risk can be eliminated by holding a diversified portfolio of securities', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Firm-specific risk is compensated by expected market returns', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Standard deviation measures only systematic risk', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Asset X has a standard deviation of 10 per cent, the market has a standard deviation of 15 per cent, the correlation between X and the market is 0.8, the risk-free rate is 8 per cent and the market return is 12 per cent. What is the required return on Asset X?',
                'answer' => 'A',
                'explanation' => 'Beta is the correlation multiplied by the ratio of the asset\'s standard deviation to that of the market, so 0.8 multiplied by 10 divided by 15 gives a beta of 0.5333. Applying the CAPM, the required return is 8 per cent plus 0.5333 multiplied by the market risk premium of 4 per cent, which gives approximately 10.13 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10.13%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '12.00%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '13.33%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8.53%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which statement about portfolio risk is NOT correct?',
                'answer' => 'B',
                'explanation' => 'Portfolio standard deviation is not a simple weighted average of the individual standard deviations of the constituent securities. It also depends on the covariance, or equivalently the correlation, between the securities, because diversification benefits arise from imperfect correlation. It is therefore incorrect to describe portfolio risk as a weighted average of individual standard deviations.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Portfolio risk depends on the weights assigned to each security', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Portfolio risk is a weighted average of individual securities\' standard deviations', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Portfolio risk is affected by the correlation between the securities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Perfectly positively correlated securities provide no diversification benefit', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Assets A, B and C earned returns of 18, 16 and 20 per cent in 2019; 11, 16 and 18 per cent in 2020; and 20, 18 and 16 per cent in 2021 respectively. Which asset is the most risky on the basis of historical returns?',
                'answer' => 'B',
                'explanation' => 'Average returns are 18 per cent for Asset A, 15 per cent for Asset B and 17 per cent for Asset C. Their standard deviations are approximately 1.63 per cent, 2.94 per cent and 0.82 per cent respectively. Asset B has by far the highest standard deviation and therefore the greatest historical total risk.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Asset A', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Asset B', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Asset C', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Assets A and C are equally risky', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same historical returns for Assets A, B and C, which asset has yielded the most benefit per unit of risk?',
                'answer' => 'C',
                'explanation' => 'Benefit per unit of risk is measured by the coefficient of variation, which is average return divided by standard deviation. The ratios are approximately 11.0 for Asset A, 5.1 for Asset B and 20.8 for Asset C. Asset C therefore offers by far the highest return relative to its historical variability, making it the most efficient of the three.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Asset A', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Asset B', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Asset C', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All three are equally efficient', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about cost of capital is NOT true?',
                'answer' => 'E',
                'explanation' => 'The cost of capital serves as the required return or hurdle rate against which investment projects are evaluated, and it is central to assessing whether a firm is creating or destroying value. It also reflects both the cost of existing funds and the marginal cost of new funds. All of these statements are valid, so none of them is incorrect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is the required return used to evaluate investment projects', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is important in evaluating whether a firm is creating value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It reflects the cost of funds already raised by the firm', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It is the marginal cost of raising additional funds', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Assuming flotation costs, which financing sources are generally arranged from least to most expensive?',
                'answer' => 'B',
                'explanation' => 'Debt is generally the least expensive source because interest is tax-deductible, followed by preferred stock, then retained earnings, and finally new common stock, which carries the highest cost because of flotation costs and the greater risk borne by common shareholders. Retained earnings fall below new common stock because no flotation cost is incurred and the alternative use is the shareholders\' own return.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Preferred stock, debt, new common stock, and retained earnings', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Debt, preferred stock, retained earnings, and new common stock', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Retained earnings, debt, preferred stock, and new common stock', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Debt, retained earnings, preferred stock, and new common stock', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the cost of preferred stock if the market price is Br 120, the annual dividend is Br 8.55, and the flotation cost is 5 per cent of the market price?',
                'answer' => 'A',
                'explanation' => 'The net proceeds from the issue are the market price of Br 120 reduced by the 5 per cent flotation cost, giving Br 114. The cost of preferred stock is the annual dividend divided by the net proceeds, so Br 8.55 divided by Br 114 gives a cost of exactly 7.5 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '7.5%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '7.125%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '8.55%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '6.4%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is the cost of common equity if the current share price is Br 50, the most recent dividend is Br 2, and the expected growth rate is 5 per cent?',
                'answer' => 'D',
                'explanation' => 'Under the dividend growth model, the next expected dividend is the most recent dividend grown one period, so Br 2 multiplied by 1.05 gives Br 2.10. The cost of equity is that dividend yield of Br 2.10 divided by Br 50, which is 4.2 per cent, plus the growth rate of 5 per cent, giving a cost of common equity of 9.2 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '4.20%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '7.00%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '9.00%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '9.20%', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about cost of capital is INCORRECT?',
                'answer' => 'B',
                'explanation' => 'Flotation costs increase the cost of raising funds by reducing the net proceeds received, but they do not increase a project\'s internal rate of return, which is determined by the project\'s own cash flows. Each of the other statements is generally correct: WACC should reflect the firm\'s existing capital structure, flotation costs raise financing costs, and a project of similar risk to existing operations may be evaluated at the firm\'s WACC.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A firm\'s WACC should reflect its target capital structure', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Flotation costs increase a project\'s internal rate of return', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Flotation costs increase the cost of the financing associated with issuing securities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A project with risk similar to the firm\'s existing operations may be evaluated at the firm\'s WACC', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A firm finances its operations with debt of 200, preferred stock of 50, common stock of 250 and retained earnings of 80. What percentage of total financing comes from retained earnings?',
                'answer' => 'C',
                'explanation' => 'Total financing is 200 plus 50 plus 250 plus 80, which is 580. Retained earnings of 80 divided by 580 multiplied by 100 gives 13.79 per cent of the total. This confirms that retained earnings constitute a relatively small part of the capital structure in this case.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '8.00%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10.34%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '13.79%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '43.10%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A firm finances its operations with debt of 200, preferred stock of 50, common stock of 250 and retained earnings of 80. The costs of debt, preferred stock, common equity and retained earnings are 8, 9, 12 and 10 per cent respectively, and the marginal tax rate is 40 per cent. What is the weighted average cost of capital?',
                'answer' => 'D',
                'explanation' => 'Total financing is 580 and the after-tax cost of debt is 8 per cent multiplied by one minus 0.40, which is 4.8 per cent. Weighting each source by its proportion of total financing gives 34.48 per cent of debt at 4.8 per cent, 8.62 per cent of preferred stock at 9 per cent, 43.10 per cent of common equity at 12 per cent, and 13.79 per cent of retained earnings at 10 per cent. The weighted sum is approximately 8.98 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '9.60%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '8.50%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '10.20%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8.98%', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which technique uses the betas of similar companies to estimate the risk of a project?',
                'answer' => 'C',
                'explanation' => 'The pure play method estimates project risk by examining publicly traded companies whose operations are similar to the project under consideration, and using their betas as an indication of the project\'s systematic risk. It is most useful when a project cannot be separated from the rest of the business to compute its own beta.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Scenario analysis', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sensitivity analysis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Pure play method', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Monte Carlo simulation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following factors affect the cost of capital but are NOT controllable by an individual firm?',
                'answer' => 'C',
                'explanation' => 'The general level of interest rates and the tax rate are determined by broad economic conditions and government policy, neither of which an individual firm can control. Business risk, operating leverage and financial leverage are within the firm\'s own control, and the cost of capital should therefore be split into controllable and uncontrollable components.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The firm\'s business risk', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The firm\'s degree of financial leverage', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The level of interest rates and tax rates', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The firm\'s dividend policy', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'What is a limitation of the market-value approach to capital structure?',
                'answer' => 'C',
                'explanation' => 'Market values change frequently in response to movements in share prices, interest rates, investor expectations and general market conditions, so the financing weights derived from market values fluctuate over time. This makes the resulting capital structure unstable and difficult to monitor or use for planning purposes.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It ignores the tax deductibility of interest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It cannot be applied to firms with publicly traded shares', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It produces an unstable capital structure that is difficult to monitor as market values constantly change', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It requires the firm to issue new shares to obtain market values', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT true about capital budgeting?',
                'answer' => 'B',
                'explanation' => 'Capital budgeting concerns long-term investment decisions, and those decisions may involve tangible assets as well as intangible assets, technology, product launches, expansions and replacements. Restricting capital budgeting to fixed tangible assets would exclude a large proportion of the long-term investment decisions firms actually make, so this statement is not true.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Capital budgeting decisions are long-term in nature', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Capital budgeting involves investments in fixed tangible assets only', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Capital budgeting decisions are based on expected cash flows', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Capital budgeting decisions have a significant effect on the firm\'s future profitability', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which phase of the capital budgeting process involves analysing the economic viability of a project?',
                'answer' => 'C',
                'explanation' => 'During the review and analysis phase, the expected cash flows, risk, net present value, internal rate of return, profitability index and other financial aspects of a project are evaluated. The earlier phase identifies and estimates the cash flows, while the later phase is concerned with the authorisation and funding decision, so viability analysis belongs to the review and analysis phase.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identification phase', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Evaluation and authorisation phase', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Review and analysis phase', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Funding phase', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Projects that serve the same purpose and compete for the same resources are called:',
                'answer' => 'B',
                'explanation' => 'Mutually exclusive projects are alternative investments that serve the same purpose and compete for the same resources, so accepting one prevents the firm from accepting another. Independent projects, by contrast, can be accepted independently of one another, while capital rationing arises when the available funds are insufficient to undertake all projects.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Independent projects', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Mutually exclusive projects', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Capital rationing projects', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Consecutive projects', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Two projects each require an initial investment of Br 2,000 at a cost of capital of 10 per cent. Project A generates Br 400, Br 500, Br 800 and Br 900 in years 1 to 4. Project B generates Br 1,000, Br 800, Br 600 and Br 200 in years 1 to 4. What are the payback periods of Projects A and B?',
                'answer' => 'A',
                'explanation' => 'For Project A, cumulative cash flow after three years is Br 400 plus Br 500 plus Br 800, which is Br 1,700, leaving Br 300 to recover from the Br 900 of year four, giving 3.33 years. For Project B, cumulative cash flow after two years is Br 1,000 plus Br 800, which is Br 1,800, leaving Br 200 to recover from the Br 600 of year three, giving 2.33 years.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3.33 years for Project A and 2.33 years for Project B', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '2.33 years for Project A and 3.33 years for Project B', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '4.00 years for both projects', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '3.33 years for both projects', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same two projects and a 10 per cent cost of capital, what are the net present values of Projects A and B?',
                'answer' => 'B',
                'explanation' => 'Discounting Project A\'s cash flows at 10 per cent gives a present value of Br 1,992.62, so the net present value is Br 1,992.62 less Br 2,000, which is about minus Br 7.38. Discounting Project B\'s cash flows gives a present value of Br 2,157.64, so its net present value is about Br 157.64. Project A therefore fails to earn the cost of capital, while Project B adds value.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Approximately Br 157.64 for Project A and minus Br 7.38 for Project B', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Approximately minus Br 7.38 for Project A and Br 157.64 for Project B', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Approximately Br 92.62 for both projects', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Approximately Br 0 for both projects', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the payback period and net present value results for the same two projects, which project would be selected under each method?',
                'answer' => 'C',
                'explanation' => 'Project B has the shorter payback period of 2.33 years compared with 3.33 years for Project A, so the payback method selects Project B. Project B also has the higher net present value of Br 157.64 compared with minus Br 7.38 for Project A, so the net present value method also selects Project B. Both methods therefore point to the same choice here.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The payback period selects Project A while the NPV method selects Project B', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The payback period selects Project B while the NPV method selects Project A', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both methods select Project B', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Both methods select Project A', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which weakness is NOT attributable to the Accounting Rate of Return?',
                'answer' => 'C',
                'explanation' => 'The Accounting Rate of Return is based on accounting profit rather than cash flows, ignores the time value of money, and relies on arbitrary accounting conventions, so those are genuine weaknesses. However, management can set an objective target rate of return against which projects are judged, so the absence of an objective decision criterion is not an inherent weakness of the method.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It uses accounting profit instead of cash flows', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It ignores the time value of money', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It has no objective decision criteria', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It relies on arbitrary accounting conventions such as depreciation methods', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A project requires an initial investment of Br 43,553 and generates Br 10,000 annually for six years. What is its approximate internal rate of return?',
                'answer' => 'A',
                'explanation' => 'The required present-value annuity factor is the investment divided by the annual cash flow, so Br 43,553 divided by Br 10,000 gives 4.3553. The present-value annuity factor for six years at 10 per cent is also 4.3553, which means the discount rate that equates the investment to the cash inflows is 10 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10%', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '15%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '20%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '25%', 'is_correct' => 0],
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

        $this->command->info('Financial Management I seeded successfully with '.($order - 1).' questions.');
    }
}

