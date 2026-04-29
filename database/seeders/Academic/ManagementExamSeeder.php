<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManagementExamSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $examTitle = 'Management Exit Exam 2018';
        
        // 1. Get or Create Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'category_name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // 2. Create Exam
        DB::table('exams')->where('exam_title', $examTitle)->delete();
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $examTitle,
            'category_id' => $categoryId,
            'department_id' => null,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        // 3. Questions Data
        $questions = [
            [
                'topic' => "Principles of Management",
                'text' => "Which of the following refers to the process of getting things done, effectively and efficiently, through and with other people?",
                'explanation' => "Which of the following refers to the process of getting things done, effectively and efficiently, through and with other people?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Management", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "In the SWOT analysis framework, \"Opportunities\" and \"Threats\" are considered:",
                'explanation' => "In the SWOT analysis framework, \"Opportunities\" and \"Threats\" are considered:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Internal factors", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which management function involves setting goals, establishing strategies, and developing plans to coordinate activities?",
                'explanation' => "Which management function involves setting goals, establishing strategies, and developing plans to coordinate activities?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Leading", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "According to Henri Fayol, how many principles of management are there?",
                'explanation' => "According to Henri Fayol, how many principles of management are there?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "5", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "A manager who has a \"Theory X\" view of employees believes that they:",
                'explanation' => "A manager who has a \"Theory X\" view of employees believes that they:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Dislike work and avoid responsibility", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Decision Making",
                'text' => "Which decision-making condition exists when the decision-maker can estimate the probability of certain outcomes?",
                'explanation' => "Which decision-making condition exists when the decision-maker can estimate the probability of certain outcomes?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Certainty", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The \"Span of Control\" refers to:",
                'explanation' => "The \"Span of Control\" refers to:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "The geographic area a manager covers", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Human Resource Management",
                'text' => "The process of locating, identifying, and attracting capable applicants is called:",
                'explanation' => "The process of locating, identifying, and attracting capable applicants is called:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Recruitment", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which of the following is an example of a \"Technical Skill\" for a manager?",
                'explanation' => "Which of the following is an example of a \"Technical Skill\" for a manager?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Ability to motivate others", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "A visual representation of an organization\'s structure, showing the hierarchy and reporting relationships, is a:",
                'explanation' => "A visual representation of an organization\'s structure, showing the hierarchy and reporting relationships, is a:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Flowchart", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which theory of motivation suggests that behavior is a function of its consequences?",
                'explanation' => "Which theory of motivation suggests that behavior is a function of its consequences?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Equity theory", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "In Maslow’s Hierarchy of Needs, the need for air, food, drink, and shelter are classified as:",
                'explanation' => "In Maslow’s Hierarchy of Needs, the need for air, food, drink, and shelter are classified as:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Physiological needs", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which leadership style is characterized by a leader who centralizes authority and dictates work methods?",
                'explanation' => "Which leadership style is characterized by a leader who centralizes authority and dictates work methods?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Democratic", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Herzberg’s Two-Factor Theory identifies \"Hygiene Factors\" as those that:",
                'explanation' => "Herzberg’s Two-Factor Theory identifies \"Hygiene Factors\" as those that:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Directly motivate employees", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The leadership grid (Managerial Grid) evaluates leaders based on which two dimensions?",
                'explanation' => "The leadership grid (Managerial Grid) evaluates leaders based on which two dimensions?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Task and Relationship", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "The process of monitoring activities to ensure they are being accomplished as planned is:",
                'explanation' => "The process of monitoring activities to ensure they are being accomplished as planned is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Controlling", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which of the following is an example of an \"Intrinsic\" motivator?",
                'explanation' => "Which of the following is an example of an \"Intrinsic\" motivator?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "A salary increase", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Human Resource Management",
                'text' => "A performance appraisal method that evaluates an employee based on feedback from supervisors, peers, and subordinates is:",
                'explanation' => "A performance appraisal method that evaluates an employee based on feedback from supervisors, peers, and subordinates is:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Graphic rating scale", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "According to the Path-Goal Theory, a leader who lets subordinates know what is expected of them is using:",
                'explanation' => "According to the Path-Goal Theory, a leader who lets subordinates know what is expected of them is using:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Directive leadership", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The stage of group development characterized by conflict and competition as members settle on roles is:",
                'explanation' => "The stage of group development characterized by conflict and competition as members settle on roles is:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Forming", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "In the communication process, the conversion of a message into a symbolic form is known as:",
                'explanation' => "In the communication process, the conversion of a message into a symbolic form is known as:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Decoding", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which of the following is a barrier to effective communication?",
                'explanation' => "Which of the following is a barrier to effective communication?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Clear feedback", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "A system of shared meaning and beliefs held by organizational members that determines how they act is:",
                'explanation' => "A system of shared meaning and beliefs held by organizational members that determines how they act is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Organizational culture", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Business Ethics",
                'text' => "Which of the following refers to the principles, values, and beliefs that define right and wrong behavior?",
                'explanation' => "Which of the following refers to the principles, values, and beliefs that define right and wrong behavior?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Legal rules", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Business Ethics",
                'text' => "An organization’s obligation, beyond that required by law and economics, to pursue long-term goals that are good for society is:",
                'explanation' => "An organization’s obligation, beyond that required by law and economics, to pursue long-term goals that are good for society is:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Social obligation", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Marketing Management",
                'text' => "The set of controllable tactical marketing tools—product, price, place, and promotion—is called the:",
                'explanation' => "The set of controllable tactical marketing tools—product, price, place, and promotion—is called the:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Marketing mix", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Marketing Management",
                'text' => "Dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:",
                'explanation' => "Dividing a market into distinct groups of buyers who have different needs, characteristics, or behaviors is:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Market targeting", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Marketing Management",
                'text' => "Which stage of the Product Life Cycle (PLC) is characterized by rapid market acceptance and increasing profits?",
                'explanation' => "Which stage of the Product Life Cycle (PLC) is characterized by rapid market acceptance and increasing profits?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Introduction", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Financial Management",
                'text' => "The financial statement that reports a company’s assets, liabilities, and equity at a specific point in time is the:",
                'explanation' => "The financial statement that reports a company’s assets, liabilities, and equity at a specific point in time is the:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Income statement", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Human Resource Management",
                'text' => "The process of introducing a new employee to their job and the organization is known as:",
                'explanation' => "The process of introducing a new employee to their job and the organization is known as:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Orientation", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Decision Making",
                'text' => "The physical arrangement of resources (including people) in the production process is called:",
                'explanation' => "The physical arrangement of resources (including people) in the production process is called:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Product design", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Financial Management",
                'text' => "Which financial ratio measures a company’s ability to meet its short-term obligations using its most liquid assets?",
                'explanation' => "Which financial ratio measures a company’s ability to meet its short-term obligations using its most liquid assets?",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Debt-to-equity ratio", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "An organizational design that groups together similar or related occupational specialties is a:",
                'explanation' => "An organizational design that groups together similar or related occupational specialties is a:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Functional structure", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "In Porter’s Five Forces model, the threat of new entrants is high when:",
                'explanation' => "In Porter’s Five Forces model, the threat of new entrants is high when:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Switching costs are high", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Decision Making",
                'text' => "A production system in which inventory is received and used only as it is needed is called:",
                'explanation' => "A production system in which inventory is received and used only as it is needed is called:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Mass production", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The obligation or expectation to perform any assigned duties is known as:",
                'explanation' => "The obligation or expectation to perform any assigned duties is known as:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Responsibility", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Marketing Management",
                'text' => "A strategy of setting a high price for a new product to \"skim\" maximum revenues layer by layer from the segments willing to pay the high price is:",
                'explanation' => "A strategy of setting a high price for a new product to \"skim\" maximum revenues layer by layer from the segments willing to pay the high price is:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Penetration pricing", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Human Resource Management",
                'text' => "Which of the following is a non-monetary reward used to motivate employees?",
                'explanation' => "Which of the following is a non-monetary reward used to motivate employees?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Stock options", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "A temporary endeavor undertaken to create a unique product, service, or result is a:",
                'explanation' => "A temporary endeavor undertaken to create a unique product, service, or result is a:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Program", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The process of managing the entire sequence of activities and information flows along the entire value chain is:",
                'explanation' => "The process of managing the entire sequence of activities and information flows along the entire value chain is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Value chain management", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Human Resource Management",
                'text' => "Which of the following refers to the process of choosing the best candidate from a pool of qualified applicants?",
                'explanation' => "Which of the following refers to the process of choosing the best candidate from a pool of qualified applicants?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Recruitment", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The ability to influence a group toward the achievement of a vision or set of goals is:",
                'explanation' => "The ability to influence a group toward the achievement of a vision or set of goals is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Leadership", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "According to the Big Five Model of personality, a person who is good-natured, cooperative, and trusting is high in:",
                'explanation' => "According to the Big Five Model of personality, a person who is good-natured, cooperative, and trusting is high in:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Extraversion", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "A strategy that involves expanding a company’s business into different industries is:",
                'explanation' => "A strategy that involves expanding a company’s business into different industries is:",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Market penetration", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Human Resource Management",
                'text' => "Which of the following is a systematic study of the tasks, duties, and responsibilities of a job?",
                'explanation' => "Which of the following is a systematic study of the tasks, duties, and responsibilities of a job?",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Job specification", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "The tendency for individuals to expend less effort when working collectively than when working individually is:",
                'explanation' => "The tendency for individuals to expend less effort when working collectively than when working individually is:",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Social loafing", 'is_correct' => true],
                ]
            ],
            [
                'topic' => "Business Ethics",
                'text' => "The \"Utilitarian\" view of ethics suggests that moral decisions should be based on:",
                'explanation' => "The \"Utilitarian\" view of ethics suggests that moral decisions should be based on:",
                'answer' => "c",
                'options' => [
                ['label' => 'a', 'text' => "Individual rights", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "Which leadership style involves a leader who provides very little direction and allows group members to make their own decisions?",
                'explanation' => "Which leadership style involves a leader who provides very little direction and allows group members to make their own decisions?",
                'answer' => "d",
                'options' => [
                ['label' => 'a', 'text' => "Democratic", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Principles of Management",
                'text' => "In the context of organizational behavior, \"Perception\" is:",
                'explanation' => "In the context of organizational behavior, \"Perception\" is:",
                'answer' => "b",
                'options' => [
                ['label' => 'a', 'text' => "Objective reality", 'is_correct' => false],
                ]
            ],
            [
                'topic' => "Strategic Management",
                'text' => "The \"BCG Matrix\" classifies products based on which two criteria?",
                'explanation' => "The \"BCG Matrix\" classifies products based on which two criteria?",
                'answer' => "a",
                'options' => [
                ['label' => 'a', 'text' => "Market growth rate and market share", 'is_correct' => true],
                ]
            ],
        ];

        // 4. Insert Questions and Options
        foreach ($questions as $qData) {
            $topicId = DB::table('topics')->where('topic_name', $qData['topic'])->value('id');
            if (!$topicId) {
                $topicId = DB::table('topics')->insertGetId([
                    'topic_name' => $qData['topic'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }

            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => $topicId,
                'question_text' => $qData['text'],
                'explanation' => $qData['explanation'],
                'answer' => $qData['answer'],
                'question_type' => 'multiple_choice',
                'approved' => 1,
                'points' => 1,
                'created_by' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            foreach ($qData['options'] as $opt) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $opt['label'],
                    'option_text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
    }
}