<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEconomicsMockExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Agricultural Economics Mock Exit Exam'],
            [
                'category_id' => 1,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'Nominal GDP is adjusted for price changes through the use of:',
                'options' => ['The Consumer Price Index (CPI).', 'The GDP price index.', 'The Producer Price Index (PPI).', 'Exchange rates.'],
                'answer' => 1
            ],
            [
                'text' => 'The difference between real and nominal GDP is...',
                'options' => ['Nominal GDP only accounts for citizens.', 'Nominal GDP uses price-levels of some base year.', 'Nominal GDP uses actual price-levels.', 'Real GDP also includes services, whereas nominal GDP only takes goods into account'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is most likely indicates things to exclude from GDP Measurement?',
                'options' => ['The social security payments, welfare payments that governments make directly to households.', 'The money that parents give for children or the cash gifts during holidays', 'Transactions that do not involve final goods and services.', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following best characterizes the circular flow of income?',
                'options' => ['A) Businesses buy resources from the government, and households buy goods and services from businesses.', 'B) Businesses buy resources from households, and households use their income from the sale of resources to buy goods and services from businesses.', 'C) The government purchases resources from businesses and households and then sells goods and services to businesses and households.', 'D) Households buy factors of production from businesses, and businesses buy goods and services from households.'],
                'answer' => 1
            ],
            [
                'text' => 'Chaltu grows vegetables in her garden to feed her family. The vegetables she grows are not counted in GDP because',
                'options' => ['A) It was not produced for the marketplace.', 'B) It is an intermediate good, which Marie will produce further.', 'C) The vegetables have no value.', 'D) It reduces the number of vegetables she will buy from shops.'],
                'answer' => 0
            ],
            [
                'text' => 'Assume net exports are €-220, consumption is €5,000, tax revenues are €1,000, government purchases are €1,500, and 2010 GDP, calculated by the expenditures approach, is €8,000. We can conclude that',
                'options' => ['A) Private investment was €1,940.', 'B) Public investment was €310.', 'C) Private investment was €320.', 'D) Private investment was €1,720.'],
                'answer' => 3
            ],
            [
                'text' => 'You deposit $2,000 in a savings account, and a year later you have $2,200. Meanwhile, the consumer price index rises from 200 to 204. In this case, the nominal interest rate is ___ percent, and the real interest rate is ___ percent.',
                'options' => ['A) 9,10', 'B) 8,10', 'C) 10,9', 'D) 10,8'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose the researcher obtain data from 120 households and fitted to the following econometric model: Quantity produced(i) = β₀ + β₁Fertilizer(i) + εᵢ the model is estimated and the result is obtained as follows and all parameters are statistically significant. Quantity produced (i) = -4.84 +0.53Fert R² = 0.92 How do you interpret the estimated coefficient of 0.53?',
                'options' => ['A) All other things remaining the same, as Fertilizer increases by one unit, the Quantity Produced decreases by 0.53 units on the average.', 'B) All other things remaining the same, as Fertilizer increases by one unit, the Quantity Produced increases by 0.53 units on the average.', 'C) All other things remaining the same, as Fertilizer increases by one unit, the Quantity Produced decreases by 0.53 units on the average.', 'D) All other things remaining the same, as Fertilizer increases by one unit, the Quantity Produced increases by 0.53 units on the average.'],
                'answer' => 3
            ],
            [
                'text' => 'What is meant by Var(εᵢ|Xᵢⱼ) = σ²',
                'options' => ['A) No autocorrelation', 'B) Heteroskedasticity', 'C) Exogeneity', 'D) Homoscedasticity'],
                'answer' => 3
            ],
            [
                'text' => 'What mean by E(β̂₁) = β₁ implies',
                'options' => ['A) Unbiasedness of error term', 'B) Efficiency of error term', 'C) Consistency of error term', 'D) Linearity of error term'],
                'answer' => 0
            ],
            [
                'text' => 'What makes Econometrics different from other discipline',
                'options' => ['A) Econometrics is the only Qualitative Analysis.', 'B) Econometrics is allowing for random elements.', 'C) Econometrics lacks measurability or empirical verification of the theory.', 'D) All'],
                'answer' => 1
            ],
            [
                'text' => 'Suppose one of your research objectives is to identify factor affecting adoption of row planting technology on wheat production. in order to achieve your objective which, model you will be used',
                'options' => ['A) Simple Linear Regression', 'B) Multiple Linear Regression', 'C) Binary Choice Models (Logit/Probit)', 'D) All'],
                'answer' => 2
            ],
            [
                'text' => 'For Which one of the Following Dependent Variable Multiple Linear Regression is not work',
                'options' => ['A) Quantity Sold', 'B) Expenditure', 'C) Soil Type', 'D) Profit'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following is an example of a time series data for in Ethiopia?',
                'options' => ['A) Number of undergraduate economics students taking exit exam in the 2024', 'B) Coffee Export of 2000 firms in the 2024', 'C) Ethiopian total export from 2012 to 2024', 'D) Consumption of 2020 households in the year 2024'],
                'answer' => 2
            ],
            [
                'text' => 'Suppose the coefficient and the standard error of parameter is 0.04 and 0.02 respectively. if the value of t-critical is 1.67 then which one of the following is true',
                'options' => ['A) Fail to reject the null hypothesis and the Coefficient is Significant', 'B) Reject the null hypothesis and the Coefficient is Insignificant', 'C) Fail to reject the null hypothesis and the Coefficient is Insignificant', 'D) Reject the null hypothesis and the Coefficient is Significant'],
                'answer' => 3
            ],
            [
                'text' => 'Given Residual Sum of square is 1.2 and Total Sum of Square is 2 based on this scenario which one of the following is true?',
                'options' => ['A) 60% of variation in regressand variable is explained by exogeneous Variable', 'B) 40% of variation in regressand variable is explained by residuals', 'C) 40% of variation in regressand variable is unexplained by exogeneous Variable', 'D) 60% of variation in regressand variable is unexplained by exogeneous Variable'],
                'answer' => 3
            ],
            [
                'text' => 'An increase in the marginal control costs of pollution with all else equal would lead to:',
                'options' => ['A) No change in the optimal level of pollution.', 'B) A decrease in the optimal level of pollution.', 'C) An increase in the optimal level of pollution.', 'D) None of the above.'],
                'answer' => 2
            ],
            [
                'text' => 'A small coastal community with the power to control access to its scallop fishery is an example of',
                'options' => ['A) common property rights', 'B) private property rights', 'C) an open access resources', 'D) a positive externality'],
                'answer' => 0
            ],
            [
                'text' => 'A common pasture on which anyone is allowed to freely graze sheep or cattle is an example of',
                'options' => ['A) private property rights', 'B) an open access resources', 'C) common property rights', 'D) community property rights'],
                'answer' => 1
            ],
            [
                'text' => 'When you enjoy the view of your neighbor\'s prize-winning garden, this is an example of',
                'options' => ['A) common property rights', 'B) a positive externality', 'C) a negative externality', 'D) a public good'],
                'answer' => 1
            ],
            [
                'text' => 'An economy that has the ability to allow the level of people\'s well-being to rise or at least remain constant over time is',
                'options' => ['A) Sustainable', 'B) Equitable', 'C) Self-perpetuating', 'D) Efficient'],
                'answer' => 0
            ],
            [
                'text' => 'Which approach is the government using when it enacts a carbon tax to reduce pollution?',
                'options' => ['A) Command-and-control policies', 'B) Environmental standards', 'C) Market-based policies', 'D) Coase theorem'],
                'answer' => 2
            ],
            [
                'text' => 'Which method of non-market valuation is inferring the value of an environmental attribute from the price of a related market good?',
                'options' => ['A) Travel Cost Method', 'B) Hedonic prices', 'C) Contingent Valuation Method', 'D) All'],
                'answer' => 1
            ],
            [
                'text' => 'Which one of the following is an objective of research?',
                'options' => ['A) It seeks to provide solutions to societal problems.', 'B) It aims at generating new knowledge.', 'C) Both A and B', 'D) None'],
                'answer' => 2
            ],
            [
                'text' => 'Which type of research is undertaken in order to solve specific practical problems?',
                'options' => ['A) Basic research', 'B) Pure research', 'C) Applied research', 'D) Quantitative research'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is not a random sampling technique?',
                'options' => ['A) Accidental sampling', 'B) Simple random sampling', 'C) Stratified random sampling', 'D) Systematic sampling'],
                'answer' => 0
            ],
            [
                'text' => 'Which part of the research proposal contains description of sources of data and method of data analysis?',
                'options' => ['A) Background', 'B) Research methodology', 'C) Literature review', 'D) Introduction'],
                'answer' => 1
            ],
            [
                'text' => 'Which one of the following is not a purpose of a research proposal?',
                'options' => ['A) Presenting the problem to be researched', 'B) Discussing the research efforts of others', 'C) Suggesting the data necessary to solve the research problem', 'D) None of these'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following statements is not a disadvantage of a face-to-face interview?',
                'options' => ['A) High cost is involved', 'B) Interviewer bias is possible', 'C) Interviewer\'s appearance may influence response', 'D) Possibility of ambiguous responses'],
                'answer' => 3
            ],
            [
                'text' => 'Which part of the literature review deals with studies previous done in the specific research topic?',
                'options' => ['A) Theoretical literature', 'B) Empirical literature', 'C) Concepts and definitions', 'D) Conceptual framework'],
                'answer' => 1
            ],
            [
                'text' => 'Decreasing rate of factor substitution is common in agricultural production due to',
                'options' => ['Each unit increase in one factor requires smaller and smaller sacrifice in another factor', 'Each unit increase in one factor is accompanied by larger and larger sacrifice in another factor', 'For each one unit gain in one factor, a constant quantity of another factor must be sacrificed', 'Inputs are combined together in fixed proportion to produce a given level of output'],
                'answer' => 1
            ],
            [
                'text' => 'Which one is an intermediate measure of both liquidity & solvency?',
                'options' => ['Current Ratio', 'Working Ratio', 'Net capital Ratio', 'Debt to Equity Ratio'],
                'answer' => 1
            ],
            [
                'text' => 'When an increase in production of one enterprise causes a reduction in the production of another enterprise, the two enterprises are said to be:',
                'options' => ['A) Joint', 'B) Complementary', 'C) Supplementary', 'D) Competitive'],
                'answer' => 3
            ],
            [
                'text' => 'The degree to which a farm\'s assets adequately cover or exceed liabilities is referred to as:',
                'options' => ['Profitability', 'Solvency', 'Liquidity', 'Working capital'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following are the profit increasing changes on a partial budget?',
                'options' => ['Additional costs and additional revenue', 'Reduced costs and reduced revenue', 'Reduced costs and additional revenue', 'Additional costs and reduced revenue'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following strategies does not reduce production risk?',
                'options' => ['Selling a crop before harvest by forward contract', 'Diversification', 'Irrigation', 'Crop insurance'],
                'answer' => 0
            ],
            [
                'text' => 'Which one is an estimate of an asset value at the end of its assigned useful life.',
                'options' => ['Salvage value', 'Scrap value', 'Junk value', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following market types has the fewest number of firms?',
                'options' => ['Perfect competition', 'Monopoly', 'Monopolistic competition', 'Oligopoly'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following market types has a large number of firms that sell similar but slightly different products?',
                'options' => ['Perfect competition', 'Oligopoly', 'Monopolistic competition', 'Monopoly'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following is an example of a monopolistically competitive industry?',
                'options' => ['Wheat farming', 'Water and mineral spring company', 'The local electricity producer', 'the domestic automobile producing industry'],
                'answer' => 1
            ],
            [
                'text' => 'When oligopolies operate like firms in perfect competition, the firms produce at the point where the;',
                'options' => ['A) Price exceeds the average total cost by the greatest amount.', 'B) Price exceeds the marginal cost by the greatest amount.', 'C) Marginal cost equals the average total cost.', 'D) Marginal cost equals the price'],
                'answer' => 3
            ],
            [
                'text' => 'Select the condition under which the firm decides how much labour to hire',
                'options' => ['A) MRPL = L', 'B) MRPL = w', 'C) MRPL = MPL', 'D) MRPL = MR'],
                'answer' => 1
            ],
            [
                'text' => 'In practice cartel may not achieve the maximum profit due to one of the following reason.',
                'options' => ['A) The existence of low-cost firms', 'B) Slow process of cartel negotiation', 'C) Restricted entry', 'D) Variability of negotiated price'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is true about a monopoly market?',
                'options' => ['A) The monopoly doesn\'t lose all its sales if it raises its price', 'B) The monopolist set its price equal to its marginal cost to maximize its profit', 'C) Consumers buy more than at the monopoly price than they would at the competitive price', 'D) The demand curve a monopoly faces is different from the market demand curve'],
                'answer' => 0
            ],
            [
                'text' => 'Suppose that there is improvement in wheat technology which used to produce wheat in Sinana woreda of Bale Zone. Then which of the following is true about improvement in technology?',
                'options' => ['A) It increases in supply of wheat', 'B) Supply curve is shift to left ward', 'C) It decreases in supply of wheat', 'D) It has no effect on wheat supply'],
                'answer' => 0
            ],
            [
                'text' => 'Which one of each of the following goods would you expect to have the higher price elasticity of demand?',
                'options' => ['A) Snack foods', 'B) Cigarettes', 'C) Coca Cola', 'D) Sun light'],
                'answer' => 2
            ],
            [
                'text' => 'If the government\'s goal is only to raise tax revenue, would it be better to tax goods with elastic, unitary or inelastic price elasticity of demand?',
                'options' => ['A) Elastic demand', 'B) Unitary demand', 'C) Inelastic demand', 'D) None'],
                'answer' => 2
            ],
            [
                'text' => 'If the cross elasticity of demand for two related goods A and B is positive. Then which of the following is true about the nature of the goods.',
                'options' => ['A) Goods A and B are complementary goods', 'B) Goods A and B are substitution goods', 'C) Goods A and B are normal goods', 'D) Goods A and B are unrelated goods'],
                'answer' => 1
            ],
            [
                'text' => 'The objective of rational consumer is to maximizing total utility subjected to his/her income and price of goods. For the consumer to maximize his/her utility, all of the following conditions should be fulfilled, except.',
                'options' => ['A) The marginal rate of substitution must be equal to the ratio of commodity prices', 'B) The slope of indifference curve must be equal to the slope of budget constraint', 'C) The indifference curve must be convex to the origin', 'D) The slope of isoquant curve must be equal to the slope of iso-cost'],
                'answer' => 3
            ],
            [
                'text' => 'Which one is the cost of any activity measured in terms of the best alternative forgone.',
                'options' => ['A) Marginal Cost', 'B) Opportunity cost', 'C) Total Cost', 'D) Choice'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following is a microeconomics statement?',
                'options' => ['A) the real domestic output increased by 2.5 percent last year.', 'B) Unemployment was 9.8 percent of the labour force last year.', 'C) The price of wheat declined last year.', 'D) The general price level increased by 4 percent last year'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is the objective of project planning? Except',
                'options' => ['For identifies specific community problems that stand in the way of meeting community goals.', 'To determines the level of resources or funding necessary to implement the project', 'To ignores the community needs and priorities', 'To establishes project objectives and scope'],
                'answer' => 2
            ],
            [
                'text' => 'Which aspect of project is to analysis that all physical quantity of inputs and outputs will be determined for the estimation of costs and benefits?',
                'options' => ['Technical aspect', 'Financial aspect', 'Economic aspect', 'Commercial aspect'],
                'answer' => 0
            ],
            [
                'text' => 'Project monitoring is',
                'options' => ['involve finding potentially fundable alternative projects', 'a preliminary analysis which could provide enough information for deciding to proceed with a more detailed analysis', 'a critical review and evaluation of all aspects of the project will be conducted by an independent team', 'a continuous process of checking the project activities as per the project plan.'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following is/are the cost/s included only in economic analysis of project?',
                'options' => ['Sunk cost', 'Price contingency', 'General Price change', 'Physical contingency'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose, if Ethiopia is going to import inorganic fertilizer from Canada with the following information. What is the import parity price of inorganic fertilizer in Ethiopia?',
                'options' => ['53,400', '51,400', '52,500', '54,300'],
                'answer' => 1
            ],
            [
                'text' => 'The following is true about Little-Mirrless approach of measuring project cost and benefit?',
                'options' => ['Economic benefits & costs may be measured at domestic prices using consumption as the numiraire', 'Adjustment made for divergence between market prices and economic values', 'It uses shadow exchange rate to compare domestic and foreign resource', 'It converts everything into its foreign exchange equivalent by conversion factor (CF)'],
                'answer' => 3
            ],
            [
                'text' => 'Choose the correct statement from the given alternatives',
                'options' => ['Project acceptance and rejection depends on the value of NPV but may not on discount rates', 'To accept all independent projects, a benefit-cost ratio should be 0 and above', 'Internal rate of return is finding a discount rate (value of r) which makes the Net Present Value equal to zero', 'Net benefit-investment ratio is suitable and convenient for ranking projects especially when budget is sufficient'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is true about a Systems Approach in Farming Systems Research?',
                'options' => ['The term \"System\" is derived from the Greek word systema', 'Systems Approach is an organized relationship among functioning units or components', 'The systems approach consists of Input & Outputs as its components', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'The Environment of the system refers to',
                'options' => ['A set of elements and their relevant properties, which are not part of the system', 'The Resources the means that the system uses to reach its objective', 'Subsystems or groups of component parts within the system', 'The specific structures and processes that glue the whole system together'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following alternatives provide physical basis for farming systems determination?',
                'options' => ['Family composition', 'The interaction of natural resources, climate and population', 'Health and nutrition', 'Education'],
                'answer' => 1
            ],
            [
                'text' => 'Which one of the following is true about Diversified Farming System?',
                'options' => ['In Diversified Farming System a single product or source of income equals or is much more than 50% of the total receipt', 'In Diversified Farming System, the farmer depends on several sources of income where a change in any of which can produce a change in the state of the system', 'In Diversified Farming System the business risk is increased', 'None'],
                'answer' => 1
            ],
            [
                'text' => 'Concepts of Sustainable Livelihoods Approaches is all about',
                'options' => ['To bring development that meets the needs of the present without compromising the ability of future generations to meet their own needs', 'To make rural livelihoods resilient in the face of external shocks and stresses', 'To make rural livelihoods economically and institutionally dependent upon external', 'A & B'],
                'answer' => 3
            ],
            [
                'text' => 'One is not among the objective of Sustainable Livelihoods Approach',
                'options' => ['Creation of working days', 'Natural resource base sustainability', 'Human Capital', 'Poverty reduction'],
                'answer' => 2
            ],
            [
                'text' => 'Which one is true about On-station Farming Systems Research',
                'options' => ['It is conducted at the research station', 'It is conducted in farmers field', 'It doesn\'t take farmers problems into consideration', 'It is conducted through System Modelling'],
                'answer' => 0
            ],
            [
                'text' => 'In linear programming represents mathematical equation of the limitations imposed by the problem',
                'options' => ['A) Objective Function', 'B) Decision Variable', 'C) Redundancy', 'D) Constraints'],
                'answer' => 3
            ],
            [
                'text' => 'When it is not possible to find solution in LPP, it is called as case of',
                'options' => ['A) Unknown Solution', 'B) Unbounded Solution', 'C) Infeasible Solution', 'D) Unique Solution'],
                'answer' => 2
            ],
            [
                'text' => 'The incoming variable column in the simplex algorithm is called',
                'options' => ['A) Key Column', 'B) Incoming', 'C) Pivot Column', 'D) None'],
                'answer' => 0
            ],
            [
                'text' => 'In simplex, a maximization problem is optimal when all Delta J, i.e. Cj - Zj values are',
                'options' => ['A) Either zero or positive', 'B) Either zero or Negative', 'C) Only Positive', 'D) Only Negative'],
                'answer' => 1
            ],
            [
                'text' => 'To find initial feasible solution of a transportation problem the method which starts allocation from the lowest cost is called method',
                'options' => ['A) north west corner', 'B) Least Cost', 'C) South east corner', 'D) Vogel\'s approximation'],
                'answer' => 1
            ],
            [
                'text' => 'When a maximization assignment problem is converted in minimization problem, the resulting matrix is called',
                'options' => ['A) Cost matrix', 'B) Profit matrix', 'C) Regret matrix', 'D) Dummy Matrix'],
                'answer' => 2
            ],
            [
                'text' => 'If in an assignment problem, number of rows is not equal to number of columns then',
                'options' => ['A) Problem is degenerate', 'B) Problem is Unbounded', 'C) It is a maximization problem', 'D) Optimal Solution is not possible'],
                'answer' => 1
            ],
            [
                'text' => 'An increase in government purchases and reduction in taxes is as a result of:',
                'options' => ['A) Contractionary fiscal policy', 'B) contractionary monetary policy', 'C) Expansionary fiscal policy', 'D) expansionary monetary policy'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is causes loss of confidence in currency and lead to capital flight?',
                'options' => ['A) Currency appreciation', 'B) Currency depreciation', 'C) Inflation', 'D) Deflation'],
                'answer' => 1
            ],
            [
                'text' => 'One is the later stage of evolution of money, paper currencies or legal money were developed and used as money',
                'options' => ['A) Tender money', 'B) Credit money', 'C) Primitive money', 'D) Electronic money'],
                'answer' => 0
            ],
            [
                'text' => 'All are the major monetary policy tools through which it controls the money supply \"Except\"',
                'options' => ['A) Reserve Requirements', 'B) Neglecting money supply', 'C) Open Market Operation', 'D) Changes in Discount Rate'],
                'answer' => 1
            ],
            [
                'text' => 'Which one is true about Fiscal Policy and the IS Curve',
                'options' => ['A) increase in government expenditure and an increase in tax pushes Leftward Shift in the IS curve', 'B) decrease in government expenditure and a reduction in tax pushes right ward shift in the is curve', 'C) increase in government expenditure and an decrease in tax pushes Leftward Shift in the IS curve', 'D) increase in government expenditure and a reduction in tax pushes right ward shift in the is curve'],
                'answer' => 3
            ],
            [
                'text' => 'A systematic record of all economic transactions between the residents of a given country and of the residents of the rest of the world in an accounting period (particularly one year) is called:',
                'options' => ['A) International trade', 'B) Trade policy', 'C) Trade balance', 'D) balance of payment'],
                'answer' => 3
            ],
            [
                'text' => 'The reasons why nations follow fixed exchange rate policy.',
                'options' => ['A) To allows for the countries which are strong in the international trade.', 'B) To protect the value of currency in the foreign market.', 'C) For the countries which export capacity is very high and their foreign exchange earnings are high.', 'D) To allows the price of the foreign currencies in terms of domestic currency'],
                'answer' => 1
            ],
            [
                'text' => 'Economic development refers to',
                'options' => ['A) Economic growth.', 'B) Economic growth plus changes in output distribution and economic structure.', 'C) Improvement in the well-being of the urban population.', 'D) Sustainable increases in Gross National Product.'],
                'answer' => 1
            ],
            [
                'text' => 'The Physical Quality of Life Index (QPLI) combines three indicators. They are',
                'options' => ['A) infant mortality, life expectancy and adult literacy rate.', 'B) crime rate, clean environment and quality of housing.', 'C) air pollution rate, water pollution rate and sanitation.', 'D) health, education and environment.'],
                'answer' => 0
            ],
            [
                'text' => 'Infant mortality',
                'options' => ['A) is defined as the annual number of deaths of infant under 1 year old per 1,000 live births.', 'B) reflects the availability of primary education, the rights of employment and social security.', 'C) is life expectancy up to age 3.', 'D) reflects the availability of hospitals and childcare facilities, and the parents\' wealth'],
                'answer' => 0
            ],
            [
                'text' => 'The Human Development Index (HDI) summarizes a great deal of social performance in a single composite index, combining',
                'options' => ['A) disparity reduction rate, human resource development rate and the composite index.', 'B) longevity, education and living standard.', 'C) minimum schooling, adult literacy and tertiary educational attainment.', 'D) human resource training, development and R&D'],
                'answer' => 1
            ],
            [
                'text' => 'A graphical technique that can be used to show the degree of inequality that exists between two variables is the:',
                'options' => ['A) Lorenz curve', 'B) Phillips curve', 'C) Laffer curve', 'D) Engel curve'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following explains the term economic growth?',
                'options' => ['A) Increase in per capita production', 'B) Increase in per capita real income', 'C) structural change in the economy', 'D) all the above are right'],
                'answer' => 1
            ],
            [
                'text' => 'Those incentives which do not increase national income, but they bring a change in the distribution of income is called',
                'options' => ['A) Zero-Sum incentives', 'B) Positive Sum incentives', 'C) Negative incentives', 'D) None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'In the 2-factor, 2 good Heckscher-Ohlin model, the two countries differ in',
                'options' => ['A) tastes.', 'B) military capabilities.', 'C) labor productivities.', 'D) relative availabilities of factors of production.'],
                'answer' => 3
            ],
            [
                'text' => 'Three countries produce cloth and leather, and the output per worker per day in each country is as follows: Country A (Cloth: 6, Leather: 8), Country B (Cloth: 4, Leather: 6), Country C (Cloth: 5, Leather: 7). Which country most likely has the greatest comparative advantage for producing cloth?',
                'options' => ['A) Country A', 'B) Country B', 'C) Country C', 'D) Country A and C'],
                'answer' => 0
            ],
            [
                'text' => 'Pakistan exports cotton to Bangladesh and imports rice from Bangladesh. The output per worker per day: Pakistan (Cotton: 6, Rice: 12), Bangladesh (Cotton: 3, Rice: 24). Which country has an absolute advantage as well as a comparative advantage in cotton?',
                'options' => ['A) Pakistan', 'B) Bangladesh', 'C) Neither Pakistan nor Bangladesh', 'D) Both Pakistan and Bangladesh'],
                'answer' => 0
            ],
            [
                'text' => 'Statement 1: In the Ricardian trade model, a country captures more of the gains from trade if the terms of trade are closer to its autarkic prices than to its partner\'s autarkic prices. Statement 2: In the Ricardian trade model, a country captures more of the gains from trade if the terms of trade are closer to its partner\'s autarkic prices than to its autarkic prices. Which statement about the Ricardian model is most likely correct?',
                'options' => ['A) Statement 1', 'B) Statement 2', 'C) None', 'D) A and B'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following international organizations provides a regulatory framework of global trade rules?',
                'options' => ['A) International Monetary Fund', 'B) World Bank', 'C) World Trade Organization', 'D) All'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following organizations helps developing countries in fighting poverty?',
                'options' => ['A) International Monetary Fund', 'B) World Bank', 'C) World Trade Organization'],
                'answer' => 1
            ],
            [
                'text' => 'Trade diversion occurs when:',
                'options' => ['A) the higher cost domestic production is replaced by lower cost imports from other members.', 'B) lower cost imports from nonmember countries are replaced by higher cost imports from members.', 'C) lower cost imports from member countries are replaced by lower cost domestic production.', 'D) All'],
                'answer' => 1
            ],
            [
                'text' => 'When excess demand occurs in an unregulated market, there is a tendency for',
                'options' => ['A) Quantity supplied to decrease.', 'B) Price to fall.', 'C) Price to rise', 'D) Quantity demanded to increase'],
                'answer' => 2
            ],
            [
                'text' => 'Which one is refers to the expansion of firms by consolidating additional marketing functions and activities under a single management.',
                'options' => ['A) Market Structure', 'B) Market Integration', 'C) Market Performance', 'D) Market Conduct'],
                'answer' => 1
            ],
            [
                'text' => 'Which Costs are incurred due to Deriving form utility from the Product',
                'options' => ['A) Transport costs', 'B) Processing costs', 'C) Storage costs', 'D) Capital Costs'],
                'answer' => 1
            ],
            [
                'text' => 'Narrow marketing margin means',
                'options' => ['A) high price to both consumers and producers.', 'B) Low price to consumers and high price to producers.', 'C) high price to consumers and low price to producers.', 'D) Low price to both consumers and producers.'],
                'answer' => 1
            ],
            [
                'text' => 'The Government use price ceiling Market controlling mechanism when the following situation is occurring except',
                'options' => ['A) When there is negative excess supply', 'B) When consumers are in advantageous', 'C) When there is negative excess demand', 'D) None'],
                'answer' => 0
            ],
            [
                'text' => 'Which one is true considering price elasticity of demand',
                'options' => ['A) Demand tends to be more elastic in the long term than in the short term.', 'B) Goods that comprise a small share of consumer\'s budgets tend to be more elastic than goods for which consumers spend a large portion of their incomes.', 'C) Unitary elastic demand shows for every increment in the price, there is an equal and corresponding change in quantity demanded', 'D) Inelastic demand shows that consumers respond much to a change in price'],
                'answer' => 0
            ],
            [
                'text' => 'Which one is refers to the patterns of behavior of firms, especially in relation to pricing and their practices in adapting and adjusting to the market.',
                'options' => ['A) Market Structure', 'B) Market Conduct', 'C) Market performance', 'D) All'],
                'answer' => 1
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
