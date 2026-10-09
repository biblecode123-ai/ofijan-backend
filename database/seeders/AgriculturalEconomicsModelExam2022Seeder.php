<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEconomicsModelExam2022Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Agricultural Economics Model Exam 2022'],
            [
                'category_id' => 1,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'The marginal propensity to consume represents',
                'options' => ['The level of consumption that occurs if disposable income is zero.', 'The ratio of total consumption to disposable income.', 'The change in output caused by a one-unit change in autonomous demand.', 'The change in consumption caused by a one-unit change in disposable income.'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following is not true about the characteristics of monopoly market?',
                'options' => ['There is single seller of the product.', 'There are no close substitutes of the commodity produced by monopoly seller.', 'There is restriction on entry or exit of other firms.', 'Seller is a price taker.'],
                'answer' => 3
            ],
            [
                'text' => 'Any point lying inside a production possibility frontier indicate:',
                'options' => ['Inefficient utilization of resources', 'Full utilization of resources', 'Unattainable combination of goods to be produced', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'Labor force consists of all those:',
                'options' => ['Who are fit for work', 'Who are willing to work', 'Who are available for work', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Net exports will be negative if:',
                'options' => ['exports exceed imports', 'exports and imports are equal', 'imports exceed exports', 'None of the above'],
                'answer' => 2
            ],
            [
                'text' => 'What factors determine the amount of monopoly power an individual firm is likely to have?',
                'options' => ['The elasticity of market demand.', 'The number of firms in the market.', 'The interaction among firms in the market.', 'All of the above are answers'],
                'answer' => 3
            ],
            [
                'text' => 'Economics is the study of',
                'options' => ['How society manages its unlimited resources', 'How to reduce our wants until we are satisfied', 'How society manages its scarce resources', 'How to fully satisfy our unlimited wants'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is not true about the concept of Market?',
                'options' => ['Market does not confine to a particular place but the whole area wherein buyers and sellers of a commodity are spread over.', 'There must be buyers and sellers and for that physical presence is necessary.', 'There must be a commodity which is bought and sold.', 'There should be free interaction between buyers and sellers.'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following illustrates the concept of external cost?',
                'options' => ['Smoking harms the health of the smoker.', 'Bad weather reduces the size of the wheat crop.', 'Smoking harms the health of nearby nonsmokers.', 'Public health services reduce the transmission of disease'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following is the feature of a command economic system?',
                'options' => ['There is no government intervention', 'Market forces, demand and supply factors govern the economic activities', 'Decision making is centralized.', 'All of the above'],
                'answer' => 2
            ],
            [
                'text' => 'The price set below the equilibrium price is also known as:',
                'options' => ['A surplus', 'A shortage', 'Scarcity', 'Price ceilings'],
                'answer' => 3
            ],
            [
                'text' => 'When the income approach is used to measure GDP, the major components of GDP are',
                'options' => ['Consumption, investment, indirect business taxes, and depreciation.', 'Employee compensation, rents, interest, self-employment income, profits, taxes and depreciation.', 'Employee compensation, corporate profits, depreciation, and indirect business taxes.', 'Consumption, investment, government purchases, private investment and Personal savings.'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following can shift the IS curve to the left?',
                'options' => ['Tax cut', 'Government purchase increment', 'Interest rate reduction', 'All'],
                'answer' => 0
            ],
            [
                'text' => 'When the MPC is 0.80 and the APC is 0.95, the MPS is',
                'options' => ['0.20 and the APS is 0.05', '0.05 and the APS is 0.20', '0.20 and the APS is 0.20', '0.05 and the APS is 0.05'],
                'answer' => 0
            ],
            [
                'text' => 'Supply reflects the quantity that producers:',
                'options' => ['Produce at alternative prices', 'Sell at alternative prices', 'Willing and able to produce and offer to sell at alternative prices', 'All of the above'],
                'answer' => 2
            ],
            [
                'text' => 'On a supply curve, prices and quantity are:',
                'options' => ['Inversely related', 'Not shown', 'Positively related', 'Independent variables'],
                'answer' => 2
            ],
            [
                'text' => 'Where is the price floor located?',
                'options' => ['Above the equilibrium', 'Below the equilibrium', 'Below the market price', 'At the equilibrium price'],
                'answer' => 0
            ],
            [
                'text' => 'In a perfectly competitive market, the type of decision a firm has to make is different in the short run than in the long run. Which of the following is an example of a perfectly competitive firm\'s short-run decision?',
                'options' => ['The price to charge buyers for the product', 'Whether or not to enter or exit an industry', 'The profit-maximizing level of output', 'How much to spend on advertising and sales promotion'],
                'answer' => 2
            ],
            [
                'text' => 'A theoretical difficulty with the notion that Standard Oil practiced predatory pricing in the 21st century is that such a strategy called?',
                'options' => ['Not profit maximizing.', 'Illegal.', 'Difficult to implement.', 'Not Nash equilibrium.'],
                'answer' => 0
            ],
            [
                'text' => 'Price discrimination is:',
                'options' => ['Charging different prices to different customers because it costs the firm more to serve some customers than others.', 'Changing the firm\'s price frequently to respond to market conditions.', 'Charging different prices to different customers when the price differences are not based on cost differences.', 'Charging different prices to different customers based on their race or ethnicity'],
                'answer' => 2
            ],
            [
                'text' => '_____ is cost per unit of production.',
                'options' => ['Marginal cost.', 'Average cost.', 'Fixed cost.', 'Cost of production.'],
                'answer' => 1
            ],
            [
                'text' => 'Price discrimination can take place when;',
                'options' => ['A monopolist has to have power.', 'Separation of market must be attainable.', 'Redistribution of product must be forbidden.', 'All of the above.'],
                'answer' => 3
            ],
            [
                'text' => 'What is the difference between perfect competition and monopolistic competition?',
                'options' => ['Perfect competition has a large number of small firms while monopolistic competition does not.', 'In perfect competition, firms produce identical goods, while in monopolistic competition, firms produce slightly different goods.', 'Perfect competition has no barriers to entry, while monopolistic competition does.', 'Perfect competition has barriers to entry while monopolistic competition does not'],
                'answer' => 1
            ],
            [
                'text' => 'Frictional unemployment often occurs when:',
                'options' => ['The economy enters a recession.', 'People first enter the labor force.', 'People are discriminated against.', 'People lose a job because their skills are no longer needed.'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following is the correct sequence of phases of a business cycle?',
                'options' => ['Peak (Boom) → Contraction (Recession) → Trough (Bottom) → Expansion (Recovery)', 'Trough (Bottom) → Contraction (Recession) → Expansion (Recovery) → Peak (Boom)', 'Contraction (Recession) → Peak (Boom) → Trough (Bottom) → Expansion (Recovery)', 'Peak (Boom) → Expansion (Recovery) → Trough (Bottom) → Contraction (Recession)'],
                'answer' => 0
            ],
            [
                'text' => 'When we say that the competitive firm is a price taker, we mean that:',
                'options' => ['The output of the firm is too small to influence the market price of the product.', 'The firm\'s management doesn\'t know what price to set, so it just charges what other firms are charging.', 'The firm is following a price leader.', 'The firm produces less output to set a higher price.'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is an example of a barrier to entry?',
                'options' => ['Matthew offers free samples of his latest flavored coffee drink to entice customers to buy a cup.', 'Mark charges a lower price to students than to faculty for his tattoo services.', 'Luke charges a higher hourly price to business students than to liberal arts students for his economics tutoring.', 'John obtained a copyright for the song he wrote and recorded.'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following is the basic elements of a game?',
                'options' => ['Game trees and equilibrium.', 'Dominant strategies and credible threats.', 'The extensive and the normal form.', 'Players, strategies, and payoffs.'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following is true about production?',
                'options' => ['Production is possible without some activity, physical or mental.', 'The activity must be directed to the satisfaction of others people\'s wants.', 'There must be a process of exchange.', 'All except A.'],
                'answer' => 3
            ],
            [
                'text' => '_____ is the extra output (ΔTPP) produced by employing one more unit of the variable factor.',
                'options' => ['Average physical product', 'Marginal physical product', 'Production function', 'Total physical product'],
                'answer' => 1
            ],
            [
                'text' => '_____ is the cost that does not vary with the amount of output produced.',
                'options' => ['Total cost.', 'Variable cost.', 'Fixed cost.', 'Marginal cost.'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following represents real GDP?',
                'options' => ['GDP in constant dollars', 'GDP in terms of goods', 'GDP in base year dollars', 'All of above'],
                'answer' => 3
            ],
            [
                'text' => 'When the wage is fixed, a rise in the price level lowers the real wage (w/p) which makes labor cheaper. The lower real wage induces firms to hire more labor. The additional labor hired produces more output. This is the argument of',
                'options' => ['The sticky wage model', 'Imperfect information model', 'Sticky price model', 'Workers mis-perception model'],
                'answer' => 0
            ],
            [
                'text' => 'Keynesian economics came to be widely accepted because it finds solution to',
                'options' => ['Stagflation of 1970s', 'Recession in 2008', 'Low growth rates in 1950s', 'Great depression of 1930s'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following tools of monetary policy will lead to an increase in money supply?',
                'options' => ['Lowering of reserve deposit ratio', 'Central banks reduction of the discount rate', 'Purchase of bonds by government', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'Most markets are not monopolies in the real world because?',
                'options' => ['Firms usually face downward-sloping demand curves.', 'Supply curves slope upward.', 'Firms usually equate price with marginal cost.', 'There are reasonable substitutes for most goods'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following is true about the relationship between production and cost?',
                'options' => ['TVC and TP are directly related.', 'AVC and AP are inversely related.', 'MC and MP are directly related.', 'None of the above.'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following is common in rural areas?',
                'options' => ['Disguised unemployment', 'Underemployment', 'Frictional unemployment', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'Higher interest rate makes',
                'options' => ['Owners of capital prefer to save in banks to receive the higher interest income than to invest in capital goods', 'Investment level low', 'Borrowing expensive', 'All'],
                'answer' => 3
            ],
            [
                'text' => '_____ is the mathematical relationship between the output of a good and the inputs used to produce it.',
                'options' => ['Production function.', 'Diminishing marginal returns.', 'Law of diminishing returns.', 'None of the above.'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is not part of the opportunity cost of going on holiday?',
                'options' => ['The money you spent on a theatre show there', 'The money you could have made if you had stayed at home and worked', 'The money you spent on food', 'The money you spent on airline tickets'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following is not a factor of production?',
                'options' => ['Labour', 'Land', 'Capital', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'As the degree of product differentiation increases among the products sold in a monopolistically competitive industry, which of the following occurs?',
                'options' => ['The cost of production falls.', 'The amount of marketing expenditures decreases for each firm.', 'The demand curve for each seller\'s product becomes more horizontal.', 'Each seller\'s demand becomes more inelastic.'],
                'answer' => 3
            ],
            [
                'text' => 'Ownership of a necessary input creates what type of barrier to entry?',
                'options' => ['Natural barrier to entry', 'A public franchise', 'A government license', 'Legal barrier to entry'],
                'answer' => 0
            ],
            [
                'text' => 'The Prisoner\'s Dilemma is not a constant-sum game because?',
                'options' => ['Some outcomes are better than others for both players.', 'The prisoners\' sentences are necessarily non-zero.', 'The game does not have Nash equilibrium.', 'The sum of the prisoners\' sentences is non-zero.'],
                'answer' => 0
            ],
            [
                'text' => 'Points on the production possibilities frontier are',
                'options' => ['Inefficient.', 'Normative', 'Unattainable', 'Efficient'],
                'answer' => 3
            ],
            [
                'text' => 'The magnification of small changes in spending into larger changes in output and income is produced by:',
                'options' => ['the average propensity to save', 'the average propensity to consume', 'saving', 'the marginal propensity to consume'],
                'answer' => 3
            ],
            [
                'text' => '_____ is one of the barriers to entry monopoly power and refers to granted property rights to produce or distribute a good or service?',
                'options' => ['Exclusive rights.', 'Control of an essential resource.', 'Economics of scale.', 'Natural monopolies.'],
                'answer' => 0
            ],
            [
                'text' => 'A common assumption about the player in a game is that',
                'options' => ['Neither player knows the payoff matrix.', 'The players have different information about the payoff matrix.', 'Only one of the players pursues a rational strategy.', 'The specific identity of the players is irrelevant to the play of the game'],
                'answer' => 3
            ],
            [
                'text' => 'If the price of a good is above the equilibrium price,',
                'options' => ['There is a surplus and the price will rise.', 'There is a shortage and the price will fall.', 'There is a shortage and the price will rise.', 'The quantity demanded is equal to the quantity supplied and the price remains unchanged.'],
                'answer' => 0
            ],
            [
                'text' => 'All of the following shift the supply of watches to the right except',
                'options' => ['An advance in the technology used to manufacture watches.', 'An increase in the price of watches.', 'A decrease in the wage of workers employed to manufacture watches.', 'Manufacturers\' expectation of lower watch prices in the future.'],
                'answer' => 1
            ],
            [
                'text' => 'According to convention, a recession is referred to if an economy goes through',
                'options' => ['At least two consecutive quarters of negative growth', 'At least three consecutive quarters of negative growth', 'At least four quarters of negative growth', 'At least two consecutive months of negative growth'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following about the short run Phillips curve is NOT correct?',
                'options' => ['It shows the relation between GDP growth and unemployment', 'It is defined as a relation between the change in the rate of inflation and the unemployment rate', 'The curve is downward sloping', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'A price leader in the Stackelberg model is assumed to know?',
                'options' => ['The market demand curve.', 'Its own cost function.', 'Its rival\'s reaction function.', 'All of the above.'],
                'answer' => 3
            ],
            [
                'text' => 'A pair of strategies (a*,b*) is a Nash equilibrium in a two-player game(A,B), which one is true about the two player game strategies?',
                'options' => ['a* is an optimal strategy for player A against b*, and b* is an optimal strategy for player B against a*.', 'It leads to the highest possible payoffs for both players.', 'Only if a* is a dominant strategy for player A and b* is a dominant strategy for player B.', 'All of the above.'],
                'answer' => 0
            ],
            [
                'text' => 'An increase (rightward shift) in the demand for a good will tend to cause',
                'options' => ['An increase in the equilibrium price and quantity.', 'An increase in the equilibrium price and a decrease in the equilibrium quantity.', 'A decrease in the equilibrium price and an increase in the equilibrium quantity.', 'A decrease in the equilibrium price and quantity.'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following statements is true about the impact of an increase in the price of lettuce?',
                'options' => ['Both the demand for lettuce will decrease and the equilibrium price and quantity of salad dressing will fall.', 'The supply of lettuce will decrease.', 'The demand for lettuce will decrease.', 'The equilibrium price and quantity of salad dressing will fall.'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose a frost destroys much of a country\'s orange crop. At the same time, suppose consumer tastes shift toward orange juice. What would we expect to happen to the equilibrium price and quantity in the market for orange juice?',
                'options' => ['Price will decrease; quantity is ambiguous.', 'The impact on both price and quantity is ambiguous.', 'Price will increase; quantity will decrease.', 'Price will increase; quantity is ambiguous'],
                'answer' => 3
            ],
            [
                'text' => 'Trade deficit occurs when',
                'options' => ['Export of goods is less than imports of goods', 'Export of goods is more than imports of goods', 'Export of services is less than imports of services', 'Export of services is more than imports of services'],
                'answer' => 0
            ],
            [
                'text' => 'Suppose the consumption equation is represented by the following: C = 250 + 0.75Y_D. The government purchase multiplier in this economy is',
                'options' => ['0.25', '0.75', '4', '5'],
                'answer' => 2
            ],
            [
                'text' => 'The Okun\'s law shows the relationship between',
                'options' => ['inflation and unemployment rate.', 'output growth and unemployment.', 'inflation and output growth.', 'output growth and money supply.'],
                'answer' => 1
            ],
            [
                'text' => 'An inferior good is one for which an increase in income causes',
                'options' => ['Decrease in supply.', 'Increase in demand.', 'Increase in supply.', 'Decrease in demand.'],
                'answer' => 3
            ],
            [
                'text' => 'The price elasticity of demand is defined as',
                'options' => ['The percentage change in the quantity demanded divided by the percentage change in income.', 'The percentage change in income divided by the percentage change in the quantity demanded.', 'The percentage change in the quantity demanded of a good divided by the percentage change in the price of that good.', 'The percentage change in price of a good divided by the percentage change in the quantity demanded of that good.'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following would cause a demand curve for a good to be price inelastic?',
                'options' => ['The good is a luxury.', 'There are a great number of substitutes for the good.', 'The good is a necessity.', 'None of these answers.'],
                'answer' => 2
            ],
            [
                'text' => 'The \"tragedy of the commons\" refers to',
                'options' => ['The absence of incentives to prevent the overuse of a common resource that arise when its users have no incentive to conserve it and use it sustainably.', 'The inability of lower income groups to achieve a higher level of education.', 'The tendency for bureaucrats to maximize their budget.', 'Farmers who allow their livestock to overgraze their fields'],
                'answer' => 0
            ],
            [
                'text' => 'Which one of the following is a means of coping with a negative externality?',
                'options' => ['Emission subsidies.', 'Pigovian taxes.', 'Vouchers.', 'Patents.'],
                'answer' => 1
            ],
            [
                'text' => 'Free riding can occur if a good is',
                'options' => ['Excludable and non-rival.', 'Excludable and rival.', 'Non-excludable and non-rival.', 'Non-excludable and rival.'],
                'answer' => 2
            ],
            [
                'text' => 'In Keynes consumption theory, the chief factor that determines consumption expenditure is',
                'options' => ['Personal income', 'Relative income', 'Permanent income', 'Disposable income'],
                'answer' => 3
            ],
            [
                'text' => 'Workers at agro processing firm are laid off because their skills are no longer needed. What type of unemployment best describes the workers situation?',
                'options' => ['Cyclical unemployment.', 'Full unemployment.', 'Structural unemployment.', 'Frictional unemployment.'],
                'answer' => 2
            ],
            [
                'text' => 'If GDP exceeds GNP, we know with certainty that',
                'options' => ['a budget deficit exists', 'a trade surplus exists', 'a trade deficit exists', 'receipts of factor income from the rest of the world exceed payments of factor income to the rest of the world'],
                'answer' => 0
            ],
            [
                'text' => 'Changes in business inventories will be positive when',
                'options' => ['Production exceeds sales.', 'Production is less than sales.', 'A trade surplus exists.', 'A budget surplus exists.'],
                'answer' => 0
            ],
            [
                'text' => 'Which one of the following is not the cause of market failures?',
                'options' => ['Public goods.', 'Externalities.', 'Market power.', 'Private goods.'],
                'answer' => 3
            ],
            [
                'text' => 'If property rights are assigned to a common resource, then the',
                'options' => ['Marginal social benefit increases.', 'Government needs to set a production quota to achieve efficiency.', 'Marginal private cost becomes equal to the marginal social cost.', 'More than the efficient quantity is produced.'],
                'answer' => 2
            ],
            [
                'text' => 'When an additional unit of output is produced, the extra cost to society is the',
                'options' => ['Marginal private cost.', 'Marginal external cost.', 'Marginal damage.', 'Marginal social cost.'],
                'answer' => 3
            ],
            [
                'text' => 'Use the following information to answer this question. If nominal GDP rises from $100 trillion to $120 trillion, while the GDP deflator rises from 2.0 to 2.2, the percentage change in real GDP is approximately equal to',
                'options' => ['−10%', '10%', '20%', '9.1%'],
                'answer' => 3
            ],
            [
                'text' => 'The Current account of the Balance of Payments includes transactions like',
                'options' => ['Imports and exports of goods and services', 'Transfers to and from abroad', 'Income to and from abroad', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'The transaction demand for money is very closely associated with money\'s use as a',
                'options' => ['Store of value', 'Standard unit of account', 'Measure of value', 'Medium of exchange'],
                'answer' => 3
            ],
            [
                'text' => 'What is autonomous consumption?',
                'options' => ['Consumption when income is zero', 'Spending by machines/robots', 'Saving automatically', 'The extra income spent'],
                'answer' => 0
            ],
            [
                'text' => 'The consumer price index (CPI) is designed to measure changes in',
                'options' => ['Spending pattern of urban consumers only', 'Spending pattern of all consumers', 'Wholesale price of manufactured goods', 'Prices of all goods and services produced in an economy'],
                'answer' => 0
            ],
            [
                'text' => 'Which among the following is not a tool of fiscal policy',
                'options' => ['Government expenditure', 'Taxation', 'Transfer payments', 'Bank interest rate'],
                'answer' => 3
            ],
            [
                'text' => 'In a given year, suppose a company spends $100 million on intermediate goods and $200 million on wages, with no other expenses. Also assume that its total sales are $800 million. The value added by this company equals',
                'options' => ['$300 million.', '$500 million.', '$700 million.', '$800 million.'],
                'answer' => 2
            ],
            [
                'text' => 'Which is the most liquid measure of money supply?',
                'options' => ['M1', 'M2', 'M3', 'M4'],
                'answer' => 0
            ],
            [
                'text' => 'National income is equal to:',
                'options' => ['Domestic product plus factor income earned from abroad', 'Domestic product plus net factor income earned from abroad', 'Domestic product minus factor income earned from abroad', 'Domestic product plus export minus imports'],
                'answer' => 1
            ],
            [
                'text' => 'If a farmer sells Wheat to miller for Birr 500 and miller sells flour to baker for Birr 700 and baker sells bread to consumer for Birr 1000, then total value added by Miller and baker is:',
                'options' => ['500', '300', '1700', '1200'],
                'answer' => 0
            ],
            [
                'text' => '_____ is the net amount available to households for consumption and saving.',
                'options' => ['national income', 'personal income', 'personal disposable income', 'government income'],
                'answer' => 2
            ],
            [
                'text' => 'Macroeconomics is concerned with:',
                'options' => ['The level of output of goods and services', 'The general level of prices', 'The growth of income', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'According to Acceleration principle investment depends on change in',
                'options' => ['Level of interest rate', 'Level of income', 'Level of price', 'Level of saving'],
                'answer' => 1
            ],
            [
                'text' => 'IS curve represent the combination of:',
                'options' => ['combination of income and interest', 'Combination of price and output', 'combination of interest and investment', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'The relation between APC and MPC in Keynes Psychological consumption function is',
                'options' => ['MPC > APC', 'MPC = APC', 'MPC < APC', 'None of the above'],
                'answer' => 2
            ],
            [
                'text' => 'Under flexible-exchange-rate regime, the response of an economy to a temporary fall in foreign demand for its exports is',
                'options' => ['the currency appreciates, and output falls.', 'the currency depreciates, and output falls.', 'the currency depreciates, and output increases.', 'the currency depreciates, and output remains constant.'],
                'answer' => 1
            ],
            [
                'text' => 'Given Y = C + I + G, Y = 10,000, G = 2,000, T = 2,000, C = 500 + 0.75(Y − T) and I = 2,000 − 100r, which of the following is not true?',
                'options' => ['The government purchase multiplier is 4', 'The tax multiplier is -3', 'If tax decrease by 100, consumption increases by 400', 'None of the above'],
                'answer' => 2
            ],
            [
                'text' => 'A profit maximizing firm will invest up to the level of investment where',
                'options' => ['The cost of borrowing equals marginal efficiency of capital', 'The cost of borrowing is greater than marginal efficiency of capital', 'The cost of borrowing is less than marginal efficiency of capital', 'The cost of borrowing is equal to marginal propensity to consume.'],
                'answer' => 0
            ],
            [
                'text' => 'What happens to the consumption function if overall spending decreases?',
                'options' => ['shifts upwards', 'shifts downwards', 'becomes steeper', 'becomes flatter'],
                'answer' => 1
            ],
            [
                'text' => 'Bekele has a marginal propensity to consume of 0.75. What does this mean?',
                'options' => ['25 cents of every additional dollar of his income is spent on consumption.', '75 cents of every additional dollar of his income is spent on consumption.', '75 cents of every additional dollar of his income is saved.', 'He\'s spending more than he\'s making in income.'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following means of increasing money supply is not advisable?',
                'options' => ['Increasing money supply by lowering reserve required ratio', 'Increasing money supply by reducing the discount rate', 'Increasing money supply through printing of money', 'Increasing money supply through the purchase of bonds by the government'],
                'answer' => 2
            ],
            [
                'text' => 'In economics, the word \'liquidity\' refers to which of the following?',
                'options' => ['The ability to convert money into gold.', 'The amount of free flow involved in the money supply.', 'The ability to quickly and easily convert an asset to cash.', 'The nature of the product market.'],
                'answer' => 2
            ],
            [
                'text' => 'Based on Kuznet\'s finding, as national income increases:',
                'options' => ['The average propensity to consume falls and gets nearer in value to the marginal propensity to consume', 'The average propensity to consume increases and diverges in value from the marginal propensity to consume', 'The average propensity to consume stays constant', 'The average propensity to consume always approaches infinity'],
                'answer' => 0
            ],
            [
                'text' => 'People with high incomes have a:',
                'options' => ['Low APC', 'High APC', 'High MPC', 'Low MPS'],
                'answer' => 0
            ],
            [
                'text' => 'When the rise prices is very slow like that of a snail is called',
                'options' => ['Hyper-inflation', 'Running inflation', 'Creeping inflation', 'Walking inflation'],
                'answer' => 2
            ],
            [
                'text' => 'The measures taken to improve the negative Balance of Payments include',
                'options' => ['Exchange control', 'Currency devaluation', 'Import substitution', 'All of the above'],
                'answer' => 3
            ],
        ];

        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}