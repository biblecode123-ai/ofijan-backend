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
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "In the case of maximization problem, the optimal point corresponds to the corner point at which the objective function has:", 'answer' => "c", 'explanation' => "Linear Programming: The corner-point theorem states that if an optimal solution exists, it must occur at one of the vertices (corner points) of the feasible region.",
                'options' => [
                    ['label' => 'a', 'text' => "A Minimum Value", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Negative Value", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "A Maximum Value", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Zero Value", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "To increase economic growth the government is most likely to applies:", 'answer' => "a", 'explanation' => "Macroeconomics: Promoting investment is a primary tool for shifting the Long-Run Aggregate Supply (LRAS) curve to the right, fostering long-term growth.",
                'options' => [
                    ['label' => 'a', 'text' => "Provide incentives to invest", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Provide incentives to save", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Increase interest rates", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Increase taxation rates", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The costs that can be varied flexibly as conditions change is called:", 'answer' => "d", 'explanation' => "Microeconomics: Variable costs fluctuate based on production volume, unlike fixed costs which remain constant regardless of output levels.",
                'options' => [
                    ['label' => 'a', 'text' => "Fixed cost", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Explicit cost", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Implicit cost", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Variable cost", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The economic optimum of production is reached when:", 'answer' => "c", 'explanation' => "Production Economics: The economic optimum occurs where profit is maximized, which is specifically the point where Marginal Revenue (MR) equals Marginal Cost (MC).",
                'options' => [
                    ['label' => 'a', 'text' => "The marginal revenue is greater than marginal cost", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Total cost is equal to the total revenue", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The profit is maximum value", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The marginal cost is less than marginal revenue", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "What types of methods better to use in order to reducing marketing costs of farm products?", 'answer' => "a", 'explanation' => "Agri-Marketing: Competitive markets reduce \"marketing margins\" by forcing efficiency in the supply chain from farm gate to consumer.",
                'options' => [
                    ['label' => 'a', 'text' => "Increasing the competition in marketing of farm products.", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Increasing profits in marketing at various stages.", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Rising the risks adopting hedging.", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Decreasing the volume of business.", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is not true about the properties of Iso-quants?", 'answer' => "d", 'explanation' => "Microeconomics: A fundamental property of isoquants is that they can never intersect, as each curve represents a unique, constant level of output.",
                'options' => [
                    ['label' => 'a', 'text' => "Isoquants are drawn convex to the origin", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Isoquants have a negative slope", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The curve for lying above and right of another show higher level of output", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Isoquants curves can intersect each other", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "If the error term is correlated with any of the independent variables, the OLS estimators are:", 'answer' => "b", 'explanation' => "Econometrics: This condition is known as endogeneity. It violates the OLS assumptions, leading to results that are neither accurate (biased) nor reliable in large samples (inconsistent).",
                'options' => [
                    ['label' => 'a', 'text' => "Unbiased and inconsistent", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Biased and inconsistent", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Biased and consistent", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Unbiased and consistent", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "How do you differentiate your product to gain competitive advantage?", 'answer' => "d", 'explanation' => "Agri-Business Strategy: Product differentiation is achieved by providing unique value or features that competitors do not offer, allowing for price premiums.",
                'options' => [
                    ['label' => 'a', 'text' => "Through repetitive advertising of your product.", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Providing special offerings to your customers on holidays.", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "By appointing good sales staff members.", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "By offering customers, no one else provides them.", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which one of the following is used to identify all benefits and costs of a project?", 'answer' => "d", 'explanation' => "Project Analysis: Project analysis (Cost-Benefit Analysis) is the systematic tool used to appraise the social or financial viability of an investment.",
                'options' => [
                    ['label' => 'a', 'text' => "Project planning", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Project", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Program", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Project analysis", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which one of the following is not the main concerned area Environmental economics?", 'answer' => "a", 'explanation' => "Environmental Economics: While natural resources are related, standard Environmental Economics focuses more on externalities and regulation (Options B, C, D) rather than general resource marketing.",
                'options' => [
                    ['label' => 'a', 'text' => "The production, management, marketing and use of natural resources.", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "The appropriate ways of regulating economic activities.", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The significance of the environment to the economy.", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The impact of the economy on the environment.", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The national bank manager has announced that it plans to lower the rate of monetary growth from 10% per year to 2% per year. What are your expectations from this announcement to directly:", 'answer' => "d", 'explanation' => "Lower monetary growth reduces the money supply relative to the previous trend. In the IS-LM model, a decrease in the real money supply shifts the LM curve upward/leftward, as people demand more money than is available at the old interest rate.",
                'options' => [
                    ['label' => 'a', 'text' => "Increase money demand, shifting the LM curve up", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Decrease money demand, shifting the LM curve down.", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Increase money demand, shifting the LM curve down.", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Decrease money demand, shifting the LM curve up.", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "If farmers prefer to sell part of the output at several times during the year, instead of selling the entire crop output at one time to reduce risks, which type of agricultural risk reducing strategies is used by this farmers?", 'answer' => "c", 'explanation' => "Spreading sales (also known as \"averaging\") allows farmers to avoid selling their entire harvest when prices might be at a seasonal low, effectively hedging against price volatility over time.",
                'options' => [
                    ['label' => 'a', 'text' => "Diversification", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Stable enterprises", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Spreading sales", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Hedging", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is true concerning to purposive sampling:", 'answer' => "a", 'explanation' => "Purposive (judgmental) sampling is a non-probability technique where researchers rely on their own judgment to choose members. Because it is not random, it cannot be used to make statistically valid generalizations about the wider population.",
                'options' => [
                    ['label' => 'a', 'text' => "It does not represent the wider population", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "It is probability sampling technique", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "It gives zero probability for elements to be included in the sample", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "It includes stratified random sampling and systematic sampling", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of economic growth model recommend the use of capital output ratio (COR) for development planning?", 'answer' => "a", 'explanation' => "The Harrod-Domar model is built on the relationship between savings, capital, and the capital-output ratio to determine the rate of economic growth.",
                'options' => [
                    ['label' => 'a', 'text' => "Harrod-Domar growth model", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Rostow stage growth model", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Steady state growth model", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Karl Marx theory", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which type of data can require data frequency at which the data are collected?", 'answer' => "c", 'explanation' => "Time series data is a sequence of data points recorded at specific intervals (daily, monthly, yearly), making the frequency of collection a critical defining characteristic.",
                'options' => [
                    ['label' => 'a', 'text' => "Cross sectional data", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Panel data", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Time series data", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Pooled Cross Section data", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which is not true about the nature of the cost curves and their relationships?", 'answer' => "c", 'explanation' => "In microeconomic theory, the minimum point of the Average Total Cost (ATC) curve always occurs to the RIGHT of the minimum point of the Average Variable Cost (AVC) curve because ATC includes AFC, which continues to fall as output increases.",
                'options' => [
                    ['label' => 'a', 'text' => "As AFC approaches asymptotically close to the horizontal axis, AVC approaches ATC asymptotically", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "AVC, ATC, and MC curves first decline, reach a minimum point, and then rise", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The minimum point of the ATC curve occurs to the left of the minimum point of AVC", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "MC equals both AVC and ATC when these curves attain their minimum values", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Suppose Ato Gurmesa wants to allocate his limited resources to two different enterprises, which economic principles should Ato Gurmesa follows?", 'answer' => "b", 'explanation' => "The Law of Equimarginal Returns states that resources should be allocated such that the marginal return from the last unit of resource spent on each enterprise is equal, maximizing total profit.",
                'options' => [
                    ['label' => 'a', 'text' => "The law of comparative advantage", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The law of equimarginal returns", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "The principles of fixed and variable cost", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The law of variable proportions", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The comprehensive and systematic assessment of all aspects of the proposed project is called:", 'answer' => "a", 'explanation' => "Project appraisal is the thorough review of a project proposal (technical, financial, social, and economic) before an investment decision is made.",
                'options' => [
                    ['label' => 'a', 'text' => "Project appraisal", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Project preparation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Project implementation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Project identification", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Suppose that country A has an increase capital output ratio (ICOR) of 5 and has a saving rate of 15%, if the current GDP of this country is birr 100000 by following the theories of Harrod-Domar Growth Model, what will be the next year GDP of this country?", 'answer' => "c", 'explanation' => "Growth Rate (g) = Savings Rate (s) / ICOR. Here, g = 15% / 5 = 3%. Next year GDP = Current GDP * (1 + g) = 100,000 * 1.03 = 103,000.",
                'options' => [
                    ['label' => 'a', 'text' => "Birr 130000", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Birr 50000", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Birr 103000", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Birr 20000", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is true about primary source of data?", 'answer' => "c", 'explanation' => "Primary data is collected \"first-hand\" for a specific research purpose and has not yet been processed, analyzed, or interpreted by others.",
                'options' => [
                    ['label' => 'a', 'text' => "Not reliable as compared to secondary data", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "First hand data and necessarily collected by researcher himself", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Data not yet analyzed and interpreted by somebody else", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Most of the time it has a problem of out dated", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The invisible hand may fail for the following reasons except:", 'answer' => "d", 'explanation' => "Market failure occurs due to public goods, externalities, or lack of competition. \"Enough and complete information\" is a condition for market efficiency, not failure.",
                'options' => [
                    ['label' => 'a', 'text' => "Public Goods", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Lack of Competition", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Externalities", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Enough and complete information", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A tax of 50 dollar per unit of imported soil fertilizers is an example of a (an):", 'answer' => "b", 'explanation' => "A specific tariff is a fixed fee levied on one unit of an imported good (e.g., \$50 per ton or per unit), regardless of the goods value.",
                'options' => [
                    ['label' => 'a', 'text' => "Effective tariff", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Specific tariff", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Compound tariff", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Ad valorem tariff", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "All of the following are the major advantages of an international joint venture except:", 'answer' => "a", 'explanation' => "Diseconomies of scale represent an increase in long-term average costs, which is a disadvantage, not an advantage.",
                'options' => [
                    ['label' => 'a', 'text' => "Operating at diseconomy of scale output levels", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Prevention protectionism against imports", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Establishing work rules promoting higher labor productivity", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Sharing research and development costs among corporations", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The policy relates to the taxation, expenditure and borrowing of the government is known as:", 'answer' => "d", 'explanation' => "Fiscal policy is the use of government spending and taxation to influence the economy. Monetary policy, by contrast, is managed by central banks.",
                'options' => [
                    ['label' => 'a', 'text' => "Taxation policy", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Income policy", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Monetary policy", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Fiscal policy", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Agricultural products marketing are best described as the link between:", 'answer' => "b", 'explanation' => "Marketing acts as the bridge between the farm (production) and non-farm sectors (processing, distribution, and consumption).",
                'options' => [
                    ['label' => 'a', 'text' => "Consumers and intermediaries", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The farm and non-farm sectors", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Farmers and consumers", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Farmers", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following is not the key problem of Agricultural marketing in Ethiopia?", 'answer' => "c", 'explanation' => "Adequate infrastructure would be a solution. The actual problems are \"inadequate\" infrastructure, financing, and storage.",
                'options' => [
                    ['label' => 'a', 'text' => "Inadequate financing", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Inadequate storage facilities", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Adequate infrastructural facilities", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Poor handling, packing and processing", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A farm equipment with a cost of birr 450000, has an estimated salvage value of birr 30000 and an estimated life of 4 years. It is to be depreciated by the straight-line method. What is the amount of depreciation for the first full year?", 'answer' => "c", 'explanation' => "Calculation: (Cost - Salvage Value) / Life = (450,000 - 30,000) / 4 = 420,000 / 4 = 105,000.",
                'options' => [
                    ['label' => 'a', 'text' => "Birr 120000", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Birr 112500", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Birr 105000", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Birr 111500", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following is undertaken to determine the attractiveness of a proposed investment to farmers and to other participants, including the society as a whole?", 'answer' => "b", 'explanation' => "Project preparation and analysis (or specifically social cost-benefit analysis) evaluates the impact of an investment on all stakeholders and society.",
                'options' => [
                    ['label' => 'a', 'text' => "Farm investment analysis", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Project preparation analysis", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Stakeholder analysis", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Problem analysis", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The graphical relationship between the price level and the amount of real GDP that businesses will offer for sale is applies to:", 'answer' => "d", 'explanation' => "The Aggregate Supply (AS) curve shows the total quantity of goods and services that firms are willing and able to produce and sell at every given price level.",
                'options' => [
                    ['label' => 'a', 'text' => "Investment supply curve", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Investment demand curve", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Aggregate demand curve", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Aggregate supply curve", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The IS curve is explicitly shift up and to the right, when which of the following occurs?", 'answer' => "b", 'explanation' => "The IS curve represents goods market equilibrium. It shifts right when autonomous spending increases, such as an increase in government purchases or an increase in investment (driven by higher expected marginal product of capital).",
                'options' => [
                    ['label' => 'a', 'text' => "A decrease in both corporate taxes and the expected future marginal product of capital.", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "An increase in both government purchases and the expected future marginal product of capital.", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "An increase in both government purchases and corporate taxes.", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "An increase in the expected future marginal product of capital and a decrease in expected future output.", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is not an example of a macroeconomic aggregate?", 'answer' => "c", 'explanation' => "Quantity demanded and supplied refers to individual markets (microeconomics), whereas inflation, unemployment, and price levels describe the whole economy.",
                'options' => [
                    ['label' => 'a', 'text' => "Inflation rate", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Unemployment rate", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Quantity demand and supply", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "General price level", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following are most likely to reflect when the Lorenz curve is closer to the line of equality?", 'answer' => "c", 'explanation' => "The closer the Lorenz curve is to the 45-degree line of equality, the more equal the income distribution is (smaller income inequality).",
                'options' => [
                    ['label' => 'a', 'text' => "The relative similar in income equality", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The higher income inequality", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The smaller income inequality", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The Gini coefficient is higher", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "An alternative which satisfies all constraints of the model is called:", 'answer' => "c", 'explanation' => "In optimization and linear programming, a feasible solution is any set of values that satisfies all specified constraints.",
                'options' => [
                    ['label' => 'a', 'text' => "Infeasible solution", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Constraints", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Feasible solution", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Objective function", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "How many methods of measuring national income?", 'answer' => "b", 'explanation' => "There are three standard methods: The Product (Value Added) Method, the Income Method, and the Expenditure Method.",
                'options' => [
                    ['label' => 'a', 'text' => "2", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "3", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "1", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "4", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following is not a correction measure taken by the government to correct market failure?", 'answer' => "b", 'explanation' => "While taxes, subsidies, regulations, and public goods are used to correct internal market failures (like externalities), trade restrictions are typically used for protectionism rather than correcting market inefficiency.",
                'options' => [
                    ['label' => 'a', 'text' => "Imposed taxes and subsidies", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Trade restriction", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Government regulation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Expanding public good by the government", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "What is the formula to calculate gross profit?", 'answer' => "d", 'explanation' => "Gross profit is determined by subtracting the direct costs of producing goods (COGS) from the total sales revenue.",
                'options' => [
                    ['label' => 'a', 'text' => "Gross profit - operating expenses", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Gross profit / revenue", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Net profit / revenue", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Revenue - cost of goods sold", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which one of the following valuation methods is commonly applied to variations in housing prices that reflect the value of local environmental attributes?", 'answer' => "a", 'explanation' => "Hedonic pricing is a model that identifies price factors according to the premise that price is determined both by internal characteristics and external factors (like air quality or proximity to parks).",
                'options' => [
                    ['label' => 'a', 'text' => "Hedonic price methods", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Choice experiment methods", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Contingent valuation methods", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Travel cost methods", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "One of the following is not an importance of primary source of data?", 'answer' => "d", 'explanation' => "Primary data collection (surveys, interviews) is typically more expensive and time-consuming than using secondary data, making \"cost-effective\" an incorrect descriptor.",
                'options' => [
                    ['label' => 'a', 'text' => "Effective for solution of current issue", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Present new research", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Original conclusion based on own survey", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Cost effective", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following one is not true about assumptions of the linear programming model?", 'answer' => "c", 'explanation' => "Linear programming often assumes \"Divisibility,\" but many real-world problems require \"Integrality\" (variables must be whole numbers). In a strict LP model, the assumption is that variables are continuous, but choice C is often the \"not true\" distractor in the context of model limitations.",
                'options' => [
                    ['label' => 'a', 'text' => "The parameter values are known with certainty", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The objective function and constraints exhibit constant returns to scale", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Variables can take on any value within a given feasible range", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "There are no interactions between the decision variables", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In short-run level of output, the firm is optimum when:", 'answer' => "c", 'explanation' => "A firm reaches its optimum by either maximizing its total profits or, if market conditions are poor, minimizing its total losses (provided it covers variable costs).",
                'options' => [
                    ['label' => 'a', 'text' => "Maximizing total profits", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Maximizing profits per unit", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Either maximizing total profits or minimizing total losses", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Minimizing total losses", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The IS curve represents the ____, while the LM curve represents the ____, respectively", 'answer' => "c", 'explanation' => "The IS (Investment-Savings) curve represents equilibrium in the goods and services market, while the LM (Liquidity preference-Money supply) curve represents the money market.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Why sustainable livelihood framework is needed, because it:", 'answer' => "c", 'explanation' => "The framework is designed to provide a holistic, multi-dimensional view of the factors that constrain or enhance livelihood opportunities, especially for the poor.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Sustainable agriculture is aims to:", 'answer' => "d", 'explanation' => "A primary goal of sustainable agriculture is to reduce the reliance on external, non-renewable, or chemical-heavy purchased inputs in favor of on-farm ecological processes.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The formula for calculating simple multiplier is:", 'answer' => "a", 'explanation' => "The simple Keynesian multiplier is calculated as 1 divided by (1 minus the Marginal Propensity to Consume), which is also equivalent to 1/MPS.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The continuity assumption of linear programming implies:", 'answer' => "a", 'explanation' => "Continuity (or divisibility) assumes that decision variables can take on any fractional value within the feasible range, rather than being restricted to integers.",
                'options' => [
                    ['label' => 'a', 'text' => "Any value within a given feasible range", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Constant returns to scale", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Additively", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Certainty", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is not true about the assumption of short run production analysis?", 'answer' => "b", 'explanation' => "In short-run production analysis, at least one input (usually capital or land) is fixed, while others are variable. Saying \"all inputs are variable\" describes the long run.",
                'options' => [
                    ['label' => 'a', 'text' => "Limited substitution between inputs", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "All inputs are variable", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Constant technology", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Perfect divisibility of inputs and outputs", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which one of the following approach is used to describe the benefits and costs measured at world price to reflect the true opportunity cost of outputs and inputs?", 'answer' => "d", 'explanation' => "The Little-Mirrlees approach uses world prices (border prices) as the shadow prices for tradable goods to reflect their true opportunity cost in international trade.",
                'options' => [
                    ['label' => 'a', 'text' => "UNIDO approach", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Project planning approach", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Project appraisal approach", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Little-Mirrlees approach", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following types of a duty is imposed on a commodity at the time of its leaving the national border?", 'answer' => "b", 'explanation' => "An export duty is a tax imposed by the government on goods when they are shipped out of the country.",
                'options' => [
                    ['label' => 'a', 'text' => "Import duty", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Export duty", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Specific Duty", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Sliding Scale Duty", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In perfect input markets, the firm is in equilibrium when it:", 'answer' => "d", 'explanation' => "Firm equilibrium in input markets occurs where the Marginal Rate of Technical Substitution (MRTS) equals the ratio of the factor (input) prices (w/r).",
                'options' => [
                    ['label' => 'a', 'text' => "Chooses the input combination at which the MRTS is greater than the ratio of factor prices.", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Chooses the input combination at which the MRTS is equal to the ratio of product prices.", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Chooses the input combination at which the MRTS is less than the ratio of factor prices.", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Chooses the input combination at which the MRTS is equal to the ratio of factor prices.", 'is_correct' => 1],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
