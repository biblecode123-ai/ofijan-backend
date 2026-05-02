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
                ]
            ],
            [
                'question_text' => "To increase economic growth the government is most likely to applies:", 'answer' => "a", 'explanation' => "Macroeconomics: Promoting investment is a primary tool for shifting the Long-Run Aggregate Supply (LRAS) curve to the right, fostering long-term growth.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The costs that can be varied flexibly as conditions change is called:", 'answer' => "d", 'explanation' => "Microeconomics: Variable costs fluctuate based on production volume, unlike fixed costs which remain constant regardless of output levels.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The economic optimum of production is reached when:", 'answer' => "c", 'explanation' => "Production Economics: The economic optimum occurs where profit is maximized, which is specifically the point where Marginal Revenue (MR) equals Marginal Cost (MC).",
                'options' => [
                ]
            ],
            [
                'question_text' => "What types of methods better to use in order to reducing marketing costs of farm products?", 'answer' => "a", 'explanation' => "Agri-Marketing: Competitive markets reduce \"marketing margins\" by forcing efficiency in the supply chain from farm gate to consumer.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is not true about the properties of Iso-quants?", 'answer' => "d", 'explanation' => "Microeconomics: A fundamental property of isoquants is that they can never intersect, as each curve represents a unique, constant level of output.",
                'options' => [
                ]
            ],
            [
                'question_text' => "If the error term is correlated with any of the independent variables, the OLS estimators are:", 'answer' => "b", 'explanation' => "Econometrics: This condition is known as endogeneity. It violates the OLS assumptions, leading to results that are neither accurate (biased) nor reliable in large samples (inconsistent).",
                'options' => [
                ]
            ],
            [
                'question_text' => "How do you differentiate your product to gain competitive advantage?", 'answer' => "d", 'explanation' => "Agri-Business Strategy: Product differentiation is achieved by providing unique value or features that competitors do not offer, allowing for price premiums.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is used to identify all benefits and costs of a project?", 'answer' => "d", 'explanation' => "Project Analysis: Project analysis (Cost-Benefit Analysis) is the systematic tool used to appraise the social or financial viability of an investment.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is not the main concerned area Environmental economics?", 'answer' => "a", 'explanation' => "Environmental Economics: While natural resources are related, standard Environmental Economics focuses more on externalities and regulation (Options B, C, D) rather than general resource marketing.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The national bank manager has announced that it plans to lower the rate of monetary growth from 10% per year to 2% per year. What are your expectations from this announcement to directly:", 'answer' => "d", 'explanation' => "Lower monetary growth reduces the money supply relative to the previous trend. In the IS-LM model, a decrease in the real money supply shifts the LM curve upward/leftward, as people demand more money than is available at the old interest rate.",
                'options' => [
                ]
            ],
            [
                'question_text' => "If farmers prefer to sell part of the output at several times during the year, instead of selling the entire crop output at one time to reduce risks, which type of agricultural risk reducing strategies is used by this farmers?", 'answer' => "c", 'explanation' => "Spreading sales (also known as \"averaging\") allows farmers to avoid selling their entire harvest when prices might be at a seasonal low, effectively hedging against price volatility over time.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is true concerning to purposive sampling:", 'answer' => "a", 'explanation' => "Purposive (judgmental) sampling is a non-probability technique where researchers rely on their own judgment to choose members. Because it is not random, it cannot be used to make statistically valid generalizations about the wider population.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of economic growth model recommend the use of capital output ratio (COR) for development planning?", 'answer' => "a", 'explanation' => "The Harrod-Domar model is built on the relationship between savings, capital, and the capital-output ratio to determine the rate of economic growth.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of data can require data frequency at which the data are collected?", 'answer' => "c", 'explanation' => "Time series data is a sequence of data points recorded at specific intervals (daily, monthly, yearly), making the frequency of collection a critical defining characteristic.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which is not true about the nature of the cost curves and their relationships?", 'answer' => "c", 'explanation' => "In microeconomic theory, the minimum point of the Average Total Cost (ATC) curve always occurs to the RIGHT of the minimum point of the Average Variable Cost (AVC) curve because ATC includes AFC, which continues to fall as output increases.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Suppose Ato Gurmesa wants to allocate his limited resources to two different enterprises, which economic principles should Ato Gurmesa follows?", 'answer' => "b", 'explanation' => "The Law of Equimarginal Returns states that resources should be allocated such that the marginal return from the last unit of resource spent on each enterprise is equal, maximizing total profit.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The comprehensive and systematic assessment of all aspects of the proposed project is called:", 'answer' => "a", 'explanation' => "Project appraisal is the thorough review of a project proposal (technical, financial, social, and economic) before an investment decision is made.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Suppose that country A has an increase capital output ratio (ICOR) of 5 and has a saving rate of 15%, if the current GDP of this country is birr 100000 by following the theories of Harrod-Domar Growth Model, what will be the next year GDP of this country?", 'answer' => "c", 'explanation' => "Growth Rate (g) = Savings Rate (s) / ICOR. Here, g = 15% / 5 = 3%. Next year GDP = Current GDP * (1 + g) = 100,000 * 1.03 = 103,000.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is true about primary source of data?", 'answer' => "c", 'explanation' => "Primary data is collected \"first-hand\" for a specific research purpose and has not yet been processed, analyzed, or interpreted by others.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The invisible hand may fail for the following reasons except:", 'answer' => "d", 'explanation' => "Market failure occurs due to public goods, externalities, or lack of competition. \"Enough and complete information\" is a condition for market efficiency, not failure.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A tax of 50 dollar per unit of imported soil fertilizers is an example of a (an):", 'answer' => "b", 'explanation' => "A specific tariff is a fixed fee levied on one unit of an imported good (e.g., $50 per ton or per unit), regardless of the goods value.",
                'options' => [
                ]
            ],
            [
                'question_text' => "All of the following are the major advantages of an international joint venture except:", 'answer' => "a", 'explanation' => "Diseconomies of scale represent an increase in long-term average costs, which is a disadvantage, not an advantage.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The policy relates to the taxation, expenditure and borrowing of the government is known as:", 'answer' => "d", 'explanation' => "Fiscal policy is the use of government spending and taxation to influence the economy. Monetary policy, by contrast, is managed by central banks.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Agricultural products marketing are best described as the link between:", 'answer' => "b", 'explanation' => "Marketing acts as the bridge between the farm (production) and non-farm sectors (processing, distribution, and consumption).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is not the key problem of Agricultural marketing in Ethiopia?", 'answer' => "c", 'explanation' => "Adequate infrastructure would be a solution. The actual problems are \"inadequate\" infrastructure, financing, and storage.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A farm equipment with a cost of birr 450000, has an estimated salvage value of birr 30000 and an estimated life of 4 years. It is to be depreciated by the straight-line method. What is the amount of depreciation for the first full year?", 'answer' => "c", 'explanation' => "Calculation: (Cost - Salvage Value) / Life = (450,000 - 30,000) / 4 = 420,000 / 4 = 105,000.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is undertaken to determine the attractiveness of a proposed investment to farmers and to other participants, including the society as a whole?", 'answer' => "b", 'explanation' => "Project preparation and analysis (or specifically social cost-benefit analysis) evaluates the impact of an investment on all stakeholders and society.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The graphical relationship between the price level and the amount of real GDP that businesses will offer for sale is applies to:", 'answer' => "d", 'explanation' => "The Aggregate Supply (AS) curve shows the total quantity of goods and services that firms are willing and able to produce and sell at every given price level.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The IS curve is explicitly shift up and to the right, when which of the following occurs?", 'answer' => "b", 'explanation' => "The IS curve represents goods market equilibrium. It shifts right when autonomous spending increases, such as an increase in government purchases or an increase in investment (driven by higher expected marginal product of capital).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is not an example of a macroeconomic aggregate?", 'answer' => "c", 'explanation' => "Quantity demanded and supplied refers to individual markets (microeconomics), whereas inflation, unemployment, and price levels describe the whole economy.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following are most likely to reflect when the Lorenz curve is closer to the line of equality?", 'answer' => "c", 'explanation' => "The closer the Lorenz curve is to the 45-degree line of equality, the more equal the income distribution is (smaller income inequality).",
                'options' => [
                ]
            ],
            [
                'question_text' => "An alternative which satisfies all constraints of the model is called:", 'answer' => "c", 'explanation' => "In optimization and linear programming, a feasible solution is any set of values that satisfies all specified constraints.",
                'options' => [
                ]
            ],
            [
                'question_text' => "How many methods of measuring national income?", 'answer' => "b", 'explanation' => "There are three standard methods: The Product (Value Added) Method, the Income Method, and the Expenditure Method.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following is not a correction measure taken by the government to correct market failure?", 'answer' => "b", 'explanation' => "While taxes, subsidies, regulations, and public goods are used to correct internal market failures (like externalities), trade restrictions are typically used for protectionism rather than correcting market inefficiency.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the formula to calculate gross profit?", 'answer' => "d", 'explanation' => "Gross profit is determined by subtracting the direct costs of producing goods (COGS) from the total sales revenue.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following valuation methods is commonly applied to variations in housing prices that reflect the value of local environmental attributes?", 'answer' => "a", 'explanation' => "Hedonic pricing is a model that identifies price factors according to the premise that price is determined both by internal characteristics and external factors (like air quality or proximity to parks).",
                'options' => [
                ]
            ],
            [
                'question_text' => "One of the following is not an importance of primary source of data?", 'answer' => "d", 'explanation' => "Primary data collection (surveys, interviews) is typically more expensive and time-consuming than using secondary data, making \"cost-effective\" an incorrect descriptor.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following one is not true about assumptions of the linear programming model?", 'answer' => "c", 'explanation' => "Linear programming often assumes \"Divisibility,\" but many real-world problems require \"Integrality\" (variables must be whole numbers). In a strict LP model, the assumption is that variables are continuous, but choice C is often the \"not true\" distractor in the context of model limitations.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In short-run level of output, the firm is optimum when:", 'answer' => "c", 'explanation' => "A firm reaches its optimum by either maximizing its total profits or, if market conditions are poor, minimizing its total losses (provided it covers variable costs).",
                'options' => [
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
                ]
            ],
            [
                'question_text' => "Which of the following is not true about the assumption of short run production analysis?", 'answer' => "b", 'explanation' => "In short-run production analysis, at least one input (usually capital or land) is fixed, while others are variable. Saying \"all inputs are variable\" describes the long run.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which one of the following approach is used to describe the benefits and costs measured at world price to reflect the true opportunity cost of outputs and inputs?", 'answer' => "d", 'explanation' => "The Little-Mirrlees approach uses world prices (border prices) as the shadow prices for tradable goods to reflect their true opportunity cost in international trade.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following types of a duty is imposed on a commodity at the time of its leaving the national border?", 'answer' => "b", 'explanation' => "An export duty is a tax imposed by the government on goods when they are shipped out of the country.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In perfect input markets, the firm is in equilibrium when it:", 'answer' => "d", 'explanation' => "Firm equilibrium in input markets occurs where the Marginal Rate of Technical Substitution (MRTS) equals the ratio of the factor (input) prices (w/r).",
                'options' => [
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
