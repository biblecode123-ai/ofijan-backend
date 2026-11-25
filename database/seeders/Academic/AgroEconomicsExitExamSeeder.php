<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class AgroEconomicsExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10010;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Agro-Economics Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 22,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'In the case of maximization problem, the optimal point corresponds to the corner point at which the objective function has:', 'answer' => 'A Maximum Value', 'explanation' => 'Linear Programming: The corner-point theorem states that if an optimal solution exists, it must occur at one of the vertices (corner points) of the feasible region.',
                'options' => [
                    ['label' => 'a', 'text' => 'A Minimum Value', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Negative Value', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A Maximum Value', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Zero Value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To increase economic growth the government is most likely to applies:', 'answer' => 'Provide incentives to invest', 'explanation' => 'Macroeconomics: Promoting investment is a primary tool for shifting the Long-Run Aggregate Supply (LRAS) curve to the right, fostering long-term growth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Provide incentives to invest', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Provide incentives to save', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increase interest rates', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increase taxation rates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The costs that can be varied flexibly as conditions change is called:', 'answer' => 'Variable cost', 'explanation' => 'Microeconomics: Variable costs fluctuate based on production volume, unlike fixed costs which remain constant regardless of output levels.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed cost', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Explicit cost', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Implicit cost', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Variable cost', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The economic optimum of production is reached when:', 'answer' => 'The profit is maximum value', 'explanation' => 'Production Economics: The economic optimum occurs where profit is maximized, which is specifically the point where Marginal Revenue (MR) equals Marginal Cost (MC).',
                'options' => [
                    ['label' => 'a', 'text' => 'The marginal revenue is greater than marginal cost', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Total cost is equal to the total revenue', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The profit is maximum value', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The marginal cost is less than marginal revenue', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What types of methods better to use in order to reducing marketing costs of farm products?', 'answer' => 'Increasing the competition in marketing of farm products.', 'explanation' => 'Agri-Marketing: Competitive markets reduce "marketing margins" by forcing efficiency in the supply chain from farm gate to consumer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increasing the competition in marketing of farm products.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Increasing profits in marketing at various stages.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Rising the risks adopting hedging.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decreasing the volume of business.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about the properties of Iso-quants?', 'answer' => 'Isoquants curves can intersect each other', 'explanation' => 'Microeconomics: A fundamental property of isoquants is that they can never intersect, as each curve represents a unique, constant level of output.',
                'options' => [
                    ['label' => 'a', 'text' => 'Isoquants are drawn convex to the origin', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Isoquants have a negative slope', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The curve for lying above and right of another show higher level of output', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Isoquants curves can intersect each other', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If the error term is correlated with any of the independent variables, the OLS estimators are:', 'answer' => 'Biased and inconsistent', 'explanation' => 'Econometrics: This condition is known as endogeneity. It violates the OLS assumptions, leading to results that are neither accurate (biased) nor reliable in large samples (inconsistent).',
                'options' => [
                    ['label' => 'a', 'text' => 'Unbiased and inconsistent', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Biased and inconsistent', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Biased and consistent', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Unbiased and consistent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How do you differentiate your product to gain competitive advantage?', 'answer' => 'By offering customers, no one else provides them.', 'explanation' => 'Agri-Business Strategy: Product differentiation is achieved by providing unique value or features that competitors do not offer, allowing for price premiums.',
                'options' => [
                    ['label' => 'a', 'text' => 'Through repetitive advertising of your product.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Providing special offerings to your customers on holidays.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'By appointing good sales staff members.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'By offering customers, no one else provides them.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is used to identify all benefits and costs of a project?', 'answer' => 'Project analysis', 'explanation' => 'Project Analysis: Project analysis (Cost-Benefit Analysis) is the systematic tool used to appraise the social or financial viability of an investment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Project planning', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Program', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Project analysis', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the main concerned area Environmental economics?', 'answer' => 'The production, management, marketing and use of natural resources.', 'explanation' => 'Environmental Economics: While natural resources are related, standard Environmental Economics focuses more on externalities and regulation (Options B, C, D) rather than general resource marketing.',
                'options' => [
                    ['label' => 'a', 'text' => 'The production, management, marketing and use of natural resources.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The appropriate ways of regulating economic activities.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The significance of the environment to the economy.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The impact of the economy on the environment.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The national bank manager has announced that it plans to lower the rate of monetary growth from 10% per year to 2% per year. What are your expectations from this announcement to directly:', 'answer' => 'Decrease money demand, shifting the LM curve up.', 'explanation' => 'Lower monetary growth reduces the money supply relative to the previous trend. In the IS-LM model, a decrease in the real money supply shifts the LM curve upward/leftward, as people demand more money than is available at the old interest rate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increase money demand, shifting the LM curve up', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decrease money demand, shifting the LM curve down.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increase money demand, shifting the LM curve down.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decrease money demand, shifting the LM curve up.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If farmers prefer to sell part of the output at several times during the year, instead of selling the entire crop output at one time to reduce risks, which type of agricultural risk reducing strategies is used by this farmers?', 'answer' => 'Spreading sales', 'explanation' => 'Spreading sales (also known as "averaging") allows farmers to avoid selling their entire harvest when prices might be at a seasonal low, effectively hedging against price volatility over time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Diversification', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stable enterprises', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Spreading sales', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Hedging', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is true concerning to purposive sampling:', 'answer' => 'It does not represent the wider population', 'explanation' => 'Purposive (judgmental) sampling is a non-probability technique where researchers rely on their own judgment to choose members. Because it is not random, it cannot be used to make statistically valid generalizations about the wider population.',
                'options' => [
                    ['label' => 'a', 'text' => 'It does not represent the wider population', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It is probability sampling technique', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It gives zero probability for elements to be included in the sample', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It includes stratified random sampling and systematic sampling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of economic growth model recommend the use of capital output ratio (COR) for development planning?', 'answer' => 'Harrod-Domar growth model', 'explanation' => 'The Harrod-Domar model is built on the relationship between savings, capital, and the capital-output ratio to determine the rate of economic growth.',
                'options' => [
                    ['label' => 'a', 'text' => 'Harrod-Domar growth model', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Rostow stage growth model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Steady state growth model', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Karl Marx theory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of data can require data frequency at which the data are collected?', 'answer' => 'Time series data', 'explanation' => 'Time series data is a sequence of data points recorded at specific intervals (daily, monthly, yearly), making the frequency of collection a critical defining characteristic.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cross sectional data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Panel data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Time series data', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Pooled Cross Section data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is not true about the nature of the cost curves and their relationships?', 'answer' => 'The minimum point of the ATC curve occurs to the left of the minimum point of AVC', 'explanation' => 'In microeconomic theory, the minimum point of the Average Total Cost (ATC) curve always occurs to the RIGHT of the minimum point of the Average Variable Cost (AVC) curve because ATC includes AFC, which continues to fall as output increases.',
                'options' => [
                    ['label' => 'a', 'text' => 'As AFC approaches asymptotically close to the horizontal axis, AVC approaches ATC asymptotically', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'AVC, ATC, and MC curves first decline, reach a minimum point, and then rise', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The minimum point of the ATC curve occurs to the left of the minimum point of AVC', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'MC equals both AVC and ATC when these curves attain their minimum values', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Suppose Ato Gurmesa wants to allocate his limited resources to two different enterprises, which economic principles should Ato Gurmesa follows?', 'answer' => 'The law of equimarginal returns', 'explanation' => 'The Law of Equimarginal Returns states that resources should be allocated such that the marginal return from the last unit of resource spent on each enterprise is equal, maximizing total profit.',
                'options' => [
                    ['label' => 'a', 'text' => 'The law of comparative advantage', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The law of equimarginal returns', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The principles of fixed and variable cost', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The law of variable proportions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The comprehensive and systematic assessment of all aspects of the proposed project is called:', 'answer' => 'Project appraisal', 'explanation' => 'Project appraisal is the thorough review of a project proposal (technical, financial, social, and economic) before an investment decision is made.',
                'options' => [
                    ['label' => 'a', 'text' => 'Project appraisal', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Project preparation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Project implementation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Project identification', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Suppose that country A has an increase capital output ratio (ICOR) of 5 and has a saving rate of 15%, if the current GDP of this country is birr 100000 by following the theories of Harrod-Domar Growth Model, what will be the next year GDP of this country?', 'answer' => 'Birr 103000', 'explanation' => 'Growth Rate (g) = Savings Rate (s) / ICOR. Here, g = 15% / 5 = 3%. Next year GDP = Current GDP * (1 + g) = 100,000 * 1.03 = 103,000.',
                'options' => [
                    ['label' => 'a', 'text' => 'Birr 130000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Birr 50000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Birr 103000', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Birr 20000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is true about primary source of data?', 'answer' => 'Data not yet analyzed and interpreted by somebody else', 'explanation' => 'Primary data is collected "first-hand" for a specific research purpose and has not yet been processed, analyzed, or interpreted by others.',
                'options' => [
                    ['label' => 'a', 'text' => 'Not reliable as compared to secondary data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'First hand data and necessarily collected by researcher himself', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data not yet analyzed and interpreted by somebody else', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Most of the time it has a problem of out dated', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The Lorenz curve shows:', 'answer' => 'Income concentration relative to a 45-degree line.', 'explanation' => 'The Lorenz curve plots the cumulative percentage of total income received against the cumulative percentage of recipients. The 45-degree line represents perfect equality; the area between that line and the curve indicates the degree of income concentration.',
                'options' => [
                    ['label' => 'a', 'text' => 'The poorest income shares fall in the early stages of growth.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Patterns of poverty between developed and developing countries.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Income concentration relative to a 45-degree line.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The change in GDP per capita over time.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is true about strategy of balanced growth theory?', 'answer' => 'Investment takes place simultaneously in all sectors of the national economy.', 'explanation' => 'Balanced growth theory (advocated by Ragnar Nurkse) suggests that to break the "vicious circle of poverty," a country must invest simultaneously in a wide range of industries so they can provide markets for each other.',
                'options' => [
                    ['label' => 'a', 'text' => 'Investment takes place simultaneously in all sectors of the national economy.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'This idea has been developed and elaborated by Albert Hirschman.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Investment should be made in selected sectors rather than simultaneously in all sectors.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Balanced growth strategies are highly applicable in under developed countries.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In linear programming model, unbounded solution means a solution that is:', 'answer' => 'Infinite', 'explanation' => 'An unbounded solution occurs when the objective function can be increased (or decreased) indefinitely without violating any constraints, meaning the optimal value is infinite.',
                'options' => [
                    ['label' => 'a', 'text' => 'Infeasible', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unique', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Infinite', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Degenerate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The following are the conditions of monopolistic competitive market structure except:', 'answer' => 'Commodity produced is homogenous', 'explanation' => 'In monopolistic competition, products are differentiated (non-homogeneous). Homogeneous products are a characteristic of perfect competition.',
                'options' => [
                    ['label' => 'a', 'text' => 'There are many buyers and many consumers in a given market', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The goal of the firm is profit maximization, both in the short run and in the long run.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'There is free entry and exit in the group', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Commodity produced is homogenous', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the given research design a list containing all such sampling unit is known as;', 'answer' => 'Sample frame', 'explanation' => 'A sampling frame is the actual list of individuals or units from which the sample is drawn (e.g., a telephone directory or a student registry).',
                'options' => [
                    ['label' => 'a', 'text' => 'Sample size', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Census', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sample frame', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Population', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The strategy that involves policies designed to exploit natural comparative advantage by increasing production of a few export goods most closely related to the country\'s resource base is known as:', 'answer' => 'Export promotion', 'explanation' => 'Export promotion focuses on producing goods for the international market where the country holds a comparative advantage, often starting with primary or resource-based commodities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Free trade', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Export promotion', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Trade agreement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Import substitution', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are the common roles of livelihood interventions except:', 'answer' => 'Increases environmental impact', 'explanation' => 'Livelihood interventions aim to improve wellbeing, promote sustainable agriculture, and assert rights; increasing negative environmental impact is generally the opposite of their intended goal.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increases environmental impact', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Promotion of irrigated agriculture', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Asserts the rights of the people', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Supports animal husbandry', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the total sum of squares (SST) in a regression equation is 100, and the sum of squares Errors (SSE) is 74. Then, what is the regression sum of squares (SSR)?', 'answer' => '26', 'explanation' => 'The identity is SST = SSR + SSE. Therefore, SSR = SST - SSE = 100 - 74 = 26. (Note: While the calculation results in 26, answer choice "a" is 36. This may be a typo in the original exam source, but mathematically SSR=26).',
                'options' => [
                    ['label' => 'a', 'text' => '36', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '26', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '174', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '64', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a simple regression model Y is a dependent variable, X is the independent variable and the coefficient of correlation between Y and X is assumed to be 0.5. Then, which one of the following alternatives is correct?', 'answer' => '25% of the variation in Y is explained by X.', 'explanation' => 'The coefficient of determination ($R^2$) explains the variation. $R^2 = r^2$. So, $0.5^2 = 0.25$, or 25%.',
                'options' => [
                    ['label' => 'a', 'text' => '25% of the variation in Y is explained by X.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '50% of the variation in Y is explained by X.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '0.25% of the variation in Y is explained by X.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '0.5% of the variation in Y is explained by X.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Harrod-Domar model, its assumed that the elasticity of substitution between capital and labor is:', 'answer' => 'Zero', 'explanation' => 'The Harrod-Domar model assumes a fixed-proportions production function (L-shaped isoquants), meaning capital and labor are used in fixed ratios and cannot be substituted for one another (Elasticity = 0).',
                'options' => [
                    ['label' => 'a', 'text' => 'Infinite', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Between zero and one', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'One', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Zero', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The invisible hand may fail for the following reasons except:', 'answer' => 'Enough and complete information', 'explanation' => 'Market failure occurs due to public goods, externalities, or lack of competition. "Enough and complete information" is a condition for market efficiency, not failure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Public Goods', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lack of Competition', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Externalities', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Enough and complete information', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A tax of 50 dollar per unit of imported soil fertilizers is an example of a (an):', 'answer' => 'Specific tariff', 'explanation' => 'A specific tariff is a fixed fee levied on one unit of an imported good (e.g., $50 per ton or per unit), regardless of the goods value.',
                'options' => [
                    ['label' => 'a', 'text' => 'Effective tariff', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Specific tariff', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Compound tariff', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ad valorem tariff', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All of the following are the major advantages of an international joint venture except:', 'answer' => 'Operating at diseconomy of scale output levels', 'explanation' => 'Diseconomies of scale represent an increase in long-term average costs, which is a disadvantage, not an advantage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Operating at diseconomy of scale output levels', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Prevention protectionism against imports', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Establishing work rules promoting higher labor productivity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sharing research and development costs among corporations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The policy relates to the taxation, expenditure and borrowing of the government is known as:', 'answer' => 'Fiscal policy', 'explanation' => 'Fiscal policy is the use of government spending and taxation to influence the economy. Monetary policy, by contrast, is managed by central banks.',
                'options' => [
                    ['label' => 'a', 'text' => 'Taxation policy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Income policy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monetary policy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fiscal policy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Agricultural products marketing are best described as the link between:', 'answer' => 'The farm and non-farm sectors', 'explanation' => 'Marketing acts as the bridge between the farm (production) and non-farm sectors (processing, distribution, and consumption).',
                'options' => [
                    ['label' => 'a', 'text' => 'Consumers and intermediaries', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The farm and non-farm sectors', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Farmers and consumers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Farmers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not the key problem of Agricultural marketing in Ethiopia?', 'answer' => 'Adequate infrastructural facilities', 'explanation' => 'Adequate infrastructure would be a solution. The actual problems are "inadequate" infrastructure, financing, and storage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inadequate financing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Inadequate storage facilities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Adequate infrastructural facilities', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Poor handling, packing and processing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A farm equipment with a cost of birr 450000, has an estimated salvage value of birr 30000 and an estimated life of 4 years. It is to be depreciated by the straight-line method. What is the amount of depreciation for the first full year?', 'answer' => 'Birr 105000', 'explanation' => 'Calculation: (Cost - Salvage Value) / Life = (450,000 - 30,000) / 4 = 420,000 / 4 = 105,000.',
                'options' => [
                    ['label' => 'a', 'text' => 'Birr 120000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Birr 112500', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Birr 105000', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Birr 111500', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is undertaken to determine the attractiveness of a proposed investment to farmers and to other participants, including the society as a whole?', 'answer' => 'Project preparation analysis', 'explanation' => 'Project preparation and analysis (or specifically social cost-benefit analysis) evaluates the impact of an investment on all stakeholders and society.',
                'options' => [
                    ['label' => 'a', 'text' => 'Farm investment analysis', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project preparation analysis', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Stakeholder analysis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Problem analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The graphical relationship between the price level and the amount of real GDP that businesses will offer for sale is applies to:', 'answer' => 'Aggregate supply curve', 'explanation' => 'The Aggregate Supply (AS) curve shows the total quantity of goods and services that firms are willing and able to produce and sell at every given price level.',
                'options' => [
                    ['label' => 'a', 'text' => 'Investment supply curve', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Investment demand curve', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Aggregate demand curve', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Aggregate supply curve', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The IS curve is explicitly shift up and to the right, when which of the following occurs?', 'answer' => 'An increase in both government purchases and the expected future marginal product of capital.', 'explanation' => 'The IS curve represents goods market equilibrium. It shifts right when autonomous spending increases, such as an increase in government purchases or an increase in investment (driven by higher expected marginal product of capital).',
                'options' => [
                    ['label' => 'a', 'text' => 'A decrease in both corporate taxes and the expected future marginal product of capital.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'An increase in both government purchases and the expected future marginal product of capital.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'An increase in both government purchases and corporate taxes.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An increase in the expected future marginal product of capital and a decrease in expected future output.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not an example of a macroeconomic aggregate?', 'answer' => 'Quantity demand and supply', 'explanation' => 'Quantity demanded and supplied refers to individual markets (microeconomics), whereas inflation, unemployment, and price levels describe the whole economy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Inflation rate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unemployment rate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Quantity demand and supply', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'General price level', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are most likely to reflect when the Lorenz curve is closer to the line of equality?', 'answer' => 'The smaller income inequality', 'explanation' => 'The closer the Lorenz curve is to the 45-degree line of equality, the more equal the income distribution is (smaller income inequality).',
                'options' => [
                    ['label' => 'a', 'text' => 'The relative similar in income equality', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The higher income inequality', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The smaller income inequality', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The Gini coefficient is higher', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An alternative which satisfies all constraints of the model is called:', 'answer' => 'Feasible solution', 'explanation' => 'In optimization and linear programming, a feasible solution is any set of values that satisfies all specified constraints.',
                'options' => [
                    ['label' => 'a', 'text' => 'Infeasible solution', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Constraints', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Feasible solution', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Objective function', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How many methods of measuring national income?', 'answer' => '3', 'explanation' => 'There are three standard methods: The Product (Value Added) Method, the Income Method, and the Expenditure Method.',
                'options' => [
                    ['label' => 'a', 'text' => '2', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '3', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '1', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '4', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a basic activity of farming system research?', 'answer' => 'Increasing and encouraging the inefficiency use of resources', 'explanation' => 'Farming system research aims for efficiency and sustainability; encouraging "inefficiency" contradicts the fundamental goals of agricultural research.',
                'options' => [
                    ['label' => 'a', 'text' => 'Problem identification and development of research base', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Target and research area selection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Planning on-farm research', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increasing and encouraging the inefficiency use of resources', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If "δ" is the potential social average productivity and I is net investment, then ΔY Potential output in Domar model is given by:', 'answer' => 'δI', 'explanation' => 'In the Domar model, the supply-side (potential output) change is calculated as the product of the social average productivity of investment and the net investment.',
                'options' => [
                    ['label' => 'a', 'text' => 'δI', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'δ / I', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '2I / δ', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '2δ / I', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following not the direct effects of an export subsidy for the home economy?', 'answer' => 'The home nation\'s export revenues will decrease', 'explanation' => 'An export subsidy typically increases the volume of exports. While it may worsen terms of trade, it is intended to increase, not decrease, total export revenue.',
                'options' => [
                    ['label' => 'a', 'text' => 'The home nation\'s terms of trade is worsened', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increasing sales and employment opportunities of the society', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The home nation\'s export revenues will decrease', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Consumers in the exporting nation suffer as the international terms of trade moves against them', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a goal of farming system approach?', 'answer' => 'Maintain ecological balance', 'explanation' => 'Maintaining ecological balance and long-term sustainability are core pillars of the farming systems approach.',
                'options' => [
                    ['label' => 'a', 'text' => 'Substitute organic food items with inorganic one', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Keep and encourage the dependency on food aid', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Treat all farm system with similar management style', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Maintain ecological balance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A constructed or designed model is said to be good when:', 'answer' => 'It is capable of being modified quickly and effectively', 'explanation' => 'A robust model should be flexible and capable of being modified as new data or conditions arise without losing its core analytical value.',
                'options' => [
                    ['label' => 'a', 'text' => 'It represents the system with which it is concerned as inaccurately', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is complex and so as to be difficult to understood', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is compromise with any of the critical elements of the system', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is capable of being modified quickly and effectively', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true about the parameters of an econometric model?', 'answer' => 'It describes the strength of the relationship between the dependent variable and independent variables.', 'explanation' => 'Parameters (like coefficients) quantify the relationship and strength between the independent variables and the dependent variable.',
                'options' => [
                    ['label' => 'a', 'text' => 'It refers to the predictions that can be made using the model.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It describes the strength of the relationship between the dependent variable and independent variables.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'It indicates unobserved factors affecting the variable being studied.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It refers to the explanatory variables included in the model.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not a correction measure taken by the government to correct market failure?', 'answer' => 'Trade restriction', 'explanation' => 'While taxes, subsidies, regulations, and public goods are used to correct internal market failures (like externalities), trade restrictions are typically used for protectionism rather than correcting market inefficiency.',
                'options' => [
                    ['label' => 'a', 'text' => 'Imposed taxes and subsidies', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Trade restriction', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Government regulation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Expanding public good by the government', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the formula to calculate gross profit?', 'answer' => 'Revenue - cost of goods sold', 'explanation' => 'Gross profit is determined by subtracting the direct costs of producing goods (COGS) from the total sales revenue.',
                'options' => [
                    ['label' => 'a', 'text' => 'Gross profit - operating expenses', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Gross profit / revenue', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Net profit / revenue', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Revenue - cost of goods sold', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following valuation methods is commonly applied to variations in housing prices that reflect the value of local environmental attributes?', 'answer' => 'Hedonic price methods', 'explanation' => 'Hedonic pricing is a model that identifies price factors according to the premise that price is determined both by internal characteristics and external factors (like air quality or proximity to parks).',
                'options' => [
                    ['label' => 'a', 'text' => 'Hedonic price methods', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Choice experiment methods', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Contingent valuation methods', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Travel cost methods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not an importance of primary source of data?', 'answer' => 'Cost effective', 'explanation' => 'Primary data collection (surveys, interviews) is typically more expensive and time-consuming than using secondary data, making "cost-effective" an incorrect descriptor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Effective for solution of current issue', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Present new research', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Original conclusion based on own survey', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cost effective', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following one is not true about assumptions of the linear programming model?', 'answer' => 'Variables can take on any value within a given feasible range', 'explanation' => 'Linear programming often assumes "Divisibility," but many real-world problems require "Integrality" (variables must be whole numbers). In a strict LP model, the assumption is that variables are continuous, but choice C is often the "not true" distractor in the context of model limitations.',
                'options' => [
                    ['label' => 'a', 'text' => 'The parameter values are known with certainty', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The objective function and constraints exhibit constant returns to scale', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Variables can take on any value within a given feasible range', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'There are no interactions between the decision variables', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In short-run level of output, the firm is optimum when:', 'answer' => 'Either maximizing total profits or minimizing total losses', 'explanation' => 'A firm reaches its optimum by either maximizing its total profits or, if market conditions are poor, minimizing its total losses (provided it covers variable costs).',
                'options' => [
                    ['label' => 'a', 'text' => 'Maximizing total profits', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maximizing profits per unit', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Either maximizing total profits or minimizing total losses', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Minimizing total losses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The IS curve represents the ____, while the LM curve represents the ____, respectively', 'answer' => 'Goods and services market; money market', 'explanation' => 'The IS (Investment-Savings) curve represents equilibrium in the goods and services market, while the LM (Liquidity preference-Money supply) curve represents the money market.',
                'options' => [
                    ['label' => 'a', 'text' => 'Foreign exchange market; bond market', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Foreign exchange market; money market', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Goods and services market; money market', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Goods and services market; foreign exchange market', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Why sustainable livelihood framework is needed, because it:', 'answer' => 'Provides a holistic overview of different elements in development', 'explanation' => 'The framework is designed to provide a holistic, multi-dimensional view of the factors that constrain or enhance livelihood opportunities, especially for the poor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Makes the institution must survive exactly in the same form.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assesses the effectiveness of existing efforts to expand poverty.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Provides a holistic overview of different elements in development', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Understands and analyzes the livelihoods of the rich.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sustainable agriculture is aims to:', 'answer' => 'Reduces purchased production inputs', 'explanation' => 'A primary goal of sustainable agriculture is to reduce the reliance on external, non-renewable, or chemical-heavy purchased inputs in favor of on-farm ecological processes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Degrades soil fertility', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Accelerates the use of non-renewable resources', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Neglects the utilization of on-farm inputs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reduces purchased production inputs', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The formula for calculating simple multiplier is:', 'answer' => '1 / (1 - MPC)', 'explanation' => 'The simple Keynesian multiplier is calculated as 1 divided by (1 minus the Marginal Propensity to Consume), which is also equivalent to 1/MPS.',
                'options' => [
                    ['label' => 'A', 'text' => '1 / (1 - MPC)', 'is_correct' => 1],
                    ['label' => 'B', 'text' => '1 / (1 - MPC) = MPS', 'is_correct' => 0],
                    ['label' => 'C', 'text' => '1 / (1 - MPS)', 'is_correct' => 0],
                    ['label' => 'D', 'text' => '1 / (MPC + MPS)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The continuity assumption of linear programming implies:', 'answer' => 'Any value within a given feasible range', 'explanation' => 'Continuity (or divisibility) assumes that decision variables can take on any fractional value within the feasible range, rather than being restricted to integers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Any value within a given feasible range', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Constant returns to scale', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Additively', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Certainty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following correctly identifies an advantage of using adjusted R² over R²?', 'answer' => 'The penalty of adding new independent variables is better understood through adjusted R² than R²', 'explanation' => 'Adjusted R² accounts for the number of predictors in a model; unlike R², it only increases if the new variable improves the model more than would be expected by chance.',
                'options' => [
                    ['label' => 'a', 'text' => 'The penalty of adding new independent variables is better understood through adjusted R² than R²', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Adjusted R² corrects the bias in R²', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The adjusted R² can be calculated for models having logarithmic functions while R² cannot', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Adjusted R² is easier to calculate than R²', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Indigenous technical knowledge is the knowledge that is:', 'answer' => 'Adapted to local culture and environment', 'explanation' => 'Indigenous knowledge is characterized by being locally rooted, culturally specific, and adapted to the specific environmental conditions of a community over generations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Developed in short period of time', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Often tested in short period of use', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Lays emphasis on maximizing profit rather than minimizing risks', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Adapted to local culture and environment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following tool is not used to manage environmental problem?', 'answer' => 'Soil degradation', 'explanation' => 'Environmental Impact Assessment, waste management, and recycling are active management strategies; soil degradation is a problem itself, not a tool for management.',
                'options' => [
                    ['label' => 'a', 'text' => 'Environmental impact assessment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Soil degradation', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Waste management', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reusing and recycling methods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a researcher might interview all the members of his lasting sample at one-month intervals throughout the campaign, which type of longitudinal survey is appropriate?', 'answer' => 'A panel survey', 'explanation' => 'A panel survey involves collecting data from the exact same sample of individuals (the "panel") at multiple points over time.',
                'options' => [
                    ['label' => 'a', 'text' => 'A panel survey', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'A cohort survey', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A cross-sectional survey', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A trend survey', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the cash income obtained from a farm is birr 10000 and total Variable/operating expenses is birr 5000, what is the net operating income of the farm?', 'answer' => 'Birr 5000', 'explanation' => 'Net Operating Income = Total Income - Operating Expenses. 10,000 - 5,000 = 5,000.',
                'options' => [
                    ['label' => 'a', 'text' => 'Birr 7500', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Birr 15000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Birr 5000', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Birr 50000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following alternative shows if β-hat is unbiased estimator of the true parameter β?', 'answer' => 'E(β-hat) = β', 'explanation' => 'An estimator is unbiased if its expected value is equal to the true population parameter.',
                'options' => [
                    ['label' => 'A', 'text' => 'E(β-hat) = β', 'is_correct' => 1],
                    ['label' => 'B', 'text' => 'E(β-hat) ≠ β', 'is_correct' => 0],
                    ['label' => 'C', 'text' => 'E(β-hat) ≥ β', 'is_correct' => 0],
                    ['label' => 'D', 'text' => 'E(β-hat) ≤ β', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A good or a service or a resource is non-rival if only if:', 'answer' => 'Its use by one person does not decrease the quantity available for someone else', 'explanation' => 'Non-rivalry means that one person’s consumption of a good does not reduce the amount available for others to consume (e.g., national defense or a digital image).',
                'options' => [
                    ['label' => 'a', 'text' => 'It is not possible to prevent someone from enjoying the benefit.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Its use by one person does not decrease the quantity available for someone else', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Its use by one person decreases the quantity available for someone else.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is possible to prevent someone from enjoying the benefit of it.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are a part of flow resource except:', 'answer' => 'Land', 'explanation' => 'Flow resources (like sunshine or wind) are renewed naturally and are not depleted. Land is generally considered a "stock" or fixed resource in this context.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fertilizer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Machinery', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sunshine', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Land', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Suppose a bank lends 10000 Birr for a project at 5% interest rate. The project owner is supposed to repay the principal & interest rate after 2 years. How much the owner will have to pay at the end of 2 years?', 'answer' => '11025 birr', 'explanation' => 'Using compound interest: A = P(1 + r)^n. A = 10000(1 + 0.05)^2 = 10000(1.1025) = 11,025 Birr.',
                'options' => [
                    ['label' => 'a', 'text' => '12025 birr', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '10000 birr', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '11025 birr', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '20000 birr', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about the assumption of short run production analysis?', 'answer' => 'All inputs are variable', 'explanation' => 'In short-run production analysis, at least one input (usually capital or land) is fixed, while others are variable. Saying "all inputs are variable" describes the long run.',
                'options' => [
                    ['label' => 'a', 'text' => 'Limited substitution between inputs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All inputs are variable', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Constant technology', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Perfect divisibility of inputs and outputs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following approach is used to describe the benefits and costs measured at world price to reflect the true opportunity cost of outputs and inputs?', 'answer' => 'Little-Mirrlees approach', 'explanation' => 'The Little-Mirrlees approach uses world prices (border prices) as the shadow prices for tradable goods to reflect their true opportunity cost in international trade.',
                'options' => [
                    ['label' => 'a', 'text' => 'UNIDO approach', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project planning approach', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Project appraisal approach', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Little-Mirrlees approach', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following types of a duty is imposed on a commodity at the time of its leaving the national border?', 'answer' => 'Export duty', 'explanation' => 'An export duty is a tax imposed by the government on goods when they are shipped out of the country.',
                'options' => [
                    ['label' => 'a', 'text' => 'Import duty', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Export duty', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Specific Duty', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sliding Scale Duty', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If a constraint when plotted on a graph doesn’t form part of the boundary making the feasible region of the problem, that constraint is said to be:', 'answer' => 'Redundant', 'explanation' => 'A redundant constraint is one that does not restrict the feasible region; the region remains the same even if the constraint is removed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Non-binding', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Binding', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Redundant', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Surplus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a feasible effect of international trade on the market economy of a country?', 'answer' => 'Monopoly in the home market becomes an oligopoly in the world market.', 'explanation' => 'International trade increases competition; a firm that is a monopoly in its home country often becomes an oligopolist when it enters the larger, more competitive world market.',
                'options' => [
                    ['label' => 'a', 'text' => 'Purely competitive firm in the home market becomes an oligopolistic.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Purely competitive firm in the home market becomes a monopolistic.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monopoly in the home market becomes an oligopoly in the world market.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Oligopoly in the home market becomes a monopoly in the world market.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one the following is not the major objectives of macroeconomics study?', 'answer' => 'Encouraging unemployment', 'explanation' => 'Macroeconomics aims to reduce unemployment (full employment). Encouraging unemployment is the opposite of a macroeconomic policy goal.',
                'options' => [
                    ['label' => 'a', 'text' => 'Maintaining stable price', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encouraging unemployment', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Attaining economic growth', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Achieving Healthy of balance of payment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is false about partial budgeting?', 'answer' => 'It is adopted when drastic changes in the existing organization are contemplated', 'explanation' => 'Partial budgeting is used for minor modifications or small changes on a farm. Drastic changes require "whole-farm budgeting.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is adopted when drastic changes in the existing organization are contemplated', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Adopted when minor changes are introduced on the farm', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is used to calculate expected change in profit for a proposed minor modification', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Considers few or only two alternatives', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a basic feature of perfect competition?', 'answer' => 'There is a barrier to entry and exit', 'explanation' => 'Perfect competition is characterized by "freedom of entry and exit." Barriers to entry are features of monopolies or oligopolies.',
                'options' => [
                    ['label' => 'a', 'text' => 'Factors of production are perfectly mobile', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The products are homogenous', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'There is a barrier to entry and exit', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'There must be a large number of buyers and sellers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Entrepreneurs will have no tendency to expand or contract output and employment when:', 'answer' => 'AD=AS', 'explanation' => 'In macroeconomic equilibrium, where Aggregate Demand (AD) equals Aggregate Supply (AS), there is no pressure on firms to change production levels.',
                'options' => [
                    ['label' => 'a', 'text' => 'AD=AS', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'AD', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'AD>AS', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'AS>AD', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the econometric equation of wage function, W^ = 30 + 0.5 experiences + 0.4 education. What is the value of wage; if experiences and education level of a person are 5 and 15 years, respectively?', 'answer' => '38.5', 'explanation' => 'W = 30 + (0.5 * 5) + (0.4 * 15) = 30 + 2.5 + 6 = 38.5.',
                'options' => [
                    ['label' => 'a', 'text' => '38.5', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '20.5', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '39.5', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '21.5', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In perfect input markets, the firm is in equilibrium when it:', 'answer' => 'Chooses the input combination at which the MRTS is equal to the ratio of factor prices.', 'explanation' => 'Firm equilibrium in input markets occurs where the Marginal Rate of Technical Substitution (MRTS) equals the ratio of the factor (input) prices (w/r).',
                'options' => [
                    ['label' => 'a', 'text' => 'Chooses the input combination at which the MRTS is greater than the ratio of factor prices.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Chooses the input combination at which the MRTS is equal to the ratio of product prices.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Chooses the input combination at which the MRTS is less than the ratio of factor prices.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Chooses the input combination at which the MRTS is equal to the ratio of factor prices.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about the importance of farm budgeting?', 'answer' => 'It discourages the farm manager refines his ideas to make more decisions', 'explanation' => 'Budgeting is a planning tool meant to encourage and refine decision-making; it does not "discourage" a manager from making decisions.',
                'options' => [
                    ['label' => 'a', 'text' => 'It discourages the farm manager refines his ideas to make more decisions', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It assists the farm manager to select factors of production more wisely.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It provides an excellent learning device on how to organize and reorganize farms', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It makes farm manager to think more accurately, plan more carefully and completely.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Creating employment opportunities and considering gender issue is an example of:', 'answer' => 'Social aspect', 'explanation' => 'Employment and gender equality are social indicators used in project analysis to measure the impact on the community and human welfare.',
                'options' => [
                    ['label' => 'a', 'text' => 'Economic aspect', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Institutional aspect', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Financial aspect', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Social aspect', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A market structure in which there is a single seller in a market is applied in:', 'answer' => 'Monopoly', 'explanation' => 'A monopoly is defined by a single seller who has total control over the supply of a product or service.',
                'options' => [
                    ['label' => 'a', 'text' => 'Monopolistic competition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Monopoly', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Perfect market competition', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Oligopoly', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of a market opportunity?', 'answer' => 'Launch of a new product line', 'explanation' => 'A market opportunity is a positive external factor, such as launching a new product line to meet consumer needs. Others listed are threats or negative trends.',
                'options' => [
                    ['label' => 'a', 'text' => 'Launch of a new product line', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Decreasing demand for the product', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Increasing competition in the industry', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Economic recession', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Suppose that there are four projects; namely Project A, Project B, Project C and Project D, and the net present value of each project is 50 million birr, 30 million birr, 65 million birr and 80 million birr, respectively. Then, which project is more acceptable and desirable project?', 'answer' => 'Project D', 'explanation' => 'When using Net Present Value (NPV), the project with the highest positive value is the most desirable. Project D has the highest NPV at 80 million.',
                'options' => [
                    ['label' => 'a', 'text' => 'Project A', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Project C', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Project D', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Project B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A livelihood is sustainable when it can;', 'answer' => 'Cope with, and recover from stress and shocks', 'explanation' => 'Sustainability in livelihoods refers to resilience—the ability to cope with and recover from external stresses and shocks without depleting the resource base.',
                'options' => [
                    ['label' => 'a', 'text' => 'Affect the benefits of future generations', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Increase natural resource depletion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Undermine the natural resource base', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cope with, and recover from stress and shocks', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the necessary condition for markets to produce efficient allocation of natural resources?', 'answer' => 'Well-defined property rights', 'explanation' => 'According to the Coase Theorem, well-defined property rights are essential for markets to solve externalities and allocate resources efficiently.',
                'options' => [
                    ['label' => 'a', 'text' => 'Existence of externalities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The presences of public goods', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Well-defined property rights', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Lack of market for environmental services', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When is pollution damaged is occur?', 'answer' => 'If emissions exceed the absorptive capacity of the environment', 'explanation' => 'Environmental damage from pollution occurs when the rate of emissions exceeds the environment’s natural "absorptive capacity" to break down or neutralize those wastes.',
                'options' => [
                    ['label' => 'a', 'text' => 'High absorptive capacity of the environment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'If emissions exceed the absorptive capacity of the environment', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'There is low concentration of pollutant enter to the environment', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'High amount of waste material absorbed by the environment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are a primary source of data except:', 'answer' => 'Interpreted and reported data', 'explanation' => 'Interpreted and reported data is considered "Secondary Data" because it has already been processed by someone else. Surveys, observations, and experience are primary sources.',
                'options' => [
                    ['label' => 'a', 'text' => 'Interpreted and reported data', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The result of survey', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Information come from personal experience', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Original information by observation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not a reason why the aggregate demand curves slope downward?', 'answer' => 'The classical monetary neutrality effect', 'explanation' => 'Classical monetary neutrality suggests changes in money supply don\'t affect real variables in the long run; it does not explain the downward slope of the AD curve. The Wealth, Interest Rate, and Exchange Rate effects are the three primary reasons AD slopes down.',
                'options' => [
                    ['label' => 'a', 'text' => 'The wealth effect', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The classical monetary neutrality effect', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The interest rate effect.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The exchange rate effect', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When the law of diminishing returns (LDRs) begins to operate, the total variable cost begins to:', 'answer' => 'Rise at an increasing rate', 'explanation' => 'When diminishing returns set in, each additional unit of output requires more input than the previous one, causing Total Variable Cost to rise at an increasing rate.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rise at an increasing rate', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Fall at a decreasing rate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fall at an increasing rate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rise at a decreasing rate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Indirect use value is also known as:', 'answer' => 'Function value', 'explanation' => 'Indirect use values are derived from ecosystem services that support human life (like water purification or carbon sequestration), often called functional values.',
                'options' => [
                    ['label' => 'a', 'text' => 'Extractive value', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bequest value', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Function value', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Option value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the best measure of economic growth of a country?', 'answer' => 'Gross domestic product', 'explanation' => 'Real GDP (Gross Domestic Product) is the standard metric used to measure the increase in the market value of goods and services produced by an economy over time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Net revenue', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Gross domestic product', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'National income', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'National saving', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a research proposal, which section justifies the blueprint for fulfilling research objectives and answering research questions?', 'answer' => 'Sampling design', 'explanation' => 'The sampling and research design serves as the technical blueprint or plan that outlines how data will be collected and analyzed to meet objectives.',
                'options' => [
                    ['label' => 'a', 'text' => 'Objective of the study', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sampling design', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Scope of the study', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Result of the study', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Tolerance and Variance Inflation Factors (VIF) are used for detecting the problem of:', 'answer' => 'Multicollinearity', 'explanation' => 'VIF measures how much the variance of an estimated regression coefficient is increased due to collinearity between predictor variables.',
                'options' => [
                    ['label' => 'a', 'text' => 'Non-normality', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Multicollinearity', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Autocorrelation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Heteroscedasticity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the short run, average cost and marginal cost curves intersect at the point where:', 'answer' => 'Average cost is minimum', 'explanation' => 'Mathematically, the Marginal Cost (MC) curve always passes through the minimum point of the Average Total Cost (ATC) and Average Variable Cost (AVC) curves.',
                'options' => [
                    ['label' => 'a', 'text' => 'Marginal cost is minimum', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Average cost is minimum', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Average cost is maximum', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Marginal cost is maximum', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is applied to examine the reasons and the effects of trade restrictions?', 'answer' => 'Commercial policy', 'explanation' => 'Commercial policy (or trade policy) refers to the regulations and agreements that control imports and exports, including tariffs and quotas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fiscal policy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Financial policy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Licensing policy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Commercial policy', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following market orientations is centered on quality to increase the price of the product?', 'answer' => 'Product orientation', 'explanation' => 'Product orientation focuses on continuous product improvement and quality, under the assumption that customers will favor products of the highest quality and performance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sales orientation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Social orientation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Product orientation', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Production orientation', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'topic_id' => 1, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
