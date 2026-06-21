<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class ITExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10013;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'IT Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 7,
            'total_time' => 120, 'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $questionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        DB::table('questions')->whereIn('id', $questionIds)->delete();

        $questions = [
            [
                'question_text' => 'Which of the following describes the "Bus" topology?', 'answer' => 'All nodes share a single communication line', 'explanation' => 'Topic: Network Topologies. In a bus topology, all nodes are connected to a single central cable (the backbone). If the main cable fails, the entire network goes down.',
                'options' => [
                    ['label' => 'a', 'text' => 'Each node is connected to exactly two other nodes', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'All nodes share a single communication line', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'All nodes connect to a central hub', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Nodes are connected in a hierarchy', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which OSI layer is responsible for translating data into a format the application layer can understand (e.g., encryption/compression)?', 'answer' => 'Presentation Layer', 'explanation' => 'Topic: OSI Model. The Presentation Layer (Layer 6) handles data formatting, translation, encryption, and compression to ensure compatibility between systems.',
                'options' => [
                    ['label' => 'a', 'text' => 'Session Layer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Network Layer', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Application Layer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Presentation Layer', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which SQL command is used to remove all records from a table without deleting the table structure itself?', 'answer' => 'TRUNCATE', 'explanation' => 'Topic: Database Management. TRUNCATE is a DDL command that removes all rows from a table, which is faster than DELETE because it does not log individual row deletions.',
                'options' => [
                    ['label' => 'a', 'text' => 'DROP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'REMOVE', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'TRUNCATE', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'ALTER', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In an Operating System, what is "Virtual Memory"?', 'answer' => 'A technique to use disk space as RAM', 'explanation' => 'Topic: Operating Systems. Virtual memory is a memory management technique that uses hardware and software to allow a computer to compensate for physical memory shortages by temporarily transferring data from RAM to disk storage.',
                'options' => [
                    ['label' => 'a', 'text' => 'A technique to use disk space as RAM', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Physical RAM installed on the motherboard', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Cache memory used by the CPU', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A type of Read-Only Memory', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary goal of the "Requirement Analysis" phase in SDLC?', 'answer' => 'To define system scope and user needs', 'explanation' => 'Topic: Software Engineering. This phase aims to capture and document exactly what the stakeholders need from the system to ensure the final product meets user expectations.',
                'options' => [
                    ['label' => 'a', 'text' => 'To write the code', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To define system scope and user needs', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To perform unit testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To deploy the application', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Java/C++, a "Constructor" is a special method used to:', 'answer' => 'Initialize an object', 'explanation' => 'Topic: Object-Oriented Programming. Constructors are called automatically when an object is created to initialize its state or allocate resources.',
                'options' => [
                    ['label' => 'a', 'text' => 'Destroy an object', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Perform mathematical operations', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Initialize an object', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Call private methods', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which protocol is used by the "ping" command to test network connectivity?', 'answer' => 'ICMP', 'explanation' => 'Topic: Networking Protocols. The Packet Internet Groper (ping) utility uses ICMP (Internet Control Message Protocol) Echo Request and Echo Reply messages.',
                'options' => [
                    ['label' => 'a', 'text' => 'ICMP', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'SMTP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'FTP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'SSH', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main characteristic of a "Circular Linked List"?', 'answer' => 'The last node points to the head', 'explanation' => 'Topic: Data Structures. In a circular linked list, the last node points back to the first node instead of pointing to NULL, creating a continuous loop.',
                'options' => [
                    ['label' => 'a', 'text' => 'Each node has two pointers', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'It uses a stack structure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'It can only be traversed forward', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The last node points to the head', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is "Multitasking" in the context of an Operating System?', 'answer' => 'The CPU executing multiple processes concurrently', 'explanation' => 'Topic: Operating Systems. Multitasking allows multiple processes to share the CPU by switching between them so rapidly that it appears they are running simultaneously.',
                'options' => [
                    ['label' => 'a', 'text' => 'A user performing two tasks', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The CPU executing multiple processes concurrently', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Adding more RAM to a computer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Connecting two monitors to one PC', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a database, "Atomicity" (from ACID properties) ensures that:', 'answer' => 'All parts of a transaction are completed or none at all', 'explanation' => 'Topic: Database Transactions. Atomicity guarantees that a transaction is "all or nothing"—if any part of the transaction fails, the entire transaction is rolled back.',
                'options' => [
                    ['label' => 'a', 'text' => 'All parts of a transaction are completed or none at all', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Data remains consistent after a crash', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Transactions are isolated from each other', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Changes are permanent after completion', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of a "Data Manipulation Language" (DML) command in SQL?', 'answer' => 'INSERT', 'explanation' => 'Topic: Database Management Systems. DML commands (INSERT, UPDATE, DELETE) are used to manage data within objects. CREATE and DROP are DDL (Definition), while GRANT is DCL (Control).',
                'options' => [
                    ['label' => 'a', 'text' => 'CREATE', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'INSERT', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'DROP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'GRANT', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a relational database, a "Primary Key" must be:', 'answer' => 'Unique and non-null', 'explanation' => 'Topic: Database Management Systems. By definition, a primary key constraint ensures that the column contains unique values and does not contain any NULL entries to maintain entity integrity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Repeated in every row', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Optional', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Unique and non-null', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A foreign key only', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which normal form is concerned with removing partial functional dependencies?', 'answer' => '2NF', 'explanation' => 'Topic: Database Management Systems. Second Normal Form (2NF) targets tables where non-prime attributes are only dependent on a part of a composite primary key, moving them to separate tables.',
                'options' => [
                    ['label' => 'a', 'text' => '2NF', 'is_correct' => 1],
                    ['label' => 'b', 'text' => '1NF', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '3NF', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'BCNF', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Software Engineering, the "Waterfall Model" is best described as:', 'answer' => 'Linear and Sequential', 'explanation' => 'Topic: Software Engineering. The Waterfall model is a rigid, linear-sequential life cycle where progress flows downward through phases like requirements, design, and implementation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Iterative and Incremental', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Evolutionary', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Agile-based', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Linear and Sequential', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'The process of finding and fixing errors in software code is called:', 'answer' => 'Debugging', 'explanation' => 'Topic: Software Engineering. While testing discovers the presence of defects, debugging is the specific engineering activity of locating the source of the error and correcting it.',
                'options' => [
                    ['label' => 'a', 'text' => 'Compiling', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Debugging', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Encoding', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Structuring', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which data structure follows the "Last-In, First-Out" (LIFO) principle?', 'answer' => 'Stack', 'explanation' => 'Topic: Data Structures & Algorithms. A Stack is a linear data structure where the last element added (pushed) is the first one to be removed (popped), similar to a stack of plates.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stack', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Queue', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Linked List', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Binary Tree', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the time complexity of a binary search algorithm in the worst case?', 'answer' => 'O(log n)', 'explanation' => 'Topic: Data Structures & Algorithms. Because binary search halves the searchable area with each step, the maximum number of comparisons required for "n" elements is log base 2 of n.',
                'options' => [
                    ['label' => 'a', 'text' => 'O(n)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'O(n^2)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'O(log n)', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'O(1)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which part of the Operating System is responsible for managing CPU scheduling and memory?', 'answer' => 'Kernel', 'explanation' => 'Topic: Operating Systems. The Kernel is the core component of an OS that manages system resources and the communication between hardware and software components.',
                'options' => [
                    ['label' => 'a', 'text' => 'Shell', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Kernel', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'User Interface', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Utility Program', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Deadlock" occurs when:', 'answer' => 'Processes are waiting indefinitely for resources', 'explanation' => 'Topic: Operating Systems. Deadlock is a specific state where two or more processes are unable to proceed because each is waiting for the other to release a resource.',
                'options' => [
                    ['label' => 'a', 'text' => 'The computer reboots', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'RAM is exhausted', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A process finishes early', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Processes are waiting indefinitely for resources', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Object-Oriented Programming, "Inheritance" allows a class to:', 'answer' => 'Acquire properties and methods from another class', 'explanation' => 'Topic: Programming Concepts. Inheritance facilitates code reusability by allowing a child class (subclass) to adopt the attributes and behaviors of a parent class (superclass).',
                'options' => [
                    ['label' => 'a', 'text' => 'Acquire properties and methods from another class', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Hide sensitive data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Prevent other classes from accessing it', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Compile faster', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a key characteristic of "Cloud Computing"?', 'answer' => 'On-demand self-service', 'explanation' => 'Topic: Cloud Computing & Web Tech. On-demand self-service allows users to provision computing capabilities, such as server time and network storage, as needed automatically without requiring human interaction with each service provider.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fixed physical location', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Manual resource allocation only', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'On-demand self-service', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Limited scalability', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In web development, what does the "CSS" acronym stand for?', 'answer' => 'Cascading Style Sheets', 'explanation' => 'Topic: Web Technologies. Cascading Style Sheets (CSS) is a style sheet language used for describing the presentation of a document written in a markup language like HTML.',
                'options' => [
                    ['label' => 'a', 'text' => 'Computer Style Sheets', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Cascading Style Sheets', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Creative Style Systems', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Color Style Sheets', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a common "Symmetric Encryption" algorithm?', 'answer' => 'AES', 'explanation' => 'Topic: Computer Security. AES (Advanced Encryption Standard) is a symmetric-key algorithm, meaning the same key is used for both encryption and decryption.',
                'options' => [
                    ['label' => 'a', 'text' => 'AES', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'RSA', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Diffie-Hellman', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'ECC', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the purpose of a "Firewall" in a network?', 'answer' => 'To prevent unauthorized network access', 'explanation' => 'Topic: Computer Security. A firewall monitors and filters incoming and outgoing network traffic based on an organization\'s previously established security policies to block unauthorized access.',
                'options' => [
                    ['label' => 'a', 'text' => 'To speed up the internet', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To store backup data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To assign IP addresses', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To prevent unauthorized network access', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the Scrum framework, who is responsible for maintaining the "Product Backlog"?', 'answer' => 'Product Owner', 'explanation' => 'Topic: Software Engineering. The Product Owner is responsible for maximizing the value of the product and managing the Product Backlog, including clearly expressing backlog items.',
                'options' => [
                    ['label' => 'a', 'text' => 'Scrum Master', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Product Owner', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Development Team', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Stakeholders', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which protocol is primarily used for secure remote login over a network?', 'answer' => 'SSH', 'explanation' => 'Topic: Computer Networking. SSH (Secure Shell) provides a secure channel over an unsecured network in a client-server architecture, replacing the insecure Telnet.',
                'options' => [
                    ['label' => 'a', 'text' => 'HTTP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'FTP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'SSH', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'SNMP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the "Average Case" time complexity of the Quicksort algorithm?', 'answer' => 'O(n log n)', 'explanation' => 'Topic: Data Structures & Algorithms. While the worst case is O(n^2), the average case for Quicksort is O(n log n), making it very efficient for large datasets.',
                'options' => [
                    ['label' => 'a', 'text' => 'O(n)', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'O(n log n)', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'O(n^2)', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'O(log n)', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Foreign Key" in a database table is used to:', 'answer' => 'Create a relationship between two tables', 'explanation' => 'Topic: Database Management Systems. A foreign key is a column or group of columns used to establish and enforce a link between the data in two tables to maintain referential integrity.',
                'options' => [
                    ['label' => 'a', 'text' => 'Create a relationship between two tables', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Uniquely identify a row', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encrypted data storage', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Speed up search queries', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a technique used to handle "Thrashing" in an OS?', 'answer' => 'Reducing the degree of multiprogramming', 'explanation' => 'Topic: Operating Systems. Thrashing occurs when a system spends more time paging than executing; reducing the degree of multiprogramming helps free up memory for remaining processes.',
                'options' => [
                    ['label' => 'a', 'text' => 'Increasing CPU clock speed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Adding more hard drive space', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Disabling the firewall', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Reducing the degree of multiprogramming', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Object-Oriented Programming, "Polymorphism" allows:', 'answer' => 'One interface to be used for a general class of actions', 'explanation' => 'Topic: Programming Concepts. Polymorphism allows objects of different classes to be treated as objects of a common superclass, specifically through method overriding or overloading.',
                'options' => [
                    ['label' => 'a', 'text' => 'A class to have only one instance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Data to be hidden within a class', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'One interface to be used for a general class of actions', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Variables to be constant', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In the context of networking, what does the "DHCP" protocol provide?', 'answer' => 'Automatic IP address assignment', 'explanation' => 'Topic: Computer Networking. Dynamic Host Configuration Protocol (DHCP) automatically assigns IP addresses and other network configuration parameters to devices on a network.',
                'options' => [
                    ['label' => 'a', 'text' => 'Email encryption', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Automatic IP address assignment', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Web page hosting', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'File compression', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which search algorithm is most efficient for a sorted array?', 'answer' => 'Binary Search', 'explanation' => 'Topic: Data Structures & Algorithms. Binary Search is the most efficient for sorted arrays, with a time complexity of O(log n), compared to Linear Search which is O(n).',
                'options' => [
                    ['label' => 'a', 'text' => 'Linear Search', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Bubble Search', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Binary Search', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Random Search', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a database management system, "Concurrency Control" is used to:', 'answer' => 'Manage simultaneous access to data', 'explanation' => 'Topic: Database Management Systems. It ensures that database transactions are performed concurrently without violating the data integrity of the respective databases.',
                'options' => [
                    ['label' => 'a', 'text' => 'Manage simultaneous access to data', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Back up data to the cloud', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encrypt stored passwords', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Generate visual reports', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which phase of the SDLC involves creating the system blueprint, including user interfaces and data models?', 'answer' => 'Design', 'explanation' => 'Topic: Software Engineering. The Design phase transforms the requirements into a technical representation of the software to be implemented.',
                'options' => [
                    ['label' => 'a', 'text' => 'Testing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Maintenance', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Implementation', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Design', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the purpose of "Interrupts" in an operating system?', 'answer' => 'Alert the CPU to urgent events', 'explanation' => 'Topic: Operating Systems. An interrupt is a signal to the processor emitted by hardware or software indicating an event that needs immediate attention, allowing for efficient multitasking.',
                'options' => [
                    ['label' => 'a', 'text' => 'Shut down the computer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Alert the CPU to urgent events', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increase RAM capacity', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Connect to a printer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Object-Oriented Programming, "Encapsulation" is primarily used to:', 'answer' => 'Restrict access to data members', 'explanation' => 'Topic: Programming Concepts. Encapsulation wraps data and methods into a single unit (class) and restricts direct access to some of the object\'s components to prevent accidental interference.',
                'options' => [
                    ['label' => 'a', 'text' => 'Restrict access to data members', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Create multiple instances of a class', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Improve compilation speed', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Sort data automatically', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What does the "CIA Triad" in information security stand for?', 'answer' => 'Confidentiality, Integrity, Availability', 'explanation' => 'Topic: Computer Security. The CIA Triad stands for Confidentiality, Integrity, and Availability—the three core pillars of information security.',
                'options' => [
                    ['label' => 'a', 'text' => 'Control, Identity, Access', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Central Information Agency', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Confidentiality, Integrity, Availability', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Coding, Integration, Automation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which device is used to connect two different networks together?', 'answer' => 'Router', 'explanation' => 'Topic: Computer Networking. A Router is a Layer 3 device that forwards data packets between computer networks, connecting a local network to the internet or other networks.',
                'options' => [
                    ['label' => 'a', 'text' => 'Hub', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Router', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Switch', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Repeater', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a "Non-linear" data structure?', 'answer' => 'Tree', 'explanation' => 'Topic: Data Structures & Algorithms. Trees and Graphs are non-linear because elements are not arranged in a sequential or linear order, unlike Arrays, Stacks, or Queues.',
                'options' => [
                    ['label' => 'a', 'text' => 'Array', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Stack', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Queue', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tree', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In web development, what is the role of "JavaScript"?', 'answer' => 'Adding interactivity to web pages', 'explanation' => 'Topic: Web Technologies. JavaScript is a scripting language used to create dynamic and interactive content on websites, handling client-side logic.',
                'options' => [
                    ['label' => 'a', 'text' => 'Adding interactivity to web pages', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Structuring the document content', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Defining the visual style', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Managing the physical server hardware', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of testing is performed by end-users in a real-world environment before the software is officially released?', 'answer' => 'Beta Testing', 'explanation' => 'Topic: Software Engineering. Beta Testing is the second phase of software testing in which a sampling of the intended audience tries the product out.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unit Testing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Integration Testing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Beta Testing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Alpha Testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of re-running functional and non-functional tests to ensure that previously developed software still performs after a change is called:', 'answer' => 'Regression Testing', 'explanation' => 'Topic: Software Engineering. Regression testing ensures that new code changes have not adversely affected existing features.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unit Testing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Regression Testing', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Black-box Testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'System Testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In a database, what is the purpose of a "Database Index"?', 'answer' => 'To speed up data retrieval', 'explanation' => 'Topic: Database Management. An index is a data structure that improves the speed of data retrieval operations on a database table at the cost of additional writes and storage space.',
                'options' => [
                    ['label' => 'a', 'text' => 'To speed up data retrieval', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'To encrypt data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To delete duplicate rows', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To reduce the size of the database', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the default subnet mask for a Class B IP address?', 'answer' => '255.255.0.0', 'explanation' => 'Topic: Networking. Class B addresses use the first two octets for the network portion, resulting in a default mask of 255.255.0.0.',
                'options' => [
                    ['label' => 'a', 'text' => '255.0.0.0', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '255.255.255.0', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '255.255.255.255', 'is_correct' => 0],
                    ['label' => 'd', 'text' => '255.255.0.0', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which of the following is a characteristic of "Peer-to-Peer" (P2P) networks?', 'answer' => 'Each node can act as both client and server', 'explanation' => 'Topic: Networking. In P2P networks, every computer has the same status and can act as both a client and a server, sharing resources without a central controller.',
                'options' => [
                    ['label' => 'a', 'text' => 'Requires a central server', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Each node can act as both client and server', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'High security due to central control', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Difficult to scale', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is "Paging" in the context of Operating Systems?', 'answer' => 'A memory management scheme', 'explanation' => 'Topic: Operating Systems. Paging is a memory management scheme that eliminates the need for contiguous allocation of physical memory by dividing memory into fixed-size blocks called pages.',
                'options' => [
                    ['label' => 'a', 'text' => 'A way to format the hard drive', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Deleting temporary files', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'A memory management scheme', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Increasing CPU speed', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which SDLC model is characterized by its "Iterative" and "Incremental" nature, focusing on rapid delivery?', 'answer' => 'Agile Model', 'explanation' => 'Topic: Software Engineering. Agile methodology emphasizes continuous iteration of development and testing throughout the software development lifecycle.',
                'options' => [
                    ['label' => 'a', 'text' => 'Agile Model', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Waterfall Model', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'V-Model', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Big Bang Model', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which sorting algorithm has a worst-case time complexity of O(n^2) and is known for its simplicity?', 'answer' => 'Bubble Sort', 'explanation' => 'Topic: Data Structures & Algorithms. Bubble Sort repeatedly steps through the list, compares adjacent elements and swaps them if they are in the wrong order.',
                'options' => [
                    ['label' => 'a', 'text' => 'Merge Sort', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Quick Sort', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Heap Sort', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Bubble Sort', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A "Trojan Horse" is a type of malware that:', 'answer' => 'Disguises itself as legitimate software', 'explanation' => 'Topic: Computer Security. A Trojan Horse misleads users of its true intent by appearing as a legitimate program but performing malicious actions when executed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Replicates itself across a network', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Disguises itself as legitimate software', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Encrypts files for ransom', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Tracks keystrokes', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Web Technology, what is the primary purpose of the "HTTP" protocol?', 'answer' => 'To transfer data between client and server', 'explanation' => 'Topic: Web Technologies. Hypertext Transfer Protocol (HTTP) is the foundation of data communication for the World Wide Web, used to transfer data between a client and a server.',
                'options' => [
                    ['label' => 'a', 'text' => 'To design web pages', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To host database files', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'To transfer data between client and server', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'To create animations', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a "Physical Security" measure for protecting IT assets?', 'answer' => 'Biometric access control', 'explanation' => 'Topic: Computer Security. Biometric access control (fingerprints, retinal scans) physically restricts entry to server rooms or secure facilities.',
                'options' => [
                    ['label' => 'a', 'text' => 'Anti-virus software', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Firewalls', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Data encryption', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Biometric access control', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'A "DDoS" attack aims to:', 'answer' => 'Make a service unavailable by overwhelming it', 'explanation' => 'Topic: Computer Security. Distributed Denial of Service (DDoS) attacks overwhelm a server or network with traffic from multiple sources to make it unavailable to legitimate users.',
                'options' => [
                    ['label' => 'a', 'text' => 'Make a service unavailable by overwhelming it', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Steal user passwords', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Decrypt sensitive files', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Spread viruses via email', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In IT ethics, "Intellectual Property Rights" (IPR) primarily protect:', 'answer' => 'Original creations of the mind', 'explanation' => 'Topic: Ethics & Professionalism. IPR protects the creations of the mind, such as software code, inventions, and literary works, through copyrights and patents.',
                'options' => [
                    ['label' => 'a', 'text' => 'Physical hardware', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Public domain facts', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Original creations of the mind', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Generic algorithms', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The unauthorized copying and distribution of copyrighted software is known as:', 'answer' => 'Software piracy', 'explanation' => 'Topic: Ethics & Professionalism. Software piracy is the illegal act of duplicating or distributing software without the permission of the copyright holder.',
                'options' => [
                    ['label' => 'a', 'text' => 'Open-source sharing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Software piracy', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Beta testing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Code refactoring', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which document acts as a formal agreement between a service provider and a client regarding service quality?', 'answer' => 'SLA (Service Level Agreement)', 'explanation' => 'Topic: Software Engineering/Management. A Service Level Agreement (SLA) defines the expected level of service, responsibilities, and remedies for non-performance.',
                'options' => [
                    ['label' => 'a', 'text' => 'SLA (Service Level Agreement)', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'SRS (Software Requirements Specification)', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'User Manual', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Code Review Document', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which wireless security protocol is currently considered the most secure for Wi-Fi networks?', 'answer' => 'WPA3', 'explanation' => 'Topic: Computer Networking. WPA3 (Wi-Fi Protected Access 3) provides the latest security enhancements, including better protection against brute-force attacks compared to WPA2.',
                'options' => [
                    ['label' => 'a', 'text' => 'WEP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'WPA', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'WPA2', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'WPA3', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the purpose of a "Database Backup"?', 'answer' => 'To protect against data loss', 'explanation' => 'Topic: Database Management. Backups ensure data availability and recovery in the event of hardware failure, human error, or a cyberattack.',
                'options' => [
                    ['label' => 'a', 'text' => 'To increase disk space', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To protect against data loss', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To speed up SQL queries', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To remove old records', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In project management, the "Critical Path" is:', 'answer' => 'The longest path of planned activities to the end of the project', 'explanation' => 'Topic: Software Engineering/Management. The critical path is the longest sequence of tasks that must be completed on time for the project to finish by its deadline.',
                'options' => [
                    ['label' => 'a', 'text' => 'The easiest task in a project', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The sequence of tasks with the most buffer time', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The longest path of planned activities to the end of the project', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A list of all team members', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of an "Open Source" Operating System?', 'answer' => 'Linux', 'explanation' => 'Topic: Operating Systems. Linux is the most prominent open-source OS, allowing users to view, modify, and distribute its source code freely.',
                'options' => [
                    ['label' => 'a', 'text' => 'Linux', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Windows 11', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'macOS', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'iOS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following best describes "Professionalism" in an IT workplace?', 'answer' => 'A mix of technical skill and ethical conduct', 'explanation' => 'Topic: Ethics & Professionalism. Professionalism involves a combination of technical competence, ethical behavior, and effective communication with colleagues and clients.',
                'options' => [
                    ['label' => 'a', 'text' => 'Working alone without help', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Focusing only on technical skills', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Avoiding client interaction', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'A mix of technical skill and ethical conduct', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Artificial Intelligence, a "Turing Test" is used to determine:', 'answer' => 'Machine intelligence/human-like behavior', 'explanation' => 'Topic: Artificial Intelligence. The Turing Test, developed by Alan Turing, tests a machine\'s ability to exhibit intelligent behavior equivalent to, or indistinguishable from, that of a human.',
                'options' => [
                    ['label' => 'a', 'text' => 'Processing speed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Storage capacity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Machine intelligence/human-like behavior', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Network security', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which AI search algorithm always finds the shortest path to a goal if a solution exists?', 'answer' => 'A* Search', 'explanation' => 'Topic: Artificial Intelligence. A* (A-Star) search is both complete and optimal, meaning it will find the least-cost path using heuristics and path cost.',
                'options' => [
                    ['label' => 'a', 'text' => 'Depth-First Search', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A* Search', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Greedy Search', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Random Walk', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In Human-Computer Interaction (HCI), "Usability" refers to:', 'answer' => 'Ease of use and efficiency', 'explanation' => 'Topic: HCI. Usability is a measure of how easy and efficient a system is for users to achieve their goals, focusing on learnability and satisfaction.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ease of use and efficiency', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'The cost of the hardware', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The speed of the internet', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The number of lines of code', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The concept of "Affordance" in design means:', 'answer' => 'The perceived action possibilities of an object', 'explanation' => 'Topic: HCI. Affordance refers to the qualities of an object that suggest how it can be used (e.g., a button "affords" clicking).',
                'options' => [
                    ['label' => 'a', 'text' => 'The price of the product', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The color scheme', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'The weight of a device', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The perceived action possibilities of an object', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In Digital Logic, which gate produces a HIGH output only when all its inputs are HIGH?', 'answer' => 'AND gate', 'explanation' => 'Topic: Digital Logic. The AND gate logic states that the output is 1 (True) only if Input A AND Input B are both 1.',
                'options' => [
                    ['label' => 'a', 'text' => 'OR gate', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'AND gate', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'NOT gate', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'XOR gate', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'How many bits are in a single "Byte"?', 'answer' => '8 bits', 'explanation' => 'Topic: Digital Logic / Fundamentals. A byte is a unit of digital information that most commonly consists of 8 bits.',
                'options' => [
                    ['label' => 'a', 'text' => '4 bits', 'is_correct' => 0],
                    ['label' => 'b', 'text' => '16 bits', 'is_correct' => 0],
                    ['label' => 'c', 'text' => '8 bits', 'is_correct' => 1],
                    ['label' => 'd', 'text' => '32 bits', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary function of the "Address Resolution Protocol" (ARP)?', 'answer' => 'Map IP addresses to MAC addresses', 'explanation' => 'Topic: Networking. ARP is used to map a known IP address to a physical MAC address on a local area network.',
                'options' => [
                    ['label' => 'a', 'text' => 'Map IP addresses to MAC addresses', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Assign dynamic IP addresses', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Route packets between networks', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Resolve domain names to IPs', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In XML, what does the "X" stand for?', 'answer' => 'Extensible', 'explanation' => 'Topic: Web Technologies. XML stands for Extensible Markup Language, designed to store and transport data while being both human- and machine-readable.',
                'options' => [
                    ['label' => 'a', 'text' => 'Extra', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Extensible', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Excellent', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'External', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which data structure is best for implementing a "First-In, First-Out" (FIFO) logic?', 'answer' => 'Queue', 'explanation' => 'Topic: Data Structures. A Queue adds elements at the back and removes them from the front, ensuring the first element added is the first one processed.',
                'options' => [
                    ['label' => 'a', 'text' => 'Stack', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Binary Tree', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Queue', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is "Phishing" in the context of cybersecurity?', 'answer' => 'Fraudulent communication to steal data', 'explanation' => 'Topic: Computer Security. Phishing is a fraudulent attempt to obtain sensitive information by disguising as a trustworthy entity in an electronic communication.',
                'options' => [
                    ['label' => 'c', 'text' => 'Array', 'is_correct' => 0],
                    ['label' => 'a', 'text' => 'A type of computer virus', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A hardware failure', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Fraudulent communication to steal data', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A way to speed up the CPU', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a primary responsibility of a "System Administrator"?', 'answer' => 'Managing and maintaining servers', 'explanation' => 'Topic: System Administration. System admins are responsible for the configuration, uptime, and reliable operation of computer systems, especially multi-user computers like servers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Writing marketing content', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Managing and maintaining servers', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Developing hardware components', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Designing office furniture', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The process of determining which users can access specific resources is called:', 'answer' => 'Authorization', 'explanation' => 'Topic: System Administration. Authorization is the security process that gives a user permission to access a specific resource or function after they have been authenticated.',
                'options' => [
                    ['label' => 'a', 'text' => 'Authorization', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Authentication', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Auditing', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Accounting', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In E-commerce, the "B2C" model stands for:', 'answer' => 'Business-to-Consumer', 'explanation' => 'Topic: E-Commerce. Business-to-Consumer (B2C) refers to the process of businesses selling products and services directly to individual consumers.',
                'options' => [
                    ['label' => 'a', 'text' => 'Business-to-Company', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Buyer-to-Consumer', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Business-to-Consumer', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Banking-to-Client', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a major security concern for online transactions?', 'answer' => 'Identity theft and fraud', 'explanation' => 'Topic: E-Commerce. Identity theft, where a criminal gains access to personal and financial information to commit fraud, is a critical risk in digital trade.',
                'options' => [
                    ['label' => 'a', 'text' => 'Fast delivery speed', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'High storage capacity', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'User interface design', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Identity theft and fraud', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'In the context of the Internet, what is "Bandwidth"?', 'answer' => 'The data transfer capacity of a network', 'explanation' => 'Topic: Web/Networking. Bandwidth is the maximum rate of data transfer across a given path in a network, usually measured in bits per second (bps).',
                'options' => [
                    ['label' => 'a', 'text' => 'The physical length of a cable', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'The data transfer capacity of a network', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'The cost of an internet plan', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'The number of computers in a lab', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the main goal of "Machine Learning"?', 'answer' => 'Enabling computers to learn from data', 'explanation' => 'Topic: Artificial Intelligence. Machine Learning focuses on developing algorithms that allow computers to learn from and make predictions or decisions based on data.',
                'options' => [
                    ['label' => 'a', 'text' => 'Enabling computers to learn from data', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Making computers run faster', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Reducing the power consumption of PCs', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Manually coding every possible rule', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which testing level focuses on verifying that different modules or services work together correctly?', 'answer' => 'Integration Testing', 'explanation' => 'Topic: Software Engineering. Integration Testing is performed to expose defects in the interfaces and interaction between integrated components.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unit Testing', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Acceptance Testing', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Integration Testing', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Alpha Testing', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Data Warehouse" is primarily used for:', 'answer' => 'Data analysis and decision making', 'explanation' => 'Topic: Database Systems. Data Warehouses are specialized databases designed to support business intelligence (BI) activities, particularly analytical reporting and data mining.',
                'options' => [
                    ['label' => 'a', 'text' => 'Running day-to-day transactions', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Storing temporary internet files', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hosting personal websites', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Data analysis and decision making', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the purpose of a "Digital Certificate"?', 'answer' => 'To verify the identity of a sender', 'explanation' => 'Topic: Computer Security. Digital certificates are electronic documents used to prove the ownership of a public key and identify the sender in encrypted communication.',
                'options' => [
                    ['label' => 'a', 'text' => 'To store passwords', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'To verify the identity of a sender', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'To speed up the network', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'To act as a physical ID card', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is an example of "Computer Ethics" violation?', 'answer' => 'Using computers to spread false information', 'explanation' => 'Topic: IT Ethics. Using a computer to harm other people or their work, such as spreading malware or unauthorized data access, is a clear ethical violation.',
                'options' => [
                    ['label' => 'a', 'text' => 'Using computers to spread false information', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Updating operating system software', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Learning a new programming language', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Purchasing a licensed copy of software', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which protocol is responsible for translating domain names (like www.google.com) into IP addresses?', 'answer' => 'DNS', 'explanation' => 'Topic: Networking. DNS (Domain Name System) acts as the phonebook of the internet, mapping human-readable hostnames to numerical IP addresses.',
                'options' => [
                    ['label' => 'a', 'text' => 'HTTP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'FTP', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'DNS', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'SMTP', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In an Operating System, the state of a process that is waiting to be assigned to a processor is called:', 'answer' => 'Ready', 'explanation' => 'Topic: Operating Systems. The "Ready" state indicates a process is loaded into main memory and is prepared to run as soon as the CPU scheduler selects it.',
                'options' => [
                    ['label' => 'a', 'text' => 'Ready', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Running', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Blocked', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Terminated', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which type of maintenance is performed to fix errors discovered after the software is in use?', 'answer' => 'Corrective Maintenance', 'explanation' => 'Topic: Software Engineering. Corrective maintenance specifically addresses bugs or defects found in the operational environment.',
                'options' => [
                    ['label' => 'a', 'text' => 'Perfective Maintenance', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Corrective Maintenance', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Adaptive Maintenance', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Preventive Maintenance', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is the primary advantage of a "Linked List" over an "Array"?', 'answer' => 'Efficient insertion and deletion', 'explanation' => 'Topic: Data Structures. Linked lists allow for dynamic memory allocation and efficient insertions/deletions without shifting elements, unlike fixed-size arrays.',
                'options' => [
                    ['label' => 'a', 'text' => 'Faster access to elements', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Less memory usage', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Easier to implement', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Efficient insertion and deletion', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What does "Two-Factor Authentication" (2FA) provide?', 'answer' => 'Enhanced security through multiple identity checks', 'explanation' => 'Topic: Computer Security. 2FA adds an extra layer of security by requiring two different forms of identification (e.g., a password and a mobile code) to grant access.',
                'options' => [
                    ['label' => 'a', 'text' => 'Faster login times', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Encryption of all hard drives', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Enhanced security through multiple identity checks', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'Automatic password generation', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which OSI layer is responsible for routing packets across multiple networks?', 'answer' => 'Network Layer', 'explanation' => 'Topic: Networking. The Network Layer (Layer 3) handles logical addressing and determines the best physical path for data to travel.',
                'options' => [
                    ['label' => 'a', 'text' => 'Data Link Layer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Network Layer', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Transport Layer', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Physical Layer', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In SQL, the "GROUP BY" clause is used to:', 'answer' => 'Arrange identical data into groups', 'explanation' => 'Topic: Database Management. GROUP BY collapses multiple rows with the same values into summary rows, typically used with aggregate functions like COUNT, MAX, or SUM.',
                'options' => [
                    ['label' => 'a', 'text' => 'Arrange identical data into groups', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Sort the result set alphabetically', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Filter rows based on a condition', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Delete specific columns', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which of the following is a "Client-Side" web technology?', 'answer' => 'JavaScript', 'explanation' => 'Topic: Web Technologies. JavaScript runs in the user\'s browser (client) to provide interactivity, whereas PHP, Ruby, and Python usually run on the server.',
                'options' => [
                    ['label' => 'a', 'text' => 'PHP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Ruby on Rails', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Python', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'JavaScript', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Virtual Memory allows an Operating System to:', 'answer' => 'Execute programs larger than physical memory', 'explanation' => 'Topic: Operating Systems. Virtual memory compensates for physical RAM shortages by temporarily transferring data from random access memory to disk storage.',
                'options' => [
                    ['label' => 'a', 'text' => 'Run programs without a CPU', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Execute programs larger than physical memory', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Increase the physical size of RAM', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Eliminate the need for a hard drive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "V-Model" in software testing emphasizes a relationship between:', 'answer' => 'Development phases and testing phases', 'explanation' => 'Topic: Software Engineering. The V-Model demonstrates that for every development phase (Design, Coding), there is a corresponding testing phase (Unit, Integration, System).',
                'options' => [
                    ['label' => 'a', 'text' => 'Speed and cost', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Hardware and software', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Development phases and testing phases', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'The user and the database', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which network topology connects all devices to a central hub or switch?', 'answer' => 'Star Topology', 'explanation' => 'Topic: Networking. In a Star topology, all nodes are individually connected to a central connection point, making it easy to manage but dependent on the central hub.',
                'options' => [
                    ['label' => 'a', 'text' => 'Bus Topology', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Star Topology', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Ring Topology', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Mesh Topology', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'The "Internet of Things" (IoT) primarily refers to:', 'answer' => 'Connecting everyday physical objects to the internet', 'explanation' => 'Topic: Emerging Tech. IoT is the network of physical objects embedded with sensors, software, and other technologies for the purpose of connecting and exchanging data with other devices over the internet.',
                'options' => [
                    ['label' => 'a', 'text' => 'A faster way to browse the web', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Using the internet only for social media', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Connecting everyday physical objects to the internet', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A type of web browser', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which cloud service model provides a virtualized computing environment over the internet (e.g., AWS EC2)?', 'answer' => 'IaaS', 'explanation' => 'Topic: Cloud Computing. IaaS (Infrastructure as a Service) offers fundamental computing resources like virtual machines, storage, and networks on demand.',
                'options' => [
                    ['label' => 'a', 'text' => 'IaaS', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'PaaS', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'SaaS', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'DaaS', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'In cloud computing, "SaaS" stands for:', 'answer' => 'Software as a Service', 'explanation' => 'Topic: Cloud Computing. Software as a Service (SaaS) allows users to connect to and use cloud-based apps over the Internet, such as Microsoft 365 or Gmail.',
                'options' => [
                    ['label' => 'a', 'text' => 'System as a Service', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Security as a Service', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Storage as a Service', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Software as a Service', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'What is the main purpose of "Configuration Management" in software development?', 'answer' => 'Tracking and controlling changes to the code', 'explanation' => 'Topic: Software Engineering. It involves tracking and controlling changes in the software, ensuring that the current state of the system is known and reproducible.',
                'options' => [
                    ['label' => 'a', 'text' => 'Designing the user interface', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Tracking and controlling changes to the code', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'Hiring new developers', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Writing user manuals', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'A "Primary Key" must contain values that are:', 'answer' => 'Unique and not null', 'explanation' => 'Topic: Database Management. A primary key must be unique for every record and cannot contain NULL values, ensuring each row can be identified precisely.',
                'options' => [
                    ['label' => 'a', 'text' => 'Unique and not null', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Duplicate and numeric', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Encrypted and hidden', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Long and descriptive', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is "Spyware"?', 'answer' => 'Malware that monitors user activity', 'explanation' => 'Topic: Computer Security. Spyware is malicious software that gathers information about a person or organization and sends it to another entity without the user\'s knowledge.',
                'options' => [
                    ['label' => 'a', 'text' => 'Software that speeds up the computer', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'A hardware diagnostic tool', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Malware that monitors user activity', 'is_correct' => 1],
                    ['label' => 'd', 'text' => 'A type of internet browser', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'Which protocol is used to transfer files between a client and a server on a computer network?', 'answer' => 'FTP', 'explanation' => 'Topic: Networking. FTP (File Transfer Protocol) is a standard network protocol used for the transfer of computer files between a client and server on a network.',
                'options' => [
                    ['label' => 'a', 'text' => 'HTTP', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'FTP', 'is_correct' => 1],
                    ['label' => 'c', 'text' => 'SMTP', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'SSH', 'is_correct' => 0],
                ]
            ],
            [
                'question_text' => 'What is "Plagiarism" in the context of IT and academia?', 'answer' => 'Presenting others\' work as your own', 'explanation' => 'Topic: IT Ethics. Plagiarism is the practice of taking someone else\'s work or ideas (including code) and passing them off as one\'s own without proper attribution.',
                'options' => [
                    ['label' => 'a', 'text' => 'Sharing open-source code', 'is_correct' => 0],
                    ['label' => 'b', 'text' => 'Backing up your own data', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Buying a software license', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Presenting others\' work as your own', 'is_correct' => 1],
                ]
            ],
            [
                'question_text' => 'Which number system is the fundamental language used by computer hardware?', 'answer' => 'Binary', 'explanation' => 'Topic: Digital Logic/Fundamentals. Binary (Base-2) is used because computer circuits are made of transistors that have only two states: On (1) or Off (0).',
                'options' => [
                    ['label' => 'a', 'text' => 'Binary', 'is_correct' => 1],
                    ['label' => 'b', 'text' => 'Decimal', 'is_correct' => 0],
                    ['label' => 'c', 'text' => 'Hexadecimal', 'is_correct' => 0],
                    ['label' => 'd', 'text' => 'Octal', 'is_correct' => 0],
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
