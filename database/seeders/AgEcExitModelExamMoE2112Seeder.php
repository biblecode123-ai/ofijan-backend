<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgEcExitModelExamMoE2112Seeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'AgEc Exit Model Exam (MoE 2112)'],
            [
                'category_id' => 1, // Assumed category ID
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            [
                'text' => 'Which one of the following choice is equivalent to Minimize Z:',
                'options' => ['Maximize (Z)', 'Minimize (-Z)', 'Maximize (-Z)', 'None of the above'],
                'answer' => 2
            ],
            [
                'text' => 'One of the following investment theories asserts that net investment in period t is a function of the change in total output (Yt) and the capital output ratio.',
                'options' => ['Inventory theory of investment', 'Tobin-Q theory of investment', 'Internal fund theory of investment', 'Accelerator theory of investment'],
                'answer' => 3
            ],
            [
                'text' => 'One of the following is false about the assumption of the theory of Absolute advantage',
                'options' => ['Labour is the only factor of production and is homogenous', 'Labour is free to move between nations but immobile between industries within a nation', 'No transportation costs involved in international trade', 'None of the above'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following is false about monopolistically competitive market structure?',
                'options' => ['It is not a perfect competition because the products are not homogenous but differentiated, and the price is not uniform', 'It is perfect competition because of the presence of a large number of firms and freedom of entry', 'It is not a monopoly because the producer is not a single individual, there is no restriction on entry and exit, and the goods are close substitutes', 'None of the above'],
                'answer' => 1
            ],
            [
                'text' => 'With the evolution of money, the system of \"exchange of goods for goods\" refers to:',
                'options' => ['The stage of legal/tender money', 'The stage of barter system', 'The stage of commodity money', 'A and B'],
                'answer' => 1
            ],
            [
                'text' => 'Natural resource economics covers the study of the following except:',
                'options' => ['Allocation of resources among different economic sectors', 'Problems of managing common-pool national resources', 'Understanding resources market', 'Determining optimal rates of extraction'],
                'answer' => 0
            ],
            [
                'text' => '_____ is the value of all final goods based on the prices existing during the time period of production.',
                'options' => ['Nominal GDP', 'Real GDP', 'GDP deflator', 'A and B'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following may not be the cause for equilibrium change in monopolistic competitive market?',
                'options' => ['Equilibrium through product differentiation', 'Equilibrium through entry of new firms', 'Equilibrium through price competition', 'Equilibrium through both price competition and entry of new firms'],
                'answer' => 0
            ],
            [
                'text' => 'The terms \"undeveloped\" and \"underdeveloped\" are used interchangeably but these two terms are different. Which one of the following is not describe the term \"underdeveloped\" countries?',
                'options' => ['No potentialities of development', 'Third World countries', 'No prospect of development', 'Poor or backward countries'],
                'answer' => 0
            ],
            [
                'text' => 'If the value of Durbin-Watson\'s d statistic is 0, it is an indication of:',
                'options' => ['Negative autocorrelation', 'Positive autocorrelation', 'No autocorrelation', 'None of the above'],
                'answer' => 1
            ],
            [
                'text' => 'Which of the following is true',
                'options' => ['Some projects may give high return in the early stage will be very sensitive to changes in discount factor as compared to the latter.', 'Some projects may give high return in the later stage will be less sensitive to changes in discount factor as compared to the early.', 'Some projects have shorter life will be less sensitive to changes in discount factor as compared to the other.', 'All of the above'],
                'answer' => 0
            ],
            [
                'text' => 'According to the Rostow\'s stages of growth, which one of the following is false about the last stage?',
                'options' => ['Extensive use of durable consumer goods', 'The attention of the society shifted from supply to demand', 'Social changes in attitudes, expectations and values such as renaissance and reformation', 'Shift from problems of production to problems of consumption and welfare'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following is concerned with discovering and testing certain variables with respect to their association or disassociation?',
                'options' => ['Diagnostic', 'Descriptive', 'Descriptive and diagnostic', 'Exploratory'],
                'answer' => 0
            ],
            [
                'text' => 'Total marginal cost equals:',
                'options' => ['The sum of total extraction cost and total user cost', 'The sum of total extraction cost and marginal user cost', 'The sum of marginal extraction cost and total user cost', 'The sum of marginal extraction cost and marginal user cost'],
                'answer' => 3
            ],
            [
                'text' => 'Variables in the problem whose values are to be determined by solving the model. These variables are:',
                'options' => ['Decision variables', 'Uncontrollable variable', 'Objective Function', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'Which one of the following is NOT true about country\'s indifference curve',
                'options' => ['No two indifference curves cross each other', 'Indifference curves increase in utility as the curve moves northeast', 'All points on indifference curves have the same level of utility', 'None of the above'],
                'answer' => 3
            ],
            [
                'text' => 'The valuations inputs and outputs of financial analysis differs from economic analysis of the project, because',
                'options' => ['There are different market imperfections;', 'Some goods are public goods by their nature (may not totally have market or the price consumers are willing to pay are less).', 'There are government interventions of various kinds', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'What is the meaning of the term \'heteroscedasticity\'?',
                'options' => ['The errors have non-zero mean', 'The errors are not linearly independent of one another', 'The variance of the dependent variable is a constant', 'The variance of the errors is not constant'],
                'answer' => 3
            ],
            [
                'text' => 'Under Rostow\'s stages of growth model, at which stage growth become at its normal condition',
                'options' => ['The Drive to Maturity', 'The Pre-Condition for Take-Off', 'The Age of High Mass Consumption', 'The Take-Off'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is not a substitute good for Coca Cola?',
                'options' => ['Pepsi Cola', 'Bread', 'Fanta', 'Sprite'],
                'answer' => 1
            ],
            [
                'text' => 'Which one of the following is not the importance of agricultural marketing?',
                'options' => ['It widens the market for the product by taking them to remote corner the country', 'It doesn\'t contribute for the growth of a nation', 'It leads to the optimization of resource use and output management', 'It helps in the growth of agro based industries'],
                'answer' => 1
            ],
            [
                'text' => 'Which one of the following is incorrect about poverty?',
                'options' => ['It is a multidimensional concept that seeks to measure levels of deprivation', 'It is a measure of deprivation of the basic needs that requires to have a basic standard of living', 'Poverty can be in terms of a lack of resources or in terms of capabilities', 'None of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following is the determinant of the demand for a variable factor?',
                'options' => ['Price of the factor', 'MPP of the factor', 'Prices of other factors', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Okun\'s Law shows an inverse relationship between:',
                'options' => ['Prices and quantity demanded', 'Inflation and unemployment', 'Unemployment and real output', 'Interest rates and borrowing'],
                'answer' => 2
            ],
            [
                'text' => 'The difference between national income and net national product is:',
                'options' => ['Inventory investment', 'Net investment', 'Depreciation', 'Indirect business taxes'],
                'answer' => 3
            ],
            [
                'text' => 'Identify the wrong statement about export subsidy',
                'options' => ['It is designed to increase the volume of trade', 'Consumers in the exporting country suffer as international terms of trade moves against them', 'It includes especial tax exemptions and provision of capital at lower interest rates to help domestic producers of export commodity', 'None of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following statement explains product differentiation for a given product?',
                'options' => ['Use of improved packaging for the product', 'Improving the quality of the product', 'Opening of a retail store near customers location', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose equilibrium output is y0 and the price level is p0 for an aggregate demand and a classical long-run aggregate supply curve. An increase in government spending will result in:',
                'options' => ['An increase in the equilibrium level of output and the price level', 'An increase in the equilibrium level of output and a decrease in the price level', 'An increase in the equilibrium level of output and no change in the price level', 'An increase in the price level and no change in equilibrium output.'],
                'answer' => 3
            ],
            [
                'text' => 'Why do you need to review the existing literature?',
                'options' => ['Because without it, you could never reach the required word-count', 'To make sure you have a long list of references', 'To find out what is already known about your area of interest', 'To help you in your general studying'],
                'answer' => 2
            ],
            [
                'text' => 'Data on numerical values of variables over a period of time is:',
                'options' => ['Pooled data', 'Cross-section data', 'Panel data', 'Time series data'],
                'answer' => 3
            ],
            [
                'text' => 'One of the following is not correct about the theories of international Trade',
                'options' => ['The comparative advantage principle asserts that relative cost difference between trading partners is the basis for international trade.', 'The Heckscher-Ohlin trade theory asserts that each country should specialize in a commodity whose production requires intensive use of its abundant factor of production', 'According to absolute advantage principle, absolute cost difference between trading partners is the basis for international trade', 'The Heckscher-Ohlin trade theory asserts that each country should specialize in a commodity whose production requires intensive use of its scarce factor of production'],
                'answer' => 3
            ],
            [
                'text' => 'It is argued that defining property right solve the problem of externalities when few parties are involved, which of the following corrective measures are related with this policy?',
                'options' => ['Tradable pollution permit', 'Quota', 'Coasian bargaining', 'Pigouvian tax'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following statements is true;',
                'options' => ['Marketing includes all of the activities necessary to move a product from producers to the consumers', 'Marketing costs are incurred by farmers when they take their product to the market and by traders as they move the product down the marketing chain to the consumer', 'Agricultural product marketing can be productive by creating utility', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'It is argued that defining property right solve the problem of externalities when few parties are involved, which of the following corrective measures are related with this policy?',
                'options' => ['Tradable pollution permit', 'Quota', 'Coasian bargaining', 'Pigouvian tax'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following components of Sustainable Livelihood Framework influence access to livelihood resources and determine composition of livelihood strategy portfolios?',
                'options' => ['Activities and livelihood strategies', 'Institutions, organizations and social relations', 'Trends and shocks', 'Livelihood resources'],
                'answer' => 1
            ],
            [
                'text' => 'Currently the market for telecommunication service in Ethiopia is entirely controlled by Ethio-Telecom and Safaricom Ethiopia companies. What type of market structure do these companies represent in the current telecommunication market of Ethiopia?',
                'options' => ['Monopoly', 'Duopoly', 'Oligopoly', 'None of the above'],
                'answer' => 1
            ],
            [
                'text' => 'According to the New Keynesian economists, prices and wages are not flexible as opposed to the classical economists\'.',
                'options' => ['True', 'False', 'A and B', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'In solving integer programming problem (IPP) using Gomory\'s Fractional Cut method, the first step is:',
                'options' => ['Solving the IPP as an ordinary LPP by ignoring the restriction of integer values of the decision variables;', 'Constructing the new (Gomorian) constraint;', 'Testing the integrality of the optimal solution;', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'A type of market integration when firms at the same level of marketing function combine (form a union) to reduce their effective number and the extent of actual competition in the market is refers to:',
                'options' => ['Vertical integration', 'Conglomeration', 'Horizontal integration', 'All of the above'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following is True?',
                'options' => ['The discount rate is weighted average of the return necessary to attract equity capital on the one hand and the borrowing rate on the other', 'All projects that have a negative NPV are accepted', 'All project IRR less that market interest rate are accepted', 'All except B'],
                'answer' => 0
            ],
            [
                'text' => 'Feasible solution is a solution which satisfies ______',
                'options' => ['All constraints and non-negativity conditions simultaneously', 'Some of the constraints', 'Non-negative restriction', 'Technical constraints'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is not one of the major parts of the research report?',
                'options' => ['Method', 'Abstract', 'Results', 'Footnotes'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose consumption is $10 million when disposable income is $10.5 million, and consumption is $10.5 million when disposable income is $11.5 million, the marginal propensity to consume is',
                'options' => ['0.75', '0.50', '1.00', 'None'],
                'answer' => 1
            ],
            [
                'text' => 'An example of a product that produces both positive and negative externalities is:',
                'options' => ['Beautification', 'Large highways', 'Pollution', 'None of the above'],
                'answer' => 1
            ],
            [
                'text' => 'Accepting a false null hypothesis results in which type of error:',
                'options' => ['Hypothesis error', 'Type I error', 'Structural error', 'Type II error'],
                'answer' => 3
            ],
            [
                'text' => 'Among the core values of development, which one of the following concerned about the ability to meet basic needs of people?',
                'options' => ['Self-Esteem', 'Welfare', 'Freedom from Servitude', 'Sustenance'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following methods that can be used to test and find the optimal solution in transportation problem:',
                'options' => ['Hungarian method', 'VAM method', 'MODI method', 'None of the above'],
                'answer' => 2
            ],
            [
                'text' => 'In a linear regression model, Y= a+bX+ui:',
                'options' => ['Y is the independent variable; X is the dependent variable', 'Y is the regressor; X is the explanatory variable', 'Y is the regressand; X is the explanatory variable', 'Y is the independent variable; X is the outcome variable'],
                'answer' => 2
            ],
            [
                'text' => 'The coefficient of slack or surplus variables in the objective function is ______.',
                'options' => ['-M', '0', '+M', 'None of them'],
                'answer' => 1
            ],
            [
                'text' => 'The underdeveloped countries foreign trade orientation is characterized by the following, Except,',
                'options' => ['Mostly oriented towards the export of primary products and import of manufacturing products', 'The economy is often exposed to international price fluctuations & balance of payment problem', 'Existence of export diversification in production of export commodities', 'It neglects the comparative advantage in production of export commodities'],
                'answer' => 2
            ],
            [
                'text' => 'A statement of the quantitative research question should:',
                'options' => ['Extend the statement of purpose by specifying exactly the question (s) the researcher will address', 'Help the research in selecting appropriate participants, research methods, measures, and materials', 'Specify the variables of interest', 'All the above'],
                'answer' => 3
            ],
            [
                'text' => 'Cost or market price method used to value the asset in its current market price and commonly used for valuing current assets.',
                'options' => ['True', 'False', 'A and B', 'All of the above'],
                'answer' => 0
            ],
            [
                'text' => 'When the income approach is used to measure GDP, the major components of GDP are',
                'options' => ['Consumption, investment, government purchases, private investment and Personal savings.', 'Consumption, investment, indirect business taxes, and depreciation.', 'Employee compensation, rents, interest, self-employment income, and corporate profits.', 'Employee compensation, corporate profits, depreciation, and indirect business taxes.'],
                'answer' => 2
            ],
            [
                'text' => 'Which project stages or phases is/are very important for project success?',
                'options' => ['Preparation and analysis', 'Implementation project design', 'Ex-post evaluation', 'All are equally important'],
                'answer' => 3
            ],
            [
                'text' => 'Which one of the following is not the advantage of specialized farming system?',
                'options' => ['Productive resources like land, labour and capital are not fully utilized', 'It is more profitable to grow a crop on a land best suited to it', 'Less equipment and labour are needed', 'It allows better assembling, grading, processing, storing, transporting and financing of the produce'],
                'answer' => 0
            ],
            [
                'text' => 'Terms of trade implies the commodity the country could export and import',
                'options' => ['True', 'False', 'A and B', 'None of the above'],
                'answer' => 1
            ],
            [
                'text' => '_____ refers to the cost/value of self-owned or self-employed resource',
                'options' => ['Fixed cost', 'Variable cost', 'Implicit cost', 'None of the above'],
                'answer' => 2
            ],
            [
                'text' => 'Which of the following is not a non-random sampling method?',
                'options' => ['Cluster sampling', 'Accidental sampling', 'Quota sampling', 'Convenience sampling'],
                'answer' => 0
            ],
            [
                'text' => 'The fundamental problem associated with public good are:',
                'options' => ['Free rider problem', 'Pricing problem: efficiency in public good requires different pricing for different individual which is difficult to implement.', 'Information problem', 'All'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose the utility function of a person consuming two commodities X and Y with income Birr 600 is given by 2X^0.6 Y^0.4. If the per unit price of X is Birr 20 and per unit price of Y is Birr 40, then which of the following is true?',
                'options' => ['The MRSX,Y at the optimum is 0.6', 'The marginal rate of substitution (MRSX,Y) at the optimum is 0.8', 'The utility maximizing level of consumptions are 30 units of X and 10 units of Y', 'The utility maximizing level of consumptions are 25 units of X and 15 units of Y'],
                'answer' => 2
            ],
            [
                'text' => 'If hiring an additional worker would increase a firm\'s total cost by less than its total revenue, a profit maximizing firm should:',
                'options' => ['Hire that worker only if another worker leaves or is fired', 'Hire that worker only if the worker can raise the firm\'s productivity', 'Not hire that worker', 'Hire that worker'],
                'answer' => 3
            ],
            [
                'text' => 'A formal document that presents the research objectives, design of achieving these objectives, and the expected outcomes/deliverables of the study is called:',
                'options' => ['Research proposal', 'Research report', 'Research design', 'Research hypothesis'],
                'answer' => 0
            ],
            [
                'text' => 'A formal document that presents the research objectives, design of achieving these objectives, and the expected outcomes/deliverables of the study is called:',
                'options' => ['Research proposal', 'Research report', 'Research design', 'Research hypothesis'],
                'answer' => 0
            ],
            [
                'text' => 'If the government increases the tax rate on goods and services,',
                'options' => ['GDP increases by the amount of increase in tax earning', 'A and B', 'Disposable income declines', 'Consumption of good and services increase'],
                'answer' => 2
            ],
            [
                'text' => 'Number of basic allocation in any row or column in Assignment Problem should be:',
                'options' => ['Exactly one;', 'Only two;', 'At least one;', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'In solving a LP model, the following condition needs to be satisfied, except',
                'options' => ['Objective and constraint functions have to be linear', 'Resources of the system should be found in limited quantity', 'The activities considered in the problem must be identifiable and measurable in quantitative terms', 'None of the above'],
                'answer' => 3
            ],
            [
                'text' => 'One of the following is not physical function of agricultural marketing',
                'options' => ['Transportation', 'Packaging', 'Standardization', 'Storage'],
                'answer' => 2
            ],
            [
                'text' => 'If all firms have the same marginal external costs and marginal abatement costs, which form of environmental regulation can result in the optimal level of pollution?',
                'options' => ['Cap-and-trade', 'Emissions limits', 'Emissions taxes', 'A and C'],
                'answer' => 3
            ],
            [
                'text' => 'Concept is of two types',
                'options' => ['None of the above', 'Abstract and coherent', 'Concrete and coherent', 'Abstract and concrete'],
                'answer' => 3
            ],
            [
                'text' => 'The natural rate of unemployment consists of:',
                'options' => ['Only structural and cyclical unemployment', 'Only frictional and cyclical unemployment', 'Only frictional and structural unemployment', 'Only cyclical unemployment'],
                'answer' => 2
            ],
            [
                'text' => 'The ratio of Total Sum of Squares and Explained Sum of Squares is:',
                'options' => ['Co-efficient of correlation', 'Co-efficient of variation', 'Co-efficient of co-variation', 'Co-efficient of determination'],
                'answer' => 3
            ],
            [
                'text' => 'Which of the following is an indicator social capital in the sustainable livelihood framework?',
                'options' => ['Shelter', 'Water resources', 'Affordable energy', 'Trust and membership in formal and informal groups'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose nominal GDP in 1998 was less than real GDP in 1998. Given this information, we know with certainty that:',
                'options' => ['Real GDP in 1998 was less than nominal GDP in the base year', 'The price level in 1998 was less than the price level in the base year', 'Real GDP in 1998 was less than real GDP in the base year', 'The price level in 1998 was greater than the price level in the base year'],
                'answer' => 1
            ],
            [
                'text' => 'Labor is the only variable factor whose market is perfect. True or false?',
                'options' => ['False', 'True', 'A and B', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is/are the feature/s of poverty?',
                'options' => ['Lack of resources', 'Low quality of human resource', 'Most of income is used for basic needs', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Objective plays an important role to define project cost and benefit. Hence, what is fundamental objective of the private business firm?',
                'options' => ['Increase net income', 'Increasing national income', 'Improving balance of payments', 'All of the above'],
                'answer' => 0
            ],
            [
                'text' => 'In the linear regression model y=a + βx + u',
                'options' => ['x is the regressor', 'y is the regressor', 'x is the regressand', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is true',
                'options' => ['Marginal cost below average variable cost, average variable cost increase', 'Marginal cost intercepts average variable cost, average variable cost rich minimum point.', 'Marginal cost below average variable cost, average variable cost has positive slope', 'Marginal cost above average variable cost, average variable cost increase'],
                'answer' => 3
            ],
            [
                'text' => 'Discharges of chemicals from a paper plant that pollute a nearby river represent an example of:',
                'options' => ['Internal costs', 'The underground economy', 'Transfer costs', 'Social costs'],
                'answer' => 3
            ],
            [
                'text' => 'If you are working in one of the research centers in the country and your organization is going to initiate on-farm Farming Systems Research project in already selected research area. If you are assigned to lead the initiated research project, what will be your first activity?',
                'options' => ['Recommendation', 'Testing', 'Diagnostic survey', 'Planning'],
                'answer' => 2
            ],
            [
                'text' => 'Which one of the following are the main challenge associates with farm record keeping?',
                'options' => ['Fear of taxation', 'Complicated nature of agribusiness', 'Triple role of farmers', 'All of the above'],
                'answer' => 3
            ],
            [
                'text' => 'Assume that you are assigned to undertake livelihood context analysis, which one of the following tools most useful you will employ for learning about the community\'s population, local poverty indicators, and number and location of households by type (ethnicity, caste, female-headed, wealthy, poor, etc.)?',
                'options' => ['Village Social Map', 'Transects', 'Trend lines', 'Village Resources Map'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is not true about collusive oligopoly?',
                'options' => ['Agreements have to be made secretly since open collusive action is commonly illegal in most countries', 'They can agree to set certain prices or to share markets in certain ways', 'It can be cartel or price leadership', 'Agreements can be made freely as it is one form of market structure'],
                'answer' => 3
            ],
            [
                'text' => 'Second step in problem formulation is:',
                'options' => ['Discussions', 'Survey', 'Statement of the problem', 'Understanding the nature of the problem'],
                'answer' => 2
            ],
            [
                'text' => 'One of the following is one of the limitations of conservation agricultural development model?',
                'options' => ['The model does not include the sustainability concept', 'The model is pro-environment', 'The model focuses on utilizing underutilized grazing lands', 'Applying the model in slow production level'],
                'answer' => 0
            ],
            [
                'text' => 'Transport function of marketing creates:',
                'options' => ['Time utility', 'Possession utility', 'Form utility', 'Place utility'],
                'answer' => 3
            ],
            [
                'text' => 'Suppose a firm develops new product. If the firm initially set high price accompanied by heavy promotion to sell the product to smaller group of the society, what pricing strategy is the firm following?',
                'options' => ['Market penetration pricing strategy;', 'Market skimming pricing strategy;', 'Discriminatory pricing strategy;', 'None of the above.'],
                'answer' => 1
            ],
            [
                'text' => 'The term which refers to a route through which agricultural products move from the producers to the consumers?',
                'options' => ['Marketing channel;', 'Marketing cost;', 'Marketing margin;', 'None of the above.'],
                'answer' => 0
            ],
            [
                'text' => 'Which of the following is not correct',
                'options' => ['The economic input and outputs of the project can be valued using shadow pricing mechanism, if market is not perfectly competitive.', 'In financial analysis, the project inputs and outputs can be valued using efficient price, if market is not perfectly competitive', 'The financial input and outputs of the project can be valued using market prices', 'In economic analysis, the project inputs and outputs can be valued using economics prices, if market is not perfectly competitive.'],
                'answer' => 1
            ],
            [
                'text' => '_____ is shows the negative relationship between inflation and unemployment',
                'options' => ['Hyperinflation', 'Okun\'s Law', 'Phillips Curve', 'Stagflation'],
                'answer' => 2
            ],
            [
                'text' => 'One of the following is correct about the effects tariff imposed by this small country',
                'options' => ['There is no welfare change on both producers and consumers', 'Consumers welfare loss to producers is equivalent to area \"B\"', 'Producers welfare increases by area \"F\".', 'Producers welfare decreases by area \"B\"'],
                'answer' => 2
            ],
            [
                'text' => 'Undiscounted measures of project worth doesn\'t consider time value of money',
                'options' => ['True', 'False', 'A and B', 'None of the above'],
                'answer' => 0
            ],
            [
                'text' => 'If all aij values in the pivot (incoming variable) column of the simplex tableau are zero and/or negative, then:',
                'options' => ['There exist no solution', 'The solution is unbounded', 'The solution is infeasible', 'None of the above'],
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