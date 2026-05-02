<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconomicsExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10002;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        // Create Exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Economics Exit Exam 2018',
            'category_id' => $categoryId,
            'department_id' => 30,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Clean existing questions
        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "The law of demand states that, ceteris paribus, as the price of a good increases:",
                'answer' => "a",
                'explanation' => "The law of demand establishes an inverse relationship between price and quantity demanded; as price goes up, consumers buy less.",
                'options' => [
                    ['label' => 'a', 'text' => "Quantity demanded decreases", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Quantity demanded increases", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Demand shifts to the right", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Demand shifts to the left", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A movement along the demand curve is caused by a change in:",
                'answer' => "d",
                'explanation' => "Only a change in the price of the good itself causes a movement along the curve. Changes in other factors (like income) shift the entire curve.",
                'options' => [
                    ['label' => 'a', 'text' => "Consumer income", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Tastes and preferences", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Prices of related goods", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The price of the good itself", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "If the price elasticity of demand is greater than 1, the demand is said to be:",
                'answer' => "b",
                'explanation' => "Demand is elastic when the percentage change in quantity demanded is greater than the percentage change in price (E > 1).",
                'options' => [
                    ['label' => 'a', 'text' => "Inelastic", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Elastic", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Unit elastic", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Perfectly inelastic", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Law of Diminishing Marginal Utility\" suggests that as consumption of a good increases:",
                'answer' => "c",
                'explanation' => "Each additional unit of a good consumed provides less additional satisfaction (utility) than the previous unit.",
                'options' => [
                    ['label' => 'a', 'text' => "Total utility decreases", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Total utility remains constant", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Additional satisfaction from the next unit falls", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The consumer becomes wealthier", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In a perfectly competitive market, the firm is a \"price taker\" because:",
                'answer' => "a",
                'explanation' => "There are so many buyers and sellers that no individual firm has the market power to influence the prevailing market price.",
                'options' => [
                    ['label' => 'a', 'text' => "The firm faces a horizontal demand curve", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "The firm can set any price it wants", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "There are high barriers to entry", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Products are highly differentiated", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following defines \"Marginal Revenue\" (MR)?",
                'answer' => "b",
                'explanation' => "Marginal Revenue is the change in total revenue resulting from the sale of one additional unit of output.",
                'options' => [
                    ['label' => 'a', 'text' => "Total Revenue divided by Quantity", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Change in Total Revenue / Change in Quantity", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Price multiplied by Quantity", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Total Profit minus Total Cost", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The point where the supply and demand curves intersect is known as:",
                'answer' => "d",
                'explanation' => "Equilibrium is the market state where the quantity demanded by consumers exactly matches the quantity supplied by producers.",
                'options' => [
                    ['label' => 'a', 'text' => "Scarcity", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Surplus", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Shortage", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Equilibrium", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A \"Price Ceiling\" set below the equilibrium price typically leads to:",
                'answer' => "b",
                'explanation' => "When a price is legally capped below equilibrium, quantity demanded exceeds quantity supplied, resulting in a persistent shortage.",
                'options' => [
                    ['label' => 'a', 'text' => "A market surplus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "A market shortage", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "No change in the market", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "An increase in supply", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Two goods are considered \"Substitutes\" if an increase in the price of one leads to:",
                'answer' => "a",
                'explanation' => "If the price of Coffee rises, consumers switch to Tea, causing the demand for Tea to increase.",
                'options' => [
                    ['label' => 'a', 'text' => "An increase in demand for the other", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "A decrease in demand for the other", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "No change in the demand for the other", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The other good becoming a luxury", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "What is the primary objective of a rational consumer?",
                'answer' => "c",
                'explanation' => "Utility maximization is the core assumption in consumer theory—allocating limited income to achieve the highest possible level of satisfaction.",
                'options' => [
                    ['label' => 'a', 'text' => "Minimizing total consumption", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Maximizing total revenue", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Maximizing total utility", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Equating marginal cost to price", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The total market value of all final goods and services produced within a country in a given period is:",
                'answer' => "b",
                'explanation' => "Gross Domestic Product (GDP) measures the value of production within a country’s borders, regardless of the nationality of the producers.",
                'options' => [
                    ['label' => 'a', 'text' => "Gross National Product", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Gross Domestic Product", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Net National Product", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Personal Income", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is excluded from the calculation of GDP?",
                'answer' => "d",
                'explanation' => "GDP only includes final goods to avoid double-counting. Intermediate goods (like flour used to make bread) are excluded.",
                'options' => [
                    ['label' => 'a', 'text' => "Exported services", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Government salaries", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "New residential housing", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Intermediate goods", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The formula for GDP using the expenditure approach is:",
                'answer' => "a",
                'explanation' => "GDP (Y) is the sum of Consumption (C), Investment (I), Government Purchases (G), and Net Exports (NX).",
                'options' => [
                    ['label' => 'a', 'text' => "C + I + G + (X - M)", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "C + S + T", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Wages + Rent + Interest + Profit", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "C + I + G + M", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\"Real GDP\" differs from \"Nominal GDP\" because it is adjusted for:",
                'answer' => "c",
                'explanation' => "Real GDP uses constant base-year prices to measure the actual volume of production, removing the effects of inflation.",
                'options' => [
                    ['label' => 'a', 'text' => "Population growth", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Foreign exchange rates", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Changes in the price level (inflation)", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Depreciation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"GDP Deflator\" is a measure used to track:",
                'answer' => "b",
                'explanation' => "The GDP deflator is a price index that reflects the overall price level of all goods and services produced domestically.",
                'options' => [
                    ['label' => 'a', 'text' => "Unemployment", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Inflation", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Interest rates", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Tax rates", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The Consumer Price Index (CPI) is primarily used to measure:",
                'answer' => "a",
                'explanation' => "CPI tracks the change in the cost of a fixed basket of goods and services typically purchased by a representative consumer.",
                'options' => [
                    ['label' => 'a', 'text' => "Inflation", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Economic growth", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Income inequality", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Budget deficits", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A period of declining real GDP, typically lasting at least two consecutive quarters, is called a:",
                'answer' => "c",
                'explanation' => "A recession is characterized by a significant decline in economic activity across the economy, visible in real GDP, income, and employment.",
                'options' => [
                    ['label' => 'a', 'text' => "Expansion", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Trough", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Recession", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Peak", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Unemployment Rate\" is calculated as the percentage of:",
                'answer' => "b",
                'explanation' => "The unemployment rate is the number of unemployed people divided by the total Labor Force (employed + unemployed).",
                'options' => [
                    ['label' => 'a', 'text' => "The total population", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The labor force", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Adults over 18", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Employed workers", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Unemployment caused by the time workers spend searching for the right job is:",
                'answer' => "a",
                'explanation' => "Frictional unemployment is short-term and occurs naturally as people move between jobs or enter the labor market.",
                'options' => [
                    ['label' => 'a', 'text' => "Frictional unemployment", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Structural unemployment", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Cyclical unemployment", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Seasonal unemployment", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Inflation that is driven by an increase in the cost of production (like oil prices) is called:",
                'answer' => "d",
                'explanation' => "Cost-push inflation occurs when the overall price level rises due to increases in the cost of wages and raw materials.",
                'options' => [
                    ['label' => 'a', 'text' => "Demand-pull inflation", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Hyperinflation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Deflation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Cost-push inflation", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following is considered a primary function of money?",
                'answer' => "a",
                'explanation' => "Money serves three main functions: a medium of exchange, a unit of account, and a store of value.",
                'options' => [
                    ['label' => 'a', 'text' => "Medium of exchange", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Factor of production", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Method of taxation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Source of government debt", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Liquidity\" of an asset refers to:",
                'answer' => "b",
                'explanation' => "Liquidity is the ease and speed with which an asset can be converted into the economy’s medium of exchange (cash) without significant loss in value.",
                'options' => [
                    ['label' => 'a', 'text' => "The interest rate earned", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Ease of conversion into cash", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "The physical weight of the asset", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The risk of price fluctuations", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In a modern economy, \"Commodity Money\" differs from \"Fiat Money\" because commodity money:",
                'answer' => "c",
                'explanation' => "Commodity money (like gold) has intrinsic value in other uses, whereas fiat money has value only because of government decree.",
                'options' => [
                    ['label' => 'a', 'text' => "Is easier to carry", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Is issued by the government", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Has intrinsic value", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Cannot be used for trade", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The central bank’s primary tool for controlling the money supply is:",
                'answer' => "d",
                'explanation' => "Open Market Operations (buying and selling government bonds) is the most frequently used tool by central banks to influence the money supply.",
                'options' => [
                    ['label' => 'a', 'text' => "Setting income tax rates", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Printing physical currency only", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Changing government spending", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Open market operations", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "If the central bank wants to decrease the money supply, it should:",
                'answer' => "b",
                'explanation' => "Selling government bonds removes liquidity from the banking system, thereby decreasing the money supply.",
                'options' => [
                    ['label' => 'a', 'text' => "Buy government bonds", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Sell government bonds", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Lower the discount rate", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Lower the reserve requirement", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Reserve Requirement\" is the:",
                'answer' => "a",
                'explanation' => "This is the minimum percentage of deposits that commercial banks are legally required to hold as reserves rather than lending out.",
                'options' => [
                    ['label' => 'a', 'text' => "Minimum fraction of deposits banks must keep", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Total amount of gold held by the bank", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Interest rate paid on savings accounts", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Maximum amount a bank can lend to one person", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The interest rate that the central bank charges commercial banks for short-term loans is the:",
                'answer' => "c",
                'explanation' => "The discount rate is a key signaling tool; a higher rate discourages banks from borrowing and reduces the money supply.",
                'options' => [
                    ['label' => 'a', 'text' => "Prime rate", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Federal funds rate", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Discount rate", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Mortgage rate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Money Multiplier\" is calculated as:",
                'answer' => "b",
                'explanation' => "The money multiplier (1/R) indicates the maximum amount of money the banking system generates with each dollar of excess reserves.",
                'options' => [
                    ['label' => 'a', 'text' => "1 + Reserve Ratio", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "1 / Reserve Ratio", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Reserve Ratio / 100", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "MPC / (1 - MPC)", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Bank Run\" occurs when:",
                'answer' => "d",
                'explanation' => "A bank run happens when a large number of customers withdraw their deposits simultaneously because they believe the bank might become insolvent.",
                'options' => [
                    ['label' => 'a', 'text' => "The bank increases its interest rates", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The bank opens new branches", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The government takes over the bank", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Depositors rush to withdraw their money", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The main goal of \"Expansionary Monetary Policy\" is to:",
                'answer' => "a",
                'explanation' => "By increasing the money supply and lowering interest rates, expansionary policy aims to stimulate investment and reduce unemployment during a recession.",
                'options' => [
                    ['label' => 'a', 'text' => "Increase aggregate demand", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Decrease the price level", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Increase the national debt", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Reduce the money supply", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Fiscal policy refers to changes in:",
                'answer' => "c",
                'explanation' => "Fiscal policy involves the use of government spending and taxation to influence the level of aggregate demand in the economy.",
                'options' => [
                    ['label' => 'a', 'text' => "The money supply and interest rates", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Foreign exchange rates", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Government spending and taxes", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The number of banks in the country", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "If the government increases spending without increasing taxes, it is likely to result in a:",
                'answer' => "b",
                'explanation' => "When government spending (G) exceeds tax revenue (T), the result is a budget deficit, which must be financed by borrowing.",
                'options' => [
                    ['label' => 'a', 'text' => "Budget surplus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Budget deficit", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Trade surplus", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Balanced budget", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following acts as an \"Automatic Stabilizer\" in the economy?",
                'answer' => "a",
                'explanation' => "Automatic stabilizers, like progressive income taxes and unemployment benefits, naturally offset fluctuations in economic activity without needing new legislation.",
                'options' => [
                    ['label' => 'a', 'text' => "Progressive income taxes", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Open market operations", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Military spending", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The discount rate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Aggregate Demand\" curve slopes downward because of the:",
                'answer' => "d",
                'explanation' => "The downward slope is explained by the wealth effect (lower prices increase purchasing power), the interest rate effect, and the exchange rate effect.",
                'options' => [
                    ['label' => 'a', 'text' => "Substitution effect", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Income effect", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Giffen good effect", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Wealth effect", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A \"Stagflation\" is characterized by:",
                'answer' => "b",
                'explanation' => "Stagflation occurs when the economy experiences stagnant growth (high unemployment) and high inflation simultaneously, often due to a supply shock.",
                'options' => [
                    ['label' => 'a', 'text' => "Low inflation and low unemployment", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "High inflation and high unemployment", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "High growth and low inflation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Deflation and high growth", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Long-Run Aggregate Supply\" (LRAS) curve is vertical because:",
                'answer' => "c",
                'explanation' => "In the long run, an economys production (potential GDP) is determined by its resources and technology, not by the overall price level.",
                'options' => [
                    ['label' => 'a', 'text' => "Prices are sticky", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The multiplier is zero", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Output is at potential GDP", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Labor supply is infinite", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "An \"Absolute Advantage\" in trade occurs when a country can:",
                'answer' => "a",
                'explanation' => "Absolute advantage is the ability to produce more of a good or service using the same amount of resources as another country.",
                'options' => [
                    ['label' => 'a', 'text' => "Produce more output with fewer inputs", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Produce at a lower opportunity cost", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Export more than it imports", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Control the global price of a good", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "According to the theory of \"Comparative Advantage,\" countries should specialize in goods for which they have:",
                'answer' => "b",
                'explanation' => "Comparative advantage is based on having the lowest opportunity cost; trade allows both parties to consume outside their production possibility frontiers.",
                'options' => [
                    ['label' => 'a', 'text' => "The highest absolute advantage", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The lowest opportunity cost", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "The most natural resources", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The largest population", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Tariff\" is defined as a:",
                'answer' => "c",
                'explanation' => "A tariff is a tax imposed specifically on imported goods to protect domestic industries or generate government revenue.",
                'options' => [
                    ['label' => 'a', 'text' => "Limit on the quantity of imports", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Subsidy for exporters", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Tax on imported goods", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Ban on trading with a specific country", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Balance of Trade\" is the difference between:",
                'answer' => "d",
                'explanation' => "The balance of trade is the value of a nation’s exports of goods minus the value of its imports of goods.",
                'options' => [
                    ['label' => 'a', 'text' => "Government revenue and spending", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Capital inflows and outflows", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The birth rate and death rate", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Exports and imports", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The price of one country’s currency in terms of another country’s currency is the:",
                'answer' => "b",
                'explanation' => "The exchange rate determines how much of one currency is needed to purchase a unit of another.",
                'options' => [
                    ['label' => 'a', 'text' => "Interest rate", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Exchange rate", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Inflation rate", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Tax rate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Flexible\" or \"Floating\" exchange rate system is determined by:",
                'answer' => "a",
                'explanation' => "In a floating system, the value of the currency is allowed to fluctuate according to the foreign exchange market based on supply and demand.",
                'options' => [
                    ['label' => 'a', 'text' => "Market supply and demand", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Government decree", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The gold standard", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The World Bank", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "When a currency’s value increases under a floating exchange rate system, it is said to:",
                'answer' => "c",
                'explanation' => "Appreciation occurs when a currency becomes more valuable relative to others; depreciation is the opposite.",
                'options' => [
                    ['label' => 'a', 'text' => "Devalue", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Depreciate", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Appreciate", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Inflate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following would likely cause a country’s currency to appreciate?",
                'answer' => "d",
                'explanation' => "Higher domestic interest rates attract foreign capital, increasing the demand for the domestic currency.",
                'options' => [
                    ['label' => 'a', 'text' => "High domestic inflation", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "A trade deficit", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "A decrease in political stability", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "An increase in domestic interest rates", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The \"Purchasing Power Parity\" (PPP) theory suggests that in the long run:",
                'answer' => "b",
                'explanation' => "PPP implies that exchange rates should adjust so that a unit of currency can buy the same amount of goods and services in any country.",
                'options' => [
                    ['label' => 'a', 'text' => "Interest rates will be equal everywhere", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Exchange rates reflect price level differences", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "All countries will use the same currency", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Trade barriers will disappear", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\"Economic Development\" differs from \"Economic Growth\" because it also includes:",
                'answer' => "a",
                'explanation' => "While growth focuses on GDP/output, development includes qualitative changes like improved literacy, health, and reduced poverty.",
                'options' => [
                    ['label' => 'a', 'text' => "Improvements in life expectancy and literacy", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Only increases in real GDP", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The accumulation of gold reserves", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "A decrease in the labor force", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The Human Development Index (HDI) is a composite measure that includes:",
                'answer' => "c",
                'explanation' => "HDI tracks three dimensions: a long and healthy life (longevity), knowledge (education), and a decent standard of living (GNI per capita).",
                'options' => [
                    ['label' => 'a', 'text' => "GDP and military strength", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Happiness and religious freedom", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Life expectancy, education, and income", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Exports, imports, and debt", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Vicious Cycle of Poverty\" implies that:",
                'answer' => "b",
                'explanation' => "Low income leads to low savings and investment, which in turn leads to low productivity and continued low income.",
                'options' => [
                    ['label' => 'a', 'text' => "Wealth naturally trickles down", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Poverty is self-perpetuating through low investment", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Population growth always lowers GDP", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Developing countries grow faster than rich ones", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Foreign Direct Investment (FDI) occurs when:",
                'answer' => "d",
                'explanation' => "FDI involves a firm or individual from one country making a physical investment (like building a factory) into business interests in another country.",
                'options' => [
                    ['label' => 'a', 'text' => "Foreigners buy domestic government bonds", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The central bank buys foreign currency", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Domestic citizens send money to relatives abroad", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "A foreign company builds a factory in the country", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The \"Capital Account\" in the Balance of Payments records:",
                'answer' => "a",
                'explanation' => "The capital account (often grouped with the financial account) records the net flow of investment and loans into and out of a country.",
                'options' => [
                    ['label' => 'a', 'text' => "Net changes in national ownership of assets", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "The value of exported goods", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Government tax revenue", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Consumer spending on imports", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Market Failure\" occurs when:",
                'answer' => "c",
                'explanation' => "Market failure happens when the free market mechanism fails to allocate resources efficiently, leading to a loss of social welfare.",
                'options' => [
                    ['label' => 'a', 'text' => "Prices are too high for consumers", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Firms make zero economic profit", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Resources are not allocated efficiently", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The government balances its budget", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of a \"Negative Externality\"?",
                'answer' => "b",
                'explanation' => "Pollution is a classic negative externality where the production of a good imposes a cost on a third party who is not involved in the transaction.",
                'options' => [
                    ['label' => 'a', 'text' => "A flu shot that protects others", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Air pollution from a factory", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "A beautiful garden viewed by neighbors", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Education increasing workforce skills", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Public goods are characterized by being:",
                'answer' => "a",
                'explanation' => "Public goods (like national defense) are non-excludable (you cannot stop someone from using it) and non-rivalrous (one person’s use does not reduce availability for others).",
                'options' => [
                    ['label' => 'a', 'text' => "Non-excludable and non-rivalrous", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Excludable and rivalrous", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Excludable but non-rivalrous", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Produced only by private firms", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Free-Rider Problem\" is most closely associated with:",
                'answer' => "d",
                'explanation' => "Because public goods are non-excludable, individuals have an incentive to let others pay for the good while they consume it for free.",
                'options' => [
                    ['label' => 'a', 'text' => "Private goods", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Common resources", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Monopoly pricing", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Public goods", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A \"Natural Monopoly\" occurs when:",
                'answer' => "b",
                'explanation' => "A natural monopoly exists when a single firm can supply the entire market at a lower cost than two or more firms could, usually due to massive economies of scale.",
                'options' => [
                    ['label' => 'a', 'text' => "Government grants an exclusive license", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Large economies of scale exist", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "A firm owns all raw materials", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Demand is perfectly inelastic", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In Game Theory, a \"Nash Equilibrium\" is a situation where:",
                'answer' => "c",
                'explanation' => "A Nash Equilibrium occurs when each player chooses the best strategy possible, given the strategies chosen by the other players.",
                'options' => [
                    ['label' => 'a', 'text' => "One player wins and the other loses", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Both players collude to fix prices", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "No player has an incentive to deviate", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Total utility is minimized", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Prisoner’s Dilemma\" demonstrates why:",
                'answer' => "a",
                'explanation' => "It shows that two rational individuals might not cooperate, even if it appears that it is in their best interest to do so.",
                'options' => [
                    ['label' => 'a', 'text' => "Cooperation is difficult to maintain", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Monopolies are always efficient", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Consumers always prefer lower prices", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Taxes reduce deadweight loss", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Asymmetric information occurs when:",
                'answer' => "b",
                'explanation' => "This happens when one party in a transaction has more or better information than the other (e.g., a used car seller knowing more than the buyer).",
                'options' => [
                    ['label' => 'a', 'text' => "Both parties have perfect information", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "One party has more information than the other", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "The government hides data from the public", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Prices change too rapidly to track", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a government intervention to correct a positive externality?",
                'answer' => "d",
                'explanation' => "Subsidies (like for vaccinations or education) encourage increased consumption/production of goods that provide external benefits to society.",
                'options' => [
                    ['label' => 'a', 'text' => "Imposing a corrective tax", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Setting a price ceiling", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Establishing a quota", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Providing a subsidy", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "\"Moral Hazard\" refers to the tendency of:",
                'answer' => "a",
                'explanation' => "Moral hazard occurs when a person takes more risks because someone else bears the cost of those risks (common in insurance markets).",
                'options' => [
                    ['label' => 'a', 'text' => "Insured people to take less care", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Low-income people to save more", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Banks to stop lending", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Exporters to lower their prices", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In an \"Oligopoly\" market structure, the most distinguishing feature is:",
                'answer' => "b",
                'explanation' => "Oligopolies consist of a few large firms whose decisions regarding price and output are interdependent.",
                'options' => [
                    ['label' => 'a', 'text' => "A single seller", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Mutual interdependence", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Large number of small firms", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Perfectly elastic demand", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Cartel\" is a group of firms that formally agree to:",
                'answer' => "a",
                'explanation' => "Cartels act like a monopoly by coordinating prices and limiting output to maximize joint profits.",
                'options' => [
                    ['label' => 'a', 'text' => "Restrict output and raise prices", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Increase competition", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Lower barriers to entry", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Maximize consumer surplus", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Monopolistic competition is characterized by:",
                'answer' => "c",
                'explanation' => "This market features many firms selling differentiated products, giving them some control over price.",
                'options' => [
                    ['label' => 'a', 'text' => "Identical products", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "No barriers to exit", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Product differentiation", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Total price-taking behavior", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Marginal Product of Labor\" (MPL) is defined as:",
                'answer' => "b",
                'explanation' => "MPL is the additional output produced by hiring one more unit of labor while keeping other inputs constant.",
                'options' => [
                    ['label' => 'a', 'text' => "Total output / Total labor", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Change in output / Change in labor", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Price of the product x Quantity", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Total cost / Total labor", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Law of Diminishing Marginal Returns\" states that as more of a variable input is added to a fixed input:",
                'answer' => "d",
                'explanation' => "Eventually, the marginal product of the variable input will decline as the fixed factor becomes overcrowded.",
                'options' => [
                    ['label' => 'a', 'text' => "Total output begins to fall", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Average product is maximized", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Variable costs become zero", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Marginal product eventually decreases", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Average Total Cost (ATC) is calculated as:",
                'answer' => "a",
                'explanation' => "ATC is the sum of all costs (fixed and variable) divided by the total number of units produced.",
                'options' => [
                    ['label' => 'a', 'text' => "Total Cost / Quantity", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Variable Cost / Quantity", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Change in Total Cost / Change in Q", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Price x Quantity", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "When Marginal Cost (MC) is less than Average Total Cost (ATC):",
                'answer' => "c",
                'explanation' => "If the cost of the next unit is lower than the average, it pulls the average down.",
                'options' => [
                    ['label' => 'a', 'text' => "ATC must be rising", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "ATC is at its maximum", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "ATC must be falling", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "MC must be zero", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the long run, all production inputs are:",
                'answer' => "b",
                'explanation' => "In the long run, there are no fixed costs; firms can change the scale of their production facilities and all other inputs.",
                'options' => [
                    ['label' => 'a', 'text' => "Fixed", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Variable", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Sunk", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Constant", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\"Economies of Scale\" occur when:",
                'answer' => "a",
                'explanation' => "This happens when the long-run average total cost declines as the quantity of output increases.",
                'options' => [
                    ['label' => 'a', 'text' => "Long-run ATC falls as Q increases", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Long-run ATC rises as Q increases", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Total cost remains constant", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Short-run MC equals Price", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Shutdown Point\" for a firm in the short run occurs when price falls below:",
                'answer' => "d",
                'explanation' => "If price cannot even cover Average Variable Cost, the firm minimizes losses by stopping production immediately.",
                'options' => [
                    ['label' => 'a', 'text' => "Average Total Cost (ATC)", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Marginal Cost (MC)", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Average Fixed Cost (AFC)", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Average Variable Cost (AVC)", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The satisfaction or pleasure received from consuming a good or service is called:",
                'answer' => "b",
                'explanation' => "In economics, utility is the measure of \"usefulness\" or satisfaction a consumer derives from a product.",
                'options' => [
                    ['label' => 'a', 'text' => "Profit", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Utility", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Revenue", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Equilibrium", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Law of Diminishing Marginal Utility\" states that as a person consumes more of a good:",
                'answer' => "a",
                'explanation' => "While total utility may increase, the extra satisfaction gained from each additional unit consumed eventually decreases.",
                'options' => [
                    ['label' => 'a', 'text' => "Additional satisfaction declines", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Total satisfaction declines", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The price of the good falls", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Demand becomes perfectly elastic", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A consumer is in equilibrium when they allocate their income such that:",
                'answer' => "c",
                'explanation' => "Equilibrium is reached when the marginal utility per dollar spent is equal across all goods purchased (MUx/Px = MUy/Py).",
                'options' => [
                    ['label' => 'a', 'text' => "Total utility is zero", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Marginal utility is maximized", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Marginal utility per dollar is equal for all goods", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "They spend half their income on food", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "An \"Indifference Curve\" shows combinations of two goods that yield:",
                'answer' => "d",
                'explanation' => "By definition, every point on an indifference curve provides the consumer with the exact same level of total utility.",
                'options' => [
                    ['label' => 'a', 'text' => "Different levels of utility", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Zero utility", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Maximally increasing utility", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The same level of utility", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The slope of an indifference curve is known as the:",
                'answer' => "b",
                'explanation' => "The Marginal Rate of Substitution (MRS) represents the rate at which a consumer is willing to trade one good for another while staying equally satisfied.",
                'options' => [
                    ['label' => 'a', 'text' => "Marginal Cost", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Marginal Rate of Substitution", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Opportunity Cost", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Budget constraint", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\"Consumer Surplus\" is the difference between:",
                'answer' => "a",
                'explanation' => "It is the gain obtained by consumers because they are able to purchase a product for a price that is less than the highest price they were willing to pay.",
                'options' => [
                    ['label' => 'a', 'text' => "Willingness to pay and the actual price", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Price and cost of production", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Total revenue and total cost", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Imports and exports", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Price Ceiling\" set below the equilibrium price typically results in:",
                'answer' => "c",
                'explanation' => "Because the price is artificially low, quantity demanded exceeds quantity supplied, creating a persistent shortage.",
                'options' => [
                    ['label' => 'a', 'text' => "A surplus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Market clearing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "A shortage", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Lower production costs", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The loss in total surplus that occurs when a market is not in equilibrium (e.g., due to a tax) is:",
                'answer' => "d",
                'explanation' => "Deadweight loss represents the cost to society created by market inefficiency, where the loss to buyers and sellers exceeds the revenue raised by the government.",
                'options' => [
                    ['label' => 'a', 'text' => "Producer surplus", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Consumer gain", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "External benefit", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Deadweight loss", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A \"Price Floor\" like the minimum wage is designed to help:",
                'answer' => "b",
                'explanation' => "Price floors are typically set above equilibrium to guarantee a minimum income for sellers (or workers in the labor market).",
                'options' => [
                    ['label' => 'a', 'text' => "Consumers", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Sellers/Suppliers", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Foreign importers", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Tax collectors", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "If the price elasticity of demand is 0.5, the demand is considered:",
                'answer' => "a",
                'explanation' => "Demand is inelastic when the absolute value of the elasticity is less than 1, meaning consumers are relatively unresponsive to price changes.",
                'options' => [
                    ['label' => 'a', 'text' => "Inelastic", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Elastic", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Unit elastic", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Perfectly elastic", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In a \"Perfectly Competitive\" market, a single firm is a:",
                'answer' => "b",
                'explanation' => "Because there are many buyers and sellers of an identical product, no single firm can influence the market price.",
                'options' => [
                    ['label' => 'a', 'text' => "Price maker", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Price taker", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Monopolist", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Market regulator", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "For a perfectly competitive firm, Marginal Revenue (MR) is always equal to:",
                'answer' => "a",
                'explanation' => "Since the firm can sell any quantity at the market price, every additional unit sold adds exactly the price to total revenue.",
                'options' => [
                    ['label' => 'a', 'text' => "The market price", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Average total cost", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Total profit", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Zero", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "To maximize profit, a firm should produce the quantity where:",
                'answer' => "c",
                'explanation' => "The profit-maximization rule (MR = MC) applies to all firms regardless of market structure.",
                'options' => [
                    ['label' => 'a', 'text' => "Total revenue is maximized", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Average cost is minimized", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Marginal Revenue = Marginal Cost", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Price = Fixed Cost", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A \"Monopoly\" is a market structure characterized by:",
                'answer' => "d",
                'explanation' => "A monopoly exists when there is only one seller of a product for which there are no close substitutes.",
                'options' => [
                    ['label' => 'a', 'text' => "Many sellers of identical products", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "A few sellers of similar products", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Many sellers of differentiated products", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "A single seller of a unique product", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following is a common \"Barrier to Entry\" in a monopoly?",
                'answer' => "b",
                'explanation' => "Barriers like patents, government licenses, or exclusive ownership of resources prevent other firms from entering the market.",
                'options' => [
                    ['label' => 'a', 'text' => "Low startup costs", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Patents and copyrights", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Perfect information", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Mobile factors of production", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Unlike a competitive firm, a monopolist faces a demand curve that is:",
                'answer' => "a",
                'explanation' => "Because the monopolist is the entire market, it faces the downward-sloping market demand curve.",
                'options' => [
                    ['label' => 'a', 'text' => "Downward-sloping", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Perfectly elastic", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Vertical", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Upward-sloping", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "For a monopolist, Marginal Revenue (MR) is always:",
                'answer' => "c",
                'explanation' => "To sell more units, a monopolist must lower the price on all units sold, making MR less than the price of the last unit.",
                'options' => [
                    ['label' => 'a', 'text' => "Equal to the price", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Greater than the price", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Less than the price", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Constant at all levels of output", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\"Price Discrimination\" occurs when a firm:",
                'answer' => "b",
                'explanation' => "This practice involves charging different prices to different consumers for the same good based on their willingness to pay, not due to cost differences.",
                'options' => [
                    ['label' => 'a', 'text' => "Charges the same price to everyone", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Charges different prices to different customers", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Lowers prices to drive out competitors", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Only sells to the government", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Compared to perfect competition, a monopoly usually results in:",
                'answer' => "d",
                'explanation' => "Monopolies typically restrict output to raise prices, leading to lower quantity and higher prices for consumers.",
                'options' => [
                    ['label' => 'a', 'text' => "Higher quantity and lower price", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Higher quantity and higher price", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Lower quantity and lower price", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Lower quantity and higher price", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A \"Natural Monopoly\" is most likely to occur in which industry?",
                'answer' => "a",
                'explanation' => "Industries like water or electricity utilities have such high fixed costs that it is most efficient for one firm to serve the entire area.",
                'options' => [
                    ['label' => 'a', 'text' => "Public utilities (Water/Electricity)", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Agriculture", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Retail clothing", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Fast food", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The demand for labor is considered a \"Derived Demand\" because it depends on:",
                'answer' => "b",
                'explanation' => "Firms do not hire labor for its own sake, but because of the demand for the goods and services that labor helps produce.",
                'options' => [
                    ['label' => 'a', 'text' => "The supply of capital", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The demand for the final product", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "The minimum wage laws", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The interest rate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Value of Marginal Product of Labor\" (VMPL) is calculated as:",
                'answer' => "c",
                'explanation' => "VMPL is the marginal product of labor multiplied by the market price of the output (VMPL = MPL x P).",
                'options' => [
                    ['label' => 'a', 'text' => "Total Revenue / Total Labor", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Marginal Cost x Price", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Marginal Product of Labor x Price", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Wage / Price", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A profit-maximizing firm will hire workers up to the point where the wage rate equals:",
                'answer' => "a",
                'explanation' => "A firm hiring in a competitive labor market will hire until the cost of the last worker (wage) equals the revenue that worker generates (VMPL).",
                'options' => [
                    ['label' => 'a', 'text' => "Value of Marginal Product of Labor (VMPL)", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Total Cost of production", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Average Fixed Cost", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The price of the good", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which economic school of thought emphasizes that \"Supply creates its own demand\"?",
                'answer' => "d",
                'explanation' => "This is known as Say’s Law, a pillar of Classical Economics, suggesting that production is the source of demand.",
                'options' => [
                    ['label' => 'a', 'text' => "Keynesian", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Marxist", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Mercantilist", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Classical", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Keynesian economics argues that the main cause of the Great Depression was:",
                'answer' => "b",
                'explanation' => "Keynesians believe that inadequate aggregate demand (spending) leads to prolonged periods of high unemployment.",
                'options' => [
                    ['label' => 'a', 'text' => "High taxes on the rich", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Insufficient aggregate demand", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Too much government intervention", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "A shortage of labor", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Monetarist\" school, led by Milton Friedman, argues that inflation is always:",
                'answer' => "c",
                'explanation' => "Monetarists believe inflation is primarily caused by an excessive growth in the money supply relative to the economy’s output.",
                'options' => [
                    ['label' => 'a', 'text' => "A psychological phenomenon", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Caused by high interest rates", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "A monetary phenomenon", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Good for economic stability", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the \"Harrod-Domar Model,\" economic growth depends on:",
                'answer' => "a",
                'explanation' => "This model highlights the relationship between the level of savings and the capital-output ratio as the primary drivers of growth.",
                'options' => [
                    ['label' => 'a', 'text' => "Savings and capital accumulation", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Foreign aid only", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Population growth only", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Military spending", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Dual Economy\" model typically describes a developing country with:",
                'answer' => "b",
                'explanation' => "A dual economy features a modern industrial sector coexisting with a traditional, often subsistence-based, agricultural sector.",
                'options' => [
                    ['label' => 'a', 'text' => "Two different types of government", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "A modern and a traditional sector", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Equal income distribution", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "High exports and high imports", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "\"Brain Drain\" refers to:",
                'answer' => "d",
                'explanation' => "Brain drain is the emigration of highly trained or intelligent people from a particular country (usually developing) to another.",
                'options' => [
                    ['label' => 'a', 'text' => "Improvement in education systems", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Importing foreign labor", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Mental health crises in cities", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Loss of skilled human capital to other countries", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The \"Sustainable Development Goals\" (SDGs) aim to be achieved by the year:",
                'answer' => "c",
                'explanation' => "The United Nations established the 17 SDGs in 2015 with a target date of 2030.",
                'options' => [
                    ['label' => 'a', 'text' => "2020", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "2025", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "2030", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "2050", 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'question_text' => $q['question_text'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'points' => 1,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $o['label'],
                    'option_text' => $o['text'],
                    'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
