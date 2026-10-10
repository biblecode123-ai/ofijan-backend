<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementModelExitExamArsiSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Management%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Business%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Economics%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'MGMT-ARSI-EXIT';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Management Model Exit Exam Arsi University',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $examTitle = 'Management Model Exit Exam Arsi University';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10087, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Management Model Exit Exam Arsi University — complete questions with explanations covering management principles, HRM, organizational behavior, leadership, entrepreneurship, marketing, and statistics.',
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

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $make = static function (string $text, string $answer, string $explanation, string $bloom, array $choices): array {
            $options = [];
            $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => $labels[$i] ?? chr(65 + $i),
                    'option_text' => $choice,
                    'is_correct' => ($labels[$i] ?? chr(65 + $i)) === $answer ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => $answer,
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                'Suppose that Netherland\'s university of Twenty has granted a PHD scholarship opportunity to 2 lecturers in school of business and Economics. Dean of the school has called a meeting and explained the details of the scholarship to staffs. Which management role is played by the dean?',
                'C',
                'The dean is sharing information received from outside the organization (the scholarship details) with internal staff members. In Mintzberg\'s managerial roles, the disseminator role involves transmitting external information to organizational members.',
                'understand',
                ['Negotiator', 'Spokesperson', 'Disseminator', 'Monitor']
            ),
            $make(
                'Which principle of Fayol states "one state of objective and one plan".',
                'B',
                'Fayol\'s principle of unity of direction states that each group of activities with the same objective should have one head and one plan. This ensures coordinated effort toward a common goal.',
                'remember',
                ['Chain of command', 'Unity of direction', 'Centralization', 'Specialization', 'None']
            ),
            $make(
                'From the studies Taylor conducted, which study\'s objective was developing Standard or the day\'s work?',
                'A',
                'Taylor\'s time and motion studies aimed to determine the most efficient way to perform tasks and establish a fair day\'s work standard. This involved analyzing and timing each motion to eliminate unnecessary movements.',
                'remember',
                ['Time and Motion Study', 'Uniform method of routine task', 'Individual Incentive', 'Functional Foremanship stud', 'None']
            ),
            $make(
                'Mr. Ali is a Chief executive officer (CEO) of an organization. He is at which level of management?',
                'C',
                'The CEO is the highest-ranking executive in an organization and belongs to the top level of management, responsible for strategic decisions and overall direction.',
                'remember',
                ['Lower level', 'Middle level', 'Top level', 'Team leader']
            ),
            $make(
                'The type of decisions that can be handled with the organizations existing rules, procedures or past known practical way is best termed as:',
                'A',
                'Programmed decisions are routine, repetitive decisions handled using established rules, procedures, or policies. Non-programmed decisions are novel and unstructured.',
                'remember',
                ['Programmed decision', 'Non programmed decision', 'Situational decision', 'All of the above']
            ),
            $make(
                'The condition of decision making under which the decision maker has no idea as to what the outcome of the implemented alternative would be',
                'B',
                'Under uncertainty, the decision maker cannot assign probabilities to outcomes and has no idea what will happen. Under risk, probabilities are known. Under certainty, outcomes are known.',
                'understand',
                ['Certainty', 'Uncertainty', 'Risk', 'All of the above']
            ),
            $make(
                'Among the following one is not importance of Planning?',
                'B',
                'Planning promotes efficiency, not inefficiency. It provides direction, a basis for control, and guidelines for decision making.',
                'understand',
                ['It provides direction and sense of purpose', 'It promotes inefficiency', 'It provides basis for controlling', 'It provides guideline for decision making']
            ),
            $make(
                'Identify the one which is the characteristics of formal organization?',
                'A',
                'Formal organizations have clearly defined structures, authority relationships, rules, and procedures. Options B, C, and D describe informal organizations.',
                'remember',
                ['It is based on well-defined authority', 'It is a social structure formed to meet personal needs', 'Spontaneously formed organization as people associate each other', 'It operates outside of formal authority relationship', 'All of the above']
            ),
            $make(
                'Identify the type of power than do not change in change in position',
                'D',
                'Expert power is based on an individual\'s knowledge, skills, or expertise and remains with the person regardless of their position. Legitimate, coercive, and reward power are tied to organizational position.',
                'understand',
                ['Legitimate power', 'Coercive power', 'Reward power', 'Expert power']
            ),
            $make(
                'Ato Alemu, the general manager of commercial bank of Ethiopia, decided to terminate some employs as a result of their poor performance. Which type of power the manager exercise?',
                'B',
                'Coercive power is based on the ability to punish or impose negative consequences. Terminating employees for poor performance is an exercise of coercive power.',
                'apply',
                ['Legitimate power', 'Coercive power', 'Reward power', 'Referent power']
            ),
            $make(
                'The first process of delegation of authority is __________',
                'A',
                'The delegation process begins with assigning tasks or responsibilities to a subordinate. This is followed by granting authority, and finally creating accountability.',
                'remember',
                ['Assignment of tasks', 'Acceptance of responsibility', 'Delegation of authority', 'Creation of accountability']
            ),
            $make(
                'Which of the following is not true?',
                'D',
                'Seniority-based promotions advance workers based on length of service, not necessarily on who is best qualified. Merit-based promotions advance the best qualified.',
                'evaluate',
                ['The low compensation policy does not ultimately save money to the employer', 'Commission is a lump-sum payment offered to sales employees', 'Collective bargaining is a process to reach settlement through dialogue and consensus', 'Promotions based on seniority advance workers who are best qualified for the position']
            ),
            $make(
                'Which of the following employee movement provides all rounded advantage to the employee?',
                'B',
                'Promotion provides advancement in position, higher status, increased pay, and greater responsibilities, offering comprehensive advantages to the employee.',
                'understand',
                ['Demotion', 'Promotion', 'Transfer', 'Resignation']
            ),
            $make(
                'Identify the off-the-job HR training and development program',
                'D',
                'Classroom lectures are conducted away from the actual job site, making them off-the-job training. Coaching, job rotation, and job enlargement are on-the-job methods.',
                'remember',
                ['Coaching', 'Job rotation', 'Job enlargement', 'Class-room lecture']
            ),
            $make(
                'Identify the one which is categorized as indirect financial compensation',
                'B',
                'Indirect financial compensation includes benefits and services such as health insurance, retirement plans, and employee services. Bonuses and commissions are direct financial compensation.',
                'remember',
                ['Bonus', 'Employee Services', 'Commission', 'Work environment']
            ),
            $make(
                'Effective employee appraisal can be done by all except;',
                'All are valid appraisers; no exception given',
                'Effective appraisal requires appraisers who can observe performance, translate observations into assessments, and are motivated to provide useful evaluations. All three criteria are necessary.',
                'remember',
                ['Those who have the opportunity to observe employee\'s performance', 'Those who have the ability to translate observation into useful assessments', 'Those who have the motivation to provide useful performance evaluations']
            ),
            $make(
                'Which of the following is the major purposes of employee development?',
                'B',
                'Employee development focuses on preparing employees for future responsibilities and enhancing their capacity for innovation and complex problem solving. Options A, C, and D relate more to training for current job performance.',
                'understand',
                ['Establishes a sound relationship between the worker and his/her current job', 'Stimulate a more creative and innovative approach to problem solving & decision making', 'Minimizes operational errors', 'Enhances employee confidence and morale']
            ),
            $make(
                'Performance appraisal cannot be explained as;',
                'D',
                'Performance appraisal is a review and evaluation process, not a form of payment. Compensation is a separate HR function.',
                'remember',
                ['a formal system of periodic review and evaluation of an individual\'s job performance', 'a function provides feedback to employees that will improve their performance', 'a function that enable management in career planning, promotion and placement decisions', 'something paid to employees in the form of salaries, bonuses, and commission']
            ),
            $make(
                'Which of the following is not the aim of compensation system to an organization?',
                'C',
                'Compensation systems aim to attract, retain, and motivate employees while complying with legal requirements. Forming unions is not an aim of compensation.',
                'understand',
                ['To attract qualified employees required', 'To retain and motivate the existing workforce toward its goal achievement', 'To form unionized employees to protect rights of workers', 'Comply the legal requirements set by government']
            ),
            $make(
                'Identify the wrong statement regarding HRM environment',
                'A',
                'The boundary between an organization and its external environment is often blurred and permeable. Organizations interact continuously with their external environment.',
                'evaluate',
                ['The boundary that separates the organization from the external environment is clear', 'HR managers should be aware that rapid changes are occurring within the environment', 'Today, employees have more social concerns than economic interests than early times', 'Internal environments are under the control of management whereas external environment is beyond control of management']
            ),
            $make(
                'Which of the following is not the element of job specification?',
                'A',
                'Job specification focuses on the qualifications, skills, experience, and knowledge required for the job. Primary responsibilities are part of job description, not job specification.',
                'remember',
                ['Primary Responsibilities', 'Qualification', 'Past experience in similar work', 'Skill & knowledge required']
            ),
            $make(
                '--------- is the systematic assembly of all the facts about a job.',
                'C',
                'Job analysis is the systematic process of gathering and analyzing information about the content and requirements of a job. It produces job descriptions and job specifications.',
                'remember',
                ['Workforce planning', 'Job description', 'Job analysis', 'Job specifications']
            ),
            $make(
                'IDENTIFY the one which is chronologically earliest to happen.',
                'C',
                'HR planning is the first step in the recruitment process, identifying future staffing needs. Employment requisition, vacancy announcement, and orientation follow.',
                'understand',
                ['Employment requisition', 'Vacancy announcement', 'HR Plan', 'Orientation']
            ),
            $make(
                'IDENTIFY the right statement regarding HRM',
                'A',
                'HRM is pervasive because it is performed by all managers at all levels in all departments, not just HR specialists. Option D is incorrect because all managers have HR responsibilities.',
                'evaluate',
                ['Human resource management is a pervasive activity.', 'HRM is being practiced in every organization, including religious institutions', 'The human resource is said to be the most important element in an organization.', 'In an organization, managers at lower levels are not concerned with HRM']
            ),
            $make(
                'An HRM function which involves availability of employees with the necessary knowledge, skills, abilities and types whenever required in the future is termed as;',
                'B',
                'HR planning ensures that the organization has the right number and type of employees with the necessary knowledge, skills, and abilities available when needed in the future.',
                'remember',
                ['Job analysis', 'HR Planning', 'Staffing', 'Selecting']
            ),
            $make(
                'All of the following circumstances require external recruitment, except__________',
                'D',
                'External recruitment is needed to fill entry-level jobs, acquire new skills, and bring fresh perspectives. Motivating current employees is typically achieved through internal promotion and development.',
                'understand',
                ['To fill entry- level jobs', 'To acquire skills not possessed by current employees', 'To obtain employees with different backgrounds and provide new ideas', 'To motivate current employees']
            ),
            $make(
                '__________ is a formal complaint presented by an employee which demonstrates any kind of dissatisfaction in the employee, arising out of the factors related to his/her job',
                'A',
                'A grievance is a formal complaint by an employee regarding dissatisfaction with job-related factors such as working conditions, pay, or treatment.',
                'remember',
                ['Grievance', 'Discipline', 'Labor relation', 'Termination']
            ),
            $make(
                'Identify the Effect of grievance on the management',
                'C',
                'Grievances, if unaddressed, can lead to high labor turnover as dissatisfied employees leave the organization. Frustration and de-motivation affect employees, not management directly.',
                'understand',
                ['Frustration', 'De-motivation', 'High labor turnover', 'Unfriendliness']
            ),
            $make(
                'Which of the following is not the element of job description?',
                'D',
                'Experience requirements are part of job specification, not job description. Job description includes job summary, responsibilities, duties, and reporting relationships.',
                'remember',
                ['Job summary', 'Primary Responsibilities', 'List of Typical Duties and Responsibilities', 'Desirable amount of previous experience in similar work']
            ),
            $make(
                'Which of the following is a major source of entry-level administrative, technical, and professional talent?',
                'A',
                'Colleges and universities are major sources of entry-level administrative, technical, and professional talent through campus recruitment and placement programs.',
                'remember',
                ['Colleges and Universities', 'Walk-ins and Write-ins', 'Self-employed Workers', 'Competitors']
            ),
            $make(
                'Which one of the following can\'t be considered as the benefits of studying OB?',
                'E',
                'All listed items are benefits of studying Organizational Behavior. Understanding, predicting, and influencing behavior, developing soft skills, personal growth, and refining common sense are all valid benefits.',
                'evaluate',
                ['Understanding, Predicting, and Influencing behavior', 'Development of soft skills/ interpersonal skills', 'Personal Growth through insight into human behavior', 'Sharpening &refining common sense', 'None']
            ),
            $make(
                'Among the following which one can\'t be considered as characteristics of Organizational behavior?',
                'D',
                'Organizational behavior uses systematic study and scientific methods to understand behavior, rather than relying on intuition. It is normative, humanistic, and performance-oriented.',
                'evaluate',
                ['It is a normative science', 'Having a distinctive humanistic outlook', 'It is Performance (objective) oriented', 'It replaces systematic study with intuition.', 'None']
            ),
            $make(
                '_________ is the process through which the information from outside environment is selected, received, organized and interpreted to make it meaningful.',
                'A',
                'Perception is the process by which individuals select, organize, and interpret sensory information from the environment to create a meaningful picture of the world.',
                'remember',
                ['Perception', 'Attitude', 'Personality', 'Behavior', 'None']
            ),
            $make(
                'A perceptual error that involves drawing a general impression about an individual on the basis of a single characteristic, is called',
                'A',
                'The halo effect occurs when one positive or negative characteristic of a person influences the overall evaluation of that person. Stereotyping is based on group membership.',
                'remember',
                ['Halo Effect', 'Stereotyping', 'Primacy Effect', 'Contrast', 'None']
            ),
            $make(
                'Identify the correct explanation regarding explicit and tacit knowledge.',
                'E',
                'None of the statements are correct. Tacit knowledge is personal, experience-based, and difficult to formalize. Explicit knowledge can be codified, written down, and communicated easily.',
                'evaluate',
                ['Tacit knowledge can be written down and communicated to others.', 'Explicit knowledge is more of action oriented.', 'Explicit knowledge known below the level of consciousness.', 'Tacit knowledge is well organized knowledge.', 'None']
            ),
            $make(
                'Which stage of group development characterized by close relationships and cohesiveness.',
                'B',
                'In the norming stage, group members develop close relationships, establish cohesiveness, and agree on norms and values. Forming is initial, storming is conflict, and performing is productive work.',
                'remember',
                ['Forming Stage', 'Norming Stage', 'Storming stage', 'Performing stage', 'Adjourning stage']
            ),
            $make(
                'Sifen, a private lawyer with high educational qualification had a significant influence on the Ethiopian children adoption draft law. What kind of power was she possibly exercising to influence others?',
                'A',
                'Expert power is based on an individual\'s knowledge, skills, or expertise. Sifen\'s high educational qualification and legal expertise gave her influence over the adoption draft law.',
                'apply',
                ['Expert power', 'Referent power', 'Reward power', 'Coercive power', 'None']
            ),
            $make(
                'Which one of the followings is correct about the assumptions of Maslow\'s need theory?',
                'All of the above (A, B, and C)',
                'Maslow\'s theory assumes that needs are arranged hierarchically, only unsatisfied needs motivate behavior, and lower-level needs must be reasonably satisfied before higher-level needs become active.',
                'understand',
                ['Only unsatisfied need can influence behavior', 'A person\'s need is arranged hierarchically', 'A person will at least minimally satisfy each level of need before filling the need at the next level']
            ),
            $make(
                'Among the following which one best explain arbitrators?',
                'A',
                'An arbitrator is a neutral third party with the authority to impose a binding settlement. A mediator (option C) facilitates but does not dictate. Option B describes a conciliator.',
                'remember',
                ['A third party to a negotiation who has the authority to dictate an agreement.', 'A trusted third party who provides an informal communication link between the negotiator and the opponent.', 'A neutral third party who facilitates a negotiated solution by using reasoning.', 'B and C', 'None']
            ),
            $make(
                'An organizational structure which group people by function and product teams simultaneously is called?',
                'B',
                'A matrix structure combines functional departmentalization with product or project teams, creating dual reporting relationships.',
                'remember',
                ['Product Team Structure', 'Matrix structure', 'Hybrid structure', 'Functional Structure', 'None']
            ),
            $make(
                'One of the following is not signs of direct resistance of change',
                'D',
                'Endless questioning and requests for more detail are signs of indirect resistance, not direct resistance. Direct resistance involves openly expressing concerns and engaging in honest communication.',
                'understand',
                ['People tell you their real concerns, and how they feel, openly and honestly', 'People maintain eye contact and use "I" statements', 'Leads to honest negotiation or conflict resolution', 'People ask for more and more detail, endlessly questioning']
            ),
            $make(
                'Among steps of managing resistance to Change one say that "Mobilize energy and commitment through joint identification of business problems and their solutions" This indicates that:',
                'B',
                'Joint identification of problems and solutions means involving employees in the change process, which generates energy, commitment, and ownership.',
                'understand',
                ['you should have several competing visions of what should be done in change', 'You can generate energy and commitment if you involve people in the process of change', 'Concentrate on things that will contribute directly and tangibly to bottom line improvement', 'Don\'t forget to implement ways to measure the change']
            ),
            $make(
                'Autocratic leadership style Should not be used when :',
                'A',
                'Autocratic leadership is inappropriate when staff expect to be heard and participate in decisions. It may be appropriate for untrained staff or in emergencies requiring quick decisions.',
                'apply',
                ['Staff expect their opinions heard', 'New, untrained staffs do not know which tasks to perform', 'Effective supervision provided only through detailed orders and instructions;', 'A manager\'s power challenged by staff']
            ),
            $make(
                '____________ is the leadership style in which all authority or power given to the staff and they determine goals, make decisions, and resolve problems on their own',
                'B',
                'In laissez-faire leadership, the leader gives complete freedom to staff to make decisions and solve problems independently. Democratic leaders involve staff but retain final authority.',
                'remember',
                ['Democratic', 'Laissez-Faire', 'Bureaucratic', 'Autocratic']
            ),
            $make(
                'The concept of Business Process Reengineering (BPR) is:',
                'D',
                'BPR involves radical redesign of business processes for dramatic improvements in performance. It is not incremental or superficial change.',
                'understand',
                ['It is superficial change or modification', 'It is way to repair or improve the existing system', 'It is incremental change', 'It is a revolutionary kind of change']
            ),
            $make(
                'Which one is not a reason for conflict in the organization?',
                'A',
                'Compatibility of goals reduces conflict. Conflict arises from goal incompatibility, differences in interpretation, and behavioral expectation disagreements.',
                'understand',
                ['Compatibility of goals', 'Differences over interpretations of facts', 'Negatively affect another party', 'Disagreements based on behavioral expectations']
            ),
            $make(
                'Intra- group conflict is:',
                'A',
                'Intragroup conflict occurs among members within a single group. Intergroup conflict occurs between groups, interpersonal between two people, and intrapersonal within an individual.',
                'remember',
                ['Occurs between group members', 'Disagreement between two people', 'Occurs between or among two or more groups', 'Disagreement within an individual']
            ),
            $make(
                'Identify one which cannot be categorized under economic/control criteria to define small business?',
                'E',
                'Personalized management and labor-intensive operation are qualitative characteristics, not economic/control criteria. Market share and number of employees are quantitative economic/control measures.',
                'evaluate',
                ['Market Share', 'Personalized management', 'Labor intensive operation', 'Number of employees', 'B and C']
            ),
            $make(
                'One of the following cannot be considered as importance of MSEs in developing countries?',
                'B',
                'MSEs actually promote greater mobilization of local resources, not less. They are important for economical use of capital, less dependence on foreign capital, shorter gestation, and flexibility.',
                'evaluate',
                ['Economical Use of Capital', 'Less mobilization of Local Resources to protect environment', 'Less Dependence on Foreign Capital', 'Shorter Gestation Period', 'High level of flexibility to produce customized products']
            ),
            $make(
                'One of the following do not characterize sole proprietor form of business. It is',
                'D',
                'Sole proprietorships face difficulty in raising large amounts of capital due to limited resources of a single owner and unlimited liability. Other options are characteristics of sole proprietorship.',
                'evaluate',
                ['Owned by single individual', 'Suitable for establishing small and micro businesses', 'The form in which the owner enjoys all the benefits as well as bears all the risks.', 'The form in which an entrepreneur can easily raise funds needed to establish and operate the business', 'None']
            ),
            $make(
                'One of the following is not under the main supporting packages for MSEs development in Ethiopia.',
                'C',
                'MSE support packages include awareness creation, legal services, training, and financial support. Directly hiring professionals for the business is not a standard support package.',
                'remember',
                ['Awareness creation about the sector', 'Provision of legal services to form legal business enterprises', 'Hiring the necessary professionals to the business.', 'Providing Technical and business management training', 'Financial support based on personal saving']
            ),
            $make(
                'Which one of the following is the new product development process stage which helps to reduce the large number of new product ideas to few vital and valuable ideas?',
                'D',
                'Idea screening is the stage where a large number of new product ideas are evaluated and reduced to a few promising ones based on criteria such as feasibility, market potential, and fit with company objectives.',
                'remember',
                ['New idea generation', 'Concept Development and Testing', 'Marketing Strategy Development', 'Idea Screening', 'None of the above']
            ),
            $make(
                '________ is a contractual agreement between the inventor and the government which gives and protects the exclusive right to the benefits resulting from his/her invention.',
                'B',
                'A patent is a government-granted exclusive right to an inventor for a limited period, protecting the invention from being made, used, or sold by others without permission.',
                'remember',
                ['Trademarks', 'Patents', 'Copyrights', 'B and C', 'None of the above']
            ),
            $make(
                'One of the following cannot be a source of new product idea?',
                'E',
                'All of these can be sources of new product ideas. Employees, customers, suppliers, and competitors all provide valuable input for new product development.',
                'evaluate',
                ['Employees', 'Customers', 'Suppliers', 'Competitors', 'None']
            ),
            $make(
                'Unlike Copy rights and patents, trade mark:',
                'D',
                'Trademarks can be renewed indefinitely as long as they are in use and continue to identify the source of goods/services. Patents and copyrights have limited terms.',
                'understand',
                ['Provides the owner with exclusive rights to hold, transfer (sell), to will, use as a collateral', 'Has limited life of usage', 'Can be used by other business organization as long as it is in foreign markets', 'Can last indefinitely, as long as the mark continues to perform its indicated function', 'None']
            ),
            $make(
                'Wants for specific products that are backed by ability and willingness to buy them is called:',
                'D',
                'Demand refers to wants for specific products backed by both the ability and willingness to purchase them. Wants alone are not demand without purchasing power.',
                'remember',
                ['Exchange', 'Produce', 'Want', 'Demand', 'Value']
            ),
            $make(
                'Which of the following do not characterize marketing? It',
                'B',
                'Marketing focuses on identifying and satisfying customer needs, creating exchanges, and delivering value. Producing high-quality products is a production/operations function, not a defining characteristic of marketing.',
                'evaluate',
                ['Is the effort to identify and satisfy customers\' needs and wants', 'Produces products which are of high quality', 'Is a social and managerial process by which an individual or group obtain what they need and want', 'Is the creation and delivery of standard of living to society', 'None']
            ),
            $make(
                'Which of the following statements is not correct about marketing philosophies?',
                'B',
                'Long-term customer relationships are the concern of the marketing concept, not the sales concept. The sales concept focuses on aggressive selling and promotion to achieve short-term sales.',
                'evaluate',
                ['The major concern of production concept is to make products accessible at lower price.', 'Maintenance of long-term relationship with customers is the concern of sales concept.', 'Organizations which focus on product concept will make superior quality products.', 'The Selling Concept favors undertaking an aggressive selling and promotion effort', 'Satisfaction of customers is at the center of marketing concept.']
            ),
            $make(
                'The kind of utility that exists when a product is readily accessible to potential customers is',
                'C',
                'Place utility is created by making products available where customers can conveniently access them. Form utility is changing raw materials into finished products.',
                'remember',
                ['Information Utility', 'Form Utility', 'Place Utility', 'Time Utility', 'Possession Utility']
            ),
            $make(
                'Which one of the following is among ways to undertake marketing intelligence?',
                'E',
                'Marketing intelligence can be gathered through informal search, formal search, unfocused scanning, and semi-focused scanning. All are valid approaches.',
                'remember',
                ['Informal search', 'Formal search', 'Unfocused scanning', 'Semi-focused scanning', 'All of the above.']
            ),
            $make(
                'The type of pricing where an organization sets higher price first and then reduces when competition soars is:',
                'B',
                'Price skimming involves setting a high initial price to maximize profits from early adopters, then lowering the price as competition increases. Penetration pricing starts low to gain market share.',
                'remember',
                ['Penetration pricing', 'Skimming price', 'Cost plus pricing', 'Markup price', 'Price minus pricing']
            ),
            $make(
                'Identify one of the factors which should be considered to select the best distribution channels.',
                'D',
                'Channel selection considers product characteristics (perishability, value), market characteristics (size, location), and company resources and capabilities. All are important factors.',
                'understand',
                ['The nature of the products to be distributed', 'The characteristic of the market to be served', 'The resources and capabilities of the company', 'All of the above.', 'A and B']
            ),
            $make(
                'Which of the following statements is not correct?',
                'D',
                'Indirect channels can be very efficient and effective in reaching target markets. The word "always" makes this statement incorrect.',
                'evaluate',
                ['Advertisement is a non-personal, one-way, mass communication to promote one\'s product.', 'Personal selling is designed to influence a person\'s or group\'s purchase / decision in person.', 'The objective of sales promotion is to arouse the interest of customers and make them take action', 'Indirect channels are always inefficient in addressing the target market', 'Production and consumption of services is undertaken simultaneously.']
            ),
            $make(
                'Which of the following is a benefit of marketing intelligence?',
                'A',
                'Marketing intelligence helps organizations understand the market and customers better, providing market and customer orientation. It does not necessarily promote cooperation with competitors.',
                'understand',
                ['Provides market and customer orientation', 'Promotes more investment in the existing products', 'Encourages cooperation with competitors regardless of their moves', 'Reduces cost through market aggregate marketing', 'All']
            ),
            $make(
                'All of the following are features of Sole proprietorship form of business organization, except?',
                'A',
                'Sole proprietorships lack financial muscle due to limited capital from a single owner. Ease of formation, unlimited liability, and business secrecy are characteristics.',
                'remember',
                ['Financial muscle', 'Ease of formation', 'Unlimited liability', 'Business secrecy', 'None of the above']
            ),
            $make(
                'Which of the following is/are true?',
                'B',
                'Microfinance is widely recognized as an effective poverty alleviation tool. It provides more than loans (savings, insurance), and typically does not require collateral. Creditor\'s money is not necessarily better than investor\'s money.',
                'evaluate',
                ['Creditor\'s money is better for entrepreneurs than investor\'s money', 'Micro finance is an effective tool for poverty alleviation.', 'Micro finance provides loan service only.', 'Micro finances must require collateral in order to give loan.', 'A and B']
            ),
            $make(
                'Under which stage of new product development that Break even analysis conducted?',
                'B',
                'Break-even analysis is conducted during the business analysis stage to evaluate the financial viability and profitability of the new product concept.',
                'remember',
                ['Concept development and testing', 'Business analysis', 'Product development', 'Market testing', 'Idea screening']
            ),
            $make(
                'Chilalo Food Complex (ChFC) converts wheat to flour. In this case ChFC adds which form of utility?',
                'C',
                'Form utility is created by changing the form or shape of a product to make it more useful. Converting wheat into flour is a form utility.',
                'apply',
                ['Time utility', 'Place utility', 'Form utility', 'Possession utility', 'Information utility']
            ),
            $make(
                'Which of the following is correct about the difference between selling and marketing concepts?',
                'C',
                'The selling concept focuses on existing products and aggressive selling, while the marketing concept focuses on customer needs and wants. Option A reverses the perspectives.',
                'understand',
                ['Selling concept is outside-inside perspective whereas marketing concept is Inside-outside perspective.', 'Selling concept starts with market place whereas marketing concept starts with company.', 'The focus of selling concept is existing products whereas that of marketing Concept is customer need.', 'The ends of selling concept is profit through customer satisfaction whereas as that of marketing is profit through sales volume.', 'None']
            ),
            $make(
                'Customers that buys the product for personal consumption are called:',
                'D',
                'Consumers who buy for personal consumption constitute the consumer market, and they are also the final users of the product. Both terms apply.',
                'remember',
                ['Consumer market', 'Final users', 'Business market', 'A and B can be answers']
            ),
            $make(
                'What is the first step in buyer decision process;',
                'C',
                'The buyer decision process begins with need recognition, where the consumer identifies a need or problem. This is followed by information search, evaluation, purchase, and post-purchase behavior.',
                'remember',
                ['Purchase decision', 'Post purchase decision', 'Need recognition', 'Identifying and evaluating alternatives']
            ),
            $make(
                'Rahel regularly buys biscuits from Samuel\'s shop, however she is not loyal to one biscuit brand rather she regularly switches biscuits brands each time she made a purchase. Which one of the following buying behavior does Rahel\'s buying behaviour reflects?',
                'B',
                'Variety seeking buying behavior is characterized by low involvement and brand switching for the sake of variety, not dissatisfaction. Rahel switches brands regularly without loyalty.',
                'apply',
                ['Dissonance buying behavior', 'Variety seeking buying behavior', 'Habitual buying behavior', 'Complex buying behavior']
            ),
            $make(
                'One of the following cannot affect the buying behaviour of final consumer.',
                'B',
                'Consumer preference is an outcome or expression of buying behavior, not an external factor that affects it. Cultural aspects, social classes, and religion are external influences.',
                'evaluate',
                ['Cultural aspects', 'Consumer preference', 'Social classes', 'Religion']
            ),
            $make(
                'The customers that are highly involved in purchasing decision in buying products with significantly different brands may fall under one of the following consumer buying behaviour:',
                'A',
                'Complex buying behavior occurs when consumers are highly involved in the purchase and perceive significant differences among brands. This is typical for expensive, risky, or infrequently purchased products.',
                'remember',
                ['Complex buying behaviour', 'Dissonance reducing buying behaviour', 'Habitual buying behaviour', 'Variety seeking buying behaviour']
            ),
            $make(
                'The buyers buying behaviour can be affected by the following factors except:',
                'D',
                'All listed factors—social classes, psychological factors, and age/life cycle stage—affect buyer behavior. Therefore, none of the above is the exception.',
                'evaluate',
                ['Social classes', 'Psychological factors', 'Age and life cycle stage', 'None of the above']
            ),
            $make(
                'Identify the false statement among the alternatives provided',
                'A',
                'Habitual buying behavior is characterized by low involvement, not high involvement. Consumers buy familiar products out of habit.',
                'evaluate',
                ['In habitual buying behavior customers are highly involved in buying decision', 'Customers are highly involved in buying decision to decrease post purchase dissonance', 'Butterflies are profitable customers but they are not loyal', 'The reaction of the marketer for no demand should be promotional campaign']
            ),
            $make(
                'Almaz buys the product she need from any shop available nearby, she did not spend much time in assessing information about the product. Even if the product have different brands she is not loyal to any of the brands. Which type of consumer buying behavior have you observed?',
                'C',
                'Variety seeking behavior involves low involvement but significant brand switching. Almaz does not spend much time and switches brands frequently.',
                'apply',
                ['Complex buying behavior', 'Dissonance reducing buying behavior', 'Variety seeking buying behavior', 'Habitual buying behavior']
            ),
            $make(
                'Which of the following is true?',
                'D',
                'All statements are true. Marketers define core benefits first, non-durable goods are consumed quickly, and convenience products are bought frequently with minimal effort.',
                'evaluate',
                ['When designing products, marketers must first define the core of benefits that the product will provide to consumers.', 'Non-durable products are goods that are normally consumed quickly and used on one or a few usage occasions', 'Convenience products are consumer products and services that the customer usually buys frequently, immediately, and with a minimum comparison and buying effort.', 'All', 'None']
            ),
            $make(
                'For selecting marketing intermediaries all the following issues should be considered except.',
                'D',
                'Selecting intermediaries who order limited quantities would be inefficient and costly. Marketers prefer intermediaries who can order in bulk and distribute efficiently.',
                'apply',
                ['Intermediaries who reach their target market', 'Intermediaries who have a good reputation', 'Intermediaries who display and promote merchandise well', 'Intermediaries who order limited quantity', 'All', 'None']
            ),
            $make(
                'Of the following one is not the demographic variable used to segment market.',
                'A',
                'Occasions are a behavioral segmentation variable, not demographic. Education, age, income, and occupation are demographic variables.',
                'remember',
                ['Occasions', 'Education', 'Age', 'Income', 'Occupation', 'None']
            ),
            $make(
                'A marketing strategy in which companies focus on few or one target markets and few competitors are involves:',
                'C',
                'Niche marketing focuses on a small, well-defined segment with few competitors. Differentiated marketing targets multiple segments.',
                'remember',
                ['Differentiated marketing', 'Undifferentiated marketing', 'Niche marketing', 'Individual marketing']
            ),
            $make(
                'Which of the marketing mix element generates a revenue for the firm?',
                'B',
                'Price is the only marketing mix element that generates revenue. Product, place, and promotion are costs.',
                'remember',
                ['Product', 'Price']
            ),
            $make(
                'Which one of the following is not true about product life cycle?',
                'D',
                'In the maturity stage, competition is intense and marketing costs are high, so cost per customer is not low. Low cost per customer is characteristic of the introduction stage.',
                'evaluate',
                ['In the introduction stage Use cost-plus pricing strategy', 'In growth stage the company advertizes among early adopters and dealers', 'In the maturity stage the marketing strategy is to maximize profit while defending market share', 'In maturity stage there is low cost per customer', 'None']
            ),
            $make(
                'Company X and Company Y produce the same product if Mr x increase in a product\'s price as transportation, duty, and distributor margins are added to the factory price this situation is called __________.',
                'B',
                'Price escalation refers to the increase in a product\'s price as it moves through the distribution channel due to added costs such as transportation, duties, and margins.',
                'remember',
                ['Transfer pricing', 'Price escalation', 'Gray market good', 'Skimming']
            ),
            $make(
                '__________ entry modes are long-term non-equity associations between an international company and entity in a foreign target country',
                'B',
                'Contractual entry modes (licensing, franchising, management contracts) are long-term, non-equity associations between an international company and a foreign entity.',
                'remember',
                ['Exporting', 'Contractual', 'Greenfield', 'Acquisition']
            ),
            $make(
                'Which of the following is a categorical variable?',
                'D',
                'Categorical variables represent categories or groups, not numerical values. Eye color is categorical. Tire pressure, bank balance, and daily sales are numerical.',
                'remember',
                ['Tire pressure', 'Bank account balance', 'Daily sales in a store', 'Eye color']
            ),
            $make(
                'Over the past 10 years, the return on stock A has averaged 10.4% with standard deviation of 3.1%. The return on stock B has averaged 4.6% with standard deviation of 0.8%. Which of the following statement is true?',
                'B',
                'Relative variation is measured by coefficient of variation (CV = standard deviation/mean). CV for A = 3.1/10.4 = 0.298. CV for B = 0.8/4.6 = 0.174. Stock B has smaller relative variation.',
                'apply',
                ['Stock A has smaller relative variation than stock B', 'Stock B has smaller relative variation than stock A', 'Both stocks exhibit the same relative variation', 'Unable to tell with the given information']
            ),
            $make(
                'Suppose data are normally distributed with a mean of 120 and standard deviation of 30. Between what two values will approximately 68% of the data fall?',
                'C',
                'In a normal distribution, approximately 68% of data falls within one standard deviation of the mean. Mean ± 1 SD = 120 ± 30 = 90 to 150.',
                'apply',
                ['60&180', '105&135', '90&150', '30&210']
            ),
            $make(
                'A researcher is studying students in college in California. She takes a sample of 400 students from 10 colleges. The average age of all college students in California is',
                'B',
                'A parameter is a numerical value describing a characteristic of a population. The average age of all college students in California describes the population, making it a parameter. A statistic describes a sample.',
                'remember',
                ['statistic', 'A parameter', 'The median', 'A population', 'None of the above']
            ),
            $make(
                'Which of the following statements is the most accurate description for the concept of Standard deviation?',
                'D',
                'Standard deviation measures the average distance of data points from the mean. It is the square root of the variance (which is the squared average distance).',
                'remember',
                ['The total distance from the smallest score to the highest score.', 'The square root of the total distance from the smallest score to the highest score.', 'The squared average distance between all scores and the mean.', 'The average distance between a score and the mean.']
            ),
            $make(
                'A coin is tossed 5 times, what is the probability of getting exactly 3 heads?',
                'B',
                'Using binomial probability: P(X=3) = C(5,3) × (0.5)^3 × (0.5)^2 = 10 × 0.125 × 0.25 = 0.3125.',
                'apply',
                ['0.5', '0.3125', '0.1563', '0.03125']
            ),
            $make(
                'A university found that 20% of its students withdraw without completing the introductory statistics course. Assume that 20 students registered for the course. What is the probability that two or fewer will withdraw?',
                'B',
                'Using binomial distribution with n=20, p=0.2: P(X≤2) = P(X=0) + P(X=1) + P(X=2) = 0.0115 + 0.0576 + 0.1369 = 0.2060.',
                'apply',
                ['0.1369', '0.2060', '0.2054', '0.7940', 'None of the above']
            ),
            $make(
                'A manufacturer of screws has found that on an average 0.04 of the screws produced are defective. A random sample of 400 screws is examined for the proportion of defective screws. What is the probability that the proportion of defective screws in the sample is greater than 0.05?',
                'A',
                'Using normal approximation to binomial: μ = 0.04, σ = √(0.04×0.96/400) = 0.0098. Z = (0.05-0.04)/0.0098 = 1.02. P(Z > 1.02) = 0.1539.',
                'apply',
                ['0.1539', '0.3461', '0.4793', '0.0207', 'None of the above.']
            ),
            $make(
                'If we say that α = 0.10 for a particular hypothesis test, we are saying that:',
                'B',
                'Alpha (α) is the significance level, representing the probability of making a Type I error: rejecting the null hypothesis when it is actually true.',
                'understand',
                ['Ten percent is the probability for accepting a hypothesis that is true.', 'Ten percent is the risk we take of rejecting a hypothesis that is true.', 'Ten percent is the risk we take of accepting a hypothesis that is false.', 'A and B only.', 'A and C only.']
            ),
            $make(
                'A chi-square value can never be negative because:',
                'A',
                'The chi-square statistic is calculated by squaring the differences between observed and expected frequencies, so the result is always non-negative.',
                'remember',
                ['Differences between expected and observed frequencies are squared.', 'A negative value would mean that the observed frequencies were negative.', 'The absolute value of the differences is computed.', 'Only A and B.', 'None of the above.']
            ),
            $make(
                'Regression and correlation methods are related to which of the following issues?',
                'D',
                'Regression measures the rate of change, correlation describes the nature and strength of relationships. Together they address all listed issues.',
                'remember',
                ['Measuring the rate of change in one variable for a given change in another variable.', 'Bringing out the nature of relationship between any two variables.', 'Evaluating the strength of the relationship.', 'All of the above.', 'None of the above']
            ),
            $make(
                'Assume Ms. Mekdes is conducting research in Municipality on "assessment of causes of conflict" and there are 20 employees in the municipality, she wants to take 10 employees of the municipality as per her judgment, what type of sampling technique is it?',
                'B',
                'Purposive (judgmental) sampling involves selecting participants based on the researcher\'s judgment. Ms. Mekdes selects 10 employees based on her own judgment.',
                'apply',
                ['Quota', 'purposive', 'Systematic', 'Snow ball']
            ),
            $make(
                '----------is the process of reasoning from a part to the whole.',
                'A',
                'Inductive reasoning moves from specific observations (part) to general conclusions (whole). Deductive reasoning moves from general to specific.',
                'remember',
                ['Induction reasoning', 'deduction reasoning', 'subtraction reasoning', 'none']
            ),
            $make(
                'Which one of the following is not a primary data collection tool?',
                'A',
                'Journals and publications are secondary data sources. Questionnaires, focus groups, and observations are primary data collection tools.',
                'remember',
                ['Journals and Publications', 'Questionnaires', 'Focus group discussions', 'Observations']
            ),
            $make(
                'One of the following is not correct about criteria\'s for good research:',
                'D',
                'Experience actually increases confidence in research. Greater experience generally leads to greater confidence in research findings.',
                'evaluate',
                ['The researcher should report with complete frankness, flaws in procedural design and estimate their effects upon the findings.', 'The purpose of the research should be clearly defined and common concepts be used.', 'The research procedure used should be described in sufficient detail to permit another researcher to repeat the research for further advancement.', 'Experience has less value for Greater confidence in research']
            ),
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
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
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Management Model Exit Exam Arsi University seeded successfully with ' . count($questions) . ' questions.');
    }
}
