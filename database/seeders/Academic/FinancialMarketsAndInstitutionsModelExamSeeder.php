<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialMarketsAndInstitutionsModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10061;
        $courseId = 2726;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'FMI-201', 'name' => 'Financial Markets and Institutions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Markets and Institutions (FMI-201).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Markets and Institutions Model Exit Examination',
            'description' => 'Question bank for Financial Markets and Institutions (Questions 1-50), covering the role of financial markets, financial intermediation and institutions, the foreign exchange market, the term structure of interest rates, futures and options markets, financial regulation and supervisory institutions, banking and monetary policy, Islamic finance, and dividend policy theories.',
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

        $questions = [
            [
                'question_text' => 'Financial market activities affect:',
                'answer' => 'D',
                'explanation' => 'Financial markets affect personal wealth through changes in asset prices and investment returns. They influence household consumption and business investment decisions. Because consumption and investment affect aggregate economic activity, financial markets can also influence the position of the economy in the business cycle, so each of these statements is correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Personal wealth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Spending decisions by individuals and business firms', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The economy\'s position in the business cycle', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following transactions is an example of financial intermediation?',
                'answer' => 'D',
                'explanation' => 'Financial intermediation occurs when a financial institution stands between savers and borrowers. A commercial bank collects deposits from savers and channels those funds to borrowers. The other transactions involve direct financing between the parties, with no intermediary.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An investor purchases newly issued shares directly from a corporation.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'An entrepreneur borrows money directly from a family member.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A professor purchases shares directly from another investor.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A commercial bank accepts deposits from households and uses the funds to provide loans to businesses.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Hedgers are primarily interested in:',
                'answer' => 'D',
                'explanation' => 'Hedgers use instruments such as futures and options to reduce the uncertainty associated with unfavourable movements in prices, interest rates, exchange rates, or commodity prices. Speculators, by contrast, bet on the direction of anticipated price movements.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Betting on anticipated changes in prices', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reducing the spread between bid and ask prices on bonds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Increasing market liquidity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reducing their exposure to the risk of price fluctuations', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Suppose the exchange rate between the South Sudan Pound (SSP) and Ethiopian Birr (ETB) is 2.4 SSP per ETB, while the exchange rate between the Danish Krone (DKK) and Ethiopian Birr is 0.13 DKK per ETB. What is the exchange rate between SSP and DKK?',
                'answer' => 'A',
                'explanation' => 'The birr can be used as a bridge between the two currencies. Since one birr buys 2.4 pounds and one birr buys 0.13 kroner, one kroner buys the equivalent of 2.4 divided by 0.13 pounds, which is 18.46 SSP. The exchange rate is therefore approximately 18.46 SSP per DKK.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18.46 SSP per DKK', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '0.312 DKK per SSP', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '0.054 SSP per DKK', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '6 DKK per SSP', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The current one-year interest rate is 8%. Investors expect the one-year interest rate one year from now to be 12%. According to the pure expectations theory, what should the approximate two-year interest rate be?',
                'answer' => 'C',
                'explanation' => 'Under the pure expectations theory, the long-term interest rate approximately equals the average of the current and expected future short-term interest rates. Taking the average of 8 per cent and 12 per cent gives 10 per cent, so the expected two-year interest rate is approximately 10 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '8%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '9%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '10%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '12%', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '14%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to the liquidity premium theory of the term structure:',
                'answer' => 'D',
                'explanation' => 'The liquidity premium theory combines expectations about future short-term interest rates with a positive premium demanded for holding longer-term securities, so the long-term rate equals the average of expected future short-term rates plus that premium. It also explains why the yield curve can still slope downward, because a sufficiently large expected decline in future short-term rates can outweigh the positive premium. All of these statements are correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The interest rate on long-term bonds equals an average of expected future short-term interest rates plus a liquidity premium.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Investors may prefer one maturity over another, yet interest rates on different maturities can move together over time.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Even with a positive liquidity premium, a sufficiently large expected decline in future short-term interest rates can produce a downward-sloping yield curve.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Only A and B', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The size of the initial margin payable on a futures contract is mostly related to:',
                'answer' => 'C',
                'explanation' => 'Higher price volatility creates greater potential losses and therefore greater exposure to default risk. Futures exchanges generally require larger initial margins for more volatile underlying assets, because the contract carries a greater risk of a large adverse price movement.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The past financial record of the buyer', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The number of contracts entered into by the buyer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The volatility of the price of the underlying asset', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The length of the contract', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which three of the following are characteristics of corporate bonds?',
                'answer' => 'B',
                'explanation' => 'Corporate bonds are debt securities issued by corporations and are generally long-term instruments. Many corporate bonds are traded in over-the-counter markets rather than on an organised exchange. They are not time deposits, so items a, c, and e describe them correctly.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'a, c, and d', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'a, c, and e', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'b, c, and d', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'b, d, and e', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'You pay a premium of Br25 per share for a call option on 500 shares of HW Share Company. The exercise price is Br200 per share. At expiration, HW\'s share price is Br170. What is your total net profit or loss?',
                'answer' => 'B',
                'explanation' => 'A call option is valuable at expiration only when the market price exceeds the exercise price. Since Br170 is below the Br200 exercise price, the option expires worthless. The loss therefore equals the total premium paid, which is Br25 multiplied by 500 shares, giving a net loss of Br12,500.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br12,500 net profit', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br12,500 net loss', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br15,000 net profit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br2,500 net profit', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Br2,500 net loss', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'You purchase a put option on 500 shares of HW Share Company by paying a premium of Br25 per share. The exercise price is Br200 per share, and the share price at expiration is Br170. What is your total net profit?',
                'answer' => 'A',
                'explanation' => 'The intrinsic value per share is the exercise price less the market price, which is Br200 minus Br170, or Br30. The gross profit is therefore Br30 multiplied by 500 shares, giving Br15,000. Deducting the total premium of Br25 multiplied by 500 shares, or Br12,500, leaves a net profit of Br2,500.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br2,500', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br12,500', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br15,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br27,500', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Br30,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'All of the following are arguments against excessive regulation of the financial system EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Protecting financial firms and promoting financial stability is an argument in favour of regulation rather than against it. Excessive regulation, by contrast, tends to increase compliance costs, discourage innovation, and potentially reduce efficiency, so those three items are the genuine arguments against it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Protecting financial firms and promoting financial stability', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increasing compliance costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Discouraging innovation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Potentially reducing efficiency', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A certificate of deposit (CD) has a face value of Br100,000 and will mature in 73 days. If the annual market interest rate is 10% and a 365-day year is used, what is its approximate present value?',
                'answer' => 'B',
                'explanation' => 'The present value is the face value divided by one plus the annual interest rate multiplied by the fraction of the year remaining. Substituting the figures gives 100,000 divided by one plus 0.10 times 73/365, which is 100,000 divided by 1.02, giving approximately Br98,039. This rounds to about Br98,040, and the closest option offered is Br98,050.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br97,950', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br98,050', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br99,270', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br103,000', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Br110,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Everything else constant, an appreciation of the Ethiopian Birr relative to the Canadian Dollar means that:',
                'answer' => 'D',
                'explanation' => 'When the birr appreciates, it gains purchasing power relative to the Canadian dollar, so Ethiopians need fewer birr to purchase Canadian goods and services and vacationing in Canada becomes less expensive. At the same time, the Canadian dollar depreciates relative to the birr, since the same dollar buys fewer birr. Both statements are therefore correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Vacationing in Canada becomes more expensive for an Ethiopian.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Vacationing in Canada becomes less expensive for an Ethiopian.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The Canadian Dollar depreciates relative to the Birr.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both B and C', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Both A and C', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Consider the following statements: I. Bondholders have a claim on corporate assets that has priority over the claims of preferred stockholders. II. Puttable preferred stock allows the holder, under specified conditions, to require the issuer to repurchase the shares.',
                'answer' => 'C',
                'explanation' => 'Bondholders are creditors, and creditors generally have priority over shareholders, including preferred stockholders, in their claims against corporate assets. Puttable preferred stock gives its holder the contractual right to sell the shares back to the issuer under specified conditions, so both statements are true.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'I is true, II is false', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'I is false, II is true', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Both are true', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Both are false', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following option writers is potentially obligated to sell the underlying asset at a predetermined price?',
                'answer' => 'A',
                'explanation' => 'A call writer, also called the seller of the call, has the obligation to sell the underlying asset at the exercise price if the call holder exercises the option. A put writer, by contrast, may instead be required to purchase the underlying asset.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A call writer', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A put buyer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A call buyer', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A put writer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a goal of financial regulation?',
                'answer' => 'D',
                'explanation' => 'Financial regulation seeks to improve market transparency, protect investors, maintain market integrity, and reduce systemic risk, so providing information and transparency to investors is a genuine regulatory goal. It cannot guarantee that investors will never experience losses, nor is making every company more efficient an objective of financial regulation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Facilitating financial-system development', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ensuring that investors never suffer losses', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Making every company more efficient', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Providing information and transparency to investors', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The Ethiopia Commodity Exchange (ECX) primarily facilitates:',
                'answer' => 'A',
                'explanation' => 'The ECX is a commodity exchange that facilitates organised trading of commodities. The question refers specifically to its role in facilitating spot commodity transactions rather than stock, bond, or foreign-exchange trading.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Spot commodity transactions', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Long-term government bond transactions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Equity transactions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Foreign-exchange transactions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a function of the National Bank of Ethiopia?',
                'answer' => 'E',
                'explanation' => 'The National Bank of Ethiopia performs central banking functions, including acting as banker, fiscal agent, and financial adviser to the government, acting as the issuer of the national currency and manager of the payment and clearing system, and administering the deposit protection framework. It does not operate as a commercial bank accepting deposits of every type, and it does not insure commercial banks against income losses. Items A, B, and C are therefore the correct functions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Acting as banker, fiscal agent, and financial adviser to the government', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Acting as the issuer of the national currency and as the manager of the payment and clearing system', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Establishing and managing the deposit insurance framework', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Insuring commercial banks against income losses', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'A, B, and C only', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'When Tigat Corporation sells newly issued shares to Tangut in the primary market, who receives the proceeds from the sale?',
                'answer' => 'B',
                'explanation' => 'In the primary market, securities are issued and sold for the first time. The issuing corporation therefore receives the funds raised from the sale, after applicable underwriting and issuance expenses, and it also bears the market risk of the newly issued shares.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Tangut receives the proceeds.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Tigat Corporation receives the proceeds, less applicable issuance costs and commissions.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The stock exchange receives all the proceeds.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'No party receives the proceeds.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to the segmented markets theory of the term structure:',
                'answer' => 'B',
                'explanation' => 'The segmented markets theory assumes that securities of different maturities form distinct markets. Investors have preferred maturity ranges because of their investment objectives, risk preferences, and liability structures, so their choice among maturities depends on their particular needs and preferences.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Long-term interest rates depend entirely on expected future short-term interest rates.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Investors\' choices among maturities depend on their particular needs and preferences.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Interest rates on all maturities must move together over time.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which institution is responsible for regulating commodity exchanges in Ethiopia?',
                'answer' => 'B',
                'explanation' => 'Under the Ethiopian commodity-exchange regulatory framework, the National Bank of Ethiopia is the authority responsible for regulating and supervising commodity exchanges. The Accounting and Auditing Board of Ethiopia, the Federal Office of the Auditor General, and the Ethiopian Securities Exchange have no such mandate, so the National Bank of Ethiopia is the correct choice.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accounting and Auditing Board of Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'National Bank of Ethiopia', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Federal Office of the Auditor General', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ethiopian Securities Exchange', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Why is a margin deposit required in futures contracts?',
                'answer' => 'B',
                'explanation' => 'Margin acts as financial security against losses arising from adverse price movements. It helps ensure that traders can meet their contractual obligations and therefore reduces the risk of default on the contracts. It does not guarantee profits or make the contracts more profitable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'To allow traders to earn guaranteed high profits', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'To reduce the risk of default on contracts', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'To make futures contracts more profitable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To allow people with limited income to participate', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Suppose the pound sterling appreciates by 6.4% relative to the Ethiopian Birr. What is the approximate percentage depreciation of the Ethiopian Birr?',
                'answer' => 'C',
                'explanation' => 'The percentage change in the reciprocal of an exchange rate is not the negative of the original percentage change. If the pound rises by 6.4 per cent against the birr, one pound now buys 1.064 times as many birr as before, so one birr buys only 1 divided by 1.064, which is 0.9398, of the pound it previously bought. The birr has therefore depreciated by 1 minus 0.9398, which is approximately 6.02 per cent.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '6.40%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '6.82%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '6.02%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '5.48%', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '7.50%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which type of financial regulation is primarily used to support monetary control?',
                'answer' => 'A',
                'explanation' => 'Reserve requirements determine the proportion of deposits that banks must maintain as reserves. Changes in reserve requirements can influence banks\' lending capacity and therefore affect the money supply and monetary conditions, which makes reserve requirements the principal instrument supporting monetary control.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reserve requirements', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Restrictions on entry', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Limits on competition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Restrictions on assets and activities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which situation would a person generally prefer to be a lender?',
                'answer' => 'D',
                'explanation' => 'A lender generally prefers a higher real return. Using the approximate Fisher relationship, the real rate is approximately the nominal rate minus expected inflation. Option A yields about 3 per cent, option C about minus 4 per cent, and option B offers a real return of 5 per cent, whereas option D offers a real return of 8 per cent, which is the highest and therefore the most attractive situation for a lender.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nominal interest rate = 15%, expected inflation = 12%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Real interest rate = 5%, expected inflation = 7%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Nominal interest rate = 10%, expected inflation = 14%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Real interest rate = 8%, expected inflation = 6%', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The money market is the market in which:',
                'answer' => 'C',
                'explanation' => 'The money market deals with short-term financial instruments, generally with maturities of one year or less. Examples include Treasury bills, commercial paper, certificates of deposit, and repurchase agreements, whereas the capital market deals with long-term debt and equity instruments.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'New long-term securities are traded', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Previously issued long-term securities are traded', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Short-term debt instruments are traded', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Long-term debt and equity instruments are traded', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Financial institutions that provide loans to businesses but generally do not accept deposits are:',
                'answer' => 'B',
                'explanation' => 'Finance companies specialise in providing credit to businesses and consumers but generally do not obtain their funds through traditional customer deposits like commercial banks. Brokers and dealers do not extend loans, and credit unions accept deposits from their members.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contractual savings institutions', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Finance companies', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Brokers', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Credit unions', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a contractual savings institution?',
                'answer' => 'D',
                'explanation' => 'Contractual savings institutions collect funds through contractual arrangements and then invest those funds. Insurance companies are the classic example, because policyholders make contractual premium payments in exchange for future insurance benefits, and the premiums collected are invested in financial assets.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Savings bank', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Investment bank', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Microfinance institution', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fire and casualty insurance company', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Financial instruments are ______ for the person who buys them, but ______ for the person or firm that issues them.',
                'answer' => 'C',
                'explanation' => 'From the investor\'s perspective, a financial instrument is an asset, because it represents a claim that may generate future economic benefits. From the issuer\'s perspective, the very same claim represents a liability or financial obligation that must be settled in the future.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Liabilities; assets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Negotiable; non-negotiable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Assets; liabilities', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Non-negotiable; negotiable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is most likely to be a Surplus Budget Unit (SBU)?',
                'answer' => 'A',
                'explanation' => 'A surplus budget unit has funds available beyond its current spending needs and can therefore supply funds to the financial system. Selling financial assets such as shares in other companies is a way for a unit with available financial resources to mobilise funds. Firms and individuals that borrow are generally deficit budget units, and a unit whose expenditures consistently exceed its income is a deficit unit as well.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A firm that sells its investment in shares of other companies', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A corporation that borrows money to finance new operations', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'An individual who borrows money from a bank', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A firm whose expenditures consistently exceed its income', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Because life insurance companies generally have long-term obligations to policyholders, which of the following investments would they typically favor?',
                'answer' => 'C',
                'explanation' => 'Life insurance companies generally have long-term liabilities, and long-term investments such as corporate bonds help match the maturity and cash-flow characteristics of those obligations. Treasury bills, commercial paper, and overnight deposits are very short-term assets that would create a serious maturity mismatch.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Treasury bills with very short maturities', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Commercial paper', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Long-term corporate bonds', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Overnight bank deposits', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When asymmetric information makes it difficult for lenders to distinguish good borrowers from high-risk borrowers before granting a loan, the problem is known as:',
                'answer' => 'A',
                'explanation' => 'Adverse selection occurs before a financial transaction, when lenders have insufficient information to distinguish between high-risk and low-risk borrowers. Moral hazard occurs after financing, when the borrower\'s behaviour may change because the financing has already been obtained.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Adverse selection', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Moral hazard', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Social goods', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Hyperinflation', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A checking deposit in a commercial bank is:',
                'answer' => 'C',
                'explanation' => 'A checking deposit represents an amount that the bank owes to its depositor, so it appears as a liability on the bank\'s balance sheet. For the depositor, the same balance is an asset, since the depositor has a claim on the bank.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An asset of the bank', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Part of the bank\'s net worth', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A liability of the bank', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Bank capital', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a function of the financial system?',
                'answer' => 'B',
                'explanation' => 'Financial systems mobilise savings, facilitate payments, transfer risk, provide credit, allocate capital, and support economic policy. Reducing firms\' borrowing capacity is not among those functions, so it is the exception.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Providing convenient methods of payment', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reducing the borrowing capacity of firms', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Helping transfer risks to other parties', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Helping governments influence macroeconomic variables', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a characteristic of financial assets?',
                'answer' => 'C',
                'explanation' => 'Financial assets generally have no physical form, and their values depend on expected cash flows, risk, liquidity, and other financial characteristics rather than on physical condition. They do not depreciate through physical use, but they can be substituted for other financial assets with similar risk, return, and liquidity characteristics.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Their physical condition determines most of their market value.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They depreciate through physical use.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They can be substituted for other financial assets depending on their risk, return, and liquidity characteristics.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a characteristic or function of financial institutions?',
                'answer' => 'C',
                'explanation' => 'Financial institutions act as intermediaries that pool savings, trade claims denominated in different currencies, and reduce information costs associated with screening and monitoring borrowers. Financial markets, rather than financial institutions, are the organised places where financial assets are traded between buyers and sellers, so item C is the exception.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They pool savings from many small surplus spending units into larger investments.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They may buy and sell financial claims denominated in different currencies.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They are markets where financial assets are traded between buyers and sellers.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'They reduce information costs associated with screening and monitoring borrowers.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A bond investor faces refinancing risk when the investor\'s desired holding period is:',
                'answer' => 'C',
                'explanation' => 'If the investor wishes to hold the investment longer than the bond\'s maturity, the bond proceeds must be reinvested after maturity. The investor then faces the risk that interest rates at the time of reinvestment will be lower, which is the classic case of refinancing or reinvestment risk.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shorter than the bond\'s maturity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Equal to the bond\'s maturity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Longer than the bond\'s maturity', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Exactly one year regardless of the bond\'s maturity', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Financial intermediaries that buy and sell securities for their own accounts and quote prices at which they are willing to trade are called:',
                'answer' => 'D',
                'explanation' => 'Dealers trade securities for their own accounts and stand ready to buy or sell at quoted prices, thereby earning a spread between the bid and the ask. Brokers primarily facilitate transactions between buyers and sellers without necessarily taking positions for their own accounts.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Hedgers', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Finance companies', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Brokers', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dealers', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An investor is considering a tax-exempt security that offers a yield of 5.6%. If the investor is in the 30% tax bracket, what taxable yield would provide the same after-tax return?',
                'answer' => 'C',
                'explanation' => 'The taxable-equivalent yield is the tax-free yield divided by one minus the tax rate. Dividing 5.6 per cent by one minus 0.30, which is 0.70, gives exactly 8 per cent, so a taxable security must yield 8 per cent to provide the same after-tax return.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '5.0%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '18.7%', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '8.0%', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '1.7%', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => '10.0%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a principal objective of a capital-markets regulatory authority?',
                'answer' => 'B',
                'explanation' => 'Capital-markets regulators generally focus on investor protection, market integrity, the reduction of systemic risk, and the development of capital markets. Providing credit-rating services directly to investors is a commercial activity of rating agencies rather than a regulatory objective, so it is the exception.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Protecting investors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Providing credit-rating services directly to investors', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Reducing systemic risk and promoting market integrity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Promoting the development of the capital market', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following securities will most likely offer a higher interest rate or yield than otherwise similar securities?',
                'answer' => 'C',
                'explanation' => 'Callable bonds give the issuer the right to redeem the bonds before maturity. This creates call risk for investors, because the bonds may be called when interest rates fall, and investors generally require compensation for accepting that additional risk in the form of a higher yield.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Commercial paper', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Non-callable bonds', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Callable bonds', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Convertible bonds', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT prohibited in Islamic banking and finance?',
                'answer' => 'C',
                'explanation' => 'Islamic finance prohibits riba or interest, maysir or gambling, and excessive uncertainty such as gharar. Legitimate commercial and investment risk is permitted, and risk sharing between capital providers and entrepreneurs is in fact an important feature of Islamic finance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Gambling and games of chance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Earning interest on loans', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Legitimate risk-taking in business and investment', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Making money purely from money lending at interest', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following could contribute to an appreciation of a country\'s currency, all else equal?',
                'answer' => 'C',
                'explanation' => 'Higher domestic interest rates may attract foreign investment, because investors seek higher returns, and the resulting increase in demand for domestic financial assets raises demand for the domestic currency. Higher domestic inflation and a larger trade deficit tend instead to create depreciation pressures.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An increase in domestic inflation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A larger trade deficit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'An increase in domestic interest rates', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements is FALSE?',
                'answer' => 'C',
                'explanation' => 'Off-balance-sheet activities expose banks to credit, market, liquidity, operational, and other risks, so claiming that they involve no risks is false. The remaining statements are consistent with basic banking concepts, since the equity multiplier falls as bank capital rises, monetary policy is implemented through the central bank, and bank reserves include vault cash and deposits held at the central bank.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'As a bank\'s capital increases, its equity multiplier generally falls.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Governments implement monetary policy through their central banks.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Off-balance-sheet activities of banks do not involve risks.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Bank reserves include funds held as vault cash or deposits at the central bank.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The Bank of Abyssinia, established in Ethiopia in 1905, was established under an agreement involving which institution?',
                'answer' => 'B',
                'explanation' => 'The Bank of Abyssinia was established in 1905 under an agreement between the Ethiopian government and the British-owned National Bank of Egypt, and it was inaugurated by Emperor Menelik II on 16 February 1906. It was an important early institution in the development of modern banking in Ethiopia and operated under a fifty-year concession.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'National Bank of Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'National Bank of Egypt', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Bank of America', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bank of France', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Commercial Bank of Ethiopia', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is primarily a corporate or trade-banking service rather than a typical retail-banking service?',
                'answer' => 'A',
                'explanation' => 'Retail banking primarily serves individual customers through services such as mobile banking, debit cards, credit cards, and ATM services. Letters of credit are commonly used in commercial and international trade transactions, so they belong to corporate and trade banking rather than retail banking.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Issuing a letter of credit', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Mobile banking', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Debit cards', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Personal credit cards', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'ATM services', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under a Salam contract in Islamic finance, the goods are:',
                'answer' => 'C',
                'explanation' => 'In a Salam contract the buyer pays the purchase price in advance while the seller agrees to deliver specified goods at a future date. The quantity, quality, specifications, and delivery date must all be agreed upon, and the seller bears the production risk during that period.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Delivered before payment is made', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Taxed before delivery', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Purchased through advance payment for delivery at a specified future date', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Delivered first and paid for later', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A type of Islamic partnership in which one party provides capital while another provides expertise and management is called:',
                'answer' => 'D',
                'explanation' => 'In Mudaraba, one party provides the capital while another provides entrepreneurial skill and management, and profits are shared according to an agreed ratio. Financial losses are generally borne by the capital provider unless they result from negligence or misconduct by the manager. In Musharaka, by contrast, both partners contribute capital.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Murabaha', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ijara', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Musharaka', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mudaraba', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The conventional financial system focuses primarily on the:',
                'answer' => 'D',
                'explanation' => 'Conventional finance generally evaluates transactions on financial return, risk, cost, liquidity, and economic considerations. Islamic finance adds Shariah-based requirements concerning permissible transactions and ethical principles, whereas the conventional system is not primarily concerned with religious or moral criteria alone.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ethical and moral aspects of transactions only', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Religious aspects of financial transactions', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Socio-religious guidelines governing transactions', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Economic and financial aspects of transactions', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following best describes a sukuk in Islamic finance?',
                'answer' => 'B',
                'explanation' => 'Sukuk are Shariah-compliant investment certificates structured around ownership or beneficial interests in underlying assets, projects, or ventures. Unlike conventional bonds, they are not simply interest-bearing debt instruments, which is what distinguishes them from conventional financing structures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'An interest-bearing conventional loan', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A Shariah-compliant investment certificate representing an ownership or beneficial interest in an underlying asset, project, or venture', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A conventional bank cheque', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A guaranteed interest-bearing deposit', 'is_correct' => 0],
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

        $this->command->info('Financial Markets and Institutions Model Exit Examination seeded successfully with '.($order - 1).' questions.');
    }
}

