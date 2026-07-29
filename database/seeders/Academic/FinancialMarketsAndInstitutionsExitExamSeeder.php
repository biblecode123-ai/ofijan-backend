<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialMarketsAndInstitutionsExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10018;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $accountingDeptId = DB::table('departments')->where('name', 'Accounting')->value('id');

        if (!$accountingDeptId) {
            $this->command->error('Accounting department not found!');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 31, 'code' => 'ACCT-306', 'name' => 'Financial Markets and Institutions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 31, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial Markets and Institutions (ACCT-306).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial Markets and Institutions Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $accountingDeptId,
            'course_id' => 31,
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
                'question_text' => 'Every financial market has the following characteristic:',
                'answer' => 'D. It channels funds from lenders-savers to borrowers spenders.',
                'explanation' => 'Financial markets channel funds from those with surplus funds (lenders-savers) to those with a shortage of funds (borrowers-spenders).',
                'options' => [
                    ['option_label' => 'a', 'text' => 'It determines the level of interest rates.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'It allows common stock to be traded.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'It allows loans to be made.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'It channels funds from lenders-savers to borrowers spenders.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Financial markets have the basic function of',
                'answer' => 'A. bringing together people with funds to lend and people who want to borrow funds.',
                'explanation' => 'The basic function of financial markets is to bring together lenders and borrowers.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'bringing together people with funds to lend and people who want to borrow funds.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'assuring that the swings in the business cycle are less pronounced. assuring that governments need never resort to printing money.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'both (A) and (B) of the above.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'both (B) and (C) of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following can be described as involving direct finance?',
                'answer' => 'D. None of the above.',
                'explanation' => 'None of the given options describe direct finance, which occurs when borrowers sell securities directly to lenders.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A corporation\'s stock is traded in an over-the-counter market.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'People buy shares in a mutual fund.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A pension fund manager buys commercial paper in the secondary market.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following can be described as involving direct finance?',
                'answer' => 'D. Both (B) and (C) of the above.',
                'explanation' => 'Both a corporation buying commercial paper and a pension fund manager buying commercial paper from the issuing corporation involve direct finance.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A corporation\'s stock is traded in an over-the-counter market.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A corporation buys commercial paper issued by another corporation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A pension fund manager buys commercial paper from the issuing corporation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Both (B) and (C) of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following can be described as involving indirect finance?',
                'answer' => 'D. All of the above.',
                'explanation' => 'Indirect finance involves a financial intermediary. A corporation taking loans from a bank, people buying mutual fund shares, and a corporation buying commercial paper in a secondary market all involve intermediaries.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A corporation takes out loans from a bank.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'People buy shares in a mutual fund.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A corporation buys commercial paper in a secondary market.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following can be described as involving indirect finance?',
                'answer' => 'A. A bank buys a U.S. Treasury bill from one of its depositors.',
                'explanation' => 'A bank buying a Treasury bill from a depositor involves indirect finance as the bank acts as an intermediary.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A bank buys a U.S. Treasury bill from one of its depositors.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'A corporation buys commercial paper issued by another corporation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A pension fund manager buys commercial paper in the primary market.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Both (B) and (C) of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial markets improve economic welfare because',
                'answer' => 'D. they do (A) and (B) of the above.',
                'explanation' => 'Financial markets improve economic welfare by allowing funds to move to those with productive investment opportunities and allowing consumers to time their purchases better.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'they allow funds to move from those without productive investment opportunities to those who have such opportunities.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'they allow consumers to time their purchases better.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'they weed out inefficient firms.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'they do (A) and (B) of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following are securities?',
                'answer' => 'D. All of the above',
                'explanation' => 'Certificates of deposit, shares of common stock, and Treasury bills are all types of securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A certificate of deposit', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A share of Texaco common stock', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A Treasury bill', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following statements about the characteristics of debt and equity are true?',
                'answer' => 'D. All of the above',
                'explanation' => 'Debt and equity can both be long-term instruments, both involve a claim on the issuer\'s income, and both enable a corporation to raise funds.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'They can both be long-term financial instruments.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'They both involve a claim on the issuer\'s income.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'They both enable a corporation to raise funds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following are long-term financial instruments?',
                'answer' => 'C. A U.S. Treasury bond',
                'explanation' => 'A U.S. Treasury bond is a long-term financial instrument with a maturity of more than 10 years.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A negotiable certificate of deposit', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A banker\'s acceptance', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A U.S. Treasury bond', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'A U.S. Treasury bill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are short-term financial instruments?',
                'answer' => 'D. Both (A) and (B) of the above',
                'explanation' => 'Negotiable certificates of deposit and banker\'s acceptances are both short-term money market instruments.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A negotiable certificate of deposit', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A banker\'s acceptance', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A U.S. Treasury bond', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Both (A) and (B) of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following are short-term financial instruments?',
                'answer' => 'A. A banker\'s acceptance',
                'explanation' => 'A banker\'s acceptance is a short-term money market instrument.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A banker\'s acceptance', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'A share of Walt Disney Corporation stock', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A Treasury note with a maturity of 4 years', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are primary markets?',
                'answer' => 'D. None of the above',
                'explanation' => 'The NYSE, U.S. government bond market, and OTC stock market are secondary markets, not primary markets.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'The New York Stock Exchange', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'The U.S. government bond market', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'The over-the-counter stock market', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following are secondary markets?',
                'answer' => 'D. All of the above',
                'explanation' => 'The NYSE, U.S. government bond market, and OTC stock markets are all secondary markets where existing securities are traded.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'The New York Stock Exchange', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'The U.S. government bond market', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'The over-the-counter stock markets', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A corporation acquires new funds only when its securities are sold',
                'answer' => 'B. in the primary market by an investment bank.',
                'explanation' => 'A corporation acquires new funds only through primary market sales, typically arranged by an investment bank.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'in the secondary market by an investment bank.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'in the primary market by an investment bank.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'in the secondary market by a stock exchange broker.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'in the secondary market by a commercial bank.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Intermediaries who are agents of investors and match buyers with sellers of securities are called',
                'answer' => 'D. dealers.',
                'explanation' => 'Dealers are intermediaries who match buyers with sellers of securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'investment bankers.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'traders', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'brokers', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'dealers.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Intermediaries who link buyers and sellers by buying and selling securities at stated prices are called',
                'answer' => 'D. dealers',
                'explanation' => 'Dealers link buyers and sellers by buying and selling securities at stated prices (making markets).',
                'options' => [
                    ['option_label' => 'a', 'text' => 'investment bankers.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'traders', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'brokers', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'dealers', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An important financial institution that assists in the initial sale of securities in the primary market is the',
                'answer' => 'A. investment bank',
                'explanation' => 'Investment banks assist in the initial sale of securities in the primary market through underwriting.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'investment bank', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'commercial bank.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'stock exchange.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'brokerage house', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements about financial markets and securities are true?',
                'answer' => 'D. Money market securities are usually more widely traded than longer-term securities and so tend to be more liquid.',
                'explanation' => 'Money market securities are more widely traded and more liquid than longer-term securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Most common stocks are traded over-the-counter, although the largest corporations have their shares traded at organized stock exchanges.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A corporation acquires new funds only when its securities are sold in the primary market.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Capital market securities are usually more widely traded than longer-term securities.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Money market securities are usually more widely traded than longer-term securities and so tend to be more liquid.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The lending ability of commercial bank increases when',
                'answer' => 'D. None of the above',
                'explanation' => 'The lending ability of commercial banks increases when reserve ratios decrease or RBI provides credit or buys government securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Reserve ratio is increased', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'RBI credit is reduced', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'RBI sells government securities', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'RBI issues currency notes under',
                'answer' => 'A. Minimum reserve system',
                'explanation' => 'The RBI issues currency notes under the Minimum Reserve System.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Minimum reserve system', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'Proportional reserve system', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Maximum issue system', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following markets is sometimes organized as an over-the-counter market?',
                'answer' => 'D. all of the above',
                'explanation' => 'Stock markets, bond markets, and foreign exchange markets can all be organized as over-the-counter markets.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'The stock markets', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'The bond markets', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'The foreign exchange markets', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'all of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following instruments is not traded in a money market?',
                'answer' => 'D. None of the above',
                'explanation' => 'Banker\'s acceptances, U.S. Treasury Bills, and Eurodollars are all money market instruments.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Banker\'s acceptances', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'U.S. Treasury Bills', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Eurodollars', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following instruments is not traded in a money market?',
                'answer' => 'D. Residential mortgages',
                'explanation' => 'Residential mortgages are not traded in the money market; they are capital market instruments.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Banker\'s acceptances', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'U.S. Treasury Bills', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Eurodollars', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Residential mortgages', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following instruments are traded in a capital market?',
                'answer' => 'A. U.S. government agency securities',
                'explanation' => 'U.S. government agency securities are traded in the capital market as they are long-term instruments.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'U.S. government agency securities', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'Negotiable bank CDs', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Repurchase agreements', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Eurodollars', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following instruments are traded in a capital market?',
                'answer' => 'A. Corporate bonds',
                'explanation' => 'Corporate bonds are capital market instruments as they have long-term maturities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Corporate bonds', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'U.S. Treasury bills', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Banker\'s acceptances', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Repurchase agreements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bonds that are sold in a foreign country and are denominated in that country\'s currency are known as',
                'answer' => 'A. Foreign bonds.',
                'explanation' => 'Foreign bonds are sold in a foreign country and denominated in that country\'s currency.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Foreign bonds.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'Eurobonds.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Eurocurrencies.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Eurodollars.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bonds that are sold in a foreign country and are denominated in a currency other than that of the country in which they are sold are known as',
                'answer' => 'B. Eurobonds.',
                'explanation' => 'Eurobonds are sold in a foreign country but denominated in a currency other than that country\'s currency.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'foreign bonds.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'Eurobonds.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'Euro-currencies.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Eurodollars.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial intermediaries',
                'answer' => 'D. do all of the above.',
                'explanation' => 'Financial intermediaries exist due to information and transaction costs, improve the lot of small savers, and are involved in indirect finance.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'exist because there are substantial information and transaction costs in the economy.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'improve the lot of the small saver.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'are involved in the process of indirect finance.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'do all of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The main sources of financing for businesses, in order of importance, are',
                'answer' => 'A. financial intermediaries, issuing bonds, issuing stocks.',
                'explanation' => 'Financial intermediaries are the most important source, followed by bonds, then stocks.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'financial intermediaries, issuing bonds, issuing stocks.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'issuing bonds, issuing stocks, financial intermediaries.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'issuing stocks, issuing bonds, financial intermediaries.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'issuing stocks, financial intermediaries, issuing bonds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In primary markets, the first time issued shares to be publicly traded in stock markets is considered as',
                'answer' => 'D. initial public offering',
                'explanation' => 'An Initial Public Offering (IPO) is the first time shares are issued to the public.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'traded offering', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'public markets', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'issuance offering', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'initial public offering', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The transaction cost of trading of financial instruments in centralized market is classified as',
                'answer' => 'B. low transaction costs',
                'explanation' => 'Centralized markets have low transaction costs due to standardization and high volume.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'flexible costs', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'low transaction costs', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'high transaction costs', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'constant costs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The stocks or shares that are sold to investors without transacting through financial institutions are classified as',
                'answer' => 'A. direct transfer',
                'explanation' => 'Direct transfer occurs when securities are sold directly to investors without financial intermediaries.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'direct transfer', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'indirect transfer', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'global transfer', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'pension transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The type of financial security which have linked payoff to another issued security is classified as',
                'answer' => 'B. derivative security',
                'explanation' => 'Derivative securities have payoffs linked to other underlying securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'linked security', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'derivative security', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'payable security', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'non- issuing security', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In primary markets, the property of shares which made it easy to sell newly issued security is considered as',
                'answer' => 'A. increased liquidity',
                'explanation' => 'Increased liquidity makes it easier to sell newly issued securities in the primary market.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'increased liquidity', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'decreased liquidity', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'money flow', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'large funds', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The depository institutions such as thrifts includes',
                'answer' => 'D. all of above',
                'explanation' => 'Thrifts include savings associations, savings banks, and credit unions.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'savings associations', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'savings banks', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'credit unions', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'all of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The money market where debt and stocks are traded and maturity period is more than a year is classified as',
                'answer' => 'B. capital markets',
                'explanation' => 'Capital markets are where debt and equity instruments with maturities of more than one year are traded.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'shorter term markets', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'capital markets', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'counter markets', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Long-term markets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The example of derivative securities includes',
                'answer' => 'D. all of above',
                'explanation' => 'Swaps, options, and futures are all examples of derivative securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'swap contract', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'option contract', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'futures contract', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'all of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In foreign financial markets, the growth is represented by the factors such as',
                'answer' => 'D. all of above',
                'explanation' => 'Savings in foreign countries, investment opportunities, and accessible information all contribute to foreign financial market growth.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'savings in foreign countries', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'investment opportunities', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'accessible information', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'all of above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The authority which intervenes directly or indirectly in foreign exchange markets by altering the interest rates is considered as',
                'answer' => 'C. central government',
                'explanation' => 'The central government (or central bank) intervenes in foreign exchange markets by altering interest rates.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'centralized instruments', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'centralized stocks', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'central government', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'central corporations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are functions of a financial system? 1. The operation of a payments system. 2. Providing the means of portfolio adjustment. 3. Helping to reduce unemployment. 4. Channelling funds between lenders and borrowers. 5. Helping speculators to bet on price movements.',
                'answer' => 'C. 1, 2 and 4',
                'explanation' => 'The functions of a financial system include operating a payments system, providing means of portfolio adjustment, and channelling funds between lenders and borrowers.',
                'options' => [
                    ['option_label' => 'a', 'text' => '1 and 5', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => '2, 3 and 5', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => '1, 2 and 4', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => '2 to 5', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The regulation of the banking industry is of particular importance in modern economies because:',
                'answer' => 'D. banks provide the principal means of payment for the economy.',
                'explanation' => 'Banking regulation is important because banks provide the principal means of payment for the economy.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'banks are large and very profitable.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'everyone in the economy has a bank account.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'banks employ many people.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'banks provide the principal means of payment for the economy.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Statutory regulation is likely to create larger compliance costs than self-regulation because:',
                'answer' => 'C. statutory regulators are often over-cautious.',
                'explanation' => 'Statutory regulators tend to be over-cautious, leading to larger compliance costs compared to self-regulation.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'self-regulation does not involve lawyers and the courts.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'consumers are better able to assess risk under self-regulation.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'statutory regulators are often over-cautious.', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'statutory regulation is controlled by consumers.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Moral hazard caused by regulation can only be removed from financial transactions if:',
                'answer' => 'D. participants in the finance industry do not feel protected by the regulations.',
                'explanation' => 'Moral hazard is removed when participants do not feel protected by regulations and thus act more responsibly.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'regulations are regularly revised to keep pace with the changing circumstances of the market.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'the regulations prevent agency capture.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'all regulation is self-regulation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'participants in the finance industry do not feel protected by the regulations.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The public debt of a country is not necessarily a burden on the economy to the extent that:',
                'answer' => 'A. it grows less rapidly than GDP.',
                'explanation' => 'Public debt is not a burden if it grows less rapidly than GDP, as the economy can service it more easily.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'it grows less rapidly than GDP.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'people receive good public services.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'people are happy to hold government bonds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'it can be financed without adding to inflation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the public debt can be financed without adding to inflation or causing interest rates to rise, it is said to be:',
                'answer' => 'D. sustainable',
                'explanation' => 'Sustainable debt can be financed without causing inflation or raising interest rates.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'only a burden on future generations.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'following the golden rule of the public finances.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'in primary balance.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'sustainable', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Interest rate expectations have been thought to be an important influence on bond sales because:',
                'answer' => 'C. the bond market is dominated by people interested mainly in capital gains.',
                'explanation' => 'Interest rate expectations influence bond sales because bond market participants are mainly interested in capital gains.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'government bond-holders are, by and large, are income risk averse.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'interest rates have always been very unstable.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'the bond market is dominated by people interested mainly in capital gains.', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'government bond-holders hold extrapolative expectations.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The sale of government bonds overseas:',
                'answer' => 'D. causes a smaller increase in interest rates than the sale of bonds to the domestic private sector.',
                'explanation' => 'Selling bonds overseas increases interest rates less than selling them to the domestic private sector.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'causes a fall in the domestic money supply.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'causes a deficit in the balance of payments.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'causes a smaller increase in interest rates than the sale of bonds to the domestic banking sector.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'causes a smaller increase in interest rates than the sale of bonds to the domestic private sector.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In indirect finance:',
                'answer' => 'B. an institution borrows from the lender and provides funds to the borrower.',
                'explanation' => 'In indirect finance, a financial intermediary borrows from lenders and lends to borrowers.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'lenders loan to borrowers.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'an institution borrows from the lender and provides funds to the borrower.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'occurs between a borrower and lender, with or without an intermediary.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'the borrower is required to have collateral.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A loan:',
                'answer' => 'B. is an asset for the lender and a liability for the borrower.',
                'explanation' => 'A loan is an asset for the lender (money owed to them) and a liability for the borrower (money they owe).',
                'options' => [
                    ['option_label' => 'a', 'text' => 'is an asset for both the lender and the borrower.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'is an asset for the lender and a liability for the borrower.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'is a liability for the lender and an asset for the borrower', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'is a liability for both the lender and the borrower.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The liquidity status of certificate of deposit which is more negotiable is considered as',
                'answer' => 'C. more liquid',
                'explanation' => 'More negotiable certificates of deposit are considered more liquid.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'certified liquidity', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'term liquidity', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'more liquid', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'less liquid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements about financial markets and securities are true?',
                'answer' => 'C. A debt instrument is long term if its maturity is ten years or longer.',
                'explanation' => 'A debt instrument is considered long term if its maturity is ten years or longer.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A bond is a long-term security that promises to make periodic payments called dividends.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A debt instrument is intermediate term if its maturity is less than one year.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A debt instrument is long term if its maturity is ten years or longer.', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'The maturity of a debt instrument is the time to that instrument\'s expiration date.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements about financial markets and securities are true?',
                'answer' => 'A. Few common stocks are traded over-the-counter, although the over-the-counter markets have grown in recent years.',
                'explanation' => 'Few common stocks are traded over-the-counter, though OTC markets have grown in recent years.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Few common stocks are traded over-the-counter, although the over-the-counter markets have grown in recent years.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'A corporation acquires new funds only when its securities are sold in the primary market.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Capital market securities are usually more widely traded than longer term securities.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Money market securities tend to be less liquid.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Exchange banks specialize in:',
                'answer' => 'A. Financing foreign trade',
                'explanation' => 'Exchange banks specialize in financing foreign trade.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Financing foreign trade', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'Promoting foreign investment', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Financing domestic trade', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The declining profits made banks to undertake the business of:',
                'answer' => 'D. all of the above',
                'explanation' => 'Declining profits led banks to undertake merchant banking, mutual funds, and venture capital business.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Merchant banking', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'Mutual funds', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Venture capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'all of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Retail banking means granting loans for:',
                'answer' => 'D. All of these',
                'explanation' => 'Retail banking includes loans for construction of houses, purchases of consumer durables, and educational purposes.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Construction of houses', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'Purchases of consumer durables', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Educational purposes', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of these', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Investment banking was developed by',
                'answer' => 'B. England',
                'explanation' => 'Investment banking was developed in England.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Japan', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'England', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'USA', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The presence of transaction costs in financial markets explains, in part, why',
                'answer' => 'A. financial intermediaries and indirect finance play such an important role in financial markets.',
                'explanation' => 'Transaction costs explain why financial intermediaries and indirect finance play an important role in financial markets.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'financial intermediaries and indirect finance play such an important role in financial markets.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'equity and bond financing play such an important role in financial markets.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'corporations get more funds through equity financing than they get from financial intermediaries.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'direct financing is more important than indirect financing as a source of funds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial intermediaries can substantially reduce transaction costs per dollar of transactions because their large size allows them to take advantage of',
                'answer' => 'C. economies of scale.',
                'explanation' => 'Financial intermediaries achieve economies of scale due to their large size, reducing transaction costs.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'poorly informed consumers.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'standardization.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'economies of scale.', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'their market power.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The presence of asymmetric information in financial markets leads to adverse selection and moral hazard problems that interfere with the efficient functioning of financial markets.',
                'answer' => 'C. asymmetric information',
                'explanation' => 'Asymmetric information leads to adverse selection and moral hazard problems in financial markets.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Non-collateralized risk', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'free-riding', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'asymmetric information', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'costly state verification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the lender and the borrower have different amounts of information regarding a transaction, __________ exists.',
                'answer' => 'A. asymmetric information',
                'explanation' => 'Asymmetric information occurs when one party has more or better information than the other.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'asymmetric information', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'adverse selection', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'moral hazard', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'fraud', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the potential borrowers who are the most likely to default are the ones most actively seeking a loan, _________ is said to exist.',
                'answer' => 'B. adverse selection',
                'explanation' => 'Adverse selection occurs when those most likely to default are the ones most actively seeking loans.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'asymmetric information', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'adverse selection', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'moral hazard', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'fraud', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the borrower engages in activities that make it less likely that the loan will be repaid, _________ is said to exist.',
                'answer' => 'C. moral hazard',
                'explanation' => 'Moral hazard occurs when a borrower engages in activities that make loan repayment less likely.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'asymmetric information', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'adverse selection', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'moral hazard', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'fraud', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The concept of adverse selection helps to explain',
                'answer' => 'D. only (A) and (B) of the above.',
                'explanation' => 'Adverse selection helps explain which firms obtain funds from intermediaries and why indirect finance is more important than direct finance.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'which firms are more likely to obtain funds from banks and other financial intermediaries, rather than from the securities markets.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'why indirect finance is more important than direct finance as a source of business finance.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'why direct finance is more important than indirect finance as a source of business finance.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'only (A) and (B) of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Adverse selection is a problem associated with equity and debt contracts arising from',
                'answer' => 'A. the lender\'s relative lack of information about the borrower\'s potential returns and risks of his investment activities.',
                'explanation' => 'Adverse selection arises from the lender\'s lack of information about the borrower\'s investment risks and returns.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'the lender\'s relative lack of information about the borrower\'s potential returns and risks of his investment activities.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'the lender\'s inability to legally require sufficient collateral to cover a 100 percent loss if the borrower defaults.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'the borrower\'s lack of incentive to seek a loan for highly risky investments.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'none of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the least desirable credit risks are the ones most likely to seek loans, lenders are subject to the',
                'answer' => 'B. adverse selection problem.',
                'explanation' => 'When the least desirable credit risks seek loans most actively, lenders face the adverse selection problem.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'moral hazard problem.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'adverse selection problem.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'shirking problem.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'free-rider problem.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial institutions expect that opportunistic behavior will occur, as the least desirable credit risks will be the ones most likely to seek out loans.',
                'answer' => 'B. opportunistic behavior will occur, as the least desirable credit risks will be the ones most likely to seek out loans.',
                'explanation' => 'Financial institutions expect opportunistic behavior where the least desirable credit risks seek loans most actively.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'moral hazard will occur, as the least desirable credit risks will be the ones most likely to seek out loans.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'opportunistic behavior will occur, as the least desirable credit risks will be the ones most likely to seek out loans.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'borrowers will commit moral hazard by taking on too much risk.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'none of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Successful financial intermediaries have higher earnings on their investments because they are better equipped than individuals to screen out good from bad risks, thereby reducing losses due to',
                'answer' => 'B. adverse selection.',
                'explanation' => 'Financial intermediaries reduce losses due to adverse selection by screening out good from bad risks.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'moral hazard.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'adverse selection.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'bad luck.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'financial panics.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In financial markets, lenders typically have inferior information about potential returns and risks associated with any investment project. This difference in information is called',
                'answer' => 'B. asymmetric information',
                'explanation' => 'Asymmetric information is the difference in information between lenders and borrowers in financial markets.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'comparative informational disadvantage.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'asymmetric information', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'variant information.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Caveat venditor.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The largest depository institution at the end of 2001 was',
                'answer' => 'D. none of the above.',
                'explanation' => 'None of the listed options (life insurance companies, pension funds, state retirement funds) were the largest depository institution.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'life insurance companies.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'pension funds.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'state retirement funds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'none of the above.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The value of assets held by commercial banks in 2001 was $6.7 trillion dollars, making commercial banks the',
                'answer' => 'D. largest sector of financial intermediaries.',
                'explanation' => 'Commercial banks were the largest sector of financial intermediaries in 2001 with $6.7 trillion in assets.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'second most important sector of financial intermediaries after mutual funds.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'second most important sector of financial intermediaries after life insurance companies.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'second most important sector of financial intermediaries after private pension funds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'largest sector of financial intermediaries.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following financial intermediaries are depository institutions?',
                'answer' => 'D. All of the above',
                'explanation' => 'Savings and loan associations, commercial banks, and credit unions are all depository institutions.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A savings and loan association', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A commercial bank', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A credit union', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a contractual savings institution?',
                'answer' => 'A. A life insurance company',
                'explanation' => 'Life insurance companies are contractual savings institutions.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A life insurance company', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'A credit union', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A savings and loan association', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'A mutual fund', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are not investment intermediaries?',
                'answer' => 'D. Only (A) and (B) of the above',
                'explanation' => 'Life insurance companies and pension funds are not investment intermediaries; they are contractual savings institutions.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'A life insurance company', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'A pension fund', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'A mutual fund', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Only (A) and (B) of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The government regulates financial markets for three main reasons:',
                'answer' => 'A. to ensure soundness of the financial system, to improve control of monetary policy, and to increase the information available to investors.',
                'explanation' => 'The three main reasons for government regulation of financial markets are ensuring soundness, improving monetary policy control, and increasing information availability.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'to ensure soundness of the financial system, to improve control of monetary policy, and to increase the information available to investors.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'to improve control of monetary policy, to ensure that financial intermediaries earn a normal rate of return, and to increase the information available to investors.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'to ensure that financial intermediaries do not earn more than the normal rate of return, to ensure soundness of the financial system, and to improve control of monetary policy.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'to ensure soundness of financial intermediaries, to increase the information available to investors, and to prevent financial intermediaries from earning less than the normal rate of return.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Asymmetric information can lead to widespread collapse of financial intermediaries, referred to as a',
                'answer' => 'B. financial panic.',
                'explanation' => 'Asymmetric information can lead to a financial panic, causing the widespread collapse of financial intermediaries.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'bank holiday.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'financial panic.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'financial disintermediation.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'financial collapse.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The market value size of outstanding instruments of capital markets depends on factors',
                'answer' => 'D. both b and c',
                'explanation' => 'The market value of capital market instruments depends on the number of issued securities and their market prices.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'primary cash flows', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'number of issued securities', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'market prices of securities', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'both b and c', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'When maturities of liabilities and assets are mismatched and risk incurred by financial intermediaries then this risk is classified as',
                'answer' => 'A. interest rate risk',
                'explanation' => 'Mismatched maturities of liabilities and assets create interest rate risk for financial intermediaries.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'interest rate risk', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'channel rate risk', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'economic risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'issuance risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The depository institutions includes',
                'answer' => 'B. commercial banks and thrifts',
                'explanation' => 'Depository institutions include commercial banks and thrifts.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'mutual funds', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'commercial banks and thrifts', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'savings banks', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'credit unions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The major liabilities of the commercial banks are',
                'answer' => 'B. deposits',
                'explanation' => 'Deposits are the major liabilities of commercial banks.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'junk bonds', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'deposits', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'loans', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'swap bonds', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The money market where securities are issued by governments to obtain funds for short term is classified as',
                'answer' => 'A. money market instruments',
                'explanation' => 'Government short-term securities are money market instruments.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'money market instruments', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'capital market instruments', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'counter instruments', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'long term instruments', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The federal funds, bankers acceptance, commercial paper and repurchase agreements are classified as',
                'answer' => 'C. money market instruments',
                'explanation' => 'Federal funds, banker\'s acceptances, commercial paper, and repurchase agreements are all money market instruments.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'counter instruments', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'long term instruments', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'money market instruments', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'capital market instruments', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In financial transactions, the risk that there will be no profit in selling of this asset is classified as',
                'answer' => 'A. price risk',
                'explanation' => 'Price risk is the risk that there will be no profit in selling an asset.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'price risk', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'profit risk', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'selling risk', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'financial risk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The type of risk in which the value of liabilities and assets is affected by the exchange rate is classified as',
                'answer' => 'B. foreign exchange risk',
                'explanation' => 'Foreign exchange risk is the risk that asset and liability values are affected by exchange rate changes.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'economic rates', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'foreign exchange risk', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'selling rate', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'buying rates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In commercial banks, the subordinate debentures and subordinate notes are considered as',
                'answer' => 'C. banks liabilities',
                'explanation' => 'Subordinate debentures and notes are considered banks\' liabilities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'stated rates', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'banks debentures', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'banks liabilities', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'banks deposits', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The type of financial security having payoffs which are connected to some securities issued some time back is classified as',
                'answer' => 'D. derivative security',
                'explanation' => 'Derivative securities have payoffs connected to previously issued underlying securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'linked security', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'previous security', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'payoff security', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'derivative security', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A bond whose coupon rate is below the current market rate of interest will have a price:',
                'answer' => 'C. equal to its maturity value',
                'explanation' => 'According to the provided answer key, a bond with coupon rate below market rate will have a price equal to its maturity value.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'more than its maturity value of Rs.100.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'less than its maturity value.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'equal to its maturity value', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'none', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A widening of the difference between the return on corporate bonds and on government bonds might suggest which of the following?',
                'answer' => 'A. The economy is on the brink of recession.',
                'explanation' => 'A widening spread between corporate and government bond returns may suggest an impending recession.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'The economy is on the brink of recession.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'Interest rates are going to rise in future.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Government bonds are becoming more risky compared to corporate bonds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Investors should avoid government bonds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a situation where share prices are generally depressed because long-term interest rates are expected to rise in future, a large firm looking for long-term finance would normally consider:',
                'answer' => 'A. issuing long-dated bonds.',
                'explanation' => 'A large firm would consider issuing long-dated bonds when share prices are depressed due to expected interest rate rises.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'issuing long-dated bonds.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'making a new share issue.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'borrowing from its bank on overdraft.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'borrowing in the interbank market.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Using a supply and demand framework, what is likely to happen to share prices in general if the central bank unexpectedly raises interest rates?',
                'answer' => 'A. The demand curve shifts to the left.',
                'explanation' => 'An unexpected rise in interest rates by the central bank shifts the demand curve for shares to the left.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'The demand curve shifts to the left.', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'The supply curve shifts to the left.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Both curves shift outward', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Using a supply and demand framework, what is likely to happen to share prices in general if the central bank raises interest rates in response to a fall in the exchange rate?',
                'answer' => 'B. No changes.',
                'explanation' => 'According to the provided answer key, no changes occur to share prices when interest rates rise in response to a fall in the exchange rate.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'The supply curve shifts to the left.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'No changes.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'Both curves shift inwards', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following actions might you expect lenders to take during periods of variable and unpredictable inflation?',
                'answer' => 'D. Reduce the average length of loans they are willing to make.',
                'explanation' => 'During periods of variable and unpredictable inflation, lenders tend to reduce the average length of loans.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'Reduce the amount of lending they are prepared to do.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'Increase the average length of loans they are willing to make.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'Increase the amount of lending they are prepared to do.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'Reduce the average length of loans they are willing to make.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the \'walking stick\' hypothesis, the yield curve slopes:',
                'answer' => 'D. up and then down',
                'explanation' => 'In the walking stick hypothesis, the yield curve slopes up and then down.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'down and then up', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'down', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'up', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'up and then down', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Secondary markets',
                'answer' => 'C. include centralized exchanges, over-the-counter markets, and electronic communication networks.',
                'explanation' => 'Secondary markets include centralized exchanges, OTC markets, and electronic communication networks.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'engage in buying and selling that is out of the public view.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'are where governments go to finance ongoing operations.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'include centralized exchanges, over-the-counter markets, and electronic communication networks.', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'include all of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Financial institutions:',
                'answer' => 'B. are also known as financial intermediaries.',
                'explanation' => 'Financial institutions are also known as financial intermediaries.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'provide access to the financial markets.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'are also known as financial intermediaries.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'include banks, insurance companies, securities firms, and pension funds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'include all of the above.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Debt markets:',
                'answer' => 'B. are markets for bonds, loans, and mortgages.',
                'explanation' => 'Debt markets are markets for bonds, loans, and mortgages.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'are markets for money.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'are markets for bonds, loans, and mortgages.', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'are markets for stocks.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'are markets for either stocks or bonds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Centralized exchanges:',
                'answer' => 'D. are secondary markets where buyers and sellers meet in the same location.',
                'explanation' => 'Centralized exchanges are secondary markets where buyers and sellers meet in the same physical location.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'are electronic systems that bring buyers and sellers together for electronic execution.', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'are markets where claims based on an underlying asset are traded for payment at a later date.', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'are markets where financial claims are bought and sold for immediate cash payment.', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'are secondary markets where buyers and sellers meet in the same location.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In primary markets, first time issued shares to be publicly traded in stock markets is considered as',
                'answer' => 'D. initial public offering',
                'explanation' => 'An Initial Public Offering (IPO) is the first time shares are issued and publicly traded.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'traded offering', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'public markets', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'issuance offering', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'initial public offering', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Transaction cost of trading of financial instruments in centralized market is classified as',
                'answer' => 'B. low transaction costs',
                'explanation' => 'Centralized markets have low transaction costs due to standardization and high volume.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'flexible costs', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'low transaction costs', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'high transaction costs', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'constant costs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Stocks or shares that are sold to investors without transacting through financial institutions are classified as',
                'answer' => 'A. direct transfer',
                'explanation' => 'Direct transfer occurs when securities are sold directly to investors without financial intermediaries.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'direct transfer', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'indirect transfer', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'global transfer', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'pension transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Type of financial security which have linked payoff to another issued security is classified as',
                'answer' => 'B. derivative security',
                'explanation' => 'Derivative securities have payoffs linked to other underlying securities.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'linked security', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'derivative security', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'payable security', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'non-issuing security', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In primary markets, property of shares which made it easy to sell newly issued security is considered as',
                'answer' => 'A. increased liquidity',
                'explanation' => 'Increased liquidity makes it easier to sell newly issued securities in the primary market.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'increased liquidity', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'decreased liquidity', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'money flow', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'large funds', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Liquidity status of certificate of deposit which is more negotiable is considered as',
                'answer' => 'C. more liquid',
                'explanation' => 'More negotiable certificates of deposit are considered more liquid.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'certified liquidity', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'term liquidity', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'more liquid', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'less liquid', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Commercial paper issued with low interest rate thus commercial paper are categorized as',
                'answer' => 'D. better credit rating',
                'explanation' => 'Commercial paper with low interest rates indicates a better credit rating for the issuer.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'payables rating', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'commercial rating', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'poor credit rating', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'better credit rating', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Maximum maturity days of holding commercial paper are',
                'answer' => 'B. 270 days',
                'explanation' => 'The maximum maturity period for commercial paper is 270 days.',
                'options' => [
                    ['option_label' => 'a', 'text' => '170 days', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => '270 days', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => '120 days', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => '5 days', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In borrowing and lending of federal funds, federal funds rate is result of function between',
                'answer' => 'C. supply and demand',
                'explanation' => 'The federal funds rate is determined by the supply and demand for federal funds.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'assets and liability', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'cost and marketing', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'supply and demand', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'income and expense', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A \'hybrid\' fund is one that:',
                'answer' => 'C. has different \'loads\' for different classes of investors in the fund',
                'explanation' => 'A hybrid fund has different loads for different classes of investors.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'invests in both bonds and stocks', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'started as a closed-end investment company, but changed to a mutual fund', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'has different \'loads\' for different classes of investors in the fund', 'is_correct' => 1],
                    ['option_label' => 'd', 'text' => 'can serve as an investment vehicle, but also provides check-writing privileges.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The first mutual fund was established in the:',
                'answer' => 'D. 1960s',
                'explanation' => 'The first mutual fund was established in the 1960s.',
                'options' => [
                    ['option_label' => 'a', 'text' => '1890s', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => '1920s', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => '1940s', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => '1960s', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A mutual fund that invests solely in stocks would be categorized as a/an:',
                'answer' => 'B. fixed income fund',
                'explanation' => 'According to the provided answer key, a mutual fund investing solely in stocks is categorized as a fixed income fund.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'bond fund', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'fixed income fund', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'money market fund', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'equity fund', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A large number (about 25%) of long-term mutual funds are _____________ funds, buying securities in proportions similar to those of a major stock index.',
                'answer' => 'D. index',
                'explanation' => 'Index funds buy securities in proportions similar to those of a major stock index.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'small cap', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'large cap', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'fixed income', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'index', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The bulk of the nation\'s money supply is created within the private banking system and is sometimes called:',
                'answer' => 'B. net money',
                'explanation' => 'According to the provided answer key, money created within the private banking system is called net money.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'inside money', 'is_correct' => 0],
                    ['option_label' => 'b', 'text' => 'net money', 'is_correct' => 1],
                    ['option_label' => 'c', 'text' => 'base money', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'outside money', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of bank account designed to compete with money market mutual funds, and having limited check-writing services, is known as:',
                'answer' => 'A. wholesale CDs',
                'explanation' => 'According to the provided answer key, wholesale CDs are designed to compete with money market mutual funds.',
                'options' => [
                    ['option_label' => 'a', 'text' => 'wholesale CDs', 'is_correct' => 1],
                    ['option_label' => 'b', 'text' => 'demand deposit', 'is_correct' => 0],
                    ['option_label' => 'c', 'text' => 'repurchase agreement', 'is_correct' => 0],
                    ['option_label' => 'd', 'text' => 'NOW account', 'is_correct' => 0],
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
                    'option_label' => $option['label'],
                    'text' => $option['text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'marks' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $this->command->info('Financial Markets and Institutions Exit Exam created with ' . count($questions) . ' questions.');
    }
}
