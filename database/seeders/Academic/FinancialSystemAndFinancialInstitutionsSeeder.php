<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinancialSystemAndFinancialInstitutionsSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10058;
        $courseId = 2723;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'FSFI-201', 'name' => 'Financial System and Financial Institutions', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Financial System and Financial Institutions (FSFI-201).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Financial System and Financial Institutions',
            'description' => 'Question bank for Financial System and Financial Institutions (Questions 1-24), covering the functions and components of the financial system, direct and indirect finance, the role of banks, risk management and tax-equivalent yields, the term structure of interest rates, money and capital markets, primary market institutions, hedging and derivatives, and the regulation of financial markets with reference to Ethiopia.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 60,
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
                'question_text' => 'Which of the following is NOT a function of the financial system?',
                'answer' => 'C',
                'explanation' => 'The financial system facilitates payments, channels savings to those who need funds, transfers and manages risk, provides liquidity and information, and helps monetary authorities influence economic activity. Reducing the borrowing capacity of firms is not among these functions; a well-functioning financial system expands access to finance rather than restricting it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It provides convenient modes of payment.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It helps in transferring risks to others.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It reduces the borrowing capacity of firms.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It helps government in influencing macroeconomic variables.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => '________ allocates savings efficiently in an economy to ultimate users either for investment in real assets or for consumption.',
                'answer' => 'B',
                'explanation' => 'The financial system channels funds from surplus units such as savers to deficit units that require funds for investment or consumption, thereby allocating savings efficiently. The economic system determines how resources are produced and distributed in general, but the mechanism that moves saved funds to their users is the financial system.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Economic system', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Financial system', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Technology system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Market system', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When the borrower engages in activities that make it less likely that the loan will be repaid, ________ is said to exist.',
                'answer' => 'C',
                'explanation' => 'Moral hazard arises when a party changes its behaviour after entering a financial agreement because part of the cost of risky behaviour is borne by another party, for example when a borrower takes greater risks after receiving a loan because the lender bears part of the downside. Asymmetric information is the condition of unequal knowledge before the agreement, and adverse selection is the problem of hidden characteristics that exist before contracting, so neither describes post-contract behaviour.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Asymmetric information', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Adverse selection', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Moral hazard', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Fraud', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Identify which item is NOT one of the six parts of the financial system.',
                'answer' => 'D',
                'explanation' => 'Financial systems are commonly described in terms of financial institutions, financial markets, financial instruments, financial services, money and payment arrangements, and the legal and regulatory framework. Commodities themselves are traded goods rather than a structural component of the financial system, so they are not normally identified as one of these parts.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Financial markets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Legal framework', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Financial instruments', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Commodities', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which of the following is a reason for the existence of financial intermediaries?',
                'answer' => 'B',
                'explanation' => 'Financial intermediaries exist partly to overcome information and transaction-cost problems. They screen and monitor borrowers, diversify and spread risk, provide liquidity, and reduce transaction costs by dealing in small denominations. The ability to borrow directly from savers is not a reason for intermediaries but describes direct finance, which is the alternative to intermediation, and the existence of long-term instruments is not by itself a reason for their intermediation.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The existence of long-term financial instruments', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Problems related to asymmetric information', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The ability of borrowers to obtain funds directly from savers', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following represents direct finance?',
                'answer' => 'A',
                'explanation' => 'Direct finance occurs when funds flow directly from savers or investors to the ultimate users of funds through financial markets, without an intermediary borrowing the funds and re-lending them. A corporation issuing new shares to investors through a securities market therefore represents direct financing. The other three options all involve an institution that pools funds from many savers and invests them, which is indirect finance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A corporation issues new shares to investors through a securities market.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'People buy shares in a mutual fund.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A pension fund manager buys commercial paper in the secondary market.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'An insurance company buys shares of common stock in the over-the-counter markets.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following can be described as involving indirect finance?',
                'answer' => 'B',
                'explanation' => 'A savings and loan association is a financial intermediary: it obtains funds from savers as deposits and channels them to borrowers as mortgages, so the flow of funds is indirect. Purchases of shares or commercial paper by an institutional investor involve the investor dealing with the ultimate user of the funds rather than borrowing and re-lending, so those transactions are direct finance.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A corporation\'s stock is traded in an over-the-counter market.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'A household obtains a mortgage loan from a savings and loan association.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A pension fund manager buys commercial paper in the secondary market.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'An insurance company buys shares of common stock in the over-the-counter markets.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'How do banks facilitate international trade and investment?',
                'answer' => 'C',
                'explanation' => 'Banks facilitate international trade and investment through payment systems, letters of credit, foreign exchange services, trade finance and other cross-border financial services. Banks do not generally charge unusually low interest rates to support international activity, and bundling assets of varying risk into securities is a securitisation function rather than the means by which trade is facilitated.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are reluctant to lend for foreign trade and investment.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They bundle assets with varying degrees of risk and sell them.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They offer payment systems making it easier to export and import goods and services.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'They charge low rates of interest on their loans.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which function do financial institutions traditionally perform?',
                'answer' => 'C',
                'explanation' => 'Financial institutions traditionally spread risk by pooling funds across many borrowers and investments so that the loss on any single claim is borne only in part by the institution and is absorbed from the pooled portfolio. Mobilising rather than immobilising savings is the opposite of their traditional role, and they provide both short-term and long-term finance rather than only short-term.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They immobilize savings.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They concentrate risk.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They spread risk.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'They offer only short-term finance.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An investor is in the 30 per cent tax bracket and is considering a tax-exempt security that offers a yield of 8.4 per cent. What before-tax yield on a taxable security is necessary to match that after-tax return?',
                'answer' => 'B',
                'explanation' => 'A tax-exempt yield is received in full, whereas a taxable yield is reduced by the investor\'s tax rate, so the taxable yield must be grossed up. The tax-equivalent yield is 8.4 per cent divided by 1 minus 0.30, which is 8.4 per cent divided by 0.70, giving 12 per cent. This is the before-tax yield that leaves the investor with the same 8.4 per cent after tax.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '8.4%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '12%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '10.92%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In which of the following situations would you prefer to be a borrower?',
                'answer' => 'C',
                'explanation' => 'A borrower benefits when the real cost of the debt is low or negative, because the loan is repaid with money whose purchasing power has fallen. Under option C the nominal rate is 10 per cent while expected inflation is 14 per cent, so the approximate real rate is 10 minus 14, or minus 4 per cent, and the exact rate is 1.10 divided by 1.14 less one, which is about minus 3.51 per cent. Options A, B and D all give a positive real rate, so borrowing is more costly than the alternatives.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Nominal interest rate = 15%; expected inflation = 12%.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Real interest rate = 5%; expected inflation = 7%.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Nominal interest rate = 10%; expected inflation = 14%.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Real interest rate = 8%; expected inflation = 6%.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'According to the liquidity preference theory of the term structure:',
                'answer' => 'C',
                'explanation' => 'Liquidity preference theory holds that investors prefer more liquid, shorter-term securities, so long-term securities must offer a liquidity premium to compensate for the greater price risk. Securities of different maturities can therefore substitute for one another but are not perfect substitutes, because investors have maturity preferences. The claim that long-term rates depend entirely on future short-term rates belongs to the expectations theory and is too absolute here.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Present long-term interest rates depend entirely on future short-term rates.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The choice of long-term versus short-term securities is determined according to the need for the securities.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Securities of different maturities are substitutes but not perfect substitutes.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT related to the money market?',
                'answer' => 'D',
                'explanation' => 'The money market deals in short-term debt instruments, generally with maturities of one year or less, and Treasury bills, commercial bills and certificates of deposit are standard money-market instruments. Mortgage notes are claims secured on property and are associated with longer-term financing, so they are not part of the money market.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Treasury bills', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Commercial bills', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Certificates of deposit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mortgage notes', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'An important financial institution that assists in the initial sale of securities in the primary market is the:',
                'answer' => 'A',
                'explanation' => 'Investment banks assist companies and governments in issuing securities in the primary market through underwriting, structuring, pricing and distribution. A commercial bank primarily takes deposits and grants loans, a stock exchange is a secondary-market venue where already-issued securities are traded, and a brokerage house normally executes orders in the secondary market rather than arranging primary issues.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Investment bank', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Commercial bank', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Stock exchange', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Brokerage house', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under the Ethiopian capital market framework, a prospectus is generally NOT required for:',
                'answer' => 'B',
                'explanation' => 'A prospectus is generally required for public offers and rights issues of securities because those offers are made to the public and must be fully disclosed. A private placement is made to a limited number of selected or professional investors and is not a public offer, so it does not carry the same prospectus requirement. The precise scope of the requirement depends on the applicable capital market legislation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Public issue', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Private placement', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Rights issue', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The size of the initial margin payable on a futures contract is mostly related to:',
                'answer' => 'C',
                'explanation' => 'Initial margin is set by the exchange to cover the risk of adverse daily price movements, so it rises with the volatility of the price of the underlying asset. It is not determined by the financial history of a particular buyer, and while the total margin posted does rise with the number of contracts held, the margin requirement per contract is driven by price volatility rather than by contract count or contract length.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Past financial record of the buyer', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Number of contracts entered into by the buyer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Volatility of the price of the underlying asset', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Length of the contract', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A hedging strategy:',
                'answer' => 'B',
                'explanation' => 'Hedging is a risk-management technique that reduces exposure to adverse movements in prices, interest rates or exchange rates, typically by taking an offsetting position in a related instrument. It reduces risk rather than eliminating it, because the offsetting position may not perfectly offset the exposure, and hedging is not a strategy for making excess profits.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Removes losses', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Helps to reduce risk', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Helps to make excess profits', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Is independent of risk', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The bond markets are important because:',
                'answer' => 'B',
                'explanation' => 'Bond markets are central to the determination of interest rates because bond prices and yields reflect the supply and demand for funds and expectations about inflation, risk and economic conditions. Foreign exchange rates are determined in foreign-exchange markets, and the equity markets rather than the bond markets are generally the most widely followed markets for equity investors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are easily the most widely followed financial markets in the world.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'They are the markets where interest rates are determined.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'They are the markets where foreign exchange rates are determined.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'All of the following are arguments against regulation of the financial system EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Increased compliance costs, the discouragement of innovation and possible reductions in efficiency are all commonly cited as costs of financial regulation. Protecting financial firms and the financial system from failure is instead a recognised argument in favour of regulation, because supervision and prudential requirements are designed to reduce the probability of failure and to preserve financial stability.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Protecting firms from failure', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Increasing compliance costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Discouraging innovation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Discouraging efficiency', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Effective regulation of financial institutions is required at the international level in order to:',
                'answer' => 'D',
                'explanation' => 'Financial institutions operate across national borders, so weaknesses in one country\'s financial system can be transmitted to others. International cooperation on supervision helps maintain the stability of the global financial system, reduces the risk of a credit crunch that makes borrowing difficult, and extends oversight to the domestic and cross-border operations of banks. Each of these statements is therefore correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Help avoid a credit crunch that makes borrowing difficult.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Help ensure stability of the global financial system.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Regulate banks in their domestic and foreign operations.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above.', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Which type of financial regulation is mostly implemented to improve monetary control?',
                'answer' => 'A',
                'explanation' => 'Reserve requirements require banks to hold a proportion of their deposits as reserves at the central bank, which directly influences the funds available for lending and therefore the money supply and monetary conditions. Restrictions on entry, limits on competition and restrictions on assets and activities are prudential or structural regulations concerned with the safety and conduct of institutions rather than with monetary control.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Reserve requirements', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Restrictions on entry', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Limits on competition', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Restrictions on assets and activities', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The regulatory body for the Ethiopian capital market is the:',
                'answer' => 'C',
                'explanation' => 'The Ethiopian Capital Market Authority is the capital market regulatory authority responsible for regulating and supervising capital market activities in Ethiopia. The Accounting and Auditing Board regulates the accounting and auditing profession, the Federal Office of Auditor General audits public entities, and the Ethiopian Capital Market Clearing House provides post-trade clearing and settlement services rather than regulation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Accounting and Auditing Board of Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ethiopian Capital Market Clearing House', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ethiopian Capital Market Authority', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Federal Office of Auditor General', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The central bank of Ethiopia is the:',
                'answer' => 'A',
                'explanation' => 'The National Bank of Ethiopia is the central bank of Ethiopia, with responsibilities including monetary policy, banking supervision, foreign exchange management and maintaining financial stability within its mandate. The Commercial Bank of Ethiopia is a state-owned commercial bank rather than a central bank, the Federal Reserve System is the central bank of the United States, and the Ministry of Finance is a government ministry rather than a monetary authority.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'National Bank of Ethiopia', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Federal Reserve System', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Commercial Bank of Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Ministry of Finance', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The former Bank of Abyssinia, established in 1905 as the first modern bank in Ethiopia, was owned by:',
                'answer' => 'B',
                'explanation' => 'The Bank of Abyssinia was established in 1905 under an agreement involving the National Bank of Egypt, which held the majority shareholding. It was therefore owned by the National Bank of Egypt rather than by the National Bank of Ethiopia, which was itself established later in 1943.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'National Bank of Ethiopia', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'National Bank of Egypt', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Bank of America', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Bank of France', 'is_correct' => 0],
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

        $this->command->info('Financial System and Financial Institutions seeded successfully with '.($order - 1).' questions.');
    }
}

