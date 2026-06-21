<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class InformationSystemExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10014;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Information System Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 9,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which of the following is a characteristic of a "Decision Support System" (DSS)?', 'answer' => 'Support for semi-structured decision making', 'explanation' => 'Topic: IS Fundamentals. DSS are designed to support semi-structured and unstructured decision-making by providing data modeling tools.',
                'options' => [
                    ['label' => 'a', 'text' => 'Processing routine transactions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Strictly managing hardware', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Support for semi-structured decision making', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Maintaining physical security', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A formal way of representing the data used and produced by a system is called:', 'answer' => 'Data Modeling', 'explanation' => 'Topic: System Analysis. Entity Relationship Diagram (ERD) or Data Models represent the logical structure of databases and the relationships between data entities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Flowchart', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data Modeling', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Gantt Chart', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Context Diagram', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The radical redesign of business processes to achieve dramatic improvements in critical measures of performance is:', 'answer' => 'Business Process Reengineering', 'explanation' => 'Topic: Business Process Management. Business Process Reengineering (BPR) focuses on "clean slate" redesign rather than incremental changes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Business Process Reengineering', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Continuous Improvement', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Total Quality Management', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System Maintenance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a relational database, what ensures that no two rows are identical and uniquely identifies a record?', 'answer' => 'Primary Key', 'explanation' => 'Topic: Database Management. A Primary Key is a unique identifier for each record in a table, ensuring data integrity and uniqueness.',
                'options' => [
                    ['label' => 'a', 'text' => 'Foreign Key', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Candidate Key', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Index', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Primary Key', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process of translating a task into a series of commands that a computer can use to perform that task is:', 'answer' => 'Programming', 'explanation' => 'Topic: Programming/Logic. This refers to the core definition of Programming, where logic is converted into executable code.',
                'options' => [
                    ['label' => 'a', 'text' => 'Debugging', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Programming', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Networking', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Database Admin', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which enterprise system integrates all departments and functions across a company into a single computer system?', 'answer' => 'ERP', 'explanation' => 'Topic: Enterprise Systems. ERP (Enterprise Resource Planning) software integrates core business areas like finance, HR, and manufacturing into one unified system.',
                'options' => [
                    ['label' => 'a', 'text' => 'CRM', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'SCM', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'ERP', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'DSS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which E-commerce model involves individuals selling products or services to other individuals?', 'answer' => 'C2C', 'explanation' => 'Topic: E-Commerce. C2C (Consumer-to-Consumer) platforms, like eBay or Etsy, facilitate transactions directly between private individuals.',
                'options' => [
                    ['label' => 'a', 'text' => 'C2C', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'B2B', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'B2C', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'G2B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'During which phase of the SDLC is the "Software Requirement Specification" (SRS) document created?', 'answer' => 'Analysis', 'explanation' => 'Topic: System Analysis. The Analysis phase results in the SRS, which defines exactly what the system must do to meet user needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Design', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Implementation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Analysis', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of a "Firewall" in an Information System?', 'answer' => 'To prevent unauthorized access', 'explanation' => 'Topic: IT Security. A firewall acts as a barrier between a trusted network and an untrusted network (like the internet) to prevent unauthorized access.',
                'options' => [
                    ['label' => 'a', 'text' => 'To speed up the internet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To prevent unauthorized access', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To store backups', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To create web pages', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The physical components of a computer system are referred to as:', 'answer' => 'Hardware', 'explanation' => 'Topic: IS Fundamentals. Hardware comprises the tangible, physical parts of a computer, such as the CPU, RAM, and storage devices.',
                'options' => [
                    ['label' => 'a', 'text' => 'Software', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Liveware', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hardware', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Firmware', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In project management, a "Gantt Chart" is primarily used for:', 'answer' => 'Scheduling and tracking project tasks', 'explanation' => 'Topic: Project Management. Gantt charts provide a visual timeline of a project, showing start and end dates of individual tasks and their dependencies.',
                'options' => [
                    ['label' => 'a', 'text' => 'Budgeting for hardware', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Scheduling and tracking project tasks', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Writing source code', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Interviewing stakeholders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which SDLC model is characterized by its iterative nature and risk-driven approach?', 'answer' => 'Spiral Model', 'explanation' => 'Topic: System Analysis & Design. The Spiral Model is an iterative process that focuses heavily on risk assessment at every stage of development.',
                'options' => [
                    ['label' => 'a', 'text' => 'Waterfall Model', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'V-Model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Spiral Model', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Prototyping', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The strategy of using Information Systems to gain a competitive advantage by offering unique products is:', 'answer' => 'Differentiation', 'explanation' => 'Topic: Strategic IS. Differentiation strategy involves creating products or services that are perceived as being unique or superior compared to competitors.',
                'options' => [
                    ['label' => 'a', 'text' => 'Differentiation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Cost Leadership', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Focus Strategy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Market Penetration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary objective of "Supply Chain Management" (SCM) systems?', 'answer' => 'Optimizing the flow of materials and information', 'explanation' => 'Topic: Enterprise Systems. SCM systems aim to optimize the flow of goods, data, and finances as a product moves from supplier to manufacturer to wholesaler to retailer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increasing employee salaries', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Managing internal office politics', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Generating website traffic', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Optimizing the flow of materials and information', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which type of system testing is performed by actual end-users in their own environment?', 'answer' => 'Beta Testing', 'explanation' => 'Topic: SDLC/Testing. Beta testing is the final stage of testing where the software is released to a group of external users to ensure it meets real-world needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Alpha Testing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Beta Testing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Unit Testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'White-box Testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Information Security, "Integrity" refers to:', 'answer' => 'Ensuring data is not altered unauthorized', 'explanation' => 'Topic: IT Security. Integrity ensures that information remains accurate and is not modified by unauthorized parties.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ensuring data is not altered unauthorized', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Restricting data to authorized users only', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Guaranteeing system uptime', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Selling data to third parties', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In an ER Diagram, a relationship where one instance of entity A is associated with many instances of entity B is:', 'answer' => 'One-to-Many', 'explanation' => 'Topic: Database Management. This is a One-to-Many (1:N) relationship, a common pattern in relational database design.',
                'options' => [
                    ['label' => 'a', 'text' => 'One-to-One', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Many-to-Many', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'One-to-Many', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Zero-to-Many', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which level of management typically uses "Executive Information Systems" (EIS)?', 'answer' => 'Senior Executives', 'explanation' => 'Topic: IS Fundamentals. EIS are tailored to the needs of strategic-level (senior) management to monitor organizational performance and identify opportunities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Operational Staff', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'First-line Supervisors', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Middle Management', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Senior Executives', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process of moving from an old system to a new system is called:', 'answer' => 'System Conversion', 'explanation' => 'Topic: SDLC/Implementation. System Conversion (or Cutover) involves transitioning data and users from the legacy system to the new application.',
                'options' => [
                    ['label' => 'a', 'text' => 'System Conversion', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'System Testing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'System Analysis', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System Design', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What does "KPI" stand for in business performance monitoring?', 'answer' => 'Key Performance Indicator', 'explanation' => 'Topic: Business Process Management. Key Performance Indicators (KPIs) are measurable values that demonstrate how effectively a company is achieving key business objectives.',
                'options' => [
                    ['label' => 'a', 'text' => 'Key Process Integration', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Key Performance Indicator', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Knowledge Processing Index', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Key Personnel Inventory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which stage of Herbert Simon’s decision-making model involves identifying, developing, and analyzing possible courses of action?', 'answer' => 'Design', 'explanation' => 'Topic: IS Decision Models. Simon’s model consists of Intelligence, Design, and Choice. The "Design" phase is where alternative solutions are invented and analyzed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Intelligence', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Design', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Choice', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Implementation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A system implementation strategy where the old system is stopped and the new system is started immediately is called:', 'answer' => 'Direct Cutover', 'explanation' => 'Topic: SDLC/Implementation. Direct Cutover (or Cold Turkey) is the riskiest method but the fastest and least expensive, as there is no overlap between systems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Parallel Conversion', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Phased Conversion', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Pilot Conversion', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Direct Cutover', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In a database, "Referential Integrity" is maintained through the use of:', 'answer' => 'Foreign Keys', 'explanation' => 'Topic: Database Management. Referential integrity ensures that relationships between tables remain consistent, usually by enforcing that a Foreign Key must match a valid Primary Key.',
                'options' => [
                    ['label' => 'a', 'text' => 'Foreign Keys', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Indexes', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data Types', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Triggers', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an advantage of "Prototyping"?', 'answer' => 'Early user involvement and feedback', 'explanation' => 'Topic: SDLC. Prototyping allows for early user feedback and helps clarify requirements when the user is unsure of what they need.',
                'options' => [
                    ['label' => 'a', 'text' => 'Low cost', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Shortest development time', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Early user involvement and feedback', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Elimination of all documentation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the "Critical Path" in a project network diagram?', 'answer' => 'The longest sequence of tasks in the project', 'explanation' => 'Topic: Project Management. The Critical Path is the longest sequence of tasks in a project; any delay in these tasks will delay the entire project completion.',
                'options' => [
                    ['label' => 'a', 'text' => 'The path with the most tasks', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The longest sequence of tasks in the project', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The cheapest path', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The path that contains only hardware tasks', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which system is specifically designed to manage an organization’s interactions with current and potential customers?', 'answer' => 'CRM', 'explanation' => 'Topic: Enterprise Systems. Customer Relationship Management (CRM) systems use data analysis about customers\' history to improve business relationships.',
                'options' => [
                    ['label' => 'a', 'text' => 'CRM', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'ERP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'SCM', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'TPS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Data Flow Diagrams (DFD), a square box usually represents:', 'answer' => 'External Entity', 'explanation' => 'Topic: System Analysis. An External Entity (or Source/Sink) is represented by a square, indicating an origin or destination of data outside the system boundaries.',
                'options' => [
                    ['label' => 'a', 'text' => 'Process', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data Store', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data Flow', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'External Entity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Information that is provided at the right time for a decision-maker is said to have the quality of:', 'answer' => 'Timeliness', 'explanation' => 'Topic: Information Quality. Timeliness is a critical dimension of information quality, ensuring data is available when it is needed to take action.',
                'options' => [
                    ['label' => 'a', 'text' => 'Accuracy', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Timeliness', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Relevance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Completeness', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which SQL command is used to add a new column to an existing table?', 'answer' => 'ALTER TABLE', 'explanation' => 'Topic: Database Management. The ALTER TABLE statement combined with the ADD clause is used to modify the structure of an existing database table.',
                'options' => [
                    ['label' => 'a', 'text' => 'UPDATE TABLE', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'INSERT INTO', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'ALTER TABLE', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'CREATE COLUMN', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the purpose of "Encryption" in data communication?', 'answer' => 'To protect data confidentiality', 'explanation' => 'Topic: IT Security. Encryption transforms readable data (plaintext) into an unreadable format (ciphertext) to ensure confidentiality during transmission.',
                'options' => [
                    ['label' => 'a', 'text' => 'To protect data confidentiality', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To increase data transfer speed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To compress the file size', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To fix hardware errors', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of a "Foreign Key" in a relational database?', 'answer' => 'To link two tables together', 'explanation' => 'Topic: Database Management. A foreign key establishes a link between data in two tables, ensuring referential integrity by pointing to the primary key of another table.',
                'options' => [
                    ['label' => 'a', 'text' => 'To link two tables together', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To encrypt sensitive data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To speed up data entry', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To delete duplicate rows', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cloud computing model offers the highest level of control over the underlying hardware and operating systems?', 'answer' => 'IaaS', 'explanation' => 'Topic: Cloud Computing. Infrastructure as a Service (IaaS) provides virtualized computing resources where the user manages the OS, middleware, and applications.',
                'options' => [
                    ['label' => 'a', 'text' => 'SaaS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'PaaS', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'IaaS', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'DaaS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In decision-making, "Bounded Rationality" suggests that humans:', 'answer' => 'Make decisions with limited information and capacity', 'explanation' => 'Topic: IS Fundamentals. This concept states that individuals make decisions based on limited information and cognitive capacity, often "satisficing" rather than optimizing.',
                'options' => [
                    ['label' => 'a', 'text' => 'Have unlimited time to decide', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Make decisions with limited information and capacity', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Always find the perfect solution', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Ignore all previous data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which software development methodology emphasizes short, iterative cycles called "Sprints"?', 'answer' => 'Agile/Scrum', 'explanation' => 'Topic: Software Engineering. Agile/Scrum uses fixed-length iterations (sprints) to deliver functional software increments and adapt to changing requirements.',
                'options' => [
                    ['label' => 'a', 'text' => 'Waterfall', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'V-Model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Big Bang', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Agile/Scrum', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of an "Unstructured Data" source?', 'answer' => 'Social media posts', 'explanation' => 'Topic: Data Management. Unlike relational databases, unstructured data includes items like social media posts, videos, and images that do not follow a predefined data model.',
                'options' => [
                    ['label' => 'a', 'text' => 'Social media posts', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'SQL Tables', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Spreadsheet columns', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'CSV files', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In project management, "Slack Time" (or Float) refers to:', 'answer' => 'The amount of time a task can be delayed without affecting the end date', 'explanation' => 'Topic: Project Management. Slack is the amount of time a task can be delayed without delaying the subsequent tasks or the project completion date.',
                'options' => [
                    ['label' => 'a', 'text' => 'The time spent on lunch breaks', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The total duration of the project', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The amount of time a task can be delayed without affecting the end date', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The time taken to fix hardware', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The term "GIGO" in Information Systems stands for:', 'answer' => 'Garbage In, Garbage Out', 'explanation' => 'Topic: IS Fundamentals. Garbage In, Garbage Out (GIGO) means that the quality of output is determined by the quality of the input data.',
                'options' => [
                    ['label' => 'a', 'text' => 'Good Input, Great Output', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Garbage In, Garbage Out', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Global Input, Global Output', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'General Input, General Output', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main goal of "Software Refactoring"?', 'answer' => 'Restructuring code to improve internal quality', 'explanation' => 'Topic: Software Engineering. Refactoring is the process of restructuring existing computer code—changing the factoring—without changing its external behavior.',
                'options' => [
                    ['label' => 'a', 'text' => 'Adding new features to a system', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Deleting the entire database', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Translating code into another language', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Restructuring code to improve internal quality', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which protocol is standard for sending electronic mail over the internet?', 'answer' => 'SMTP', 'explanation' => 'Topic: IT Infrastructure. SMTP (Simple Mail Transfer Protocol) is the industry standard for email transmission across IP networks.',
                'options' => [
                    ['label' => 'a', 'text' => 'SMTP', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'HTTP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'FTP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'SNMP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the role of a "Chief Information Officer" (CIO) in an organization?', 'answer' => 'Aligning IT strategy with business goals', 'explanation' => 'Topic: Strategic IS. The CIO is responsible for aligning IT strategy with business goals and overseeing the entire information technology department.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixing broken PCs', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Developing mobile apps', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Aligning IT strategy with business goals', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Managing the marketing budget', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which component of an Expert System contains the facts and rules about a specific domain?', 'answer' => 'Knowledge Base', 'explanation' => 'Topic: IS Fundamentals (AI). The Knowledge Base is the central repository where the system stores the accumulated expertise, facts, and heuristics.',
                'options' => [
                    ['label' => 'a', 'text' => 'Knowledge Base', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Inference Engine', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'User Interface', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Input Device', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of organizing data in a database to reduce redundancy and improve data integrity is:', 'answer' => 'Normalization', 'explanation' => 'Topic: Database Management. Normalization involves breaking large tables into smaller ones and defining relationships to ensure data is stored logically.',
                'options' => [
                    ['label' => 'a', 'text' => 'Encryption', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Normalization', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Indexing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Virtualization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which network topology connects all nodes to a single central cable?', 'answer' => 'Bus Topology', 'explanation' => 'Topic: IT Infrastructure. In a Bus Topology, all devices share a common backbone or "bus" to communicate; if the bus fails, the whole network goes down.',
                'options' => [
                    ['label' => 'a', 'text' => 'Star Topology', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ring Topology', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Mesh Topology', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bus Topology', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A system quality attribute that measures the percentage of time a system is operational and accessible is:', 'answer' => 'Availability', 'explanation' => 'Topic: Software Quality. Availability (often measured in "nines") is the probability that a system is functioning correctly at a given point in time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Usability', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Reliability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Availability', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Maintainability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In project management, the process of documenting the specific activities that must be performed to produce project deliverables is:', 'answer' => 'Activity Definition', 'explanation' => 'Topic: Project Management. Activity Definition involves identifying and documenting the work that needs to be done to complete the project scope.',
                'options' => [
                    ['label' => 'a', 'text' => 'Activity Definition', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Scope Creep', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Risk Assessment', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Budgeting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of report is generated only when certain conditions or performance standards are not met?', 'answer' => 'Exception Report', 'explanation' => 'Topic: IS Fundamentals. Exception Reports alert managers to situations that deviate significantly from the plan, allowing for management by exception.',
                'options' => [
                    ['label' => 'a', 'text' => 'Summary Report', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Exception Report', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ad-hoc Report', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Periodic Report', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In SQL, which clause is used to filter the results of a GROUP BY based on a specific condition?', 'answer' => 'HAVING', 'explanation' => 'Topic: Database Management. The HAVING clause was added to SQL because the WHERE keyword could not be used with aggregate functions.',
                'options' => [
                    ['label' => 'a', 'text' => 'WHERE', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ORDER BY', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'HAVING', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'LIMIT', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of feasibility study evaluates whether the organization has the necessary skills and equipment to develop the system?', 'answer' => 'Technical Feasibility', 'explanation' => 'Topic: System Analysis. Technical Feasibility assesses the available technology and the technical expertise of the development team.',
                'options' => [
                    ['label' => 'a', 'text' => 'Economic Feasibility', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Legal Feasibility', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Operational Feasibility', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Technical Feasibility', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which security measure involves verifying the identity of a user before granting access to a system?', 'answer' => 'Authentication', 'explanation' => 'Topic: IT Security. Authentication is the first line of defense, ensuring that a person is who they claim to be (e.g., via passwords, biometrics).',
                'options' => [
                    ['label' => 'a', 'text' => 'Authentication', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Authorization', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Accounting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Auditing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The smallest unit of data that a computer can process and store is a:', 'answer' => 'Bit', 'explanation' => 'Topic: IS Fundamentals. A Bit (binary digit) represents a logical state with one of two possible values, 0 or 1.',
                'options' => [
                    ['label' => 'a', 'text' => 'Byte', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bit', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Field', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Record', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The three-schema architecture for database systems is used to support which of the following properties?', 'answer' => 'Data Independence', 'explanation' => 'Topic: Database Management. The primary goal of the three-schema architecture is to achieve Data Independence, separating the physical storage from the conceptual and internal views.',
                'options' => [
                    ['label' => 'a', 'text' => 'Data Independence', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Data Redundancy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data Encryption', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data Sorting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which ethical principle states that one should take the action that produces the least harm or the least potential cost?', 'answer' => 'Risk Aversion Principle', 'explanation' => 'Topic: IT Ethics. The Risk Aversion Principle guides decision-makers to choose the path that minimizes negative consequences or "downside" risks.',
                'options' => [
                    ['label' => 'a', 'text' => 'The Golden Rule', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Risk Aversion Principle', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Utilitarian Principle', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Immanuel Kant’s Categorical Imperative', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A business model where a company sells products or services directly to individual consumers online is:', 'answer' => 'B2C', 'explanation' => 'Topic: E-Commerce. Business-to-Consumer (B2C) is the most common form of e-commerce, exemplified by retailers like Amazon or local online shops.',
                'options' => [
                    ['label' => 'a', 'text' => 'B2B', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'C2C', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'B2C', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'G2B', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of documentation is created specifically for the programmers and analysts who will maintain the system?', 'answer' => 'System Documentation', 'explanation' => 'Topic: SDLC/Documentation. System Documentation (including code comments and design specs) is vital for future technical staff to understand and modify the software.',
                'options' => [
                    ['label' => 'a', 'text' => 'User Manual', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Training Material', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Marketing Brochure', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System Documentation', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In computer networking, "Latency" refers to:', 'answer' => 'The delay in data transmission', 'explanation' => 'Topic: IT Infrastructure. Latency is the time delay experienced in a system, specifically the time it takes for a data packet to travel from source to destination.',
                'options' => [
                    ['label' => 'a', 'text' => 'The delay in data transmission', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Total bandwidth available', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Number of users on the network', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Physical length of the cable', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The practice of using a network of remote servers hosted on the internet to store, manage, and process data is:', 'answer' => 'Cloud Computing', 'explanation' => 'Topic: IS Fundamentals. Cloud Computing allows organizations to move away from on-premise infrastructure toward scalable, internet-based resources.',
                'options' => [
                    ['label' => 'a', 'text' => 'Grid Computing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cloud Computing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Edge Computing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Local Area Networking', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure itself?', 'answer' => 'TRUNCATE TABLE', 'explanation' => 'Topic: Database Management. TRUNCATE is a DDL command that quickly removes all rows from a table while keeping the table structure and its columns intact.',
                'options' => [
                    ['label' => 'a', 'text' => 'DELETE TABLE', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'DROP TABLE', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'TRUNCATE TABLE', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'REMOVE TABLE', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the "Work Breakdown Structure" (WBS), the lowest level tasks are called:', 'answer' => 'Work Packages', 'explanation' => 'Topic: Project Management. Work Packages are the smallest units of work in a WBS, making them easy to estimate for duration and cost.',
                'options' => [
                    ['label' => 'a', 'text' => 'Milestones', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Critical Paths', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Summary Tasks', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Work Packages', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which system development approach involves building a small-scale, functional version of the system for evaluation?', 'answer' => 'Prototyping', 'explanation' => 'Topic: SDLC. Prototyping helps stakeholders visualize requirements early and provides a feedback loop for developers before full-scale production.',
                'options' => [
                    ['label' => 'a', 'text' => 'Prototyping', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Waterfall', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Direct Cutover', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Outsourcing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main function of the "Dynamic Host Configuration Protocol" (DHCP)?', 'answer' => 'Assigning IP addresses automatically', 'explanation' => 'Topic: IT Infrastructure. DHCP automatically assigns IP addresses and other network configuration parameters to devices as they connect to a network.',
                'options' => [
                    ['label' => 'a', 'text' => 'Routing data packets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Assigning IP addresses automatically', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Resolving domain names to IPs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Filtering malicious traffic', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which ethical issue in the digital age deals with the ownership and protection of creative works such as software and music?', 'answer' => 'Intellectual Property', 'explanation' => 'Topic: IT Ethics. Intellectual Property (IP) rights protect the creations of the mind, ensuring creators have control over their work and receive credit/compensation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Intellectual Property', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Data Privacy', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Accessibility', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Accountability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In project management, the process of purchasing or acquiring products, services, or results needed from outside the project team is:', 'answer' => 'Procurement Management', 'explanation' => 'Topic: Project Management. Procurement Management involves managing the relationship with external vendors and contractors to fulfill project needs.',
                'options' => [
                    ['label' => 'a', 'text' => 'Human Resource Management', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Communication Management', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Procurement Management', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Quality Management', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of Information System is specifically designed to support the unstructured decision-making needs of upper-level management?', 'answer' => 'ESS', 'explanation' => 'Topic: IS Fundamentals. Executive Support Systems (ESS) provide high-level summaries and data visualization to help executives make strategic, long-term decisions.',
                'options' => [
                    ['label' => 'a', 'text' => 'TPS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ESS', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'MIS', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'OAS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of converting readable data into an unreadable format to prevent unauthorized access is:', 'answer' => 'Encryption', 'explanation' => 'Topic: IT Security. Encryption is a primary tool for data confidentiality, ensuring that even if data is intercepted, it cannot be read without the correct key.',
                'options' => [
                    ['label' => 'a', 'text' => 'Data Mining', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data Compression', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data Redundancy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Encryption', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A "Decision Support System" (DSS) typically uses which of the following to analyze data?', 'answer' => 'Mathematical and Analytical Models', 'explanation' => 'Topic: IS Fundamentals. DSS relies on sophisticated analytical models and data modeling tools to help users explore "what-if" scenarios and make informed choices.',
                'options' => [
                    ['label' => 'a', 'text' => 'Mathematical and Analytical Models', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Simple text editors', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Physical filing cabinets', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Manual calculators', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the Waterfall model of software development, the "Testing" phase should ideally begin:', 'answer' => 'After the coding phase is finished', 'explanation' => 'Topic: SDLC. In a traditional Waterfall model, testing only starts after the implementation (coding) phase is fully completed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Before the requirements are defined', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'During the requirements analysis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'After the coding phase is finished', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'After the system is retired', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which database concept ensures that a transaction is either completely finished or not started at all?', 'answer' => 'Atomicity', 'explanation' => 'Topic: Database Management. Atomicity (the A in ACID) ensures that all operations within a transaction are treated as a single unit; if any part fails, the entire transaction is rolled back.',
                'options' => [
                    ['label' => 'a', 'text' => 'Consistency', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Atomicity', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Isolation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Durability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which protocol is used to provide secure, encrypted communication over a computer network, commonly used for web browsing?', 'answer' => 'HTTPS', 'explanation' => 'Topic: IT Infrastructure. HTTPS (Hypertext Transfer Protocol Secure) uses TLS/SSL to encrypt traffic between a web browser and a server.',
                'options' => [
                    ['label' => 'a', 'text' => 'HTTP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'FTP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Telnet', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'HTTPS', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of a "Project Charter"?', 'answer' => 'To formally authorize the project', 'explanation' => 'Topic: Project Management. A Project Charter is a formal document that authorizes the existence of a project and provides the project manager with authority to use organizational resources.',
                'options' => [
                    ['label' => 'a', 'text' => 'To formally authorize the project', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To list every line of code needed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To hire the janitorial staff', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To design the company logo', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which component of a computer system acts as the "brain" and executes instructions?', 'answer' => 'CPU', 'explanation' => 'Topic: IS Fundamentals. The Central Processing Unit (CPU) is responsible for processing data and managing the flow of information within the computer.',
                'options' => [
                    ['label' => 'a', 'text' => 'RAM', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'CPU', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Hard Drive', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Monitor', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which level of testing focuses on verifying the interactions between integrated units or components?', 'answer' => 'Integration Testing', 'explanation' => 'Topic: Software Engineering. Integration Testing ensures that different modules or services work together correctly as a group.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unit Testing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Integration Testing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'System Testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Acceptance Testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cloud service model provides a platform allowing customers to develop, run, and manage applications without the complexity of infrastructure maintenance?', 'answer' => 'PaaS', 'explanation' => 'Topic: Cloud Computing. Platform as a Service (PaaS) provides the framework (runtime, middleware, OS) so developers can focus on building the app.',
                'options' => [
                    ['label' => 'a', 'text' => 'IaaS', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'SaaS', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'PaaS', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'BaaS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Human-Computer Interaction (HCI), "Affordance" refers to:', 'answer' => 'The perceived functional properties of an object', 'explanation' => 'Topic: HCI. Affordance is a property in which the physical characteristics of an object or interface suggest its function (e.g., a button "looks" like it should be clicked).',
                'options' => [
                    ['label' => 'a', 'text' => 'The perceived functional properties of an object', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The cost of the software license', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The speed of the processor', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The number of users on a system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which database recovery technique involves undoing the changes made by a transaction that has not been committed?', 'answer' => 'Rollback', 'explanation' => 'Topic: Database Management. Rollback (Undo) reverts a database to its previous consistent state if a transaction fails before completion.',
                'options' => [
                    ['label' => 'a', 'text' => 'Checkpointing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Shadow Paging', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Commit', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Rollback', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A project manager uses a "Gantt Chart" primarily to:', 'answer' => 'Monitor project schedule and progress', 'explanation' => 'Topic: Project Management. Gantt charts are visual tools used to illustrate a project schedule, showing start dates, finish dates, and task dependencies.',
                'options' => [
                    ['label' => 'a', 'text' => 'Calculate the project budget', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Monitor project schedule and progress', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Identify security vulnerabilities', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Write the system code', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of evaluating a system at the end of the development process to determine if it meets the user’s requirements is:', 'answer' => 'Validation', 'explanation' => 'Topic: SDLC. Validation (Acceptance Testing) answers the question: "Did we build the right system for the user?',
                'options' => [
                    ['label' => 'a', 'text' => 'Verification', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unit Testing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Validation', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Black-box testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a primary characteristic of Big Data often referred to as the "3 Vs"?', 'answer' => 'Volume, Velocity, and Variety', 'explanation' => 'Topic: Data Science. The 3 Vs are Volume (scale), Velocity (speed of data generation), and Variety (different forms of data).',
                'options' => [
                    ['label' => 'a', 'text' => 'Volume, Velocity, and Variety', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Virtualization, Vision, and Value', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Vulnerability, Virus, and Validity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Vector, Version, and View', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which device is used to amplify or regenerate signals to extend the distance of a network cable?', 'answer' => 'Repeater', 'explanation' => 'Topic: IT Infrastructure. A Repeater receives a signal and retransmits it at a higher level or higher power so that the signal can cover longer distances.',
                'options' => [
                    ['label' => 'a', 'text' => 'Switch', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bridge', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Gateway', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Repeater', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The use of information systems to gain a competitive advantage is the primary focus of:', 'answer' => 'Strategic Information Systems', 'explanation' => 'Topic: Strategic IS. Strategic Information Systems (SIS) help organizations change their business goals or relationships with customers/suppliers to gain an edge.',
                'options' => [
                    ['label' => 'a', 'text' => 'Transaction Processing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Strategic Information Systems', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Office Automation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data Entry', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a relational database, a "Relationship" between two tables is established through:', 'answer' => 'Primary and Foreign Keys', 'explanation' => 'Topic: Database Management. Common fields (typically a Primary Key in one table and a Foreign Key in another) are used to link data together.',
                'options' => [
                    ['label' => 'a', 'text' => 'Color coding rows', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alphabetical sorting', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Primary and Foreign Keys', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Encryption algorithms', 'is_correct' => 0],
                ]
            ],
        ];

        $order = 1;
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'topic_id' => 1, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'order_number' => $order++,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
