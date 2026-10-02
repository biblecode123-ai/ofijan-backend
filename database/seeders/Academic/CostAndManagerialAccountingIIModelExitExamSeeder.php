<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CostAndManagerialAccountingIIModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10056;
        $courseId = 2721;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'CMA-506', 'name' => 'Cost and Managerial Accounting II Model Exit Examination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Cost and Managerial Accounting II Model Exit Examination (CMA-506).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Cost and Managerial Accounting II Model Exit Examination',
            'description' => 'Model exit examination question bank for Cost and Managerial Accounting II (Questions 1-50), covering CVP analysis and assumptions, break-even and target profit analysis, sales mix, budgeting, cash budgets, flexible budget variances, responsibility accounting, relevant costs, make-or-buy and special order decisions, variable and absorption costing, decentralization and transfer pricing, and activity-based costing.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which of the following items is NOT an assumption of CVP analysis?',
                'answer' => 'C',
                'explanation' => 'CVP analysis assumes that total fixed costs remain constant within the relevant range, not that fixed cost per unit remains constant. Because total fixed costs are fixed, fixed cost per unit falls as volume rises and rises as volume falls, so it is not a valid CVP assumption. Separating costs into fixed and variable components, linear total revenues and total costs, and constant selling price, unit variable cost and sales mix are all standard CVP assumptions.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Costs may be separated into fixed and variable components.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Total revenues and total costs are linear in relation to output units.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unit selling price, unit variable cost, and unit fixed cost are known and remain constant.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The sales mix will remain constant when multiple products are sold.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Ruben purchases each ticket package for $150 and sells it for $200, and fixed advertising costs are $5,000. What is the contribution margin per ticket package?',
                'answer' => 'A',
                'explanation' => 'Contribution margin per unit is selling price less variable cost, which is $200 less $150, giving $50. The fixed advertising cost is not deducted in computing contribution margin per unit, because contribution margin is the amount available to cover fixed costs and then provide profit.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$50', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$100', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$150', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$200', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Ruben Ticket Package data, how many ticket packages will Ruben need to sell to break even?',
                'answer' => 'C',
                'explanation' => 'Break-even units are fixed costs divided by contribution margin per unit. Dividing the fixed advertising cost of $5,000 by the contribution margin of $50 gives 100 packages, at which point total contribution margin exactly covers fixed costs and operating income is zero.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '34 packages', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '50 packages', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '100 packages', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '150 packages', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Ruben Ticket Package data, how many ticket packages will Ruben need to sell to achieve $60,000 of operating income?',
                'answer' => 'D',
                'explanation' => 'Required units are fixed costs plus target operating income, divided by contribution margin per unit. Fixed costs of $5,000 plus the target of $60,000 gives $65,000, and dividing by the $50 contribution margin gives 1,300 packages.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '367 packages', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '434 packages', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '1,100 packages', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '1,300 packages', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Ruben Ticket Package data, for every $25,000 of ticket packages sold, operating income will increase by:',
                'answer' => 'A',
                'explanation' => 'The contribution margin ratio is $50 divided by $200, which is 25 per cent. Once fixed costs are covered, each additional $25,000 of sales therefore adds $25,000 multiplied by 25 per cent, or $6,250, to operating income. The increase is determinable because the contribution margin ratio is constant per dollar of sales.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$6,250', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$12,500', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$18,750', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'An indeterminable amount', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Barnett Corporation sells Product X at $10 with a variable cost of $2.50 and Product Y at $15 with a variable cost of $5, and fixed costs are $50,000 with a sales mix of two units of X to one unit of Y. What is the break-even point?',
                'answer' => 'D',
                'explanation' => 'Contribution margin is $7.50 for X and $10 for Y, so one sales-mix bundle of two X and one Y contributes 2 multiplied by $7.50 plus $10, which is $25. Break-even bundles are $50,000 divided by $25, which is 2,000 bundles. Each bundle contains two X and one Y, giving 4,000 units of X and 2,000 units of Y.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '1,000 units of Y and 2,000 units of X', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '1,013 units of Y and 2,025 units of X', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2,013 units of Y and 4,025 units of X', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '2,000 units of Y and 4,000 units of X', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Barnett Corporation data, what is the operating income if actual sales total 150,000 units with a sales mix of two units of X and one unit of Y?',
                'answer' => 'A',
                'explanation' => 'A 2:1 mix applied to 150,000 total units gives 100,000 units of X and 50,000 units of Y. Total contribution margin is 100,000 multiplied by $7.50, which is $750,000, plus 50,000 multiplied by $10, which is $500,000, giving $1,250,000. Deducting fixed costs of $50,000 leaves operating income of $1,200,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$1,200,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$1,250,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$1,750,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of these answers are correct.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Barnett Corporation data, if the sales mix shifts to one unit of Product X and two units of Product Y, the weighted-average contribution margin will:',
                'answer' => 'A',
                'explanation' => 'Under the original 2:1 mix the weighted-average contribution margin is $25 divided by 3, which is $8.33. Under the new mix of one X and two Y it is $7.50 plus two multiplied by $10, which is $27.50, divided by 3, giving $9.17. Because Product Y has the higher contribution margin, increasing its proportion raises the weighted-average contribution margin per unit.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Increase per unit', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Stay the same', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Decrease per unit', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Be indeterminable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Barnett Corporation data, if the sales mix shifts to one unit of Product X and two units of Product Y, the break-even point will:',
                'answer' => 'C',
                'explanation' => 'The new mix raises the weighted-average contribution margin from $8.33 to $9.17 per unit. Because break-even units are fixed costs divided by the weighted-average contribution margin, a higher contribution margin means fewer units are required to break even, so the break-even point decreases.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Increase', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Stay the same', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Decrease', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Be indeterminable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A budget should be able to do all of the following EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Budgets require coordination among functional areas, because the sales, production, purchasing, labour, overhead and cash budgets are interdependent. Managers therefore should not prepare their budgets independently of one another. Budgets can be adjusted when new opportunities arise, they help management allocate limited resources, and they serve as the performance standard against which actual results are compared.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Be prepared by managers from different functional areas working independently of each other', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Be adjusted if new opportunities become available during the year', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Help management allocate limited resources', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Become the performance standard against which actual results can be compared', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Budgeted production equals:',
                'answer' => 'C',
                'explanation' => 'Budgeted production is budgeted unit sales plus the targeted ending finished goods inventory less beginning finished goods inventory, because the goods available for sale must cover sales and the desired closing stock after deducting stock already held at the start of the period. Adding beginning inventory instead of deducting it would double-count goods carried over from the prior period.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Beginning finished goods inventory + budgeted unit sales − targeted ending finished goods inventory', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Targeted ending finished goods inventory + beginning finished goods inventory − budgeted unit sales', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Budgeted unit sales + targeted ending finished goods inventory − beginning finished goods inventory', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Budgeted unit sales + targeted ending finished goods inventory + beginning finished goods inventory', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is the correct order for preparing the operating budget?',
                'answer' => 'A',
                'explanation' => 'The revenues budget is normally the starting point because it establishes the sales volume from which everything else follows. The production budget is then prepared from budgeted sales and inventory targets, after which the direct manufacturing labour budget and the remaining operating budgets are built. A budget cannot begin with cost of goods sold, manufacturing overhead or cash expenditures because those depend on sales and production levels.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Revenues budget, production budget, and direct manufacturing labor budget', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Cost of goods sold budget, production budget, and cash budget', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Revenues budget, manufacturing overhead budget, and production budget', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cash expenditures budget, revenues budget, and production budget', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Responsibility accounting:',
                'answer' => 'A',
                'explanation' => 'Responsibility accounting is a system that measures and reports the plans, budgets, actions and actual results of responsibility centres, so that managers are evaluated on the items they control. An arrangement of lines of responsibility describes organisational structure rather than the measurement system, and investigating the effect of a changed plan relates to what-if analysis rather than responsibility accounting.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Is a system that measures the plans, budgets, actions, and actual results of a responsibility center', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Is an arrangement of lines of responsibility within the organization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Explicitly incorporates continuous improvement anticipated during the budget period', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Examines how a result will change if the original plan is not achieved', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Variances between actual and budgeted amounts can be used to:',
                'answer' => 'A',
                'explanation' => 'Variance analysis identifies areas that require investigation and can reveal available opportunities or emerging problems, so alerting managers to those matters is its principal use. A variance measures the difference between planned and actual results and does not by itself demonstrate that company strategy is ineffective, nor does it signal that strategy has succeeded, so the broader alternatives are not correct.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Alert managers to potential problems and available opportunities', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Inform managers about how well the company has implemented its strategies', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Signal that company strategies are ineffective', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of these answers are correct', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Hepburn Company has sales of $60,000, $80,000 and $100,000 and purchases of $32,000, $40,000 and $56,000 in January, February and March respectively. It collects 30 per cent of sales in the month of sale and 70 per cent in the following month, and pays 40 per cent of purchases in the month purchased and 60 per cent in the following month. Labour is 20 per cent of sales, other operating costs are $30,000 per month including $8,000 of depreciation, and beginning March cash is $8,000. How much cash will be collected from customers in March?',
                'answer' => 'B',
                'explanation' => 'Cash collected in March consists of 30 per cent of March sales, which is $100,000 multiplied by 30 per cent giving $30,000, plus 70 per cent of February sales, which is $80,000 multiplied by 70 per cent giving $56,000. Together these give $86,000, since January sales are no longer collected in March under this pattern.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$94,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$86,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$100,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of these answers are correct.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Hepburn Company data, how much cash will be paid to suppliers in March?',
                'answer' => 'A',
                'explanation' => 'Cash paid in March consists of 40 per cent of March purchases, which is $56,000 multiplied by 40 per cent giving $22,400, plus 60 per cent of February purchases, which is $40,000 multiplied by 60 per cent giving $24,000. Together these give $46,400, since January purchases are no longer paid in March under this pattern.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$46,400', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$56,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$88,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of these answers are correct.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Hepburn Company data, how much cash will be disbursed in total in March?',
                'answer' => 'C',
                'explanation' => 'Total March cash disbursements are supplier payments of $46,400, labour at 20 per cent of March sales which is $100,000 multiplied by 20 per cent giving $20,000, and cash operating costs of $30,000 less $8,000 of non-cash depreciation, which is $22,000. Their sum is $88,400.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$42,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$50,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$88,400', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$96,400', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Hepburn Company data, assuming the company must maintain a minimum cash balance of $6,000 and can borrow only in increments of $1,000, what is the ending cash balance for March?',
                'answer' => 'D',
                'explanation' => 'Before financing, cash is beginning cash of $8,000 plus collections of $86,000 less disbursements of $88,400, which is $5,600. Because this is below the required minimum of $6,000, the company must borrow $1,000 in the permitted increments, giving an ending cash balance of $6,600. The $5,600 figure is the balance before financing, not the ending balance.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '($50,000)', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$6,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$5,600', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$6,600', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'An unfavorable flexible-budget variance for variable costs may be the result of:',
                'answer' => 'D',
                'explanation' => 'An unfavorable variable-cost variance arises when actual variable costs exceed the flexible-budget amount, which happens when more input quantities are used than budgeted, when higher prices are paid for those inputs than budgeted, or both. Selling output at a higher selling price affects revenue rather than the variable-cost variance, so the third option is not a cause.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Using more input quantities than were budgeted', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Paying higher prices for inputs than were budgeted', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Selling output at a higher selling price than budgeted', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both A and B are correct', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'JJ Abrams has a planned material cost of $164 per unit, an actual material cost of $160 per unit, planned production of 1,200 units and actual production of 1,000 units. What is the flexible-budget amount?',
                'answer' => 'B',
                'explanation' => 'A flexible budget applies the budgeted cost per unit to the actual level of activity. Applying the budgeted cost of $164 to actual production of 1,000 units gives $164,000. The planned production of 1,200 units is irrelevant here because the flexible budget restates the budget at the activity level actually achieved.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$160,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$164,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$192,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$196,800', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same JJ Abrams data, what is the flexible-budget variance?',
                'answer' => 'A',
                'explanation' => 'Actual cost is 1,000 units multiplied by the actual $160, giving $160,000, and the flexible-budget amount is $164,000. The variance is $160,000 less $164,000, which is a $4,000 favourable variance because the actual cost is lower than the flexible budget.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$4,000 favorable', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$28,000 unfavorable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$32,800 unfavorable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$4,800 favorable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same JJ Abrams data, what is the sales-volume variance?',
                'answer' => 'C',
                'explanation' => 'The static-budget amount is 1,200 planned units multiplied by $164, which is $196,800, and the flexible-budget amount is $164,000. The sales-volume variance is $164,000 less $196,800, which is $32,800 unfavourable because actual production was 200 units below the planned level.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$4,000 favorable', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$28,000 unfavorable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$32,800 unfavorable', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$4,800 favorable', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Relevant information has all of these characteristics EXCEPT:',
                'answer' => 'B',
                'explanation' => 'Not every future revenue or cost is relevant. A future amount is relevant only if it differs among the alternatives under consideration and arises from the future, so the claim that all future revenues and expenses are relevant is false. That past costs are irrelevant, that alternatives are compared through differences in total revenues and expenses, and that qualitative factors should be considered are all accepted features of relevant information.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Past costs are irrelevant', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'All future revenues and expenses are relevant', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Different alternatives can be compared by examining differences in total revenues and expenses', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Qualitative factors should be considered', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'One-time-only special orders should only be accepted if:',
                'answer' => 'A',
                'explanation' => 'A special order is normally accepted when incremental revenues exceed incremental costs, provided the entity has sufficient unused capacity and no important qualitative factor, such as harm to the regular business, makes the order undesirable. Comparing total revenues with total costs or fixed costs is incorrect because sunk and committed costs are unchanged by the order and are therefore irrelevant.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Incremental revenues exceed incremental costs', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Differential revenues exceed variable costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Incremental revenues exceed fixed costs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Total revenues exceed total costs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Donald\'s Engine Company incurs the following costs for 1,000 units: direct materials $20,000, direct labour $5,000, variable overhead $15,000 and fixed overhead $10,000, of which 10 per cent is avoidable. An outside supplier offers the TE456 part at $42.50 per unit. If the company accepts the supplier\'s offer, monthly avoidable costs total:',
                'answer' => 'A',
                'explanation' => 'Only costs that would not be incurred if the part were purchased are avoidable. Direct materials of $20,000, direct labour of $5,000 and variable overhead of $15,000 are all avoidable, and 10 per cent of the $10,000 fixed overhead gives a further $1,000 that is avoidable. The total avoidable cost is therefore $41,000, while the remaining $9,000 of fixed overhead is a committed cost that continues regardless of the decision.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$41,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$49,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$25,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$50,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Donald\'s Engine Company data, if the company purchases 1,000 TE456 parts from the outside supplier per month, monthly operating income will:',
                'answer' => 'C',
                'explanation' => 'Buying from the supplier costs 1,000 units multiplied by $42.50, which is $42,500, while making the part incurs avoidable costs of $41,000. The purchase therefore adds $1,500 of cost, so monthly operating income decreases by $1,500. The unavoidable $9,000 of fixed overhead is incurred under either alternative and does not affect the decision.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Increase by $1,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Increase by $40,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Decrease by $1,500', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Decrease by $42,500', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Donald\'s Engine Company data, the maximum price Donald\'s Engine Company should be willing to pay the outside supplier is:',
                'answer' => 'B',
                'explanation' => 'The maximum acceptable purchase price is the cost of making the part, since paying more would make purchasing more expensive. Dividing the avoidable cost of $41,000 by 1,000 units gives $41 per TE456 part, assuming there is no opportunity cost from using the freed capacity. Any price above $41 makes it cheaper to continue making the part.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$40 per TE456 part', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$41 per TE456 part', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$49 per TE456 part', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$50 per TE456 part', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'For make-or-buy decisions, relevant costs include:',
                'answer' => 'B',
                'explanation' => 'Relevant costs are the future incremental costs that differ between the alternatives, together with the opportunity costs that arise from choosing one alternative over another. Committed fixed costs such as the unavoidable portion of fixed overhead are the same under both alternatives and are therefore excluded, so an alternative that adds all fixed costs is not correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct material costs plus direct labor costs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Incremental costs plus opportunity costs', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Differential costs plus fixed costs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Incremental costs plus differential costs', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following costs are inventoried when using variable costing?',
                'answer' => 'A',
                'explanation' => 'Variable costing includes only variable manufacturing costs in product cost, namely direct materials, direct labour and variable manufacturing overhead. Fixed manufacturing overhead is treated as a period cost and expensed in the period incurred, and variable marketing costs are selling costs, which are also period costs. Neither is inventoried.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct manufacturing costs', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Variable marketing costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fixed manufacturing costs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both A and B', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following costs are inventoried when using absorption costing?',
                'answer' => 'D',
                'explanation' => 'Absorption costing includes all manufacturing costs in product cost, so direct materials, direct labour, variable manufacturing overhead and fixed manufacturing overhead are all inventoried. Variable marketing costs are selling costs and are expensed as period costs, so only A and C are inventoried.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct manufacturing costs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Variable marketing costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Fixed manufacturing costs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Both A and C', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Absorption costing is required for all EXCEPT:',
                'answer' => 'B',
                'explanation' => 'Absorption costing is generally required for external financial reporting under generally accepted accounting principles because it matches fixed manufacturing overhead to the units sold, and it is generally used for income tax reporting. It is not required for determining a competitive selling price, because pricing decisions depend on demand, costs and market conditions rather than on the costing method used for external reporting.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Generally accepted accounting principles', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Determining a competitive selling price', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'External reporting to shareholders', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Income tax reporting', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The contribution-margin format of the income statement:',
                'answer' => 'C',
                'explanation' => 'The contribution-margin format organises costs into variable costs and fixed costs, deducts variable costs from sales to arrive at contribution margin, and then deducts fixed costs to arrive at operating income. It does not distinguish manufacturing from non-manufacturing costs and does not compute gross margin, because gross margin is a feature of the absorption-costing format that requires the separation of cost of goods sold.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Is used with absorption costing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Highlights the lump sum of fixed manufacturing costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Distinguishes variable costs from fixed costs', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Calculates gross margin', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using absorption costing, a unit of product includes:',
                'answer' => 'C',
                'explanation' => 'Absorption costing includes all manufacturing costs in the cost of a unit of product, namely direct materials, direct labour, variable manufacturing overhead and fixed manufacturing overhead. Excluding fixed overhead would describe variable costing, and including only direct materials and direct labour would omit variable manufacturing overhead entirely.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Direct materials, direct labor, and fixed overhead', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Direct materials, direct labor, and variable overhead', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Direct materials, direct labor, variable overhead, and fixed overhead', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Only direct materials and direct labor', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A cost that has been incurred but cannot be changed by present or future decisions is called:',
                'answer' => 'D',
                'explanation' => 'A sunk cost has already been incurred and no present or future decision can change it, which is precisely why it is irrelevant to current decisions. An opportunity cost is the benefit forgone by choosing one alternative, a differential cost is a cost that differs between alternatives, and a marginal cost is the additional cost of the next unit, so none of these describe an incurred, unchangeable cost.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Differential cost', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Opportunity cost', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Marginal cost', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sunk cost', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'All of the above', 'is_correct' => 0],
                    ['option_label' => 'F', 'option_text' => 'None of the above', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Marie\'s Decorating sells at Br. 100 with production of 100,000 units and sales of 80,000 units. Manufacturing costs are direct materials Br. 30, direct labour Br. 2, variable manufacturing Br. 3 and fixed manufacturing Br. 25 per unit, and there are sales commissions of Br. 5 and administrative costs of Br. 15. What is the inventoriable cost per unit using variable costing?',
                'answer' => 'B',
                'explanation' => 'Variable costing includes only variable manufacturing costs in product cost, which are direct materials of Br. 30, direct labour of Br. 2 and variable manufacturing overhead of Br. 3, totalling Br. 35 per unit. Fixed manufacturing costs are treated as a period cost, and sales commissions and administrative costs are non-manufacturing period costs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br. 32', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br. 35', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br. 40', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br. 60', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Marie\'s Decorating data, what is the inventoriable cost per unit using absorption costing?',
                'answer' => 'C',
                'explanation' => 'Absorption costing includes variable manufacturing costs of Br. 35 plus fixed manufacturing overhead of Br. 25 per unit, giving Br. 60 per unit. Sales commissions of Br. 5 and administrative costs of Br. 15 remain period costs under absorption costing because they are not manufacturing costs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br. 32', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br. 35', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br. 60', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br. 80', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Gabe\'s Auto sells at Br. 30 with production of 100,000 units and sales of 75,000 units. Manufacturing costs are direct materials Br. 12, direct labour Br. 2.25 and variable manufacturing Br. 0.75 per unit, with fixed manufacturing costs of Br. 375,000 per year and administrative costs of Br. 135,000 per year. What is the inventoriable cost per unit using variable costing?',
                'answer' => 'B',
                'explanation' => 'Variable costing includes only variable manufacturing costs, which are direct materials of Br. 12, direct labour of Br. 2.25 and variable manufacturing overhead of Br. 0.75, totalling Br. 15 per unit. The fixed manufacturing cost of Br. 375,000 is a period cost under variable costing, and the administrative cost is a non-manufacturing period cost.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br. 14.25', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br. 15.00', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br. 18.00', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br. 21.75', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Gabe\'s Auto data, what is the inventoriable cost per unit using absorption costing?',
                'answer' => 'C',
                'explanation' => 'Fixed manufacturing cost per unit is Br. 375,000 divided by 100,000 units produced, which is Br. 3.75. Adding this to the variable manufacturing cost of Br. 15 gives an inventoriable cost of Br. 18.75 per unit. Administrative costs of Br. 135,000 are excluded because they are non-manufacturing costs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br. 15.00', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br. 18.00', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br. 18.75', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br. 21.75', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'An advantage of decentralization is that it:',
                'answer' => 'A',
                'explanation' => 'Decentralisation places authority closer to the operating units, so managers can respond more quickly to local conditions, customers and opportunities that a distant head office may not recognise. It can focus managers on their own subunits, can create duplication of activities, and generally increases rather than reduces the need for information gathering, so the other alternatives are not advantages.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Creates greater responsiveness to local needs', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Focuses managers\' attention on the organization as a whole', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Does not result in duplication of activities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reduces the cost of gathering information', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A transfer-pricing method leads to goal congruence when managers:',
                'answer' => 'C',
                'explanation' => 'Goal congruence exists when each manager, pursuing the decision that maximises the subunit\'s own results, simultaneously reaches a decision that maximises the results of the organisation as a whole in the long run. If the manager\'s own best interest conflicts with the long-term interest of the company, the transfer-pricing system is not achieving goal congruence, and short-term gains that damage the long-run position are also unacceptable.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Always act in their own best interest', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Act in their own best interest and the decision is in the long-term best interest of their subunit', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Act in their own best interest and the decision is in the long-term best interest of the company', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Act in their own best interest and the decision is in the short-term best interest of the company', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Alpha Shoe Company\'s Sole Division has direct materials of $8, direct labour of $6, variable overhead of $4 and fixed cost of $2 per pair of soles, and the market price of the soles is $40. What is the market-based transfer price per pair of soles?',
                'answer' => 'C',
                'explanation' => 'Under a market-based transfer-pricing method the transfer price is set at the market price of the transferred item, which is $40. The divisional variable cost of $18 and full cost of $20 are not used, because a market-based system deliberately reflects the market rather than the internal cost of the supplying division.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$32', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$40', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$52', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Alpha Shoe Company data, what is the transfer price per pair of soles if the method used is 180 per cent of variable costs?',
                'answer' => 'C',
                'explanation' => 'Variable cost per pair of soles is direct materials of $8 plus direct labour of $6 plus variable overhead of $4, which is $18. Applying 180 per cent of variable cost gives $18 multiplied by 1.80, which is $32.40 per pair.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$28.80', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$25.20', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$32.40', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$57.60', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Alpha Shoe Company data, what is the transfer price per pair of soles from the Sole Division to the Assembly Division if the transfer price is 125 per cent of full costs?',
                'answer' => 'B',
                'explanation' => 'Full cost per pair of soles is variable cost of $18 plus fixed cost of $2, which is $20. Applying 125 per cent of full cost gives $20 multiplied by 1.25, which is $25 per pair of soles transferred from the Sole Division to the Assembly Division.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$25', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$26', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$30', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following statements about activity-based costing is NOT true?',
                'answer' => 'B',
                'explanation' => 'Activity-based costing produces its greatest differences from a traditional costing system when a company manufactures multiple products that consume overhead activities in different proportions. With only one product, there is nothing to cross-subsidise and the two systems are unlikely to differ materially, so this statement is not true. Activity-based costing can be applied to marketing and distribution activities, distinguishes unit, batch, product-sustaining and facility-sustaining levels, and can reduce cross-subsidisation among products.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Activity-based costing is useful for allocating marketing and distribution costs.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Activity-based costing is more likely to result in major differences from traditional costing systems if the firm manufactures only one product rather than multiple products.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Activity-based costing seeks to distinguish batch-level, product-sustaining, and facility-sustaining costs, especially when they are not proportionate to one another.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Activity-based costing can reduce cross-subsidization among products by assigning costs according to activities that cause them.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Mertens Company computes activity rates of $20 per inquiry hour for account inquiry, $0.035 per billing line for account billing, $1.875 per account for account verification and $6.25 per letter for correspondence. Department A uses 2,000 inquiry hours. How much of the account inquiry cost will be assigned to Department A?',
                'answer' => 'A',
                'explanation' => 'Under activity-based costing the cost assigned to a department is the activity rate multiplied by the quantity of the activity the department consumes. Department A uses 2,000 inquiry hours at $20 per hour, which gives $40,000. The $200,000 total pool cost is not the answer because it is spread over all 10,000 inquiry hours rather than the 2,000 used by Department A.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$40,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$200,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$80,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'None of these answers are correct.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Mertens Company data, Department B uses 200,000 billing lines. How much of the account billing cost will be assigned to Department B?',
                'answer' => 'C',
                'explanation' => 'The account billing rate is $140,000 divided by 4,000,000 billing lines, which is $0.035 per line. Department B uses 200,000 lines, so multiplying 200,000 by $0.035 gives $7,000. The full $140,000 pool cost is spread over all 4,000,000 lines rather than the 200,000 used by Department B.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$14,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$140,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$7,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'None of these answers are correct.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Mertens Company data, Department A uses 10,000 verification accounts. How much of the account verification cost will be assigned to Department A?',
                'answer' => 'B',
                'explanation' => 'The account verification rate is $75,000 divided by 40,000 accounts, which is $1.875 per account. Department A uses 10,000 accounts, so multiplying 10,000 by $1.875 gives $18,750. The full $75,000 pool cost is spread over all 40,000 accounts rather than the 10,000 used by Department A.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$15,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$18,750', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$75,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$5,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Mertens Company data, Department B uses 1,600 letters. How much of the correspondence cost will be assigned to Department B?',
                'answer' => 'D',
                'explanation' => 'The correspondence rate is $25,000 divided by 4,000 letters, which is $6.25 per letter. Department B uses 1,600 letters, so multiplying 1,600 by $6.25 gives $10,000. The full $25,000 pool cost is spread over all 4,000 letters rather than the 1,600 used by Department B.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$800', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$6,250', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$25,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$10,000', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Mertens Company data, Department A uses 2,000 inquiry hours, 400,000 billing lines, 10,000 verification accounts and 1,000 letters. How much of the activity costs will be assigned to Department A based on the activity usage provided?',
                'answer' => 'A',
                'explanation' => 'Each activity cost pool is charged using its own rate: account inquiry of 2,000 hours multiplied by $20 gives $40,000, account billing of 400,000 lines multiplied by $0.035 gives $14,000, account verification of 10,000 accounts multiplied by $1.875 gives $18,750, and correspondence of 1,000 letters multiplied by $6.25 gives $6,250. The total assigned to Department A is $79,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$79,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$40,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$112,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$440,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Mertens Company data, Department B uses 4,000 inquiry hours, 200,000 billing lines, 8,000 verification accounts and 1,600 letters. How much of the activity costs will be assigned to Department B based on the activity usage provided?',
                'answer' => 'C',
                'explanation' => 'Each activity cost pool is charged using its own rate: account inquiry of 4,000 hours multiplied by $20 gives $80,000, account billing of 200,000 lines multiplied by $0.035 gives $7,000, account verification of 8,000 accounts multiplied by $1.875 gives $15,000, and correspondence of 1,600 letters multiplied by $6.25 gives $10,000. The total assigned to Department B is $112,000. The combined usage given for Departments A and B does not cover all driver quantities in the activity-cost table, so the totals of $79,000 and $112,000 are the amounts assigned to those departments only.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$79,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$40,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$112,000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '$440,000', 'is_correct' => 0],
                ],
            ],
        ];

        $order = 1;
        DB::beginTransaction();
        try {
            foreach ($questions as $q) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text' => $q['question_text'],
                    'question_type' => 'mcq',
                    'answer' => $q['answer'],
                    'explanation' => $q['explanation'],
                    'bloom_level' => $q['bloom_level'],
                    'approved' => 1,
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $opt) {
                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_label' => $opt['option_label'],
                        'option_text' => $opt['option_text'],
                        'is_correct' => $opt['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $examId,
                    'question_id' => $questionId,
                    'order_number' => $order,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $order++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->command->info('Cost and Managerial Accounting II Model Exit Examination seeded successfully with '.($order - 1).' questions.');
    }
}

