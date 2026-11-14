<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DillaUniversityPADMModelExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Public Administration%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Management%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%PADM%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'PADM-MODEL-2017';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Dilla University PADM Model Exam May 2017',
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

        $examTitle = 'Dilla University PADM Model Exam May 2017';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10084, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Dilla University PADM Model Exam May 2017 — complete questions with explanations covering public administration, NGOs, development theories, ethics, project management, budgeting, strategic management, organizational behavior, urban governance, and human resource management.',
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
            $labels = ['a', 'b', 'c', 'd', 'e', 'f'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => strtoupper($labels[$i] ?? chr(97 + $i)),
                    'option_text' => $choice,
                    'is_correct' => (strtoupper($labels[$i] ?? chr(97 + $i))) === strtoupper($answer) ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => strtoupper($answer),
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                '___ is a type of donation where one single donor, normally a donor government, deals directly with one single recipient government.',
                'A',
                'Bilateral aid is a direct government-to-government transfer from one donor country to one recipient country. Multilateral aid is channeled through international organizations such as the UN or World Bank.',
                'remember',
                ['Bilateral Aid', 'Multilateral Aid', 'Program Aid', 'Hard Aid']
            ),
            $make(
                'A first stage of conflict when conflict-promoting situations appear on the scene between individuals and groups',
                'B',
                'Latent conflict is the first stage, where conditions that can promote conflict (such as resource scarcity or goal differences) exist but have not yet been perceived by the parties.',
                'remember',
                ['Felt Conflict', 'Latent Conflict', 'Perceived Conflict', 'Manifest Conflict']
            ),
            $make(
                '___ is a field of study that investigates the impact that individuals, groups, and structure have on behavior within organizations',
                'D',
                'Organizational Behavior is the field that studies how individuals, groups, and organizational structure affect behavior within organizations.',
                'remember',
                ['Human Resource Management', 'Public Administration', 'Ethics', 'Organizational Behavior']
            ),
            $make(
                'In Theories and Politics of Development, the Theories seeks to show all except one:',
                'B',
                'Development theories do not assume one universally agreed model of development. They explore multiple paths and explanations.',
                'understand',
                [
                    'Explain and predict how Economies develop or not over time',
                    'Explain and predict as there is one agreed \'model of development\'',
                    'Explain and predict how barriers to growth can be identified and overcome',
                    'Explain and predict how Government can induce (start), sustain and accelerate growth with appropriate development polices',
                ]
            ),
            $make(
                'Which philosopher is most closely associated with deontological ethics?',
                'A',
                'Immanuel Kant is the central figure in deontological ethics. Mill and Bentham are associated with utilitarianism, and Aristotle with virtue ethics.',
                'remember',
                ['Immanuel Kant', 'John Stuart Mill', 'Jeremy Bentham', 'Aristotle']
            ),
            $make(
                'The type of aid allocated on the criterion of need, lower interest rate and without payment obligations is:',
                'D',
                'Soft aid refers to concessional assistance, including grants or low-interest loans with lenient repayment terms. Hard aid typically refers to loans with stricter, market-based terms.',
                'remember',
                ['Bilateral Aid', 'Multilateral Aid', 'Hard Aid', 'Soft Aid']
            ),
            $make(
                'A project cost Birr 100,000 cash outlays is estimated to generate Birr 25,000 returns for the coming 5 years. What will be the payback period for the project?',
                'C',
                'Payback period = Initial investment / Annual cash flow = 100,000 / 25,000 = 4 years.',
                'apply',
                ['3 years and 5 months', '3 years', '4 years', '4 years and 5 months']
            ),
            $make(
                'A project requires an investment of Br. 300,000. It is expected to generate an annual cash flow of Br. 60,000 per year over the life of the project. How long will it take to recover the investment?',
                'B',
                'Payback period = 300,000 / 60,000 = 5 years.',
                'apply',
                ['4 Years', '5 Years', '3.5 Years', '2.4 years']
            ),
            $make(
                'According to Rostow High Mass consumption, one is not included under the transition from underdevelopment to development through which all countries must pass.',
                'C',
                'Rostow\'s "High Mass Consumption" stage is characterized by a shift toward durable consumer goods and mass services, not by transferring managers and skilled labor to lagging regions.',
                'understand',
                [
                    'This stage occurs when a country/region exports many goods and services that it formerly used to import.',
                    'The leading sectors shift towards the production of durable consumers\' goods and the diffusion of services on mass basis.',
                    'During this stage, managers and skilled labor are transferred to the lagging region',
                    'At this stage, the society ceased to accept the further extension of modern technology as an overriding objective',
                ]
            ),
            $make(
                'Accounts relating to properties or assets are known as',
                'B',
                'Real accounts record assets and properties. Nominal accounts record income and expenses. Personal accounts record individuals and organizations.',
                'remember',
                ['Nominal account', 'Real account', 'Personal account', 'Representative account']
            ),
            $make(
                'All are a \'comparative advantage\' of NGOs over government agencies, but one?',
                'B',
                'This statement describes a disadvantage, not a comparative advantage. NGOs typically operate at lower cost and are more flexible than government agencies.',
                'understand',
                [
                    'NGOs reach the poor in remote areas where government reach does not exist or is ineffective',
                    'NGOs operate at higher cost due to the involuntary nature of their activities and higher technological overheads',
                    'NGOs promote local participation by working with community groups as partners, emphasizing self-help initiatives and local control of programs',
                    'NGOs innovate and adapt to local conditions and needs.',
                ]
            ),
            $make(
                'All are correct about Participant political culture except?',
                'D',
                'Participant political culture is characterized by high political awareness and participation. Having little awareness describes a parochial political culture.',
                'understand',
                [
                    'Understanding of how individuals and groups can influence decision-making.',
                    'Citizens have a high level of political awareness and information and have explicit orientations towards the political system as whole,',
                    'A notion of meaningful citizen\'s participation in politics.',
                    'Citizens have little awareness of or orientation towards either the political system as whole',
                ]
            ),
            $make(
                'All are factors that measures the extents of financial surplus expected from PE, except',
                'C',
                'Portfolio approaches are not measures of financial surplus from public enterprises. Critical financial ratios, rate of return, and total factor productivity are relevant measures.',
                'remember',
                ['The critical financial ratio', 'Rate of return', 'The portfolio approaches', 'Total factor productivity']
            ),
            $make(
                'All are fundraising strategies of NGOs, but one',
                'D',
                'Waiting for a government subsidy is not an active fundraising strategy. NGOs must actively pursue grants, income generation, and private donations.',
                'remember',
                [
                    'Grants/project funds provided by international funding agencies and international NGOs.',
                    'Income generation through training workshops or fundraising events',
                    'Private or individual donations',
                    'Waiting subsidy from the government',
                ]
            ),
            $make(
                'All are Organizational and Management Reform of Public Enterprise, except',
                'D',
                'Government ownership of 51% or more is an ownership characteristic, not an organizational and management reform.',
                'understand',
                [
                    'Radical change in management approach in the public enterprise sector',
                    'Enterprises\' operations must be filled with an entrepreneurial culture.',
                    'Ownership Reform',
                    'The whole of the capital stock or 51 per cent or over is owned by the government.',
                ]
            ),
            $make(
                'All are positive impacts of New Public Management on NGOs, except',
                'A',
                'Decreased autonomy is a negative impact, not a positive one.',
                'understand',
                [
                    'The new management and governance trends have decreased the autonomy of NGOs.',
                    'NGOs have clearer development direction than they had before.',
                    'In response to government requirements, the accountability of NGOs has been enhanced.',
                    'Service quality has improved, especially from the point of view of service users.',
                ]
            ),
            $make(
                'All are the basic reasons for project failure except',
                'C',
                'Community participation is generally a success factor, not a cause of failure.',
                'understand',
                [
                    'Poor project planning and preparation',
                    'Shortage of skilled manpower',
                    'Community participation in project planning and implementation',
                    'Lack of coordination among different project implementers',
                ]
            ),
            $make(
                'All are the dimension of internal environment which will affect Public Administration, except one',
                'D',
                'The political environment is an external environmental factor, not an internal organizational dimension.',
                'remember',
                [
                    'The organization itself and groups and individuals within the organization.',
                    'The material, financial and other resources available for the organization.',
                    'The organizational structure and the pattern of authority in the formal hierarchy.',
                    'Political Environment',
                ]
            ),
            $make(
                'All are the dimension of state administration of the modern era, but one',
                'C',
                'This describes pre-modern (traditional) administration, not modern state administration. Modern administration is based on merit and legal frameworks.',
                'understand',
                [
                    'Takes the form of public bureaucracy, and administrators were recruited on the basis of public law, became more formal.',
                    'More formal structure performing largely within a legal framework',
                    'The administrators are selected entirely at the discretion (upon the will) of the monarch and their official status was no better than the personal servants of the king',
                    'Tasks becoming by-and-large welfare concern and public oriented',
                ]
            ),
            $make(
                'All are the drawbacks in working with NGOs, except?',
                'B',
                'Cultural sensitivity is an advantage that helps NGOs adapt to local needs. It is not a drawback.',
                'understand',
                ['Restricted local participation', 'Cultural Sensitivity', 'Conflicts or misunderstandings with host partner', 'Lack of funding to complete projects and lack of transparency.']
            ),
            $make(
                'All are the factors led to the expansion of the role of the state, and thus of public administration, but one?',
                'C',
                'Market failure, not market adequacy, led to the expansion of the state\'s role. Industrialization, social costs, and political demand also contributed.',
                'understand',
                ['Industrialization', 'Social cost', 'Market Adequacy', 'Political demand']
            ),
            $make(
                'All are the factors that contributed to the emergence and expansion of urban centers in Ethiopia',
                'C',
                'Agricultural expansion is typically associated with rural development. Ethiopian urban centers emerged and expanded due to modernity, central government establishment, and external exposure.',
                'understand',
                ['The introduction of modernity', 'The establishment of central government', 'Expansion of agriculture', 'Exposure to the outside world']
            ),
            $make(
                'All are the impact of NPM reform in NGOs, except',
                'C',
                'The NPM philosophy is "less government, more governance," not "more government, less governance."',
                'understand',
                [
                    'The government monitored and supervised NGOs through formulating & implementation of legislations.',
                    'After the NPM reform, the government changed its attitude towards NGOs',
                    'The governments apply the concept of "More government but less governance" in managing NGOs.',
                    'The relationship between the government and an NGO appeared to be straightforward, with the roles and responsibilities of each party clearly defined.',
                ]
            ),
            $make(
                'All are the main strategies set by the state to define their relationships with NGOs, but one',
                'D',
                'Monitoring, coordination, and co-optation are the main strategies. Evaluation is more of a technical management function.',
                'remember',
                ['Monitoring', 'Coordination', 'Co-optation', 'Evaluation']
            ),
            $make(
                'All are the productivity goal of Public enterprises, but one?',
                'C',
                'Critical financial ratio is a financial indicator, not a productivity goal. Capacity utilization, consumption coefficient, and total factor productivity are productivity measures.',
                'remember',
                ['Capacity utilization', 'Consumption coefficient', 'The critical financial ratio', 'Total factor productivity']
            ),
            $make(
                'All are the role of ministry commerce on Public enterprises except one',
                'C',
                'Ministries of commerce typically promote exports and control imports, not the reverse.',
                'remember',
                ['Import licensing', 'Foreign exchange release', 'Promoting imports and controlling exports', 'Tariff protection']
            ),
            $make(
                'All are the success factors of NGOs, except',
                'C',
                'Accountability is a key success factor. Being unaccountable is a failure factor.',
                'understand',
                [
                    'Individual staff capacities, skills and aptitude, and their collective synergy',
                    'Organizational vision',
                    'Being unaccountable to funders, governing bodies or boards, staff and target groups.',
                    'Organizational capacity to attract and retain a staff body and individual staff of the ability or potential caliber necessary for running programs effectively.',
                ]
            ),
            $make(
                'All are under the categorization to their legal bases and major forms of management of PE, but one?',
                'C',
                'Government companies are not a standard legal form classification for public enterprises. The standard forms are department management, production and trading companies, and public corporations.',
                'remember',
                ['Department management', 'Production and trading Companies', 'Government Companies', 'Public Corporations']
            ),
            $make(
                'All are under the categorization to their legal bases and major forms of management of PE, but one?',
                'C',
                'Government companies are not a standard legal form classification for public enterprises. The standard forms are department management, production and trading companies, and public corporations.',
                'remember',
                ['Department management', 'Production and trading Companies', 'Government Companies', 'Public Corporations']
            ),
            $make(
                'All of the following are measures of development that are relative or qualitative in nature except one:',
                'B',
                'Economic development is typically measured quantitatively (e.g., GDP growth). Justice, equality, achievement-based rewards, and political modernization are more qualitative.',
                'understand',
                ['Justice and equality', 'Economic development', 'Criteria of rewards based on achievement rather than ascription', 'Political and administrative modernization']
            ),
            $make(
                'Among the following one is the disadvantage of lecture technique',
                'D',
                'The main disadvantage of the lecture technique is the lack of feedback from the audience. Low cost and suitability for large groups are advantages.',
                'remember',
                ['It has low cost', 'It can be used for very large groups', 'It advocates the principle of learning by practice', 'There is no feedback from the audience']
            ),
            $make(
                'Assume XYZ factory is well known for its production of chemical products. These chemicals are mostly used by different big companies. However, there are well skilled graduates and modern sophisticated technologies with moderate costs in the market; XYZ factory is facing the problem of skilled manpower, and lack of modern technologies, layoff of workers, financial downturn. In these situations, to be competitive enough, XYZ factory must uses _______ strategy.',
                'D',
                'The company faces internal weaknesses (lack of skilled manpower, lack of modern technology, layoffs, financial downturn) and external opportunities (skilled graduates and modern technologies available at moderate cost). WO strategy aims to overcome weaknesses by taking advantage of opportunities.',
                'apply',
                ['WT', 'SO', 'ST', 'WO']
            ),
            $make(
                'Choose the correct one about moral',
                'A',
                'Morality can change as acceptable social behavior changes with culture. It is not an absolute standard; professional practice is a narrower concept.',
                'understand',
                ['It may change as acceptable social behavior as the culture change.', 'It is an absolute standard of behavior.', 'It typically refers to professional practices and behavior.', 'All']
            ),
            $make(
                'Comparative advantage can be gained or improved through all of the following except one',
                'D',
                'All listed factors—education, R&D, and lower inflation—can improve comparative advantage. Therefore, none of the above is the exception.',
                'understand',
                ['Investment in education and training,', 'Research & development to improve competitiveness', 'Lower inflation rates than competitors', 'None of the above']
            ),
            $make(
                'Determining how tasks are to be grouped is part of which management function',
                'A',
                'Organizing involves determining how tasks are grouped, who reports to whom, and where decision-making authority lies.',
                'remember',
                ['Organizing', 'planning', 'Leading', 'Controlling']
            ),
            $make(
                'Each of these are basic elements of organizational structure, EXCEPT',
                'D',
                'The basic elements of organizational structure are work specialization, departmentalization, chain of command, span of control, centralization/decentralization, and formalization. "Span of Supervision" is not the standard term; "Span of Control" is.',
                'remember',
                ['Formalization', 'Departmentalization', 'Centralization', 'Span of Supervision']
            ),
            $make(
                'Factors that does not determine service quality is',
                'A',
                'The determinants of service quality are reliability, responsiveness, assurance, empathy, and tangibles. Liability is not one of them.',
                'remember',
                ['Liability', 'Responsiveness', 'Assurance', 'Tangibility']
            ),
            $make(
                'From the following alternatives, one is odd about the purpose of fundraising',
                'C',
                'The goal of fundraising is to diversify income sources and reduce dependency, not to increase dependency on any single source.',
                'understand',
                [
                    'Diversify and increase the number of different income sources the organization has',
                    'Develop and expand, or consolidate and maintain, the existing workforce and programme or service.',
                    'Increase financial dependency on funds received from any one source or any international funding agency.',
                    'Enhance long term organizational sustainability.',
                ]
            ),
            $make(
                'From the following Conflict Management which strategy is based on win-lose principle of managing conflicts',
                'D',
                'Competing is a win-lose strategy in which one party pursues its own interests regardless of the other party\'s concerns.',
                'remember',
                ['Avoidance', 'Collaborating', 'Accommodating', 'Competing']
            ),
            $make(
                'Identify the administrative systems of developed countries',
                'D',
                'Developed countries are characterized by merit-based recruitment. Deficient bureaucracies, non-merit recruitment, and widespread corruption are features of developing countries.',
                'remember',
                ['Deficient bureaucracies', 'Non-merit recruitment of personnel', 'Widespread corruptions', 'Merit based recruitment of personnel']
            ),
            $make(
                'Immediate Supervisor is the most fit candidate to appraise the performance of his or her subordinates. Why?',
                'C',
                'The immediate supervisor is best positioned to appraise performance because training and developing subordinates is a core supervisory responsibility, and the supervisor directly observes their work.',
                'understand',
                [
                    'No one is more familiar with the subordinate\'s performance than his or her peer\'s',
                    'Subordinate has the responsibility of managing a particular unit',
                    'Training and development of subordinates is an important element in every supervisor task.',
                    'It is useful in assessing an employer\'s ability to communicate',
                ]
            ),
            $make(
                'In Herzberg\'s Two Factor Theory, which is considered as hygiene factor?',
                'D',
                'Salary is a hygiene factor. Its presence does not motivate employees, but its absence causes dissatisfaction. Responsibility, recognition, and achievement are motivators.',
                'remember',
                ['Responsibility', 'Recognition', 'Achievement', 'Salary']
            ),
            $make(
                'In the input Stage, the strategy-formulation analytical framework consists of all except:',
                'A',
                'The Competitive Profile Matrix (CPM) belongs to the matching stage, not the input stage. The input stage includes the EFE Matrix, IFE Matrix, and SWOT Matrix.',
                'remember',
                [
                    'The competitive Profile Matrix.',
                    'Strengths-Weaknesses-Opportunities-Threats Matrix.',
                    'External Factor Evaluation Matrix.',
                    'The internal Factor Evaluation Matrix.',
                ]
            ),
            $make(
                'International trade have the following role except one',
                'C',
                'International trade promotes specialization, not decreases it.',
                'understand',
                ['Improves consumer choice', 'Improves total welfare', 'Decrease specialization', 'Stimulates high productivity']
            ),
            $make(
                'It defines the fundamental purpose of an organization or an enterprise, succinctly describing why it exists.',
                'C',
                'The mission statement defines the fundamental purpose and reason for the organization\'s existence.',
                'remember',
                ['Vision', 'Goal', 'Mission', 'strategy']
            ),
            $make(
                'OMEGA Company is a company working in X country. As of the report of different international organizations, this country is considered to be failed state. There are frequent terrorist attacks, occasional civil wars, and political chaos. Moreover, the company is highly vulnerable to greater competitive liabilities because; the company uses obsolete technology, Low employee morale, Poor track record in implementing strategy, too narrow product line and etc. Thus, for its survival and sustainability, OMEGA Company must use _______ strategy',
                'A',
                'The company faces severe external threats (terrorist attacks, civil wars, political chaos) and internal weaknesses (obsolete technology, low morale, poor strategy track record, narrow product line). WT strategy is a defensive strategy aimed at reducing weaknesses and avoiding threats.',
                'apply',
                ['WT', 'SO', 'ST', 'WO']
            ),
            $make(
                'One is correct about Macro studies in the level of analysis of comparative PA',
                'A',
                'Macro studies compare entire administrative systems of countries, not local governments or specific services.',
                'remember',
                ['Comparison of the administrative systems of Ethiopia and USA', 'Comparison of local government of Ethiopia and USA', 'Comparisons of a telecom service of Ethiopia and Kenya.', 'None of the above']
            ),
            $make(
                'One is different from the others',
                'C',
                'The assessment centre method is a comprehensive, multi-method evaluation approach. Checklist, critical incident, and forced distribution are single-technique performance appraisal methods.',
                'remember',
                ['Checklist', 'Critical incident method', 'Assessment centre method', 'Forced distribution method']
            ),
            $make(
                'One is not correct about off job training',
                'A',
                'A disadvantage of off-the-job training is that trainees may adjust more slowly when returning to the workplace, not more rapidly.',
                'understand',
                [
                    'Trainees acclimatize/adjust more rapidly',
                    'Wider range of facilities and equipment are available The trainee can learn a job in planned stages',
                    'It is free from the pressures and distractions of organization\'s life',
                    'Wider range of facilities and equipment are available.',
                ]
            ),
            $make(
                'One is the best difference between Administration and Public Administration',
                'A',
                'Administration is the broader concept encompassing all types of organizational management. Public Administration is a subset specifically concerned with government administration.',
                'understand',
                ['The former is broader', 'The latter is broader', 'The former means Governmental Administration', 'The two are similar']
            ),
            $make(
                'One of the following is a list of some professions where budget estimation is required, except.',
                'C',
                'Accountants primarily record and report financial information. Budget estimation is typically the responsibility of administrators, project managers, and financial advisors.',
                'remember',
                ['Administrators', 'Construction project manager', 'Accountant', 'Financial advisor']
            ),
            $make(
                'One of the following is a reason for the increasing of public budget expenditure',
                'D',
                'Population growth, expansion of state functions, and urbanization all contribute to increasing public budget expenditure.',
                'understand',
                ['Population growth', 'Expansion of traditional functions of the state', 'Increasing of urbanization', 'All are answers']
            ),
            $make(
                'One of the following is not among the major determinants of administrative conduct in the public sector.',
                'D',
                'Public administrators provide public services, not political services. The legal framework, citizens, and political construct are the major determinants.',
                'remember',
                [
                    'The legal framework',
                    'The citizens and users of public services',
                    'The political construct of which public administrators are a part',
                    'The administrators and public employees who provide political services.',
                ]
            ),
            $make(
                'One of the following is not correct about urban governance',
                'D',
                'Urban governance addresses the needs and challenges of urban areas, not agricultural regions.',
                'understand',
                [
                    'It involves crafting policies and plan',
                    'It is a process through which urban spaces are managed',
                    'It involves delivery of essential services',
                    'It address unique needs and challenges of agricultural regions',
                ]
            ),
            $make(
                'One of the following is not correctly expressed about public budgets:',
                'B',
                'Public budgets are not merely annual balancing exercises. They reflect socio-economic development vision, fiscal objectives, and policy priorities.',
                'understand',
                [
                    'It reflects governments view of socio-economic dev\'t of the country',
                    'It is Simply and only an exercise in balancing revenues & expenditures one year at a time',
                    'The declaration of the fiscal & economic dev\'t objectives of the country',
                    'It is the financial plan of action for the year, reflecting government priorities on expenditure, revenue, and overall macro-economic policy.',
                ]
            ),
            $make(
                'One of the following is not true for determination of project location in a given areas.',
                'C',
                'A project manufacturing perishable products should be located close to the market center, not far from it.',
                'understand',
                [
                    'A project based on imported raw material may be located near a port',
                    'A resource based project plant should be located close to the sources of raw materials',
                    'A project manufacturing perishable product should be located far from the center of',
                    'Labour intensive projects must be located close the center of cheap labor',
                ]
            ),
            $make(
                'One of the following is the characteristic of organic organizational design',
                'A',
                'Organic organizational design is characterized by decentralization, low formalization, and low centralization, allowing flexibility and adaptability.',
                'remember',
                ['Decentralized structure', 'High formalization', 'High centralization', 'Maximum efficiency']
            ),
            $make(
                'One of the following is True about Tying Aid',
                'D',
                'All statements accurately describe tied aid: donors use aid to impose their priorities, show arrogance in assuming they know better, and the aid may be ineffective because recipient countries may not fully support projects that do not reflect their own priorities.',
                'understand',
                [
                    'Donor uses aid as leverage to force its own idea of priorities upon the developing country',
                    'Somewhat the arrogance of aid donors to believe that they know the priorities of development better than the development of the recipient country',
                    'It may be ineffective because a country will not be wholehearted in supporting projects that do not reflect its own priorities',
                    'All of the above',
                ]
            ),
            $make(
                'One of the following product life cycle stages is incorrectly matched',
                'A',
                'Gaining initial market acceptance is characteristic of the introduction stage, not the growth stage. The growth stage is characterized by rapidly increasing sales.',
                'understand',
                [
                    'Growth stage: the company attempts to gain initial market acceptance',
                    'Introduction stage: the company attempts to gain initial market acceptance',
                    'Maturity stage: sales volume continues to increase slowly',
                    'Decline phase: sales begin to decline and profits drop swiftly.',
                ]
            ),
            $make(
                'Some areas of agreement between Top down and Bottom up development approaches for alleviating poverty includes all except one:',
                'B',
                'Both approaches agree on more attention to human resource development, planning in functional economic areas, and wider diffusion of agricultural innovation. They do not agree on lesser efforts to curb population growth.',
                'understand',
                [
                    'More attention to human resource development',
                    'Lesser efforts to curb population growth',
                    'Planning in terms of functional economic areas',
                    'Wider and more rapid diffusion of agricultural innovation',
                ]
            ),
            $make(
                'The budget evaluation begins at the institutional level by',
                'A',
                'Budget evaluation at the institutional level begins with the internal auditor, who reviews the institution\'s financial operations.',
                'remember',
                ['The internal auditor', 'Ministry of finance', 'General auditor', 'External auditors']
            ),
            $make(
                'The different steps of project or program cycle are',
                'C',
                'The project/program cycle typically includes: initial assessment, planning, implementation, monitoring, and evaluation.',
                'remember',
                ['Plan, implement, monitor, evaluate', 'Initial assessment, planning, implementation, evaluate', 'Initial assessment, planning, implement, monitor, evaluate', 'Planning, implement, monitor, evaluate']
            ),
            $make(
                'The distinction between basic and essential service lie on',
                'B',
                'Basic services are provided at local government discretion, while essential services are mandatory and sanctioned by law.',
                'remember',
                [
                    'The latter is mandatory.',
                    'The former is left for local government discretion for decision.',
                    'The latter is sanctioned by law.',
                    'The former intends to improve the quality of life.',
                ]
            ),
            $make(
                'The highest need assumed in Maslow\'s Theory',
                'B',
                'Maslow\'s hierarchy from lowest to highest: Physiological → Security → Social (Belongingness) → Esteem → Self-actualization. Self-actualization is the highest need.',
                'remember',
                ['Belongingness', 'Self-actualization', 'Esteem', 'Cognitive']
            ),
            $make(
                'The importance service excellence exclude:',
                'B',
                'Frequent clashes with customers are the opposite of service excellence. Service excellence promotes branding, positive feedback, and customer attraction.',
                'remember',
                ['Branding', 'Frequent clash with customers', 'positive feedback', 'attract more customers']
            ),
            $make(
                'The initial stages of strategic management is',
                'D',
                'Strategic management begins with environmental scanning, which involves analyzing internal and external factors before formulating strategy.',
                'remember',
                ['Strategy implementation', 'Evaluation and control', 'Strategy formulation', 'Environmental scanning']
            ),
            $make(
                'The rational comprehensive approach policy making was criticized for the following reason except one',
                'A',
                'This is the ideal characteristic of the approach, not a criticism. Criticisms include the impossibility of collecting all information, high cost and time, and erroneous assumptions about ranking values.',
                'understand',
                [
                    'All alternatives and values are taken into account and logically selected',
                    'It is practically impossible to collect all information and make a complete list of policy options,',
                    'The approach is time consuming and expensive',
                    'The assumptions that values can be ranked and classified is erroneous',
                ]
            ),
            $make(
                'The reliability dimension in service quality include all the following except:',
                'D',
                'Delaying notification to customers is the opposite of reliability. Reliability includes regularity, consistency, and timely notification.',
                'remember',
                ['Regularity', 'attitude towards complains', 'Consistency', 'dalliance to inform customers']
            ),
            $make(
                'The strategic management effort begins with:',
                'D',
                'Strategic management begins with creating the organizational vision, which then guides the mission, objectives, and goals.',
                'remember',
                ['Defining the Mission', 'Establishing the Objective', 'Setting organizational Goal', 'Creation of organizational vision']
            ),
            $make(
                'Trade policy reform is closely linked to all of the following except one',
                'C',
                'Trade reform generally replaces quantitative restrictions with tariffs, not the other way around.',
                'understand',
                ['Liberalization in capital', 'Liberalization in domestic product markets', 'Replacing tariff restrictions with quantitative', 'Liberalization in macroeconomic policy']
            ),
            $make(
                'What is not true about virtue-based ethics?',
                'A',
                'Virtue ethics emphasizes being a good person rather than merely doing good deeds. It focuses on character traits and virtues.',
                'understand',
                ['It emphasize on doing good deeds rather than being a good person.', 'It looks inward at the qualities that characterize an exemplary person.', 'It links morally desirable ethics virtues to moral or ethical actions.', 'None']
            ),
            $make(
                'What is Spillover Effect',
                'C',
                'The spillover effect occurs when one aspect of an employee\'s performance influences the evaluation of their entire performance.',
                'remember',
                [
                    'It refers to allowing past performance appraisal ratings to unjustifiably influence current ratings',
                    'It occurs when the rater\'s assessment is influenced by previously held beliefs',
                    'It takes place when one aspect of an individual\'s performance influences the evaluation of the entire performance of an individual.',
                    'The rater\'s ratings are heavily influenced either by behavior exhibited by the ratee during the early stages of the review period.',
                ]
            ),
            $make(
                'Which internal factor most directly affects a company\'s ability to exploit external opportunities?',
                'C',
                'Organizational culture is an internal factor. Market trends, competitor pricing, and government regulation are external factors.',
                'understand',
                ['Market trend', 'Competitor pricing', 'Organizational culture', 'Government regulation']
            ),
            $make(
                'Which of the following association is correct?',
                'A',
                'Internal exchange means someone within the organization provides the service. External exchange involves providing services to external customers.',
                'remember',
                [
                    'Internal exchange => someone provide the service',
                    'External exchange => produce the service for them selves',
                    'Internal exchange, produce the service for them selves',
                    'External exchange, fully participate to produce the service for them selves',
                ]
            ),
            $make(
                'Which of the following best illustrates the relationship between administrative ethics and organizational structure in a public organization?',
                'D',
                'All three statements are correct. Structure reflects social values, determines ethical decision-making values, and can support ethics by clarifying roles and accountability.',
                'understand',
                [
                    'Organizational structure is a key determinant of the values that frame ethical decision-making.',
                    'The structure of public organizations reflects social values',
                    'A well-defined organizational structure can support ethical decision-making by clarifying roles and accountability.',
                    'All',
                ]
            ),
            $make(
                'Which of the following is an area developed without legal authorization with limited infrastructure',
                'A',
                'A squatter settlement is an area developed without legal authorization, often with limited infrastructure and insecure tenure.',
                'remember',
                ['Squatter settlement', 'Slum', 'Sprawl', 'Rural settlement']
            ),
            $make(
                'Which of the following is correct?',
                'B',
                'Service excellence is best defined as delivering what is promised and dealing well with customer problems and expectations.',
                'understand',
                [
                    'Service quality is attained by the ability of service user to satisfy their motives through better performance in a business.',
                    'Service excellence can be defined as a state of delivering what is promised and dealing well with problems and expectations of customers.',
                    'Responsiveness is the willingness to help customers and provide them swift services focusing on promptness, punctuality, presence and professional commitment.',
                    'Service is an intangible item, for its being quality tangible physical facilities has no relevance.',
                ]
            ),
            $make(
                'Which of the following is not included under urban management',
                'C',
                'Urban management includes economic resource administration, service provision, and investment promotion. Creating unemployment is not a goal.',
                'remember',
                ['Administration of urban economic resources', 'Provision of services', 'Creation of unemployment', 'Promotion of investment']
            ),
            $make(
                'Which one is not a characteristic of the budget cycle?',
                'C',
                'The budget cycle is typically annual and short-term in nature, which is one of its criticisms. It does not inherently incorporate a long-term perspective.',
                'understand',
                [
                    'Establishes linkages to broad organizational goals',
                    'The public budgeting cycle plays a central role in shaping budgetary expectations & outcomes',
                    'Incorporates a long-term perspective',
                    'Focuses budget decisions on results & outcomes',
                ]
            ),
            $make(
                'Which one is not correct about government funds',
                'D',
                'Capital project funds are used for major capital facilities. The General Fund is used for most typical governmental functions.',
                'remember',
                [
                    'Special revenue fund - are used to account for the proceeds of specific revenue resources that are legally restricted to expenditures for specified purposes',
                    'General fund- It is the main operating fund of the government',
                    'Capital project fund. This is a financial resource to be used for the acquisition or construction of major capital facilities',
                    'Capital project fund. are used to account for most typical governmental functions.',
                ]
            ),
            $make(
                'Which one is not true?',
                'D',
                'This statement describes lay-off, not suspension. Suspension is typically a temporary disciplinary action.',
                'understand',
                [
                    'A resignation refers to the termination of employment at the instance of the employee.',
                    'A lay-off is a temporary separation of the employee from his or her employer at the instance of the employer.',
                    'Dismissal is the termination of services as a punishment for some major offences done by the employee.',
                    'Suspension is the termination of the services of employees because of the replacement of labor by machines or the closure of a department.',
                ]
            ),
            $make(
                'Which one of the following is correct?',
                'C',
                'Absenteeism is correctly defined as the failure of employees to report to work when scheduled.',
                'remember',
                [
                    'Shifting of an employee to a different job which has better working hours, better location and pleasant working conditions can be considered as promotion.',
                    'Unavoidable absenteeism arises because of night shifts, earning extra income, indebtedness, lack of job security, job dissatisfaction and unfriendly supervision.',
                    'Absenteeism is the failure on the part of employees to report to work though they are scheduled to work.',
                    'A transfer is a change in the job of an employee with a change in responsibilities or remuneration.',
                ]
            ),
            $make(
                'Which one of the following is false about strategic Evaluation',
                'D',
                'Strategy evaluation should be continuous, not only at the end of specified periods, so that problems can be detected and addressed promptly.',
                'understand',
                [
                    'Strategy evaluation should initiate managerial questioning of expectations and assumptions',
                    'Strategy evaluation is necessary for all sizes and kinds of organizations.',
                    'Timely evaluations can alert management to problems or potential problems before a situation becomes critical',
                    'Strategy evaluation should be performed at the end of specified periods of time',
                ]
            ),
            $make(
                'Which one of the following is not taken as non-discounting methods of financial analysis of a project worth.',
                'C',
                'Internal Rate of Return (IRR) is a discounted method that considers the time value of money. Simple rate of return, payback period, and benefit-cost ratio are non-discounting methods.',
                'remember',
                ['Simple Rate of Return', 'Payback period', 'Internal Rate of Return', 'Benefit cost Ratio']
            ),
            $make(
                'Which one of the following is not the cause for the emergence of informal sector',
                'A',
                'Economic benefit is a result or motivation, not a cause. The causes include low skills, formal sector inability to absorb labor, and agricultural sector failure to create employment.',
                'understand',
                ['Economic benefit', 'Low skill and education', 'Failure of formal sector to absorb labor', 'Failure of agriculture sector to create employment']
            ),
            $make(
                'Which one of the following is the correct arrangement the Maslow\'s need hierarchy',
                'B',
                'Maslow\'s hierarchy from lowest to highest: Physiological → Security → Social → Esteem → Self-actualization.',
                'remember',
                ['Physiological needs', 'Esteem', 'Security', 'Self-actualization', 'Social needs']
            ),
            $make(
                'Which one of the following types of budget is more effective in producing desired results, linked to planning process, more innovative, and more flexible',
                'C',
                'Zero-Based Budgeting requires each department to justify its entire budget from zero each year, making it more effective, linked to planning, innovative, and flexible.',
                'remember',
                ['Outcome-Based Budgeting', 'Target-Based Budgeting', 'Zero-Based Budgeting (ZBB)', 'Program Budgeting']
            ),
            $make(
                'Which principle is central to utilitarianism?',
                'C',
                'Utilitarianism\'s central principle is the greatest happiness principle: maximizing happiness and minimizing suffering for the greatest number of people.',
                'remember',
                ['Always follow absolute moral rules', 'Do what is natural and virtuous', 'Maximize happiness and minimize suffering for the greatest number', 'Obey authority figures regardless of consequences']
            ),
            $make(
                'Which type of local government budget lays out the anticipated spending that will be done by all public agencies during the upcoming year',
                'A',
                'The annual operating budget lists the anticipated spending of all public agencies during the upcoming year.',
                'remember',
                ['Annual operating budget', 'Capital budget', 'Enterprise budget', 'Utilities budget']
            ),
            $make(
                'Why people migrate from rural to urban areas?',
                'C',
                'Land shortage in rural areas is a major push factor driving rural-to-urban migration.',
                'understand',
                ['Employment opportunity in rural area', 'Better facility in rural area', 'Land shortage in rural area', 'Hardship in urban center']
            ),
            $make(
                'Why urban centers are exposed for problems of urban finance',
                'B',
                'Subjective tax assessment leads to inefficient tax collection and revenue leakage, contributing to urban finance problems.',
                'understand',
                ['Because of institutional efficiency', 'Because of subjective tax assessment', 'Because of declining population', 'Because of robust legal backing']
            ),
            $make(
                '___ is a patrician model, where the winning party appoints it\'s own people in the position of top management',
                'A',
                'The patronage model is a system where the winning political party appoints its supporters and allies to top management positions.',
                'remember',
                ['Patronage model', 'Bureaucratic model', 'Public Enterprise model', 'Public management model']
            ),
            $make(
                '___ is an approach where government resettle urban population in to rural settlement where the ecology is appropriate for living',
                'B',
                'Rustication policy refers to government programs that relocate urban populations to rural settlements.',
                'remember',
                ['Satellite city policy', 'Rustication policy', 'Closed city policy', 'Integrated rural development policy']
            ),
            $make(
                '___ is moving of budgeted funds between public bodies, without changing the total approved budget.',
                'A',
                'Budget transfer is the movement of budgeted funds between public bodies without changing the total approved budget.',
                'remember',
                ['Budget transfer', 'Supplementary budget', 'Budget ceiling', 'Supplementary appropriation']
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

        $this->command->info('Dilla University PADM Model Exam May 2017 seeded successfully with ' . count($questions) . ' questions.');
    }
}
