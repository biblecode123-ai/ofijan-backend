<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CostManagementQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title + category_id (there are no
        // title/exam_category_id columns), and questions need created_by plus
        // an exam_questions pivot row to actually appear on the exam.
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Cost and Management Accounting Model Exam'],
            [
                'category_id' => 2,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'A co is preparing a tender for a new contract to build a bridge. The contracts manager has spent 40 hours researching the contract and preparing the tender. She is paid a fixed annual salary of Br 96,000 per year for working 48 weeks of 40 hours each. How much should be included in the relevant cost of building the bridge for contracts manager’s time?', 'options' => ['Br. 8,000', 'Br. 16,000', 'Br. 0', 'Br. 96,000'], 'answer' => 2],
            ['text' => 'Which products should be processed further? (X: 2500 units, Sell @ 3 vs 5, Cost 10000; Y: 1500 units, Sell @ 5 vs 10, Cost 8000; Z: 2000 units, Sell @ 8 vs 15, Cost 12000)', 'options' => ['X,Y and Z', 'X and Y', 'X only', 'Z only'], 'answer' => 3],
            ['text' => 'Suppose Max\'s Shuttle Service wants to earn a profit before taxes of Br.375,000 in the coming year. Max\'s selling price is Br. 40, its variable cost per unit is Br. 20, and its fixed costs are Br.150,000. How many tickets must the company sell?', 'options' => ['26,520', '26,250', '18,750', '11,250'], 'answer' => 1],
            ['text' => 'Which one of the following is true about the Make or Buy Decision?', 'options' => ['If avoidable costs are less than the outside purchase price, then the company should accept the outside supplier’s offer.', 'If avoidable costs are less than the outside purchase price, then the company should reject the outside supplier’s offer.', 'Outsourcing is producing the same goods or providing the same services within the organization.', 'A & C'], 'answer' => 3],
            ['text' => 'Which one of the following is not Features of Joint Products?', 'options' => ['Joint products are produced from the same raw materials.', 'They are produced from the difference features of manufacturing process.', 'Joint products are of equal importance and value.', 'They may require further processing after their split off.'], 'answer' => 2],
            ['text' => '___ is a cost that already been incurred and that cannot be changed by any decision made now or in the future.', 'options' => ['opportunity cost', 'Sunk cost', 'differential cost', 'relevant cost'], 'answer' => 1],
            ['text' => 'Tana Company has offered to sell 5,000 circuits boards to Abay for Br. 88.00 per board. Materials: 21.60, Labor: 31.20, Variable MOH: 14.40, Fixed MOH: 33.60. Fixed overhead is 40% avoidable. What should Abay co.do?', 'options' => ['Make the part, and save $7.36 per board', 'Make the part, and save $0.64 per board', 'Buy the part, and save $12.80 per board', 'Buy the part, and save $64,000'], 'answer' => 1],
            ['text' => 'What is the term used to describe a budget that indicates revenues, costs, and profits prepared for actual levels of activity?', 'options' => ['Static budget', 'Master budget', 'Production budget', 'Flexible budget'], 'answer' => 3],
            ['text' => 'The task of budget preparation produces the following advantages to companies except', 'options' => ['Increasing the motivation of individual heads of departments;', 'The provision of a benchmark against which to measure actual performance', 'An explanation of the detail in last year’s profit and loss account', 'Improved co-ordination of activities between departments.'], 'answer' => 2],
            ['text' => 'Which one of the following statement is correct?', 'options' => ['Favorable variance is occurred when actual revenue is less than budgeted.', 'Favorable variance is occurred when actual cost of input is greater than standards', 'Unfavorable variance is occurred when actual profit is less than budgeted.', 'Unfavorable variance is occurred when actual cost is less than standards.'], 'answer' => 2],
            ['text' => 'The total unit cost of P is therefore: (1.5kg mat @ 8, 3 hrs mach @ 10, 2 hrs labor @ 8. Machining OH @ 12/hr, Labor OH @ 75% labor cost)', 'options' => ['Br.106', 'Br.96', 'Br. 92', 'Br.70'], 'answer' => 0],
            ['text' => 'If actual units produced are lower than the budgeted level of production which of the following actual costs would you expect to be lower than the budget?', 'options' => ['Variable costs per unit', 'Fixed costs per unit', 'Total variable costs', 'Total fixed costs'], 'answer' => 2],
            ['text' => 'The following relates to two levels of output: Units 10,000 costs 22,000; Units 15,000 costs 27,000. The actual value of fixed costs assuming linearity is?', 'options' => ['Br.12, 000', 'Br.16, 000', 'Br.25, 000', 'Cannot be ascertained from the information given.'], 'answer' => 0],
            ['text' => 'A semi variable cost would:-', 'options' => ['Curve upwards from the origin as output increased.', 'Be more than zero if no products were made and would then increase in direct proportion to output.', 'Be a fixed amount when output was zero and would step up as output increased.', 'Be zero if output were zero and would change erratically as output increased'], 'answer' => 1],
            ['text' => 'The _____ represents the amount of money that a company has to cover its fixed costs and generate a profit.', 'options' => ['Contribution margin', 'net income', 'revenue', 'traditional income'], 'answer' => 0],
            ['text' => 'An increase in the level of activity will have the following effects on unit costs for variable and fixed costs:', 'options' => ['Unit Variable: Increases, Unit Fixed: Decreases', 'Unit Variable: Remains constant, Unit Fixed: Remains constant', 'Unit Variable: Decreases, Unit Fixed: Remains constant', 'Unit Variable: Remains constant, Unit Fixed: Decreases'], 'answer' => 3],
            ['text' => 'Suppose Ethio Railway’s total revenues are Birr 4,000,000, its variable costs are Birr 2,000,000, and its fixed costs are Birr 800,000. How much is the breakeven point in Birr?', 'options' => ['Br 4,000,000', 'Br. 1,600,000', 'Br.800, 000', 'Br.2, 000,000'], 'answer' => 1],
            ['text' => 'Is a ‘what if’ technique that managers use to examine how an outcome will change if the original predicted data are not achieved or if an underlying assumption changes.', 'options' => ['Variance Analysis', 'Sensitivity Analysis', 'CVP Analysis', 'The Least Squares Technique'], 'answer' => 1],
            ['text' => 'What is the margin of safety? (Price 1.49, Var cost 0.36, Fixed 1300, Sold 2100)', 'options' => ['3,250 cups', '950 cups', '1,150 cups', '2,100 cups'], 'answer' => 1],
            ['text' => 'Which of the following represents the CVP equation?', 'options' => ['Sales = Contribution margin + Fixed expenses + Profits', 'Sales = Contribution margin ratio + Fixed expenses + Profits', 'Sales = Variable expenses + Fixed expenses + Profits', 'Sales = Variable expenses - Fixed expenses + Profits'], 'answer' => 2],
            ['text' => 'If contribution margin is positive?', 'options' => ['Profit will occur.', 'Profit will occur if the fixed expenses are greater than the contribution margin.', 'A loss will occur if the contribution margin is greater than fixed expenses.', 'Both a profit and loss are possible.'], 'answer' => 3],
            ['text' => 'Which one of the following is not true?', 'options' => ['Job order costing system is applicable for companies which produces many different kinds of products.', 'Both process costing and job order costing are similar by the manufacturing accounts they have.', 'In calculating cost per equivalent unit under the FIFO method, prior period costs are combined with current period costs.', 'The flow of costs through the manufacturing account is similar for both process and job order costing systems.'], 'answer' => 2],
            ['text' => 'After material requisition forms are prepared, material from the store will be released to the production department. Assuming a raw material required are all indirect, during this time_____', 'options' => ['Cost of material will be debited', 'Cash/Account payable will be credited', 'Work in process account will be debited', 'Manufacturing overhead cost will be debited.'], 'answer' => 3],
            ['text' => 'In which stage of work flow does work in process is debited?', 'options' => ['Procurement', 'Production', 'Warehousing', 'Selling'], 'answer' => 1],
            ['text' => 'Process costing systems are best used when______________________', 'options' => ['Fixed overhead costs are not easily tracked.', 'Many different products and services are produced each period', 'Accurate product costs cannot be determined', 'A single homogenous product is produced for long periods of time'], 'answer' => 3],
            ['text' => 'In the computation of costs per equivalent unit, the weighted-average method of process costing considers__________________.', 'options' => ['Costs incurred during the current period only.', 'Costs incurred during the current period plus cost of ending work in process inventory.', 'Costs incurred during the current period plus cost of beginning work in process inventory.', 'Costs incurred during the current period less cost of beginning work in process inventory.'], 'answer' => 2],
            ['text' => 'If Job 1041 consisted of 5,000 ties, cost per tie was: (Mat 54800, Lab 19200, Sell 28000, OH applied 25/MH, 320 MHs)', 'options' => ['Br.50.00', 'Br.22.00', 'Br. 16.40', 'Br.14.80'], 'answer' => 1],
            ['text' => 'In a job order cost system, the use of direct materials would be recorded as a debit to:', 'options' => ['Finished Goods inventory', 'Manufacturing Overhead', 'Raw Materials inventory', 'Work in process inventory'], 'answer' => 3],
            ['text' => 'In a process costing system, the journal entry used to record the transfer of costs from Department A to Department B, includes a debit to:', 'options' => ['Finished Goods and a credit to Work in Process – Department B.', 'Work in Process – Department B and a credit to Work in Process – Department A.', 'Work in Process – Department A and a credit to Work in Process – Department B.', 'Work in Process – Department B and a credit to Materials.'], 'answer' => 1],
            ['text' => 'Under which of the following conditions will the FIFO method of process costing result in the same amount of cost being transferred as the weighted-average method?', 'options' => ['When the beginning and ending inventories are each fifty percent complete.', 'When there is no beginning inventory.', 'When there is no ending inventory.', 'When units in the beginning inventory are all completed and transferred at the same time.'], 'answer' => 1],
            ['text' => 'Which of the following statements is correct regarding the difference between the absorption costing and variable costing methods?', 'options' => ['When production equals sales, absorption costing income is greater than variable costing income.', 'When production equals sales, absorption costing income is less than variable costing income.', 'When production is greater than sales, absorption costing income is greater than variable costing income.', 'When production is less than sales, absorption costing income is greater than variable costing income.'], 'answer' => 2],
            ['text' => 'In order to compute equivalent units of production using the FIFO method of process costing, work for the period must be broken down into parts:', 'options' => ['Completed during the period and units in ending inventory.', 'Completed from beginning inventory, started and completed during the month, and units in ending inventory.', 'Started during the period and units transferred out during the period.', 'Processed during the period and units completed during the period.'], 'answer' => 1],
            ['text' => 'The support department allocation method that is the most widely used because of its simplicity is the:', 'options' => ['step-down method', 'reciprocal allocation method', 'direct allocation method', 'sequential allocation method'], 'answer' => 2],
            ['text' => 'In accounting for byproducts, the value of the byproduct may be recognized at the time:', 'options' => ['Production: No, Sales: No', 'Production: Yes, Sales: Yes', 'Production: Yes, Sales: No', 'Production: No, Sales: No'], 'answer' => 1],
            ['text' => 'Though the sales value at split off point method of allocating joint costs of a joint production process is less complex and widely used, but it is not always feasible. Why?', 'options' => ['Because of selling at lowest prices in the market', 'Because it does not establish common denominator for all products.', 'Because there may not be market prices at split off point', 'All are wrong but A.'], 'answer' => 2],
            ['text' => 'If there are no additional processing costs incurred after the split off point, the amount of joint cost of each production run allocated to shampoo on the physical measure basis is: (Shampoo 70,000 liters, Conditioner 30,000 liters, Total 400,000)', 'options' => ['Br 300,000', 'Br 100,000', 'Br 280,000', 'Br 120,000'], 'answer' => 2],
            ['text' => 'If there are no additional processing costs incurred after the split off point, the amount of joint cost of each production run allocated to conditioner on a sales value at split off point basis is: (Shampoo 70k * 9 = 630k, Cond 30k * 7 = 210k, Total 840k)', 'options' => ['Br 225,000', 'Br 300,000', 'Br 100,000', 'Br 175,000'], 'answer' => 2],
            ['text' => 'If additional processing costs beyond the split off point are Br 1 per liter for shampoo and Br 3 per liter for conditioner, the amount of joint cost of each production run allocated to conditioner on a physical measure basis is:', 'options' => ['Br 120,000', 'Br 280,000', 'Br 100,000', 'Br 300,000'], 'answer' => 2],
            ['text' => 'For purposes of allocating joint costs to joint products, the sales value at split off point method could be used in which of the following situations?', 'options' => ['No costs beyond split off: Yes, Costs beyond split off: Yes', 'No costs beyond split off: No, Costs beyond split off: Yes', 'No costs beyond split off: Yes, Costs beyond split off: No', 'No costs beyond split off: No, Costs beyond split off: No'], 'answer' => 0],
            ['text' => 'Selling and administrative costs are treated as:', 'options' => ['Period costs under variable costing', 'Product costs under variable costing', 'Period costs under absorption costing', 'Product costs under absorption costing', 'Both A and C'], 'answer' => 4],
            ['text' => 'What is the basic difference between absorption costing and variable costing?', 'options' => ['The basic difference between the two costing methods is the treatment of total manufacturing overhead.', 'The basic difference between the two costing methods is the treatment of variable manufacturing overhead.', 'The basic difference between the two costing methods is the treatment of fixed manufacturing overhead.', 'The basic difference between the two costing methods is the treatment of variable costs.', 'The basic difference between the two costing methods is the treatment of contribution margin.'], 'answer' => 2],
            ['text' => 'Which of the following statements is correct regarding the difference between the absorption costing and variable costing methods?', 'options' => ['When production equals sales, absorption costing income is greater than variable costing income.', 'When production equals sales, absorption costing income is less than variable costing income.', 'When production is greater than sales, absorption costing income is greater than variable costing income.', 'When production is less than sales, absorption costing income is greater than variable costing income.'], 'answer' => 2],
            ['text' => 'Which one of the following is not Features of Joint Products?', 'options' => ['Joint products are produced from the same raw materials.', 'They are produced from the difference features of manufacturing process.', 'Joint products are of equal importance and value.', 'They may require further processing after their split off.'], 'answer' => 2],
            ['text' => 'In process costing, a separate work in process account is kept for each:', 'options' => ['Individual order.', 'Equivalent unit.', 'Processing department.', 'Cost category (i.e., materials, conversion cost).'], 'answer' => 2],
            ['text' => 'During September, the capital expenditure budget indicates a Br.280,000 purchase of equipment. The ending August cash balance from operations is budgeted to be Br.40,000. The Company wants to maintain a minimum cash balance of Br. 20,000. What is the minimum cash loan that must be planned to be borrowed from the bank during September?', 'options' => ['Br. 220,000', 'Br. 240,000', 'Br. 260,000', 'Br.300,000'], 'answer' => 0],
            ['text' => 'Master budget consists of', 'options' => ['An interrelated long-term plan and operating budgets.', 'Financial budgets and a long-term plan.', 'Interrelated financial budgets and operating budgets.', 'All the accounting journals and ledgers used by a company.'], 'answer' => 2],
            ['text' => 'Which of the following BEST defines gross profit margin?', 'options' => ['Gross profit margin shows how much money per dollar of sales is left over to pay salaries only.', 'Gross profit margin shows how much money per dollar of sales is left over to pay selling and administrative expenses.', 'Gross profit margin shows how much money per dollar of sales is left over to pay rent only.', 'Gross profit margin shows how much money per dollar of sales is left over to pay for additional supplies and inventory.'], 'answer' => 0],
            ['text' => 'One of the following can increase breakeven point,', 'options' => ['Decrease in Variable cost', 'Decrease in Fixed cost', 'An increase in selling price', 'An increase in variable cost'], 'answer' => 3],
            ['text' => 'Which of the following is Correct about a Market based pricing approach', 'options' => ['Very competitive market that consider customers preference and ability to purchase.', 'Very competitive market that consider competitor capacities and reaction to market price.', 'An important form of market based pricing is target pricing.', 'All'], 'answer' => 3],
            ['text' => 'A firm has a negative contribution margin. To reach breakeven, it must;', 'options' => ['Increase Units selling Price', 'Increase sales volume', 'Decrease fixed cost', 'Decrease sales volume'], 'answer' => 0],
            ];

        // questions.topic_id is a required FK.
        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting,
            // so re-running never duplicates questions.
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

                // exam_questions pivot is what the exam engine reads - without
                // it the exam would serve zero questions at runtime.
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
