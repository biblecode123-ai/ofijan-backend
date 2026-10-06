<?php
// ManagementExitExam2018Seeder.php - 2018 Ethiopian Management Exit Examination Session 2
// Generated from extracted questions with answers, explanations & Bloom's levels

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementExitExam2018Seeder extends Seeder
{
    public function run(): void
    {
        $examId = 10038;
        $deptId = DB::table('departments')
            ->whereIn('name', ['Management', 'Business Administration', 'Business Management'])
            ->value('id');
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$deptId) {
            $this->command->error('Management department not found (tried: Management, Business Administration, Business Management).');
            return;
        }

        DB::table('courses')->insertOrIgnore([
            ['id' => 242, 'code' => 'MGMT-501', 'name' => 'Management Exit Exam 2018 Session 2', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 242, 'department_id' => $deptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Exit Exam 2018 Session 2',
            'description' => '2018 Ethiopian Management Exit Examination Session 2 covering International Business, Organizational Change, Financial Management, Human Resource Management, Marketing Management, Operations Management, and Research Methods.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => 242,
            'total_time' => 120,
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
                'question_text' => 'A firm moves beyond domestic markets and enters into international trade due to:',
                'answer' => 'A',
                'explanation' => 'Firms internationalize when their domestic market becomes saturated, prompting them to seek new markets abroad.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The saturation of domestic market potential', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Presence of required resources in home country', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The discouraging government policy on import-export', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The absence of foreign markets potential', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The organization breaks out of its existing ways and moves towards a totally different system and structure categorized in which type of change?',
                'answer' => 'B',
                'explanation' => 'Revolutionary change involves a radical, fundamental shift away from existing systems and structures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Evolutionary change', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Revolutionary Change', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Planned change', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Incremental Change', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of financial ratio that measures a firm\'s ability to meet its long-term obligations is?',
                'answer' => 'C',
                'explanation' => 'Leverage (solvency) ratios assess a firm\'s ability to meet long-term debt obligations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Liquidity ratios', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Profitability ratios', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Leverage ratios', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Asset management ratios', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an element of fringe benefits that include social security and medical care, unemployment compensation, workmen\'s compensation, provident fund, and gratuity?',
                'answer' => 'D',
                'explanation' => 'These are legally mandated benefits required by law.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contractual benefits', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Basic salary', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Voluntary fringe benefits', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Statutory benefits', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Licensing, franchising, strategic alliances, and turnkey projects are a best example for:',
                'answer' => 'B',
                'explanation' => 'These are contractual arrangements for international market entry.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Participate in international businesses through an intermediary', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contract based method of entering international market', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Non Contract based method of entering international market', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Export method of entering international market', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The organization breaks out of its existing ways and moves towards a totally different system and structure categorized in which type of change?',
                'answer' => 'B',
                'explanation' => 'Revolutionary change involves a radical, fundamental shift away from existing systems and structures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Evolutionary change', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Revolutionary Change', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Planned change', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Incremental Change', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is WRONG about project and process?',
                'answer' => 'B',
                'explanation' => 'This statement is generally false; project teams are often more heterogeneous (cross-functional), while processes tend to be more homogeneous.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'High uncertainty in project whereas in the case of process greater certainty of the result.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'People are homogenous in project where in process more heterogeneous.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Time in project is limited whereas in process ongoing.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Project will be outside of line organization whereas process will be part of the organization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The numeric value representing the chance, likelihood, or possibility that a particular event will occur is a/an:',
                'answer' => 'A',
                'explanation' => 'Probability quantifies the likelihood of an event.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Probability', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Event', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sample', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Experiment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The operation process in a bottled water manufacturing company can be classified under:',
                'answer' => 'D',
                'explanation' => 'Bottled water is produced in a continuous/line flow and made to stock.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Intermittent and make to order', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Intermittent flow & make to stock', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Line flow and make to order', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Line flow and make to stock', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of market segmentation is a more narrowly defined group, usually identified by dividing a segment into sub-segments or by defining a group with a distinctive set of traits who may seek a special combination of benefits?',
                'answer' => 'C',
                'explanation' => 'Niche marketing targets a narrowly defined subgroup with distinct needs.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Individual marketing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Micro marketing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Niche Marketing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Local marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT among common methods of descriptive analysis?',
                'answer' => 'C',
                'explanation' => 'Correlation is inferential, not descriptive.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Measures of asymmetry', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Measures of dispersion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Measure of correlation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Measures of central tendency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'By using PERT/CPM, managers are able to do all but, not:',
                'answer' => 'B',
                'explanation' => 'PERT/CPM focuses on time, not cost estimation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Estimate how long any activity can be delayed', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Estimate a total cost of a project', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Graphically display of project activities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Estimate how long the project will take', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Whenever you start the planning process for a given organization, which activity must be done first?',
                'answer' => 'B',
                'explanation' => 'Objectives set the direction for all subsequent planning.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Determining alternative courses of action', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Establishing objectives', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Evaluating alternative courses of action', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Developing premises', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among pictographic data presentation techniques, which graph displays the data by using vertical bars of various heights to represent frequencies?',
                'answer' => 'D',
                'explanation' => 'Histograms use vertical bars to show frequency distribution.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pie charts', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ogive', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Frequency polygon', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Histogram', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The creation of a perceived discrepancy between the existing and ideal state of an organization that generates a desire for change is?',
                'answer' => 'A',
                'explanation' => 'Unfreezing is the first stage of Lewin\'s change model, creating awareness of the need for change.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unfreezing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transferring', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Moving', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Refreezing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is the most sensitive element of a culture?',
                'answer' => 'A',
                'explanation' => 'Religion deeply influences values, beliefs, and behaviors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Religion', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Work and Leisure', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Education', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Material elements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Annual plan of production, sales, revenue, and profit are an example of:',
                'answer' => 'D',
                'explanation' => 'Annual plans are typically short-range (one year or less).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategic plan', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Long range plans', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Intermediate range plans', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Short range plans', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Getu deposited Br. 1,800 in his savings account in September 2010. His account earns 6 percent interest compounded annually. How much will he have in his account in September 2017?',
                'answer' => 'C',
                'explanation' => 'FV = 1800 × (1.06)^7 ≈ 2,706.53.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2,455.75', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2,505.50', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2,706.53', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '2,600.45', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements correctly describes the difference between leadership and management?',
                'answer' => 'A',
                'explanation' => 'Management focuses on efficiency; leadership focuses on effectiveness.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Managers do things on the right way but, leaders do the right things', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'While managers have followers, leaders have subordinates', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managers are focused on people but, leaders are emphasized on system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managers empower followers but, leaders control subordinates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step will come first during decision making process?',
                'answer' => 'A',
                'explanation' => 'Problem identification is the first step in decision-making.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identify and define the problem', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Choose an alternative', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Determine the criteria for evaluating the alternatives', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine the set of alternative solutions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step will come first during decision making process?',
                'answer' => 'A',
                'explanation' => 'Problem identification is the first step in decision-making.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identify and define the problem', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Choose an alternative', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Determine the criteria for evaluating the alternatives', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine the set of alternative solutions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following alternatives, which one will address the question "How far is the project achieving objectives?"',
                'answer' => 'A',
                'explanation' => 'Effectiveness measures the degree to which objectives are achieved.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Effectiveness', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Efficiency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Relevance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Impact', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following conditions does NOT cause High Rivalry among Competing Firms?',
                'answer' => 'A',
                'explanation' => 'High entry barriers reduce rivalry by limiting new competitors.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When barriers to entering the market are high', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'When consumers can switch brands easily', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When barriers to leaving the market are high', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'When fixed costs are high among firms competing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ is a process in which conditions of employment are determined by agreement between representatives of the union, on the one hand, and those of the employer, on the other.',
                'answer' => 'A',
                'explanation' => 'Collective bargaining is the negotiation process between union and employer.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Collective bargaining', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Trade unionism', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Employee discipline', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Grievance handling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In negotiation process, bargaining power of the supplier becomes powerful when:',
                'answer' => 'D',
                'explanation' => 'Concentration of suppliers increases their bargaining power.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A buyer purchases a large proportion of the seller\'s product', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Alternative suppliers are plentiful in the market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Products are undifferentiated', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Supplier industry dominated by few firms', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is false regarding Abraham Maslow\'s hierarchy of need theory about motivation?',
                'answer' => 'D',
                'explanation' => 'Unsatisfied needs can re-emerge as priorities.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A satisfied need is not a motivator for the next time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lower level needs must be satisfied before feeling the need at the next level', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The hierarchy goes from the most basic needs to the most complex', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The unsatisfied need will never become a priority once again', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A product that is packed in special size, color and shaped container for keeping its difference from the products of competitors. This implies the packaging function of:',
                'answer' => 'D',
                'explanation' => 'Distinctive packaging promotes the product and differentiates it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Product identification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Handling convenience', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Product protection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Product promotion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the following product promotion strategies emphasize on two-way, personal communication between a company representative and a potential customer.',
                'answer' => 'D',
                'explanation' => 'Personal selling involves direct, two-way communication.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Public relations and publicity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sales promotion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Exhibitions, trade fairs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Personal selling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The term strategy implies:',
                'answer' => 'C',
                'explanation' => 'Strategy defines long-term direction and scope.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Anything that a firm does especially well compared to rival firms', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The individuals who are responsible for the success or failure of an organization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Direction and scope of an organization over the long term', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The art and science of formulating, implementing, and evaluating long-term plan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When you start to write your research report result, which comes first?',
                'answer' => 'D',
                'explanation' => 'The title page is the first physical page of a report.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Approval Sheet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Acknowledgements', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Declaration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Title Page', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A firm moves beyond domestic markets and enters into international trade due to:',
                'answer' => 'A',
                'explanation' => 'Firms internationalize when their domestic market becomes saturated, prompting them to seek new markets abroad.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The saturation of domestic market potential', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Presence of required resources in home country', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The discouraging government policy on import-export', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The absence of foreign markets potential', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'An inexpensive pair of shoes may have a high quality if they are made according to specifications, and they may have low quality if they do not meet specifications. This is an example of which dimension of Quality?',
                'answer' => 'B',
                'explanation' => 'Conformance quality refers to meeting specifications.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Quality of design', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Quality of conformance', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Reliability and maintainability', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Field Service', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All the items or individuals about which you want to reach conclusion is:',
                'answer' => 'B',
                'explanation' => 'Population is the entire group of interest.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sample', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Population', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sample size', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sample frame', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the arithmetic mean of the data? Based on the following data set (4, 6, 8, 9, 14, 18, 18, 24)',
                'answer' => 'B',
                'explanation' => 'Sum = 101, n = 8, mean = 12.625. Closest option is 12.12.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18.00', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '12.12', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '21.21', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '11.50', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is TRUE?',
                'answer' => 'A',
                'explanation' => 'Span of control = number of subordinates reporting to one manager.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Span of control implies number of individuals managed by a single manager', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Departmentalization implies to whom do individuals and groups report', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Narrow span control makes the organization horizontal structure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wide span of control leads vertical organization structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Promotional pricing tactics, contests, sweepstakes and games, premium and specialties were categorized under which promotional mix element?',
                'answer' => 'C',
                'explanation' => 'These are sales promotion tools.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Advertising', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Public relation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sales promotion', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Direct marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In contrast to domestic market, an international market is characterized by:',
                'answer' => 'D',
                'explanation' => 'International markets are diverse in culture, currency, and language.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Single currency transaction process', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Minimum government interference', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Much more homogeneous marketing practice', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cultural, currency, and languages heterogeneity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT TRUE about hypothesis testing?',
                'answer' => 'D',
                'explanation' => 'Type II error is failing to reject a false null hypothesis, not "accepting" it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Null hypothesis to be tested for possible rejection under the assumption that it is true', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Alternative hypothesis is the complementary to the null hypothesis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Type I error is the error committed in accepting the null hypothesis when it is false', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Type II error is the error committed in accepting the null hypothesis when it is false', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_____ risk is one of political risk associated with international marketing in which a host government might take actions to restrict an investor\'s possession and control of a subsidiary in that host country.',
                'answer' => 'A',
                'explanation' => 'Ownership risk involves government actions restricting ownership/control.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ownership', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Instability', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Operation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about Accounting Rate of Return (ARR)?',
                'answer' => 'D',
                'explanation' => 'ARR ignores the time value of money.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It considers benefits over the entire life of the project', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is simple to calculate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is based upon accounting profit, not cash flow', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It takes into account the time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of controls allow managers to anticipate problems before they arise?',
                'answer' => 'D',
                'explanation' => 'Feedforward controls prevent problems before they occur.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Concurrent controls', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Output controls', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Feedback controls', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Feed forward controls', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Who is regarded as the father of scientific management?',
                'answer' => 'A',
                'explanation' => 'Frederick Winslow Taylor is the father of scientific management.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'F.W. Taylor', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Henri Fayol', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Max Weber', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Elton Mayo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dollar received today is worth more than a dollar to be received in the future. This is due to:',
                'answer' => 'D',
                'explanation' => 'TVM explains why present money is worth more than future money.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The agency problem', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Risk-return trade-off', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Incremental cash flows', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'From business plan components, which one of the following is the first impression about the business proposal?',
                'answer' => 'C',
                'explanation' => 'The executive summary is the first impression of a business plan.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cover Sheet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The Business', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Executive Summary', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The Product or Services', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ is one of widely used methods for evaluating investment proposals and this method the focus is on the recovery of original investment at the earliest possible time.',
                'answer' => 'A',
                'explanation' => 'Payback period focuses on early recovery of investment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pay-back period', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Net present value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Profitability index', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal rate of return', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'By using Systematic Sampling method, the population size N = 1000 and the desired sample size is 200 (n = 200), then the sample interval will be?',
                'answer' => 'C',
                'explanation' => 'Interval = N/n = 1000/200 = 5.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '20', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '5', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '15', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Defining a product\'s quality in terms of its fitness for intended use, or how well the product performs its intended functions is:',
                'answer' => 'A',
                'explanation' => 'User-based quality focuses on fitness for intended use.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A user based view', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A value based view', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A product based view', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A manufacturer based view', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a false statement about entrepreneur and manager?',
                'answer' => 'B',
                'explanation' => 'This is false; entrepreneurs are typically innovative, managers administrative.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Both have to operate under resource constraints', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'While entrepreneurs are administrative, managers are innovative', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Both are decision makers but the decisions are different as their tasks vary', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managers are an employee for somebody but, entrepreneurs are an employer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following represents an estimate of the "percentage of work completed?"',
                'answer' => 'A',
                'explanation' => 'Earned value measures work completed as a percentage of the project.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Earned value', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Original Estimate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Planned Value', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Actual Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Team Leader can be categorized in which Level of Management?',
                'answer' => 'C',
                'explanation' => 'Team leaders are first-line managers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Top Level Management', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Middle Level Management', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'First-Line Management', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'High level management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From Ansoff\'s Matrix, a given company plans to shift to new customer segments by developing new product. This can be categorized under which type of marketing strategy?',
                'answer' => 'B',
                'explanation' => 'New products for new markets = diversification.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Market development', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Diversification', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Market penetration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Product development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which kind of tests will be used for metric data for one or two samples?',
                'answer' => 'C',
                'explanation' => 't-tests and z-tests are used for metric data.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chi-square', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Kolmogorov-Smirnov (K-S)', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 't-tests and z-tests', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'RUNS tests', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle suggests that an employee should have one boss to whom he/she is directly responsible?',
                'answer' => 'B',
                'explanation' => 'Unity of command means one boss per employee.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The Scalar principle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Unity of Command', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Span of management', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Division of work principle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which buying behaviour revealed when consumers are highly involved with an expensive, infrequent, or risky purchase, but see little difference among brands?',
                'answer' => 'D',
                'explanation' => 'High involvement + few brand differences = dissonance-reducing behavior.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Habitual', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Complex', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Variety-seeking', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dissonance-reducing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which buying behaviour revealed when consumers are highly involved with an expensive, infrequent, or risky purchase, but see little difference among brands?',
                'answer' => 'B',
                'explanation' => 'Note: This appears to be an error in the document; correct answer is dissonance-reducing. High involvement + few brand differences = dissonance-reducing behavior.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Habitual', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Complex', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Variety-seeking', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dissonance-reducing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that you deposit Br. 200 in a savings account paying 8 percent simple interest and keep it there for 20 years. Calculate the future value (terminal value) of your money?',
                'answer' => 'B',
                'explanation' => 'FV = 200 + (200 × 0.08 × 20) = 200 + 320 = 520.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '320', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '520', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '220', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '180', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Strategic Controlling process, which step comes first?',
                'answer' => 'C',
                'explanation' => 'Standards must be set before measuring performance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compare actual performance to established targets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Create the measuring and monitoring systems', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Establish the standards and targets', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Initiate corrective action', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that population (N) = 270 and sample size (n) = 30, then from a list of all population values you will choose every _____ value for a systematic sample.',
                'answer' => 'B',
                'explanation' => 'Interval = N/n = 270/30 = 9.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10th', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '9th', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '11th', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8th', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that population (N) = 270 and sample size (n) = 30, then from a list of all population values you will choose every _____ value for a systematic sample.',
                'answer' => 'B',
                'explanation' => 'Interval = N/n = 270/30 = 9.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10th', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '9th', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '11th', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8th', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is FALSE?',
                'answer' => 'C',
                'explanation' => 'Implementation is essential; formulation alone is insufficient.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategy implementation means putting chosen strategy into action', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Formulation focuses on effectiveness, implementation focuses on efficiency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Formulating a sound strategy is sufficient without effective implementation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Formulation is an intellectual process, implementation is an operational process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ABC Company is now contemplating adding a new line of product, which requires leasing a new machine for a monthly payment of fixed cost Br. 8000. Variable costs would be Br. 0.3 per unit, and the product would be sold for Br. 0.8 each. What should be the monthly production capacity of a machine for achieving a breakeven point?',
                'answer' => 'C',
                'explanation' => 'BEP = 8000 / (0.8 - 0.3) = 8000 / 0.5 = 16000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '12000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '13333', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '16000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '14000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Kebede, a human resource development and administration directorate officer in XYZ organization, prepared a statement which explains the minimum acceptable qualification that the incumbent must possess. The statement Kebede prepared will be recorded on:',
                'answer' => 'A',
                'explanation' => 'Job specification lists minimum qualifications.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Job specification', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Job description', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which conflict handling technique focuses on exchanging members of conflicting parties so that each can gain an appreciation of the other\'s point of view, focusing on superordinate goals such as company survival?',
                'answer' => 'B',
                'explanation' => 'Diffusion involves exchanging members to reduce conflict.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Avoidance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Diffusion', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compromising', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Confrontation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are qualities of a good entrepreneur EXCEPT:',
                'answer' => 'D',
                'explanation' => 'Entrepreneurs are risk-takers, not fear-driven.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Opportunity-seeking', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Information-seeking', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Working for long time', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fear for risk and failure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_____ is one of performance appraisal related problems in which the appraiser may perceive one factor as having significant importance to give overall good or bad rating to an employee.',
                'answer' => 'C',
                'explanation' => 'Halo effect occurs when one trait influences overall rating.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Leniency error', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strictness error', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Halo effect error', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Recent behaviour bias', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The knowledge of Organizational Behaviour will help 21st century managers to address all of the following issues but, not:',
                'answer' => 'C',
                'explanation' => 'OB focuses on people, not financial crises.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Empowering people', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Improving productivity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managing financial crises', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Managing work force diversity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following are NOT characteristics of effective leader?',
                'answer' => 'B',
                'explanation' => 'Effective leaders have strong self-esteem.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sincerity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Weak self-esteem', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Willingness to share responsibility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Long-term focus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '"I usually love all the movies he hates, so I want to make sure it\'s worth seeing!" This type of communication is an example of:',
                'answer' => 'B',
                'explanation' => 'Processed data that informs a decision is information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Data', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Information', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Knowledge', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Input capturing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ approach is one of the modern management theories and which seeks managers must find different ways to fit different situations.',
                'answer' => 'A',
                'explanation' => 'Contingency approach says "it depends" on the situation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contingency', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Quantitative', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'System', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Synergy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a true statement regarding manufacturing and service operation?',
                'answer' => 'A',
                'explanation' => 'Services are heterogeneous; manufacturing outputs are tangible and storable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In case of service operation, uniformity of output is low', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'An output of a manufacturing operation is intangible', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In case of service operation, we can inventory an output', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'In case of manufacturing operation, level of customer contact is low', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select one alternative solution when the internal supply of workers exceeds the firm\'s demand?',
                'answer' => 'D',
                'explanation' => 'Early retirement reduces surplus workforce.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Attempt to reduce turnover', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hire temporary employees', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Offer incentives for postponing retirement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Offer incentives for early retirement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'All are disadvantages associated with joint-venture establishments EXCEPT:',
                'answer' => 'A',
                'explanation' => 'This is an advantage, not a disadvantage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shared costs/risks of development of product', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Demanding high capital to establish the venture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Political risks in the country where the joint venture is based', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Possibility of conflict among partners due to legal system difference', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about the Northwest-Corner Method?',
                'answer' => 'C',
                'explanation' => 'NW Corner ignores costs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is a systematic approach for developing an initial feasible solution', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is simple to use and easy to understand', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It takes transportation costs into account', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It begins with the upper left-hand cell, and allocates as many units as possible to that cell', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the given linear programming case, the decision variables are:',
                'answer' => 'A',
                'explanation' => 'Decision variables are the quantities of X and Y to produce.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Product X and Y', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Machine A, B, and C', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Available machine hours', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Required machine hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Ayele, a finance officer in BMW Company, identified himself with his organization and its goals, and wishes to maintain membership in the organization. This is a best example for:',
                'answer' => 'B',
                'explanation' => 'Organizational commitment = identification with and desire to remain in the organization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Job satisfaction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Organizational commitment', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Organizational citizenship', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Employee engagement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ change is pertaining to the administrative domain in an organization.',
                'answer' => 'C',
                'explanation' => 'Structural change relates to administrative systems and structure.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cultural', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Structural', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Technological', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is governmental action that distorts the free flow of trade in goods, services, or ideas for decidedly adversarial and political, rather than economic, purposes?',
                'answer' => 'D',
                'explanation' => 'Embargoes/sanctions are politically motivated trade restrictions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Expropriation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Export Controls', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Import Controls', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Embargoes and Sanctions', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Independent variables that are NOT related to the purpose of the study categorized into which type of variable?',
                'answer' => 'A',
                'explanation' => 'Extraneous variables are unrelated to the study\'s purpose.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Extraneous variable', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Independent variable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dependent variable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mediating variable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Gartner et al (1999), once the opportunity has been evaluated, the next step is to ask pertinent questions about the people who would run the company. This is categorized under which type of opportunity identification and evaluation stage?',
                'answer' => 'A',
                'explanation' => 'This stage assesses the team that will run the venture.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assessment of the Entrepreneurial team', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Scanning the environment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Identifying the opportunity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Developing the opportunity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Strategic Controlling process, which step comes first?',
                'answer' => 'C',
                'explanation' => 'Standards must be set before measuring performance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compare actual performance to established targets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Create the measuring and monitoring systems', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Establish the standards and targets', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Initiate corrective action', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are the advantages associated with filling vacant position through an internal recruitment approach EXCEPT:',
                'answer' => 'B',
                'explanation' => 'New insights come from external recruitment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The company has better knowledge of the job candidates', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It brought new insights and perspectives to the organization', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The job candidates have better knowledge of the organization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It will create promotion opportunities to the existing employees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step comes first when we apply Vogel\'s Approximation Method (VAM)?',
                'answer' => 'C',
                'explanation' => 'The matrix must be constructed first.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compute a penalty for each row and column in the transportation table', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identify the row and column with the largest penalty', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Construct the cost, requirement, and availability matrix', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Delete the row (column) in which capacity (demand) is exhausted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are among elements of external environment change drivers EXCEPT:',
                'answer' => 'B',
                'explanation' => 'Process factors are internal, not external.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Political factors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Process factors', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Economic factors', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Technological factors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'There is no significant difference between students who learn in private school and those who learn in public school in their academic achievement. This can be an example for:',
                'answer' => 'A',
                'explanation' => 'A null hypothesis states no significant difference.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Null form hypothesis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Positive form hypothesis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Negative form hypothesis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Question form hypothesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the staffing functions, which one deals with the process of reaching out, motivating and attempting to attract potential candidates who are capable of and interested in filling available vacant positions of an organization?',
                'answer' => 'A',
                'explanation' => 'Recruitment attracts candidates.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recruitment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Selection', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Induction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following management skills is used for the mental ability to analyze and diagnose complex situations?',
                'answer' => 'A',
                'explanation' => 'Conceptual skills involve analyzing complex situations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conceptual skill', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Human skill', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Technical skill', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Negotiating skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are alternative and advisable options to protect our data and database from hackers EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Outdated antivirus is not advisable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Installing outdated antivirus software', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Disabling guest accounts and null accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No overfriendly log-in procedures for remote users', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Installing user authentication and encryption on firewall', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Maslow\'s Hierarchy, needs for maximizing one\'s skill, abilities, and other potentials are classified into:',
                'answer' => 'B',
                'explanation' => 'Self-actualization is the highest level.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Physiological needs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Self-actualization needs', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Esteem needs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Safety needs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the given linear programming case, the objective function will be:',
                'answer' => 'C',
                'explanation' => 'The objective is to maximize profit: 5x + 7y.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3x + 8y ≤ 240', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10x + 7y ≤ 350', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Maximize Z = 5x + 7y', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Minimize C = 7y - 5x', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is FALSE about modern human resource management approach?',
                'answer' => 'C',
                'explanation' => 'Modern HRM is proactive and strategic, not reactive/administrative.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is emphasized on satisfying individuals and group needs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It gives high emphasis for training and development practice', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is reactive and emphasized greatly on administrative aspects', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is focused on integrating employee need with organizational objective', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following performance appraisal methods allows each individual to understand how he/she is effective as an employee, co-worker, or staff member is viewed by others?',
                'answer' => 'B',
                'explanation' => 'Multi-rater (360-degree) feedback provides views from others.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Critical Incident Method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Multi-Rater Assessment', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Graphic Rating Scale', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Essay Method', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Alemayehu, a young entrepreneur, made an assessment on his current strength and weakness as well as the opportunities and possible obstacles in the business environment. Alemayehu\'s assessment result will answer a question:',
                'answer' => 'A',
                'explanation' => 'SWOT analysis answers "Where are we now?"',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Where we are now?', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'How do we get there?', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Where do we intend to go?', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'How we will compete in the market?', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following marketing mix element brings revenue for the company?',
                'answer' => 'D',
                'explanation' => 'Price is the only marketing mix element that generates revenue.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Product', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Promotion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Price', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'To say it is a good research problem, the problem should NOT be:',
                'answer' => 'B',
                'explanation' => 'A good research problem should be significant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Novel', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Insignificant', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Researchable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Feasible for researcher', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following international marketing entry strategies which focus on exporting process technology to other countries?',
                'answer' => 'C',
                'explanation' => 'Licensing involves transferring process technology.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Exporting', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Turnkey', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Licensing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Management contracts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In international trade, to minimize the buyer risk of advance payment and the seller risk related with shipment of goods before he receives full payment from the buyer; the buyer, seller, and banks arrange the international payment transfer system known as:',
                'answer' => 'B',
                'explanation' => 'Letter of credit minimizes risks for both parties.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Open account', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Letter of credit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Bill of lading', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Draft', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ control is emphasized on monitoring ongoing employee activity to ensure consistency with quality standards in strategic management process.',
                'answer' => 'C',
                'explanation' => 'Concurrent control monitors ongoing activities.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Output', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Feedback', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Concurrent', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Feed-forward', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In marketing, companies must measure not only how many people want their product but, more importantly, how many would actually be willing and able to buy it. This is categorized under which core concept of marketing?',
                'answer' => 'C',
                'explanation' => 'Demands = wants backed by buying power.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Need', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Wants', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Demands', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Motive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of leadership model in which people will freely respond only to individuals who are chosen as leaders?',
                'answer' => 'A',
                'explanation' => 'Transformational leaders inspire voluntary followership.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transformational leadership model', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transactional leadership model', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Servant leadership model', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Autocratic leadership model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ production system are characterized by manufacturing one or few quantity of products designed and produced as per the specification of customers within prefixed time and cost.',
                'answer' => 'D',
                'explanation' => 'Job-shop production is custom, low-volume.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Batch', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Mass', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Continuous', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Job-shop', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'W/ro Abeba is a finance officer in ABC public sector organization and making routine decisions regarding finance utilization based on the budget plan of the organization. This is an example for:',
                'answer' => 'B',
                'explanation' => 'Routine, rule-based decisions are programmed.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategic decision', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Programmed decision', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Non-programmed decision', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Top level management decision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to BAUM\'s (World Bank) project life cycle, the first phase is:',
                'answer' => 'B',
                'explanation' => 'Project identification is the first phase.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Preparation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identification', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Implementation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Appraisal and selection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of research is mainly concerned with generalizations and the formulation of a theory?',
                'answer' => 'B',
                'explanation' => 'Fundamental (basic) research develops theories.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Applied research', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fundamental', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Descriptive research', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Survey research', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are basic objectives of an effective facility layout design EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Good layout reduces delays, not increases them.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Rising production delay', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Efficient utilization of labor', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Shortening production cycle', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reducing material handling cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In data measurement scale classification, the weight and age of the respondents categorized under which scale of data measurement?',
                'answer' => 'A',
                'explanation' => 'Weight and age have a true zero and equal intervals.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ratio scale', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Interval Level', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ordinal scale', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nominal scale', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A resource-based project like a cement plant or a steel mill should be located close to the source of the basic material. In this case the project location decision is based on:',
                'answer' => 'C',
                'explanation' => 'Resource-based projects are located near raw materials.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Proximity to markets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Governmental policies', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Proximity to raw materials', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Availability of infrastructure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are alternative and advisable options to protect our data and database from hackers EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Outdated antivirus is not advisable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Installing outdated antivirus software', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Disabling guest accounts and null accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No overfriendly log-in procedures for remote users', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Installing user authentication and encryption on firewall', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are disadvantages associated with joint-venture establishments EXCEPT:',
                'answer' => 'A',
                'explanation' => 'This is an advantage, not a disadvantage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shared costs/risks of development of product', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Demanding high capital to establish the venture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Political risks in the country where the joint venture is based', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Possibility of conflict among partners due to legal system difference', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Promotional pricing tactics, contests, sweepstakes and games, premium and specialties were categorized under which promotional mix element?',
                'answer' => 'C',
                'explanation' => 'These are sales promotion tools.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Advertising', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Public relation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sales promotion', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Direct marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step comes first when we apply Vogel\'s Approximation Method (VAM)?',
                'answer' => 'C',
                'explanation' => 'The matrix must be constructed first.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compute a penalty for each row and column in the transportation table', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identify the row and column with the largest penalty', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Construct the cost, requirement, and availability matrix', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Delete the row (column) in which capacity (demand) is exhausted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT considered as a characteristic for functional conflict?',
                'answer' => 'C',
                'explanation' => 'These are symptoms of dysfunctional conflict.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conflict that stimulates innovation, creativity, and growth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Due to conflict, individual and group performance enhanced', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Due to conflict, job stress, burnout, and dissatisfaction increased', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'As a result of conflict, organizational decision making improved', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a true statement regarding manufacturing and service operation?',
                'answer' => 'A',
                'explanation' => 'Services are heterogeneous; manufacturing outputs are tangible and storable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In case of service operation, uniformity of output is low', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'An output of a manufacturing operation is intangible', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In case of service operation, we can inventory an output', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'In case of manufacturing operation, level of customer contact is low', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about the Northwest-Corner Method?',
                'answer' => 'C',
                'explanation' => 'NW Corner ignores costs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is a systematic approach for developing an initial feasible solution', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is simple to use and easy to understand', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It takes transportation costs into account', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It begins with the upper left-hand cell, and allocates as many units as possible to that cell', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT a component of operations support systems?',
                'answer' => 'C',
                'explanation' => 'EIS is a management support system, not operations support.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Process controlling system', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Transaction processing system', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Executive information system', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Office automation system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT a component of operations support systems?',
                'answer' => 'C',
                'explanation' => 'EIS is a management support system, not operations support.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Process controlling system', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Transaction processing system', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Executive information system', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Office automation system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle suggests that an employee should have one boss to whom he/she is directly responsible?',
                'answer' => 'B',
                'explanation' => 'Unity of command means one boss per employee.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The Scalar principle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Unity of Command', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Span of management', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Division of work principle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about Accounting Rate of Return (ARR)?',
                'answer' => 'D',
                'explanation' => 'ARR ignores the time value of money.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It considers benefits over the entire life of the project', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is simple to calculate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is based upon accounting profit, not cash flow', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It takes into account the time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '"I usually love all the movies he hates, so I want to make sure it\'s worth seeing!" This type of communication is an example of:',
                'answer' => 'B',
                'explanation' => 'Processed data that informs a decision is information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Data', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Information', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Knowledge', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Input capturing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hotel guest is buying "rest & sleep" is an example of:',
                'answer' => 'D',
                'explanation' => 'Core product is the fundamental benefit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Actual product', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Augmented product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Additional product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Core product', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a false statement about entrepreneur and manager?',
                'answer' => 'B',
                'explanation' => 'This is false; entrepreneurs are typically innovative, managers administrative.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Both have to operate under resource constraints', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'While entrepreneurs are administrative, managers are innovative', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Both are decision makers but the decisions are different as their tasks vary', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managers are an employee for somebody but, entrepreneurs are an employer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select one alternative solution when the internal supply of workers exceeds the firm\'s demand?',
                'answer' => 'D',
                'explanation' => 'Early retirement reduces surplus workforce.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Attempt to reduce turnover', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hire temporary employees', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Offer incentives for postponing retirement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Offer incentives for early retirement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'All are true statements regarding consumer goods EXCEPT:',
                'answer' => 'D',
                'explanation' => 'Consumer goods are typically inexpensive.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are non-durable and consumable goods', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Consumers exert minimum shopping effort', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They are available in a number of convenient locations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are expensive and demands strong advertising', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the most basic concepts underlying marketing management which implies desire of potential customers shaped by value and culture of a person?',
                'answer' => 'A',
                'explanation' => 'Wants are shaped by culture and personality.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Want', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Need', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Demand', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Motive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is FALSE?',
                'answer' => 'C',
                'explanation' => 'Implementation is essential; formulation alone is insufficient.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategy implementation means putting chosen strategy into action', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Formulation focuses on effectiveness, implementation focuses on efficiency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Formulating a sound strategy is sufficient without effective implementation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Formulation is an intellectual process, implementation is an operational process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is FALSE?',
                'answer' => 'A',
                'explanation' => 'The probability of Type II error is β, which is TRUE. The question asks for FALSE.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The probability of making Type II error is known as β', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Type I error occurs when the null hypothesis is rejected when it is true', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Type II error occurs when we fail to reject the null hypothesis that is not true', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rejection of the null hypothesis implies an acceptance of alternative hypothesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about culture and diversity?',
                'answer' => 'A',
                'explanation' => 'Understanding manners/customs is mandatory.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Understanding manners and customs were not mandatory for given work environment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Each organization has its own written or unwritten code of conduct', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Certain work groups do have its own subculture which is shared by all the members', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Work groups have to conform to the standards imposed in the organizations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As processes of searching new thing, which one of the following is incorrect about research?',
                'answer' => 'C',
                'explanation' => 'Research should be objective, not subjective.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Scientific', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Objective', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Subjective', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Systematic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is FALSE about modern human resource management approach?',
                'answer' => 'C',
                'explanation' => 'Modern HRM is proactive and strategic, not reactive/administrative.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is emphasized on satisfying individuals and group needs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It gives high emphasis for training and development practice', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is reactive and emphasized greatly on administrative aspects', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is focused on integrating employee need with organizational objective', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are the advantages associated with filling vacant position through an internal recruitment approach EXCEPT:',
                'answer' => 'B',
                'explanation' => 'New insights come from external recruitment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The company has better knowledge of the job candidates', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It brought new insights and perspectives to the organization', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The job candidates have better knowledge of the organization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It will create promotion opportunities to the existing employees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are the advantages associated with filling vacant position through an internal recruitment approach EXCEPT:',
                'answer' => 'B',
                'explanation' => 'New insights come from external recruitment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The company has better knowledge of the job candidates', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It brought new insights and perspectives to the organization', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The job candidates have better knowledge of the organization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It will create promotion opportunities to the existing employees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Defining a product\'s quality in terms of its fitness for intended use, or how well the product performs its intended functions is:',
                'answer' => 'A',
                'explanation' => 'User-based quality focuses on fitness for intended use.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A user based view', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A value based view', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A product based view', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A manufacturer based view', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In contrast to domestic market, an international market is characterized by:',
                'answer' => 'D',
                'explanation' => 'International markets are diverse in culture, currency, and language.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Single currency transaction process', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Minimum government interference', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Much more homogeneous marketing practice', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cultural, currency, and languages heterogeneity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following management skills is used for the mental ability to analyze and diagnose complex situations?',
                'answer' => 'A',
                'explanation' => 'Conceptual skills involve analyzing complex situations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conceptual skill', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Human skill', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Technical skill', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Negotiating skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From firm\'s strategy, which one of the following focus on adaptability in product design and output, utilizing general-purpose machinery and multi-skilled workers?',
                'answer' => 'B',
                'explanation' => 'Flexibility involves adaptability and multi-skilled workers.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Delivery', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Flexibility', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Quality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is TRUE?',
                'answer' => 'A',
                'explanation' => 'Span of control = number of subordinates reporting to one manager.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Span of control implies number of individuals managed by a single manager', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Departmentalization implies to whom do individuals and groups report', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Narrow span control makes the organization horizontal structure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wide span of control leads vertical organization structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of leadership model in which people will freely respond only to individuals who are chosen as leaders?',
                'answer' => 'A',
                'explanation' => 'Transformational leaders inspire voluntary followership.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transformational leadership model', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transactional leadership model', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Servant leadership model', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Autocratic leadership model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the types of employee separations, which focus on temporary removal of an employee from the payroll of the organization due to circumstances beyond the control of the employer?',
                'answer' => 'B',
                'explanation' => 'Layoff is temporary removal due to employer circumstances.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Resignation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Layoff', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Suspension', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Retrenchment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A firm moves beyond domestic markets and enters into international trade due to:',
                'answer' => 'A',
                'explanation' => 'Firms internationalize when their domestic market becomes saturated, prompting them to seek new markets abroad.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The saturation of domestic market potential', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Presence of required resources in home country', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The discouraging government policy on import-export', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The absence of foreign markets potential', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The organization breaks out of its existing ways and moves towards a totally different system and structure categorized in which type of change?',
                'answer' => 'B',
                'explanation' => 'Revolutionary change involves a radical, fundamental shift away from existing systems and structures.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Evolutionary change', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Revolutionary Change', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Planned change', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Incremental Change', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of financial ratio that measures a firm\'s ability to meet its long-term obligations is?',
                'answer' => 'C',
                'explanation' => 'Leverage (solvency) ratios assess a firm\'s ability to meet long-term debt obligations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Liquidity ratios', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Profitability ratios', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Leverage ratios', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Asset management ratios', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an element of fringe benefits that include social security and medical care, unemployment compensation, workmen\'s compensation, provident fund, and gratuity?',
                'answer' => 'D',
                'explanation' => 'These are legally mandated benefits required by law.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contractual benefits', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Basic salary', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Voluntary fringe benefits', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Statutory benefits', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Licensing, franchising, strategic alliances, and turnkey projects are a best example for:',
                'answer' => 'B',
                'explanation' => 'These are contractual arrangements for international market entry.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Participate in international businesses through an intermediary', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Contract based method of entering international market', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Non Contract based method of entering international market', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Export method of entering international market', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is WRONG about project and process?',
                'answer' => 'B',
                'explanation' => 'This statement is generally false; project teams are often more heterogeneous (cross-functional), while processes tend to be more homogeneous.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'High uncertainty in project whereas in the case of process greater certainty of the result.', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'People are homogenous in project where in process more heterogeneous.', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Time in project is limited whereas in process ongoing.', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Project will be outside of line organization whereas process will be part of the organization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The numeric value representing the chance, likelihood, or possibility that a particular event will occur is a/an:',
                'answer' => 'A',
                'explanation' => 'Probability quantifies the likelihood of an event.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Probability', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Event', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sample', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Experiment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The operation process in a bottled water manufacturing company can be classified under:',
                'answer' => 'D',
                'explanation' => 'Bottled water is produced in a continuous/line flow and made to stock.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Intermittent and make to order', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Intermittent flow & make to stock', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Line flow and make to order', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Line flow and make to stock', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of market segmentation is a more narrowly defined group, usually identified by dividing a segment into sub-segments or by defining a group with a distinctive set of traits who may seek a special combination of benefits?',
                'answer' => 'C',
                'explanation' => 'Niche marketing targets a narrowly defined subgroup with distinct needs.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Individual marketing', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Micro marketing', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Niche Marketing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Local marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT among common methods of descriptive analysis?',
                'answer' => 'C',
                'explanation' => 'Correlation is inferential, not descriptive.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Measures of asymmetry', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Measures of dispersion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Measure of correlation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Measures of central tendency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'By using PERT/CPM, managers are able to do all but, not:',
                'answer' => 'B',
                'explanation' => 'PERT/CPM focuses on time, not cost estimation.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Estimate how long any activity can be delayed', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Estimate a total cost of a project', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Graphically display of project activities', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Estimate how long the project will take', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Whenever you start the planning process for a given organization, which activity must be done first?',
                'answer' => 'B',
                'explanation' => 'Objectives set the direction for all subsequent planning.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Determining alternative courses of action', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Establishing objectives', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Evaluating alternative courses of action', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Developing premises', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among pictographic data presentation techniques, which graph displays the data by using vertical bars of various heights to represent frequencies?',
                'answer' => 'D',
                'explanation' => 'Histograms use vertical bars to show frequency distribution.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pie charts', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Ogive', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Frequency polygon', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Histogram', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The creation of a perceived discrepancy between the existing and ideal state of an organization that generates a desire for change is?',
                'answer' => 'A',
                'explanation' => 'Unfreezing is the first stage of Lewin\'s change model, creating awareness of the need for change.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Unfreezing', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transferring', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Moving', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Refreezing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is the most sensitive element of a culture?',
                'answer' => 'A',
                'explanation' => 'Religion deeply influences values, beliefs, and behaviors.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Religion', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Work and Leisure', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Education', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Material elements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Annual plan of production, sales, revenue, and profit are an example of:',
                'answer' => 'D',
                'explanation' => 'Annual plans are typically short-range (one year or less).',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategic plan', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Long range plans', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Intermediate range plans', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Short range plans', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Getu deposited Br. 1,800 in his savings account in September 2010. His account earns 6 percent interest compounded annually. How much will he have in his account in September 2017?',
                'answer' => 'C',
                'explanation' => 'FV = 1800 × (1.06)^7 ≈ 2,706.53.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '2,455.75', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '2,505.50', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '2,706.53', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '2,600.45', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements correctly describes the difference between leadership and management?',
                'answer' => 'A',
                'explanation' => 'Management focuses on efficiency; leadership focuses on effectiveness.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Managers do things on the right way but, leaders do the right things', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'While managers have followers, leaders have subordinates', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managers are focused on people but, leaders are emphasized on system', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managers empower followers but, leaders control subordinates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step will come first during decision making process?',
                'answer' => 'A',
                'explanation' => 'Problem identification is the first step in decision-making.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Identify and define the problem', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Choose an alternative', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Determine the criteria for evaluating the alternatives', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Determine the set of alternative solutions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following alternatives, which one will address the question "How far is the project achieving objectives?"',
                'answer' => 'A',
                'explanation' => 'Effectiveness measures the degree to which objectives are achieved.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Effectiveness', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Efficiency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Relevance', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Impact', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following conditions does NOT cause High Rivalry among Competing Firms?',
                'answer' => 'A',
                'explanation' => 'High entry barriers reduce rivalry by limiting new competitors.',
                'bloom_level' => 'analyze',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'When barriers to entering the market are high', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'When consumers can switch brands easily', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'When barriers to leaving the market are high', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'When fixed costs are high among firms competing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ is a process in which conditions of employment are determined by agreement between representatives of the union, on the one hand, and those of the employer, on the other.',
                'answer' => 'A',
                'explanation' => 'Collective bargaining is the negotiation process between union and employer.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Collective bargaining', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Trade unionism', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Employee discipline', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Grievance handling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In negotiation process, bargaining power of the supplier becomes powerful when:',
                'answer' => 'D',
                'explanation' => 'Concentration of suppliers increases their bargaining power.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A buyer purchases a large proportion of the seller\'s product', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Alternative suppliers are plentiful in the market', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Products are undifferentiated', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Supplier industry dominated by few firms', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is false regarding Abraham Maslow\'s hierarchy of need theory about motivation?',
                'answer' => 'D',
                'explanation' => 'Unsatisfied needs can re-emerge as priorities.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A satisfied need is not a motivator for the next time', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Lower level needs must be satisfied before feeling the need at the next level', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'The hierarchy goes from the most basic needs to the most complex', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'The unsatisfied need will never become a priority once again', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A product that is packed in special size, color and shaped container for keeping its difference from the products of competitors. This implies the packaging function of:',
                'answer' => 'D',
                'explanation' => 'Distinctive packaging promotes the product and differentiates it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Product identification', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Handling convenience', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Product protection', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Product promotion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the following product promotion strategies emphasize on two-way, personal communication between a company representative and a potential customer.',
                'answer' => 'D',
                'explanation' => 'Personal selling involves direct, two-way communication.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Public relations and publicity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Sales promotion', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Exhibitions, trade fairs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Personal selling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The term strategy implies:',
                'answer' => 'C',
                'explanation' => 'Strategy defines long-term direction and scope.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Anything that a firm does especially well compared to rival firms', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The individuals who are responsible for the success or failure of an organization', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Direction and scope of an organization over the long term', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The art and science of formulating, implementing, and evaluating long-term plan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When you start to write your research report result, which comes first?',
                'answer' => 'D',
                'explanation' => 'The title page is the first physical page of a report.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Approval Sheet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Acknowledgements', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Declaration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Title Page', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An inexpensive pair of shoes may have a high quality if they are made according to specifications, and they may have low quality if they do not meet specifications. This is an example of which dimension of Quality?',
                'answer' => 'B',
                'explanation' => 'Conformance quality refers to meeting specifications.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Quality of design', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Quality of conformance', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Reliability and maintainability', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Field Service', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All the items or individuals about which you want to reach conclusion is:',
                'answer' => 'B',
                'explanation' => 'Population is the entire group of interest.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sample', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Population', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Sample size', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Sample frame', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the arithmetic mean of the data? Based on the following data set (4, 6, 8, 9, 14, 18, 18, 24)',
                'answer' => 'B',
                'explanation' => 'Sum = 101, n = 8, mean = 12.625. Closest option is 12.12.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '18.00', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '12.12', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '21.21', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '11.50', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is TRUE?',
                'answer' => 'A',
                'explanation' => 'Span of control = number of subordinates reporting to one manager.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Span of control implies number of individuals managed by a single manager', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Departmentalization implies to whom do individuals and groups report', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Narrow span control makes the organization horizontal structure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Wide span of control leads vertical organization structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Promotional pricing tactics, contests, sweepstakes and games, premium and specialties were categorized under which promotional mix element?',
                'answer' => 'C',
                'explanation' => 'These are sales promotion tools.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Advertising', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Public relation', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Sales promotion', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Direct marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In contrast to domestic market, an international market is characterized by:',
                'answer' => 'D',
                'explanation' => 'International markets are diverse in culture, currency, and language.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Single currency transaction process', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Minimum government interference', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Much more homogeneous marketing practice', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cultural, currency, and languages heterogeneity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT TRUE about hypothesis testing?',
                'answer' => 'D',
                'explanation' => 'Type II error is failing to reject a false null hypothesis, not "accepting" it.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Null hypothesis to be tested for possible rejection under the assumption that it is true', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Alternative hypothesis is the complementary to the null hypothesis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Type I error is the error committed in accepting the null hypothesis when it is false', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Type II error is the error committed in accepting the null hypothesis when it is false', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_____ risk is one of political risk associated with international marketing in which a host government might take actions to restrict an investor\'s possession and control of a subsidiary in that host country.',
                'answer' => 'A',
                'explanation' => 'Ownership risk involves government actions restricting ownership/control.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ownership', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Instability', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Operation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about Accounting Rate of Return (ARR)?',
                'answer' => 'D',
                'explanation' => 'ARR ignores the time value of money.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It considers benefits over the entire life of the project', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is simple to calculate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is based upon accounting profit, not cash flow', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It takes into account the time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of controls allow managers to anticipate problems before they arise?',
                'answer' => 'D',
                'explanation' => 'Feedforward controls prevent problems before they occur.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Concurrent controls', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Output controls', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Feedback controls', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Feed forward controls', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Who is regarded as the father of scientific management?',
                'answer' => 'A',
                'explanation' => 'Frederick Winslow Taylor is the father of scientific management.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'F.W. Taylor', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Henri Fayol', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Max Weber', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Elton Mayo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dollar received today is worth more than a dollar to be received in the future. This is due to:',
                'answer' => 'D',
                'explanation' => 'TVM explains why present money is worth more than future money.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The agency problem', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Risk-return trade-off', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Incremental cash flows', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'From business plan components, which one of the following is the first impression about the business proposal?',
                'answer' => 'C',
                'explanation' => 'The executive summary is the first impression of a business plan.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cover Sheet', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'The Business', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Executive Summary', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'The Product or Services', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ is one of widely used methods for evaluating investment proposals and this method the focus is on the recovery of original investment at the earliest possible time.',
                'answer' => 'A',
                'explanation' => 'Payback period focuses on early recovery of investment.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Pay-back period', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Net present value', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Profitability index', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Internal rate of return', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'By using Systematic Sampling method, the population size N = 1000 and the desired sample size is 200 (n = 200), then the sample interval will be?',
                'answer' => 'C',
                'explanation' => 'Interval = N/n = 1000/200 = 5.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '20', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '5', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '15', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Defining a product\'s quality in terms of its fitness for intended use, or how well the product performs its intended functions is:',
                'answer' => 'A',
                'explanation' => 'User-based quality focuses on fitness for intended use.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'A user based view', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'A value based view', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'A product based view', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'A manufacturer based view', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a false statement about entrepreneur and manager?',
                'answer' => 'B',
                'explanation' => 'This is false; entrepreneurs are typically innovative, managers administrative.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Both have to operate under resource constraints', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'While entrepreneurs are administrative, managers are innovative', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Both are decision makers but the decisions are different as their tasks vary', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Managers are an employee for somebody but, entrepreneurs are an employer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following represents an estimate of the "percentage of work completed?"',
                'answer' => 'A',
                'explanation' => 'Earned value measures work completed as a percentage of the project.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Earned value', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Original Estimate', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Planned Value', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Actual Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Team Leader can be categorized in which Level of Management?',
                'answer' => 'C',
                'explanation' => 'Team leaders are first-line managers.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Top Level Management', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Middle Level Management', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'First-Line Management', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'High level management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From Ansoff\'s Matrix, a given company plans to shift to new customer segments by developing new product. This can be categorized under which type of marketing strategy?',
                'answer' => 'B',
                'explanation' => 'New products for new markets = diversification.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Market development', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Diversification', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Market penetration', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Product development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which kind of tests will be used for metric data for one or two samples?',
                'answer' => 'C',
                'explanation' => 't-tests and z-tests are used for metric data.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Chi-square', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Kolmogorov-Smirnov (K-S)', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 't-tests and z-tests', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'RUNS tests', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle suggests that an employee should have one boss to whom he/she is directly responsible?',
                'answer' => 'B',
                'explanation' => 'Unity of command means one boss per employee.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The Scalar principle', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Unity of Command', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Span of management', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Division of work principle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which buying behaviour revealed when consumers are highly involved with an expensive, infrequent, or risky purchase, but see little difference among brands?',
                'answer' => 'D',
                'explanation' => 'High involvement + few brand differences = dissonance-reducing behavior.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Habitual', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Complex', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Variety-seeking', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Dissonance-reducing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Assume that you deposit Br. 200 in a savings account paying 8 percent simple interest and keep it there for 20 years. Calculate the future value (terminal value) of your money?',
                'answer' => 'B',
                'explanation' => 'FV = 200 + (200 × 0.08 × 20) = 200 + 320 = 520.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '320', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '520', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '220', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '180', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Strategic Controlling process, which step comes first?',
                'answer' => 'C',
                'explanation' => 'Standards must be set before measuring performance.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compare actual performance to established targets', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Create the measuring and monitoring systems', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Establish the standards and targets', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Initiate corrective action', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that population (N) = 270 and sample size (n) = 30, then from a list of all population values you will choose every _____ value for a systematic sample.',
                'answer' => 'B',
                'explanation' => 'Interval = N/n = 270/30 = 9.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '10th', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '9th', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => '11th', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => '8th', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is FALSE?',
                'answer' => 'C',
                'explanation' => 'Implementation is essential; formulation alone is insufficient.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategy implementation means putting chosen strategy into action', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Formulation focuses on effectiveness, implementation focuses on efficiency', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Formulating a sound strategy is sufficient without effective implementation', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Formulation is an intellectual process, implementation is an operational process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ABC Company is now contemplating adding a new line of product, which requires leasing a new machine for a monthly payment of fixed cost Br. 8000. Variable costs would be Br. 0.3 per unit, and the product would be sold for Br. 0.8 each. What should be the monthly production capacity of a machine for achieving a breakeven point?',
                'answer' => 'C',
                'explanation' => 'BEP = 8000 / (0.8 - 0.3) = 8000 / 0.5 = 16000.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '12000', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '13333', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => '16000', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => '14000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Kebede, a human resource development and administration directorate officer in XYZ organization, prepared a statement which explains the minimum acceptable qualification that the incumbent must possess. The statement Kebede prepared will be recorded on:',
                'answer' => 'A',
                'explanation' => 'Job specification lists minimum qualifications.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Job specification', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Job description', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which conflict handling technique focuses on exchanging members of conflicting parties so that each can gain an appreciation of the other\'s point of view, focusing on superordinate goals such as company survival?',
                'answer' => 'B',
                'explanation' => 'Diffusion involves exchanging members to reduce conflict.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Avoidance', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Diffusion', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Compromising', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Confrontation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are qualities of a good entrepreneur EXCEPT:',
                'answer' => 'D',
                'explanation' => 'Entrepreneurs are risk-takers, not fear-driven.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Opportunity-seeking', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Information-seeking', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Working for long time', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Fear for risk and failure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_____ is one of performance appraisal related problems in which the appraiser may perceive one factor as having significant importance to give overall good or bad rating to an employee.',
                'answer' => 'C',
                'explanation' => 'Halo effect occurs when one trait influences overall rating.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Leniency error', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Strictness error', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Halo effect error', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Recent behaviour bias', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The knowledge of Organizational Behaviour will help 21st century managers to address all of the following issues but, not:',
                'answer' => 'C',
                'explanation' => 'OB focuses on people, not financial crises.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Empowering people', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Improving productivity', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Managing financial crises', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Managing work force diversity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following are NOT characteristics of effective leader?',
                'answer' => 'B',
                'explanation' => 'Effective leaders have strong self-esteem.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Sincerity', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Weak self-esteem', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Willingness to share responsibility', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Long-term focus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '"I usually love all the movies he hates, so I want to make sure it\'s worth seeing!" This type of communication is an example of:',
                'answer' => 'B',
                'explanation' => 'Processed data that informs a decision is information.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Data', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Information', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Knowledge', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Input capturing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ approach is one of the modern management theories and which seeks managers must find different ways to fit different situations.',
                'answer' => 'A',
                'explanation' => 'Contingency approach says "it depends" on the situation.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Contingency', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Quantitative', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'System', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Synergy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a true statement regarding manufacturing and service operation?',
                'answer' => 'A',
                'explanation' => 'Services are heterogeneous; manufacturing outputs are tangible and storable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'In case of service operation, uniformity of output is low', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'An output of a manufacturing operation is intangible', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'In case of service operation, we can inventory an output', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'In case of manufacturing operation, level of customer contact is low', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select one alternative solution when the internal supply of workers exceeds the firm\'s demand?',
                'answer' => 'D',
                'explanation' => 'Early retirement reduces surplus workforce.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Attempt to reduce turnover', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Hire temporary employees', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Offer incentives for postponing retirement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Offer incentives for early retirement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'All are disadvantages associated with joint-venture establishments EXCEPT:',
                'answer' => 'A',
                'explanation' => 'This is an advantage, not a disadvantage.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Shared costs/risks of development of product', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Demanding high capital to establish the venture', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Political risks in the country where the joint venture is based', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Possibility of conflict among partners due to legal system difference', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about the Northwest-Corner Method?',
                'answer' => 'C',
                'explanation' => 'NW Corner ignores costs.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is a systematic approach for developing an initial feasible solution', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It is simple to use and easy to understand', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It takes transportation costs into account', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It begins with the upper left-hand cell, and allocates as many units as possible to that cell', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the given linear programming case, the decision variables are:',
                'answer' => 'A',
                'explanation' => 'Decision variables are the quantities of X and Y to produce.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Product X and Y', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Machine A, B, and C', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Available machine hours', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Required machine hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Ayele, a finance officer in BMW Company, identified himself with his organization and its goals, and wishes to maintain membership in the organization. This is a best example for:',
                'answer' => 'B',
                'explanation' => 'Organizational commitment = identification with and desire to remain in the organization.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Job satisfaction', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Organizational commitment', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Organizational citizenship', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Employee engagement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ change is pertaining to the administrative domain in an organization.',
                'answer' => 'C',
                'explanation' => 'Structural change relates to administrative systems and structure.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Cultural', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Structural', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Technological', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is governmental action that distorts the free flow of trade in goods, services, or ideas for decidedly adversarial and political, rather than economic, purposes?',
                'answer' => 'D',
                'explanation' => 'Embargoes/sanctions are politically motivated trade restrictions.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Expropriation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Export Controls', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Import Controls', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Embargoes and Sanctions', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Independent variables that are NOT related to the purpose of the study categorized into which type of variable?',
                'answer' => 'A',
                'explanation' => 'Extraneous variables are unrelated to the study\'s purpose.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Extraneous variable', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Independent variable', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Dependent variable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Mediating variable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Gartner et al (1999), once the opportunity has been evaluated, the next step is to ask pertinent questions about the people who would run the company. This is categorized under which type of opportunity identification and evaluation stage?',
                'answer' => 'A',
                'explanation' => 'This stage assesses the team that will run the venture.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Assessment of the Entrepreneurial team', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Scanning the environment', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Identifying the opportunity', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Developing the opportunity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are the advantages associated with filling vacant position through an internal recruitment approach EXCEPT:',
                'answer' => 'B',
                'explanation' => 'New insights come from external recruitment.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The company has better knowledge of the job candidates', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It brought new insights and perspectives to the organization', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'The job candidates have better knowledge of the organization', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'It will create promotion opportunities to the existing employees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step comes first when we apply Vogel\'s Approximation Method (VAM)?',
                'answer' => 'C',
                'explanation' => 'The matrix must be constructed first.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Compute a penalty for each row and column in the transportation table', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identify the row and column with the largest penalty', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Construct the cost, requirement, and availability matrix', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Delete the row (column) in which capacity (demand) is exhausted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are among elements of external environment change drivers EXCEPT:',
                'answer' => 'B',
                'explanation' => 'Process factors are internal, not external.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Political factors', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Process factors', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Economic factors', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Technological factors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'There is no significant difference between students who learn in private school and those who learn in public school in their academic achievement. This can be an example for:',
                'answer' => 'A',
                'explanation' => 'A null hypothesis states no significant difference.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Null form hypothesis', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Positive form hypothesis', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Negative form hypothesis', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Question form hypothesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the staffing functions, which one deals with the process of reaching out, motivating and attempting to attract potential candidates who are capable of and interested in filling available vacant positions of an organization?',
                'answer' => 'A',
                'explanation' => 'Recruitment attracts candidates.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Recruitment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Selection', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Placement', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Induction', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following management skills is used for the mental ability to analyze and diagnose complex situations?',
                'answer' => 'A',
                'explanation' => 'Conceptual skills involve analyzing complex situations.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conceptual skill', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Human skill', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Technical skill', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Negotiating skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are alternative and advisable options to protect our data and database from hackers EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Outdated antivirus is not advisable.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Installing outdated antivirus software', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Disabling guest accounts and null accounts', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'No overfriendly log-in procedures for remote users', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Installing user authentication and encryption on firewall', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Maslow\'s Hierarchy, needs for maximizing one\'s skill, abilities, and other potentials are classified into:',
                'answer' => 'B',
                'explanation' => 'Self-actualization is the highest level.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Physiological needs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Self-actualization needs', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Esteem needs', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Safety needs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the given linear programming case, the objective function will be:',
                'answer' => 'C',
                'explanation' => 'The objective is to maximize profit: 5x + 7y.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => '3x + 8y ≤ 240', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => '10x + 7y ≤ 350', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Maximize Z = 5x + 7y', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Minimize C = 7y - 5x', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is FALSE about modern human resource management approach?',
                'answer' => 'C',
                'explanation' => 'Modern HRM is proactive and strategic, not reactive/administrative.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'It is emphasized on satisfying individuals and group needs', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'It gives high emphasis for training and development practice', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'It is reactive and emphasized greatly on administrative aspects', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'It is focused on integrating employee need with organizational objective', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following performance appraisal methods allows each individual to understand how he/she is effective as an employee, co-worker, or staff member is viewed by others?',
                'answer' => 'B',
                'explanation' => 'Multi-rater (360-degree) feedback provides views from others.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Critical Incident Method', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Multi-Rater Assessment', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Graphic Rating Scale', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Essay Method', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Alemayehu, a young entrepreneur, made an assessment on his current strength and weakness as well as the opportunities and possible obstacles in the business environment. Alemayehu\'s assessment result will answer a question:',
                'answer' => 'A',
                'explanation' => 'SWOT analysis answers "Where are we now?"',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Where we are now?', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'How do we get there?', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Where do we intend to go?', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'How we will compete in the market?', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'To say it is a good research problem, the problem should NOT be:',
                'answer' => 'B',
                'explanation' => 'A good research problem should be significant.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Novel', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Insignificant', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Researchable', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Feasible for researcher', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following international marketing entry strategies which focus on exporting process technology to other countries?',
                'answer' => 'C',
                'explanation' => 'Licensing involves transferring process technology.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Exporting', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Turnkey', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Licensing', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Management contracts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In international trade, to minimize the buyer risk of advance payment and the seller risk related with shipment of goods before he receives full payment from the buyer; the buyer, seller, and banks arrange the international payment transfer system known as:',
                'answer' => 'B',
                'explanation' => 'Letter of credit minimizes risks for both parties.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Open account', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Letter of credit', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Bill of lading', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Draft', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ control is emphasized on monitoring ongoing employee activity to ensure consistency with quality standards in strategic management process.',
                'answer' => 'C',
                'explanation' => 'Concurrent control monitors ongoing activities.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Output', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Feedback', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Concurrent', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Feed-forward', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In marketing, companies must measure not only how many people want their product but, more importantly, how many would actually be willing and able to buy it. This is categorized under which core concept of marketing?',
                'answer' => 'C',
                'explanation' => 'Demands = wants backed by buying power.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Need', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Wants', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Demands', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Motive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of leadership model in which people will freely respond only to individuals who are chosen as leaders?',
                'answer' => 'A',
                'explanation' => 'Transformational leaders inspire voluntary followership.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Transformational leadership model', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Transactional leadership model', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Servant leadership model', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Autocratic leadership model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_____ production system are characterized by manufacturing one or few quantity of products designed and produced as per the specification of customers within prefixed time and cost.',
                'answer' => 'D',
                'explanation' => 'Job-shop production is custom, low-volume.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Batch', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Mass', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Continuous', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Job-shop', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'W/ro Abeba is a finance officer in ABC public sector organization and making routine decisions regarding finance utilization based on the budget plan of the organization. This is an example for:',
                'answer' => 'B',
                'explanation' => 'Routine, rule-based decisions are programmed.',
                'bloom_level' => 'apply',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Strategic decision', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Programmed decision', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Non-programmed decision', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Top level management decision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to BAUM\'s (World Bank) project life cycle, the first phase is:',
                'answer' => 'B',
                'explanation' => 'Project identification is the first phase.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Preparation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Identification', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Implementation', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Appraisal and selection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of research is mainly concerned with generalizations and the formulation of a theory?',
                'answer' => 'B',
                'explanation' => 'Fundamental (basic) research develops theories.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Applied research', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Fundamental', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Descriptive research', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Survey research', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are basic objectives of an effective facility layout design EXCEPT:',
                'answer' => 'A',
                'explanation' => 'Good layout reduces delays, not increases them.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Rising production delay', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Efficient utilization of labor', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Shortening production cycle', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Reducing material handling cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In data measurement scale classification, the weight and age of the respondents categorized under which scale of data measurement?',
                'answer' => 'A',
                'explanation' => 'Weight and age have a true zero and equal intervals.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Ratio scale', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Interval Level', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Ordinal scale', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Nominal scale', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A resource-based project like a cement plant or a steel mill should be located close to the source of the basic material. In this case the project location decision is based on:',
                'answer' => 'B',
                'explanation' => 'Resource-based projects are located near raw materials.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Proximity to market', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Proximity to raw materials', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Availability of infrastructure', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Government policy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT considered as a characteristic for functional conflict?',
                'answer' => 'C',
                'explanation' => 'These are symptoms of dysfunctional conflict.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Conflict that stimulates innovation, creativity, and growth', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Due to conflict, individual and group performance enhanced', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Due to conflict, job stress, burnout, and dissatisfaction increased', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'As a result of conflict, organizational decision making improved', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT a component of operations support systems?',
                'answer' => 'C',
                'explanation' => 'EIS is a management support system, not operations support.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Process controlling system', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Transaction processing system', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Executive information system', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Office automation system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hotel guest is buying "rest & sleep" is an example of:',
                'answer' => 'D',
                'explanation' => 'Core product is the fundamental benefit.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Actual product', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Augmented product', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Additional product', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Core product', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'All are true statements regarding consumer goods EXCEPT:',
                'answer' => 'D',
                'explanation' => 'Consumer goods are typically inexpensive.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'They are non-durable and consumable goods', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Consumers exert minimum shopping effort', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'They are available in a number of convenient locations', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'They are expensive and demands strong advertising', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the most basic concepts underlying marketing management which implies desire of potential customers shaped by value and culture of a person?',
                'answer' => 'A',
                'explanation' => 'Wants are shaped by culture and personality.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Want', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Need', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Demand', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Motive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is FALSE?',
                'answer' => 'A',
                'explanation' => 'The probability of Type II error is β, which is TRUE. The question asks for FALSE.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'The probability of making Type II error is known as β', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Type I error occurs when the null hypothesis is rejected when it is true', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Type II error occurs when we fail to reject the null hypothesis that is not true', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Rejection of the null hypothesis implies an acceptance of alternative hypothesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about culture and diversity?',
                'answer' => 'A',
                'explanation' => 'Understanding manners/customs is mandatory.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Understanding manners and customs were not mandatory for given work environment', 'is_correct' => 1],
                    ['option_label' => 'B', 'option_text' => 'Each organization has its own written or unwritten code of conduct', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Certain work groups do have its own subculture which is shared by all the members', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Work groups have to conform to the standards imposed in the organizations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As processes of searching new thing, which one of the following is incorrect about research?',
                'answer' => 'C',
                'explanation' => 'Research should be objective, not subjective.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Scientific', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Objective', 'is_correct' => 0],
                    ['option_label' => 'C', 'option_text' => 'Subjective', 'is_correct' => 1],
                    ['option_label' => 'D', 'option_text' => 'Systematic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From firm\'s strategy, which one of the following focus on adaptability in product design and output, utilizing general-purpose machinery and multi-skilled workers?',
                'answer' => 'B',
                'explanation' => 'Flexibility involves adaptability and multi-skilled workers.',
                'bloom_level' => 'understand',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Delivery', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Flexibility', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Quality', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the types of employee separations, which focus on temporary removal of an employee from the payroll of the organization due to circumstances beyond the control of the employer?',
                'answer' => 'B',
                'explanation' => 'Layoff is temporary removal due to employer circumstances.',
                'bloom_level' => 'remember',
                'options' => [
                    ['option_label' => 'A', 'option_text' => 'Resignation', 'is_correct' => 0],
                    ['option_label' => 'B', 'option_text' => 'Layoff', 'is_correct' => 1],
                    ['option_label' => 'C', 'option_text' => 'Suspension', 'is_correct' => 0],
                    ['option_label' => 'D', 'option_text' => 'Retrenchment', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $opt['option_label'],
                    'option_text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Successfully seeded ' . count($questions) . ' questions for Management Exit Exam 2018 Session 2.');
    }
}
