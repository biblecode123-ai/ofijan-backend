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

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Economics Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 30,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "A movement along the demand curve is caused by a change in:", 'answer' => "d", 'explanation' => "Only a change in the price of the good itself causes a movement along the curve. Changes in other factors (like income) shift the entire curve.",
                'options' => [
                ]
            ],
            [
                'question_text' => "If the price elasticity of demand is greater than 1, the demand is said to be:", 'answer' => "b", 'explanation' => "Demand is elastic when the percentage change in quantity demanded is greater than the percentage change in price (E > 1).",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Law of Diminishing Marginal Utility\" suggests that as consumption of a good increases:", 'answer' => "c", 'explanation' => "Each additional unit of a good consumed provides less additional satisfaction (utility) than the previous unit.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a perfectly competitive market, the firm is a \"price taker\" because:", 'answer' => "a", 'explanation' => "There are so many buyers and sellers that no individual firm has the market power to influence the prevailing market price.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following defines \"Marginal Revenue\" (MR)?", 'answer' => "b", 'explanation' => "Marginal Revenue is the change in total revenue resulting from the sale of one additional unit of output.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The point where the supply and demand curves intersect is known as:", 'answer' => "d", 'explanation' => "Equilibrium is the market state where the quantity demanded by consumers exactly matches the quantity supplied by producers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Price Ceiling\" set below the equilibrium price typically leads to:", 'answer' => "b", 'explanation' => "When a price is legally capped below equilibrium, quantity demanded exceeds quantity supplied, resulting in a persistent shortage.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Two goods are considered \"Substitutes\" if an increase in the price of one leads to:", 'answer' => "a", 'explanation' => "If the price of Coffee rises, consumers switch to Tea, causing the demand for Tea to increase.",
                'options' => [
                ]
            ],
            [
                'question_text' => "What is the primary objective of a rational consumer?", 'answer' => "c", 'explanation' => "Utility maximization is the core assumption in consumer theory—allocating limited income to achieve the highest possible level of satisfaction.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The total market value of all final goods and services produced within a country in a given period is:", 'answer' => "b", 'explanation' => "Gross Domestic Product (GDP) measures the value of production within a country’s borders, regardless of the nationality of the producers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is excluded from the calculation of GDP?", 'answer' => "d", 'explanation' => "GDP only includes final goods to avoid double-counting. Intermediate goods (like flour used to make bread) are excluded.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The formula for GDP using the expenditure approach is:", 'answer' => "a", 'explanation' => "GDP (Y) is the sum of Consumption (C), Investment (I), Government Purchases (G), and Net Exports (NX).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Real GDP\" differs from \"Nominal GDP\" because it is adjusted for:", 'answer' => "c", 'explanation' => "Real GDP uses constant base-year prices to measure the actual volume of production, removing the effects of inflation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"GDP Deflator\" is a measure used to track:", 'answer' => "b", 'explanation' => "The GDP deflator is a price index that reflects the overall price level of all goods and services produced domestically.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The Consumer Price Index (CPI) is primarily used to measure:", 'answer' => "a", 'explanation' => "CPI tracks the change in the cost of a fixed basket of goods and services typically purchased by a representative consumer.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A period of declining real GDP, typically lasting at least two consecutive quarters, is called a:", 'answer' => "c", 'explanation' => "A recession is characterized by a significant decline in economic activity across the economy, visible in real GDP, income, and employment.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Unemployment Rate\" is calculated as the percentage of:", 'answer' => "b", 'explanation' => "The unemployment rate is the number of unemployed people divided by the total Labor Force (employed + unemployed).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Unemployment caused by the time workers spend searching for the right job is:", 'answer' => "a", 'explanation' => "Frictional unemployment is short-term and occurs naturally as people move between jobs or enter the labor market.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Inflation that is driven by an increase in the cost of production (like oil prices) is called:", 'answer' => "d", 'explanation' => "Cost-push inflation occurs when the overall price level rises due to increases in the cost of wages and raw materials.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is considered a primary function of money?", 'answer' => "a", 'explanation' => "Money serves three main functions: a medium of exchange, a unit of account, and a store of value.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Liquidity\" of an asset refers to:", 'answer' => "b", 'explanation' => "Liquidity is the ease and speed with which an asset can be converted into the economy’s medium of exchange (cash) without significant loss in value.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a modern economy, \"Commodity Money\" differs from \"Fiat Money\" because commodity money:", 'answer' => "c", 'explanation' => "Commodity money (like gold) has intrinsic value in other uses, whereas fiat money has value only because of government decree.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The central bank’s primary tool for controlling the money supply is:", 'answer' => "d", 'explanation' => "Open Market Operations (buying and selling government bonds) is the most frequently used tool by central banks to influence the money supply.",
                'options' => [
                ]
            ],
            [
                'question_text' => "If the central bank wants to decrease the money supply, it should:", 'answer' => "b", 'explanation' => "Selling government bonds removes liquidity from the banking system, thereby decreasing the money supply.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Reserve Requirement\" is the:", 'answer' => "a", 'explanation' => "This is the minimum percentage of deposits that commercial banks are legally required to hold as reserves rather than lending out.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Money Multiplier\" is calculated as:", 'answer' => "b", 'explanation' => "The money multiplier (1/R) indicates the maximum amount of money the banking system generates with each dollar of excess reserves.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Bank Run\" occurs when:", 'answer' => "d", 'explanation' => "A bank run happens when a large number of customers withdraw their deposits simultaneously because they believe the bank might become insolvent.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The main goal of \"Expansionary Monetary Policy\" is to:", 'answer' => "a", 'explanation' => "By increasing the money supply and lowering interest rates, expansionary policy aims to stimulate investment and reduce unemployment during a recession.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Fiscal policy refers to changes in:", 'answer' => "c", 'explanation' => "Fiscal policy involves the use of government spending and taxation to influence the level of aggregate demand in the economy.",
                'options' => [
                ]
            ],
            [
                'question_text' => "If the government increases spending without increasing taxes, it is likely to result in a:", 'answer' => "b", 'explanation' => "When government spending (G) exceeds tax revenue (T), the result is a budget deficit, which must be financed by borrowing.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following acts as an \"Automatic Stabilizer\" in the economy?", 'answer' => "a", 'explanation' => "Automatic stabilizers, like progressive income taxes and unemployment benefits, naturally offset fluctuations in economic activity without needing new legislation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Aggregate Demand\" curve slopes downward because of the:", 'answer' => "d", 'explanation' => "The downward slope is explained by the wealth effect (lower prices increase purchasing power), the interest rate effect, and the exchange rate effect.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Stagflation\" is characterized by:", 'answer' => "b", 'explanation' => "Stagflation occurs when the economy experiences stagnant growth (high unemployment) and high inflation simultaneously, often due to a supply shock.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Long-Run Aggregate Supply\" (LRAS) curve is vertical because:", 'answer' => "c", 'explanation' => "In the long run, an economys production (potential GDP) is determined by its resources and technology, not by the overall price level.",
                'options' => [
                ]
            ],
            [
                'question_text' => "An \"Absolute Advantage\" in trade occurs when a country can:", 'answer' => "a", 'explanation' => "Absolute advantage is the ability to produce more of a good or service using the same amount of resources as another country.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Tariff\" is defined as a:", 'answer' => "c", 'explanation' => "A tariff is a tax imposed specifically on imported goods to protect domestic industries or generate government revenue.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Balance of Trade\" is the difference between:", 'answer' => "d", 'explanation' => "The balance of trade is the value of a nation’s exports of goods minus the value of its imports of goods.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The price of one country’s currency in terms of another country’s currency is the:", 'answer' => "b", 'explanation' => "The exchange rate determines how much of one currency is needed to purchase a unit of another.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Flexible\" or \"Floating\" exchange rate system is determined by:", 'answer' => "a", 'explanation' => "In a floating system, the value of the currency is allowed to fluctuate according to the foreign exchange market based on supply and demand.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following would likely cause a country’s currency to appreciate?", 'answer' => "d", 'explanation' => "Higher domestic interest rates attract foreign capital, increasing the demand for the domestic currency.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Purchasing Power Parity\" (PPP) theory suggests that in the long run:", 'answer' => "b", 'explanation' => "PPP implies that exchange rates should adjust so that a unit of currency can buy the same amount of goods and services in any country.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Economic Development\" differs from \"Economic Growth\" because it also includes:", 'answer' => "a", 'explanation' => "While growth focuses on GDP/output, development includes qualitative changes like improved literacy, health, and reduced poverty.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The Human Development Index (HDI) is a composite measure that includes:", 'answer' => "c", 'explanation' => "HDI tracks three dimensions: a long and healthy life (longevity), knowledge (education), and a decent standard of living (GNI per capita).",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Vicious Cycle of Poverty\" implies that:", 'answer' => "b", 'explanation' => "Low income leads to low savings and investment, which in turn leads to low productivity and continued low income.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Foreign Direct Investment (FDI) occurs when:", 'answer' => "d", 'explanation' => "FDI involves a firm or individual from one country making a physical investment (like building a factory) into business interests in another country.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Capital Account\" in the Balance of Payments records:", 'answer' => "a", 'explanation' => "The capital account (often grouped with the financial account) records the net flow of investment and loans into and out of a country.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Market Failure\" occurs when:", 'answer' => "c", 'explanation' => "Market failure happens when the free market mechanism fails to allocate resources efficiently, leading to a loss of social welfare.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is an example of a \"Negative Externality\"?", 'answer' => "b", 'explanation' => "Pollution is a classic negative externality where the production of a good imposes a cost on a third party who is not involved in the transaction.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Public goods are characterized by being:", 'answer' => "a", 'explanation' => "Public goods (like national defense) are non-excludable (you cannot stop someone from using it) and non-rivalrous (one person’s use does not reduce availability for others).",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Free-Rider Problem\" is most closely associated with:", 'answer' => "d", 'explanation' => "Because public goods are non-excludable, individuals have an incentive to let others pay for the good while they consume it for free.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Natural Monopoly\" occurs when:", 'answer' => "b", 'explanation' => "A natural monopoly exists when a single firm can supply the entire market at a lower cost than two or more firms could, usually due to massive economies of scale.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In Game Theory, a \"Nash Equilibrium\" is a situation where:", 'answer' => "c", 'explanation' => "A Nash Equilibrium occurs when each player chooses the best strategy possible, given the strategies chosen by the other players.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Prisoner’s Dilemma\" demonstrates why:", 'answer' => "a", 'explanation' => "It shows that two rational individuals might not cooperate, even if it appears that it is in their best interest to do so.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Asymmetric information occurs when:", 'answer' => "b", 'explanation' => "This happens when one party in a transaction has more or better information than the other (e.g., a used car seller knowing more than the buyer).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a government intervention to correct a positive externality?", 'answer' => "d", 'explanation' => "Subsidies (like for vaccinations or education) encourage increased consumption/production of goods that provide external benefits to society.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Moral Hazard\" refers to the tendency of:", 'answer' => "a", 'explanation' => "Moral hazard occurs when a person takes more risks because someone else bears the cost of those risks (common in insurance markets).",
                'options' => [
                ]
            ],
            [
                'question_text' => "In an \"Oligopoly\" market structure, the most distinguishing feature is:", 'answer' => "b", 'explanation' => "Oligopolies consist of a few large firms whose decisions regarding price and output are interdependent.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Cartel\" is a group of firms that formally agree to:", 'answer' => "a", 'explanation' => "Cartels act like a monopoly by coordinating prices and limiting output to maximize joint profits.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Monopolistic competition is characterized by:", 'answer' => "c", 'explanation' => "This market features many firms selling differentiated products, giving them some control over price.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Marginal Product of Labor\" (MPL) is defined as:", 'answer' => "b", 'explanation' => "MPL is the additional output produced by hiring one more unit of labor while keeping other inputs constant.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Law of Diminishing Marginal Returns\" states that as more of a variable input is added to a fixed input:", 'answer' => "d", 'explanation' => "Eventually, the marginal product of the variable input will decline as the fixed factor becomes overcrowded.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Average Total Cost (ATC) is calculated as:", 'answer' => "a", 'explanation' => "ATC is the sum of all costs (fixed and variable) divided by the total number of units produced.",
                'options' => [
                ]
            ],
            [
                'question_text' => "When Marginal Cost (MC) is less than Average Total Cost (ATC):", 'answer' => "c", 'explanation' => "If the cost of the next unit is lower than the average, it pulls the average down.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Economies of Scale\" occur when:", 'answer' => "a", 'explanation' => "This happens when the long-run average total cost declines as the quantity of output increases.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Shutdown Point\" for a firm in the short run occurs when price falls below:", 'answer' => "d", 'explanation' => "If price cannot even cover Average Variable Cost, the firm minimizes losses by stopping production immediately.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The satisfaction or pleasure received from consuming a good or service is called:", 'answer' => "b", 'explanation' => "In economics, utility is the measure of \"usefulness\" or satisfaction a consumer derives from a product.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Law of Diminishing Marginal Utility\" states that as a person consumes more of a good:", 'answer' => "a", 'explanation' => "While total utility may increase, the extra satisfaction gained from each additional unit consumed eventually decreases.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A consumer is in equilibrium when they allocate their income such that:", 'answer' => "c", 'explanation' => "Equilibrium is reached when the marginal utility per dollar spent is equal across all goods purchased (MUx/Px = MUy/Py).",
                'options' => [
                ]
            ],
            [
                'question_text' => "An \"Indifference Curve\" shows combinations of two goods that yield:", 'answer' => "d", 'explanation' => "By definition, every point on an indifference curve provides the consumer with the exact same level of total utility.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The slope of an indifference curve is known as the:", 'answer' => "b", 'explanation' => "The Marginal Rate of Substitution (MRS) represents the rate at which a consumer is willing to trade one good for another while staying equally satisfied.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Consumer Surplus\" is the difference between:", 'answer' => "a", 'explanation' => "It is the gain obtained by consumers because they are able to purchase a product for a price that is less than the highest price they were willing to pay.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Price Ceiling\" set below the equilibrium price typically results in:", 'answer' => "c", 'explanation' => "Because the price is artificially low, quantity demanded exceeds quantity supplied, creating a persistent shortage.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The loss in total surplus that occurs when a market is not in equilibrium (e.g., due to a tax) is:", 'answer' => "d", 'explanation' => "Deadweight loss represents the cost to society created by market inefficiency, where the loss to buyers and sellers exceeds the revenue raised by the government.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Price Floor\" like the minimum wage is designed to help:", 'answer' => "b", 'explanation' => "Price floors are typically set above equilibrium to guarantee a minimum income for sellers (or workers in the labor market).",
                'options' => [
                ]
            ],
            [
                'question_text' => "If the price elasticity of demand is 0.5, the demand is considered:", 'answer' => "a", 'explanation' => "Demand is inelastic when the absolute value of the elasticity is less than 1, meaning consumers are relatively unresponsive to price changes.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a \"Perfectly Competitive\" market, a single firm is a:", 'answer' => "b", 'explanation' => "Because there are many buyers and sellers of an identical product, no single firm can influence the market price.",
                'options' => [
                ]
            ],
            [
                'question_text' => "For a perfectly competitive firm, Marginal Revenue (MR) is always equal to:", 'answer' => "a", 'explanation' => "Since the firm can sell any quantity at the market price, every additional unit sold adds exactly the price to total revenue.",
                'options' => [
                ]
            ],
            [
                'question_text' => "To maximize profit, a firm should produce the quantity where:", 'answer' => "c", 'explanation' => "The profit-maximization rule (MR = MC) applies to all firms regardless of market structure.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Monopoly\" is a market structure characterized by:", 'answer' => "d", 'explanation' => "A monopoly exists when there is only one seller of a product for which there are no close substitutes.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a common \"Barrier to Entry\" in a monopoly?", 'answer' => "b", 'explanation' => "Barriers like patents, government licenses, or exclusive ownership of resources prevent other firms from entering the market.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Unlike a competitive firm, a monopolist faces a demand curve that is:", 'answer' => "a", 'explanation' => "Because the monopolist is the entire market, it faces the downward-sloping market demand curve.",
                'options' => [
                ]
            ],
            [
                'question_text' => "For a monopolist, Marginal Revenue (MR) is always:", 'answer' => "c", 'explanation' => "To sell more units, a monopolist must lower the price on all units sold, making MR less than the price of the last unit.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Price Discrimination\" occurs when a firm:", 'answer' => "b", 'explanation' => "This practice involves charging different prices to different consumers for the same good based on their willingness to pay, not due to cost differences.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Compared to perfect competition, a monopoly usually results in:", 'answer' => "d", 'explanation' => "Monopolies typically restrict output to raise prices, leading to lower quantity and higher prices for consumers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A \"Natural Monopoly\" is most likely to occur in which industry?", 'answer' => "a", 'explanation' => "Industries like water or electricity utilities have such high fixed costs that it is most efficient for one firm to serve the entire area.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The demand for labor is considered a \"Derived Demand\" because it depends on:", 'answer' => "b", 'explanation' => "Firms do not hire labor for its own sake, but because of the demand for the goods and services that labor helps produce.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Value of Marginal Product of Labor\" (VMPL) is calculated as:", 'answer' => "c", 'explanation' => "VMPL is the marginal product of labor multiplied by the market price of the output (VMPL = MPL x P).",
                'options' => [
                ]
            ],
            [
                'question_text' => "A profit-maximizing firm will hire workers up to the point where the wage rate equals:", 'answer' => "a", 'explanation' => "A firm hiring in a competitive labor market will hire until the cost of the last worker (wage) equals the revenue that worker generates (VMPL).",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which economic school of thought emphasizes that \"Supply creates its own demand\"?", 'answer' => "d", 'explanation' => "This is known as Say’s Law, a pillar of Classical Economics, suggesting that production is the source of demand.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Keynesian economics argues that the main cause of the Great Depression was:", 'answer' => "b", 'explanation' => "Keynesians believe that inadequate aggregate demand (spending) leads to prolonged periods of high unemployment.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Monetarist\" school, led by Milton Friedman, argues that inflation is always:", 'answer' => "c", 'explanation' => "Monetarists believe inflation is primarily caused by an excessive growth in the money supply relative to the economy’s output.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the \"Harrod-Domar Model,\" economic growth depends on:", 'answer' => "a", 'explanation' => "This model highlights the relationship between the level of savings and the capital-output ratio as the primary drivers of growth.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Dual Economy\" model typically describes a developing country with:", 'answer' => "b", 'explanation' => "A dual economy features a modern industrial sector coexisting with a traditional, often subsistence-based, agricultural sector.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Brain Drain\" refers to:", 'answer' => "d", 'explanation' => "Brain drain is the emigration of highly trained or intelligent people from a particular country (usually developing) to another.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Sustainable Development Goals\" (SDGs) aim to be achieved by the year:", 'answer' => "c", 'explanation' => "The United Nations established the 17 SDGs in 2015 with a target date of 2030.",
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
