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

        // Create Exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Exit Exam 2018',
            'category_id' => $categoryId,
            'department_id' => 32,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Clean existing questions
        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "Which of the following refers to the process of getting things done, effectively and efficiently, through and with other people?",
                'answer' => "a",
                'explanation' => "This is the classic definition of management. Effectiveness refers to achieving goals, while efficiency refers to doing so with minimal waste.",
                'options' => [
                    ['label' => 'a', 'text' => "Management", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Strategy", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Leadership", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Organization", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the SWOT analysis framework, \"Opportunities\" and \"Threats\" are considered:",
                'answer' => "b",
                'explanation' => "SWOT analysis looks at internal factors (Strengths/Weaknesses) and external factors (Opportunities/Threats) arising from the market or environment.",
                'options' => [
                    ['label' => 'a', 'text' => "Internal factors", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "External factors", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Financial factors", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Personal factors", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which management function involves setting goals, establishing strategies, and developing plans to coordinate activities?",
                'answer' => "c",
                'explanation' => "Planning is the primary management function that defines the direction of the organization and the means to get there.",
                'options' => [
                    ['label' => 'a', 'text' => "Leading", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Organizing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Planning", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Controlling", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "According to Henri Fayol, how many principles of management are there?",
                'answer' => "d",
                'explanation' => "Henri Fayol developed 14 principles of management, including division of work, authority, and unity of command, which laid the foundation for modern management.",
                'options' => [
                    ['label' => 'a', 'text' => "5", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "10", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "12", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "14", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A manager who has a \"Theory X\" view of employees believes that they:",
                'answer' => "a",
                'explanation' => "Douglas McGregor\'s Theory X assumes that employees are inherently lazy, dislike work, and must be coerced or closely supervised.",
                'options' => [
                    ['label' => 'a', 'text' => "Dislike work and avoid responsibility", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Are creative and self-motivated", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Seek out responsibility", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "View work as natural as play", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which decision-making condition exists when the decision-maker can estimate the probability of certain outcomes?",
                'answer' => "b",
                'explanation' => "Decision-making under risk occurs when the manager has enough historical data or information to assign probabilities to various alternatives.",
                'options' => [
                    ['label' => 'a', 'text' => "Certainty", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Risk", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Uncertainty", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Ambiguity", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Span of Control\" refers to:",
                'answer' => "c",
                'explanation' => "Span of control is an organizational principle that defines the number of subordinates a manager can effectively and efficiently direct.",
                'options' => [
                    ['label' => 'a', 'text' => "The geographic area a manager covers", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The number of hours a manager works", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The number of subordinates a manager directs", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The power a manager has over the budget", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of locating, identifying, and attracting capable applicants is called:",
                'answer' => "a",
                'explanation' => "Recruitment is the HRM process intended to create a pool of qualified candidates for a specific job opening.",
                'options' => [
                    ['label' => 'a', 'text' => "Recruitment", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Selection", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Orientation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Training", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of a \"Technical Skill\" for a manager?",
                'answer' => "d",
                'explanation' => "Technical skills involve specialized knowledge or expertise in a specific field, such as accounting, engineering, or computer programming.",
                'options' => [
                    ['label' => 'a', 'text' => "Ability to motivate others", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Strategic thinking", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Conflict resolution", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Proficiency in financial software", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A visual representation of an organization\'s structure, showing the hierarchy and reporting relationships, is a:",
                'answer' => "b",
                'explanation' => "An organizational chart provides a clear picture of the formal authority levels and the chain of command within a company.",
                'options' => [
                    ['label' => 'a', 'text' => "Flowchart", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Organizational chart", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Venn diagram", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Gantt chart", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which theory of motivation suggests that behavior is a function of its consequences?",
                'answer' => "b",
                'explanation' => "Reinforcement theory focuses on the idea that rewarded behavior is likely to be repeated, while punished behavior is less likely to recur.",
                'options' => [
                    ['label' => 'a', 'text' => "Equity theory", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Reinforcement theory", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Expectancy theory", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Goal-setting theory", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In Maslow’s Hierarchy of Needs, the need for air, food, drink, and shelter are classified as:",
                'answer' => "a",
                'explanation' => "Physiological needs are the most basic biological requirements for human survival and form the base of Maslow’s pyramid.",
                'options' => [
                    ['label' => 'a', 'text' => "Physiological needs", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Safety needs", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Social needs", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Esteem needs", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which leadership style is characterized by a leader who centralizes authority and dictates work methods?",
                'answer' => "c",
                'explanation' => "Autocratic (or Dictatorial) leadership involves total control by the leader with little to no input from subordinates.",
                'options' => [
                    ['label' => 'a', 'text' => "Democratic", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Laissez-faire", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Autocratic", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Transformational", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Herzberg’s Two-Factor Theory identifies \"Hygiene Factors\" as those that:",
                'answer' => "d",
                'explanation' => "According to Herzberg, hygiene factors (like salary and working conditions) do not motivate if present, but cause dissatisfaction if absent.",
                'options' => [
                    ['label' => 'a', 'text' => "Directly motivate employees", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Lead to long-term satisfaction", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Are related to the content of the work", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Prevent job dissatisfaction", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The leadership grid (Managerial Grid) evaluates leaders based on which two dimensions?",
                'answer' => "b",
                'explanation' => "Developed by Blake and Mouton, the grid measures \"Concern for People\" and \"Concern for Production.\"",
                'options' => [
                    ['label' => 'a', 'text' => "Task and Relationship", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Concern for People and Production", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Internal and External focus", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Efficiency and Effectiveness", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of monitoring activities to ensure they are being accomplished as planned is:",
                'answer' => "a",
                'explanation' => "Controlling is the management function that compares actual performance against standards and takes corrective action.",
                'options' => [
                    ['label' => 'a', 'text' => "Controlling", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Organizing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Planning", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Leading", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of an \"Intrinsic\" motivator?",
                'answer' => "c",
                'explanation' => "Intrinsic motivation comes from internal rewards, such as a sense of personal achievement or enjoying the task itself.",
                'options' => [
                    ['label' => 'a', 'text' => "A salary increase", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "A job promotion", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Sense of accomplishment", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "A public award", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A performance appraisal method that evaluates an employee based on feedback from supervisors, peers, and subordinates is:",
                'answer' => "d",
                'explanation' => "The 360-degree appraisal provides a comprehensive view of performance by gathering data from all stakeholders surrounding the employee.",
                'options' => [
                    ['label' => 'a', 'text' => "Graphic rating scale", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Critical incident method", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Management by Objectives", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "360-degree feedback", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "According to the Path-Goal Theory, a leader who lets subordinates know what is expected of them is using:",
                'answer' => "a",
                'explanation' => "Directive leadership involves providing specific guidance and clarifying expectations to help employees reach their goals.",
                'options' => [
                    ['label' => 'a', 'text' => "Directive leadership", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Supportive leadership", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Participative leadership", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Achievement-oriented leadership", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The stage of group development characterized by conflict and competition as members settle on roles is:",
                'answer' => "b",
                'explanation' => "In Tuckman’s Model, the \"Storming\" stage is where members push boundaries and conflict arises before the group reaches cohesion.",
                'options' => [
                    ['label' => 'a', 'text' => "Forming", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Storming", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Norming", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Performing", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the communication process, the conversion of a message into a symbolic form is known as:",
                'answer' => "b",
                'explanation' => "Encoding is the process where the sender translates thoughts or information into a form (words, symbols, gestures) that can be transmitted.",
                'options' => [
                    ['label' => 'a', 'text' => "Decoding", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Encoding", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Feedback", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Transmission", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a barrier to effective communication?",
                'answer' => "d",
                'explanation' => "Filtering occurs when a sender manipulates information so that it will be seen more favorably by the receiver, distorting the truth.",
                'options' => [
                    ['label' => 'a', 'text' => "Clear feedback", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Active listening", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Logical reasoning", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Filtering", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A system of shared meaning and beliefs held by organizational members that determines how they act is:",
                'answer' => "a",
                'explanation' => "Organizational culture acts as the \"personality\" of the company, guiding employee behavior and decision-making.",
                'options' => [
                    ['label' => 'a', 'text' => "Organizational culture", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Organizational structure", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Organizational design", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Organizational chart", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following refers to the principles, values, and beliefs that define right and wrong behavior?",
                'answer' => "c",
                'explanation' => "Ethics in a business context provides the framework for determining what constitutes acceptable conduct for individuals and the organization.",
                'options' => [
                    ['label' => 'a', 'text' => "Legal rules", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Social norms", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Ethics", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Protocol", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "An organization’s obligation, beyond that required by law and economics, to pursue long-term goals that are good for society is:",
                'answer' => "b",
                'explanation' => "Corporate Social Responsibility (CSR) reflects a company’s commitment to social and environmental well-being alongside profit-seeking.",
                'options' => [
                    ['label' => 'a', 'text' => "Social obligation", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Social responsibility", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Social screening", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Ethical mandate", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The set of controllable tactical marketing tools—product, price, place, and promotion—is called the:",
                'answer' => "a",
                'explanation' => "The Marketing Mix (or the 4 Ps) represents the primary tools managers use to influence the demand for their products.",
                'options' => [
                    ['label' => 'a', 'text' => "Marketing mix", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Market segment", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Marketing strategy", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Marketing research", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:",
                'answer' => "c",
                'explanation' => "Market Segmentation allows companies to tailor their marketing efforts to specific subgroups rather than trying to appeal to the entire market at once.",
                'options' => [
                    ['label' => 'a', 'text' => "Market targeting", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Market positioning", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Market segmentation", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Market penetration", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which stage of the Product Life Cycle (PLC) is characterized by rapid market acceptance and increasing profits?",
                'answer' => "b",
                'explanation' => "The Growth stage is where sales rise quickly as more customers become aware of the product and competitors begin to enter the market.",
                'options' => [
                    ['label' => 'a', 'text' => "Introduction", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Growth", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Maturity", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Decline", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The financial statement that reports a company’s assets, liabilities, and equity at a specific point in time is the:",
                'answer' => "d",
                'explanation' => "The Balance Sheet provides a snapshot of a company’s financial position, following the equation: Assets = Liabilities + Equity.",
                'options' => [
                    ['label' => 'a', 'text' => "Income statement", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Cash flow statement", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Retained earnings statement", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Balance sheet", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The process of introducing a new employee to their job and the organization is known as:",
                'answer' => "a",
                'explanation' => "Orientation (or onboarding) helps new hires adjust to the social and performance aspects of their new jobs quickly and smoothly.",
                'options' => [
                    ['label' => 'a', 'text' => "Orientation", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Selection", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Recruitment", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Job analysis", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The physical arrangement of resources (including people) in the production process is called:",
                'answer' => "b",
                'explanation' => "Facility layout refers to the configuration of departments, work centers, and equipment to ensure a smooth flow of work.",
                'options' => [
                    ['label' => 'a', 'text' => "Product design", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Facility layout", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Process planning", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Capacity planning", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which financial ratio measures a company’s ability to meet its short-term obligations using its most liquid assets?",
                'answer' => "c",
                'explanation' => "The Quick Ratio (or Acid-Test Ratio) excludes inventory from current assets to provide a stricter measure of immediate liquidity.",
                'options' => [
                    ['label' => 'a', 'text' => "Debt-to-equity ratio", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Return on investment", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Quick ratio", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Inventory turnover", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "An organizational design that groups together similar or related occupational specialties is a:",
                'answer' => "a",
                'explanation' => "Functional structure organizes the company by specialty (e.g., Marketing, Finance, HR), allowing for deep expertise in each area.",
                'options' => [
                    ['label' => 'a', 'text' => "Functional structure", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Divisional structure", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Matrix structure", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Network structure", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In Porter’s Five Forces model, the threat of new entrants is high when:",
                'answer' => "d",
                'explanation' => "Low barriers to entry (such as low startup costs or lack of specialized knowledge) make it easier for new competitors to enter the market.",
                'options' => [
                    ['label' => 'a', 'text' => "Switching costs are high", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Brand loyalty is strong", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Capital requirements are huge", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Barriers to entry are low", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A production system in which inventory is received and used only as it is needed is called:",
                'answer' => "b",
                'explanation' => "Just-In-Time (JIT) manufacturing reduces waste and inventory costs by coordinating supplies to arrive exactly when production begins.",
                'options' => [
                    ['label' => 'a', 'text' => "Mass production", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Just-in-time (JIT)", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Batch processing", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Lean manufacturing", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The obligation or expectation to perform any assigned duties is known as:",
                'answer' => "a",
                'explanation' => "Responsibility is the duty to carry out the tasks that have been assigned through the delegation of authority.",
                'options' => [
                    ['label' => 'a', 'text' => "Responsibility", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Authority", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Accountability", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Delegation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A strategy of setting a high price for a new product to \"skim\" maximum revenues layer by layer from the segments willing to pay the high price is:",
                'answer' => "c",
                'explanation' => "Market-skimming pricing is often used for innovative tech products before lowering prices to reach more price-sensitive customers.",
                'options' => [
                    ['label' => 'a', 'text' => "Penetration pricing", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Psychological pricing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Market-skimming pricing", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Cost-plus pricing", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a non-monetary reward used to motivate employees?",
                'answer' => "d",
                'explanation' => "Job enrichment involves adding more meaningful tasks and responsibilities to a job to make it more challenging and rewarding.",
                'options' => [
                    ['label' => 'a', 'text' => "Stock options", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Performance bonus", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Commission", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Job enrichment", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A temporary endeavor undertaken to create a unique product, service, or result is a:",
                'answer' => "b",
                'explanation' => "This is the standard definition of a Project, distinguishing it from ongoing, repetitive business operations.",
                'options' => [
                    ['label' => 'a', 'text' => "Program", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Project", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Operation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Process", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of managing the entire sequence of activities and information flows along the entire value chain is:",
                'answer' => "a",
                'explanation' => "Value chain management focuses on optimizing every step from raw material procurement to the final delivery to the customer.",
                'options' => [
                    ['label' => 'a', 'text' => "Value chain management", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Supply chain management", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Total quality management", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Business process reengineering", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following refers to the process of choosing the best candidate from a pool of qualified applicants?",
                'answer' => "b",
                'explanation' => "While recruitment creates the pool, selection is the specific process of evaluating candidates to decide who is best suited for the role.",
                'options' => [
                    ['label' => 'a', 'text' => "Recruitment", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Selection", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Orientation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Training", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The ability to influence a group toward the achievement of a vision or set of goals is:",
                'answer' => "a",
                'explanation' => "Leadership is defined by the capacity to inspire and guide others toward a shared objective, distinct from formal management authority.",
                'options' => [
                    ['label' => 'a', 'text' => "Leadership", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Power", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Motivation", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Control", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "According to the Big Five Model of personality, a person who is good-natured, cooperative, and trusting is high in:",
                'answer' => "c",
                'explanation' => "Agreeableness measures an individual’s tendency to be compassionate and cooperative rather than suspicious and antagonistic.",
                'options' => [
                    ['label' => 'a', 'text' => "Extraversion", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Conscientiousness", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Agreeableness", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Openness to experience", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A strategy that involves expanding a company’s business into different industries is:",
                'answer' => "d",
                'explanation' => "Diversification is a corporate strategy to enter new markets or industries that are distinct from the company’s current operations.",
                'options' => [
                    ['label' => 'a', 'text' => "Market penetration", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Market development", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Product development", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Diversification", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which of the following is a systematic study of the tasks, duties, and responsibilities of a job?",
                'answer' => "b",
                'explanation' => "Job analysis provides the foundation for job descriptions and specifications by detailing exactly what a role entails.",
                'options' => [
                    ['label' => 'a', 'text' => "Job specification", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Job analysis", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Job description", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Job evaluation", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The tendency for individuals to expend less effort when working collectively than when working individually is:",
                'answer' => "a",
                'explanation' => "Social loafing often occurs in larger groups where individual accountability is low, leading members to \"ride\" on the efforts of others.",
                'options' => [
                    ['label' => 'a', 'text' => "Social loafing", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Groupthink", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Group shift", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Synergy", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Utilitarian\" view of ethics suggests that moral decisions should be based on:",
                'answer' => "c",
                'explanation' => "Utilitarianism focuses on outcomes, suggesting that the most ethical choice is the one that provides the greatest good for the greatest number.",
                'options' => [
                    ['label' => 'a', 'text' => "Individual rights", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Justice and fairness", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Providing the greatest good for the greatest number", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Cultural norms", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which leadership style involves a leader who provides very little direction and allows group members to make their own decisions?",
                'answer' => "d",
                'explanation' => "Laissez-faire (French for \"let do\") is a hands-off leadership style that grants complete freedom to subordinates.",
                'options' => [
                    ['label' => 'a', 'text' => "Democratic", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Autocratic", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Transactional", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Laissez-faire", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "In the context of organizational behavior, \"Perception\" is:",
                'answer' => "b",
                'explanation' => "Perception is the process by which individuals organize and interpret sensory impressions to give meaning to their environment.",
                'options' => [
                    ['label' => 'a', 'text' => "Objective reality", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "The process of interpreting sensory impressions", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "A fixed biological response", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Innate intelligence", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"BCG Matrix\" classifies products based on which two criteria?",
                'answer' => "a",
                'explanation' => "The Boston Consulting Group matrix evaluates products using Relative Market Share and Market Growth Rate (Stars, Cash Cows, Dogs, Question Marks).",
                'options' => [
                    ['label' => 'a', 'text' => "Market growth rate and market share", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Product quality and price", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Consumer demand and supply", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Competitive rivalry and threat of entry", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A philosophy of management that is driven by customer needs and expectations and focuses on continuous improvement is:",
                'answer' => "c",
                'explanation' => "Total Quality Management (TQM) is a long-term approach to organizational success through customer satisfaction and iterative process improvements.",
                'options' => [
                    ['label' => 'a', 'text' => "Just-in-time", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Six Sigma", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Total Quality Management (TQM)", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Lean production", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The type of communication that flows from a manager to subordinates is known as:",
                'answer' => "a",
                'explanation' => "Downward communication is used by leaders to assign goals, provide job instructions, and inform employees about policies.",
                'options' => [
                    ['label' => 'a', 'text' => "Downward communication", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Upward communication", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Horizontal communication", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Diagonal communication", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a primary characteristic of a \"Learning Organization\"?",
                'answer' => "b",
                'explanation' => "Learning organizations are characterized by a shared vision and the capacity to continuously adapt and change through collective knowledge.",
                'options' => [
                    ['label' => 'a', 'text' => "Rigid hierarchy", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Capacity to learn and adapt", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Focus on individual goals only", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Resistance to new ideas", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "According to the \"Three-Step Change Model\" by Kurt Lewin, the first step in the change process is:",
                'answer' => "d",
                'explanation' => "Unfreezing involves preparing the organization to accept that change is necessary, breaking down the existing status quo.",
                'options' => [
                    ['label' => 'a', 'text' => "Changing", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Refreezing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Stabilizing", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Unfreezing", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The study of how people act at work is known as:",
                'answer' => "a",
                'explanation' => "Organizational Behavior (OB) focuses on understanding, predicting, and influencing human behavior within the workplace.",
                'options' => [
                    ['label' => 'a', 'text' => "Organizational behavior", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Human resource management", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Strategic management", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Operations management", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the context of the Hawthorne Studies, the \"Hawthorne Effect\" refers to:",
                'answer' => "c",
                'explanation' => "The Hawthorne Effect suggests that individuals modify or improve their behavior simply because they know they are being observed.",
                'options' => [
                    ['label' => 'a', 'text' => "Increased light leads to higher productivity", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Money is the only motivator", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Behavior changes when observed", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Groups always perform better than individuals", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is an example of an \"Organic\" organizational structure?",
                'answer' => "b",
                'explanation' => "Organic structures are highly adaptive, loose, and flexible, with decentralized authority and low formalization.",
                'options' => [
                    ['label' => 'a', 'text' => "Mechanistic structure", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Network structure", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Bureaucracy", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Hierarchical structure", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A person who acts as a catalyst and assumes the responsibility for managing the change process is a:",
                'answer' => "a",
                'explanation' => "A change agent can be a manager, an internal employee, or an outside consultant who initiates and manages transformation.",
                'options' => [
                    ['label' => 'a', 'text' => "Change agent", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Transactional leader", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Lobbyist", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Stakeholder", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following refers to the number of levels in an organization’s hierarchy?",
                'answer' => "d",
                'explanation' => "Vertical complexity (or scalar chain depth) refers to the number of hierarchical layers from top management down to frontline employees.",
                'options' => [
                    ['label' => 'a', 'text' => "Span of control", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Centralization", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Formalization", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Chain of command", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The process of determining the relative worth of various jobs within an organization is:",
                'answer' => "c",
                'explanation' => "Job evaluation is used to establish a fair pay structure by comparing the value of different roles based on skill, effort, and responsibility.",
                'options' => [
                    ['label' => 'a', 'text' => "Job analysis", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Job description", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Job evaluation", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Job specification", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Individuals who use an organization’s resources to capitalize on opportunities and create new products or services within that organization are:",
                'answer' => "b",
                'explanation' => "Intrapreneurs operate as entrepreneurs but within the boundaries and safety of an established corporate environment.",
                'options' => [
                    ['label' => 'a', 'text' => "Entrepreneurs", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Intrapreneurs", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Venture capitalists", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Social entrepreneurs", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which leadership theory suggests that leaders are born, not made, possessing certain innate qualities?",
                'answer' => "a",
                'explanation' => "Trait Theory is one of the earliest leadership theories, focusing on personal characteristics like intelligence, integrity, and extraversion as inherent traits.",
                'options' => [
                    ['label' => 'a', 'text' => "Trait theory", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Behavioral theory", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Contingency theory", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Path-goal theory", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The first step in the marketing research process is:",
                'answer' => "c",
                'explanation' => "Defining the problem and research objectives is critical; without this, the data collected may be irrelevant or misleading.",
                'options' => [
                    ['label' => 'a', 'text' => "Developing the research plan", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Implementing the research plan", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Defining the problem and objectives", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Interpreting findings", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A set of activities that transforms inputs into outputs that create value for customers is a:",
                'answer' => "b",
                'explanation' => "An operations process (or transformation process) is the core of production, converting materials and labor into finished goods.",
                'options' => [
                    ['label' => 'a', 'text' => "Supply chain", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Operations process", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Value chain", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Distribution channel", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a characteristic of a \"Transformational Leader\"?",
                'answer' => "d",
                'explanation' => "Transformational leaders inspire followers to transcend their own self-interests for the good of the organization and provide individualized consideration.",
                'options' => [
                    ['label' => 'a', 'text' => "Focuses only on routine tasks", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Uses rewards to motivate", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Maintains the status quo", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Inspires followers with a vision", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "Which element of the promotion mix involves building good relations with the company’s various publics by obtaining favorable publicity?",
                'answer' => "a",
                'explanation' => "Public Relations (PR) focuses on maintaining a positive image and handling or heading off unfavorable rumors or events.",
                'options' => [
                    ['label' => 'a', 'text' => "Public relations", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Direct marketing", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Sales promotion", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Personal selling", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The belief that a leader’s style should be matched to the situational demands is the core of:",
                'answer' => "c",
                'explanation' => "Contingency theories (like Fiedler’s model) argue that there is no single \"best\" way to lead; effectiveness depends on the specific situation.",
                'options' => [
                    ['label' => 'a', 'text' => "Great Man theory", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Servant leadership", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Contingency theory", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Charismatic leadership", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A document that outlines a new business’s objectives, strategies, and financial forecasts is a:",
                'answer' => "b",
                'explanation' => "A Business Plan serves as a roadmap for the entrepreneur and a pitch for potential investors or lenders.",
                'options' => [
                    ['label' => 'a', 'text' => "Mission statement", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Business plan", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Marketing plan", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Operational manual", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following describes the maximum possible output of a system in a given period?",
                'answer' => "a",
                'explanation' => "Design Capacity represents the theoretical maximum performance level of a process or facility under ideal conditions.",
                'options' => [
                    ['label' => 'a', 'text' => "Design capacity", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Effective capacity", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Utilization", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Efficiency", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the context of conflict management, which style involves a high concern for self and a low concern for others?",
                'answer' => "d",
                'explanation' => "The \"Competing\" (or forcing) style seeks to satisfy one’s own interests regardless of the impact on the other party.",
                'options' => [
                    ['label' => 'a', 'text' => "Collaborating", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Avoiding", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Accommodating", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Competing", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The process of systematic change in an organization to improve its effectiveness and employee well-being is:",
                'answer' => "a",
                'explanation' => "Organizational Development (OD) is a research-based strategy used to change the beliefs, attitudes, and values of an organization for better growth.",
                'options' => [
                    ['label' => 'a', 'text' => "Organizational development", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Business process reengineering", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Total quality management", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Strategic planning", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In the \"Five-Stage Model\" of group development, the stage where the group is fully functional and devoted to the task is:",
                'answer' => "c",
                'explanation' => "The Performing stage is characterized by high levels of loyalty, participation, and a shared focus on reaching the group’s goals.",
                'options' => [
                    ['label' => 'a', 'text' => "Forming", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Norming", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Performing", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Adjourning", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A strategy where a company exports its goods to other countries is a form of:",
                'answer' => "b",
                'explanation' => "International expansion often begins with exporting, which is the simplest way to enter a foreign market with minimal risk.",
                'options' => [
                    ['label' => 'a', 'text' => "Franchising", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Global strategy", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Joint venture", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Licensing", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which type of conflict occurs between two or more individuals due to personality clashes or different values?",
                'answer' => "d",
                'explanation' => "Interpersonal conflict is a common workplace occurrence where individual differences in style or perspective lead to friction.",
                'options' => [
                    ['label' => 'a', 'text' => "Intrapersonal conflict", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Intragroup conflict", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Intergroup conflict", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Interpersonal conflict", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A group of employees from different departments who work together on a specific task is a:",
                'answer' => "a",
                'explanation' => "Cross-functional teams bring together diverse expertise from across the organization to solve complex problems or work on special projects.",
                'options' => [
                    ['label' => 'a', 'text' => "Cross-functional team", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Self-managed team", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Virtual team", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Problem-solving team", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The \"Equity Theory\" of motivation suggests that employees compare their job inputs and outcomes with:",
                'answer' => "c",
                'explanation' => "Employees evaluate fairness by comparing their own effort/reward ratio with the ratios of \"referent others\" (colleagues or industry peers).",
                'options' => [
                    ['label' => 'a', 'text' => "Management expectations", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Their own past performance", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The inputs and outcomes of others", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "The legal minimum wage", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The specific blend of advertising, public relations, personal selling, and sales promotion used by a company is the:",
                'answer' => "b",
                'explanation' => "The Promotion Mix (or Marketing Communications Mix) is the subset of the Marketing Mix specifically focused on communication.",
                'options' => [
                    ['label' => 'a', 'text' => "Product mix", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Promotion mix", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Price mix", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Distribution mix", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a characteristic of a \"High-Performance Team\"?",
                'answer' => "d",
                'explanation' => "High-performance teams are distinguished by clear goals, mutual trust, effective leadership, and a high level of technical and interpersonal skills.",
                'options' => [
                    ['label' => 'a', 'text' => "Individualized work only", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Lack of communication", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "High turnover rate", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Clear goals and mutual trust", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A formal statement of an organization’s primary values and the ethical rules it expects its employees to follow is a:",
                'answer' => "a",
                'explanation' => "A Code of Ethics (or Code of Conduct) provides a tangible guide for employees to navigate ethical dilemmas in line with company values.",
                'options' => [
                    ['label' => 'a', 'text' => "Code of ethics", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Vision statement", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Mission statement", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Operating manual", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of determining how an organization can get where it wants to go and what it will do to accomplish its objectives is:",
                'answer' => "b",
                'explanation' => "Planning is the foundational management function that involves setting goals and determining the best course of action to achieve them.",
                'options' => [
                    ['label' => 'a', 'text' => "Organizing", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Planning", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Leading", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Controlling", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The inventory management technique that determines the optimal order quantity to minimize total inventory costs is:",
                'answer' => "c",
                'explanation' => "The Economic Order Quantity (EOQ) model balances holding costs and ordering costs to find the most cost-effective amount to purchase.",
                'options' => [
                    ['label' => 'a', 'text' => "ABC analysis", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Just-in-time", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Economic order quantity (EOQ)", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Safety stock", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A decision-making technique where group members are physically present but operate independently to generate ideas is:",
                'answer' => "b",
                'explanation' => "The Nominal Group Technique (NGT) restricts initial discussion to allow individual thinking before sharing ideas with the group.",
                'options' => [
                    ['label' => 'a', 'text' => "Brainstorming", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Nominal group technique", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Delphi technique", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Electronic meeting", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A government tax on imported goods is known as a:",
                'answer' => "a",
                'explanation' => "Tariffs are used to protect domestic industries by making imported goods more expensive for consumers.",
                'options' => [
                    ['label' => 'a', 'text' => "Tariff", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Quota", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Embargo", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Subsidy", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "According to Maslow’s Hierarchy of Needs, which need refers to the desire for self-fulfillment and reaching one’s full potential?",
                'answer' => "d",
                'explanation' => "Self-actualization is the highest level of Maslow’s pyramid, occurring only after more basic physiological and social needs are met.",
                'options' => [
                    ['label' => 'a', 'text' => "Esteem need", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Social need", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Safety need", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Self-actualization need", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "A graphical tool used to plan and schedule complex projects by showing the relationships between tasks is:",
                'answer' => "c",
                'explanation' => "The Program Evaluation and Review Technique (PERT) or a Gantt chart helps managers visualize task sequences and dependencies.",
                'options' => [
                    ['label' => 'a', 'text' => "Histogram", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Control chart", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "PERT chart", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Pareto diagram", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of monitoring activities to ensure they are being accomplished as planned and correcting any significant deviations is:",
                'answer' => "b",
                'explanation' => "Controlling is the management function that closes the loop by comparing actual performance against established goals.",
                'options' => [
                    ['label' => 'a', 'text' => "Planning", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Controlling", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Leading", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Organizing", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "When a company owns and operates its own production facilities in a foreign country, it is engaged in:",
                'answer' => "a",
                'explanation' => "Direct Investment (or Foreign Direct Investment) represents the highest level of commitment and risk in international business.",
                'options' => [
                    ['label' => 'a', 'text' => "Direct investment", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Exporting", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Licensing", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Franchising", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following refers to a person’s belief that they are capable of performing a specific task?",
                'answer' => "d",
                'explanation' => "Self-efficacy is a core concept in motivation and performance, influencing how much effort a person will put into a task.",
                'options' => [
                    ['label' => 'a', 'text' => "Self-esteem", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Locus of control", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Machiavellianism", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Self-efficacy", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The set of all actual and potential buyers of a product or service is a:",
                'answer' => "b",
                'explanation' => "In marketing, a Market consists of individuals or organizations with the desire and the ability to buy a specific offering.",
                'options' => [
                    ['label' => 'a', 'text' => "Population", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Market", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Demographic", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Segment", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which conflict-handling style is characterized by a \"win-win\" approach where both parties work to find a mutually satisfying solution?",
                'answer' => "c",
                'explanation' => "The Collaborating style involves open communication and searching for a solution that addresses the concerns of all involved.",
                'options' => [
                    ['label' => 'a', 'text' => "Compromising", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Avoiding", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Collaborating", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Accommodating", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A system of shared values, beliefs, and norms that guide the behavior of members in an organization is:",
                'answer' => "a",
                'explanation' => "Organizational culture acts as the \"personality\" of a company, dictating how employees interact and perform their jobs.",
                'options' => [
                    ['label' => 'a', 'text' => "Organizational culture", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Organizational structure", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Organizational climate", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Organizational design", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A production system that produces a high volume of a standardized product with a highly automated process is:",
                'answer' => "d",
                'explanation' => "Continuous production (or mass production) is designed for efficiency and high output of uniform goods, like sugar or oil refining.",
                'options' => [
                    ['label' => 'a', 'text' => "Job shop", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Batch production", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Project production", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Continuous production", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The practice of a company making a profit while also acting in a way that benefits society is:",
                'answer' => "b",
                'explanation' => "Corporate Social Responsibility (CSR) involves businesses integrating social and environmental concerns into their operations.",
                'options' => [
                    ['label' => 'a', 'text' => "Profit maximization", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Corporate social responsibility", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Ethical relativism", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Stakeholder capitalism", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is a barrier to effective communication?",
                'answer' => "c",
                'explanation' => "Filtering occurs when a sender manipulates information so it will be seen more favorably by the receiver, distorting the truth.",
                'options' => [
                    ['label' => 'a', 'text' => "Active listening", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Feedback", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Filtering", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Empathy", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A strategy where a company seeks to gain a competitive advantage by being the lowest-cost producer in its industry is:",
                'answer' => "a",
                'explanation' => "Cost Leadership is one of Porter’s generic strategies, focusing on efficiency and scale to underprice competitors.",
                'options' => [
                    ['label' => 'a', 'text' => "Cost leadership", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "Differentiation", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Focus strategy", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Market penetration", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "The process of dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:",
                'answer' => "b",
                'explanation' => "Market segmentation allows companies to tailor their marketing mixes to specific subsets of the total market.",
                'options' => [
                    ['label' => 'a', 'text' => "Market targeting", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Market segmentation", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Market positioning", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Market research", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "A set of international standards on quality management and quality assurance is:",
                'answer' => "d",
                'explanation' => "ISO 9000 is a family of standards that helps organizations ensure they meet the needs of customers and stakeholders while meeting regulatory requirements.",
                'options' => [
                    ['label' => 'a', 'text' => "Six Sigma", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Total Quality Management", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "Just-in-Time", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "ISO 9000", 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => "The \"Span of Control\" refers to:",
                'answer' => "a",
                'explanation' => "Span of control defines the number of subordinates a manager can efficiently and effectively direct.",
                'options' => [
                    ['label' => 'a', 'text' => "The number of subordinates a manager can direct", 'is_correct' => 1],
                    ['label' => 'b', 'text' => "The number of hierarchical levels", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "The extent of decentralization", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "The degree of formalization", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "In a SWOT analysis, \"Opportunities\" and \"Threats\" are:",
                'answer' => "c",
                'explanation' => "Opportunities and Threats arise from the external environment (e.g., market trends, regulation), while Strengths and Weaknesses are internal.",
                'options' => [
                    ['label' => 'a', 'text' => "Internal factors", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Stable factors", 'is_correct' => 0],
                    ['label' => 'c', 'text' => "External factors", 'is_correct' => 1],
                    ['label' => 'd', 'text' => "Controllable factors", 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => "Which of the following is the final step in the decision-making process?",
                'answer' => "b",
                'explanation' => "Evaluating the effectiveness of the decision ensures that the chosen alternative actually solved the problem it was intended to address.",
                'options' => [
                    ['label' => 'a', 'text' => "Identifying the problem", 'is_correct' => 0],
                    ['label' => 'b', 'text' => "Evaluating the decision effectiveness", 'is_correct' => 1],
                    ['label' => 'c', 'text' => "Selecting an alternative", 'is_correct' => 0],
                    ['label' => 'd', 'text' => "Implementing the alternative", 'is_correct' => 0],
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'question_text' => $q['question_text'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice',
                'points' => 1,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_label' => $o['label'],
                    'option_text' => $o['text'],
                    'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
