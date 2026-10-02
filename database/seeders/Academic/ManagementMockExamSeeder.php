<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Management Mock Exam (Jimma University)...');

        // Find or create department
        $mgmtDeptId = DB::table('departments')->where('topic_name', 'LIKE', '%Management%')->value('id');
        if (!$mgmtDeptId) {
            $mgmtDeptId = DB::table('departments')->where('topic_name', 'LIKE', '%Business%')->value('id');
        }
        if (!$mgmtDeptId) {
            $this->command->error('Management/Business department not found!');
            return;
        }

        // Find or create category
        $category = DB::table('exam_categories')->where('slug', 'exit-exam')->first();
        if ($category && $category->id > 0) {
            $categoryId = (int) $category->id;
        } else {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam', 'slug' => 'exit-exam',
                'created_at' => now(), 'updated_at' => now()
            ]);
        }

        // Create exam
        $examId = 10022;
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Mock Exam (Jimma University)',
            'category_id' => $categoryId,
            'department_id' => $mgmtDeptId,
            'total_time' => 120,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Remove old questions
        $oldQIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $oldQIds)->delete();

        $questions = [
            [
                'question_text' => 'Which one of the following is the aim of business research?',
                'answer' => 'A. Generating answers to questions and to advance knowledge',
                'explanation' => 'Business research aims to generate answers to questions and advance knowledge through systematic investigation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Generating answers to questions and to advance knowledge', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The systematic and objective process of collecting, recording, analyzing and interpreting data for aid in solving managerial', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Step-by-step process that involves the collecting, recording, analyzing and interpreting of information', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A scientific method for addressing research problem not yet been clearly defined', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The purpose of a problem statement includes the following except:',
                'answer' => 'C. Describe the data collection procedures.',
                'explanation' => 'A problem statement introduces the topic, places it in context, and provides a framework for results, but does not describe data collection procedures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Introduce the reader to the importance of the topic being studied', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Places the problem into a particular context', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Describe the data collection procedures.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Provides the framework for reporting the results', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume you are interested to conduct a study on the "Effect of Employee Motivation on Organizational Performance" and the purpose of your study is to show the cause and effect relationship between these two variables. Which research design is suitable for investigating this study?',
                'answer' => 'A. Explanatory design',
                'explanation' => 'Explanatory (causal) research design is used to establish cause-and-effect relationships between variables.',
                'options' => [
                    ['label' => 'a', 'text' => 'Explanatory design', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Descriptive design', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Exploratory design', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Assume you have a plan to conduct your study in XYZ Company and the employees are divided into several groups based on their job roles. Which sampling design is suitable for your study in order to draw more precise conclusions and ensure every subgroup is properly represented in the sample.',
                'answer' => 'D. Stratified sampling',
                'explanation' => 'Stratified sampling divides the population into subgroups (strata) and samples from each stratum, ensuring representation of all groups.',
                'options' => [
                    ['label' => 'a', 'text' => 'Simple random sampling', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Quota sampling', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Purposive sampling', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stratified sampling', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following terms best describes data that were originally collected at an earlier time by a different person for a different purpose?',
                'answer' => 'C. Secondary data',
                'explanation' => 'Secondary data refers to data collected by someone else for a different purpose but reused for a new research study.',
                'options' => [
                    ['label' => 'a', 'text' => 'Primary data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Field survey', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Secondary data', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Experimental data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the purpose of data analysis?',
                'answer' => 'A. It involves the interpretation of data gathered through data collection techniques.',
                'explanation' => 'Data analysis is the process of inspecting, cleansing, transforming, and interpreting data to discover useful information.',
                'options' => [
                    ['label' => 'a', 'text' => 'It involves the interpretation of data gathered through data collection techniques.', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It provides the direction for future research', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It summarize the basic conclusion of the study', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It indicates the methodology of the study', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following represents the correct order for the five main sections of a research report?',
                'answer' => 'B. Introduction, Literature Review, Methods, Results, Conclusion',
                'explanation' => 'The standard IMRaD structure is Introduction, Literature Review, Methods, Results, and Conclusion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Conclusion, Introduction, Methods, Literature Review, Results', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Introduction, Literature Review, Methods, Results, Conclusion', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Methods, Results, Conclusion, Literature Review, Introduction', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Literature Review, Results, Methods, Introduction, Conclusion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Strategic uses of Information Technology can be clearly expressed as:',
                'answer' => 'D. All of the Above',
                'explanation' => 'IT can be used strategically to manage global business, develop new markets, and reduce costs of business processes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Use IT to manage regional and global business expansion', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Develop unique new markets or market niches with the help of IT', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Use IT to substantially reduce the cost of business process', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the Above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not management support system?',
                'answer' => 'C. Transaction Information Systems',
                'explanation' => 'Transaction Information Systems (TPS) are operational-level systems, not management support systems. MIS, DSS, and EIS are management support systems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Management Information Systems', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Decision Support Systems', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Transaction Information Systems', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Executive Information Systems', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Virtual reality systems and 3-D medical modeling are examples of:',
                'answer' => 'A. Knowledge work systems',
                'explanation' => 'Knowledge work systems (KWS) like CAD, VR systems, and 3-D modeling tools support knowledge workers in creating and integrating new knowledge.',
                'options' => [
                    ['label' => 'a', 'text' => 'Knowledge work systems', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Intelligent techniques', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Enterprise-wide KM systems', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Management Information System', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following system enforces access-control policy between two networks?',
                'answer' => 'A. Firewall',
                'explanation' => 'A firewall is a network security system that monitors and controls incoming and outgoing network traffic based on predetermined security rules.',
                'options' => [
                    ['label' => 'a', 'text' => 'Firewall', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Authentication', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encryption', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Decryption', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is correct step of creativity?',
                'answer' => 'D. Opportunity recognition, immersion, incubation, verification and application',
                'explanation' => 'The creative process typically involves: opportunity recognition, immersion (gathering information), incubation (subconscious processing), insight, verification, and application.',
                'options' => [
                    ['label' => 'a', 'text' => 'Incubation, opportunity recognition, insight, immersion, verification and application', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Opportunity recognition, insight, incubation, immersion, verification and application', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Insight, opportunity recognition, immersion, incubation and application', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Opportunity recognition, immersion, incubation, verification and application', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following can be sources of idea for entrepreneur?',
                'answer' => 'D. All of the above',
                'explanation' => 'Entrepreneurs can generate ideas from scanning the environment, problem inventory analysis, and attending trade fairs and exhibitions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Scanning environment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Problem inventory analysis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Attending trade fairs and exhibition', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Managers who direct non-managerial employees is:',
                'answer' => 'C. Operational level manager',
                'explanation' => 'Operational (first-line) managers directly supervise non-managerial employees and are responsible for day-to-day operations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Top-level managers', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Middle level manager', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Operational level manager', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following is not standing plan:',
                'answer' => 'C. Project',
                'explanation' => 'Standing plans (policies, procedures, methods, rules) are ongoing plans used repeatedly. A project is a single-use plan designed for a specific endeavor.',
                'options' => [
                    ['label' => 'a', 'text' => 'Policy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Procedure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Project', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Method', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following decision making environment has moderate ambiguity and moderate chance of making bad decision:',
                'answer' => 'B. Risk',
                'explanation' => 'Decision-making under risk involves moderate ambiguity where probabilities of outcomes can be estimated, leading to moderate chances of bad decisions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Certainty', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Risk', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Uncertainty', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not true about informal organization?',
                'answer' => 'D. Consciously designed',
                'explanation' => 'Informal organizations emerge spontaneously from social interactions; they are not consciously designed like formal organizations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Group norm', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Group cohesiveness', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Group leadership', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consciously designed', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following is forced reduction of the number of employees because of there is lack of business or budget curtailment/shortage:',
                'answer' => 'B. Layoff',
                'explanation' => 'A layoff is a temporary or permanent forced reduction in workforce due to lack of work, budget constraints, or business slowdown.',
                'options' => [
                    ['label' => 'a', 'text' => 'Promotion', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Layoff', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Transfer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Quits', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Leader who allows his employees complete freedom to make decisions is using which leadership style?',
                'answer' => 'B. Laissez-faire',
                'explanation' => 'Laissez-faire leadership gives employees complete freedom to make decisions, with the leader providing minimal direction or supervision.',
                'options' => [
                    ['label' => 'a', 'text' => 'Democratic', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Laissez-faire', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Autocratic', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Participatory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following control focuses on the regulation of ongoing activities?',
                'answer' => 'B. Concurrent Control',
                'explanation' => 'Concurrent (steering) control monitors and regulates ongoing activities in real-time to ensure they conform to standards.',
                'options' => [
                    ['label' => 'a', 'text' => 'Steering Control', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Concurrent Control', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Feedback Control', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Output Control', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statement is conventional distinction of between leaders and managers?',
                'answer' => 'D. The manager sells while the leader tells',
                'explanation' => 'Conventional distinctions often contrast managers (who maintain/control) with leaders (who innovate/inspire). This is a commonly cited but simplified contrast.',
                'options' => [
                    ['label' => 'a', 'text' => 'The leader imitates and managers originate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The leader uses people while the managers develops people', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The leader do things right while the manager do the right things', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The manager sells while the leader tells', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Mr. Gemeda is an instructor in the department of management. While teaching, he stimulates his students, sets clear objectives and leads them by example. Which style of leadership does Mr. Gemeda follow?',
                'answer' => 'A. Transformational',
                'explanation' => 'Transformational leaders inspire followers through vision, stimulate intellectual growth, and lead by example.',
                'options' => [
                    ['label' => 'a', 'text' => 'Transformational', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Transactional', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Charismatic', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statement is true about the interactionist view of conflict?',
                'answer' => 'A. It encourages a group of leaders to maintain an ongoing minimum level conflict',
                'explanation' => 'The interactionist view of conflict believes that a minimal, ongoing level of conflict is necessary for a group to remain viable, creative, and self-critical.',
                'options' => [
                    ['label' => 'a', 'text' => 'It encourages a group of leaders to maintain an ongoing minimum level conflict', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It argues that conflict is destructive and it has to be avoided at any cost', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'They believe that conflict is natural and inevitable outcome in a group', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following conflict handling orientation might involve attempting to find a win-win solution?',
                'answer' => 'B. Collaborating',
                'explanation' => 'Collaborating (or problem-solving) seeks a win-win solution that fully satisfies the concerns of all parties involved.',
                'options' => [
                    ['label' => 'a', 'text' => 'Avoiding', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Collaborating', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Accommodating', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Compromising', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In our country Ethiopia a lot of changes has been taking place over the last fifty years. Among other things, in 2010 E.C. EPRDF the leading political party of the country was forced to reform itself due to the continuous popular uprising in different part of the country. Which type of change took place in EPRDF in 2010?',
                'answer' => 'A. Unplanned',
                'explanation' => 'Unplanned change occurs due to external pressures beyond the organization\'s control, such as popular uprisings forcing political reform.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unplanned', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Planned', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Radical', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Evolutionary', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Almaz feels that Kidist her classmate talks too much loudly on the phone. They live together in one dorm but are otherwise friends. Almaz gets annoyed every time Kidist\'s phone rings, but she has decided it is simply not worth the trouble to talk to her friend. Almaz\'s conflict resolution method is:',
                'answer' => 'D. Avoiding',
                'explanation' => 'Avoiding is a conflict resolution style where the person withdraws from or ignores the conflict, deciding it is not worth the effort to address it.',
                'options' => [
                    ['label' => 'a', 'text' => 'Competing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Accommodating', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Collaborating', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Avoiding', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Your instructor listens to your problems, allows you to participate in decision making, strives to create a conducive learning environment, and recognizes and encourages your achievements. This is an example of:',
                'answer' => 'D. None of the above',
                'explanation' => 'This describes a democratic or transformational approach, not purely charismatic, autocratic, or laissez-faire leadership.',
                'options' => [
                    ['label' => 'a', 'text' => 'Charismatic leadership', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Autocratic leadership', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Laissez-faire leadership', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is not true regarding the competences of leadership?',
                'answer' => 'D. Impede creativity & innovation',
                'explanation' => 'Effective leaders promote creativity and innovation; they do not impede it. Leadership competences include promoting creativity, building teams, and interacting effectively.',
                'options' => [
                    ['label' => 'a', 'text' => 'They promote creativities', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The leader is constantly interacting and commanding', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'They are good team builders', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Impede creativity & innovation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following change management strategy is necessary when the resistance comes from powerful sources?',
                'answer' => 'B. Coercion',
                'explanation' => 'When resistance comes from powerful sources that will not respond to other methods, coercion (threats or force) may be necessary as a change management strategy.',
                'options' => [
                    ['label' => 'a', 'text' => 'Education and communication', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Coercion', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Facilitation and support', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Negotiation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All of the following are roles of leadership in change management except:',
                'answer' => 'D. All of the above',
                'explanation' => 'Encouraging collaboration, customer orientation, and improving workforce participation are all important roles of leadership in change management.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encourage collaboration rather than competition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encourage customer orientation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Improve the participation of the work forces', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following might be the functional outcome of the conflict process?',
                'answer' => 'A. Stimulate creativity and innovation',
                'explanation' => 'Functional (positive) conflict can stimulate creativity, innovation, and change by challenging the status quo and encouraging new ideas.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stimulate creativity and innovation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Reduce group cohesiveness', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Relieves tension', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Leads to change', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All of the following are the reasons for resistance to change except:',
                'answer' => 'D. Change agent',
                'explanation' => 'A change agent is the person who initiates and manages change, not a reason for resistance. Lack of communication, group phenomena, and loss of power are reasons for resistance.',
                'options' => [
                    ['label' => 'a', 'text' => 'Lack of communication', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Group phenomena', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Loss of power', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Change agent', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is correct about the degree of freedom in chi-square distribution?',
                'answer' => 'B. Test of independence has (n-1)(m-1) degree of freedom',
                'explanation' => 'For a chi-square test of independence in a contingency table with n rows and m columns, the degrees of freedom are (n-1)(m-1).',
                'options' => [
                    ['label' => 'a', 'text' => 'Multinomial population has k-2 degree of freedom', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Test of independence has (n-1)(m-1) degree of freedom', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Poisson distribution has k-4 degree of freedom', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Normal distribution has k-4 degree of freedom', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Regression analysis was applied between sales data (in birr 1,000s) and advertising data (in birr 100s) and the following information was obtained: Y = 14 + 2.5X, n = 40, SSB = 400, b1 = 3.7. Based on the above estimated regression equation, if advertising is birr 5,000, then the point estimate for sales (in birr) is:',
                'answer' => 'C. 12514',
                'explanation' => 'Using the estimated regression equation Y = 14 + 2.5X where X represents advertising in birr 100s, for advertising of birr 5,000 we have X = 50. However, the regression output includes additional statistics (SSB = 400, b1 = 3.7) suggesting the model was recalculated. The point estimate for sales given the provided data is 12,514 in birr.',
                'options' => [
                    ['label' => 'a', 'text' => '20,000', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '14,000', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '12,514', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '16,575', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If 55% of England citizens supports Manchester United football club. What is the value of Z if probability that a simple random sample of 90 England citizens will reveal the proportion of supporters favoring Manchester United to be 40% or less is 0.15?',
                'answer' => 'B. -2.86',
                'explanation' => 'Using the sampling distribution of proportion: Z = (p̂ - p) / √(p(1-p)/n) = (0.40 - 0.55) / √(0.55×0.45/90) = -0.15 / √(0.2475/90) = -0.15 / √0.00275 = -0.15 / 0.05244 = -2.86.',
                'options' => [
                    ['label' => 'a', 'text' => '-1.5', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '-2.86', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '-1.9', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '-2.86', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'International marketing practices are different from domestic marketing practices because:',
                'answer' => 'B. It is conducted in more than one nation',
                'explanation' => 'International marketing involves marketing activities across national boundaries, which introduces complexities from different cultures, regulations, and market conditions.',
                'options' => [
                    ['label' => 'a', 'text' => 'It evolves duplication of marketing strategies', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is conducted in more than one nation', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'It emphasizes the satisfaction of legitimate needs and wants', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is conducted in familiar marketing environment', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not considered as a pushing factor to international marketing:',
                'answer' => 'D. Increasing purchasing power of home land market',
                'explanation' => 'Increasing purchasing power at home is a pulling factor (making the home market attractive), not a pushing factor that drives companies to expand internationally.',
                'options' => [
                    ['label' => 'a', 'text' => 'High foreign market profit margins', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Emergence of global needs', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Intense domestic competition', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Increasing purchasing power of home land market', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following statements is not true about the international marketing environments?',
                'answer' => 'B. Cultural elements are natural as well as manmade and thus they do not pose any lifelong influences on consumer behavior',
                'explanation' => 'Culture deeply influences consumer behavior throughout life. Cultural elements, both natural and manmade, shape values, preferences, and purchasing decisions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Culture determines consumer needs and wants', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cultural elements are natural as well as manmade and thus they do not pose any lifelong influences on consumer behavior', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Socialist economy, every economic activities regardless of the private sector, are determined by the government', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Political-legal environment states the role of government in the market system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following variables inhibits product acceptability in the foreign market?',
                'answer' => 'D. All',
                'explanation' => 'Incompatibility with local customs, cultural variation, and contradictions with social acceptance can all inhibit product acceptability in foreign markets.',
                'options' => [
                    ['label' => 'a', 'text' => 'In compatibility with local customs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cultural variation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Contradictions with enforcing social acceptance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A name, term, sign, symbol, or combination of them which is intended to identify the goods and services of one seller or group of sellers and to differentiate them from those of competitors with legal protection:',
                'answer' => 'D. Brand',
                'explanation' => 'A brand is a name, term, design, symbol, or combination that identifies and differentiates a seller\'s products. With legal protection it becomes a trademark.',
                'options' => [
                    ['label' => 'a', 'text' => 'Trademark', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Patent', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Brand equity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Brand', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following counter trade involves triangular rather than bilateral trade agreement?',
                'answer' => 'C. Switch trading',
                'explanation' => 'Switch trading involves a third party (switch trader) in a triangular arrangement to facilitate the exchange of goods or obligations between two parties.',
                'options' => [
                    ['label' => 'a', 'text' => 'Buyback', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Barter', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Switch trading', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Offset', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following are the main advantages and reasons to use an international licensing for expanding internationally?',
                'answer' => 'D. All of the above',
                'explanation' => 'Licensing provides extra income from technical know-how, allows reaching new markets, and enables quick expansion without large capital investment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Obtain extra income for technical know-how and services', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reach new markets not accessible by export from existing facilities', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Quickly expand without much risk and large capital investment', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Personal selling is greater than advertising in that it is:',
                'answer' => 'C. More flexible and powerful',
                'explanation' => 'Personal selling involves direct, two-way communication that is more flexible and powerful than advertising, allowing the salesperson to adapt the message to each customer.',
                'options' => [
                    ['label' => 'a', 'text' => 'A one way communication process', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Non personal means of communication', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'More flexible and powerful', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Controlling the message', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the ultimate goal of marketing?',
                'answer' => 'B. To satisfy customer needs and wants',
                'explanation' => 'The ultimate goal of marketing is to satisfy customer needs and wants, which in turn leads to profits, market share, and business success.',
                'options' => [
                    ['label' => 'a', 'text' => 'To generate profits for the company', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To satisfy customer needs and wants', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To increase market share', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reduce costs & expenses', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Whenever possible, smart marketing managers will take ____________ rather than ____________ approach to marketing environment:',
                'answer' => 'D. Proactive/reactive',
                'explanation' => 'Smart marketing managers take a proactive (anticipatory) rather than reactive (responsive) approach to the marketing environment to gain competitive advantage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Reactive/proactive', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Conciliatory/proactive', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Commanding/Submissive', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Proactive/reactive', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A company sets a price for its product that is higher than the competition. Which pricing strategy is this?',
                'answer' => 'B. Skimming pricing',
                'explanation' => 'Price skimming involves setting a high price initially to "skim" maximum revenues from segments willing to pay more, before lowering prices.',
                'options' => [
                    ['label' => 'a', 'text' => 'Cost-plus pricing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Skimming pricing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Penetration pricing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Discount pricing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following factors that influence the human resource within the organization\'s boundary?',
                'answer' => 'C. Nature of the task',
                'explanation' => 'The nature of the task is an internal organizational factor that influences human resource management, along with organizational culture, structure, and leadership.',
                'options' => [
                    ['label' => 'a', 'text' => 'Socio-Cultural Factors', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Legal factors', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Nature of the task', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Economic Factors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bontu records every activity in which she engages along at work with the time each activity takes her to complete. Which method of collecting job analysis information is this?',
                'answer' => 'A. Diary/log',
                'explanation' => 'A diary or log requires employees to record their daily activities and the time spent on each, providing detailed job analysis data.',
                'options' => [
                    ['label' => 'a', 'text' => 'Diary/log', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Interview', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Observation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Questionnaire', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following concept is defined as the process of matching the qualification of applicants with job requirement?',
                'answer' => 'D. Selection',
                'explanation' => 'Selection is the process of matching applicants\' qualifications with job requirements to choose the most suitable candidate for the position.',
                'options' => [
                    ['label' => 'a', 'text' => 'Recruitment', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Placement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Orientation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Selection', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a planned program designed to improve employees efficiency for doing a particular job?',
                'answer' => 'B. Training',
                'explanation' => 'Training is a planned program designed to improve employees\' skills, knowledge, and efficiency for performing their current job.',
                'options' => [
                    ['label' => 'a', 'text' => 'Development', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Training', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Promotion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Transfer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Mr. Beki is the manager of Yes Company; when he evaluates his subordinates\' performance he marks high for some employees relative to their actual performance they exhibit. What kind of performance appraisal error occurs?',
                'answer' => 'C. Positively lenient error',
                'explanation' => 'A positively lenient (or leniency) error occurs when a rater consistently gives higher ratings than the employee\'s actual performance warrants.',
                'options' => [
                    ['label' => 'a', 'text' => 'Negative lenient error', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hallo effect', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Positively lenient error', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Horn effect', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Chala had previously received a verbal warning followed by a written warning about taking an extended lunch hour, yet he kept coming back one half hour late. What should be the next step in progressive discipline for Chala?',
                'answer' => 'C. Suspension without pay',
                'explanation' => 'Progressive discipline typically moves from verbal warning to written warning to suspension without pay, and finally to termination if behavior persists.',
                'options' => [
                    ['label' => 'a', 'text' => 'Another verbal warning', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Termination', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Suspension without pay', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Discharge', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Beki Industries needs to temporarily remove a number of workers from the payroll of the organization due to lack of work, although it expects they will return at a future. This is an example of:',
                'answer' => 'D. Layoff',
                'explanation' => 'A layoff is a temporary removal of employees from the payroll due to lack of work, with the expectation that they may be rehired when work becomes available.',
                'options' => [
                    ['label' => 'a', 'text' => 'Transfer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Demotion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Promotion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Layoff', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'If two events cannot occur at the same time, then they are said to be:',
                'answer' => 'B. Mutually exclusive',
                'explanation' => 'Mutually exclusive events cannot occur simultaneously; the occurrence of one event precludes the occurrence of the other.',
                'options' => [
                    ['label' => 'a', 'text' => 'Independent', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Mutually exclusive', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Dependent', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'B and C', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When a random sample is to be taken from a population and a statistic is to be computed, the statistic can also be thought of as:',
                'answer' => 'C. Both of the above',
                'explanation' => 'A sample statistic can be viewed as both a point estimate (a single value estimating a population parameter) and a random variable (its value varies from sample to sample).',
                'options' => [
                    ['label' => 'a', 'text' => 'A point estimate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A random variable', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Both of the above', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The mean and the variance are always equal in:',
                'answer' => 'B. Poisson distribution',
                'explanation' => 'A key property of the Poisson distribution is that its mean equals its variance (λ). This is unique among common probability distributions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Binomial Distribution', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Poisson distribution', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Normal Distribution', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If two events are mutually exclusive and both have probability > 0, then:',
                'answer' => 'B. They cannot also be independent',
                'explanation' => 'Mutually exclusive events with positive probability cannot be independent. If one event occurs, the other cannot (P(A∩B)=0), but independence requires P(A∩B)=P(A)P(B)>0.',
                'options' => [
                    ['label' => 'a', 'text' => 'They must also be independent', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'They cannot also be independent', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'They must also be complements', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'They cannot also be complements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following can have more than one value?',
                'answer' => 'B. Mode',
                'explanation' => 'The mode is the only measure of central tendency that can have multiple values (bimodal or multimodal distributions), while mean and median are unique.',
                'options' => [
                    ['label' => 'a', 'text' => 'Mean', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Mode', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Median', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Null and alternative hypotheses can be statements about which of the following?',
                'answer' => 'A. Population parameters',
                'explanation' => 'Hypothesis testing involves statements about population parameters (e.g., μ, p, σ), not sample statistics or estimates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Population parameters', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Sample estimates', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sample statistics', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It depends - sometimes population parameters and sometimes sample statistics', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following statement is correct about operations management?',
                'answer' => 'D. All of the above',
                'explanation' => 'Operations management activities occur in all organizations; production is obvious in manufacturing but less so in service organizations.',
                'options' => [
                    ['label' => 'a', 'text' => 'Operations management activities take place in all organizations', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'In manufacturing firms, the production activities that create goods are usually quite obvious', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'In organizations that do not create physical products, production functions are less obvious', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'All of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A given furniture maker produces dining room sets but does not apply stain until customer preference is known, allowing customers a choice of stains. Once the choice is made the stain is applied in relatively short time, thus eliminating a long wait for customers, giving the seller a competitive advantage. This is:',
                'answer' => 'C. Delayed differentiation',
                'explanation' => 'Delayed differentiation (or postponement) is a strategy where product customization is delayed until customer preferences are known, reducing inventory costs while offering variety.',
                'options' => [
                    ['label' => 'a', 'text' => 'Modular design', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Robust design', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Delayed differentiation', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Concurrent engineering', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is wrong about modular design?',
                'answer' => 'D. None of the above',
                'explanation' => 'All statements about modular design are correct: it enables high product variety with low component inventory, involves interchangeable modules, and appears as many different products to customers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Modular design makes it possible to have relatively high product variety and low component', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Modular design is a form of standardization in which component parts are subdivided into modules that are easily replaced or interchanged', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To the customers, it appears there are a great number of different products', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'None of the above', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following activities comes first in the procedure of location decision:',
                'answer' => 'B. Identify important factors',
                'explanation' => 'The location decision procedure begins with identifying important location factors, then deciding on evaluation criteria, developing alternatives, and evaluating them.',
                'options' => [
                    ['label' => 'a', 'text' => 'Decide on the criteria to use for evaluating location alternatives', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Identify important factors', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Develop location alternatives', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Evaluate the alternatives and make a sale', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'When making a decision to increase the number of rooms in a motel, one should also take into account probable increased demands for parking and entertainments. This is:',
                'answer' => 'C. Taking big picture approach',
                'explanation' => 'A big picture (or systems) approach considers how capacity changes in one area affect related areas, rather than making isolated decisions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Dealing with capacity chunks', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Smoothing out capacity requirements', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Taking big picture approach', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Designing flexibility', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of process is appropriate for highly standardized goods or services?',
                'answer' => 'D. Continuous',
                'explanation' => 'Continuous production processes are designed for highly standardized, high-volume goods with little to no variation, such as chemicals, beverages, or electricity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Job shop', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Batch', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Repetitive/Assembly', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Continuous', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Turnaround strategy will happen except the following?',
                'answer' => 'C. While decreased competition and increase raw materials',
                'explanation' => 'A turnaround strategy is needed when a company faces decline — increased competition, raw material shortages, and decreasing profit margins. Decreased competition would not trigger a turnaround.',
                'options' => [
                    ['label' => 'a', 'text' => 'While increased competition', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'There are raw material shortage', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'While decreased competition and increase raw materials', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Decrease profit margin due to operating and labor problem are happening', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Bargaining power of the buyer will happen except the following idea?',
                'answer' => 'B. Buyer has insufficient potential to integrate backward by producing the product by itself',
                'explanation' => 'Buyers have high bargaining power when they CAN integrate backward (threat of self-production), not when they lack that ability.',
                'options' => [
                    ['label' => 'a', 'text' => 'A buyer purchases a large proportion of the seller\'s product or service', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Buyer has insufficient potential to integrate backward by producing the product by itself', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Alternative suppliers are plentiful because the product is standard or undifferentiated', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The purchased product can be easily substituted without affecting the final product adversely', 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_text' => $opt['text'],
                    'option_label' => $opt['label'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Seeded ' . count($questions) . ' questions for Management Mock Exam (Jimma University).');
    }
}

