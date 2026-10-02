<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10005;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $departmentId = DB::table('departments')->where('topic_name', 'Management')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Fundamentals Exam', 
            'category_id' => $categoryId, 
            'department_id' => $departmentId,
            'total_time' => 120, 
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
                'answer' => 'The saturation of domestic market potential',
                'explanation' => 'Firms expand internationally when domestic markets become saturated or present limited growth opportunities.',
                'options' => [
                    ['label' => 'a', 'text' => 'The saturation of domestic market potential', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Presence of required resources in home country', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The discouraging government policy on import-export', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The absence of foreign markets potential', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The organization breaks out its existing ways and moves towards a totally different systems and structure categorized in which type of change?',
                'answer' => 'Revolutionary Change',
                'explanation' => 'Revolutionary change involves completely altering organizational systems and structures, unlike incremental change.',
                'options' => [
                    ['label' => 'a', 'text' => 'Evolutionary change', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Revolutionary Change', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Planned change', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Incremental Change', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A type of financial ratio that measures a firm\'s ability to meet its long-term obligations is?',
                'answer' => 'Leverage ratios',
                'explanation' => 'Financial leverage ratios evaluate a firm\'s long-term solvency and ability to meet long-term debt obligations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Liquidity ratios', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Profitability ratios', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Leverage ratios', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Asset management ratios', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an element of fringe benefits that include social security and medical care, unemployment compensation, workmen\'s compensation, provident fund, and gratuity?',
                'answer' => 'Statutory benefits',
                'explanation' => 'Benefits mandated by law (social security, worker\'s comp, medical care) are statutory benefits.',
                'options' => [
                    ['label' => 'a', 'text' => 'Contractual benefits', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Basic salary', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Voluntary fringe benefits', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Statutory benefits', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Licensing, franchising, strategic alliances, and turnkey projects are a best example for:',
                'answer' => 'Contract based method of entering international market',
                'explanation' => 'Licensing, franchising, and strategic alliances rely on legally binding contracts to operate in foreign markets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Participate in international businesses through an intermediary', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Contract based method of entering international market', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Non Contract based method of entering international market', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Export method of entering international market', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is WRONG about project and process?',
                'answer' => 'People are homogenous in project where in process more heterogeneous.',
                'explanation' => 'Projects bring together cross-functional, heterogeneous teams to accomplish a unique goal.',
                'options' => [
                    ['label' => 'a', 'text' => 'High uncertainty in project where as in the case of process greater certainty of the result.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'People are homogenous in project where in process more heterogeneous.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Time in project is limited where as in process ongoing.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Project will be outside of line organization whereas process will be part of the organization.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The numeric value representing the chance, likelihood, or possibility that a particular event will occur is a/an:',
                'answer' => 'Probability',
                'explanation' => 'Probability is defined as the numerical likelihood (from 0 to 1) of an event occurring.',
                'options' => [
                    ['label' => 'a', 'text' => 'Probability', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Event', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sample', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Experiment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The operation process in a bottled water manufacturing company can be classified under:',
                'answer' => 'Line flow and make to stock',
                'explanation' => 'Bottled water production follows a high-volume, standardized continuous continuous/line assembly process produced to maintain inventory.',
                'options' => [
                    ['label' => 'a', 'text' => 'Intermittent and make to order', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Intermittent flow & make to stock', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Line flow and make to order', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Line flow and make to stock', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of market segmentation is a more narrowly defined group, usually identified by dividing a segment into sub segments or by defining a group with a distinctive set of traits who may seek a special combination of benefits?',
                'answer' => 'Niche Marketing',
                'explanation' => 'Niche marketing targets a tightly defined subgroup seeking a specific combination of benefits.',
                'options' => [
                    ['label' => 'a', 'text' => 'Individual marketing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Micro marketing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Niche Marketing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Local marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT among common methods of descriptive analysis?',
                'answer' => 'Measure of correlation',
                'explanation' => 'Measures of central tendency, dispersion, and asymmetry describe individual data distributions, whereas correlation measures bivariate relationships.',
                'options' => [
                    ['label' => 'a', 'text' => 'Measures of asymmetry', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Measures of dispersion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Measure of correlation', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Measures of central tendency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'By using PERT/CPM, managers are able to do all but NOT:',
                'answer' => 'Estimate a total cost of a project',
                'explanation' => 'Basic PERT/CPM focuses on time tracking, sequence, and critical paths rather than initial cost accounting.',
                'options' => [
                    ['label' => 'a', 'text' => 'Estimate how long any activity can be delayed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Estimate a total cost of a project', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Graphically display project activities', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Estimate how long the project will take', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Whenever you start the planning process for a given organization, which activity must be done first?',
                'answer' => 'Establishing objectives',
                'explanation' => 'Defining clear goals and objectives is always the foundational first step of planning.',
                'options' => [
                    ['label' => 'a', 'text' => 'Determining alternative courses of action', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Establishing objectives', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Evaluating alternative courses of action', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Developing premises', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among pictographic data presentation techniques, which graph displays the data by using vertical bars of various heights to represent frequencies?',
                'answer' => 'Histogram',
                'explanation' => 'Histograms use adjacent vertical bars to illustrate continuous quantitative frequency distributions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pie charts', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ogive', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Frequency polygon', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Histogram', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The creation of a perceived discrepancy between the existing and ideal state of an organization that generates a desire for change is?',
                'answer' => 'Unfreezing',
                'explanation' => 'According to Lewin’s change model, unfreezing creates motivation to change by breaking down existing paradigms.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unfreezing', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Transferring', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Moving', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Refreezing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is the most sensitive element of a culture?',
                'answer' => 'Material elements',
                'explanation' => 'Material culture (technology, economic status, infrastructure) changes rapidly and reacts sensitively to economic context.',
                'options' => [
                    ['label' => 'a', 'text' => 'Religion', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Work and Leisure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Education', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Material elements', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Annual plan of production, sales, revenue, and profit are an example of:',
                'answer' => 'Short range plans',
                'explanation' => 'Operational and annual performance goals span one year or less, making them short-range plans.',
                'options' => [
                    ['label' => 'a', 'text' => 'Strategic plan', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Long range plans', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Intermediate range plans', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Short range plans', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Getu deposited Br. 1,800 in his savings account on the month of September, 2010. His account earns 6 percent interest compounded annually. How much will he have in his account on the month of September, 2017?',
                'answer' => '2,706.53',
                'explanation' => '$FV = PV(1+r)^t = 1800 \times (1 + 0.06)^7 = 1800 \times 1.50363 = 2,706.53$.',
                'options' => [
                    ['label' => 'a', 'text' => '2,455.75', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '2,505.50', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '2,706.53', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '2,600.45', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements correctly describes the difference between leadership and management?',
                'answer' => 'Managers do things the right way but, leaders do the right things',
                'explanation' => 'Management focuses on execution/efficiency ("right way"), whereas leadership focuses on vision/direction ("right things").',
                'options' => [
                    ['label' => 'a', 'text' => 'Managers do things the right way but, leaders do the right things', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'While managers have followers, leaders have subordinates', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Managers are focused on people but, leaders are emphasized on system', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Managers empower followers but, leaders control subordinates', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step will come first during the decision-making process?',
                'answer' => 'Identify and define the problem',
                'explanation' => 'A decision process always begins by recognizing and diagnosing the core issue.',
                'options' => [
                    ['label' => 'a', 'text' => 'Identify and define the problem', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Choose an alternative', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Determine the criteria for evaluating the alternatives', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Determine the set of alternative solutions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following alternatives, which one will address the question "How far is the project achieving objectives?"',
                'answer' => 'Effectiveness',
                'explanation' => 'Effectiveness measures the degree to which an intervention achieves its specific objectives.',
                'options' => [
                    ['label' => 'a', 'text' => 'Effectiveness', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Efficiency', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Relevance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Impact', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following conditions does NOT cause High Rivalry among Competing Firms?',
                'answer' => 'When barriers to entering the market are high',
                'explanation' => 'High entry barriers restrict new competitors, which generally reduces (rather than heightens) industry rivalry.',
                'options' => [
                    ['label' => 'a', 'text' => 'When barriers to entering the market are high', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'When consumers can switch brands easily', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'When barriers to leaving the market are high', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'When fixed costs are high among firms competing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ is a process in which conditions of employment are determined by agreement between representatives of the union, on the one hand, and those of the employer, on the other.',
                'answer' => 'Collective bargaining',
                'explanation' => 'The formal negotiation process between trade union leaders and employer management over employment conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Collective bargaining', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Trade unionism', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Employee discipline', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Grievance handling', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In negotiation process, bargaining power of the supplier becomes powerful when:',
                'answer' => 'Supplier industry is dominated by few firms',
                'explanation' => 'Concentrated suppliers selling to fragmented buyers hold high bargaining leverage.',
                'options' => [
                    ['label' => 'a', 'text' => 'A buyer purchases a large proportion of the seller\'s product', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alternative suppliers are plentiful in the market', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Products are undifferentiated', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Supplier industry is dominated by few firms', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is FALSE regarding Abraham Maslow\'s hierarchy of needs theory about motivation?',
                'answer' => 'The unsatisfied need will never become a priority once again',
                'explanation' => 'Regression can occur; if lower-level needs become threatened later, they regain immediate priority.',
                'options' => [
                    ['label' => 'a', 'text' => 'A satisfied need is not a motivator for the next time', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lower level needs must be satisfied before feeling the need at the next level', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The hierarchy goes from the most basic needs to the most complex', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The unsatisfied need will never become a priority once again', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A product that is packed in special size, color and shaped container for keeping its difference from the products of competitors. This implies the packaging function of:',
                'answer' => 'Product identification',
                'explanation' => 'Unique structural packaging creates distinct visual branding and brand differentiation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Product identification', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Handling convenience', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Product protection', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Product promotion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following product promotion strategies, _______ emphasize on two-way, personal communication between a company representative and a potential customer.',
                'answer' => 'Personal selling',
                'explanation' => 'Personal selling relies on interactive, face-to-face or direct two-way dialogue between buyers and sellers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Public relations and publicity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Sales promotion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Exhibitions, trade fairs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Personal selling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The term strategy implies:',
                'answer' => 'Direction and scope of an organization over the long term',
                'explanation' => 'Corporate strategy defines long-term market direction, scope, and resource allocation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Anything that a firm does especially well compared to rival firms', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The individuals who are responsible for the success or failure of an organization', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Direction and scope of an organization over the long term', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The art and science of formulating, implementing, and evaluating long-term plan', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When you start to write your research report result, which comes first?',
                'answer' => 'Title Page',
                'explanation' => 'The formal structure of an academic report always opens with the Title Page.',
                'options' => [
                    ['label' => 'a', 'text' => 'Approval Sheet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Acknowledgements', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Declaration', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Title Page', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'An inexpensive pair of shoes may have a high quality if they are made according to specifications, and they may have low quality if they do not meet specifications. This is an example of which dimensions of Quality?',
                'answer' => 'Quality of conformance',
                'explanation' => 'Conformance quality assesses whether the finished item directly meets manufacturing standards and target specifications.',
                'options' => [
                    ['label' => 'a', 'text' => 'Quality of design', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Quality of conformance', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Reliability and maintainability', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Field Service', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All the items or individuals about which you want to reach a conclusion is:',
                'answer' => 'Population',
                'explanation' => 'The complete set of individuals or elements that form the subject of investigation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sample', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Population', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Sample size', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sample frame', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the arithmetic mean of the data based on the following data set: (4, 6, 8, 9, 14, 18, 18, 24)?',
                'answer' => '12.12',
                'explanation' => 'Mean = 97 / 8 = 12.125.',
                'options' => [
                    ['label' => 'a', 'text' => '18.00', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '12.12', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '21.21', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '11.50', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is TRUE?',
                'answer' => 'Span of control implies number of individuals managed by a single manager',
                'explanation' => 'Span of control defines how many direct subordinates report to a supervisor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Span of control implies number of individuals managed by a single manager', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Departmentalization implies to whom do individuals and groups report', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Narrow span control makes the organization horizontal structure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Wide span of control leads vertical organization structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Promotional pricing tactics, contests, sweepstakes and games, premium and specialties were categorized under which promotional mix element?',
                'answer' => 'Sales promotion',
                'explanation' => 'Short-term incentives like games, contests, and pricing discounts fall under sales promotion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Advertising', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Public relation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sales promotion', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Direct marketing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In contrast to domestic market, an international market is characterized by:',
                'answer' => 'Cultural, currency, and languages heterogeneity',
                'explanation' => 'Global markets are defined by diverse cross-border operational contexts, legal structures, and buyer behaviors.',
                'options' => [
                    ['label' => 'a', 'text' => 'Single currency transaction process', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Minimum government interference', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Much more homogeneous marketing practice', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Cultural, currency, and languages heterogeneity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT TRUE about hypothesis testing?',
                'answer' => 'Type I error is the error committed in accepting the null hypothesis when it is false',
                'explanation' => 'Type I error is rejecting a true null hypothesis, whereas Type II error is accepting/failing to reject a false null hypothesis.',
                'options' => [
                    ['label' => 'a', 'text' => 'Null hypothesis to be tested for possible rejection under the assumption that it is true', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alternative hypothesis is complementary to the null hypothesis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Type I error is the error committed in accepting the null hypothesis when it is false', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Type II error is the error committed in accepting the null hypothesis when it is false', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ risk is one of political risks associated with international marketing in which a host government might take actions to restrict an investor\'s possession and control of a subsidiary in that host country.',
                'answer' => 'Ownership',
                'explanation' => 'Ownership risk exposes assets to foreign government regulation, expropriation, or forced domestic equity transfer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ownership', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Instability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Operation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about Accounting Rate of Return (ARR)?',
                'answer' => 'It takes into account the time value of money',
                'explanation' => 'ARR uses unadjusted accounting profits and ignores cash flow timing and present value principles.',
                'options' => [
                    ['label' => 'a', 'text' => 'It considers benefits over the entire life of the project', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is simple to calculate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is based upon accounting profit, not cash flow', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It takes into account the time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of controls allow managers to anticipate problems before they arise?',
                'answer' => 'Feed forward controls',
                'explanation' => 'Feedforward controls analyze inputs in advance to detect and prevent problems before production occurs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Concurrent controls', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Output controls', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Feedback controls', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Feed forward controls', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Who is regarded as the father of scientific management?',
                'answer' => 'F.W. Taylor',
                'explanation' => 'Frederick Winslow Taylor authored The Principles of Scientific Management.',
                'options' => [
                    ['label' => 'a', 'text' => 'F.W. Taylor', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Henri Fayol', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Max Weber', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Elton Mayo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A dollar received today is worth more than a dollar to be received in the future. This is due to:',
                'answer' => 'Time value of money',
                'explanation' => 'Interest-earning capability means money in hand today holds greater value than the same nominal amount in the future.',
                'options' => [
                    ['label' => 'a', 'text' => 'The agency problem', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Risk-return trade-off', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Incremental cash flows', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Time value of money', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'From business plan components, which one of the following is the first impression about the business proposal?',
                'answer' => 'Executive Summary',
                'explanation' => 'The executive summary provides an overview of the key highlights of the proposal to potential investors.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cover Sheet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The Business', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Executive Summary', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The Product or Services', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ is one of widely used methods for evaluating investment proposals, and in this method the focus is on the recovery of original investment at the earliest possible time.',
                'answer' => 'Pay-back period',
                'explanation' => 'Payback period measures the exact time needed for net cash inflows to recover the initial investment cost.',
                'options' => [
                    ['label' => 'a', 'text' => 'Pay-back period', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Net present value', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Profitability index', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Internal rate of return', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'By using Systematic Sampling method, given the population size N = 1000 and desired sample size n = 200, the sample interval will be:',
                'answer' => '5',
                'explanation' => 'K = 1000 / 200 = 5.',
                'options' => [
                    ['label' => 'a', 'text' => '10', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '20', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '5', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '15', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Defining a product\'s quality in terms of its fitness for intended use, or how well the product performs its intended functions, is:',
                'answer' => 'A user based view',
                'explanation' => 'User-based standards define quality around how well the product fits customer usability needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'A user based view', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'A value based view', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A product based view', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A manufacturer based view', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a FALSE statement about entrepreneur and manager?',
                'answer' => 'While entrepreneurs are administrative, managers are innovative',
                'explanation' => 'The reverse is true: entrepreneurs drive innovation while managers oversee administrative execution.',
                'options' => [
                    ['label' => 'a', 'text' => 'Both have to operate under resource constraints', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'While entrepreneurs are administrative, managers are innovative', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Both are decision makers but the decisions are different as their tasks vary', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Managers are an employee for somebody but, entrepreneurs are an employer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following represents an estimate of the "percentage of work completed"?',
                'answer' => 'Earned value',
                'explanation' => 'Earned Value (EV) measures completed work expressed in terms of the budget assigned to that work.',
                'options' => [
                    ['label' => 'a', 'text' => 'Earned value', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Original Estimate', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Planned Value', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Actual Cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Team Leader can be categorized in which Level of Management?',
                'answer' => 'First-Line Management',
                'explanation' => 'Team leaders and operational supervisors directly oversee non-managerial staff at the first tier of management.',
                'options' => [
                    ['label' => 'a', 'text' => 'Top Level Management', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Middle Level Management', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'First-Line Management', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'High level management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From Ansoff\'s Matrix, a given company plans to shift to new customer segments by developing a new product. This can be categorized under which type of marketing strategy?',
                'answer' => 'Diversification',
                'explanation' => 'Introducing brand-new products to entirely new customer segments represents a diversification strategy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Market development', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Diversification', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Market penetration', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Product development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which kind of tests will be used for metric data for one or two samples?',
                'answer' => 'T-tests and z-tests',
                'explanation' => 'Parametric tests like t-tests and z-tests evaluate continuous metric datasets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Chi-square', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Kolmogorov-Smirnov (K-S)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'T-tests and z-tests', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'RUNS tests', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which principle suggests that an employee should have one boss to whom he/she is directly responsible?',
                'answer' => 'Unity of Command',
                'explanation' => 'Classical management principles dictate that an employee should receive orders from only one direct supervisor.',
                'options' => [
                    ['label' => 'a', 'text' => 'The Scalar principle', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unity of Command', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Span of management', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Division of work principle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which buying behavior is revealed when consumers are highly involved with an expensive, infrequent, or risky purchase, but see little difference among brands?',
                'answer' => 'Dissonance-reducing',
                'explanation' => 'Occurs during high-involvement, expensive purchases where available options show minor perceived brand variances.',
                'options' => [
                    ['label' => 'a', 'text' => 'Habitual', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Complex', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Variety-seeking', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Dissonance-reducing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Assume that you deposit Br. 200 in a savings account paying 8 percent simple interest and keep it there for 20 years. Calculate the future value (terminal value) of your money:',
                'answer' => '520',
                'explanation' => 'FV = 200 + (200 * 0.08 * 20) = 520.',
                'options' => [
                    ['label' => 'a', 'text' => '320', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '520', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '220', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '180', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Strategic Controlling process, which Step comes first?',
                'answer' => 'Establish the standards and targets',
                'explanation' => 'Control systems begin by defining target performance metrics.',
                'options' => [
                    ['label' => 'a', 'text' => 'Compare actual performance to established targets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Create the measuring and monitoring systems', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Establish the standards and targets', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Initiate corrective action', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that population (N) = 270 and sample size (n) = 30; then from a list of all population values you will choose every _____ value for a systematic sample.',
                'answer' => '9th',
                'explanation' => 'Interval k = 270 / 30 = 9.',
                'options' => [
                    ['label' => 'a', 'text' => '10th', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '9th', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '11th', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '8th', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements, which one is FALSE?',
                'answer' => 'Formulating a sound strategy is sufficient without effective implementation',
                'explanation' => 'A strategy cannot succeed without proper execution and resource allocation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Strategy implementation means putting chosen strategies into action', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Formulation focuses on effectiveness, implementation focuses on efficiency', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Formulating a sound strategy is sufficient without effective implementation', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Formulation is an intellectual process, implementation is an operational process', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ABC Company is contemplating adding a new line of product, which requires leasing a new machine for a monthly payment of fixed cost Br. 8000. Variable costs would be Br. 0.3 per unit, and the product would be sold for Br. 0.8 each. What should be the monthly production capacity of a machine for achieving a breakeven point?',
                'answer' => '16000',
                'explanation' => 'BEP = 8000 / (0.8 - 0.3) = 16,000 units.',
                'options' => [
                    ['label' => 'a', 'text' => '12000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '13333', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '16000', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '14000', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Kebede, a human resource development and administration directorate officer in XYZ organization, prepared a statement which explains the minimum acceptable qualification that the incumbent must possess. The statement Kebede prepared will be recorded on:',
                'answer' => 'Job specification',
                'explanation' => 'Job specifications outline human traits, qualifications, skills, and experience required for a role.',
                'options' => [
                    ['label' => 'a', 'text' => 'Job specification', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Job description', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Job analysis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Job design', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which conflict handling technique focuses on exchanging members of conflicting parties so that each can gain an appreciation of the other\'s point of view, focusing on superordinate goals such as company survival?',
                'answer' => 'Diffusion',
                'explanation' => 'Diffusion strategies minimize emotional conflict through personnel rotation, restructuring, or shared goals.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoidance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Diffusion', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Compromising', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Confrontation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are qualities of a good entrepreneur EXCEPT:',
                'answer' => 'Fear for risk and failure',
                'explanation' => 'Successful entrepreneurs calculate and embrace moderate risk rather than fearing failure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Opportunity-seeking', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Information-seeking', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Working for long time', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Fear for risk and failure', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_______ is one of performance appraisal related problems in which the appraiser may perceive one factor as having significant importance to give an overall good or bad rating to an employee.',
                'answer' => 'Halo effect error',
                'explanation' => 'Occurs when a manager lets a single dominant employee trait skew the entire evaluation positive or negative.',
                'options' => [
                    ['label' => 'a', 'text' => 'Leniency error', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Strictness error', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Halo effect error', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Recent behaviour bias', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The knowledge of Organizational Behaviour will help 21st-century managers to address all of the following issues EXCEPT:',
                'answer' => 'Managing financial crises',
                'explanation' => 'Organizational Behavior focuses on human interactions, leadership, and team dynamics rather than macro-financial risk management.',
                'options' => [
                    ['label' => 'a', 'text' => 'Empowering people', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Improving productivity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Managing financial crises', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Managing workforce diversity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT a characteristic of an effective leader?',
                'answer' => 'Weak self-esteem',
                'explanation' => 'Effective leaders exhibit self-confidence and strong self-esteem.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sincerity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Weak self-esteem', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Willingness to share responsibility', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Long-term focus', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '"I usually love all the movies he hates, so I want to make sure it\'s worth seeing!" — this type of communication is an example of:',
                'answer' => 'Information',
                'explanation' => 'Raw observation ("he hates these movies") transformed into actionable personal context represents useful information.',
                'options' => [
                    ['label' => 'a', 'text' => 'Data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Information', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Knowledge', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Input capturing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ approach is one of the modern management theories which seeks that managers must find different ways to fit different situations.',
                'answer' => 'Contingency',
                'explanation' => 'Contingency theory states there is no single best management approach; actions depend on environmental context.',
                'options' => [
                    ['label' => 'a', 'text' => 'Contingency', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Quantitative', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'System', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Synergy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a TRUE statement regarding manufacturing and service operations?',
                'answer' => 'In case of service operation, uniformity of output is low',
                'explanation' => 'Services involve human interaction, leading to variable, custom outcomes compared to standardized factory assembly.',
                'options' => [
                    ['label' => 'a', 'text' => 'In case of service operation, uniformity of output is low', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'An output of a manufacturing operation is intangible', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In case of service operation, we can inventory an output', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'In case of manufacturing operation, level of customer contact is low', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select one alternative solution when the internal supply of workers exceeds the firm\'s demand:',
                'answer' => 'Offer incentives for early retirement',
                'explanation' => 'Early retirement incentives clear excess internal labor supply without requiring layoffs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Attempt to reduce turnover', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hire temporary employees', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Offer incentives for postponing retirement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Offer incentives for early retirement', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'All are disadvantages associated with joint-venture establishments EXCEPT:',
                'answer' => 'Shared costs/risks of development of product',
                'explanation' => 'Risk-sharing is an advantage, not a disadvantage, of entering joint venture partnerships.',
                'options' => [
                    ['label' => 'a', 'text' => 'Shared costs/risks of development of product', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Demanding high capital to establish the venture', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Political risks in the country where the joint venture is based', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Possibility of conflict among partners due to legal system difference', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about the Northwest-Corner Method?',
                'answer' => 'It takes transportation costs into account',
                'explanation' => 'The Northwest-Corner method allocates goods based on cell position rather than evaluating unit transport costs.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a systematic approach for developing an initial feasible solution', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is simple to use and easy to understand', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It takes transportation costs into account', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It begins with the upper left-hand cell, and allocates as many units as possible to that cell', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume that a company manufactures two products X and Y, by using three machines A, B, and C. Each unit of X takes 1 hour on machine A, 3 hours on machine B and 10 hours on machine C. Similarly, product Y takes 1 hour, 8 hours and 7 hours on Machine A, B, and C respectively. In the coming planning period, 40 hours of machine A, 240 hours of machine B and 350 hours of machine C are available for production. Each unit of X brings a profit of Birr 5 and Y brings Birr 7 per unit. In this case, the decision variables are:',
                'answer' => 'Product X and Y',
                'explanation' => 'Decision variables represent the quantities of output units (X and Y) to produce.',
                'options' => [
                    ['label' => 'a', 'text' => 'Product X and Y', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Machine A, B, and C', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Available machine hours', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Required machine hours', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Ayele, a finance officer in BMW Company, identified himself with his organization and its goals, and wishes to maintain membership in the organization. This is a best example for:',
                'answer' => 'Organizational commitment',
                'explanation' => 'Reflects an employee\'s dedication to remaining an active member of their organization.',
                'options' => [
                    ['label' => 'a', 'text' => 'Job satisfaction', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Job involvement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Organizational citizenship', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Organizational commitment', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '_______ change is pertaining to the administrative domain in an organization.',
                'answer' => 'Structural',
                'explanation' => 'Structural changes alter administrative rules, policies, reporting lines, and organizational authority.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cultural', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Product', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Structural', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Technological', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is governmental action that distorts the free flow of trade in goods, services, or ideas for decidedly adversarial and political, rather than economic, purposes?',
                'answer' => 'Embargoes and Sanctions',
                'explanation' => 'Trade bans applied for political or security reasons rather than commercial trade regulations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Expropriation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Export Controls', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Import Controls', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Embargoes and Sanctions', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Independent variables that are NOT related to the purpose of the study are categorized into which type of variable?',
                'answer' => 'Extraneous variable',
                'explanation' => 'Extraneous variables are unexamined external factors that could skew the relationship between dependent and independent variables.',
                'options' => [
                    ['label' => 'a', 'text' => 'Extraneous variable', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Independent variable', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dependent variable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Mediating variable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Gartner et al. (1999), once the opportunity has been evaluated, the next step is to ask pertinent questions about the people who would run the company. This will be categorized under which type of opportunity identification and evaluation stage?',
                'answer' => 'Assessment of the Entrepreneurial team',
                'explanation' => 'Evaluates human capabilities, leadership, and technical readiness before launching a venture.',
                'options' => [
                    ['label' => 'a', 'text' => 'Assessment of the Entrepreneurial team', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Scanning the environment', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Identifying the opportunity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Developing the opportunity', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are advantages associated with filling vacant positions through an internal recruitment approach EXCEPT:',
                'answer' => 'It brings new insights and perspectives to the organization',
                'explanation' => 'Fresh perspective is an advantage of external hiring; internal hiring risks cultural stagnation.',
                'options' => [
                    ['label' => 'a', 'text' => 'The company has better knowledge of the job candidates', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It brings new insights and perspectives to the organization', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The job candidates have better knowledge of the organization', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It will create promotion opportunities for existing employees', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which step comes first when we apply Vogel\'s Approximation Method (VAM)?',
                'answer' => 'Construct the cost, requirement, and availability matrix',
                'explanation' => 'Setting up the core transport grid must occur before calculating row and column penalties.',
                'options' => [
                    ['label' => 'a', 'text' => 'Compute a penalty for each row and column in the transportation table', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Identify the row and column with the largest penalty', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Construct the cost, requirement, and availability matrix', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Delete the row (column) in which capacity (demand) is exhausted', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are among elements of external environment change drivers EXCEPT:',
                'answer' => 'Process factors',
                'explanation' => 'Internal operational processes are internal drivers, whereas PESTLE factors drive external change.',
                'options' => [
                    ['label' => 'a', 'text' => 'Political factors', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Process factors', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Economic factors', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Technological factors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '"There is no significant difference between students who learn in private school and those who learn in public school in their academic achievement." This can be an example for:',
                'answer' => 'Null form hypothesis',
                'explanation' => 'A null hypothesis states that no statistically significant difference exists between variables.',
                'options' => [
                    ['label' => 'a', 'text' => 'Null form hypothesis', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Positive form hypothesis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Negative form hypothesis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Question form hypothesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the staffing functions, which one deals with the process of reaching out, motivating, and attempting to attract potential candidates who are capable of and interested in filling available vacant positions of an organization?',
                'answer' => 'Recruitment',
                'explanation' => 'Recruitment encompasses sourcing and attracting candidate pools to apply for open positions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recruitment', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Selection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Orientation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Training and Development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which management skill is used for the mental ability to analyze and diagnose complex situations?',
                'answer' => 'Conceptual skill',
                'explanation' => 'Conceptual skills allow managers to visualize systemic relations, analyze abstract scenarios, and formulate solutions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Conceptual skill', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Human skill', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Technical skill', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Negotiating skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are alternative and advisable options to protect data and databases from hackers EXCEPT:',
                'answer' => 'Installing outdated antivirus software',
                'explanation' => 'Outdated security software creates vulnerabilities rather than protecting against network threats.',
                'options' => [
                    ['label' => 'a', 'text' => 'Installing outdated antivirus software', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Disabling guest accounts and null accounts', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'No overfriendly log-in procedures for remote users', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Installing user authentication and encryption on firewall', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Maslow\'s Hierarchy, needs for maximizing one\'s skill, abilities, and other potentials are classified into:',
                'answer' => 'Self-actualization needs',
                'explanation' => 'Self-actualization represents reaching full personal development and realizing one\'s potential.',
                'options' => [
                    ['label' => 'a', 'text' => 'Physiological needs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Self-actualization needs', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Esteem needs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Safety needs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Refer to the linear programming scenario in Question 69 (manufacture of products X and Y using machines A, B, C): What is the objective function for this case?',
                'answer' => 'Maximize Z = 5x + 7y',
                'explanation' => 'Profit maximization model based on $5 profit from Product X and $7 profit from Product Y.',
                'options' => [
                    ['label' => 'a', 'text' => '3x + 8y <= 240', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '10x + 7y <= 350', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Maximize Z = 5x + 7y', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Minimize C = 7y - 5x', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is FALSE about modern human resource management approach?',
                'answer' => 'It is reactive and emphasized greatly on administrative aspects',
                'explanation' => 'Modern HRM is proactive and strategically aligned, whereas traditional personnel management was reactive.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is emphasized on satisfying individual and group needs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It gives high emphasis to training and development practice', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is reactive and emphasized greatly on administrative aspects', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It is focused on integrating employee needs with organizational objectives', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which performance appraisal method allows each individual to understand how effectively he/she is viewed as an employee, co-worker, or staff member by others?',
                'answer' => 'Multi-Rater Assessment',
                'explanation' => 'Evaluates performance using feedback collected from supervisors, peers, direct reports, and internal clients.',
                'options' => [
                    ['label' => 'a', 'text' => 'Critical Incident Method', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Multi-Rater Assessment', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Management by Objectives', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Paired Comparison', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Alemayehu, a young entrepreneur, made an assessment of his current strengths and weaknesses as well as the opportunities and possible obstacles in the business environment. Alemayehu\'s assessment result will answer which question?',
                'answer' => 'Where are we now?',
                'explanation' => 'Evaluating current strengths, weaknesses, opportunities, and threats establishes baseline current status.',
                'options' => [
                    ['label' => 'a', 'text' => 'Where are we now?', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'How do we get there?', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Where do we intend to go?', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'How will we compete in the market?', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which marketing mix element brings revenue for the company?',
                'answer' => 'Price',
                'explanation' => 'Price generates business revenue, whereas product, place, and promotion drive costs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Product', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Promotion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Placement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Price', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'To say it is a good research problem, the problem should NOT be:',
                'answer' => 'Insignificant',
                'explanation' => 'Valid academic and professional research must address meaningful, significant problems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Novel', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Insignificant', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Researchable', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Feasible for researcher', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which international marketing entry strategy focuses on exporting process technology to other countries?',
                'answer' => 'Turnkey projects',
                'explanation' => 'A client hires a foreign partner to design, build, and equip an operational facility before handing over control.',
                'options' => [
                    ['label' => 'a', 'text' => 'Exporting', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Turnkey projects', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Licensing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Management contracts', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In international trade, to minimize the buyer risk of advance payment and the seller risk related with shipment of goods before receiving full payment, the buyer, seller, and banks arrange an international payment transfer system known as:',
                'answer' => 'Letter of credit',
                'explanation' => 'A bank-backed instrument ensuring seller payment upon proof of goods shipment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Open account', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Letter of credit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Cash in advance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consignment sales', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ control is emphasized on monitoring ongoing employee activity to ensure consistency with quality standards in the strategic management process.',
                'answer' => 'Concurrent',
                'explanation' => 'Concurrent control checks process parameters dynamically while work operations are underway.',
                'options' => [
                    ['label' => 'a', 'text' => 'Output', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Feedback', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Concurrent', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Feed-forward', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In marketing, companies must measure not only how many people want their product but, more importantly, how many would actually be willing and able to buy it. This is categorized under which core concept of marketing?',
                'answer' => 'Demand',
                'explanation' => 'Demand represents human wants backed by purchasing power and willingness to spend.',
                'options' => [
                    ['label' => 'a', 'text' => 'Need', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Want', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Demand', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Motive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of leadership model assumes people will freely respond only to individuals who are chosen as leaders?',
                'answer' => 'Servant leadership model',
                'explanation' => 'Servant leaders earn authority through trust, empathy, and voluntary follower buy-in.',
                'options' => [
                    ['label' => 'a', 'text' => 'Transformational leadership model', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Transactional leadership model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Servant leadership model', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Autocratic leadership model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '_______ production systems are characterized by manufacturing one or a few quantity of products designed and produced as per the specification of customers within prefixed time and cost.',
                'answer' => 'Job-shop',
                'explanation' => 'Job shops handle custom, low-volume orders tailored to specific customer specifications.',
                'options' => [
                    ['label' => 'a', 'text' => 'Batch', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Mass', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Continuous', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Job-shop', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'W/ro Abeba is a finance officer in ABC public sector organization and makes routine decisions regarding finance utilization based on the budget plan of the organization. This is an example of:',
                'answer' => 'Programmed decision',
                'explanation' => 'Routine decisions governed by explicit rules, financial budgets, and policies are programmed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Strategic decision', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Programmed decision', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Non-programmed decision', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Top level management decision', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'According to Baum\'s (World Bank) project life cycle, the first phase is:',
                'answer' => 'Identification',
                'explanation' => 'The initial stage of the World Bank project cycle focuses on identifying development project concepts.',
                'options' => [
                    ['label' => 'a', 'text' => 'Preparation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Identification', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Implementation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Appraisal and selection', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of research is mainly concerned with generalizations and the formulation of a theory?',
                'answer' => 'Fundamental research',
                'explanation' => 'Fundamental (or basic) research aims to expand general knowledge and formulate scientific theories.',
                'options' => [
                    ['label' => 'a', 'text' => 'Applied research', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Fundamental research', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Descriptive research', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Survey research', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All are basic objectives of an effective facility layout design EXCEPT:',
                'answer' => 'Rising production delay',
                'explanation' => 'Efficient facility layouts aim to reduce bottlenecks and operational delays.',
                'options' => [
                    ['label' => 'a', 'text' => 'Rising production delay', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Efficient utilization of labor', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Shortening production cycle', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Minimizing materials handling cost', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In data measurement scale classification, the weight and age of the respondents are categorized under which scale of measurement?',
                'answer' => 'Ratio scale',
                'explanation' => 'Age and weight possess constant interval units and a true zero point, making them ratio-level variables.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ratio scale', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Interval Level', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Ordinal scale', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nominal scale', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A resource-based project like a cement plant or a steel mill should be located close to the source of the basic material. In this case, the project location decision is based on:',
                'answer' => 'Proximity to raw materials',
                'explanation' => 'Resource-heavy operations locate near bulk input sources to manage transportation costs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Proximity to markets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Governmental policies', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Proximity to raw materials', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Availability of infrastructure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is NOT considered as a characteristic of functional conflict?',
                'answer' => 'Due to conflict, job stress, burnout, and dissatisfaction increased. As a result of conflict, organizational decision making is improved',
                'explanation' => 'Burnout and stress are characteristics of dysfunctional conflict.',
                'options' => [
                    ['label' => 'a', 'text' => 'Conflict that stimulates innovation, creativity, and growth', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Due to conflict, individual and group performance is enhanced', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Due to conflict, job stress, burnout, and dissatisfaction increased. As a result of conflict, organizational decision making is improved', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT a component of operations support systems?',
                'answer' => 'Executive information system',
                'explanation' => 'Executive Information Systems serve strategic management, whereas transaction processing and process controls support operations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Process controlling system', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Transaction processing system', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Executive information system', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Enterprise collaboration system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A hotel guest buying "rest & sleep" is an example of:',
                'answer' => 'Core product',
                'explanation' => 'Represents the fundamental problem-solving benefit the consumer buys ("sleep and rest").',
                'options' => [
                    ['label' => 'a', 'text' => 'Actual product', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Augmented product', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Additional product', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Core product', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'All are true statements regarding consumer goods EXCEPT:',
                'answer' => 'They are expensive and demand strong advertising',
                'explanation' => 'Convenience goods are low-cost items requiring minimal deliberation rather than high-value investments.',
                'options' => [
                    ['label' => 'a', 'text' => 'They are non-durable and consumable goods', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Consumers exert minimum shopping effort', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'They are available in a number of convenient locations', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'They are expensive and demand strong advertising', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Among the most basic concepts underlying marketing management, which implies desire of potential customers shaped by value and culture of a person?',
                'answer' => 'Want',
                'explanation' => 'A basic human need shaped by culture and individual personality becomes a specific want.',
                'options' => [
                    ['label' => 'a', 'text' => 'Want', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Need', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Buying', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Demand', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Among the following statements regarding hypothesis testing, which one is FALSE?',
                'answer' => 'The probability of making Type II error is known as α',
                'explanation' => 'α represents the probability of committing a Type I error (β represents Type II error).',
                'options' => [
                    ['label' => 'a', 'text' => 'The probability of making Type II error is known as α', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Type I error occurs when the null hypothesis is rejected when it is true', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Type II error occurs when we fail to reject the null hypothesis that is not true', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rejection of the null hypothesis implies an acceptance of alternative hypothesis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is NOT true about culture and diversity?',
                'answer' => 'Understanding manners and customs is not mandatory for a given work environment',
                'explanation' => 'Cross-cultural awareness and understanding local customs are essential for effective teamwork and management.',
                'options' => [
                    ['label' => 'a', 'text' => 'Understanding manners and customs is not mandatory for a given work environment', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Each organization has its own written or unwritten code of conduct', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Certain work groups do have their own subculture which is shared by all the members', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Work groups have to conform to the standards imposed in the organizations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'As processes of searching new things, which one of the following is incorrect about research?',
                'answer' => 'Subjective',
                'explanation' => 'Rigorous academic research relies on objective, systematic, and empirical evaluation rather than personal bias.',
                'options' => [
                    ['label' => 'a', 'text' => 'Scientific', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Objective', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Subjective', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Systematic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From a firm\'s strategy, which one of the following focuses on adaptability in product design and output, utilizing general-purpose machinery and multi-skilled workers?',
                'answer' => 'Flexibility',
                'explanation' => 'Operational flexibility relies on versatile equipment and multi-skilled staff to adapt product output.',
                'options' => [
                    ['label' => 'a', 'text' => 'Delivery', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Flexibility', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Quality', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Speed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'From the types of employee separations, which focuses on temporary removal of an employee from the payroll of the organization due to circumstances beyond the control of the employer?',
                'answer' => 'Layoff',
                'explanation' => 'A temporary suspension of employment driven by business downturns or external operational constraints.',
                'options' => [
                    ['label' => 'a', 'text' => 'Resignation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Layoff', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Suspension', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Retrenchment', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $qData) {
            $options = $qData['options'];
            
            $question = DB::table('questions')->insertGetId([
                'question_text' => $qData['question_text'],
                'answer' => $qData['answer'],
                'explanation' => $qData['explanation'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $question,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            foreach ($options as $opt) {
                DB::table('options')->insert([
                    'question_id' => $question,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

