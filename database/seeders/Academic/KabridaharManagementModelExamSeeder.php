<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KabridaharManagementModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10006;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam', 'slug' => 'exit-exam',
                'description' => 'University exit examinations', 'status' => 'active',
                'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $departmentId = DB::table('departments')->where('topic_name', 'Management')->whereNull('deleted_at')->value('id');
        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Management', 'college_id' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Kabridahar Management Model Exam',
            'category_id' => $categoryId,
            'department_id' => $departmentId,
            'total_time' => 180,
            'is_active' => 1,
            'created_by' => DB::table('users')->value('id') ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Idempotent: clean up existing questions for this exam
        $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('question_options')->whereIn('question_id', $oldQuestionIds)->delete();
        DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

        $createdBy = DB::table('users')->value('id') ?? 1;

        $questions = [
            // Q1
            [
                'question_text' => 'Which one of the following is not the role of entrepreneurs in economic development of one\'s country?',
                'answer' => 'Minimize Investor\'s Return',
                'explanation' => 'Entrepreneurs aim to maximize, not minimize, investor returns and overall economic growth.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Wealth Generation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Enhancing the Number of Enterprise', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Minimize Investor\'s Return', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Balanced Regional Development', 'is_correct' => 0],
                ]
            ],
            // Q2
            [
                'question_text' => '___________Is the case in which entrepreneurial person accepts an old idea from someone and then modifies it in some way to fit a potential customer\'s demand.',
                'answer' => 'Old Idea with Modification',
                'explanation' => 'Modifying existing concepts to better serve specific market needs is a common form of entrepreneurial innovation.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'New Idea', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Old Idea with Modification', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Old Idea', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Original Idea', 'is_correct' => 0],
                ]
            ],
            // Q3
            [
                'question_text' => 'All of the following are Economic or Control criteria to define small business except',
                'answer' => 'Volume of deposits',
                'explanation' => 'Volume of deposits is typically a banking-specific metric, not a standard small business definition criterion.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Market Share', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Independence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Geographical Area of Operation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Volume of deposits', 'is_correct' => 1],
                ]
            ],
            // Q4
            [
                'question_text' => 'Which one of the following are benefits of a registered Trademark under legal and regulatory frameworks for Entrepreneurs?',
                'answer' => 'All of the above',
                'explanation' => 'Federal registration provides legal protections, international application rights, and the right to use the registration notice.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It entitles Entrepreneurs to sue in federal court for trademark infringement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It provides a basis for filing trademark application in foreign countries', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It entitles Entrepreneurs to use the notice of registration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            // Q5
            [
                'question_text' => 'Which one of the following Marketing Philosophy believes that consumers will favor products that are widely available and low in cost?',
                'answer' => 'The Production Concept',
                'explanation' => 'The Production Concept assumes high production efficiency, low costs, and mass distribution drive demand.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The Product Concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The Production Concept', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The Marketing Concept', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Relationship Marketing Concept', 'is_correct' => 0],
                ]
            ],
            // Q6
            [
                'question_text' => 'All of the followings are advantages of Lease Financing except',
                'answer' => 'Double Taxation',
                'explanation' => 'Double taxation is generally considered a financial burden or disadvantage, not an advantage of leasing.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'High Profitability', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assured Regular Income', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Double Taxation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Recovery of Investment', 'is_correct' => 0],
                ]
            ],
            // Q7 — fixed: removed "7." prefix
            [
                'question_text' => '___________Is a growth strategy in which the firm seeks to achieve growth with existing Products in their current market segments, aiming to increase market share.',
                'answer' => 'Market penetration',
                'explanation' => 'Market penetration focuses on selling more of the same products to existing customers in current market segments.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Market penetration', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Diversification', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Market development', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Product development', 'is_correct' => 0],
                ]
            ],
            // Q8 — all options are valid strategy components; added "None of the above is NOT"
            [
                'question_text' => 'One of the following is not included in the definition of strategy?',
                'answer' => 'None of the above (all are included in strategy)',
                'explanation' => 'All listed items — broad objectives, path planning, long-term focus, and total picture — are core components of strategy. None is excluded.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Setting broad objectives that direct an enterprise towards its overall goal.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Planning the path (in general rather than specific terms) that will achieve these goals.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Stressing long-term rather than short-term objectives.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Dealing with the total picture rather than stressing individual activities.', 'is_correct' => 0],
                ]
            ],
            // Q9
            [
                'question_text' => 'Which one the following is distinguishing factor for service organization?',
                'answer' => 'Intangible output and immediate consumption (A & C)',
                'explanation' => 'Services are characterized by intangible outputs and immediate consumption by customers.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Conversion process yields an intangible output.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Low Degree of customer contact', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Outputs that customers consume immediately', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Both A and C', 'is_correct' => 1],
                ]
            ],
            // Q10
            [
                'question_text' => 'Which one of the following is not true about product screening?',
                'answer' => 'If there is no potential size of the market for the proposed new product, the idea will be selected.',
                'explanation' => 'An idea with no market potential should be rejected during screening, not selected.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'The proposed product idea will be selected if it matches existing resource of the company.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The effort needed to develop a market for the product is considered', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'If there is no potential size of the market for the proposed new product, the idea will be selected.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'The proposed new product will be selected if existing labor skills could make the product', 'is_correct' => 0],
                ]
            ],
            // Q11
            [
                'question_text' => 'Which one of the following capacity adjustment strategy is used when superior customer service is important?',
                'answer' => 'Level Production',
                'explanation' => 'Level production maintains stable output, which helps ensure consistent availability and service quality despite demand fluctuations.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Chase Demand', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Peak Demand', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Level Production', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Subcontracting', 'is_correct' => 0],
                ]
            ],
            // Q12
            [
                'question_text' => 'Which of the following stage of product design process Prototypes are built and tested?',
                'answer' => 'Preliminary Design and Testing',
                'explanation' => 'Preliminary design and testing involves creating and evaluating prototypes before finalization.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Preliminary Design and Testing', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Final Design', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Product Screening', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Idea Development', 'is_correct' => 0],
                ]
            ],
            // Q13 — fixed: removed "13." prefix
            [
                'question_text' => '__________is non-manufacturing operations which transform a set of inputs into a set of outputs that are not tangible',
                'answer' => 'Service Operation',
                'explanation' => 'Service operations are defined by intangible transformation processes.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Manufacturing operation', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Merchandising operation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Service Operation', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            // Q14
            [
                'question_text' => 'National Bicycle Industrial Company fits bicycles to exact customer measurements. Bicycle manufacturers typically offer customers a choice among 20 or 30 different models. National offers 11,231,862 variations and delivers within two weeks at costs only 10% above standard models. Which core competency is discussed?',
                'answer' => 'Competing on Flexibility',
                'explanation' => 'Offering massive customization (variations) demonstrates a competitive advantage in flexibility.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Competing on Cost', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Competing on Flexibility', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Competing on Quality', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Competing on Speed', 'is_correct' => 0],
                ]
            ],
            // Q15
            [
                'question_text' => 'Which one of the following is not come under the purview of project',
                'answer' => 'Maintenance of highway',
                'explanation' => 'Highway maintenance is an ongoing operational task, not a temporary project with a defined beginning and end.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Maintenance of highway', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Construction of a building', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Great Renaissance dam', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Designing a new transportation vehicle', 'is_correct' => 0],
                ]
            ],
            // Q16
            [
                'question_text' => 'Among the following which one is considered as micro sources of project ideas',
                'answer' => 'Financial institutions',
                'explanation' => 'Financial institutions are considered micro sources as they directly interact with entrepreneurs and business proposals.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Regional governments', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Federal governments', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'International development agencies', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Financial institutions', 'is_correct' => 1],
                ]
            ],
            // Q17
            [
                'question_text' => 'Among the following which one critically examines economic and environmental factors affecting projects?',
                'answer' => 'Project Preparation',
                'explanation' => 'Project Preparation (or Feasibility Study) involves deep analysis of all environmental and economic factors.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Project Planning', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Project Controlling', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Project identification', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Project Preparation', 'is_correct' => 1],
                ]
            ],
            // Q18
            [
                'question_text' => 'Which project control technique used for any type of projects where there is an interdependent activity?',
                'answer' => 'Critical path method',
                'explanation' => 'The Critical Path Method (CPM) is specifically designed to manage sequences of interdependent activities.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Critical path method', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Control Chart', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Gantt Chart', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Critical Ratios', 'is_correct' => 0],
                ]
            ],
            // Q19
            [
                'question_text' => 'Which type of loan is paid off over an extended period of time?',
                'answer' => 'Long-term loan',
                'explanation' => 'Long-term loans are specifically structured for repayment over extended timeframes.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Medium-term loan', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Long-term loan', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Equity', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Short-term loans', 'is_correct' => 0],
                ]
            ],
            // Q20
            [
                'question_text' => 'All are qualities of effective leader EXCEPT',
                'answer' => 'Arrogance',
                'explanation' => 'Arrogance is a destructive trait that hinders effective leadership.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Creativity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Communicator', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Visionary', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Arrogance', 'is_correct' => 1],
                ]
            ],
            // Q21
            [
                'question_text' => 'Which one is true about democratic leadership styles?',
                'answer' => 'It is preferable when employees\' assistance is needed',
                'explanation' => 'Democratic leadership thrives on participation and input from team members.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It is best when there is pressure of time', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It is best when there is a crisis or an emergency situation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It is preferable when employees\' assistance is needed', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'It is preferable when employees are highly experienced', 'is_correct' => 0],
                ]
            ],
            // Q22
            [
                'question_text' => 'On 6 February 2023, 7.8 Magnitude earthquakes hit southern and central Turkey and northern and western Syria. Thus, it causes much causality. Many people died, wounded and displaced. From this sentence, what leadership style is used to rescue life of the victims?',
                'answer' => 'Autocratic',
                'explanation' => 'Emergency situations require decisive, directive, and rapid decision-making, which is characteristic of the Autocratic style.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Situational', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Autocratic', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Democratic', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Laissez Faire', 'is_correct' => 0],
                ]
            ],
            // Q23
            [
                'question_text' => 'Which one is not true about evolutionary change?',
                'answer' => 'Widely focused',
                'explanation' => 'Evolutionary change is typically incremental, gradual, and narrowly focused, not widely focused.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Gradual', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Incremental', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Narrowly focused', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Widely focused', 'is_correct' => 1],
                ]
            ],
            // Q24
            [
                'question_text' => 'Which one of the following is a performance metric used to identify, improve, and control a business\'s various functions and resulting outcomes?',
                'answer' => 'Balanced scorecard (BSC)',
                'explanation' => 'The Balanced Scorecard is a strategic management tool used to monitor and manage performance across various functions.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Balanced scorecard (BSC)', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Kaizen', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Business process reengineering', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Planned change', 'is_correct' => 0],
                ]
            ],
            // Q25
            [
                'question_text' => 'Afomiya and Ruhama are leading the design of a new product. They are having difficulties, as Afomiya wants to include a specific set of colors. Ruhama wants to include a different set of features. From conflict management strategy which one these statements express?',
                'answer' => 'Compromising',
                'explanation' => 'They are balancing different preferences (colors vs. features), which implies compromising.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Avoiding', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Forcing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compromising', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Problem solving', 'is_correct' => 0],
                ]
            ],
            // Q26
            [
                'question_text' => 'Which quality of research shows that research should be supported by previous studies',
                'answer' => 'Empirical',
                'explanation' => 'Empirical research is rooted in observation and experience, often supported or challenged by prior studies.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Systematic', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Logical', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Replicable', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Empirical', 'is_correct' => 1],
                ]
            ],
            // Q27
            [
                'question_text' => 'Among the following which one of the following is invalid statement about hypothesis?',
                'answer' => 'Interrogative statements that can be empirically tested',
                'explanation' => 'Hypotheses are declarative statements, not interrogative questions.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Unproven proposition or possible solution for the problem', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Interrogative statements that can be empirically tested', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Statements that state relationship between variables', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It should be limited in scope and must be specific', 'is_correct' => 0],
                ]
            ],
            // Q28
            [
                'question_text' => 'Which part of proposal identifies some of the gaps in the existing body of knowledge?',
                'answer' => 'Statement of the problem',
                'explanation' => 'The "Statement of the Problem" focuses on explaining the gap or issue that the research intends to address.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Background of the study', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Statement of the problem', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Research questions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Objectives of the study', 'is_correct' => 0],
                ]
            ],
            // Q29
            [
                'question_text' => 'Suppose the researcher want to examine the effect of new teaching method on students\' performance. The researcher can divide students into two groups. Old teaching method will be given to one group and the new teaching method to another group. After treatment, the result is compared in both groups. What type of research design is most appropriate?',
                'answer' => 'Experimental design',
                'explanation' => 'Experimental design involves manipulating an independent variable (teaching method) to observe the effect on a dependent variable (performance).',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Descriptive design', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Exploratory design', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Experimental design', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Observational design', 'is_correct' => 0],
                ]
            ],
            // Q30
            [
                'question_text' => 'How difficult do you find learning about research method to be, what type of question is it?',
                'answer' => 'Open-ended',
                'explanation' => 'Open-ended questions allow for subjective, detailed responses rather than a fixed set of choices.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Open-ended', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Close-ended', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Unstructured Questions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Structured questions', 'is_correct' => 0],
                ]
            ],
            // Q31
            [
                'question_text' => 'Which data processing operation is most applicable for those studies with large volume of raw data',
                'answer' => 'Tabulation',
                'explanation' => 'Tabulation is the systematic arrangement of data in rows and columns, essential for processing large datasets.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Editing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Coding', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Classification', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Tabulation', 'is_correct' => 1],
                ]
            ],
            // Q32
            [
                'question_text' => 'Before writing final research report researcher should take into consideration the following concepts except',
                'answer' => 'Use longer paragraph',
                'explanation' => 'Research reports should be concise and clear; long, convoluted paragraphs hinder readability.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Purpose of the report', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Key readers of the report', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Limitation in writing report', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Use longer paragraph', 'is_correct' => 1],
                ]
            ],
            // Q33
            [
                'question_text' => 'Assume that, Kabridahar University will graduate students in 2015. In this graduation ceremony the president of the university invited to provide certificate for those students who registered higher result in their three years stay. What type of managerial role the president exhibited?',
                'answer' => 'Figurehead role',
                'explanation' => 'Awarding certificates as a representative of the institution is a ceremonial, figurehead role.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Leader role', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Figurehead role', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Spokesperson role', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Monitor role', 'is_correct' => 0],
                ]
            ],
            // Q34
            [
                'question_text' => 'In which type of decision making manager faced with dilemma of choosing?',
                'answer' => 'All of the above',
                'explanation' => 'Managers face challenges and choices in all these decision-making conditions.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Decision making under uncertainty', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Decision making under risk', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Decision making under certainty', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            // Q35
            [
                'question_text' => 'The statement that explains the primary purpose of the organization and why the organization exists is the ______.',
                'answer' => 'Mission statement',
                'explanation' => 'The Mission Statement encapsulates the fundamental reason for an organization\'s existence.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Budget', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Strategic plan', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mission statement', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Operational plan', 'is_correct' => 0],
                ]
            ],
            // Q36
            [
                'question_text' => 'Formal organization places more emphasis on people and their relationship.',
                'answer' => 'False',
                'explanation' => 'Formal organizations emphasize structure, hierarchy, and policies over informal human relationships.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'True', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'False', 'is_correct' => 1],
                ]
            ],
            // Q37
            [
                'question_text' => '________is the termination of ceasing of the relationship between organization and employee.',
                'answer' => 'Separation',
                'explanation' => 'Employee separation is the formal term for ending the employment relationship.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Promotion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Recruitment', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Demotion', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Separation', 'is_correct' => 1],
                ]
            ],
            // Q38
            [
                'question_text' => 'Which one is characteristic of the authoritarian leadership?',
                'answer' => 'A leader tells people what to do',
                'explanation' => 'Authoritarian leadership is characterized by top-down direction and control.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A leader tells people what to do', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'A leader depends less on Authority and more on people', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Leader accepts power and knowledge of the team member', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The team member tells the leader what to do', 'is_correct' => 0],
                ]
            ],
            // Q39
            [
                'question_text' => '________ is the process of regulating organizational activities so that actual performance conforms to expected organizational standard and goals.',
                'answer' => 'Controlling',
                'explanation' => 'Controlling involves monitoring performance against standards and taking necessary corrective actions.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Leading', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Controlling', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Directing', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Planning', 'is_correct' => 0],
                ]
            ],
            // Q40
            [
                'question_text' => '_____________Shortsightedness or nearsightedness of marketer.',
                'answer' => 'Marketing Myopia',
                'explanation' => 'Marketing Myopia occurs when marketers focus too much on the product rather than on customer needs.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Production concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Selling concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Societal marketing concept', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Marketing Myopia', 'is_correct' => 1],
                ]
            ],
            // Q41
            [
                'question_text' => 'Which one of the following is true about internal environment?',
                'answer' => 'Internal environment includes variables only Strength and Weakness',
                'explanation' => 'The internal environment is defined by an organization\'s internal Strengths and Weaknesses.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Internal environment includes variables only Strength and Weakness', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Internal environment consists of all factors such as SWOT analysis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Internal environment is uncontrollable compared to external environment', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Internal environment includes variables only opportunity and threat', 'is_correct' => 0],
                ]
            ],
            // Q42
            [
                'question_text' => 'Which one of the following is false about social classes?',
                'answer' => 'Social classes include nationalities, religions, racial groups, and geographical regions.',
                'explanation' => 'Nationalities, religions, and racial groups are distinct from economic-based social classes.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Social classes include nationalities, religions, racial groups, and geographical regions.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Social classes differ in their dresses, speech patterns, and recreational preferences', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Social classes are hierarchically ordered and whose members share similar values, interests, and behavior', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Social classes reflect income, occupation, education, and area of residence.', 'is_correct' => 0],
                ]
            ],
            // Q43
            [
                'question_text' => 'In which target market selection the firm concentrates on serving many needs of a particular customer group?',
                'answer' => 'Market Specialization',
                'explanation' => 'Market specialization focuses on meeting various needs of one specific customer group.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Single segment concentration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Selective Specialization', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Product specialization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Market Specialization', 'is_correct' => 1],
                ]
            ],
            // Q44
            [
                'question_text' => 'In Market-Skimming Pricing company set a low initial price in order to penetrate the market.',
                'answer' => 'False',
                'explanation' => 'Market skimming involves setting a high initial price, not a low one.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'True', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'False', 'is_correct' => 1],
                ]
            ],
            // Q45
            [
                'question_text' => 'Which one of the following is true about maturity stage in product life cycle?',
                'answer' => 'Reduction in prices may occur in this stage.',
                'explanation' => 'In the maturity stage, intense competition often leads to price reductions to maintain market share.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Profits decline, in some cases actually becoming negative', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Sales volume increases very rapidly', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reduction in prices may occur in this stage.', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'High amount of money is placed in advertisement', 'is_correct' => 0],
                ]
            ],
            // Q46
            [
                'question_text' => 'The concept of marketing which has an outside in perspective of marketing is _____.',
                'answer' => 'Marketing concept',
                'explanation' => 'The Marketing Concept starts with customer needs (outside-in) rather than the product (inside-out).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Selling Concept', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Societal marketing concept', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Marketing concept', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Product concept', 'is_correct' => 0],
                ]
            ],
            // Q47
            [
                'question_text' => 'Which type of products has unique characteristics or brand identification for which a significant group?',
                'answer' => 'Specialty product',
                'explanation' => 'Specialty products have unique features or branding that compel consumers to seek them out specifically.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Shopping product', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Convenience product', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Specialty product', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Unsought product', 'is_correct' => 0],
                ]
            ],
            // Q48
            [
                'question_text' => '-----is the government restriction on the amounts of a particular product that can be imported into a country',
                'answer' => 'Quota',
                'explanation' => 'Quotas are explicit limits on the physical quantity of goods imported.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Tariff', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Quota', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Tax', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'VAT', 'is_correct' => 0],
                ]
            ],
            // Q49
            [
                'question_text' => '-------is international marketing agreement between two parties to use a manufacturing process, trade mark and patent of other company for a fee or royalty.',
                'answer' => 'Licensing',
                'explanation' => 'Licensing allows one party to use another\'s intellectual property for a fee.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Joint venture', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Contract', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Franchising', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Licensing', 'is_correct' => 1],
                ]
            ],
            // Q50
            [
                'question_text' => '-------One of a political environment risk that is the process of a government\'s taking ownership of a property without compensation.',
                'answer' => 'Confiscation',
                'explanation' => 'Confiscation is the seizure of private property without compensation.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Confiscation', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Expropriation', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Nationalization', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            // Q51 — fixed: was only 3 options, now 4
            [
                'question_text' => 'A marketing price strategy which is setting premium price for a product is---------',
                'answer' => 'Skimming pricing strategy',
                'explanation' => 'Skimming strategy sets high prices early to capture high-value market segments.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Skimming pricing strategy', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Penetration pricing strategy', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Price Escalation', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Cost-plus pricing', 'is_correct' => 0],
                ]
            ],
            // Q52
            [
                'question_text' => 'Which one of the following is unbranded or undifferentiated commodity?',
                'answer' => 'Agricultural product',
                'explanation' => 'Many raw agricultural commodities are unbranded and undifferentiated.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Manufacturing', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Textile product', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Agricultural product', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            // Q53
            [
                'question_text' => 'One of the following is used to differentiate our product from another product in international market',
                'answer' => 'Brand',
                'explanation' => 'Branding is the fundamental tool for creating product differentiation.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Promotion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Distribution', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Brand', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q54 — fixed: was only 3 options, now 4
            [
                'question_text' => 'A process of Addressing the product for the final Customer is called--------',
                'answer' => 'Distribution',
                'explanation' => 'Distribution (or placement) focuses on getting products to the final consumer.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Promotion', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Pricing', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Distribution', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Product', 'is_correct' => 0],
                ]
            ],
            // Q55
            [
                'question_text' => '______is a scientist who published the principle of scientific management and understanding that as workers are lazy beings; motivated primarily by money as a result he advised to focus on monetary incentives.',
                'answer' => 'F. Taylor',
                'explanation' => 'Frederick Taylor focused on efficiency through scientific management and monetary motivation.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'E. Mayo', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'F. Taylor', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'H. Fayol', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mary Follett', 'is_correct' => 0],
                ]
            ],
            // Q56
            [
                'question_text' => 'The power based on an acknowledgement of others\' professional skills and knowledge\'s (i.e. physician, psychologists, medicians ...) is___.',
                'answer' => 'Expert power',
                'explanation' => 'Expert power is derived from possessing specialized knowledge or skill.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Legitimate power', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Referent power', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Expert power', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Coercive power', 'is_correct' => 0],
                ]
            ],
            // Q57
            [
                'question_text' => 'Which one is not describe characteristics of organizational culture?',
                'answer' => 'Risk aversion',
                'explanation' => 'Risk aversion is generally considered a behavioral outcome, not a defining characteristic of organizational culture.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Risk aversion', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Aggressiveness', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Outcome oriented', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Stability', 'is_correct' => 0],
                ]
            ],
            // Q58
            [
                'question_text' => 'Among the following one refers the degree to which an employee identifies himself with the organizational goals and wishes to maintain membership in the organization.',
                'answer' => 'Organizational commitment',
                'explanation' => 'Organizational commitment measures an employee\'s dedication and desire to remain with the company.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Job involvement', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Organizational commitment', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Job satisfaction', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q59
            [
                'question_text' => 'The theory which explains as, A satisfied need is no longer a need, Once that need is satisfied, the next level need becomes stronger, and justifies the reason that why people have different needs at different times is:',
                'answer' => 'Maslow\'s hierarchy of needs theory',
                'explanation' => 'Maslow\'s theory posits that needs are hierarchical and only unsatisfied needs motivate behavior.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'McClelland\'s theory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Alderfer\'s ERG theory', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Maslow\'s hierarchy of needs theory', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Herzberg\'s two factor theory', 'is_correct' => 0],
                ]
            ],
            // Q60 — fixed: marked option b as correct
            [
                'question_text' => 'Which one of the following is true about the relationship between cohesiveness, Performance Norms and Productivity?',
                'answer' => 'If cohesiveness is high and performance norms are low, productivity will be low.',
                'explanation' => 'When group cohesiveness is high but performance norms are low, members reinforce low performance, resulting in low productivity.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'A cohesive group will be more productive than a less cohesive group.', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If cohesiveness is high and performance norms are low, productivity will be low.', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'If cohesiveness is low and performance norms are high, productivity will increase.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'When performance norms and cohesiveness are low, productivity will fall.', 'is_correct' => 0],
                ]
            ],
            // Q61
            [
                'question_text' => 'Among the following one recognizes that there is no one best way to manage people in an organization and no single set of simple principles that can be applied universally.',
                'answer' => 'Contingency theory',
                'explanation' => 'Contingency theory asserts that management practices must adapt to the specific situation.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Behavioral management theory', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Administrative theory', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Contingency theory', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Scientific management theory', 'is_correct' => 0],
                ]
            ],
            // Q62
            [
                'question_text' => 'Which of the following denotes the formal lines of authority in an organization?',
                'answer' => 'Organizational structure',
                'explanation' => 'Organizational structure maps out formal reporting lines and authority.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Organizational design', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Organizational structure', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Organizational chart', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Job design', 'is_correct' => 0],
                ]
            ],
            // Q63
            [
                'question_text' => 'All are true statements except:',
                'answer' => 'All numerical facts are statistics',
                'explanation' => 'Not all numerical facts (e.g., a single age or a telephone number) are "statistics," which imply an aggregate analysis of facts.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Statistics refers to the aggregate of numerically expressed facts', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'All numerical facts are statistics', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Secondary data\'s gathered from published and unpublished sources or files', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All statistics are numerical facts.', 'is_correct' => 0],
                ]
            ],
            // Q64
            [
                'question_text' => 'The distribution which used as a distribution of rare events, such as: Number of misprints, natural disasters like earthquake, flooding, and accidents can be described as:',
                'answer' => 'Poisson distribution',
                'explanation' => 'The Poisson distribution is standard for modeling the frequency of rare, independent events over time or space.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Binomial distribution', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Poisson distribution', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Normal distribution', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            // Q65
            [
                'question_text' => 'Two events which cannot happen at the same time can be described as:',
                'answer' => 'Mutually exclusive events',
                'explanation' => 'Mutually exclusive events cannot occur simultaneously.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Complementary events', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Mutually inclusive events', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Mutually exclusive events', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            // Q66
            [
                'question_text' => 'If the probability that a research project will be well planned is 0.60 and the probability that it will be well planned and well executed is 0.54, what is the probability that it will be well executed given that it is well planned?',
                'answer' => '0.9',
                'explanation' => 'P(Executed|Planned) = P(Planned and Executed) / P(Planned) = 0.54 / 0.60 = 0.9.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.9', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '0.8', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '0.7', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0.6', 'is_correct' => 0],
                ]
            ],
            // Q67 — fixed: reconstructed mode/median question with proper options
            [
                'question_text' => 'For the numbers given (6, 3, 6, 4, 2) what is the mode and median of the distribution respectively.',
                'answer' => 'Mode = 6, Median = 4',
                'explanation' => 'Ordered data: (2, 3, 4, 6, 6). Mode = 6 (most frequent). Median = 4 (middle value of 5 observations).',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '6 & 4', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '4 & 3.5', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '3.5 & 6', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '3.5 & 4', 'is_correct' => 0],
                ]
            ],
            // Q68
            [
                'question_text' => 'Due to frauds, fertilizer sacks are not always filled to capacity. The fertilizer announces that its sacks hold on average 50 kg of fertilizer with standard deviation of 15 kgs. If a random sample of 25 sacks was taken from the store. Then, find the probability of observing a mean fill is between 40 kg and 45 kg.',
                'answer' => '17%',
                'explanation' => 'SE = 15/√25 = 3. Z1 = (40-50)/3 = -3.33. Z2 = (45-50)/3 = -1.67. P(-3.33 < Z < -1.67) ≈ 17%.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '95.21%', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '17%', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '57.34%', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '49.96%', 'is_correct' => 0],
                ]
            ],
            // Q69
            [
                'question_text' => 'The library officer wanted to conduct a survey. Mean daily user is 2000 with σ=70. Sample of 80 students shows mean = 1750. α=0.05, Z(0.05)=1.96. What is your decision?',
                'answer' => 'Rejects null hypothesis',
                'explanation' => 'Z = (1750 - 2000) / (70/√80) = -250/7.82 = -31.9. Since |-31.9| > 1.96, reject H0.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Rejects null hypothesis', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Reject alternative hypothesis', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Fail to accept alternative hypothesis', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Unknown', 'is_correct' => 0],
                ]
            ],
            // Q70 — fixed: was single concatenated option, now 4 separate
            [
                'question_text' => 'A die is thrown 90 times and obtained the following results. What is the chi-square value at 5% significance level?',
                'answer' => '11',
                'explanation' => 'Expected frequency E = 90/6 = 15. Chi-sq = Σ(O-E)²/E = (16-15)²/15 + (20-15)²/15 + ... + (28-15)²/15 = 11.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '9', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '11', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '32', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '22', 'is_correct' => 0],
                ]
            ],
            // Q71
            [
                'question_text' => 'If the value of calculated R, in coefficient of correlation gives 0.784, in sales and expense study, what the value implies?',
                'answer' => 'It indicates a high degree of positive correlation between sales and expenses',
                'explanation' => 'R = 0.784 is a strong positive correlation (close to +1).',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It indicates a high degree of positive correlation between sales and expenses', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'It indicates a high degree of negative correlation between sales and expenses', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It indicates a zero degree of correlation between sales and expenses', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It indicates a medium degree of positive correlation between sales and expenses', 'is_correct' => 0],
                ]
            ],
            // Q72
            [
                'question_text' => 'Which is a true statement about development of internal factor evaluation matrix?',
                'answer' => 'It includes strengths and weaknesses',
                'explanation' => 'IFE matrix evaluates internal factors: Strengths and Weaknesses.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It includes opportunities and threats', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It includes strengths and weaknesses', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Both strengths and weaknesses can receive ratings of 3&4', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'The first task is listing key external factors', 'is_correct' => 0],
                ]
            ],
            // Q73
            [
                'question_text' => 'Assume the firm\'s suppliers are unreliable and too costly, which of the following strategies should be appropriate for the firm?',
                'answer' => 'Backward integration',
                'explanation' => 'Backward integration involves taking control of supply sources to reduce unreliability and costs.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Forward integration', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Backward integration', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Horizontal integration', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Market penetration', 'is_correct' => 0],
                ]
            ],
            // Q74
            [
                'question_text' => 'Which one of the following is correct statement about corporate level strategic decision making?',
                'answer' => 'Is costly to take, involve high risk and has large profit potential.',
                'explanation' => 'Corporate strategies are expensive, high-risk, but crucial for long-term growth and large profit potential.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Is costly to take, involve high risk and has large profit potential.', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Is costly to take, involve low risk and have large profit potential.', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Is costly to take, involve high risk and have low profit potential.', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Is cheaper to take, involve low risk and have large profit potential.', 'is_correct' => 0],
                ]
            ],
            // Q75 — fixed: was single concatenated option
            [
                'question_text' => 'The reason for existence of any organization is explained by its:',
                'answer' => 'Mission',
                'explanation' => 'The Mission statement defines why the organization exists.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Strategy', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Vision', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Policies', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Mission', 'is_correct' => 1],
                ]
            ],
            // Q76 — fixed: was single concatenated option
            [
                'question_text' => '_________Focuses on tactical decisions and the decision affects a specific business function.',
                'answer' => 'Evaluation',
                'explanation' => 'Tactical evaluations often assess specific functional performance.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Reengineering', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Restructuring', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strategic', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Evaluation', 'is_correct' => 1],
                ]
            ],
            // Q77
            [
                'question_text' => 'The first step in strategic control and evaluation process is:',
                'answer' => 'Establish standards and targets',
                'explanation' => 'Control begins by defining what constitutes successful performance (standards/targets).',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Establish standards and targets', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Create measuring and monitoring systems', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Compare actual performance to expected targets', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Evaluate results and take corrective action if necessary', 'is_correct' => 0],
                ]
            ],
            // Q78 — fixed: was single concatenated option
            [
                'question_text' => 'Which one of the following is internal environment of human resource management?',
                'answer' => 'Organizational culture',
                'explanation' => 'Organizational culture is an internal factor affecting how HR operates.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Economic forces', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Technological forces', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Organizational culture', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'Political forces', 'is_correct' => 0],
                ]
            ],
            // Q79 — fixed: was single concatenated option
            [
                'question_text' => 'Which one of the following is true about job specification?',
                'answer' => 'Qualifications',
                'explanation' => 'Job specifications detail the human qualifications (skills, experience) needed to perform a job.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Major duties performed', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Qualifications', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Working conditions', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Background of the organization', 'is_correct' => 0],
                ]
            ],
            // Q80
            [
                'question_text' => 'Which one of the following is false about training and development?',
                'answer' => 'It discourage employees for future assignments',
                'explanation' => 'Training and development is designed to encourage and prepare employees, not discourage them.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'It establishes a sound relationship between the workers with the job', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'It upgrades skills and prevents obsolescence', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'It develops healthy, constructive attitudes', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It discourage employees for future assignments', 'is_correct' => 1],
                ]
            ],
            // Q81
            [
                'question_text' => '____Seeks mutual gains in areas of common interest with a problem solving approach from the parties involved',
                'answer' => 'Integrative bargaining',
                'explanation' => 'Integrative bargaining ("win-win") seeks mutual gains rather than just dividing fixed resources.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Integrative bargaining', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Distributive bargaining', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Procedural agreements', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Substantive agreements', 'is_correct' => 0],
                ]
            ],
            // Q82 — fixed: was single concatenated option
            [
                'question_text' => 'Which one of the selection steps is the most critical and needs high attention?',
                'answer' => 'Selection decision',
                'explanation' => 'The final selection decision is the most critical step in hiring.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Physical examination', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Selection decision', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Reference and background check', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Orientation', 'is_correct' => 0],
                ]
            ],
            // Q83
            [
                'question_text' => 'Which of these is the purpose of recruitment?',
                'answer' => 'Help increase the success rate of the selection process by reducing the number of clearly under qualified or over qualified job applicants',
                'explanation' => 'Effective recruitment attracts qualified applicants, which improves the success rate of the subsequent selection process.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Make sure that there is match between cost and benefit', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Help increase the success rate of the selection process by reducing the number of clearly under qualified or over qualified job applicants', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Help the organization to build more culturally diverse human resource', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'To encourage applicants to apply regardless of qualification', 'is_correct' => 0],
                ]
            ],
            // Q84 — fixed: was single concatenated option
            [
                'question_text' => 'What should organizations NOT do if they found out that performance is under the expected or the standard?',
                'answer' => 'Avoid measuring performance permanently',
                'explanation' => 'Ceasing performance measurement permanently prevents future improvement and control.',
                'bloom_level' => 'Analyze',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Review the standard', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Assign employee to a job related to his/her work experience', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Review compensation policy', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Avoid measuring performance permanently', 'is_correct' => 1],
                ]
            ],
            // Q85
            [
                'question_text' => 'Which one of the following is the advantage of seniority based promotion',
                'answer' => 'The management will have a known man of good performance in a higher position than take a risk in bringing in an unknown outsider',
                'explanation' => 'Promotion based on seniority leverages known performance and reduces the risk associated with hiring unknown external candidates.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'This system is much more economical than open market recruitment', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'The management will have a known man of good performance in a higher position than take a risk in bringing in an unknown outsider', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'The worth of an individual is not appreciated and given due recognition', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'It encourages an employee to work hard to get an opportunity for advancement', 'is_correct' => 0],
                ]
            ],
            // Q86 — fixed: was single concatenated option
            [
                'question_text' => '------- is the operational activity of a business that is responsible for obtaining and effectively utilizing the funds necessary for efficient operations',
                'answer' => 'Financial management',
                'explanation' => 'Financial management focuses on managing an organization\'s funds.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Operations management', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Financial management', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Operations research', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Strategic management', 'is_correct' => 0],
                ]
            ],
            // Q87 — fixed: was single concatenated option
            [
                'question_text' => 'Suppose Mr. Dereje has Birr 1,000 today and he deposits it with a bank, which pays 8% compound interest for a period of 5 years. What is the total money he receives after 5 years?',
                'answer' => '1,469',
                'explanation' => 'FV = 1000 × (1 + 0.08)^5 = 1000 × 1.469 = 1,469.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1,469', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => '2,000', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '1,100', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '1,869', 'is_correct' => 0],
                ]
            ],
            // Q88
            [
                'question_text' => 'Which one is false about investment decisions in case of net present value (NPV)',
                'answer' => 'Accept the project if the NPV is negative',
                'explanation' => 'A negative NPV means the investment will destroy value, so it should be rejected.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Accept the project if the NPV is positive', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'If the NPV is zero the decision may need to be informed by other criteria', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Reject the project if the NPV is less than zero or negative', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Accept the project if the NPV is negative', 'is_correct' => 1],
                ]
            ],
            // Q89 — fixed: was single concatenated option
            [
                'question_text' => 'A 10% bond of Birr 1,000 issued with a maturity of five years at par. The discounted rate of marketing 10% and the interest is paid annually. What would be the bond value?',
                'answer' => '1,000',
                'explanation' => 'Since the coupon rate (10%) equals the discount rate (10%), the bond value equals its face value (par) = 1,000.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '999', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1,010', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => '879', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '1,000', 'is_correct' => 1],
                ]
            ],
            // Q90 — fixed: was single concatenated option
            [
                'question_text' => 'Company X has current assets of estimated Birr 80,000 and has debt of Birr 65,000 from bank. What is the current ratio of the company?',
                'answer' => '1.23',
                'explanation' => 'Current Ratio = Current Assets / Current Liabilities = 80,000 / 65,000 = 1.23.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '0.81', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '1.23', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '3.12', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '0.67', 'is_correct' => 0],
                ]
            ],
            // Q91 — fixed: was single concatenated option
            [
                'question_text' => 'In which type of model the operations research analyst assumes complete certainty about the variables, the available resources and expects?',
                'answer' => 'Deterministic Models',
                'explanation' => 'Deterministic models operate on the assumption that all data is known with complete certainty.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Probabilistic model', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Descriptive model', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Prescriptive models', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Deterministic Models', 'is_correct' => 1],
                ]
            ],
            // Q92 — fixed: was single concatenated option
            [
                'question_text' => 'Which one of the following is not assumption of linear programming model?',
                'answer' => 'None of the above (all are LP assumptions)',
                'explanation' => 'Linearity, Divisibility, Certainty, and Non-negativity are ALL standard assumptions of LP. None is incorrect.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Linearity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Divisibility', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Certainty', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Non-negativity', 'is_correct' => 0],
                ]
            ],
            // Q93 — fixed: was single concatenated option
            [
                'question_text' => 'How much should the firm produce to maximize profit? (Use Graphical method)',
                'answer' => 'X1 = 10 and X2 = 10',
                'explanation' => 'Intersection of X1+X2=20 and X1+2X2=30 gives X2=10, X1=10. Z = 5(10)+6(10) = 110. This is the optimal point.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'X1 = 10 and X2 = 10', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'X1 = 8 and X2 = 6', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'X1 = 6 and X2 = 8', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'X1 = 10 and X2 = 20', 'is_correct' => 0],
                ]
            ],
            // Q94 — fixed: was single concatenated option
            [
                'question_text' => 'In order to develop a model of a transportation problem, all these information are necessary except...',
                'answer' => 'Ratio',
                'explanation' => 'A ratio is not required to set up a basic transportation model (which only needs Supply, Demand, and Unit Costs).',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Supply quantity', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Ratio', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Unit transportation cost', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Demand quantity', 'is_correct' => 0],
                ]
            ],
            // Q95 — fixed: was single concatenated option
            [
                'question_text' => 'Find the total cost by using Least cost method.',
                'answer' => '2,000',
                'explanation' => 'Least cost allocation: A2 (cost=2, qty=150) → A1 (cost=3, qty=100) → B1 (cost=7, qty=200). Total = 300+300+1400 = 2,000.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => '1,400', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => '2,000', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => '1,900', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => '2,100', 'is_correct' => 0],
                ]
            ],
            // Q96 — fixed: was single concatenated option
            [
                'question_text' => 'Which alternative will be selected if decision maker determine α = 0.3 through using Hurwitz criterion?',
                'answer' => 'Requires payoff matrix data (answer depends on specific payoff values)',
                'explanation' => 'Hurwitz criterion = α × Max + (1-α) × Min for each alternative. The selection depends on the specific payoff values in the decision matrix.',
                'bloom_level' => 'Apply',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Real estate', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Farming', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Hotel', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
            // Q97 — fixed: was single concatenated option
            [
                'question_text' => 'Which one of the following is true about the role of Information System in an Organization?',
                'answer' => 'All of the above',
                'explanation' => 'Information systems support all these critical organizational functions: operations, decision making, and competitive advantage.',
                'bloom_level' => 'Understand',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Business processes and operations', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Decision making by employees and managers', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Strategies for competitive advantage', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            // Q98
            [
                'question_text' => '__________________ involves dealing with information systems that support the business processes and operations in a business.',
                'answer' => 'Support Business Processes',
                'explanation' => 'This directly describes support for business processes.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Support Decision Making', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Support Competitive Advantage', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Support Business Processes', 'is_correct' => 1],
                    ['option_label' => 'd', 'option_text' => 'None', 'is_correct' => 0],
                ]
            ],
            // Q99 — fixed: was single concatenated option
            [
                'question_text' => '____________is a type of software system that helps organizations automate and manage core business processes for optimal performance.',
                'answer' => 'Enterprise resource planning',
                'explanation' => 'ERP systems are designed to integrate and automate core business processes across an organization.',
                'bloom_level' => 'Remember',
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Support Competitive Advantage', 'is_correct' => 0],
                    ['option_label' => 'b', 'option_text' => 'Enterprise resource planning', 'is_correct' => 1],
                    ['option_label' => 'c', 'option_text' => 'Information Technologies', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'All', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'bloom_level' => $q['bloom_level'] ?? null,
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!$questionId) {
                $this->command->error("Failed to insert question: " . $q['question_text']);
                continue;
            }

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

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Kabridahar Management Model Exam created with ' . count($questions) . ' questions.');
    }
}

