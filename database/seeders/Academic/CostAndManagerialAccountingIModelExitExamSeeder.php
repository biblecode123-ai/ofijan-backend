<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CostAndManagerialAccountingIModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10055;
        $courseId = 2720;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $deptId = DB::table('departments')->where('topic_name', 'Accounting')->orderBy('id')->value('id');

        if (! $deptId) {
            $this->command->error('Accounting department not found.');

            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => $courseId, 'code' => 'CMA-505', 'name' => 'Cost and Managerial Accounting I Model Exit Examination', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => $courseId, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('Created/verified course: Cost and Managerial Accounting I Model Exit Examination (CMA-505).');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Cost and Managerial Accounting I Model Exit Examination',
            'description' => 'Model exit examination question bank for Cost and Managerial Accounting I (Questions 1-50), covering management accounting concepts, direct and indirect costs, variable, fixed, inventoriable and period costs, job-order and process costing, spoilage and rework, joint cost and by-product accounting, and service department cost allocation.',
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
                'question_text' => 'Which of the following statements refers to management accounting information?',
                'answer' => 'A',
                'explanation' => 'Management accounting is designed to provide information to internal managers for planning, decision-making and control. Its reports are not generally governed by a single mandatory external reporting framework and can be tailored to managerial needs, so the first statement is correct. The remaining statements describe financial accounting, which measures and records transactions for external users and produces periodic historical reports.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'There are no regulations governing the reports.', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'The reports are generally delayed and historical.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The audience tends to be stockholders, creditors, and tax authorities.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It primarily measures and records business transactions.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following groups would be LEAST likely to receive detailed management accounting reports?',
                'answer' => 'A',
                'explanation' => 'Management accounting information is primarily intended for internal users such as managers, production supervisors and sales personnel, who need detail for planning and control. Stockholders are external users and normally receive general-purpose financial reporting rather than internal management reports.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Stockholders', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Sales representatives', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Production supervisors', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managers', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The person(s) responsible for providing advice and assistance to line managers is/are:',
                'answer' => 'C',
                'explanation' => 'Staff personnel provide specialised advice, technical expertise and support to line managers without directly managing the line operations themselves. Accounting and finance functions normally operate as staff functions. The controller, chief financial officer and treasurer are specific staff officers, but the category that describes the role is staff management.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Controller', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Chief financial officer', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Staff management', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Treasurer', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Classifying a cost as either direct or indirect depends upon:',
                'answer' => 'C',
                'explanation' => 'A direct cost can be economically and conveniently traced to a particular cost object such as a product, department or job, whereas an indirect cost cannot be conveniently traced and must therefore be allocated. Whether a cost varies with volume determines its behaviour pattern, and whether it is expensed in the period incurred determines whether it is inventoriable or a period cost, not whether it is direct or indirect.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The behavior of the cost in response to volume changes.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Whether the cost is expensed in the period in which it is incurred.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Whether the cost can be easily identified with the cost object.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Whether an expenditure is avoidable or not in the future.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A manufacturing plant produces two product lines: golf equipment and soccer equipment. An example of an indirect cost for the soccer equipment line is:',
                'answer' => 'D',
                'explanation' => 'The plant supervisor supervises the entire manufacturing facility rather than only the soccer equipment line, so the cost cannot be directly traced to the soccer product and is indirect. Material used to make soccer balls and labour shaping the leather are directly traceable to soccer balls, and a shift supervisor assigned to the soccer line can be traced to that line, so all three are direct costs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Material used to make soccer balls', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Labor to shape the leather used to make soccer balls', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Shift supervisor for the soccer line', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Plant supervisor', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'WT Company manufactures several different products. The unit costs associated with Product WT23 are: direct materials Br 40, direct manufacturing labour Br 8, variable manufacturing overhead Br 12, fixed manufacturing overhead Br 23, sales commissions Br 6 and administrative salaries Br 9. What are the variable costs per unit associated with Product WT23?',
                'answer' => 'C',
                'explanation' => 'Variable costs change in total with the level of activity. Direct materials (Br 40), direct manufacturing labour (Br 8) and variable manufacturing overhead (Br 12) give variable manufacturing costs of Br 60. Adding the variable sales commission of Br 6 gives total variable costs of Br 66 per unit. Fixed manufacturing overhead and administrative salaries are fixed and do not vary per unit.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 60', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 83', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 66', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br 48', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same WT Company data for Product WT23 (fixed manufacturing overhead Br 23 and administrative salaries Br 9 per unit), what are the fixed costs per unit associated with Product WT23?',
                'answer' => 'B',
                'explanation' => 'The fixed costs identified in the data are fixed manufacturing overhead of Br 23 and administrative salaries of Br 9. Their sum is Br 32 per unit. Fixed costs do not change in total with changes in production volume within the relevant range, so they remain Br 32 per unit at any volume within that range.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 23', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 32', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br 35', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 44', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same WT Company data for Product WT23, what are the inventoriable (product) costs per unit under absorption costing?',
                'answer' => 'D',
                'explanation' => 'Under absorption costing, inventoriable costs are the manufacturing costs assigned to inventory. These are direct materials Br 40, direct manufacturing labour Br 8, variable manufacturing overhead Br 12 and fixed manufacturing overhead Br 23, totalling Br 83. Sales commissions and administrative salaries are selling and administrative costs and are therefore period costs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 60', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 66', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 48', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 83', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same WT Company data for Product WT23, what are the period costs per unit associated with Product WT23?',
                'answer' => 'A',
                'explanation' => 'Selling and administrative costs are normally treated as period costs, since they are expensed in the period incurred rather than capitalised into inventory. Sales commissions of Br 6 plus administrative salaries of Br 9 give period costs of Br 15 per unit.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 15', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br 6', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 9', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 27', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Of the following production operations, the one most likely to employ job-order cost accumulation is:',
                'answer' => 'A',
                'explanation' => 'Job-order costing is appropriate when products or jobs are separately identifiable and are produced to individual customer specifications. Shipbuilding involves customised individual hulls, so costs can be accumulated by job. Soft drink manufacturing, crude oil refining and candy manufacturing produce homogeneous units in continuous batches and are therefore more suitable for process costing.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ship building', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Soft drink manufacturing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Crude oil refining', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Candy manufacturing', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The source of the data for debiting Work-in-Process for direct materials is the:',
                'answer' => 'C',
                'explanation' => 'A materials requisition authorises and documents the withdrawal of materials from stores for production, and it is the document that supports charging direct materials to a specific job or to the Work-in-Process account. A purchase order and receiving report relate to acquiring the materials, while a purchase requisition is an internal request to purchase rather than to issue.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Purchase order', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Purchase requisition', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Materials requisition', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Receiving report', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The amount of time spent by each employee and the labor cost incurred for each individual job or for factory overhead are recorded on:',
                'answer' => 'A',
                'explanation' => 'A time ticket records the time an employee spends on particular jobs or activities, which allows direct labour to be assigned to individual jobs and indirect labour to be charged to manufacturing overhead. A clock card or in-and-out card records only attendance hours, and an employee earnings record is a payroll summary rather than a job-level time record.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Time tickets', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Clock cards', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In-and-out cards', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Employees\' earnings records', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In process cost accounting, the costs of direct materials and direct labor are charged to:',
                'answer' => 'C',
                'explanation' => 'Process costing is used when similar units pass through a sequence of production departments, so costs are accumulated by processing department and then assigned to the units produced. Charging costs to job orders belongs to job-order costing, while service departments and customer receivables are not cost accumulation points for production costs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Service departments', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Customer accounts receivable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Processing departments', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Job orders', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In a process costing system, the journal entry used to record the transfer of units from Department A to Department B includes a debit to:',
                'answer' => 'D',
                'explanation' => 'When completed units move from Department A to Department B, the accumulated cost is removed from Department A\'s Work-in-Process account and transferred to Department B\'s Work-in-Process account. The entry is therefore Work in Process - Department B (debit) and Work in Process - Department A (credit). No materials or Finished Goods account is involved in an inter-department transfer.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Work in Process—Department A and credit Work in Process—Department B', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Work in Process—Department B and credit Materials', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Finished Goods and credit Work in Process—Department B', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Work in Process—Department B and credit Work in Process—Department A', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Identify the wrong statement about process costing.',
                'answer' => 'C',
                'explanation' => 'In process costing, costs and equivalent units are computed for each processing department as units move through the process, and not only after the entire manufacturing process has finished. Computing unit costs at the end of the whole process would prevent management from controlling costs at the department level, so this statement is the wrong one.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Completed units and their costs transfer to the next department as computed.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Process costs are charged to each department\'s Work-in-Process Inventory account.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Unit costs are computed only at the end of the entire manufacturing process.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Units not completed must be stated in terms of equivalent units.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Under which condition will the FIFO method of process costing yield the same equivalent-unit cost as the weighted-average method?',
                'answer' => 'D',
                'explanation' => 'When there is no beginning Work-in-Process inventory, both methods use the same current-period production base for equivalent units, so the equivalent-unit costs are identical. If beginning inventory exists, FIFO separates the work needed to complete those units from the current period work, whereas weighted-average blends prior-period and current-period costs, so the results differ.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When units produced are homogeneous in nature', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'When there is no ending inventory', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When beginning and ending inventories are each 50% complete', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'When there is no beginning inventory', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Managers often cite reductions in the costs of spoilage as a(n):',
                'answer' => 'A',
                'explanation' => 'Just-in-time production systems seek to eliminate waste, including spoilage, defects, excess inventory and unnecessary processing activities. Because reducing spoilage requires producing only what is needed and detecting problems immediately, lower spoilage is a major justification for adopting a just-in-time system.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Major justification for implementing a just-in-time production system', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Measurement of improved output quality', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Immaterial item that is not to be tracked', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Indication of improvement in the accounting system', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'In FIFO process costing, equivalent units of production for the current period exclude:',
                'answer' => 'D',
                'explanation' => 'FIFO measures only the work performed in the current period, so equivalent units include units started and completed, the work needed to complete beginning inventory, and the work done on ending inventory. Work performed on beginning inventory in the prior period is excluded, because that work was already counted in the prior period.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Units started and completed during the period', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The work needed to complete units in beginning inventory', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The work done on units in ending inventory', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The work performed on beginning inventory in the prior period', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'If rework is abnormal, it is highlighted to management by charging abnormal rework to:',
                'answer' => 'D',
                'explanation' => 'Abnormal rework is not a normal cost of production, so it is separately identified and charged to a loss account so that management can investigate its cause. Charging it to Materials Control, Work-in-Process Control or Factory Overhead Control would absorb it into normal product costs and conceal the problem.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Materials Control', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Work-in-Process Control', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Factory Overhead Control', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Loss Account', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Domain Manufacturing Shop produces motorcycle parts. Typically 10 pieces out of a job lot of 1,000 parts are spoiled. Costs are assigned at the inspection point at Br 50 per unit, and spoiled pieces may be disposed of at Br 10 per unit. Job 101 requires production of 2,500 good parts. Which journal entry is correct if the spoilage occurred because of the specifications required for Job 101?',
                'answer' => 'C',
                'explanation' => 'The normal spoilage rate is 10 divided by 1,000, or 1 per cent. Producing 2,500 good parts therefore results in 25 spoiled units with a disposal value of 25 multiplied by Br 10, which is Br 250. Because the spoilage is normal and arises from the specifications of Job 101, the disposal value is credited against the job cost, giving a debit to Materials Control of Br 250 and a credit to Work-in-Process Control of Br 250.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Work-in-Process Control Br 100 / Materials Control Br 100', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Materials Control Br 100 / Work-in-Process Control Br 100', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Materials Control Br 250 / Work-in-Process Control Br 250', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Work-in-Process Control Br 250 / Materials Control Br 250', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is NOT a primary reason for allocating joint costs?',
                'answer' => 'D',
                'explanation' => 'Joint cost allocation is commonly required for inventory valuation and asset measurement, for income measurement and rate regulation, and for cost justification and insurance settlement information. Determining the bonus of the chief executive officer is a compensation decision and is not a primary purpose of joint cost allocation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cost justification and insurance settlement cost information requirements', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Cost justification and asset measurement', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Income measurement and rate regulation requirements', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'To calculate the bonus of the chief executive officer', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'The Arid Corporation manufactures widgets, gizmos and turbots from a joint process. May production is 4,000 widgets, 7,000 gizmos and 8,000 turbots, and selling prices at split-off are Br 15, Br 10 and Br 5 respectively. Joint costs are Br 75,000. If joint costs are allocated based on sales value at split-off, what amount is allocated to widgets?',
                'answer' => 'B',
                'explanation' => 'Sales value at split-off is Br 60,000 for widgets (4,000 multiplied by Br 15), Br 70,000 for gizmos (7,000 multiplied by Br 10) and Br 40,000 for turbots (8,000 multiplied by Br 5), giving a total of Br 170,000. Widgets therefore account for 60,000 divided by 170,000, which is 35.294 per cent, and Br 75,000 multiplied by that proportion gives Br 26,471 approximately.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 30,882', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 26,471', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Br 17,647', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 28,125', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Product X sells for Br 8 and Product Y for Br 12. At split-off, X can be sold for Br 5 and Y for Br 4. Joint costs are Br 4,000 for 600 units of X and 500 units of Y. What are the respective joint costs per unit using the sales-value-at-split-off method?',
                'answer' => 'C',
                'explanation' => 'Sales value at split-off is Br 3,000 for X (600 multiplied by Br 5) and Br 2,000 for Y (500 multiplied by Br 4), a total of Br 5,000. X is allocated Br 2,400 and Y Br 1,600. Dividing by the units produced gives Br 2,400 divided by 600, which is Br 4.00 per unit for X, and Br 1,600 divided by 500, which is Br 3.20 per unit for Y. The selling prices after further processing are not used in this method.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 2.96 and Br 4.44', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 4.00 and Br 4.55', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 4.00 and Br 3.20', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br 4.55 and Br 4.55', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'A reason why a physical measure to allocate joint costs is less preferred than sales value at split-off is:',
                'answer' => 'B',
                'explanation' => 'Physical measures such as kilograms, litres or units may bear little relationship to the revenue-producing power of the products, so allocating joint costs on volume can assign costs arbitrarily. Sales value at split-off reflects relative market value and so produces a more meaningful allocation. A physical-units method does not necessarily allocate the highest cost to the heaviest product, so the "all of the above" option is not correct.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A physical measure such as volume is difficult to estimate because of shrinkage.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Physical volume usually has little relationship to the revenue-producing power of products.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'A physical measure usually results in costs being allocated to the product that weighs the most.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'All of the above are reasons why the sales-value-at-split-off method is preferred to physical volume.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Oxnard Corporation processes 250,000 gallons of direct materials into 242,500 gallons of good product. Mr. Dirt Out production is 147,500 gallons and Mr. Sink Clean production is 95,000 gallons, from a joint cost of Br 380,000. What are the physical-volume proportions for Mr. Dirt Out and Mr. Sink Clean respectively?',
                'answer' => 'B',
                'explanation' => 'Physical-volume proportions are based on the good output of 242,500 gallons. Mr. Dirt Out accounts for 147,500 divided by 242,500, which is 60.82 per cent, and Mr. Sink Clean accounts for 95,000 divided by 242,500, which is 39.18 per cent. The two proportions total 100 per cent, confirming the calculation.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '59.00% and 41.00%', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '60.82% and 39.18%', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '39.18% and 60.82%', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '59.79% and 40.21%', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Oxnard Corporation data, when using a physical-volume measure, what approximate amount of joint costs will be allocated to Mr. Dirt Out and Mr. Sink Clean?',
                'answer' => 'A',
                'explanation' => 'Applying the physical-volume proportions of 60.82 per cent and 39.18 per cent to the joint cost of Br 380,000 gives Br 231,116 for Mr. Dirt Out and Br 148,884 for Mr. Sink Clean, which together equal the full joint cost. Using the unrounded proportions gives Br 231,134 and Br 148,866, which is the small difference explained by rounding the percentages.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 231,116 and Br 148,884', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Br 224,200 and Br 155,800', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 227,202 and Br 152,798', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Br 230,626 and Br 149,374', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Oxnard Corporation data, when using the physical-volume method, what is Mr. Dirt Out\'s approximate production cost per unit?',
                'answer' => 'C',
                'explanation' => 'The joint cost allocated to Mr. Dirt Out is approximately Br 231,116, and its production volume is 147,500 gallons. Dividing Br 231,116 by 147,500 gives Br 1.5669, which rounds to Br 1.57 per gallon.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Br 1.52', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Br 1.54', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Br 1.57', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Br 1.61', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'All costs incurred beyond the split-off point that are assignable to one or more individual products are called:',
                'answer' => 'D',
                'explanation' => 'Joint costs are incurred before the split-off point and cannot be separately traced to individual products, whereas costs incurred after split-off that can be identified with individual products are called separable costs. By-product costs relate to the low-value secondary output of a joint process, and main cost is not a defined joint-costing term.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'By-product costs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Joint costs', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Main costs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Separable costs', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'When a single manufacturing process yields two products, one of which has a relatively high sales value compared with the other, the two products are respectively known as:',
                'answer' => 'C',
                'explanation' => 'In traditional cost-accounting terminology, when one product has substantially greater economic importance than another product obtained from the same process, the higher-value product is the main product and the lower-value product is the by-product. The question states that the higher-value product is given first, so the order is main products and by-products.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joint products and by-products', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Joint products and scrap', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Main products and by-products', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Main products and joint products', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following costs of a joint process would be allocated to the joint products?',
                'answer' => 'B',
                'explanation' => 'Joint costs are all manufacturing costs incurred before the split-off point, and they may therefore include direct materials, direct labour and manufacturing overhead. Separable costs are incurred after split-off and are traced directly to individual products, so they are not joint costs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Labor and overhead only', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Materials, labor, and overhead', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Materials and labor only', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Conversion costs incurred after split-off only', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which of the following is a true statement regarding joint costs?',
                'answer' => 'C',
                'explanation' => 'Joint costs cannot be directly traced to individual products, so they are allocated for reporting purposes such as inventory valuation for financial reporting and income measurement. The decision to sell at split-off or process further is a revenue-cost decision based on incremental revenues and incremental separable costs, so allocated joint costs are irrelevant to it. Joint costs are not limited to overhead, and they are never easily traceable.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Joint costs are easily traced to individual products.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The primary reason for allocating joint costs is to determine whether a product should be sold immediately or processed further.', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The primary reason for allocating joint costs is for inventory valuation for financial reporting.', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Joint costs consist only of overhead, never materials or direct labor.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The joint-cost allocation method that yields the same gross-margin percentage for each product is the:',
                'answer' => 'D',
                'explanation' => 'The constant gross-margin-percentage method allocates joint costs so that each product shows the same gross-margin percentage, which is used mainly in regulated and multiproduct businesses. The other methods allocate on a physical measure, on sales value, or on net realizable value, and each of them produces different gross-margin percentages across the products.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Net realizable value method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sales-to-production-ratio method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Physical-units method', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Constant gross-margin-percentage method', 'is_correct' => 1],
                    ['option_label' => 'E', 'option_text' => 'Sales-value-at-split-off method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'When joint products are produced in large volumes and can be sold without further processing, the most appropriate joint cost allocation method is:',
                'answer' => 'A',
                'explanation' => 'The sales-value-at-split-off method allocates joint costs in proportion to the products\' market value at the split-off point, so it is appropriate when the products can be sold at split-off without further processing and no further-processing costs distort relative value. The net realizable value method is used when further processing is required, the physical-units method ignores relative value, and the constant gross-margin-percentage method is used mainly for regulated multiproduct businesses.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sales-value-at-split-off method', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Net realizable value method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Physical-units method', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Constant gross-margin-percentage method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The secondary product recovered in the course of manufacturing a primary product during a joint process is:',
                'answer' => 'A',
                'explanation' => 'A by-product is a secondary product generated incidentally while producing a main product, and it normally has lower sales value or economic significance. A joint product is a product of substantial value from a joint process, while a replacement product and a split-off product are not the terms used to describe a secondary output.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A by-product', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A joint product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A replacement product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A split-off product', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The joint-cost allocation method that assigns joint production costs based on the proportionate share of eventual revenues less further-processing costs is the:',
                'answer' => 'B',
                'explanation' => 'Under the net realizable value method, each product\'s estimated final sales value is reduced by its separable further-processing costs, and joint costs are then allocated in proportion to those relative net realizable values. Sales value at split-off uses value at the split-off point without deducting further-processing costs, and the physical-units method uses a physical measure, so neither of them matches this definition.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sales-to-production-ratio method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Net realizable value method', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Physical-units method', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sales-value-at-split-off method', 'is_correct' => 0],
                    ['option_label' => 'E', 'option_text' => 'Constant gross-margin-percentage method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The physical-measure method:',
                'answer' => 'B',
                'explanation' => 'The physical-units method allocates joint costs according to a comparable physical measure at the split-off point, such as kilograms, litres, gallons or units. It does not allocate on relative sales value, on net realizable value, or with a constant gross-margin percentage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Allocates joint costs so that each product has an identical gross-margin percentage.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Allocates joint costs based on a comparable physical measure at the split-off point.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Allocates joint costs based on relative sales value at split-off.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Allocates joint costs based on relative net realizable value.', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Which method of accounting recognizes by-products in the financial statements at the time their production is completed?',
                'answer' => 'C',
                'explanation' => 'Under the production method, the by-product is recognised in the financial statements when production is completed, and the resulting inventory is recorded at the estimated net realisable value. The sale method recognises the by-product only when it is sold, so it would delay recognition.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Production allocation method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sale method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Production method', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Physical-units method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'The method that allocates costs in each cost pool using the same rate per unit is known as the:',
                'answer' => 'C',
                'explanation' => 'A single-rate method uses one allocation rate for all costs in a particular cost pool. A dual-rate method separates the cost pool into fixed and variable components and applies different rates to each, which is often preferable when a service department has a substantial fixed component. The reciprocal and incremental methods address the treatment of cost pools rather than the number of rates used.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Incremental cost-allocation method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Reciprocal cost-allocation method', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Single-rate cost-allocation method', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Dual-rate cost-allocation method', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Jake\'s Battery Company has two service departments, Maintenance with costs of $320,000 and Personnel with costs of $80,000, and two production departments, A with costs of $160,000 and B with costs of $240,000. Budgeted maintenance-hours are Personnel 800, A 960 and B 640, and budgeted employees are Maintenance 40, A 160 and B 480. Using the direct method, what amount of Maintenance Department costs will be allocated to Department B?',
                'answer' => 'B',
                'explanation' => 'Under the direct method, service department costs are allocated only to production departments, ignoring any services provided to the other service department. Production departments A and B together use 960 plus 640, which is 1,600 maintenance-hours, so Department B accounts for 640 divided by 1,600, which is 40 per cent. Applying this to the Maintenance cost of $320,000 gives $128,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$96,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$128,000', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$156,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$192,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Jake\'s Battery Company data, using the direct method, what amount of Personnel Department costs will be allocated to Department B?',
                'answer' => 'D',
                'explanation' => 'Personnel costs are allocated on the basis of the number of employees. Production departments A and B together have 160 plus 480, which is 640 employees, so Department B accounts for 480 divided by 640, which is 75 per cent. Applying this to the Personnel cost of $80,000 gives $60,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$32,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$48,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$60,000', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Jake\'s Battery Company data, using the step-down method, what amount of Maintenance Department cost will be allocated to Department B if Maintenance, the service department providing the highest percentage of services to other departments, is allocated first?',
                'answer' => 'B',
                'explanation' => 'Maintenance provides 800 of its 2,400 total budgeted maintenance-hours to Personnel, which is 33.3 per cent of its services, whereas Personnel provides only 40 of 680 employees\' worth of service to Maintenance, about 5.9 per cent, so Maintenance is allocated first. Once allocated, its costs are distributed to all remaining departments including Personnel, using the full base of 2,400 hours. Department B accounts for 640 divided by 2,400, which is 26.7 per cent, giving $320,000 multiplied by that proportion, or $85,333 approximately.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$64,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$85,333', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$114,667', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$128,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Jake\'s Battery Company data, using the direct method, what amount of Maintenance Department costs will be allocated to Department A?',
                'answer' => 'D',
                'explanation' => 'Under the direct method, only the 1,600 maintenance-hours used by production departments are used, ignoring the 800 hours provided to Personnel. Department A accounts for 960 divided by 1,600, which is 60 per cent, and applying this to $320,000 gives $192,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$96,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$128,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$166,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$192,000', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Jake\'s Battery Company data, using the direct method, what amount of Personnel Department costs will be allocated to Department A?',
                'answer' => 'A',
                'explanation' => 'Under the direct method, only the employees in production departments are used, giving 160 plus 480, which is 640 employees. Department A accounts for 160 divided by 640, which is 25 per cent, and applying this to the Personnel cost of $80,000 gives $20,000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$20,000', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '$32,000', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$48,000', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$60,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Jake\'s Battery Company data, using the step-down method, what amount of Maintenance Department cost will be allocated to Department A if Maintenance, the service department providing the highest percentage of services to other departments, is allocated first?',
                'answer' => 'D',
                'explanation' => 'Under the step-down method, Maintenance is allocated first across all remaining departments, including Personnel, so the full base of 2,400 maintenance-hours is used. Department A accounts for 960 divided by 2,400, which is 40 per cent, and applying this to $320,000 gives $128,000. This differs from the direct method figure of $192,000 because the step-down method does not ignore the hours Maintenance provides to Personnel.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$64,000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$85,333', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$114,667', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$128,000', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Fish Fillet Incorporated reports beginning Work-in-Process of 80,000 fillets (materials 100 per cent complete, conversion 50 per cent complete), units started of 150,000, units completed and transferred out of 200,000, and ending Work-in-Process of 16,000 fillets (materials 100 per cent complete, conversion 20 per cent complete). Direct materials in beginning inventory are $110,000, conversion costs in beginning inventory are $80,000, direct materials added are $290,200 and conversion costs added are $376,130. Normal spoilage is 3.5 per cent of good fillets and inspection occurs at the end of the conversion process. What is the number of total spoiled units?',
                'answer' => 'D',
                'explanation' => 'Units available for account are 80,000 beginning units plus 150,000 units started, which is 230,000 units. Units accounted for are 200,000 completed and transferred out plus 16,000 in ending inventory, which is 216,000 units. The difference of 230,000 minus 216,000 gives 14,000 spoiled units.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '16,000 units', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10,000 units', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '50,000 units', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '14,000 units', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Fish Fillet Incorporated data, normal spoilage totals:',
                'answer' => 'A',
                'explanation' => 'Normal spoilage is 3.5 per cent of good fillets, and the good units completed are 200,000. Multiplying 200,000 by 3.5 per cent gives 7,000 units of normal spoilage, which is absorbed by the good units produced.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '7,000 units', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '0 units', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '16,000 units', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '14,000 units', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Fish Fillet Incorporated data, abnormal spoilage totals:',
                'answer' => 'A',
                'explanation' => 'Total spoilage is 14,000 units and normal spoilage is 7,000 units, so abnormal spoilage is 14,000 minus 7,000, which is 7,000 units. Abnormal spoilage is not expected under normal operating conditions and is therefore charged as a loss rather than absorbed by good units.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '7,000 units', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => '0 units', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '16,000 units', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '14,000 units', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Fish Fillet Incorporated data, what is the total cost per equivalent unit using the weighted-average method of process costing?',
                'answer' => 'D',
                'explanation' => 'Because inspection occurs at the end of conversion, all 14,000 spoiled units are fully complete for both materials and conversion. Equivalent units are therefore 200,000 completed plus 14,000 spoiled plus 16,000 ending inventory, which is 230,000 for both materials and conversion, with conversion in ending inventory weighted at 20 per cent only for the 16,000 ending units. Direct materials cost is $110,000 plus $290,200, which is $400,200, giving $1.74 per equivalent unit. Conversion cost is $80,000 plus $376,130, which is $456,130, and the conversion equivalent units are 200,000 plus 14,000 plus 3,200, which is 217,200, giving $2.10 per equivalent unit. The total is $1.74 plus $2.10, which is $3.84.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$4.00', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$1.74', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '$2.10', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$3.84', 'is_correct' => 1],
                ],
            ],
            [
                'question_text' => 'Using the same Fish Fillet Incorporated data, what cost is allocated to abnormal spoilage using the weighted-average process-costing method?',
                'answer' => 'B',
                'explanation' => 'Abnormal spoilage is 7,000 units. Because inspection occurs at the end of the conversion process, the spoiled units are fully complete for both materials and conversion, so they are valued at the full cost per equivalent unit of $3.84. Multiplying 7,000 units by $3.84 gives $26,880, which is charged as a loss rather than absorbed by good units.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$0', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$26,880', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$53,760', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$29,000', 'is_correct' => 0],
                ],
            ],
            [
                'question_text' => 'Using the same Fish Fillet Incorporated data, what are the amounts of direct materials and conversion costs assigned to ending Work-in-Process using the weighted-average process-costing method?',
                'answer' => 'B',
                'explanation' => 'Ending Work-in-Process is 16,000 units. Direct materials are added at the beginning, so the full 16,000 units are equivalent units for materials, and 16,000 multiplied by $1.74 gives $27,840. Conversion is 20 per cent complete, so equivalent units are 16,000 multiplied by 20 per cent, which is 3,200, and 3,200 multiplied by $2.10 gives $6,720. The amounts are therefore $27,840 of direct materials and $6,720 of conversion costs.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '$6,720; $27,840', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '$27,840; $6,720', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '$27,840; $33,600', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '$33,600; $27,840', 'is_correct' => 0],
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

        $this->command->info('Cost and Managerial Accounting I Model Exit Examination seeded successfully with '.($order - 1).' questions.');
    }
}

