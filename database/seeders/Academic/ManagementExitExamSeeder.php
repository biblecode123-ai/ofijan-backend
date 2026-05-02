<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10004;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 32,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "Which of the following refers to the process of getting things done, effectively and efficiently, through and with other people?", 'answer' => "a", 'explanation' => "This is the classic definition of management. Effectiveness refers to achieving goals, while efficiency refers to doing so with minimal waste.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the SWOT analysis framework, \"Opportunities\" and \"Threats\" are considered:", 'answer' => "b", 'explanation' => "SWOT analysis looks at internal factors (Strengths/Weaknesses) and external factors (Opportunities/Threats) arising from the market or environment.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which management function involves setting goals, establishing strategies, and developing plans to coordinate activities?", 'answer' => "c", 'explanation' => "Planning is the primary management function that defines the direction of the organization and the means to get there.",
                'options' => [
                ]
            ],
            [
                'question_text' => "According to Henri Fayol, how many principles of management are there?", 'answer' => "d", 'explanation' => "Henri Fayol developed 14 principles of management, including division of work, authority, and unity of command, which laid the foundation for modern management.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A manager who has a \"Theory X\" view of employees believes that they:", 'answer' => "a", 'explanation' => "Douglas McGregor\'s Theory X assumes that employees are inherently lazy, dislike work, and must be coerced or closely supervised.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which decision-making condition exists when the decision-maker can estimate the probability of certain outcomes?", 'answer' => "b", 'explanation' => "Decision-making under risk occurs when the manager has enough historical data or information to assign probabilities to various alternatives.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Span of Control\" refers to:", 'answer' => "c", 'explanation' => "Span of control is an organizational principle that defines the number of subordinates a manager can effectively and efficiently direct.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of locating, identifying, and attracting capable applicants is called:", 'answer' => "a", 'explanation' => "Recruitment is the HRM process intended to create a pool of qualified candidates for a specific job opening.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is an example of a \"Technical Skill\" for a manager?", 'answer' => "d", 'explanation' => "Technical skills involve specialized knowledge or expertise in a specific field, such as accounting, engineering, or computer programming.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A visual representation of an organization\'s structure, showing the hierarchy and reporting relationships, is a:", 'answer' => "b", 'explanation' => "An organizational chart provides a clear picture of the formal authority levels and the chain of command within a company.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which theory of motivation suggests that behavior is a function of its consequences?", 'answer' => "b", 'explanation' => "Reinforcement theory focuses on the idea that rewarded behavior is likely to be repeated, while punished behavior is less likely to recur.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In Maslow’s Hierarchy of Needs, the need for air, food, drink, and shelter are classified as:", 'answer' => "a", 'explanation' => "Physiological needs are the most basic biological requirements for human survival and form the base of Maslow’s pyramid.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which leadership style is characterized by a leader who centralizes authority and dictates work methods?", 'answer' => "c", 'explanation' => "Autocratic (or Dictatorial) leadership involves total control by the leader with little to no input from subordinates.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Herzberg’s Two-Factor Theory identifies \"Hygiene Factors\" as those that:", 'answer' => "d", 'explanation' => "According to Herzberg, hygiene factors (like salary and working conditions) do not motivate if present, but cause dissatisfaction if absent.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The leadership grid (Managerial Grid) evaluates leaders based on which two dimensions?", 'answer' => "b", 'explanation' => "Developed by Blake and Mouton, the grid measures \"Concern for People\" and \"Concern for Production.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of monitoring activities to ensure they are being accomplished as planned is:", 'answer' => "a", 'explanation' => "Controlling is the management function that compares actual performance against standards and takes corrective action.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is an example of an \"Intrinsic\" motivator?", 'answer' => "c", 'explanation' => "Intrinsic motivation comes from internal rewards, such as a sense of personal achievement or enjoying the task itself.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A performance appraisal method that evaluates an employee based on feedback from supervisors, peers, and subordinates is:", 'answer' => "d", 'explanation' => "The 360-degree appraisal provides a comprehensive view of performance by gathering data from all stakeholders surrounding the employee.",
                'options' => [
                ]
            ],
            [
                'question_text' => "According to the Path-Goal Theory, a leader who lets subordinates know what is expected of them is using:", 'answer' => "a", 'explanation' => "Directive leadership involves providing specific guidance and clarifying expectations to help employees reach their goals.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The stage of group development characterized by conflict and competition as members settle on roles is:", 'answer' => "b", 'explanation' => "In Tuckman’s Model, the \"Storming\" stage is where members push boundaries and conflict arises before the group reaches cohesion.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the communication process, the conversion of a message into a symbolic form is known as:", 'answer' => "b", 'explanation' => "Encoding is the process where the sender translates thoughts or information into a form (words, symbols, gestures) that can be transmitted.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a barrier to effective communication?", 'answer' => "d", 'explanation' => "Filtering occurs when a sender manipulates information so that it will be seen more favorably by the receiver, distorting the truth.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A system of shared meaning and beliefs held by organizational members that determines how they act is:", 'answer' => "a", 'explanation' => "Organizational culture acts as the \"personality\" of the company, guiding employee behavior and decision-making.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following refers to the principles, values, and beliefs that define right and wrong behavior?", 'answer' => "c", 'explanation' => "Ethics in a business context provides the framework for determining what constitutes acceptable conduct for individuals and the organization.",
                'options' => [
                ]
            ],
            [
                'question_text' => "An organization’s obligation, beyond that required by law and economics, to pursue long-term goals that are good for society is:", 'answer' => "b", 'explanation' => "Corporate Social Responsibility (CSR) reflects a company’s commitment to social and environmental well-being alongside profit-seeking.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The set of controllable tactical marketing tools—product, price, place, and promotion—is called the:", 'answer' => "a", 'explanation' => "The Marketing Mix (or the 4 Ps) represents the primary tools managers use to influence the demand for their products.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:", 'answer' => "c", 'explanation' => "Market Segmentation allows companies to tailor their marketing efforts to specific subgroups rather than trying to appeal to the entire market at once.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which stage of the Product Life Cycle (PLC) is characterized by rapid market acceptance and increasing profits?", 'answer' => "b", 'explanation' => "The Growth stage is where sales rise quickly as more customers become aware of the product and competitors begin to enter the market.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The financial statement that reports a company’s assets, liabilities, and equity at a specific point in time is the:", 'answer' => "d", 'explanation' => "The Balance Sheet provides a snapshot of a company’s financial position, following the equation: Assets = Liabilities + Equity.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of introducing a new employee to their job and the organization is known as:", 'answer' => "a", 'explanation' => "Orientation (or onboarding) helps new hires adjust to the social and performance aspects of their new jobs quickly and smoothly.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The physical arrangement of resources (including people) in the production process is called:", 'answer' => "b", 'explanation' => "Facility layout refers to the configuration of departments, work centers, and equipment to ensure a smooth flow of work.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which financial ratio measures a company’s ability to meet its short-term obligations using its most liquid assets?", 'answer' => "c", 'explanation' => "The Quick Ratio (or Acid-Test Ratio) excludes inventory from current assets to provide a stricter measure of immediate liquidity.",
                'options' => [
                ]
            ],
            [
                'question_text' => "An organizational design that groups together similar or related occupational specialties is a:", 'answer' => "a", 'explanation' => "Functional structure organizes the company by specialty (e.g., Marketing, Finance, HR), allowing for deep expertise in each area.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In Porter’s Five Forces model, the threat of new entrants is high when:", 'answer' => "d", 'explanation' => "Low barriers to entry (such as low startup costs or lack of specialized knowledge) make it easier for new competitors to enter the market.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A production system in which inventory is received and used only as it is needed is called:", 'answer' => "b", 'explanation' => "Just-In-Time (JIT) manufacturing reduces waste and inventory costs by coordinating supplies to arrive exactly when production begins.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The obligation or expectation to perform any assigned duties is known as:", 'answer' => "a", 'explanation' => "Responsibility is the duty to carry out the tasks that have been assigned through the delegation of authority.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A strategy of setting a high price for a new product to \"skim\" maximum revenues layer by layer from the segments willing to pay the high price is:", 'answer' => "c", 'explanation' => "Market-skimming pricing is often used for innovative tech products before lowering prices to reach more price-sensitive customers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a non-monetary reward used to motivate employees?", 'answer' => "d", 'explanation' => "Job enrichment involves adding more meaningful tasks and responsibilities to a job to make it more challenging and rewarding.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A temporary endeavor undertaken to create a unique product, service, or result is a:", 'answer' => "b", 'explanation' => "This is the standard definition of a Project, distinguishing it from ongoing, repetitive business operations.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of managing the entire sequence of activities and information flows along the entire value chain is:", 'answer' => "a", 'explanation' => "Value chain management focuses on optimizing every step from raw material procurement to the final delivery to the customer.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following refers to the process of choosing the best candidate from a pool of qualified applicants?", 'answer' => "b", 'explanation' => "While recruitment creates the pool, selection is the specific process of evaluating candidates to decide who is best suited for the role.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The ability to influence a group toward the achievement of a vision or set of goals is:", 'answer' => "a", 'explanation' => "Leadership is defined by the capacity to inspire and guide others toward a shared objective, distinct from formal management authority.",
                'options' => [
                ]
            ],
            [
                'question_text' => "According to the Big Five Model of personality, a person who is good-natured, cooperative, and trusting is high in:", 'answer' => "c", 'explanation' => "Agreeableness measures an individual’s tendency to be compassionate and cooperative rather than suspicious and antagonistic.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A strategy that involves expanding a company’s business into different industries is:", 'answer' => "d", 'explanation' => "Diversification is a corporate strategy to enter new markets or industries that are distinct from the company’s current operations.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a systematic study of the tasks, duties, and responsibilities of a job?", 'answer' => "b", 'explanation' => "Job analysis provides the foundation for job descriptions and specifications by detailing exactly what a role entails.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The tendency for individuals to expend less effort when working collectively than when working individually is:", 'answer' => "a", 'explanation' => "Social loafing often occurs in larger groups where individual accountability is low, leading members to \"ride\" on the efforts of others.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Utilitarian\" view of ethics suggests that moral decisions should be based on:", 'answer' => "c", 'explanation' => "Utilitarianism focuses on outcomes, suggesting that the most ethical choice is the one that provides the greatest good for the greatest number.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which leadership style involves a leader who provides very little direction and allows group members to make their own decisions?", 'answer' => "d", 'explanation' => "Laissez-faire (French for \"let do\") is a hands-off leadership style that grants complete freedom to subordinates.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the context of organizational behavior, \"Perception\" is:", 'answer' => "b", 'explanation' => "Perception is the process by which individuals organize and interpret sensory impressions to give meaning to their environment.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"BCG Matrix\" classifies products based on which two criteria?", 'answer' => "a", 'explanation' => "The Boston Consulting Group matrix evaluates products using Relative Market Share and Market Growth Rate (Stars, Cash Cows, Dogs, Question Marks).",
                'options' => [
                ]
            ],
            [
                'question_text' => "A philosophy of management that is driven by customer needs and expectations and focuses on continuous improvement is:", 'answer' => "c", 'explanation' => "Total Quality Management (TQM) is a long-term approach to organizational success through customer satisfaction and iterative process improvements.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The type of communication that flows from a manager to subordinates is known as:", 'answer' => "a", 'explanation' => "Downward communication is used by leaders to assign goals, provide job instructions, and inform employees about policies.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a primary characteristic of a \"Learning Organization\"?", 'answer' => "b", 'explanation' => "Learning organizations are characterized by a shared vision and the capacity to continuously adapt and change through collective knowledge.",
                'options' => [
                ]
            ],
            [
                'question_text' => "According to the \"Three-Step Change Model\" by Kurt Lewin, the first step in the change process is:", 'answer' => "d", 'explanation' => "Unfreezing involves preparing the organization to accept that change is necessary, breaking down the existing status quo.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The study of how people act at work is known as:", 'answer' => "a", 'explanation' => "Organizational Behavior (OB) focuses on understanding, predicting, and influencing human behavior within the workplace.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the context of the Hawthorne Studies, the \"Hawthorne Effect\" refers to:", 'answer' => "c", 'explanation' => "The Hawthorne Effect suggests that individuals modify or improve their behavior simply because they know they are being observed.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is an example of an \"Organic\" organizational structure?", 'answer' => "b", 'explanation' => "Organic structures are highly adaptive, loose, and flexible, with decentralized authority and low formalization.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A person who acts as a catalyst and assumes the responsibility for managing the change process is a:", 'answer' => "a", 'explanation' => "A change agent can be a manager, an internal employee, or an outside consultant who initiates and manages transformation.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following refers to the number of levels in an organization’s hierarchy?", 'answer' => "d", 'explanation' => "Vertical complexity (or scalar chain depth) refers to the number of hierarchical layers from top management down to frontline employees.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of determining the relative worth of various jobs within an organization is:", 'answer' => "c", 'explanation' => "Job evaluation is used to establish a fair pay structure by comparing the value of different roles based on skill, effort, and responsibility.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Individuals who use an organization’s resources to capitalize on opportunities and create new products or services within that organization are:", 'answer' => "b", 'explanation' => "Intrapreneurs operate as entrepreneurs but within the boundaries and safety of an established corporate environment.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which leadership theory suggests that leaders are born, not made, possessing certain innate qualities?", 'answer' => "a", 'explanation' => "Trait Theory is one of the earliest leadership theories, focusing on personal characteristics like intelligence, integrity, and extraversion as inherent traits.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A set of activities that transforms inputs into outputs that create value for customers is a:", 'answer' => "b", 'explanation' => "An operations process (or transformation process) is the core of production, converting materials and labor into finished goods.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a characteristic of a \"Transformational Leader\"?", 'answer' => "d", 'explanation' => "Transformational leaders inspire followers to transcend their own self-interests for the good of the organization and provide individualized consideration.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which element of the promotion mix involves building good relations with the company’s various publics by obtaining favorable publicity?", 'answer' => "a", 'explanation' => "Public Relations (PR) focuses on maintaining a positive image and handling or heading off unfavorable rumors or events.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A document that outlines a new business’s objectives, strategies, and financial forecasts is a:", 'answer' => "b", 'explanation' => "A Business Plan serves as a roadmap for the entrepreneur and a pitch for potential investors or lenders.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following describes the maximum possible output of a system in a given period?", 'answer' => "a", 'explanation' => "Design Capacity represents the theoretical maximum performance level of a process or facility under ideal conditions.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the context of conflict management, which style involves a high concern for self and a low concern for others?", 'answer' => "d", 'explanation' => "The \"Competing\" (or forcing) style seeks to satisfy one’s own interests regardless of the impact on the other party.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of systematic change in an organization to improve its effectiveness and employee well-being is:", 'answer' => "a", 'explanation' => "Organizational Development (OD) is a research-based strategy used to change the beliefs, attitudes, and values of an organization for better growth.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In the \"Five-Stage Model\" of group development, the stage where the group is fully functional and devoted to the task is:", 'answer' => "c", 'explanation' => "The Performing stage is characterized by high levels of loyalty, participation, and a shared focus on reaching the group’s goals.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A strategy where a company exports its goods to other countries is a form of:", 'answer' => "b", 'explanation' => "International expansion often begins with exporting, which is the simplest way to enter a foreign market with minimal risk.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which type of conflict occurs between two or more individuals due to personality clashes or different values?", 'answer' => "d", 'explanation' => "Interpersonal conflict is a common workplace occurrence where individual differences in style or perspective lead to friction.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A group of employees from different departments who work together on a specific task is a:", 'answer' => "a", 'explanation' => "Cross-functional teams bring together diverse expertise from across the organization to solve complex problems or work on special projects.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The \"Equity Theory\" of motivation suggests that employees compare their job inputs and outcomes with:", 'answer' => "c", 'explanation' => "Employees evaluate fairness by comparing their own effort/reward ratio with the ratios of \"referent others\" (colleagues or industry peers).",
                'options' => [
                ]
            ],
            [
                'question_text' => "The specific blend of advertising, public relations, personal selling, and sales promotion used by a company is the:", 'answer' => "b", 'explanation' => "The Promotion Mix (or Marketing Communications Mix) is the subset of the Marketing Mix specifically focused on communication.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is a characteristic of a \"High-Performance Team\"?", 'answer' => "d", 'explanation' => "High-performance teams are distinguished by clear goals, mutual trust, effective leadership, and a high level of technical and interpersonal skills.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A formal statement of an organization’s primary values and the ethical rules it expects its employees to follow is a:", 'answer' => "a", 'explanation' => "A Code of Ethics (or Code of Conduct) provides a tangible guide for employees to navigate ethical dilemmas in line with company values.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of determining how an organization can get where it wants to go and what it will do to accomplish its objectives is:", 'answer' => "b", 'explanation' => "Planning is the foundational management function that involves setting goals and determining the best course of action to achieve them.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The inventory management technique that determines the optimal order quantity to minimize total inventory costs is:", 'answer' => "c", 'explanation' => "The Economic Order Quantity (EOQ) model balances holding costs and ordering costs to find the most cost-effective amount to purchase.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A decision-making technique where group members are physically present but operate independently to generate ideas is:", 'answer' => "b", 'explanation' => "The Nominal Group Technique (NGT) restricts initial discussion to allow individual thinking before sharing ideas with the group.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A government tax on imported goods is known as a:", 'answer' => "a", 'explanation' => "Tariffs are used to protect domestic industries by making imported goods more expensive for consumers.",
                'options' => [
                ]
            ],
            [
                'question_text' => "According to Maslow’s Hierarchy of Needs, which need refers to the desire for self-fulfillment and reaching one’s full potential?", 'answer' => "d", 'explanation' => "Self-actualization is the highest level of Maslow’s pyramid, occurring only after more basic physiological and social needs are met.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A graphical tool used to plan and schedule complex projects by showing the relationships between tasks is:", 'answer' => "c", 'explanation' => "The Program Evaluation and Review Technique (PERT) or a Gantt chart helps managers visualize task sequences and dependencies.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of monitoring activities to ensure they are being accomplished as planned and correcting any significant deviations is:", 'answer' => "b", 'explanation' => "Controlling is the management function that closes the loop by comparing actual performance against established goals.",
                'options' => [
                ]
            ],
            [
                'question_text' => "When a company owns and operates its own production facilities in a foreign country, it is engaged in:", 'answer' => "a", 'explanation' => "Direct Investment (or Foreign Direct Investment) represents the highest level of commitment and risk in international business.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following refers to a person’s belief that they are capable of performing a specific task?", 'answer' => "d", 'explanation' => "Self-efficacy is a core concept in motivation and performance, influencing how much effort a person will put into a task.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The set of all actual and potential buyers of a product or service is a:", 'answer' => "b", 'explanation' => "In marketing, a Market consists of individuals or organizations with the desire and the ability to buy a specific offering.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which conflict-handling style is characterized by a \"win-win\" approach where both parties work to find a mutually satisfying solution?", 'answer' => "c", 'explanation' => "The Collaborating style involves open communication and searching for a solution that addresses the concerns of all involved.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A system of shared values, beliefs, and norms that guide the behavior of members in an organization is:", 'answer' => "a", 'explanation' => "Organizational culture acts as the \"personality\" of a company, dictating how employees interact and perform their jobs.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A production system that produces a high volume of a standardized product with a highly automated process is:", 'answer' => "d", 'explanation' => "Continuous production (or mass production) is designed for efficiency and high output of uniform goods, like sugar or oil refining.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The practice of a company making a profit while also acting in a way that benefits society is:", 'answer' => "b", 'explanation' => "Corporate Social Responsibility (CSR) involves businesses integrating social and environmental concerns into their operations.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A strategy where a company seeks to gain a competitive advantage by being the lowest-cost producer in its industry is:", 'answer' => "a", 'explanation' => "Cost Leadership is one of Porter’s generic strategies, focusing on efficiency and scale to underprice competitors.",
                'options' => [
                ]
            ],
            [
                'question_text' => "The process of dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:", 'answer' => "b", 'explanation' => "Market segmentation allows companies to tailor their marketing mixes to specific subsets of the total market.",
                'options' => [
                ]
            ],
            [
                'question_text' => "A set of international standards on quality management and quality assurance is:", 'answer' => "d", 'explanation' => "ISO 9000 is a family of standards that helps organizations ensure they meet the needs of customers and stakeholders while meeting regulatory requirements.",
                'options' => [
                ]
            ],
            [
                'question_text' => "In a SWOT analysis, \"Opportunities\" and \"Threats\" are:", 'answer' => "c", 'explanation' => "Opportunities and Threats arise from the external environment (e.g., market trends, regulation), while Strengths and Weaknesses are internal.",
                'options' => [
                ]
            ],
            [
                'question_text' => "Which of the following is the final step in the decision-making process?", 'answer' => "b", 'explanation' => "Evaluating the effectiveness of the decision ensures that the chosen alternative actually solved the problem it was intended to address.",
                'options' => [
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
