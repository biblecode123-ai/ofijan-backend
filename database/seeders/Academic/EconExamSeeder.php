<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EconExamSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $examTitle = 'Econ Exit Exam 2018';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'category_name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', $examTitle)->delete();
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'category_id' => $categoryId,
            'department_id' => null,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        // 3. Questions Data
        $questions = [
            [
                'topic' => "Microeconomics",
                'text' => "The law of demand states that, ceteris paribus, as the price of a good increases:",
                'explanation' => "The law of demand states that, ceteris paribus, as the price of a good increases:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Quantity demanded decreases", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "A movement along the demand curve is caused by a change in:",
                'explanation' => "A movement along the demand curve is caused by a change in:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Consumer income", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "If the price elasticity of demand is greater than 1, the demand is said to be:",
                'explanation' => "If the price elasticity of demand is greater than 1, the demand is said to be:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Inelastic", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "The \"Law of Diminishing Marginal Utility\" suggests that as consumption of a good increases:",
                'explanation' => "The \"Law of Diminishing Marginal Utility\" suggests that as consumption of a good increases:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Total utility decreases", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "In a perfectly competitive market, the firm is a \"price taker\" because:",
                'explanation' => "In a perfectly competitive market, the firm is a \"price taker\" because:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "The firm faces a horizontal demand curve", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "Which of the following defines \"Marginal Revenue\" (MR)?",
                'explanation' => "Which of the following defines \"Marginal Revenue\" (MR)?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Total Revenue divided by Quantity", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "The point where the supply and demand curves intersect is known as:",
                'explanation' => "The point where the supply and demand curves intersect is known as:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Scarcity", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "A \"Price Ceiling\" set below the equilibrium price typically leads to:",
                'explanation' => "A \"Price Ceiling\" set below the equilibrium price typically leads to:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "A market surplus", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "Two goods are considered \"Substitutes\" if an increase in the price of one leads to:",
                'explanation' => "Two goods are considered \"Substitutes\" if an increase in the price of one leads to:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "An increase in demand for the other", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "What is the primary objective of a rational consumer?",
                'explanation' => "What is the primary objective of a rational consumer?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Minimizing total consumption", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The total market value of all final goods and services produced within a country in a given period is:",
                'explanation' => "The total market value of all final goods and services produced within a country in a given period is:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Gross National Product", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "Which of the following is excluded from the calculation of GDP?",
                'explanation' => "Which of the following is excluded from the calculation of GDP?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Exported services", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The formula for GDP using the expenditure approach is:",
                'explanation' => "The formula for GDP using the expenditure approach is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "C + I + G + (X - M)", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "\"Real GDP\" differs from \"Nominal GDP\" because it is adjusted for:",
                'explanation' => "\"Real GDP\" differs from \"Nominal GDP\" because it is adjusted for:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Population growth", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The \"GDP Deflator\" is a measure used to track:",
                'explanation' => "The \"GDP Deflator\" is a measure used to track:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Unemployment", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The Consumer Price Index (CPI) is primarily used to measure:",
                'explanation' => "The Consumer Price Index (CPI) is primarily used to measure:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Inflation", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "A period of declining real GDP, typically lasting at least two consecutive quarters, is called a:",
                'explanation' => "A period of declining real GDP, typically lasting at least two consecutive quarters, is called a:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Expansion", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The \"Unemployment Rate\" is calculated as the percentage of:",
                'explanation' => "The \"Unemployment Rate\" is calculated as the percentage of:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "The total population", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "Unemployment caused by the time workers spend searching for the right job is:",
                'explanation' => "Unemployment caused by the time workers spend searching for the right job is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Frictional unemployment", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "Inflation that is driven by an increase in the cost of production (like oil prices) is called:",
                'explanation' => "Inflation that is driven by an increase in the cost of production (like oil prices) is called:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Demand-pull inflation", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The price of one country’s currency in terms of another country’s currency is the:",
                'explanation' => "The price of one country’s currency in terms of another country’s currency is the:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Interest rate", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "A \"Flexible\" or \"Floating\" exchange rate system is determined by:",
                'explanation' => "A \"Flexible\" or \"Floating\" exchange rate system is determined by:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Market supply and demand", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "When a currency’s value increases under a floating exchange rate system, it is said to:",
                'explanation' => "When a currency’s value increases under a floating exchange rate system, it is said to:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Devalue", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "Which of the following would likely cause a country’s currency to appreciate?",
                'explanation' => "Which of the following would likely cause a country’s currency to appreciate?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "High domestic inflation", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The \"Purchasing Power Parity\" (PPP) theory suggests that in the long run:",
                'explanation' => "The \"Purchasing Power Parity\" (PPP) theory suggests that in the long run:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Interest rates will be equal everywhere", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Development Economics",
                'text' => "\"Economic Development\" differs from \"Economic Growth\" because it also includes:",
                'explanation' => "\"Economic Development\" differs from \"Economic Growth\" because it also includes:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Improvements in life expectancy and literacy", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Development Economics",
                'text' => "The Human Development Index (HDI) is a composite measure that includes:",
                'explanation' => "The Human Development Index (HDI) is a composite measure that includes:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "GDP and military strength", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Development Economics",
                'text' => "A \"Vicious Cycle of Poverty\" implies that:",
                'explanation' => "A \"Vicious Cycle of Poverty\" implies that:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Wealth naturally trickles down", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "Foreign Direct Investment (FDI) occurs when:",
                'explanation' => "Foreign Direct Investment (FDI) occurs when:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Foreigners buy domestic government bonds", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Macroeconomics",
                'text' => "The \"Capital Account\" in the Balance of Payments records:",
                'explanation' => "The \"Capital Account\" in the Balance of Payments records:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Net changes in national ownership of assets", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "A \"Market Failure\" occurs when:",
                'explanation' => "A \"Market Failure\" occurs when:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Prices are too high for consumers", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "Which of the following is an example of a \"Negative Externality\"?",
                'explanation' => "Which of the following is an example of a \"Negative Externality\"?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "A flu shot that protects others", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "Public goods are characterized by being:",
                'explanation' => "Public goods are characterized by being:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Non-excludable and non-rivalrous", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "The \"Free-Rider Problem\" is most closely associated with:",
                'explanation' => "The \"Free-Rider Problem\" is most closely associated with:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Private goods", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "A \"Natural Monopoly\" occurs when:",
                'explanation' => "A \"Natural Monopoly\" occurs when:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Government grants an exclusive license", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Game Theory",
                'text' => "In Game Theory, a \"Nash Equilibrium\" is a situation where:",
                'explanation' => "In Game Theory, a \"Nash Equilibrium\" is a situation where:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "One player wins and the other loses", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Game Theory",
                'text' => "The \"Prisoner’s Dilemma\" demonstrates why:",
                'explanation' => "The \"Prisoner’s Dilemma\" demonstrates why:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Cooperation is difficult to maintain", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "Asymmetric information occurs when:",
                'explanation' => "Asymmetric information occurs when:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Both parties have perfect information", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "Which of the following is a government intervention to correct a positive externality?",
                'explanation' => "Which of the following is a government intervention to correct a positive externality?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Imposing a corrective tax", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Microeconomics",
                'text' => "\"Moral Hazard\" refers to the tendency of:",
                'explanation' => "\"Moral Hazard\" refers to the tendency of:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Insured people to take less care", 'is_correct' => true],
                ]
            ],
        ];

        // 4. Insert Questions and Options
        foreach ($questions as $qData) {
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (!$topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            foreach ($qData['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
    }
}