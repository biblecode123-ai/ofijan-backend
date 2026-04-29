<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationSystemExamSeeder extends Seeder
{
    public function run(): void
    {
        // Topic Mapping
        $topicIds = [];
        $topics = array (
  0 => 'IS Fundamentals',
  1 => 'System Analysis',
  2 => 'Business Process Management',
  3 => 'Database Management',
  4 => 'Programming/Logic',
  5 => 'Enterprise Systems',
  6 => 'E-Commerce',
  7 => 'IT Security',
  8 => 'Project Management',
  9 => 'System Analysis & Design',
  10 => 'Strategic IS',
  11 => 'SDLC/Testing',
  12 => 'SDLC/Implementation',
  13 => 'IS Decision Models',
  14 => 'SDLC',
  15 => 'Information Quality',
  16 => 'Cloud Computing',
  17 => 'Software Engineering',
  18 => 'Data Management',
  19 => 'IT Infrastructure',
  20 => 'IS Fundamentals (AI)',
  21 => 'Software Quality',
  22 => 'IT Ethics',
  23 => 'SDLC/Documentation',
  24 => 'HCI',
  25 => 'Data Science',
);

        foreach ($topics as $name) {
            $topicIds[$name] = DB::table('topics')->updateOrInsert(
                ['topic_name' => $name],
                ['is_active' => 1, 'created_at' => now(), 'updated_at' => now()]
            );
            $topicIds[$name] = DB::table('topics')->where('topic_name', $name)->value('id');
        }

        // Seeding Questions and Options
        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which of the following is a characteristic of a "Decision Support System" (DSS)?',
            'answer' => 'c',
            'explanation' => 'Topic: IS Fundamentals. DSS are designed to support semi-structured and unstructured decision-making by providing data modeling tools.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Processing routine transactions',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Strictly managing hardware',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Support for semi-structured decision making',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Maintaining physical security',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'A formal way of representing the data used and produced by a system is called:',
            'answer' => 'b',
            'explanation' => 'Topic: System Analysis. Entity Relationship Diagram (ERD) or Data Models represent the logical structure of databases and the relationships between data entities.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Analysis'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Flowchart',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data Modeling',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Gantt Chart',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Context Diagram',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The radical redesign of business processes to achieve dramatic improvements in critical measures of performance is:',
            'answer' => 'a',
            'explanation' => 'Topic: Business Process Management. Business Process Reengineering (BPR) focuses on "clean slate" redesign rather than incremental changes.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Business Process Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Business Process Reengineering',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Continuous Improvement',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Total Quality Management',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'System Maintenance',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In a relational database, what ensures that no two rows are identical and uniquely identifies a record?',
            'answer' => 'd',
            'explanation' => 'Topic: Database Management. A Primary Key is a unique identifier for each record in a table, ensuring data integrity and uniqueness.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Foreign Key',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Candidate Key',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Index',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Primary Key',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The process of translating a task into a series of commands that a computer can use to perform that task is:',
            'answer' => 'b',
            'explanation' => 'Topic: Programming/Logic. This refers to the core definition of Programming, where logic is converted into executable code.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Programming/Logic'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Debugging',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Programming',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Networking',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Database Admin',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which enterprise system integrates all departments and functions across a company into a single computer system?',
            'answer' => 'c',
            'explanation' => 'Topic: Enterprise Systems. ERP (Enterprise Resource Planning) software integrates core business areas like finance, HR, and manufacturing into one unified system.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Enterprise Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'CRM',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'SCM',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'ERP',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'DSS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which E-commerce model involves individuals selling products or services to other individuals?',
            'answer' => 'a',
            'explanation' => 'Topic: E-Commerce. C2C (Consumer-to-Consumer) platforms, like eBay or Etsy, facilitate transactions directly between private individuals.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['E-Commerce'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'C2C',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'B2B',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'B2C',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'G2B',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'During which phase of the SDLC is the "Software Requirement Specification" (SRS) document created?',
            'answer' => 'd',
            'explanation' => 'Topic: System Analysis. The Analysis phase results in the SRS, which defines exactly what the system must do to meet user needs.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Analysis'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Design',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Implementation',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Analysis',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the primary purpose of a "Firewall" in an Information System?',
            'answer' => 'b',
            'explanation' => 'Topic: IT Security. A firewall acts as a barrier between a trusted network and an untrusted network (like the internet) to prevent unauthorized access.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'To speed up the internet',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To prevent unauthorized access',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To store backups',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To create web pages',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The physical components of a computer system are referred to as:',
            'answer' => 'c',
            'explanation' => 'Topic: IS Fundamentals. Hardware comprises the tangible, physical parts of a computer, such as the CPU, RAM, and storage devices.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Software',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Liveware',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Hardware',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Firmware',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In project management, a "Gantt Chart" is primarily used for:',
            'answer' => 'b',
            'explanation' => 'Topic: Project Management. Gantt charts provide a visual timeline of a project, showing start and end dates of individual tasks and their dependencies.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Budgeting for hardware',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Scheduling and tracking project tasks',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Writing source code',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Interviewing stakeholders',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which SDLC model is characterized by its iterative nature and risk-driven approach?',
            'answer' => 'c',
            'explanation' => 'Topic: System Analysis & Design. The Spiral Model is an iterative process that focuses heavily on risk assessment at every stage of development.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Analysis & Design'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Waterfall Model',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'V-Model',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Spiral Model',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Prototyping',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The strategy of using Information Systems to gain a competitive advantage by offering unique products is:',
            'answer' => 'a',
            'explanation' => 'Topic: Strategic IS. Differentiation strategy involves creating products or services that are perceived as being unique or superior compared to competitors.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Strategic IS'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Differentiation',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Cost Leadership',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Focus Strategy',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Market Penetration',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the primary objective of "Supply Chain Management" (SCM) systems?',
            'answer' => 'd',
            'explanation' => 'Topic: Enterprise Systems. SCM systems aim to optimize the flow of goods, data, and finances as a product moves from supplier to manufacturer to wholesaler to retailer.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Enterprise Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Increasing employee salaries',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Managing internal office politics',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Generating website traffic',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Optimizing the flow of materials and information',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which type of system testing is performed by actual end-users in their own environment?',
            'answer' => 'b',
            'explanation' => 'Topic: SDLC/Testing. Beta testing is the final stage of testing where the software is released to a group of external users to ensure it meets real-world needs.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC/Testing'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Alpha Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Beta Testing',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Unit Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'White-box Testing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In Information Security, "Integrity" refers to:',
            'answer' => 'a',
            'explanation' => 'Topic: IT Security. Integrity ensures that information remains accurate and is not modified by unauthorized parties.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Ensuring data is not altered unauthorized',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Restricting data to authorized users only',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Guaranteeing system uptime',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Selling data to third parties',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In an ER Diagram, a relationship where one instance of entity A is associated with many instances of entity B is:',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management. This is a One-to-Many (1:N) relationship, a common pattern in relational database design.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'One-to-One',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Many-to-Many',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'One-to-Many',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Zero-to-Many',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which level of management typically uses "Executive Information Systems" (EIS)?',
            'answer' => 'd',
            'explanation' => 'Topic: IS Fundamentals. EIS are tailored to the needs of strategic-level (senior) management to monitor organizational performance and identify opportunities.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Operational Staff',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'First-line Supervisors',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Middle Management',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Senior Executives',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The process of moving from an old system to a new system is called:',
            'answer' => 'a',
            'explanation' => 'Topic: SDLC/Implementation. System Conversion (or Cutover) involves transitioning data and users from the legacy system to the new application.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC/Implementation'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'System Conversion',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'System Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'System Analysis',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'System Design',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What does "KPI" stand for in business performance monitoring?',
            'answer' => 'b',
            'explanation' => 'Topic: Business Process Management. Key Performance Indicators (KPIs) are measurable values that demonstrate how effectively a company is achieving key business objectives.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Business Process Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Key Process Integration',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Key Performance Indicator',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Knowledge Processing Index',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Key Personnel Inventory',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which stage of Herbert Simon’s decision-making model involves identifying, developing, and analyzing possible courses of action?',
            'answer' => 'b',
            'explanation' => 'Topic: IS Decision Models. Simon’s model consists of Intelligence, Design, and Choice. The "Design" phase is where alternative solutions are invented and analyzed.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Decision Models'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Intelligence',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Design',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Choice',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Implementation',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'A system implementation strategy where the old system is stopped and the new system is started immediately is called:',
            'answer' => 'd',
            'explanation' => 'Topic: SDLC/Implementation. Direct Cutover (or Cold Turkey) is the riskiest method but the fastest and least expensive, as there is no overlap between systems.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC/Implementation'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Parallel Conversion',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Phased Conversion',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Pilot Conversion',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Direct Cutover',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In a database, "Referential Integrity" is maintained through the use of:',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management. Referential integrity ensures that relationships between tables remain consistent, usually by enforcing that a Foreign Key must match a valid Primary Key.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Foreign Keys',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Indexes',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Data Types',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Triggers',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which of the following is an advantage of "Prototyping"?',
            'answer' => 'c',
            'explanation' => 'Topic: SDLC. Prototyping allows for early user feedback and helps clarify requirements when the user is unsure of what they need.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Low cost',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Shortest development time',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Early user involvement and feedback',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Elimination of all documentation',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the "Critical Path" in a project network diagram?',
            'answer' => 'b',
            'explanation' => 'Topic: Project Management. The Critical Path is the longest sequence of tasks in a project; any delay in these tasks will delay the entire project completion.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The path with the most tasks',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The longest sequence of tasks in the project',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The cheapest path',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The path that contains only hardware tasks',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which system is specifically designed to manage an organization’s interactions with current and potential customers?',
            'answer' => 'a',
            'explanation' => 'Topic: Enterprise Systems. Customer Relationship Management (CRM) systems use data analysis about customers\' history to improve business relationships.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Enterprise Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'CRM',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'ERP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'SCM',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'TPS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In Data Flow Diagrams (DFD), a square box usually represents:',
            'answer' => 'd',
            'explanation' => 'Topic: System Analysis. An External Entity (or Source/Sink) is represented by a square, indicating an origin or destination of data outside the system boundaries.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Analysis'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Process',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data Store',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Data Flow',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'External Entity',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Information that is provided at the right time for a decision-maker is said to have the quality of:',
            'answer' => 'b',
            'explanation' => 'Topic: Information Quality. Timeliness is a critical dimension of information quality, ensuring data is available when it is needed to take action.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Information Quality'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Accuracy',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Timeliness',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Relevance',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Completeness',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which SQL command is used to add a new column to an existing table?',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management. The ALTER TABLE statement combined with the ADD clause is used to modify the structure of an existing database table.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'UPDATE TABLE',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'INSERT INTO',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'ALTER TABLE',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'CREATE COLUMN',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the purpose of "Encryption" in data communication?',
            'answer' => 'a',
            'explanation' => 'Topic: IT Security. Encryption transforms readable data (plaintext) into an unreadable format (ciphertext) to ensure confidentiality during transmission.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'To protect data confidentiality',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To increase data transfer speed',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To compress the file size',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To fix hardware errors',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the primary purpose of a "Foreign Key" in a relational database?',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management. A foreign key establishes a link between data in two tables, ensuring referential integrity by pointing to the primary key of another table.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'To link two tables together',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To encrypt sensitive data',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To speed up data entry',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To delete duplicate rows',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which cloud computing model offers the highest level of control over the underlying hardware and operating systems?',
            'answer' => 'c',
            'explanation' => 'Topic: Cloud Computing. Infrastructure as a Service (IaaS) provides virtualized computing resources where the user manages the OS, middleware, and applications.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Cloud Computing'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'SaaS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'PaaS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'IaaS',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'DaaS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In decision-making, "Bounded Rationality" suggests that humans:',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. This concept states that individuals make decisions based on limited information and cognitive capacity, often "satisficing" rather than optimizing.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Have unlimited time to decide',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Make decisions with limited information and capacity',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Always find the perfect solution',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Ignore all previous data',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which software development methodology emphasizes short, iterative cycles called "Sprints"?',
            'answer' => 'd',
            'explanation' => 'Topic: Software Engineering. Agile/Scrum uses fixed-length iterations (sprints) to deliver functional software increments and adapt to changing requirements.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Software Engineering'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Waterfall',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'V-Model',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Big Bang',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Agile/Scrum',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which of the following is an example of an "Unstructured Data" source?',
            'answer' => 'a',
            'explanation' => 'Topic: Data Management. Unlike relational databases, unstructured data includes items like social media posts, videos, and images that do not follow a predefined data model.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Social media posts',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'SQL Tables',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Spreadsheet columns',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'CSV files',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In project management, "Slack Time" (or Float) refers to:',
            'answer' => 'c',
            'explanation' => 'Topic: Project Management. Slack is the amount of time a task can be delayed without delaying the subsequent tasks or the project completion date.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The time spent on lunch breaks',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The total duration of the project',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The amount of time a task can be delayed without affecting the end date',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The time taken to fix hardware',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The term "GIGO" in Information Systems stands for:',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. Garbage In, Garbage Out (GIGO) means that the quality of output is determined by the quality of the input data.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Good Input, Great Output',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Garbage In, Garbage Out',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Global Input, Global Output',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'General Input, General Output',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the main goal of "Software Refactoring"?',
            'answer' => 'd',
            'explanation' => 'Topic: Software Engineering. Refactoring is the process of restructuring existing computer code—changing the factoring—without changing its external behavior.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Software Engineering'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Adding new features to a system',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Deleting the entire database',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Translating code into another language',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Restructuring code to improve internal quality',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which protocol is standard for sending electronic mail over the internet?',
            'answer' => 'a',
            'explanation' => 'Topic: IT Infrastructure. SMTP (Simple Mail Transfer Protocol) is the industry standard for email transmission across IP networks.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Infrastructure'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'SMTP',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'HTTP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'FTP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'SNMP',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the role of a "Chief Information Officer" (CIO) in an organization?',
            'answer' => 'c',
            'explanation' => 'Topic: Strategic IS. The CIO is responsible for aligning IT strategy with business goals and overseeing the entire information technology department.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Strategic IS'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Fixing broken PCs',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Developing mobile apps',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Aligning IT strategy with business goals',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Managing the marketing budget',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which component of an Expert System contains the facts and rules about a specific domain?',
            'answer' => 'a',
            'explanation' => 'Topic: IS Fundamentals (AI). The Knowledge Base is the central repository where the system stores the accumulated expertise, facts, and heuristics.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals (AI)'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Knowledge Base',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Inference Engine',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'User Interface',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Input Device',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The process of organizing data in a database to reduce redundancy and improve data integrity is:',
            'answer' => 'b',
            'explanation' => 'Topic: Database Management. Normalization involves breaking large tables into smaller ones and defining relationships to ensure data is stored logically.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Encryption',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Normalization',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Indexing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Virtualization',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which network topology connects all nodes to a single central cable?',
            'answer' => 'd',
            'explanation' => 'Topic: IT Infrastructure. In a Bus Topology, all devices share a common backbone or "bus" to communicate; if the bus fails, the whole network goes down.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Infrastructure'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Star Topology',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Ring Topology',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Mesh Topology',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Bus Topology',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'A system quality attribute that measures the percentage of time a system is operational and accessible is:',
            'answer' => 'c',
            'explanation' => 'Topic: Software Quality. Availability (often measured in "nines") is the probability that a system is functioning correctly at a given point in time.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Software Quality'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Usability',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Reliability',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Availability',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Maintainability',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In project management, the process of documenting the specific activities that must be performed to produce project deliverables is:',
            'answer' => 'a',
            'explanation' => 'Topic: Project Management. Activity Definition involves identifying and documenting the work that needs to be done to complete the project scope.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Activity Definition',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Scope Creep',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Risk Assessment',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Budgeting',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which type of report is generated only when certain conditions or performance standards are not met?',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. Exception Reports alert managers to situations that deviate significantly from the plan, allowing for management by exception.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Summary Report',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Exception Report',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Ad-hoc Report',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Periodic Report',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In SQL, which clause is used to filter the results of a GROUP BY based on a specific condition?',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management. The HAVING clause was added to SQL because the WHERE keyword could not be used with aggregate functions.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'WHERE',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'ORDER BY',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'HAVING',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'LIMIT',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which type of feasibility study evaluates whether the organization has the necessary skills and equipment to develop the system?',
            'answer' => 'd',
            'explanation' => 'Topic: System Analysis. Technical Feasibility assesses the available technology and the technical expertise of the development team.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Analysis'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Economic Feasibility',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Legal Feasibility',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Operational Feasibility',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Technical Feasibility',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which security measure involves verifying the identity of a user before granting access to a system?',
            'answer' => 'a',
            'explanation' => 'Topic: IT Security. Authentication is the first line of defense, ensuring that a person is who they claim to be (e.g., via passwords, biometrics).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Authentication',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Authorization',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Accounting',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Auditing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The smallest unit of data that a computer can process and store is a:',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. A Bit (binary digit) represents a logical state with one of two possible values, 0 or 1.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Byte',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Bit',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Field',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Record',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The three-schema architecture for database systems is used to support which of the following properties?',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management. The primary goal of the three-schema architecture is to achieve Data Independence, separating the physical storage from the conceptual and internal views.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Data Independence',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data Redundancy',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Data Encryption',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Data Sorting',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which ethical principle states that one should take the action that produces the least harm or the least potential cost?',
            'answer' => 'b',
            'explanation' => 'Topic: IT Ethics. The Risk Aversion Principle guides decision-makers to choose the path that minimizes negative consequences or "downside" risks.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Ethics'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The Golden Rule',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Risk Aversion Principle',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Utilitarian Principle',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Immanuel Kant’s Categorical Imperative',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'A business model where a company sells products or services directly to individual consumers online is:',
            'answer' => 'c',
            'explanation' => 'Topic: E-Commerce. Business-to-Consumer (B2C) is the most common form of e-commerce, exemplified by retailers like Amazon or local online shops.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['E-Commerce'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'B2B',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'C2C',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'B2C',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'G2B',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which type of documentation is created specifically for the programmers and analysts who will maintain the system?',
            'answer' => 'd',
            'explanation' => 'Topic: SDLC/Documentation. System Documentation (including code comments and design specs) is vital for future technical staff to understand and modify the software.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC/Documentation'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'User Manual',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Training Material',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Marketing Brochure',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'System Documentation',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In computer networking, "Latency" refers to:',
            'answer' => 'a',
            'explanation' => 'Topic: IT Infrastructure. Latency is the time delay experienced in a system, specifically the time it takes for a data packet to travel from source to destination.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Infrastructure'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The delay in data transmission',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Total bandwidth available',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Number of users on the network',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Physical length of the cable',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The practice of using a network of remote servers hosted on the internet to store, manage, and process data is:',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. Cloud Computing allows organizations to move away from on-premise infrastructure toward scalable, internet-based resources.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Grid Computing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Cloud Computing',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Edge Computing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Local Area Networking',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure itself?',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management. TRUNCATE is a DDL command that quickly removes all rows from a table while keeping the table structure and its columns intact.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'DELETE TABLE',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'DROP TABLE',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'TRUNCATE TABLE',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'REMOVE TABLE',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In the "Work Breakdown Structure" (WBS), the lowest level tasks are called:',
            'answer' => 'd',
            'explanation' => 'Topic: Project Management. Work Packages are the smallest units of work in a WBS, making them easy to estimate for duration and cost.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Milestones',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Critical Paths',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Summary Tasks',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Work Packages',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which system development approach involves building a small-scale, functional version of the system for evaluation?',
            'answer' => 'a',
            'explanation' => 'Topic: SDLC. Prototyping helps stakeholders visualize requirements early and provides a feedback loop for developers before full-scale production.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Prototyping',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Waterfall',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Direct Cutover',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Outsourcing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the main function of the "Dynamic Host Configuration Protocol" (DHCP)?',
            'answer' => 'b',
            'explanation' => 'Topic: IT Infrastructure. DHCP automatically assigns IP addresses and other network configuration parameters to devices as they connect to a network.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Infrastructure'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Routing data packets',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Assigning IP addresses automatically',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Resolving domain names to IPs',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Filtering malicious traffic',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which ethical issue in the digital age deals with the ownership and protection of creative works such as software and music?',
            'answer' => 'a',
            'explanation' => 'Topic: IT Ethics. Intellectual Property (IP) rights protect the creations of the mind, ensuring creators have control over their work and receive credit/compensation.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Ethics'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Intellectual Property',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data Privacy',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Accessibility',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Accountability',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In project management, the process of purchasing or acquiring products, services, or results needed from outside the project team is:',
            'answer' => 'c',
            'explanation' => 'Topic: Project Management. Procurement Management involves managing the relationship with external vendors and contractors to fulfill project needs.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Human Resource Management',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Communication Management',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Procurement Management',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Quality Management',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which type of Information System is specifically designed to support the unstructured decision-making needs of upper-level management?',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. Executive Support Systems (ESS) provide high-level summaries and data visualization to help executives make strategic, long-term decisions.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'TPS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'ESS',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'MIS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'OAS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The process of converting readable data into an unreadable format to prevent unauthorized access is:',
            'answer' => 'd',
            'explanation' => 'Topic: IT Security. Encryption is a primary tool for data confidentiality, ensuring that even if data is intercepted, it cannot be read without the correct key.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Data Mining',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data Compression',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Data Redundancy',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Encryption',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'A "Decision Support System" (DSS) typically uses which of the following to analyze data?',
            'answer' => 'a',
            'explanation' => 'Topic: IS Fundamentals. DSS relies on sophisticated analytical models and data modeling tools to help users explore "what-if" scenarios and make informed choices.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Mathematical and Analytical Models',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Simple text editors',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Physical filing cabinets',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Manual calculators',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In the Waterfall model of software development, the "Testing" phase should ideally begin:',
            'answer' => 'c',
            'explanation' => 'Topic: SDLC. In a traditional Waterfall model, testing only starts after the implementation (coding) phase is fully completed.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Before the requirements are defined',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'During the requirements analysis',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'After the coding phase is finished',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'After the system is retired',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which database concept ensures that a transaction is either completely finished or not started at all?',
            'answer' => 'b',
            'explanation' => 'Topic: Database Management. Atomicity (the A in ACID) ensures that all operations within a transaction are treated as a single unit; if any part fails, the entire transaction is rolled back.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Consistency',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Atomicity',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Isolation',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Durability',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which protocol is used to provide secure, encrypted communication over a computer network, commonly used for web browsing?',
            'answer' => 'd',
            'explanation' => 'Topic: IT Infrastructure. HTTPS (Hypertext Transfer Protocol Secure) uses TLS/SSL to encrypt traffic between a web browser and a server.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Infrastructure'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'HTTP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'FTP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Telnet',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'HTTPS',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'What is the primary purpose of a "Project Charter"?',
            'answer' => 'a',
            'explanation' => 'Topic: Project Management. A Project Charter is a formal document that authorizes the existence of a project and provides the project manager with authority to use organizational resources.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'To formally authorize the project',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To list every line of code needed',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To hire the janitorial staff',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To design the company logo',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which component of a computer system acts as the "brain" and executes instructions?',
            'answer' => 'b',
            'explanation' => 'Topic: IS Fundamentals. The Central Processing Unit (CPU) is responsible for processing data and managing the flow of information within the computer.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IS Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'RAM',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'CPU',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Hard Drive',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Monitor',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which level of testing focuses on verifying the interactions between integrated units or components?',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. Integration Testing ensures that different modules or services work together correctly as a group.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Software Engineering'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Unit Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Integration Testing',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'System Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Acceptance Testing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which cloud service model provides a platform allowing customers to develop, run, and manage applications without the complexity of infrastructure maintenance?',
            'answer' => 'c',
            'explanation' => 'Topic: Cloud Computing. Platform as a Service (PaaS) provides the framework (runtime, middleware, OS) so developers can focus on building the app.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Cloud Computing'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'IaaS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'SaaS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'PaaS',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'BaaS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In Human-Computer Interaction (HCI), "Affordance" refers to:',
            'answer' => 'a',
            'explanation' => 'Topic: HCI. Affordance is a property in which the physical characteristics of an object or interface suggest its function (e.g., a button "looks" like it should be clicked).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['HCI'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The perceived functional properties of an object',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The cost of the software license',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The speed of the processor',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The number of users on a system',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which database recovery technique involves undoing the changes made by a transaction that has not been committed?',
            'answer' => 'd',
            'explanation' => 'Topic: Database Management. Rollback (Undo) reverts a database to its previous consistent state if a transaction fails before completion.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Checkpointing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Shadow Paging',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Commit',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Rollback',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'A project manager uses a "Gantt Chart" primarily to:',
            'answer' => 'b',
            'explanation' => 'Topic: Project Management. Gantt charts are visual tools used to illustrate a project schedule, showing start dates, finish dates, and task dependencies.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Project Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Calculate the project budget',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Monitor project schedule and progress',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Identify security vulnerabilities',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Write the system code',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The process of evaluating a system at the end of the development process to determine if it meets the user’s requirements is:',
            'answer' => 'c',
            'explanation' => 'Topic: SDLC. Validation (Acceptance Testing) answers the question: "Did we build the right system for the user?"',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['SDLC'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Verification',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Unit Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Validation',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Black-box testing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which of the following is a primary characteristic of Big Data often referred to as the "3 Vs"?',
            'answer' => 'a',
            'explanation' => 'Topic: Data Science. The 3 Vs are Volume (scale), Velocity (speed of data generation), and Variety (different forms of data).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Science'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Volume, Velocity, and Variety',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Virtualization, Vision, and Value',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Vulnerability, Virus, and Validity',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Vector, Version, and View',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'Which device is used to amplify or regenerate signals to extend the distance of a network cable?',
            'answer' => 'd',
            'explanation' => 'Topic: IT Infrastructure. A Repeater receives a signal and retransmits it at a higher level or higher power so that the signal can cover longer distances.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['IT Infrastructure'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Switch',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Bridge',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Gateway',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Repeater',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'The use of information systems to gain a competitive advantage is the primary focus of:',
            'answer' => 'b',
            'explanation' => 'Topic: Strategic IS. Strategic Information Systems (SIS) help organizations change their business goals or relationships with customers/suppliers to gain an edge.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Strategic IS'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Transaction Processing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Strategic Information Systems',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Office Automation',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Data Entry',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '7',
            'question_text' => 'In a relational database, a "Relationship" between two tables is established through:',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management. Common fields (typically a Primary Key in one table and a Foreign Key in another) are used to link data together.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Color coding rows',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Alphabetical sorting',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Primary and Foreign Keys',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Encryption algorithms',
                'is_correct' => 0,
            ],
        ]);

    }
}
