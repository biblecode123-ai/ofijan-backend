<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class ITBedExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10009;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'IT Bed Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 7,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which of the following is a type of cyberattack that involves tricking users into revealing sensitive information?', 'answer' => 'Phishing', 'explanation' => 'Phishing is a social engineering attack used to steal user data, including login credentials and credit card numbers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Denial of Service (DoS)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Phishing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'SQL Injection', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Man-in-the-Middle', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary purpose of a Router in a network?', 'answer' => 'To connect different networks and route traffic', 'explanation' => 'Routers direct data packets between different networks (routing), ensuring information reaches the correct destination IP address.',
                'options' => [
                    ['label' => 'a', 'text' => 'To provide wireless signals', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To convert digital signals to analog', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To connect different networks and route traffic', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'To act as a firewall only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Object-Oriented Programming, what is "Inheritance"?', 'answer' => 'The ability of a class to derive properties from another class', 'explanation' => 'Inheritance allows a new class (subclass) to absorb the fields and methods of an existing class (superclass), promoting code reusability.',
                'options' => [
                    ['label' => 'a', 'text' => 'The ability of a class to derive properties from another class', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hiding the internal details of an object', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Defining multiple methods with the same name', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The process of creating an instance of a class', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure?', 'answer' => 'TRUNCATE', 'explanation' => 'TRUNCATE removes all rows from a table, whereas DROP deletes the entire table structure and data.',
                'options' => [
                    ['label' => 'a', 'text' => 'DELETE TABLE', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'REMOVE', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'DROP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'TRUNCATE', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which phase of the SDLC involves fixing bugs and updating the system after it is deployed?', 'answer' => 'Maintenance', 'explanation' => 'The Maintenance phase is the final stage where the system is monitored, repaired, and enhanced over time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Design', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Implementation', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Maintenance', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Analysis', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a "Volatile" memory?', 'answer' => 'RAM', 'explanation' => 'RAM (Random Access Memory) is volatile because it loses its stored data when the power is turned off.',
                'options' => [
                    ['label' => 'a', 'text' => 'RAM', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'ROM', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hard Disk', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Flash Drive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In HTML, which tag is used to create a hyperlink?', 'answer' => '', 'explanation' => 'The  (anchor) tag is used to define a link from one page to another.',
                'options' => [
                    ['label' => 'a', 'text' => '', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a characteristic of "Black Box" testing?', 'answer' => 'Testing without knowledge of internal source code', 'explanation' => 'Black box testing focuses on the functional requirements (inputs and outputs) without knowledge of the internal code structure.',
                'options' => [
                    ['label' => 'a', 'text' => 'Testing the internal logic of the code', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Testing performed by the developers only', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Testing without knowledge of internal source code', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Testing individual units of code', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the default port number for HTTP?', 'answer' => '80', 'explanation' => 'Port 80 is the standard port for unencrypted web traffic (HTTP), while Port 443 is used for HTTPS.',
                'options' => [
                    ['label' => 'a', 'text' => '80', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '21', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '443', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '25', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What does ACID stand for in database transactions?', 'answer' => 'Atomicity, Consistency, Isolation, Durability', 'explanation' => 'ACID stands for Atomicity, Consistency, Isolation, and Durability, ensuring reliable database transactions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Access, Control, Integrity, Delivery', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Atomicity, Consistency, Isolation, Durability', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Authentication, Cipher, Identity, Data', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Algorithm, Computation, Input, Design', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is the largest network in the geographic coverage of services?', 'answer' => 'WAN', 'explanation' => 'WAN (Wide Area Network) covers large geographic areas such as cities, countries, or even the entire world.',
                'options' => [
                    ['label' => 'a', 'text' => 'LAN', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'WLAN', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'WAN', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'PAN', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about PHP language?', 'answer' => 'It is a client-side scripting language', 'explanation' => 'PHP is a server-side scripting language, not a client-side language like JavaScript.',
                'options' => [
                    ['label' => 'a', 'text' => 'It can encrypt data and restrict users to access website pages', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It can collect data from form, and it can send and receive cookies', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It can handle connecting to the database and communicating with it', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is a client-side scripting language', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which transaction property states that "a transaction should not be interfered with by any other transactions executing concurrently"?', 'answer' => 'Isolation', 'explanation' => 'Isolation ensures that concurrent execution of transactions leaves the database in the same state as if they were executed sequentially.',
                'options' => [
                    ['label' => 'a', 'text' => 'Isolation', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Durability', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Atomicity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Consistency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is Count Controlled loop in Visual Basic programming?', 'answer' => 'For...Next Loop', 'explanation' => 'The For...Next loop is used when the number of iterations is known beforehand (count-controlled).',
                'options' => [
                    ['label' => 'a', 'text' => 'For...Next Loop', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Do Loop', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Do while Loop', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nested Loop', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The purpose of analysis in system analysis and design is?', 'answer' => 'To determine what information are needed to support objectives and functions of the organization', 'explanation' => 'The analysis phase focuses on understanding the business needs and determining the information requirements to support organization functions.',
                'options' => [
                    ['label' => 'a', 'text' => 'To determine what information are needed to support objectives and functions of the organization', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To translate the software design into source code', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To transform requirements into a structure that is suitable for implementation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To ensure that the developed system functions according to its requirements', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is belonging to the levels of psychomotor domain?', 'answer' => 'Integration', 'explanation' => 'Integration (sometimes referred to as Articulation in Simpson’s or Dave’s taxonomy) is a level of the psychomotor domain involving manual or physical skills.',
                'options' => [
                    ['label' => 'a', 'text' => 'Integration', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Organization', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Application', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Responding', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is cardinality of a relationship in database?', 'answer' => 'Number of instances participating or associated with a single instance from an entity', 'explanation' => 'Cardinality defines the numerical attributes of the relationship between two entities (e.g., one-to-one, one-to-many).',
                'options' => [
                    ['label' => 'a', 'text' => 'Number of instances participating or associated with a single instance from an entity', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The numbers of associated relation in a database', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The total numbers of records in a relation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The numbers of attributes in a relation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is an example of Asymmetric Key Algorithm?', 'answer' => 'RSA', 'explanation' => 'RSA is a widely used asymmetric (public-key) algorithm. Caesar and Playfair are symmetric/classical ciphers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Classical', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Caesar', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'RSA', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Playfair', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '__ layer corrects errors which can occur at the physical layer.', 'answer' => 'Data Link', 'explanation' => 'The Data Link layer is responsible for node-to-node data transfer and error detection/correction from the physical layer.',
                'options' => [
                    ['label' => 'a', 'text' => 'Presentation', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Network', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Session Layer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data Link', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Copies of data may be stored at multiple sites for better availability, performance, and reliability. This distributed database concept is called?', 'answer' => 'Replication', 'explanation' => 'Replication is the process of storing the same data on multiple storage devices or servers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Integration', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Replication', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Fragmentation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Duplication', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '____ used to measure the maximum data transfer rate of a network in an organization?', 'answer' => 'Bandwidth', 'explanation' => 'Bandwidth refers to the maximum capacity of a wired or wireless communications link to transmit data over a network connection in a given amount of time.',
                'options' => [
                    ['label' => 'a', 'text' => 'Packet size', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bandwidth', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Speed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Frequency', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What type of possible Color arrangement by using one side of Cable (side_B in RJ-45) is required during in the rollover cabling?', 'answer' => 'H>G>F>E>D>C>B>A', 'explanation' => 'In a rollover cable, the pinouts are completely reversed. If Side A is A-B-C-D-E-F-G-H, Side B must be H-G-F-E-D-C-B-A.',
                'options' => [
                    ['label' => 'a', 'text' => 'H>G>F>D>E>A>B>C', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'H>G>E>F>D>C>B>A', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A>B>C>D>E>F>G>H', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'H>G>F>E>D>C>B>A', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which software testing type bring together all of the modules that a program comprises?', 'answer' => 'Integration testing', 'explanation' => 'Integration testing is the phase in software testing in which individual software modules are combined and tested as a group.',
                'options' => [
                    ['label' => 'a', 'text' => 'Integration testing', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Unit testing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Stub testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select the wrong statement from the given alternatives below?', 'answer' => 'Tuple is another name of a field', 'explanation' => 'A Tuple is another name for a record or a row, whereas a "field" is another name for an attribute or a column.',
                'options' => [
                    ['label' => 'a', 'text' => 'Relation is a table with rows and columns', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Domain is a set of allowable values for one or more attributes', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Attribute is a named column of a relation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tuple is another name of a field', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A constraint that state "No value of the attribute should be beyond the allowable limits" is called?', 'answer' => 'Domain Integrity', 'explanation' => 'Domain integrity specifies the set of data values that are valid for a column and determines whether null values are allowed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Referential Integrity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Entity Integrity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Enterprise Integrity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Domain Integrity', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the error of the following program segment? int[] b = new int[10]; for (int i = 0; i', 'answer' => 'Referencing an array element outside the bounds', 'explanation' => 'The loop uses "',
                'options' => [
                    ['label' => 'a', 'text' => 'Referencing an array element outside the bounds', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Array initialization is not correct', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Array assignment is not correct', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'No error', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true about Remark in VB Programming?', 'answer' => 'Remark statements are non-executable.', 'explanation' => 'Remarks (comments) are non-executable statements used to document code for humans and are ignored by the compiler.',
                'options' => [
                    ['label' => 'a', 'text' => '// used for single line remark', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Remark is useful for small program', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Remark statements are non-executable.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A Remark is only read by Machines', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not the property of relational database?', 'answer' => 'Each tuple in a relation should not be unique', 'explanation' => 'In a formal relation, every tuple (row) must be unique to ensure data integrity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Each column has a distinct name', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Each tuple in a relation should not be unique', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The values of an attribute are all from the same domain', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Each cell of a relation contains exactly one single value', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which skill is not such important for a project manager to manage information technology projects?', 'answer' => 'Mathematical skill', 'explanation' => 'While helpful, advanced mathematical skill is generally less critical for a PM than leadership, technical understanding, and management skills.',
                'options' => [
                    ['label' => 'a', 'text' => 'Mathematical skill', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Leadership skill', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Technical skill', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Management skill', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is true about action research?', 'answer' => 'It is done by the actual practitioners of the problem', 'explanation' => 'Action research is characterized by being conducted by the practitioners (like teachers or developers) to solve their own professional problems.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is done by the actual practitioners of the problem', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It is regress and highly procedural', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is done in a group form but not at individual level', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is a two-step spiral process that includes planning and fact-finding.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'One end-point of a two-way communication link between two programs or process running on the network is called?', 'answer' => 'Socket', 'explanation' => 'A socket is an endpoint in a communication flow between two processes over a network.',
                'options' => [
                    ['label' => 'a', 'text' => 'Port', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Socket', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Client-server', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'TCP/IP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'I feel that a blackboard is an instructional technology if and only if:', 'answer' => 'Contents are printed/written on it', 'explanation' => 'Technology becomes "instructional" when it is used to deliver or organize content for learning purposes.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is available in the classroom', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Contents are printed/written on it', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Chalk is available around it.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'its color is black', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following network devices is used to transmit packets to their destinations by charting a path through the sea of interconnected networking devices using different network topologies?', 'answer' => 'Router', 'explanation' => 'Routers operate at the Network Layer (Layer 3) and use routing tables to determine the best path for data packets.',
                'options' => [
                    ['label' => 'a', 'text' => 'Switch', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Repeater', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Bridge', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Router', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one refers the identification of the major parts of the curriculum plan?', 'answer' => 'Curriculum design', 'explanation' => 'Curriculum design refers to the deliberate organization of curriculum parts to facilitate learning.',
                'options' => [
                    ['label' => 'a', 'text' => 'Curriculum type', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Curriculum design', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Curriculum evaluation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Curriculum development', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is a curriculum type that the learner has no option but to study the prescribed course or subjects?', 'answer' => 'Core curriculum', 'explanation' => 'Core curriculum consists of a set of courses that are considered essential for all students.',
                'options' => [
                    ['label' => 'a', 'text' => 'Actual Curriculum', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Formal curriculum', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Informal curriculum', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Core curriculum', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is Constructive Cost Model (COCOMO) in project management?', 'answer' => 'It is an automated software estimation model to estimate project costs', 'explanation' => 'COCOMO is an algorithmic software cost estimation model that uses a regression formula based on historical data.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a graphical technique used in planning and controlling projects', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is a technique that used to calculate the expected time for a particular task', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is a method to show project tasks and their interrelationships', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is an automated software estimation model to estimate project costs', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following command is use to show the OSPF operation on the interfaces?', 'answer' => 'router#show ip ospf interface', 'explanation' => 'The "show ip ospf interface" command provides OSPF-specific information on a per-interface basis.',
                'options' => [
                    ['label' => 'a', 'text' => 'router#show ip ospf interface', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'router#show ip ospf events', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'router#show ip ospf database', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'router#show ip ospf', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is true about symmetric Key Algorithms?', 'answer' => 'The sender and receiver use the shared or single key.', 'explanation' => 'Symmetric encryption uses the same (shared) key for both encryption and decryption.',
                'options' => [
                    ['label' => 'a', 'text' => 'The Sender uses the private Key to encrypt whereas the receiver uses Public decrypt', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The Sender uses the Public Key to encrypt whereas the receiver uses private decrypt', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The sender and receiver use both Private and Public keys', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The sender and receiver use the shared or single key.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following activity cannot be carried out during project execution?', 'answer' => 'Describing Project Scope, Alternatives, and Feasibility', 'explanation' => 'Describing scope and feasibility are part of the initiation and planning phases, which occur before execution begins.',
                'options' => [
                    ['label' => 'a', 'text' => 'Communicating the Project Status', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Managing Changes to the Baseline Project Plan', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Monitoring Project Progress against the Baseline Project Plan', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Describing Project Scope, Alternatives, and Feasibility', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following tag used to embed JavaScript in HTML document?', 'answer' => '', 'explanation' => 'The  tag is the standard HTML element used to define or reference executable client-side scripts.',
                'options' => [
                    ['label' => 'a', 'text' => '', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In a mobile user interface allowing users to make mistakes and giving them the opportunity to revoke changes refers to?', 'answer' => 'Tolerance', 'explanation' => 'Tolerance in UI design refers to the ability of the interface to prevent errors or allow users to easily recover from them.',
                'options' => [
                    ['label' => 'a', 'text' => 'Uniqueness', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Gestures', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Consistency', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tolerance', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The java database connectivity (JDBC) application program interface (API) that provides communication with database is called?', 'answer' => 'Driver', 'explanation' => 'The JDBC Driver is a software component enabling a Java application to interact with a database.',
                'options' => [
                    ['label' => 'a', 'text' => 'Connection', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'ResultSet', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Driver', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Statement', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What questions Metaphysics deals with about?', 'answer' => 'The nature of reality.', 'explanation' => 'Metaphysics is the branch of philosophy that examines the fundamental nature of reality and existence.',
                'options' => [
                    ['label' => 'a', 'text' => 'Self-indulgence', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The nature of reality.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The meaning of life.', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The nature and connecting with the earth.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statements does not go in favor of the individual aims of education?', 'answer' => 'Society is supreme and all individuals are only parts of it.', 'explanation' => 'Individual aims focus on personal growth; the idea that "Society is supreme" aligns with social aims rather than individual ones.',
                'options' => [
                    ['label' => 'a', 'text' => 'The individual is an asset to the society; his development and growth are necessary', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Every individual is unique; development of his potentialities is essential,', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The society is strong if the individual is strong,', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Society is supreme and all individuals are only parts of it.', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Application of principles of sociology to education is known as.', 'answer' => 'Educational Sociology.', 'explanation' => 'Educational sociology is the study of how social institutions and individual experiences affect education and its outcomes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Social Science of Education', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Social foundation of Education.', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Educational Sociology.', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Sociology of Education.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is Primary Partition?', 'answer' => 'Active Partition used to boot the system', 'explanation' => 'A primary partition is a partition that can be used to boot an operating system.',
                'options' => [
                    ['label' => 'a', 'text' => 'Active Partition used to boot the system', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'formatted Partitions which cannot be for any file system', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'used to organize files and folders on the hard disk', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'unallocated space on the hard disk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If teacher Mohamed reports the assumptions/data as he observes without making certain analysis/interpretation, what levels of reflection that teacher Mohamed does?', 'answer' => 'Technical reflection', 'explanation' => 'Technical reflection focuses on the routine reporting of events and behaviors without deeper analysis of the underlying causes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Procedural reflection', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Critical reflection', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reflection before the action', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Technical reflection', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is not true about Power-On Self-Test (POST)', 'answer' => 'It is a Microsoft Diagnostics (MSD) program to detect software errors', 'explanation' => 'POST is a built-in firmware (BIOS/UEFI) routine, not a Microsoft Diagnostics (MSD) program.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a Microsoft Diagnostics (MSD) program to detect software errors', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It cannot indicate whether there is a problem with the hard disk', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It detects and tests major hardware components', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It is a software diagnostic tool to identify software problem', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Good mobile user interface cannot be characterized by?', 'answer' => 'how it is complex and hard to use', 'explanation' => 'Complexity and difficulty to use are traits of poor UI design, not good UI design.',
                'options' => [
                    ['label' => 'a', 'text' => 'how it is complex and hard to use', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'How easy it is to use a certain user interface', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'How fast information can be input through the user interface', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'How fast the user can process the information coming back from the system', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following MySQL command is used to view only Student with ID Number ET00123/13 from Table student?', 'answer' => 'SELECT * FROM Student WHERE ID=\'ET00123/13\';', 'explanation' => 'The SELECT statement combined with the WHERE clause is used to filter records based on specific criteria.',
                'options' => [
                    ['label' => 'a', 'text' => 'View * FROM Student WHERE ID=\'ET00123/13\';', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'View * FROM Student;', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'SELECT * FROM Student;', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'SELECT * FROM Student WHERE ID=\'ET00123/13\';', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A part of the hard disk that the operating system uses as temporary storage is?', 'answer' => 'Virtual memory', 'explanation' => 'Virtual memory uses a portion of the hard drive (page file/swap space) to simulate additional RAM.',
                'options' => [
                    ['label' => 'a', 'text' => 'Virtual memory', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Read-only memory', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cache Memory', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'physical memory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following tag is used to create links with different HTML pages?', 'answer' => '', 'explanation' => 'The  (anchor) tag is used with the href attribute to create hyperlinks.',
                'options' => [
                    ['label' => 'a', 'text' => '', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following command used for canceling privileges?', 'answer' => 'REVOKE', 'explanation' => 'The REVOKE command is used in SQL to remove permissions previously granted to users.',
                'options' => [
                    ['label' => 'a', 'text' => 'CANCEL', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'GRANT', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'GIVE', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'REVOKE', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following statements is not correct about an array?', 'answer' => 'An array can store many different types of values', 'explanation' => 'In most typed languages (like Java or C++), arrays are homogeneous, meaning they can only store one type of value.',
                'options' => [
                    ['label' => 'a', 'text' => 'An array is a group of variables that all have the same type', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The first element in every array has index zero', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'An index must be a nonnegative integer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'An array can store many different types of values', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following is false about Active directory (AD)?', 'answer' => 'AD is a directory service developed by GNU', 'explanation' => 'Active Directory is a proprietary directory service developed by Microsoft, not GNU.',
                'options' => [
                    ['label' => 'a', 'text' => 'AD uses LDAP versions 2.0 and 3.0', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'AD-Domain Services is called a domain controller', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'AD is a directory service developed by GNU', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'AD checks password and determines whether the user is a system administrator or not', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Host command in Linux is used for:_______?', 'answer' => 'To check and display information on domain', 'explanation' => 'The host command is a DNS lookup utility used to find the IP address of a domain or vice versa.',
                'options' => [
                    ['label' => 'a', 'text' => 'To check host is alive', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To check and display information on domain', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To check packet flow', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To check local machine', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'If your computer will take a long time to open applications and requests, then what will be the cause of this issue?', 'answer' => 'Hard disk problem or an incorrect/loose connection', 'explanation' => 'Slow application loading is often caused by a failing hard drive or poor data cable connections.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hard disk problem or an incorrect/loose connection', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The memory modules has failed', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A power supply is malfunctioning', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The motherboard or the CPU is not functioning', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is focused on interpreting, analyzing, and evaluating information so as to guide thoughts, beliefs and actions?', 'answer' => 'Reflective thinking aspects', 'explanation' => 'Reflective thinking involves the active and careful consideration of beliefs or knowledge.',
                'options' => [
                    ['label' => 'a', 'text' => 'Thinking to recall things as it is.', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Thinking for Procedural aspects', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reflective thinking aspects', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Thinking for technical aspects', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which is not true about projects', 'answer' => 'It is a teacher-centered activity', 'explanation' => 'Educational projects are learner-centered or student-centered activities, not teacher-centered.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a purposeful activity', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It proceeds in a social environment', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is a teacher-centered activity', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It is accomplished in real life', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___ refers to the management of one or more hardware and software systems.', 'answer' => 'System Administration', 'explanation' => 'System Administration is the field of work in which someone manages a computer system and its resources.',
                'options' => [
                    ['label' => 'a', 'text' => 'System Administration', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'System Administrator', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Network Administrator', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Network Administration', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one works for mental operations of students so as to realize appropriate learning?', 'answer' => 'Learning experiences', 'explanation' => 'Learning experiences are the interactions and activities that trigger mental operations leading to learning.',
                'options' => [
                    ['label' => 'a', 'text' => 'Curriculum implementations', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'objectives', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Learning experiences', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Content', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A majority of computer problems are a result of failure of what?', 'answer' => 'Hard drive', 'explanation' => 'Statistically, mechanical drives (Hard Drives) have higher failure rates than solid-state electronics like motherboards or RAM.',
                'options' => [
                    ['label' => 'a', 'text' => 'Power supply', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Motherboard', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hard drive', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Random access memory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Select the Odd?', 'answer' => 'STP', 'explanation' => 'OSPF, RIP, and BGP are Routing Protocols (Layer 3). STP (Spanning Tree Protocol) is a Switching Protocol (Layer 2).',
                'options' => [
                    ['label' => 'a', 'text' => 'OSPF', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'STP', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'RIP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'BGP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The final phase of the SDLC, in which an information system is systematically repaired and improved, is called?', 'answer' => 'System Maintenance', 'explanation' => 'System Maintenance is the ongoing phase after deployment where bugs are fixed and improvements are made.',
                'options' => [
                    ['label' => 'a', 'text' => 'System Maintenance', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'System analysis', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'System planning', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System design', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following MySQL Query is used to insert data from VB GUI Form to the table STUDENT?', 'answer' => 'Insert into STUDENT (fullame, ID, Dept) VALUES (\'\' & TextBox1.Text & ...)', 'explanation' => 'Option C follows the correct INSERT INTO syntax with the VALUES keyword and proper VB string concatenation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Insert into STUDENT values(\'\' & TextBox1.Text & ...)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Insert into STUDENT (fullame, ID, Dept)(\'\' & TextBox1.Text & ...)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Insert into STUDENT (fullame, ID, Dept) VALUES (\'\' & TextBox1.Text & ...)', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Insert STUDENT values(\'\' & TextBox1.Text & ...)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'HTTPS is ___?', 'answer' => 'It is the secured HTTP and useful financial industry', 'explanation' => 'HTTPS (Hypertext Transfer Protocol Secure) provides encrypted communication and is essential for financial and sensitive data.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is not important for the web programming', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It use the port number 8080', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is the secured HTTP and useful financial industry', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It is the same as HTTP.', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is database schema?', 'answer' => 'It is the description of a database', 'explanation' => 'A schema is the formal description or structure of the entire database, defining how data is organized.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a collection of logically related data', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It is an interface that used to interact with the DBMS', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is the description of a database', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'It is a named, two-dimensional table of data', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following does not influence the process of education?', 'answer' => 'The interest of the school Principal', 'explanation' => 'While a Principal manages a school, the broader "process of education" is driven by social, political, and cultural structures.',
                'options' => [
                    ['label' => 'a', 'text' => 'Political organization of the society', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The culture of the society and its social institutions', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The interest of the school Principal', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Social class structures', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following command used to retrieve data form the stored database file?', 'answer' => 'SELECT', 'explanation' => 'The SELECT statement is the primary DML command used to query or retrieve data from a database.',
                'options' => [
                    ['label' => 'a', 'text' => 'CREATE', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'SELECT', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'GRANT', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'ALTER', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not the characteristics of student-centered approach', 'answer' => 'A quiet classroom and passive role of students', 'explanation' => 'Student-centered learning is active and noisy; a "quiet classroom and passive role" describes a teacher-centered approach.',
                'options' => [
                    ['label' => 'a', 'text' => 'Shifting leadership roles from the teacher to the students', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A quiet classroom and passive role of students', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Maximum students\' participation in decision making', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The presence of interactions among students', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following Java keyword is used to declare an exception?', 'answer' => 'throws', 'explanation' => 'The "throws" keyword is used in a method signature to declare that the method might throw specific exceptions.',
                'options' => [
                    ['label' => 'a', 'text' => 'catch', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'throws', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'finally', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'void', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the application of manifest file in the context of mobile application?', 'answer' => 'A glue that pulls various elements together', 'explanation' => 'The manifest file (e.g., AndroidManifest.xml) acts as the glue that defines components, permissions, and app structure.',
                'options' => [
                    ['label' => 'a', 'text' => 'A method to connect to a database', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A module used to add multimedia files', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A glue that pulls various elements together', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A technique to design the user interface', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one is the correct HTML tag that used to run the lists in below? (1. Cyber Security...)', 'answer' => '...', 'explanation' => 'An ordered list  is used for numbered sequences, with  for individual items.',
                'options' => [
                    ['label' => 'a', 'text' => '...', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '...', 'is_correct' => 1],
                    ['label' => 'c', 'text' => '...', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '...', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is the reason to have objectives in a lesson plan?', 'answer' => 'Objectives shows the attainment of lesson', 'explanation' => 'Objectives serve as benchmarks to show if the intended learning or "attainment" of the lesson has been reached.',
                'options' => [
                    ['label' => 'a', 'text' => 'Objectives provide ideas about topic of past lesson', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Objectives ensure the lesson overall course standards', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Objectives shows the attainment of lesson', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Objectives help to excite students', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following Keyword is used to declare Variables in VB at local or block level?', 'answer' => 'Dim', 'explanation' => 'The "Dim" (Dimension) keyword is the standard way to declare local variables in Visual Basic.',
                'options' => [
                    ['label' => 'a', 'text' => 'Const', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Public', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Dim', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Private', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'ABC Company has daily transactions... Data must be secured and free from man-made and natural attacks. What solution is advisable?', 'answer' => 'Handling daily/weekly Backups', 'explanation' => 'To protect against natural attacks (like fires/floods) and man-made issues, regular backups are the primary defense for data recovery.',
                'options' => [
                    ['label' => 'a', 'text' => 'Handling Printed document', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Handling daily/weekly Backups', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Locking systems with good password', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Establishing Task force to monitor physical security', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is not the advantage of object oriented programming?', 'answer' => 'Lesser extensibility', 'explanation' => 'Lesser extensibility is a disadvantage; OOP is actually designed for high extensibility through inheritance and polymorphism.',
                'options' => [
                    ['label' => 'a', 'text' => 'Robust to eliminate error-prone situations', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Lesser extensibility', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Reuse to build more reliable and effective systems', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Portable and having no implementation dependent', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The purpose of implementation or coding in project management is?', 'answer' => 'To translate the software design into source code', 'explanation' => 'The implementation phase is specifically where the software design is translated into executable source code.',
                'options' => [
                    ['label' => 'a', 'text' => 'To convert logical design into conceptual design', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To install and operate the developed information system', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To translate the software design into source code', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'To transform the requirements specified in the SRS document into a structure', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The name that programmers give to classes, methods, and variables is called?', 'answer' => 'Identifiers', 'explanation' => 'Identifiers are user-defined names for various programmable elements like variables and functions.',
                'options' => [
                    ['label' => 'a', 'text' => 'Key words', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data types', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Identifiers', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Class', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The key difference between structured and object oriented Paradigm is that?', 'answer' => 'In object oriented approach, system is defined as a collection of interacting objects', 'explanation' => 'The core of OOP is viewing a system as a set of objects that interact with each other to perform tasks.',
                'options' => [
                    ['label' => 'a', 'text' => 'In structured approach applications is developed in which data is separated from behavior', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'In object oriented approach, system is defined as a collection of interacting objects', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'In object oriented approach, systems is developed based on data or processes rather than objects', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'In structured approach, a system be separated into data and functions', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Identify from the following group of action verbs that are not used to write specific educational objectives.', 'answer' => 'understand, appreciate, admire and know', 'explanation' => 'Action verbs must be observable and measurable. Verbs like "understand" or "know" are internal mental states and difficult to measure directly.',
                'options' => [
                    ['label' => 'a', 'text' => 'understand, appreciate, admire and know', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'explains, discuss, identify, debate and measure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'participate, perform, practice and express', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'write, list, select and arrange', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following is a proprietary cryptographic network tool for secure data communication between two networked computers?', 'answer' => 'SSH', 'explanation' => 'SSH (Secure Shell) provides a secure, encrypted channel over an unsecure network, protecting data communication.',
                'options' => [
                    ['label' => 'a', 'text' => 'Firewall', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'SSH', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Proxy', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Telnet', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The developed mobile applications can be launched to users in the following ways except?', 'answer' => 'Microsoft cloud service', 'explanation' => 'While Microsoft offers cloud services (Azure), the primary "launch" or distribution points for mobile apps are App Stores (Apple, Google, Amazon).',
                'options' => [
                    ['label' => 'a', 'text' => 'Microsoft cloud service', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Apple AppStore', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Google Play Store', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Amazone AppStore', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following statement is not true?', 'answer' => 'r1(X); w1(X); r2(X); r1(Y); w2(X); w1(Y); a1; a2; this schedule is not recoverable schedule', 'explanation' => 'Option C represents a conflict-serializable schedule. In database theory, if a schedule is serializable, it is considered correct and recoverable in this context.',
                'options' => [
                    ['label' => 'a', 'text' => 'A schedule is serializable if it is equivalent to some serial schedule', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A Serial schedule is serializable', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'r1(X); w1(X); r2(X); r1(Y); w2(X); w1(Y); a1; a2; this schedule is not recoverable schedule', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Concurrent execution of transactions improves throughput and system utilization', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Films, filmstrips, television, video, multimedia can be named as:', 'answer' => 'Audiovisual media', 'explanation' => 'These media types combine both sound (audio) and visual elements, classifying them as Audiovisual media.',
                'options' => [
                    ['label' => 'a', 'text' => 'Audiovisual media', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Print media', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Static /display media', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Locally prepared media', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following cisco’s router command is used to assign name GC to the router?', 'answer' => 'Hostname GC', 'explanation' => 'The correct syntax in Cisco IOS global configuration mode is "hostname [name]".',
                'options' => [
                    ['label' => 'a', 'text' => 'Hostname GC', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Name GC', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Host GC', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Host name GC', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => '___ is a network security device that monitors incoming and outgoing network traffic and permits or blocks data packets based on a set of security rules.', 'answer' => 'Firewall', 'explanation' => 'A firewall acts as a barrier, filtering traffic based on predefined security rules.',
                'options' => [
                    ['label' => 'a', 'text' => 'Telnet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'VPN', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Firewall', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'SSH', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following PHP Programming is used to find the length of a string?', 'answer' => 'strlen example', 'explanation' => 'The strlen() function in PHP is specifically designed to return the length of a given string.',
                'options' => [
                    ['label' => 'a', 'text' => 'strpos example', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'strlen example', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'strrev example', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'No PHP code', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which one of the following loop will always execute the block of code once, it will then check the condition, and repeat the loop while the specified condition is true in PHP programming', 'answer' => 'Do... while', 'explanation' => 'A "do...while" loop is an exit-controlled loop, ensuring the code block runs at least once before the condition is evaluated.',
                'options' => [
                    ['label' => 'a', 'text' => 'For', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'For each', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'While', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Do... while', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which one of the following routing protocol is used to connect two autonomous systems?', 'answer' => 'BGP', 'explanation' => 'BGP (Border Gateway Protocol) is the standard Exterior Gateway Protocol (EGP) used to exchange routing information between different autonomous systems.',
                'options' => [
                    ['label' => 'a', 'text' => 'OSPF', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'BGP', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'RIP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'EIGRP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'All of the followings are true about lecture method except', 'answer' => 'It is a non-verbal presentation of a lesson', 'explanation' => 'The lecture method is primarily a verbal presentation where the teacher speaks to the class.',
                'options' => [
                    ['label' => 'a', 'text' => 'It is a non-verbal presentation of a lesson', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'It is time saving and good for large class', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It is appropriate at time of teacher shortage', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Teacher is a role model for students', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The concurrency problem occurs when two transactions that access the same database items have their operations interleaved in a way that makes the value of some database items incorrect during concurrent operation is called?', 'answer' => 'Lost Update Problem', 'explanation' => 'The Lost Update problem occurs when two transactions select the same row and then update the row based on the values originally selected, with the second update overwriting the first.',
                'options' => [
                    ['label' => 'a', 'text' => 'Incorrect Summary Problem', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Unrepeatable Read Problem', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Temporary Update (or Dirty Read) Problem', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Lost Update Problem', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'One of the following is not the benefits of reflection in education.', 'answer' => 'It increases your power of resistant.', 'explanation' => 'While reflection improves teaching quality and confidence, "power of resistant" is not a standard educational outcome of the reflective process.',
                'options' => [
                    ['label' => 'a', 'text' => 'It develops teachers confidence', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It increases your power of resistant.', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'It facilitates your students level of arguments', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'It maintains the standard of teaching', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Alice Want to share data from her own laptop to Bob’s Laptop: Which type of cable is required?', 'answer' => 'Cross Over', 'explanation' => 'A Cross Over cable is used to connect two similar devices (like two laptops) directly without a switch or hub.',
                'options' => [
                    ['label' => 'a', 'text' => 'Console Cable', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Straight Through', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cross Over', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Roll over', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following sequence of project management process phases are stated correctly?', 'answer' => 'Initiating -> Planning -> Executing -> Closing', 'explanation' => 'The standard order is Initiating (starting), Planning (designing), Executing (building), and Closing (finishing).',
                'options' => [
                    ['label' => 'a', 'text' => 'Planning -> Initiating -> Closing -> Executing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Initiating -> Planning -> Closing -> Executing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Planning -> Initiating -> Executing -> Closing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Initiating -> Planning -> Executing -> Closing', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => '___ is the Request and Response Protocol.', 'answer' => 'HTTP', 'explanation' => 'HTTP (Hypertext Transfer Protocol) is the foundational request-response protocol used for data communication on the World Wide Web.',
                'options' => [
                    ['label' => 'a', 'text' => 'SMTP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'URL', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'TCP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'HTTP', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following PHP function is used to search string or character within a string?', 'answer' => 'strpos() function', 'explanation' => 'The strpos() function finds the position of the first occurrence of a substring in a string.',
                'options' => [
                    ['label' => 'a', 'text' => 'strlen() function', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'strcount() function', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'strrev() function', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'strpos() function', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Aster is working as a chief executive secretary... Her computer is dead and not starts at all. What will be your recommended solution?', 'answer' => 'Power supply is malfunctioning', 'explanation' => 'When a computer does not start (no power at all), the first logical step is to check the Power Supply Unit (PSU) and voltages.',
                'options' => [
                    ['label' => 'a', 'text' => 'Motherboard or the CPU is not functioning', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Power supply is malfunctioning', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Replace the old computer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Hard disk is failed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A graphic representation that illustrates the movement of data between external entities, processes and data stores within a system is called?', 'answer' => 'Data-flow diagram', 'explanation' => 'A Data Flow Diagram (DFD) maps out the flow of information for any process or system.',
                'options' => [
                    ['label' => 'a', 'text' => 'Entity-relationship diagram', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Class-diagram', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Sequence diagram', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data-flow diagram', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A type of visibility that enables the members of the class to be accessed by any class is called?', 'answer' => 'Public', 'explanation' => 'The "Public" access modifier allows a class member to be accessed from any other class in the application.',
                'options' => [
                    ['label' => 'a', 'text' => 'Public', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Default', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Private', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Protected', 'is_correct' => 0],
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
