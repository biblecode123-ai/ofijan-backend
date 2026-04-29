<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITExamSeeder extends Seeder
{
    public function run(): void
    {
        // Topic Mapping
        $topicIds = [];
        $topics = array (
  0 => 'Network Topologies',
  1 => 'OSI Model',
  2 => 'Database Management',
  3 => 'Operating Systems',
  4 => 'Software Engineering',
  5 => 'Object-Oriented Programming',
  6 => 'Networking Protocols',
  7 => 'Data Structures',
  8 => 'Database Transactions',
  9 => 'Database Management Systems',
  10 => 'Data Structures & Algorithms',
  11 => 'Programming Concepts',
  12 => 'Cloud Computing & Web Tech',
  13 => 'Web Technologies',
  14 => 'Computer Security',
  15 => 'Computer Networking',
  16 => 'Networking',
  17 => 'Ethics & Professionalism',
  18 => 'Software Engineering/Management',
  19 => 'Artificial Intelligence',
  20 => 'HCI',
  21 => 'Digital Logic',
  22 => 'Digital Logic / Fundamentals',
  23 => 'System Administration',
  24 => 'E-Commerce',
  25 => 'Web/Networking',
  26 => 'Database Systems',
  27 => 'IT Ethics',
  28 => 'Emerging Tech',
  29 => 'Cloud Computing',
  30 => 'Digital Logic/Fundamentals',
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
            'exam_id' => '6',
            'question_text' => 'Which of the following describes the "Bus" topology?',
            'answer' => 'b',
            'explanation' => 'Topic: Network Topologies. In a bus topology, all nodes are connected to a single central cable (the backbone). If the main cable fails, the entire network goes down.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Network Topologies'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Each node is connected to exactly two other nodes',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'All nodes share a single communication line',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'All nodes connect to a central hub',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Nodes are connected in a hierarchy',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which OSI layer is responsible for translating data into a format the application layer can understand (e.g., encryption/compression)?',
            'answer' => 'd',
            'explanation' => 'Topic: OSI Model. The Presentation Layer (Layer 6) handles data formatting, translation, encryption, and compression to ensure compatibility between systems.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['OSI Model'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Session Layer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Network Layer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Application Layer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Presentation Layer',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure itself?',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management. TRUNCATE is a DDL command that removes all rows from a table, which is faster than DELETE because it does not log individual row deletions.',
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
                'option_text' => 'DROP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'REMOVE',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'TRUNCATE',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'ALTER',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In an Operating System, what is "Virtual Memory"?',
            'answer' => 'a',
            'explanation' => 'Topic: Operating Systems. Virtual memory is a memory management technique that uses hardware and software to allow a computer to compensate for physical memory shortages by temporarily transferring data from RAM to disk storage.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'A technique to use disk space as RAM',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Physical RAM installed on the motherboard',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Cache memory used by the CPU',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A type of Read-Only Memory',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the primary goal of the "Requirement Analysis" phase in SDLC?',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. This phase aims to capture and document exactly what the stakeholders need from the system to ensure the final product meets user expectations.',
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
                'option_text' => 'To write the code',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To define system scope and user needs',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To perform unit testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To deploy the application',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Java/C++, a "Constructor" is a special method used to:',
            'answer' => 'c',
            'explanation' => 'Topic: Object-Oriented Programming. Constructors are called automatically when an object is created to initialize its state or allocate resources.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Object-Oriented Programming'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Destroy an object',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Perform mathematical operations',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Initialize an object',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Call private methods',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which protocol is used by the "ping" command to test network connectivity?',
            'answer' => 'a',
            'explanation' => 'Topic: Networking Protocols. The Packet Internet Groper (ping) utility uses ICMP (Internet Control Message Protocol) Echo Request and Echo Reply messages.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking Protocols'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'ICMP',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'SMTP',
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
                'option_text' => 'SSH',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the main characteristic of a "Circular Linked List"?',
            'answer' => 'd',
            'explanation' => 'Topic: Data Structures. In a circular linked list, the last node points back to the first node instead of pointing to NULL, creating a continuous loop.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Each node has two pointers',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'It uses a stack structure',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'It can only be traversed forward',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The last node points to the head',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is "Multitasking" in the context of an Operating System?',
            'answer' => 'b',
            'explanation' => 'Topic: Operating Systems. Multitasking allows multiple processes to share the CPU by switching between them so rapidly that it appears they are running simultaneously.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'A user performing two tasks',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The CPU executing multiple processes concurrently',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Adding more RAM to a computer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Connecting two monitors to one PC',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In a database, "Atomicity" (from ACID properties) ensures that:',
            'answer' => 'a',
            'explanation' => 'Topic: Database Transactions. Atomicity guarantees that a transaction is "all or nothing"—if any part of the transaction fails, the entire transaction is rolled back.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Transactions'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'All parts of a transaction are completed or none at all',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data remains consistent after a crash',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Transactions are isolated from each other',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Changes are permanent after completion',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is an example of a "Data Manipulation Language" (DML) command in SQL?',
            'answer' => 'b',
            'explanation' => 'Topic: Database Management Systems. DML commands (INSERT, UPDATE, DELETE) are used to manage data within objects. CREATE and DROP are DDL (Definition), while GRANT is DCL (Control).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'CREATE',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'INSERT',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'DROP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'GRANT',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In a relational database, a "Primary Key" must be:',
            'answer' => 'c',
            'explanation' => 'Topic: Database Management Systems. By definition, a primary key constraint ensures that the column contains unique values and does not contain any NULL entries to maintain entity integrity.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Repeated in every row',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Optional',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Unique and non-null',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A foreign key only',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which normal form is concerned with removing partial functional dependencies?',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management Systems. Second Normal Form (2NF) targets tables where non-prime attributes are only dependent on a part of a composite primary key, moving them to separate tables.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => '2NF',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => '1NF',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => '3NF',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'BCNF',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Software Engineering, the "Waterfall Model" is best described as:',
            'answer' => 'd',
            'explanation' => 'Topic: Software Engineering. The Waterfall model is a rigid, linear-sequential life cycle where progress flows downward through phases like requirements, design, and implementation.',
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
                'option_text' => 'Iterative and Incremental',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Evolutionary',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Agile-based',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Linear and Sequential',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The process of finding and fixing errors in software code is called:',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. While testing discovers the presence of defects, debugging is the specific engineering activity of locating the source of the error and correcting it.',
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
                'option_text' => 'Compiling',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Debugging',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Encoding',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Structuring',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which data structure follows the "Last-In, First-Out" (LIFO) principle?',
            'answer' => 'a',
            'explanation' => 'Topic: Data Structures & Algorithms. A Stack is a linear data structure where the last element added (pushed) is the first one to be removed (popped), similar to a stack of plates.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures & Algorithms'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Stack',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Queue',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Linked List',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Binary Tree',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the time complexity of a binary search algorithm in the worst case?',
            'answer' => 'c',
            'explanation' => 'Topic: Data Structures & Algorithms. Because binary search halves the searchable area with each step, the maximum number of comparisons required for "n" elements is log base 2 of n.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures & Algorithms'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'O(n)',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'O(n^2)',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'O(log n)',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'O(1)',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which part of the Operating System is responsible for managing CPU scheduling and memory?',
            'answer' => 'b',
            'explanation' => 'Topic: Operating Systems. The Kernel is the core component of an OS that manages system resources and the communication between hardware and software components.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Shell',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Kernel',
                'is_correct' => 1,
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
                'option_text' => 'Utility Program',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'A "Deadlock" occurs when:',
            'answer' => 'd',
            'explanation' => 'Topic: Operating Systems. Deadlock is a specific state where two or more processes are unable to proceed because each is waiting for the other to release a resource.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The computer reboots',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'RAM is exhausted',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'A process finishes early',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Processes are waiting indefinitely for resources',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Object-Oriented Programming, "Inheritance" allows a class to:',
            'answer' => 'a',
            'explanation' => 'Topic: Programming Concepts. Inheritance facilitates code reusability by allowing a child class (subclass) to adopt the attributes and behaviors of a parent class (superclass).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Programming Concepts'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Acquire properties and methods from another class',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Hide sensitive data',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Prevent other classes from accessing it',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Compile faster',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a key characteristic of "Cloud Computing"?',
            'answer' => 'c',
            'explanation' => 'Topic: Cloud Computing & Web Tech. On-demand self-service allows users to provision computing capabilities, such as server time and network storage, as needed automatically without requiring human interaction with each service provider.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Cloud Computing & Web Tech'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Fixed physical location',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Manual resource allocation only',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'On-demand self-service',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Limited scalability',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In web development, what does the "CSS" acronym stand for?',
            'answer' => 'b',
            'explanation' => 'Topic: Web Technologies. Cascading Style Sheets (CSS) is a style sheet language used for describing the presentation of a document written in a markup language like HTML.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Web Technologies'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Computer Style Sheets',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Cascading Style Sheets',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Creative Style Systems',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Color Style Sheets',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a common "Symmetric Encryption" algorithm?',
            'answer' => 'a',
            'explanation' => 'Topic: Computer Security. AES (Advanced Encryption Standard) is a symmetric-key algorithm, meaning the same key is used for both encryption and decryption.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'AES',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'RSA',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Diffie-Hellman',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'ECC',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the purpose of a "Firewall" in a network?',
            'answer' => 'd',
            'explanation' => 'Topic: Computer Security. A firewall monitors and filters incoming and outgoing network traffic based on an organization\\\'s previously established security policies to block unauthorized access.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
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
                'option_text' => 'To store backup data',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To assign IP addresses',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To prevent unauthorized network access',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In the Scrum framework, who is responsible for maintaining the "Product Backlog"?',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. The Product Owner is responsible for maximizing the value of the product and managing the Product Backlog, including clearly expressing backlog items.',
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
                'option_text' => 'Scrum Master',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Product Owner',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Development Team',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Stakeholders',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which protocol is primarily used for secure remote login over a network?',
            'answer' => 'c',
            'explanation' => 'Topic: Computer Networking. SSH (Secure Shell) provides a secure channel over an unsecured network in a client-server architecture, replacing the insecure Telnet.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Networking'],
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
                'option_text' => 'SSH',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'SNMP',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the "Average Case" time complexity of the Quicksort algorithm?',
            'answer' => 'b',
            'explanation' => 'Topic: Data Structures & Algorithms. While the worst case is O(n^2), the average case for Quicksort is O(n log n), making it very efficient for large datasets.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures & Algorithms'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'O(n)',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'O(n log n)',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'O(n^2)',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'O(log n)',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'A "Foreign Key" in a database table is used to:',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management Systems. A foreign key is a column or group of columns used to establish and enforce a link between the data in two tables to maintain referential integrity.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Create a relationship between two tables',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Uniquely identify a row',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Encrypted data storage',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Speed up search queries',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a technique used to handle "Thrashing" in an OS?',
            'answer' => 'd',
            'explanation' => 'Topic: Operating Systems. Thrashing occurs when a system spends more time paging than executing; reducing the degree of multiprogramming helps free up memory for remaining processes.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Increasing CPU clock speed',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Adding more hard drive space',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Disabling the firewall',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Reducing the degree of multiprogramming',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Object-Oriented Programming, "Polymorphism" allows:',
            'answer' => 'c',
            'explanation' => 'Topic: Programming Concepts. Polymorphism allows objects of different classes to be treated as objects of a common superclass, specifically through method overriding or overloading.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Programming Concepts'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'A class to have only one instance',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Data to be hidden within a class',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'One interface to be used for a general class of actions',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Variables to be constant',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In the context of networking, what does the "DHCP" protocol provide?',
            'answer' => 'b',
            'explanation' => 'Topic: Computer Networking. Dynamic Host Configuration Protocol (DHCP) automatically assigns IP addresses and other network configuration parameters to devices on a network.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Email encryption',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Automatic IP address assignment',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Web page hosting',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'File compression',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which search algorithm is most efficient for a sorted array?',
            'answer' => 'c',
            'explanation' => 'Topic: Data Structures & Algorithms. Binary Search is the most efficient for sorted arrays, with a time complexity of O(log n), compared to Linear Search which is O(n).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures & Algorithms'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Linear Search',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Bubble Search',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Binary Search',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Random Search',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In a database management system, "Concurrency Control" is used to:',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management Systems. It ensures that database transactions are performed concurrently without violating the data integrity of the respective databases.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Management Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Manage simultaneous access to data',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Back up data to the cloud',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Encrypt stored passwords',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Generate visual reports',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which phase of the SDLC involves creating the system blueprint, including user interfaces and data models?',
            'answer' => 'd',
            'explanation' => 'Topic: Software Engineering. The Design phase transforms the requirements into a technical representation of the software to be implemented.',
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
                'option_text' => 'Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Maintenance',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Implementation',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Design',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the purpose of "Interrupts" in an operating system?',
            'answer' => 'b',
            'explanation' => 'Topic: Operating Systems. An interrupt is a signal to the processor emitted by hardware or software indicating an event that needs immediate attention, allowing for efficient multitasking.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Shut down the computer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Alert the CPU to urgent events',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Increase RAM capacity',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Connect to a printer',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Object-Oriented Programming, "Encapsulation" is primarily used to:',
            'answer' => 'a',
            'explanation' => 'Topic: Programming Concepts. Encapsulation wraps data and methods into a single unit (class) and restricts direct access to some of the object\\\'s components to prevent accidental interference.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Programming Concepts'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Restrict access to data members',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Create multiple instances of a class',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Improve compilation speed',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Sort data automatically',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What does the "CIA Triad" in information security stand for?',
            'answer' => 'c',
            'explanation' => 'Topic: Computer Security. The CIA Triad stands for Confidentiality, Integrity, and Availability—the three core pillars of information security.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Control, Identity, Access',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Central Information Agency',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Confidentiality, Integrity, Availability',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Coding, Integration, Automation',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which device is used to connect two different networks together?',
            'answer' => 'b',
            'explanation' => 'Topic: Computer Networking. A Router is a Layer 3 device that forwards data packets between computer networks, connecting a local network to the internet or other networks.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Hub',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Router',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Switch',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Repeater',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a "Non-linear" data structure?',
            'answer' => 'd',
            'explanation' => 'Topic: Data Structures & Algorithms. Trees and Graphs are non-linear because elements are not arranged in a sequential or linear order, unlike Arrays, Stacks, or Queues.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures & Algorithms'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Array',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Stack',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Queue',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Tree',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In web development, what is the role of "JavaScript"?',
            'answer' => 'a',
            'explanation' => 'Topic: Web Technologies. JavaScript is a scripting language used to create dynamic and interactive content on websites, handling client-side logic.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Web Technologies'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Adding interactivity to web pages',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Structuring the document content',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Defining the visual style',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Managing the physical server hardware',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which type of testing is performed by end-users in a real-world environment before the software is officially released?',
            'answer' => 'c',
            'explanation' => 'Topic: Software Engineering. Beta Testing is the second phase of software testing in which a sampling of the intended audience tries the product out.',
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
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Beta Testing',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Alpha Testing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The process of re-running functional and non-functional tests to ensure that previously developed software still performs after a change is called:',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. Regression testing ensures that new code changes have not adversely affected existing features.',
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
                'option_text' => 'Regression Testing',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Black-box Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'System Testing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In a database, what is the purpose of a "Database Index"?',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management. An index is a data structure that improves the speed of data retrieval operations on a database table at the cost of additional writes and storage space.',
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
                'option_text' => 'To speed up data retrieval',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To encrypt data',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To delete duplicate rows',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To reduce the size of the database',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the default subnet mask for a Class B IP address?',
            'answer' => 'd',
            'explanation' => 'Topic: Networking. Class B addresses use the first two octets for the network portion, resulting in a default mask of 255.255.0.0.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => '255.0.0.0',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => '255.255.255.0',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => '255.255.255.255',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => '255.255.0.0',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a characteristic of "Peer-to-Peer" (P2P) networks?',
            'answer' => 'b',
            'explanation' => 'Topic: Networking. In P2P networks, every computer has the same status and can act as both a client and a server, sharing resources without a central controller.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Requires a central server',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Each node can act as both client and server',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'High security due to central control',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Difficult to scale',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is "Paging" in the context of Operating Systems?',
            'answer' => 'c',
            'explanation' => 'Topic: Operating Systems. Paging is a memory management scheme that eliminates the need for contiguous allocation of physical memory by dividing memory into fixed-size blocks called pages.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'A way to format the hard drive',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Deleting temporary files',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'A memory management scheme',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Increasing CPU speed',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which SDLC model is characterized by its "Iterative" and "Incremental" nature, focusing on rapid delivery?',
            'answer' => 'a',
            'explanation' => 'Topic: Software Engineering. Agile methodology emphasizes continuous iteration of development and testing throughout the software development lifecycle.',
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
                'option_text' => 'Agile Model',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Waterfall Model',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'V-Model',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Big Bang Model',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which sorting algorithm has a worst-case time complexity of O(n^2) and is known for its simplicity?',
            'answer' => 'd',
            'explanation' => 'Topic: Data Structures & Algorithms. Bubble Sort repeatedly steps through the list, compares adjacent elements and swaps them if they are in the wrong order.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures & Algorithms'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Merge Sort',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Quick Sort',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Heap Sort',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Bubble Sort',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'A "Trojan Horse" is a type of malware that:',
            'answer' => 'b',
            'explanation' => 'Topic: Computer Security. A Trojan Horse misleads users of its true intent by appearing as a legitimate program but performing malicious actions when executed.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Replicates itself across a network',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Disguises itself as legitimate software',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Encrypts files for ransom',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Tracks keystrokes',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Web Technology, what is the primary purpose of the "HTTP" protocol?',
            'answer' => 'c',
            'explanation' => 'Topic: Web Technologies. Hypertext Transfer Protocol (HTTP) is the foundation of data communication for the World Wide Web, used to transfer data between a client and a server.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Web Technologies'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'To design web pages',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To host database files',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To transfer data between client and server',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To create animations',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a "Physical Security" measure for protecting IT assets?',
            'answer' => 'd',
            'explanation' => 'Topic: Computer Security. Biometric access control (fingerprints, retinal scans) physically restricts entry to server rooms or secure facilities.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Anti-virus software',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Firewalls',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Data encryption',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Biometric access control',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'A "DDoS" attack aims to:',
            'answer' => 'a',
            'explanation' => 'Topic: Computer Security. Distributed Denial of Service (DDoS) attacks overwhelm a server or network with traffic from multiple sources to make it unavailable to legitimate users.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Make a service unavailable by overwhelming it',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Steal user passwords',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Decrypt sensitive files',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Spread viruses via email',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In IT ethics, "Intellectual Property Rights" (IPR) primarily protect:',
            'answer' => 'c',
            'explanation' => 'Topic: Ethics & Professionalism. IPR protects the creations of the mind, such as software code, inventions, and literary works, through copyrights and patents.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Ethics & Professionalism'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Physical hardware',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Public domain facts',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Original creations of the mind',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Generic algorithms',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The unauthorized copying and distribution of copyrighted software is known as:',
            'answer' => 'b',
            'explanation' => 'Topic: Ethics & Professionalism. Software piracy is the illegal act of duplicating or distributing software without the permission of the copyright holder.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Ethics & Professionalism'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Open-source sharing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Software piracy',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Beta testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Code refactoring',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which document acts as a formal agreement between a service provider and a client regarding service quality?',
            'answer' => 'a',
            'explanation' => 'Topic: Software Engineering/Management. A Service Level Agreement (SLA) defines the expected level of service, responsibilities, and remedies for non-performance.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Software Engineering/Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'SLA (Service Level Agreement)',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'SRS (Software Requirements Specification)',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'User Manual',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Code Review Document',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which wireless security protocol is currently considered the most secure for Wi-Fi networks?',
            'answer' => 'd',
            'explanation' => 'Topic: Computer Networking. WPA3 (Wi-Fi Protected Access 3) provides the latest security enhancements, including better protection against brute-force attacks compared to WPA2.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'WEP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'WPA',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'WPA2',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'WPA3',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the purpose of a "Database Backup"?',
            'answer' => 'b',
            'explanation' => 'Topic: Database Management. Backups ensure data availability and recovery in the event of hardware failure, human error, or a cyberattack.',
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
                'option_text' => 'To increase disk space',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To protect against data loss',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To speed up SQL queries',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To remove old records',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In project management, the "Critical Path" is:',
            'answer' => 'c',
            'explanation' => 'Topic: Software Engineering/Management. The critical path is the longest sequence of tasks that must be completed on time for the project to finish by its deadline.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Software Engineering/Management'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The easiest task in a project',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The sequence of tasks with the most buffer time',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The longest path of planned activities to the end of the project',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A list of all team members',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is an example of an "Open Source" Operating System?',
            'answer' => 'a',
            'explanation' => 'Topic: Operating Systems. Linux is the most prominent open-source OS, allowing users to view, modify, and distribute its source code freely.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Linux',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Windows 11',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'macOS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'iOS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following best describes "Professionalism" in an IT workplace?',
            'answer' => 'd',
            'explanation' => 'Topic: Ethics & Professionalism. Professionalism involves a combination of technical competence, ethical behavior, and effective communication with colleagues and clients.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Ethics & Professionalism'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Working alone without help',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Focusing only on technical skills',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Avoiding client interaction',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A mix of technical skill and ethical conduct',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Artificial Intelligence, a "Turing Test" is used to determine:',
            'answer' => 'c',
            'explanation' => 'Topic: Artificial Intelligence. The Turing Test, developed by Alan Turing, tests a machine\\\'s ability to exhibit intelligent behavior equivalent to, or indistinguishable from, that of a human.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Artificial Intelligence'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Processing speed',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Storage capacity',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Machine intelligence/human-like behavior',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Network security',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which AI search algorithm always finds the shortest path to a goal if a solution exists?',
            'answer' => 'b',
            'explanation' => 'Topic: Artificial Intelligence. A* (A-Star) search is both complete and optimal, meaning it will find the least-cost path using heuristics and path cost.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Artificial Intelligence'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Depth-First Search',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'A* Search',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Greedy Search',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Random Walk',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Human-Computer Interaction (HCI), "Usability" refers to:',
            'answer' => 'a',
            'explanation' => 'Topic: HCI. Usability is a measure of how easy and efficient a system is for users to achieve their goals, focusing on learnability and satisfaction.',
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
                'option_text' => 'Ease of use and efficiency',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The cost of the hardware',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The speed of the internet',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The number of lines of code',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The concept of "Affordance" in design means:',
            'answer' => 'd',
            'explanation' => 'Topic: HCI. Affordance refers to the qualities of an object that suggest how it can be used (e.g., a button "affords" clicking).',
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
                'option_text' => 'The price of the product',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The color scheme',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The weight of a device',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The perceived action possibilities of an object',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In Digital Logic, which gate produces a HIGH output only when all its inputs are HIGH?',
            'answer' => 'b',
            'explanation' => 'Topic: Digital Logic. The AND gate logic states that the output is 1 (True) only if Input A AND Input B are both 1.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Digital Logic'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'OR gate',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'AND gate',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'NOT gate',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'XOR gate',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'How many bits are in a single "Byte"?',
            'answer' => 'c',
            'explanation' => 'Topic: Digital Logic / Fundamentals. A byte is a unit of digital information that most commonly consists of 8 bits.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Digital Logic / Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => '4 bits',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => '16 bits',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => '8 bits',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => '32 bits',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the primary function of the "Address Resolution Protocol" (ARP)?',
            'answer' => 'a',
            'explanation' => 'Topic: Networking. ARP is used to map a known IP address to a physical MAC address on a local area network.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Map IP addresses to MAC addresses',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Assign dynamic IP addresses',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Route packets between networks',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Resolve domain names to IPs',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In XML, what does the "X" stand for?',
            'answer' => 'b',
            'explanation' => 'Topic: Web Technologies. XML stands for Extensible Markup Language, designed to store and transport data while being both human- and machine-readable.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Web Technologies'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Extra',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Extensible',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Excellent',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'External',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which data structure is best for implementing a "First-In, First-Out" (FIFO) logic?',
            'answer' => 'd',
            'explanation' => 'Topic: Data Structures. A Queue adds elements at the back and removes them from the front, ensuring the first element added is the first one processed.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Stack',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Binary Tree',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Queue',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is "Phishing" in the context of cybersecurity?',
            'answer' => 'c',
            'explanation' => 'Topic: Computer Security. Phishing is a fraudulent attempt to obtain sensitive information by disguising as a trustworthy entity in an electronic communication.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Array',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'A type of computer virus',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'A hardware failure',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Fraudulent communication to steal data',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A way to speed up the CPU',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a primary responsibility of a "System Administrator"?',
            'answer' => 'b',
            'explanation' => 'Topic: System Administration. System admins are responsible for the configuration, uptime, and reliable operation of computer systems, especially multi-user computers like servers.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Administration'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Writing marketing content',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Managing and maintaining servers',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Developing hardware components',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Designing office furniture',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The process of determining which users can access specific resources is called:',
            'answer' => 'a',
            'explanation' => 'Topic: System Administration. Authorization is the security process that gives a user permission to access a specific resource or function after they have been authenticated.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['System Administration'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Authorization',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Authentication',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Auditing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Accounting',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In E-commerce, the "B2C" model stands for:',
            'answer' => 'c',
            'explanation' => 'Topic: E-Commerce. Business-to-Consumer (B2C) refers to the process of businesses selling products and services directly to individual consumers.',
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
                'option_text' => 'Business-to-Company',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Buyer-to-Consumer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Business-to-Consumer',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Banking-to-Client',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a major security concern for online transactions?',
            'answer' => 'd',
            'explanation' => 'Topic: E-Commerce. Identity theft, where a criminal gains access to personal and financial information to commit fraud, is a critical risk in digital trade.',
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
                'option_text' => 'Fast delivery speed',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'High storage capacity',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'User interface design',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Identity theft and fraud',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In the context of the Internet, what is "Bandwidth"?',
            'answer' => 'b',
            'explanation' => 'Topic: Web/Networking. Bandwidth is the maximum rate of data transfer across a given path in a network, usually measured in bits per second (bps).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Web/Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'The physical length of a cable',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'The data transfer capacity of a network',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'The cost of an internet plan',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The number of computers in a lab',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the main goal of "Machine Learning"?',
            'answer' => 'a',
            'explanation' => 'Topic: Artificial Intelligence. Machine Learning focuses on developing algorithms that allow computers to learn from and make predictions or decisions based on data.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Artificial Intelligence'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Enabling computers to learn from data',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Making computers run faster',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Reducing the power consumption of PCs',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Manually coding every possible rule',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which testing level focuses on verifying that different modules or services work together correctly?',
            'answer' => 'c',
            'explanation' => 'Topic: Software Engineering. Integration Testing is performed to expose defects in the interfaces and interaction between integrated components.',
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
                'option_text' => 'Acceptance Testing',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Integration Testing',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Alpha Testing',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'A "Data Warehouse" is primarily used for:',
            'answer' => 'd',
            'explanation' => 'Topic: Database Systems. Data Warehouses are specialized databases designed to support business intelligence (BI) activities, particularly analytical reporting and data mining.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Database Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Running day-to-day transactions',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Storing temporary internet files',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Hosting personal websites',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Data analysis and decision making',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the purpose of a "Digital Certificate"?',
            'answer' => 'b',
            'explanation' => 'Topic: Computer Security. Digital certificates are electronic documents used to prove the ownership of a public key and identify the sender in encrypted communication.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'To store passwords',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'To verify the identity of a sender',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'To speed up the network',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'To act as a physical ID card',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is an example of "Computer Ethics" violation?',
            'answer' => 'a',
            'explanation' => 'Topic: IT Ethics. Using a computer to harm other people or their work, such as spreading malware or unauthorized data access, is a clear ethical violation.',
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
                'option_text' => 'Using computers to spread false information',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Updating operating system software',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Learning a new programming language',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Purchasing a licensed copy of software',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which protocol is responsible for translating domain names (like www.google.com) into IP addresses?',
            'answer' => 'c',
            'explanation' => 'Topic: Networking. DNS (Domain Name System) acts as the phonebook of the internet, mapping human-readable hostnames to numerical IP addresses.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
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
                'option_text' => 'DNS',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'SMTP',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In an Operating System, the state of a process that is waiting to be assigned to a processor is called:',
            'answer' => 'a',
            'explanation' => 'Topic: Operating Systems. The "Ready" state indicates a process is loaded into main memory and is prepared to run as soon as the CPU scheduler selects it.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Ready',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Running',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Blocked',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Terminated',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which type of maintenance is performed to fix errors discovered after the software is in use?',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. Corrective maintenance specifically addresses bugs or defects found in the operational environment.',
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
                'option_text' => 'Perfective Maintenance',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Corrective Maintenance',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Adaptive Maintenance',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Preventive Maintenance',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the primary advantage of a "Linked List" over an "Array"?',
            'answer' => 'd',
            'explanation' => 'Topic: Data Structures. Linked lists allow for dynamic memory allocation and efficient insertions/deletions without shifting elements, unlike fixed-size arrays.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Data Structures'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Faster access to elements',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Less memory usage',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Easier to implement',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Efficient insertion and deletion',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What does "Two-Factor Authentication" (2FA) provide?',
            'answer' => 'c',
            'explanation' => 'Topic: Computer Security. 2FA adds an extra layer of security by requiring two different forms of identification (e.g., a password and a mobile code) to grant access.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Faster login times',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Encryption of all hard drives',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Enhanced security through multiple identity checks',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Automatic password generation',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which OSI layer is responsible for routing packets across multiple networks?',
            'answer' => 'b',
            'explanation' => 'Topic: Networking. The Network Layer (Layer 3) handles logical addressing and determines the best physical path for data to travel.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Data Link Layer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Network Layer',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Transport Layer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Physical Layer',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In SQL, the "GROUP BY" clause is used to:',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management. GROUP BY collapses multiple rows with the same values into summary rows, typically used with aggregate functions like COUNT, MAX, or SUM.',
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
                'option_text' => 'Arrange identical data into groups',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Sort the result set alphabetically',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Filter rows based on a condition',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Delete specific columns',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which of the following is a "Client-Side" web technology?',
            'answer' => 'd',
            'explanation' => 'Topic: Web Technologies. JavaScript runs in the user\\\'s browser (client) to provide interactivity, whereas PHP, Ruby, and Python usually run on the server.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Web Technologies'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'PHP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Ruby on Rails',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Python',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'JavaScript',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Virtual Memory allows an Operating System to:',
            'answer' => 'b',
            'explanation' => 'Topic: Operating Systems. Virtual memory compensates for physical RAM shortages by temporarily transferring data from random access memory to disk storage.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Operating Systems'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Run programs without a CPU',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Execute programs larger than physical memory',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Increase the physical size of RAM',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Eliminate the need for a hard drive',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The "V-Model" in software testing emphasizes a relationship between:',
            'answer' => 'c',
            'explanation' => 'Topic: Software Engineering. The V-Model demonstrates that for every development phase (Design, Coding), there is a corresponding testing phase (Unit, Integration, System).',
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
                'option_text' => 'Speed and cost',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Hardware and software',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Development phases and testing phases',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'The user and the database',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which network topology connects all devices to a central hub or switch?',
            'answer' => 'b',
            'explanation' => 'Topic: Networking. In a Star topology, all nodes are individually connected to a central connection point, making it easy to manage but dependent on the central hub.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Bus Topology',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Star Topology',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Ring Topology',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Mesh Topology',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'The "Internet of Things" (IoT) primarily refers to:',
            'answer' => 'c',
            'explanation' => 'Topic: Emerging Tech. IoT is the network of physical objects embedded with sensors, software, and other technologies for the purpose of connecting and exchanging data with other devices over the internet.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Emerging Tech'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'A faster way to browse the web',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Using the internet only for social media',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Connecting everyday physical objects to the internet',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A type of web browser',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which cloud service model provides a virtualized computing environment over the internet (e.g., AWS EC2)?',
            'answer' => 'a',
            'explanation' => 'Topic: Cloud Computing. IaaS (Infrastructure as a Service) offers fundamental computing resources like virtual machines, storage, and networks on demand.',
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
                'is_correct' => 1,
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
                'option_text' => 'SaaS',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'DaaS',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'In cloud computing, "SaaS" stands for:',
            'answer' => 'd',
            'explanation' => 'Topic: Cloud Computing. Software as a Service (SaaS) allows users to connect to and use cloud-based apps over the Internet, such as Microsoft 365 or Gmail.',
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
                'option_text' => 'System as a Service',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Security as a Service',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Storage as a Service',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Software as a Service',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is the main purpose of "Configuration Management" in software development?',
            'answer' => 'b',
            'explanation' => 'Topic: Software Engineering. It involves tracking and controlling changes in the software, ensuring that the current state of the system is known and reproducible.',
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
                'option_text' => 'Designing the user interface',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Tracking and controlling changes to the code',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Hiring new developers',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Writing user manuals',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'A "Primary Key" must contain values that are:',
            'answer' => 'a',
            'explanation' => 'Topic: Database Management. A primary key must be unique for every record and cannot contain NULL values, ensuring each row can be identified precisely.',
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
                'option_text' => 'Unique and not null',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Duplicate and numeric',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Encrypted and hidden',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Long and descriptive',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is "Spyware"?',
            'answer' => 'c',
            'explanation' => 'Topic: Computer Security. Spyware is malicious software that gathers information about a person or organization and sends it to another entity without the user\\\'s knowledge.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Computer Security'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Software that speeds up the computer',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'A hardware diagnostic tool',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Malware that monitors user activity',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'A type of internet browser',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which protocol is used to transfer files between a client and a server on a computer network?',
            'answer' => 'b',
            'explanation' => 'Topic: Networking. FTP (File Transfer Protocol) is a standard network protocol used for the transfer of computer files between a client and server on a network.',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Networking'],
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
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'SMTP',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'SSH',
                'is_correct' => 0,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'What is "Plagiarism" in the context of IT and academia?',
            'answer' => 'd',
            'explanation' => 'Topic: IT Ethics. Plagiarism is the practice of taking someone else\\\'s work or ideas (including code) and passing them off as one\\\'s own without proper attribution.',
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
                'option_text' => 'Sharing open-source code',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Backing up your own data',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Buying a software license',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Presenting others\\\' work as your own',
                'is_correct' => 1,
            ],
        ]);

        $qId = DB::table('questions')->insertGetId([
            'exam_id' => '6',
            'question_text' => 'Which number system is the fundamental language used by computer hardware?',
            'answer' => 'a',
            'explanation' => 'Topic: Digital Logic/Fundamentals. Binary (Base-2) is used because computer circuits are made of transistors that have only two states: On (1) or Off (0).',
            'question_type' => 'multiple_choice',
            'points' => '1',
            'created_by' => 1,
            'topic_id' => $topicIds['Digital Logic/Fundamentals'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('question_options')->insertOrIgnore([
            [
                'question_id' => $qId,
                'option_label' => 'a',
                'option_text' => 'Binary',
                'is_correct' => 1,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'b',
                'option_text' => 'Decimal',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'c',
                'option_text' => 'Hexadecimal',
                'is_correct' => 0,
            ],
            [
                'question_id' => $qId,
                'option_label' => 'd',
                'option_text' => 'Octal',
                'is_correct' => 0,
            ],
        ]);

    }
}
