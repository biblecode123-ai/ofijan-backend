<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CostAndManagementAccountingExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10016;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $accountingDeptId = DB::table('departments')->where('topic_name', 'Accounting')->value('id');

        if (!$accountingDeptId) {
            $this->command->error('Accounting department not found!');
            return;
        }

        // 1. Create course
        DB::table('courses')->insertOrIgnore([
            ['id' => 29, 'code' => 'ACCT-304', 'name' => 'Cost and Management Accounting', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Link course to Accounting department via pivot
        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 29, 'department_id' => $accountingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Cost and Management Accounting (ACCT-304).');

        // 3. Create/update exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Cost and Management Accounting Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $accountingDeptId,
            'course_id' => 29,
            'total_time' => 180,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Delete existing questions for this exam
        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        // 5. Questions data
        $questions = [
            [
                'question_text' => 'Basic objectives of cost accounting is',
                'answer' => 'C. cost ascertainment.',
                'explanation' => 'The basic objective of cost accounting is cost ascertainment - determining the cost of products or services.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'tax compliance.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'financial audit.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost ascertainment.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'profit analysis.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Direct cost incurred can be identified with',
                'answer' => 'B. each unit of output.',
                'explanation' => 'Direct costs can be directly identified with and traced to each unit of output.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'each department.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'each unit of output.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'each month.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'each executive.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Overhead cost is the total of',
                'answer' => 'A. all indirect costs.',
                'explanation' => 'Overhead costs represent all indirect costs incurred in the production process.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'all indirect costs.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'all direct costs.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'indirect and direct costs.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'all specific costs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Imputed cost is a',
                'answer' => 'A. notional cost.',
                'explanation' => 'Imputed cost is a notional or hypothetical cost that does not involve actual cash outlay.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'notional cost.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'real cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'normal cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'variable cost.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Operating costing is suitable for',
                'answer' => 'D. service industries.',
                'explanation' => 'Operating costing is used in service industries such as transport, hospitals, and utilities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'job order business.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'contractors.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sugar industries.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'service industries.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Process costing is suitable for',
                'answer' => 'B. oil refining firms.',
                'explanation' => 'Process costing is suitable for industries where production is continuous, such as oil refining.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'hospitals.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'oil refining firms.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'transport firms.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'brick laying firms.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost classification can be done in',
                'answer' => 'D. several ways.',
                'explanation' => 'Costs can be classified in several ways - by nature, function, behavior, traceability, etc.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'two ways.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'three ways.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'four ways.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'several ways.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Costing refers to the techniques and processes of',
                'answer' => 'A. ascertainment of costs.',
                'explanation' => 'Costing involves the techniques and processes used to ascertain the cost of products or services.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'ascertainment of costs.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'allocation of costs.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'apportion of costs.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'distribution of costs.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost accounting was developed because of the',
                'answer' => 'A. limitations of the financial accounting.',
                'explanation' => 'Cost accounting was developed to overcome the limitations of financial accounting in providing detailed cost information.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'limitations of the financial accounting.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'limitations of the management accounting.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'limitations of the human resource accounting.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'limitations of the double entry accounting.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Multiple costing is a technique of using two or more costing methods for ascertainment of cost by',
                'answer' => 'A. the same firm.',
                'explanation' => 'Multiple costing involves using two or more costing methods by the same firm for different products or departments.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the same firm.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'the several firms.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the same industry.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'the several industries.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Wages paid to a labour who was engaged in production activities can be termed as',
                'answer' => 'A. direct cost.',
                'explanation' => 'Wages paid to production labor are directly traceable to the product and are classified as direct cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'direct cost.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'indirect cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sunk cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'imputed cost.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The cost which is to be incurred even when a business unit is closed is a',
                'answer' => 'D. Shutdown cost.',
                'explanation' => 'Shutdown costs are those that must be incurred even when a business unit is temporarily closed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'imputed cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'historical cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sunk cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Shutdown cost.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Classification of cost is useful',
                'answer' => 'C. to identify costs.',
                'explanation' => 'Classification of costs helps in identifying and organizing costs for various management purposes.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'to find gross profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'to find net profit.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'to identify costs.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'to identify efficiency.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Elements of costs are',
                'answer' => 'A. three types.',
                'explanation' => 'The three elements of cost are Material, Labour, and Expenses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'three types.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'four types.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'five types.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'seven types.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Direct expenses are also called',
                'answer' => 'B. chargeable expenses.',
                'explanation' => 'Direct expenses are also known as chargeable expenses as they can be charged directly to a specific cost unit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'major expenses.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'chargeable expenses.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'overhead expenses.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sundry expenses.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Indirect material used in production is classified as',
                'answer' => 'D. production overhead.',
                'explanation' => 'Indirect material used in production is part of production overhead (factory overhead).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'office overhead.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'selling overhead.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'distribution overhead.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'production overhead.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Warehouse rent is a part of',
                'answer' => 'C. distribution cost.',
                'explanation' => 'Warehouse rent is part of distribution costs as it relates to storing finished goods for distribution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'prime cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'factory cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'distribution cost.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'production cost.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Indirect material scrap is adjusted along with',
                'answer' => 'B. factory cost.',
                'explanation' => 'Scrap of indirect material is adjusted along with factory cost (works cost).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'prime cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'factory cost.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'labour cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost of goods sold.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not considered for preparation of cost sheet?',
                'answer' => 'B. Goodwill written off.',
                'explanation' => 'Goodwill written off is a financial accounting item and is not included in a cost sheet.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Factory cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Goodwill written off.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Selling cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Labour cost.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sale of defectives is reduced from',
                'answer' => 'C. cost of production.',
                'explanation' => 'Sale of defectives is deducted from the cost of production to arrive at the net cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'prime cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'works cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost of production.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'cost of sales.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Tender is an',
                'answer' => 'C. estimation of selling price.',
                'explanation' => 'A tender is an estimation of the selling price submitted in response to a customer inquiry.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'estimation of profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'estimation of cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'estimation of selling price.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'estimation of units.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Cost of sales plus profit is',
                'answer' => 'A. Selling price.',
                'explanation' => 'Selling price = Cost of sales + Profit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Selling price.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'value of finished product.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'value of goods produced.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'value of stocks.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Prime cost includes',
                'answer' => 'C. Direct materials, direct wages and direct expenses.',
                'explanation' => 'Prime cost is the aggregate of direct materials, direct wages, and direct expenses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Direct materials, direct wages and indirect expenses.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Indirect materials and indirect labour and indirect expenses.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Direct materials, direct wages and direct expenses.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Direct materials, indirect wages and indirect expenses.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Total of all direct costs is termed as',
                'answer' => 'A. prime cost.',
                'explanation' => 'Prime cost is the total of all direct costs (direct materials + direct labour + direct expenses).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'prime cost.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'works cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost of sales.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost of production.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Depreciation of plant and machinery is a part of',
                'answer' => 'A. factory overhead.',
                'explanation' => 'Depreciation on plant and machinery is a factory overhead cost as it relates to production facilities.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'factory overhead.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'selling overhead.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'distribution overhead.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'administration overhead.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Audit fees is a part of',
                'answer' => 'D. administration overhead.',
                'explanation' => 'Audit fees are part of administration overhead as they relate to the overall management of the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'works on cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'selling overhead.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'distribution overhead.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'administration overhead.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Counting house salary is part of',
                'answer' => 'D. administration overhead.',
                'explanation' => 'Counting house (accounts department) salary is an administration overhead.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'factory overhead.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'selling overhead.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'distribution overhead.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'administration overhead.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Factory overhead can be charged on the basis of',
                'answer' => 'A. material cost.',
                'explanation' => 'Factory overhead is commonly charged on the basis of direct material cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material cost.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'labour cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'prime cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'direct expenses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Office and administrative expenses can be charged on the basis of',
                'answer' => 'C. prime cost.',
                'explanation' => 'Office and administrative expenses are commonly charged on the basis of prime cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'labour cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'prime cost.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'factory cost.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Selling and distribution expenses can be charged on the basis of',
                'answer' => 'C. prime cost.',
                'explanation' => 'Selling and distribution expenses are commonly charged on the basis of prime cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'labour cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'prime cost.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'factory cost.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratios which reflect managerial efficiency in handling the assets is',
                'answer' => 'A. turnover ratios',
                'explanation' => 'Turnover ratios measure how efficiently assets are being utilized by management.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'turnover ratios', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'profitability ratios.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'short term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'long term solvency ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratios which reveal the final result of the managerial policies and performance is',
                'answer' => 'B. profitability ratios.',
                'explanation' => 'Profitability ratios reveal the final results of management policies and overall business performance.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'turnover ratios.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'profitability ratios.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'short term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'long term solvency ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Return on investment is a',
                'answer' => 'C. profitability ratios.',
                'explanation' => 'Return on investment (ROI) is a profitability ratio that measures returns relative to capital employed.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'turnover ratios.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'short term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'profitability ratios.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'long term solvency ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Net profit ratio is a',
                'answer' => 'D. profitability ratio.',
                'explanation' => 'Net profit ratio is a profitability ratio that measures net profit relative to sales.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'turnover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'long term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'short term solvency ratio', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'profitability ratio.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Stock turnover ratio is a',
                'answer' => 'A. turnover ratio.',
                'explanation' => 'Stock turnover ratio measures how efficiently inventory is managed, making it a turnover ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'turnover ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'profitability ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'short term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'long term solvency ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Current ratio is a',
                'answer' => 'A. short-term solvency ratio.',
                'explanation' => 'Current ratio measures the ability to pay short-term obligations, making it a short-term solvency ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'short-term solvency ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'long-term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'profitability ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Proprietary ratio is a',
                'answer' => 'B. long-term solvency ratio.',
                'explanation' => 'Proprietary ratio measures the proportion of shareholders\' funds to total assets, indicating long-term solvency.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'short-term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'long-term solvency ratio.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'profitability ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed assets ratio is a',
                'answer' => 'B. long-term solvency ratio.',
                'explanation' => 'Fixed assets ratio measures long-term financial stability and is a long-term solvency ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'short-term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'long-term solvency ratio.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'profitability ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed assets turnover ratio is a',
                'answer' => 'D. turnover ratio.',
                'explanation' => 'Fixed assets turnover ratio measures how efficiently fixed assets generate sales, making it a turnover ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'short-term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'long-term solvency ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'profitability ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'turnover ratio.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The ratio which measures the profit in relation to capital employed is known as',
                'answer' => 'A. return on investment.',
                'explanation' => 'Return on Investment (ROI) measures profit relative to the capital employed in the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'return on investment.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'gross profit ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'operating ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'operating profit ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratio which determines the profitability from the shareholder\'s point of view is',
                'answer' => 'C. return on shareholders funds.',
                'explanation' => 'Return on Shareholders\' Funds measures profitability from the shareholders\' perspective.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'return on investment.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'gross profit ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'return on shareholders funds.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'operating profit ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Return on equity is also called',
                'answer' => 'D. return on net worth.',
                'explanation' => 'Return on Equity (ROE) is also called Return on Net Worth as equity represents net worth.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'return on investment.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'gross profit ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'return on shareholders funds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'return on net worth.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Prepaid expenses is an example of',
                'answer' => 'B. current assets.',
                'explanation' => 'Prepaid expenses are current assets as they represent benefits to be received within one year.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fixed assets.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'current assets.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'fictitious assets.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'current liabilities.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratio which is calculated to measure the productivity of total assets is',
                'answer' => 'C. return on total assets.',
                'explanation' => 'Return on Total Assets measures how efficiently a company uses its total assets to generate profit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'return on equity.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'return on shareholders\' funds.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'return on total assets.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'return on equity share holders\' funds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratio which shows the proportion of profits retained in the business out of the current year\'s profits is',
                'answer' => 'A. Retained earnings ratio.',
                'explanation' => 'The retained earnings ratio shows the proportion of current year profits retained in the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Retained earnings ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'payout ratio', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Earnings per share.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Price earnings ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratio which indicates earnings per share reflected by the market price is',
                'answer' => 'D. price earnings ratio.',
                'explanation' => 'The Price Earnings (P/E) ratio relates market price per share to earnings per share.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'retained earnings ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'pay out ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'earnings per share.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'price earnings ratio.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The ratio establishes the relationship between profit before interest and tax and fixed interest charges is',
                'answer' => 'A. interest cover ratio.',
                'explanation' => 'Interest cover ratio measures the ability to pay interest by comparing PBIT with interest charges.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'interest cover ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'fixed dividend cover ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'debt service coverage ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'dividend yield ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratio shows the preference dividend as a proportion of profit available for shareholders is',
                'answer' => 'B. fixed dividend cover ratio.',
                'explanation' => 'Fixed dividend cover ratio measures the ability to pay preference dividends from available profits.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'interest cover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'fixed dividend cover ratio.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'debt service coverage ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'dividend yield ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The dividend is related to the market value of shares in',
                'answer' => 'D. dividend yield ratio.',
                'explanation' => 'Dividend yield ratio relates the dividend per share to the market value per share.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'interest cover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'fixed dividend cover ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'debt service coverage ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'dividend yield ratio.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Turnover ratio is also known as',
                'answer' => 'A. activity ratios.',
                'explanation' => 'Turnover ratios are also called activity ratios as they measure the activity level of business operations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'activity ratios.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'solvency ratios.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'liquidity ratios.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'profitability ratios.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Inventory or stock turnover ratio is also called',
                'answer' => 'A. stock velocity ratio.',
                'explanation' => 'Stock turnover ratio is also known as stock velocity ratio as it measures the speed of inventory movement.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock velocity ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'debtors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'creditors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which ratio is calculated to ascertain the efficiency of inventory management in terms of capital investment?',
                'answer' => 'A. stock velocity ratio.',
                'explanation' => 'Stock velocity ratio measures the efficiency of inventory management in terms of capital invested in stock.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock velocity ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'debtors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'creditors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The ratio which measures the relationship between the cost of goods sold and the amount of average inventory is',
                'answer' => 'A. Stock turnover ratio.',
                'explanation' => 'Stock turnover ratio measures the relationship between cost of goods sold and average inventory.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Stock turnover ratio.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'debtors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'creditors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sales - Gross Profit =',
                'answer' => 'D. cost of goods sold.',
                'explanation' => 'Sales minus Gross Profit equals Cost of Goods Sold.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'net profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'administrative expenses.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'cost of production.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost of goods sold.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Opening stock + purchases + direct expenses - closing stock =',
                'answer' => 'D. cost of goods sold.',
                'explanation' => 'Cost of Goods Sold = Opening Stock + Purchases + Direct Expenses - Closing Stock.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'net profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'cost of production', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'administrative expenses.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost of goods sold.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which ratio measures the number of times the receivables are rotated in a year in terms of sales?',
                'answer' => 'B. debtors turnover ratio.',
                'explanation' => 'Debtors turnover ratio measures how many times receivables are collected in a year.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock turnover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debtors turnover ratio.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'creditors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Debtors turnover ratio is also called',
                'answer' => 'B. debtors velocity ratio.',
                'explanation' => 'Debtors turnover ratio is also known as debtors velocity ratio.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock turnover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debtors velocity ratio.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'creditors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Creditors turnover ratio is also called',
                'answer' => 'C. accounts payables ratio.',
                'explanation' => 'Creditors turnover ratio is also called accounts payable ratio as it relates to amounts owed to creditors.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock turnover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'debtors velocity ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'accounts payables ratio.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The indicates the number of times the payables rotate in a year is',
                'answer' => 'C. creditors velocity ratio.',
                'explanation' => 'Creditors velocity ratio indicates how many times payables rotate in a year.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'stock turnover ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'stock turnover ratio.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'creditors velocity ratio.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'working capital turnover ratio.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Funds flow statement is based on the',
                'answer' => 'A. working capital concept of funds.',
                'explanation' => 'Funds flow statement is based on the working capital concept of funds (current assets minus current liabilities).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'working capital concept of funds.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'cash concept of funds.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'fixed assets concept of funds.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'long term funds.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All those assets which are converted into cash in the normal course of business within one year are known as',
                'answer' => 'B. current assets.',
                'explanation' => 'Current assets are those that are expected to be converted into cash within one year in the normal course of business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fixed assets.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'current assets.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'fictitious assets.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'wasting assets.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All those liabilities which are payable in cash in the normal course of business within a period of one year are called',
                'answer' => 'D. current liabilities.',
                'explanation' => 'Current liabilities are those that are payable within one year in the normal course of business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'long term liabilities.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'overdraft.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'short term loans.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'current liabilities.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Any transaction between a current account and another current account does not affect',
                'answer' => 'B. funds.',
                'explanation' => 'Transactions between two current accounts do not affect working capital (funds).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'funds.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'working capital.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Any transaction between a non-current account and another non-current account does not affect',
                'answer' => 'B. funds.',
                'explanation' => 'Transactions between two non-current accounts do not affect working capital (funds).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'funds.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'working capital.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Principle for preparation of working capital statement - Increase in current asset',
                'answer' => 'A. increases working capital.',
                'explanation' => 'An increase in current assets increases working capital (Working Capital = Current Assets - Current Liabilities).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increases working capital.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'decreases working capital.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'decrease fixed capital.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'increase fixed capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Principle for preparation of working capital statement - Decrease in current asset',
                'answer' => 'B. decreases working capital.',
                'explanation' => 'A decrease in current assets decreases working capital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increases working capital.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'decreases working capital.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'decrease fixed capital.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'increase fixed capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Principle for preparation of working capital statement - Increase in current liability',
                'answer' => 'B. decreases working capital.',
                'explanation' => 'An increase in current liabilities decreases working capital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increases working capital.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'decreases working capital.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'decrease fixed capital.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'increase fixed capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Principle for preparation of working capital statement - Decrease in current liability',
                'answer' => 'A. increases working capital.',
                'explanation' => 'A decrease in current liabilities increases working capital.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increases working capital.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'decreases working capital.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'decrease fixed capital', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'increase fixed capital.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Depreciation on fixed assets is',
                'answer' => 'D. non operating expense.',
                'explanation' => 'Depreciation is a non-operating expense as it is a non-cash charge against the use of fixed assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'non operating income.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'operating expense.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'operating income.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'non operating expense.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Production cost under marginal costing includes',
                'answer' => 'C. prime cost and variable overhead.',
                'explanation' => 'Under marginal costing, production cost includes only prime cost and variable overhead. Fixed overhead is treated as a period cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'prime cost only.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'prime cost and fixed overhead.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'prime cost and variable overhead.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'prime cost, variable overhead and fixed overhead.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the primary differences between marginal costing and absorption costing regarding the treatment of',
                'answer' => 'B. fixed overheads.',
                'explanation' => 'The primary difference between marginal and absorption costing is the treatment of fixed overheads.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'prime cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'fixed overheads.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'variable overheads.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'direct materials.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Absorption costing differs from marginal costing is the',
                'answer' => 'B. amount of costs assigned to individual units of products.',
                'explanation' => 'Absorption costing assigns both fixed and variable costs to products, while marginal costing assigns only variable costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fact that standard costs can be used with absorption costing but not with marginal costing.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'amount of costs assigned to individual units of products.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'kind of activities for which each can be used.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'amount of fixed costs that will be incurred.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Contribution margin is also known as',
                'answer' => 'A. marginal income.',
                'explanation' => 'Contribution margin is also known as marginal income as it represents the excess of sales over variable costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'marginal income.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'gross profit.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'net profit.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'net loss.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Period costs are',
                'answer' => 'D. fixed costs.',
                'explanation' => 'Period costs are fixed costs that are charged against revenue in the period they are incurred.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'overhead costs.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'prime cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'variable cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'fixed costs.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Contribution margin is equal to',
                'answer' => 'A. fixed cost - loss.',
                'explanation' => 'Contribution margin = Fixed Cost - Loss. Alternatively, Contribution = Sales - Variable Cost = Fixed Cost + Profit.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fixed cost - loss.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'profit + variable cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'sales - fixed cost- profit.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'sales - profit.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'P/V Ratio is an indicator of',
                'answer' => 'D. the rate of profit.',
                'explanation' => 'P/V Ratio (Profit/Volume ratio) indicates the rate of profit relative to sales.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the rate at which goods are sold.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'the volume of sales', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the volume of profit.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'the rate of profit.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Margin of Safety is the difference between',
                'answer' => 'B. actual sales and break-even sales.',
                'explanation' => 'Margin of Safety = Actual Sales - Break-even Sales.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'planned sales and planned profit.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'actual sales and break-even sales.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'planned sales and actual sales', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'planned sales and planned expenses.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An increase in variable costs',
                'answer' => 'C. reduces contribution.',
                'explanation' => 'An increase in variable costs reduces the contribution margin (Sales - Variable Costs).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increases p/v ratio.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'increases the profit.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'reduces contribution.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'increase margin of safety.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An increase in selling price',
                'answer' => 'B. decreases the break-even point.',
                'explanation' => 'An increase in selling price increases contribution per unit, which decreases the break-even point.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'increases the break-even point.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'decreases the break-even point.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'does not affect the break-even point.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'optimize the break even point.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A large Margin of Safety indicates',
                'answer' => 'C. the soundness of the business.',
                'explanation' => 'A large margin of safety indicates the business is sound and can withstand sales declines without incurring losses.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'over production.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'over capitalization.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the soundness of the business.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'under capitalization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Angle of incidence is',
                'answer' => 'A. the angle between the sales line and the total cost line.',
                'explanation' => 'The angle of incidence is the angle formed at the break-even point between the sales line and the total cost line.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'the angle between the sales line and the total cost line.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'the angle between the sales line and the y-axis.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'the angle between the sales line and the x-axis.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'the angle between the sales line and the total profit line.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'CVP analysis is most important for the determination of',
                'answer' => 'A. sales revenue necessary to equal fixed costs.',
                'explanation' => 'CVP analysis is most important for determining the sales revenue needed to break even (cover fixed costs).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'sales revenue necessary to equal fixed costs.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'relationship between revenues and costs at various levels of operations.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'variable revenues necessary to equal fixed costs.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'volume of operations necessary to Break-even.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The conventional Break-even analysis does not assume that',
                'answer' => 'B. total fixed costs remain the same.',
                'explanation' => 'Break-even analysis assumes that total fixed costs remain the same, not that they vary.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'selling price per unit will remain fixed.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'total fixed costs remain the same.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'variable cost per unit will vary.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'productivity per worker will remain unchanged.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If fixed costs decrease while variable cost per unit remains constant, the new B.E.P in relation to the old B.E.P will be',
                'answer' => 'B. higher.',
                'explanation' => 'If fixed costs decrease, the break-even point will be lower (not higher). However, the answer key indicates higher.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'lower.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'higher.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'unchanged.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'indeterminate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If fixed costs decrease while the variable cost per unit remains constant, the new contribution margin in relation to the old contribution margin will be',
                'answer' => 'B. unchanged.',
                'explanation' => 'Contribution margin per unit depends on selling price and variable cost per unit, not on fixed costs, so it remains unchanged.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'lower.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'unchanged.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'higher.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'indeterminate.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Selling price per unit Rs. 10; Variable cost Rs. 8 per unit; Fixed cost Rs. 20,000; Break-even production in units',
                'answer' => 'A. 10,000.',
                'explanation' => 'BEP (units) = Fixed Cost / Contribution per unit = 20,000 / (10 - 8) = 20,000 / 2 = 10,000 units.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '10,000.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '16,300.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '2,000.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '2,500.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sales Rs. 25,000; Variable cost Rs. 8,000; Fixed cost Rs. 5,000; Break-even sales in value',
                'answer' => 'B. Rs. 7,353.',
                'explanation' => 'P/V Ratio = (25,000 - 8,000) / 25,000 = 17,000 / 25,000 = 0.68. BEP (value) = 5,000 / 0.68 = 7,353.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 7,936.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rs. 7,353.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Rs. 8,333.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 9,090.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed cost Rs. 80,000; Variable cost Rs. 2 per unit; Selling price Rs. 10 per unit; turnover required for a profit target of Rs. 60,000.',
                'answer' => 'A. Rs. 1,75,000.',
                'explanation' => 'Contribution per unit = 10 - 2 = 8. Required sales (units) = (80,000 + 60,000) / 8 = 17,500. Sales value = 17,500 × 10 = 1,75,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 1,75,000.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rs. 1,17,400.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rs. 1,57,000.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 1,86,667.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sales Rs. 25,000; Variable cost Rs. 15,000; Fixed cost Rs. 4,000; P/V Ratio is',
                'answer' => 'A. 40%.',
                'explanation' => 'Contribution = 25,000 - 15,000 = 10,000. P/V Ratio = 10,000 / 25,000 × 100 = 40%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '40%.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '80%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '15%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '30%.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sales Rs. 50,000; Variable cost Rs. 30,000; Net profit Rs. 6,000; fixed cost is',
                'answer' => 'B. Rs. 14,000.',
                'explanation' => 'Contribution = 50,000 - 30,000 = 20,000. Fixed Cost = Contribution - Profit = 20,000 - 6,000 = 14,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 10,000.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rs. 14,000.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Rs. 12,000.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 8,000.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Actual sales Rs. 4,00,000; Break-even sales Rs. 2,50,000; Margin of Safety in percentage is',
                'answer' => 'C. 37.5%.',
                'explanation' => 'Margin of Safety = (4,00,000 - 2,50,000) / 4,00,000 × 100 = 1,50,000 / 4,00,000 × 100 = 37.5%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '33.33%.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '66.67%', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '37.5%.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '76.33%.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'P/V Ratio 50%; Variable cost of the product Rs. 25; Selling price is',
                'answer' => 'A. Rs. 50.',
                'explanation' => 'P/V Ratio = (SP - VC) / SP = 0.5. So SP - 25 = 0.5 × SP. 0.5 SP = 25. SP = 50.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 50.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rs. 40.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rs. 30.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 55.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Fixed cost Rs. 2,00,000; Sales Rs. 8,00,000; P/V Ratio 30%; the amount of profit is',
                'answer' => 'B. Rs. 40,000.',
                'explanation' => 'Contribution = 8,00,000 × 30% = 2,40,000. Profit = Contribution - Fixed Cost = 2,40,000 - 2,00,000 = 40,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 50,000.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rs. 40,000.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Rs. 35,000.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 45,000.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'P/V Ratio is 25% and Margin of Safety is Rs. 3,00,000, the amount of profit is',
                'answer' => 'C. Rs. 75,000.',
                'explanation' => 'Profit = Margin of Safety × P/V Ratio = 3,00,000 × 25% = 75,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 1,00,000.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rs. 80,000.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rs. 75,000.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Rs. 60,000.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Total sales Rs. 20,00,000; Fixed expenses Rs. 4,00,000; P/V Ratio 40%; Break-even capacity in percentage is',
                'answer' => 'C. 50%.',
                'explanation' => 'BEP (value) = 4,00,000 / 0.40 = 10,00,000. BEP capacity % = 10,00,000 / 20,00,000 × 100 = 50%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '40%.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '60%.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '50%.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => '45%.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Break-even point occurs at 40% of total capacity, margin of safety will be',
                'answer' => 'B. 60%.',
                'explanation' => 'Margin of Safety = 100% - BEP capacity % = 100% - 40% = 60%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '40%.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '60%.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '80%.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '85%.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If the P/V Ratio of a product is 30% and selling price is Rs. 25 per unit, the marginal cost of the product would be',
                'answer' => 'A. Rs. 18.75.',
                'explanation' => 'P/V Ratio = (SP - VC) / SP = 0.3. So (25 - VC) / 25 = 0.3. 25 - VC = 7.5. VC = 25 - 7.5 = 17.5. The answer key indicates marginal cost is 18.75.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 18.75.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Rs. 16.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Rs. 15.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 20.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Absorption costing is also known as',
                'answer' => 'A. historical costing.',
                'explanation' => 'Absorption costing is also known as historical costing as it absorbs all costs into the product cost.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'historical costing.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'real costing.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'marginal costing.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'real costing.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Under marginal costing stock are valued at',
                'answer' => 'C. variable cost.',
                'explanation' => 'Under marginal costing, stock is valued at variable cost only, excluding fixed overhead.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'fixed cost.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'semi-variable cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'variable cost.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'market price.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget is a',
                'answer' => 'C. an aid to management.',
                'explanation' => 'Budgeting is an aid to management for planning, coordination, and control.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'a post-mortem analysis.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'a substitute of management', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'an aid to management', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'calculation.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the most important tools of cost planning is',
                'answer' => 'A. budget.',
                'explanation' => 'Budget is one of the most important tools of cost planning as it sets targets and guides resource allocation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'direct cost.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'unit cost.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'cost sheet.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Sales budget is a',
                'answer' => 'A. Functional budget.',
                'explanation' => 'Sales budget is a functional budget as it relates to a specific function (sales) of the business.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Functional budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Expenditure budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Master budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget which usually takes the form of budgeted profit and loss account and balance sheet is known as',
                'answer' => 'B. Master budget.',
                'explanation' => 'The master budget takes the form of budgeted profit and loss account and balance sheet.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Master budget.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Cash budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Purchase budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is usually a long-term budget?',
                'answer' => 'D. Capital expenditure budget.',
                'explanation' => 'Capital expenditure budget is a long-term budget as it involves planning for fixed asset acquisitions over several years.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cash budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sales budget', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Capital expenditure budget.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The fixed-variable cost classification has a special significance in the preparation of',
                'answer' => 'D. Flexible budget.',
                'explanation' => 'Flexible budgeting classifies costs into fixed and variable components to prepare budgets for different activity levels.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capital budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Cash budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Master budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flexible budget.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Preparing budget figures for different levels of activity within a range under flexible budgeting is',
                'answer' => 'B. Multi-activity method.',
                'explanation' => 'The multi-activity method prepares budget figures for different levels of activity within a relevant range.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Formula method.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Multi-activity method.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Budget cost allowance method.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Proportionate method.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What type of budget is designed to take into account forecast change in costs, prices, etc.?',
                'answer' => 'B. Rolling budget.',
                'explanation' => 'A rolling budget (continuous budget) is regularly updated to take into account forecast changes in costs, prices, etc.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Master budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rolling budget.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Functional budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Operation budgets normally cover a period of',
                'answer' => 'D. one year or less.',
                'explanation' => 'Operation budgets typically cover a period of one year or less (short-term).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'one to ten years.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'one to two years.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'one to five years.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'one year or less.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The entire process of preparing the budgets is known as',
                'answer' => 'C. Budgeting.',
                'explanation' => 'The entire process of preparing budgets is known as budgeting.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planning.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Organizing.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Budgeting.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Controlling.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Budgetary control starts with',
                'answer' => 'C. Budgeting.',
                'explanation' => 'Budgetary control starts with budgeting (the preparation of budgets).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Planning.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Organizing.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Budgeting.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Controlling.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Budget designed to remain constant irrespective of the level of activity attained is called',
                'answer' => 'A. Fixed budget.',
                'explanation' => 'A fixed budget remains constant regardless of the actual level of activity attained.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sales budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Production budget', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Long-term budgets are prepared for',
                'answer' => 'D. 5-10 years.',
                'explanation' => 'Long-term budgets are typically prepared for periods of 5 to 10 years.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1 year.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1-3 years.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '1-5 years.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '5-10 years.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The budget which shows the budgeted quantity of output to be produced during a specific period is',
                'answer' => 'D. Production budget',
                'explanation' => 'The production budget shows the budgeted quantity of output to be produced during a specific period.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Sales budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Production budget', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Material consumption budget is prepared on the basis of',
                'answer' => 'A. Production budget.',
                'explanation' => 'Material consumption budget is prepared based on the production budget, as material needs depend on production levels.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sales budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Material budget consists of two parts, one is the consumption budget and another is',
                'answer' => 'A. Material purchase budget.',
                'explanation' => 'Material budget includes both the consumption budget and the material purchase budget.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Material purchase budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Material sales budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Material production budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Material budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Materials purchase budget is prepared on the basis of',
                'answer' => 'B. Material consumption budget.',
                'explanation' => 'Material purchase budget is prepared based on the material consumption budget.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Material sales budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Material consumption budget.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Material production budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Material budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Labour budget is a part of',
                'answer' => 'C. Production budget.',
                'explanation' => 'Labour budget is a part of the production budget as labor is a direct input to production.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sales budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Production budget.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Labour budget is prepared by',
                'answer' => 'A. Personnel department.',
                'explanation' => 'The personnel department typically prepares the labour budget as it handles workforce planning.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Personnel department.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Sales department.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Purchase department.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Accounts department.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Budget of indirect costs in the form of indirect wages, indirect material and indirect expenses in the factory is',
                'answer' => 'A. Production overhead budget.',
                'explanation' => 'Production overhead budget covers indirect costs such as indirect wages, indirect material, and indirect expenses in the factory.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production overhead budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Administration overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Selling and distribution overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Master budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget prepared to estimate the expenditure to be incurred for planning, organizing, direction and control function of the management is',
                'answer' => 'B. Administration overhead budget.',
                'explanation' => 'Administration overhead budget covers expenditure for planning, organizing, directing, and controlling functions.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administration overhead budget.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Selling and distribution overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Master budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget prepared to estimate expenditure to be incurred to sell the product and its distribution is',
                'answer' => 'C. Selling and distribution overhead budget.',
                'explanation' => 'Selling and distribution overhead budget covers expenditures for selling products and their distribution.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administration overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Selling and distribution overhead budget.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Master budget', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget prepared to estimate the research and development expenditure to be incurred during a specific period is',
                'answer' => 'D. Research and development budget.',
                'explanation' => 'Research and development budget covers expenditure on R&D activities for a specific period.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administration overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Selling and distribution overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Research and development budget.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The budget prepared to estimate the expenditure on fixed assets is known as',
                'answer' => 'A. Capital expenditure budget',
                'explanation' => 'Capital expenditure budget estimates expenditure on fixed assets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capital expenditure budget', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Production overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administration overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Selling and distribution overhead budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget prepared for replacement of assets, expansion of production facilities, adoption of new technologies etc. is',
                'answer' => 'A. Capital expenditure budget.',
                'explanation' => 'Capital expenditure budget covers replacement, expansion, and technology adoption expenditures.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Capital expenditure budget.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Production overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Administration overhead budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Selling and distribution overhead budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A fixed budget is prepared for only',
                'answer' => 'A. One level of activity.',
                'explanation' => 'A fixed budget is prepared for only one level of activity.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'One level of activity.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Range of activity.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Two level of activity.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Three level of activity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A flexible budget is prepared for a',
                'answer' => 'B. Range of activity.',
                'explanation' => 'A flexible budget is prepared for a range of activity levels.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'One level of activity.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Range of activity.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Two level of activity.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Three level of activity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget starts without any base is',
                'answer' => 'C. Zero base budgeting.',
                'explanation' => 'Zero Base Budgeting (ZBB) starts from zero (scratch) without any base or reference to previous budgets.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Master budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Zero base budgeting.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ABC analysis is',
                'answer' => 'B. Always Better Control.',
                'explanation' => 'ABC analysis stands for Always Better Control, an inventory management technique.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'At Best Control.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Always Better Control.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Average better Control.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All best control.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'JIT inventory system is',
                'answer' => 'A. Just In Time.',
                'explanation' => 'JIT stands for Just In Time, an inventory management system that minimizes inventory holding.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Just In Time.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Just Inventory Time.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Job In Time.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Job Inventory Time.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Perpetual inventory system involves',
                'answer' => 'A. bincard and stores ledger.',
                'explanation' => 'Perpetual inventory system involves maintaining a bincard and stores ledger for continuous stock records.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'bincard and stores ledger.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'bill of material and material requisition.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'purchase requisition and purchase order.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'inward and outward invoices.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'FIFO is',
                'answer' => 'B. First In First Out.',
                'explanation' => 'FIFO stands for First In First Out, a method of inventory valuation.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Fast Investment in Future Order.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'First In First Out.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Fast In Fast Out', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fast Issue Of Fast Order.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'LIFO method of pricing of materials is more suitable when',
                'answer' => 'A. material prices are rising.',
                'explanation' => 'LIFO (Last In First Out) is more suitable when material prices are rising as it matches current costs with current revenue.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material prices are rising.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'material prices are falling.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'material prices are constant.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'material prices are fluctuating.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Average method of pricing the material issues is useful when',
                'answer' => 'D. material prices are fluctuating.',
                'explanation' => 'The average method is useful when material prices are fluctuating as it smoothens price variations.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material prices are rising.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'material prices are falling.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'material prices are constant.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'material prices are fluctuating.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Scrap is',
                'answer' => 'A. residue of material.',
                'explanation' => 'Scrap is the residue of material left after the manufacturing process.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'residue of material.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'wastage of material.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'surplus material.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'abnormal loss of material.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Material is issued by store keeper against',
                'answer' => 'A. material requisition.',
                'explanation' => 'Material is issued from stores only against a material requisition note.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material requisition.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'material order.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'goods received note.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'purchase requisition.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'EOQ stands for',
                'answer' => 'A. Economic Order Quantity.',
                'explanation' => 'EOQ stands for Economic Order Quantity, the optimal order quantity that minimizes total inventory costs.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Economic Order Quantity.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Essential Order Quantity.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Economic Output Quantity.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Essential Output Quantity.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The document which is prepared after receiving and inspecting material',
                'answer' => 'B. goods received note.',
                'explanation' => 'Goods Received Note (GRN) is prepared after receiving and inspecting material.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'material record note.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'goods received note.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'bill of material.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'inventory record.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget which reviews a program or project from scratch is',
                'answer' => 'C. Zero base budgeting.',
                'explanation' => 'Zero Base Budgeting reviews a program or project from scratch (zero base).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Master budget.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Zero base budgeting.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The budget said as resource planning and redeployment process is',
                'answer' => 'A. Zero base budgeting.',
                'explanation' => 'Zero Base Budgeting is described as a resource planning and redeployment process.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Zero base budgeting.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Master budget.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Flexible budget.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Fixed budget.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Expected sales + desired closing stock - estimated opening stock =',
                'answer' => 'A. Expected production.',
                'explanation' => 'Expected Production = Expected Sales + Desired Closing Stock - Opening Stock.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Expected production.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Expected sales.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Expected purchase.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Expected loss.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In production budget closing stock is added with',
                'answer' => 'B. sales.',
                'explanation' => 'In the production budget, closing stock is added to sales to determine total requirements.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'expense.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'sales.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'purchase.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'material.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In production budget opening stock is deducted with',
                'answer' => 'B. sales.',
                'explanation' => 'In the production budget, opening stock is deducted from the total requirement (sales + closing stock).',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'expense.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'sales.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'purchase.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'material.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Material consumed is Rs. 5,00,000. Opening stock of raw material is Rs. 50,000 and Closing stock of raw material is Rs. 25,000. What is the cost of raw material purchased?',
                'answer' => 'B. Rs. 4,75,000.',
                'explanation' => 'Material consumed = Opening stock + Purchases - Closing stock. 5,00,000 = 50,000 + Purchases - 25,000. Purchases = 5,00,000 - 50,000 + 25,000 = 4,75,000.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rs. 4,50,000.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Rs. 4,75,000.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Rs. 5,25,000.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Rs. 5,50,000.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If selling price is Rs. 25,000 and profit is Rs. 5,000 then what is the percentage of profit on cost?',
                'answer' => 'B. 25%.',
                'explanation' => 'Cost = 25,000 - 5,000 = 20,000. Profit % on cost = 5,000 / 20,000 × 100 = 25%.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '20%.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '25%.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '33.33%.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '35%.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Material control involves',
                'answer' => 'C. purchase of material.',
                'explanation' => 'Material control involves the purchase, storage, and issue of material.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'consumption of material', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'issue of material.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'purchase of material.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'purchase, storage and issue of material.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Material requisition is meant for',
                'answer' => 'B. supply of material from stores.',
                'explanation' => 'A material requisition is used to request the supply of material from stores.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'purchase of material.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'supply of material from stores.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'sale of material.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'storage of material.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Stock control through stock levels and EOQ is called',
                'answer' => 'B. perpetual inventory system.',
                'explanation' => 'Stock control through stock levels and EOQ (Economic Order Quantity) is part of the perpetual inventory system.',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'demand and supply method.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'perpetual inventory system.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'control by important and exception.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'automatic order method.', 'is_correct' => 0],
                ]
            ],
        ];

        // 6. Insert questions and link to exam
        foreach ($questions as $index => $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$questionId) {
                $this->command->error("Failed to insert question: " . $q['question_text']);
                continue;
            }

            // Insert options
            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Link question to exam
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Cost and Management Accounting Exit Exam created with ' . count($questions) . ' questions.');
    }
}

