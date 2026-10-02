<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceExitExam2017Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Ethiopian 2017 E.C. Computer Science Exit Exam...');

        // 1. Resolve or create Exit Exam Category
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'description' => 'University exit examinations',
                'status' => 'active',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Resolve or create Computer Science Department
        $departmentId = DB::table('departments')
            ->where('topic_name', 'Computer Science')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'Ethiopian 2017 E.C. Computer Science Exit Exam'],
            [
                'description' => 'Ethiopian 2017 E.C. Computer Science Exit Exam – Questions with Answers & Explanations',
                'academic_year' => '2017 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 120,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topic resolution helper
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache, $departmentId) {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (!$tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $topicCache[$topicName] = $tId;
            return $tId;
        };

        // 5. 100 Questions Data Definition
        $questions = [
            // Part I – Programming Fundamentals (Java, C++)
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => 'Which keyword is used to inherit a class in Java?',
                'options' => ['implement', 'extends', 'inherit', 'super'],
                'answer' => 1, // B
                'explanation' => 'In Java, the `extends` keyword is used to create a subclass that inherits from a superclass. `implements` is for interfaces, `super` refers to the parent class object, and `inherit` is not a Java keyword.',
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => 'Which loop guarantees at least one execution?',
                'options' => ['for', 'while', 'do-while', 'foreach'],
                'answer' => 2, // C
                'explanation' => 'A `do-while` loop executes its body first and then checks the condition, so it always runs at least once. `for` and `while` check the condition before executing, so they may run zero times.',
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => 'What is the output type of integer division 7 / 2 in C++?',
                'options' => ['3.5', '4', '3', 'Error'],
                'answer' => 2, // C
                'explanation' => 'In C++, when both operands are integers, integer division is performed, and the fractional part is truncated. So 7 / 2 = 3, not 3.5.',
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => 'Which symbol is used for single-line comments in Java?',
                'options' => ['#', '--', '//', '/* */'],
                'answer' => 2, // C
                'explanation' => '`//` is used for single-line comments in Java (and C++). `/* */` is for multi-line comments. `#` is used in languages like Python and shell scripting.',
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => 'Which data type stores decimal numbers?',
                'options' => ['int', 'char', 'float', 'boolean'],
                'answer' => 2, // C
                'explanation' => '`float` (and `double`) are used to store decimal/floating-point numbers. `int` stores whole numbers, `char` stores single characters, and `boolean` stores true/false.',
            ],

            // Part II – Object-Oriented Programming & Data Structures
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which OOP concept hides implementation details?',
                'options' => ['Inheritance', 'Encapsulation', 'Polymorphism', 'Abstraction'],
                'answer' => 3, // D
                'explanation' => 'Abstraction hides complex implementation details and exposes only essential features. Encapsulation hides data by wrapping it in a class, but abstraction is specifically about hiding implementation details.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which operator checks equality in Java?',
                'options' => ['=', '==', '!=', 'equals'],
                'answer' => 1, // B
                'explanation' => '`==` is the equality operator in Java. `=` is assignment, `!=` is not-equal, and `equals()` is a method for object comparison.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which function is the entry point in Java?',
                'options' => ['execute()', 'start()', 'init()', 'main()'],
                'answer' => 3, // D
                'explanation' => '`main()` is the entry point of a Java program. The JVM calls `main()` to start execution.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'What is recursion?',
                'options' => ['Looping technique', 'Calling another program', 'Function calling itself', 'File processing'],
                'answer' => 2, // C
                'explanation' => 'Recursion is a programming technique where a function calls itself to solve a problem by breaking it into smaller subproblems.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which statement terminates a loop immediately?',
                'options' => ['continue', 'stop', 'break', 'exit'],
                'answer' => 2, // C
                'explanation' => '`break` immediately terminates the loop. `continue` skips the current iteration and moves to the next one.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which data structure follows FIFO?',
                'options' => ['Stack', 'Queue', 'Tree', 'Graph'],
                'answer' => 1, // B
                'explanation' => 'Queue follows First-In-First-Out (FIFO). Stack follows LIFO (Last-In-First-Out).',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which sorting algorithm repeatedly swaps adjacent elements?',
                'options' => ['Merge Sort', 'Bubble Sort', 'Quick Sort', 'Heap Sort'],
                'answer' => 1, // B
                'explanation' => 'Bubble Sort works by repeatedly comparing and swapping adjacent elements if they are in the wrong order.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Binary search requires data to be:',
                'options' => ['Random', 'Unsorted', 'Sorted', 'Indexed'],
                'answer' => 2, // C
                'explanation' => 'Binary search requires the data to be sorted so it can repeatedly divide the search interval in half.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which traversal visits Root-Left-Right?',
                'options' => ['Inorder', 'Postorder', 'Preorder', 'Level Order'],
                'answer' => 2, // C
                'explanation' => 'Preorder traversal visits the root first, then the left subtree, then the right subtree (Root-Left-Right).',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'The best-case complexity of linear search is:',
                'options' => ['O(1)', 'O(n)', 'O(log n)', 'O(n²)'],
                'answer' => 0, // A
                'explanation' => 'In the best case, the target element is the first element, so only one comparison is needed: O(1).',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which data structure uses nodes and pointers?',
                'options' => ['Array', 'Linked List', 'Stack', 'Queue'],
                'answer' => 1, // B
                'explanation' => 'A linked list consists of nodes where each node contains data and a pointer/reference to the next node.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'A stack uses which principle?',
                'options' => ['FIFO', 'LILO', 'LIFO', 'FILO'],
                'answer' => 2, // C
                'explanation' => 'Stack follows LIFO (Last-In-First-Out). The last element pushed is the first one popped.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which algorithm divides and conquers?',
                'options' => ['Bubble Sort', 'Merge Sort', 'Selection Sort', 'Insertion Sort'],
                'answer' => 1, // B
                'explanation' => 'Merge Sort divides the array into halves, recursively sorts them, and then merges them back together.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'A graph consists of:',
                'options' => ['Arrays and pointers', 'Nodes and edges', 'Rows and columns', 'Keys and values'],
                'answer' => 1, // B
                'explanation' => 'A graph is a collection of vertices (nodes) and edges that connect them.',
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => 'Which structure is best for hierarchical data?',
                'options' => ['Queue', 'Tree', 'Stack', 'Array'],
                'answer' => 1, // B
                'explanation' => 'Trees represent hierarchical relationships (e.g., file systems, organization charts) with parent-child relationships.',
            ],

            // Part III – Database Systems (SQL)
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'SQL stands for:',
                'options' => ['Structured Query Language', 'Sequential Query Language', 'System Query Language', 'Standard Question Language'],
                'answer' => 0, // A
                'explanation' => 'SQL stands for Structured Query Language, the standard language for relational database management.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which SQL command retrieves data?',
                'options' => ['GET', 'SELECT', 'DISPLAY', 'FETCH'],
                'answer' => 1, // B
                'explanation' => '`SELECT` is used to query and retrieve data from a database.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which key uniquely identifies a record?',
                'options' => ['Foreign Key', 'Candidate Key', 'Primary Key', 'Composite Key'],
                'answer' => 2, // C
                'explanation' => 'A Primary Key uniquely identifies each record in a table and cannot be null.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which command removes a table permanently?',
                'options' => ['DELETE', 'REMOVE', 'DROP', 'CLEAR'],
                'answer' => 2, // C
                'explanation' => '`DROP TABLE` removes the table structure and data permanently. `DELETE` removes rows but keeps the table.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which normal form removes partial dependency?',
                'options' => ['1NF', '2NF', '3NF', 'BCNF'],
                'answer' => 1, // B
                'explanation' => '2NF removes partial dependencies (non-key attributes depending on part of a composite primary key).',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which SQL clause filters records?',
                'options' => ['ORDER BY', 'GROUP BY', 'WHERE', 'HAVING'],
                'answer' => 2, // C
                'explanation' => '`WHERE` filters rows before grouping. `HAVING` filters after grouping.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'A foreign key is used to:',
                'options' => ['Encrypt data', 'Link tables', 'Create indexes', 'Remove redundancy'],
                'answer' => 1, // B
                'explanation' => 'A foreign key links two tables by referencing the primary key of another table.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which command updates existing records?',
                'options' => ['MODIFY', 'CHANGE', 'UPDATE', 'EDIT'],
                'answer' => 2, // C
                'explanation' => '`UPDATE` modifies existing records in a table.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'ER model stands for:',
                'options' => ['Entity Relationship', 'External Relation', 'Entity Record', 'Extended Record'],
                'answer' => 0, // A
                'explanation' => 'ER stands for Entity-Relationship, a diagrammatic approach to database design.',
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => 'Which SQL function counts rows?',
                'options' => ['TOTAL()', 'SUM()', 'COUNT()', 'NUMBER()'],
                'answer' => 2, // C
                'explanation' => '`COUNT()` returns the number of rows matching a specified condition.',
            ],

            // Part IV – Operating Systems
            [
                'part' => 'Operating Systems',
                'text' => 'Which component manages hardware resources?',
                'options' => ['Compiler', 'Operating System', 'Database', 'Browser'],
                'answer' => 1, // B
                'explanation' => 'The Operating System manages hardware resources like CPU, memory, and I/O devices.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Deadlock occurs when:',
                'options' => ['CPU crashes', 'Two processes wait forever', 'Memory is full', 'System shuts down'],
                'answer' => 1, // B
                'explanation' => 'Deadlock is a situation where two or more processes are blocked forever, each waiting for a resource held by another.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which scheduling algorithm uses time slices?',
                'options' => ['FCFS', 'SJF', 'Round Robin', 'Priority'],
                'answer' => 2, // C
                'explanation' => 'Round Robin assigns a fixed time slice (quantum) to each process in a cyclic order.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'RAM is:',
                'options' => ['Permanent memory', 'Secondary memory', 'Volatile memory', 'Optical memory'],
                'answer' => 2, // C
                'explanation' => 'RAM is volatile memory; its contents are lost when power is turned off.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Virtual memory uses:',
                'options' => ['Cache', 'Hard disk', 'ROM', 'Register'],
                'answer' => 1, // B
                'explanation' => 'Virtual memory uses hard disk space as an extension of RAM when physical memory is insufficient.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which memory is fastest?',
                'options' => ['RAM', 'Cache', 'ROM', 'Disk'],
                'answer' => 1, // B
                'explanation' => 'Cache memory is the fastest because it\'s closest to the CPU and stores frequently used data.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'A process in execution is called:',
                'options' => ['Program', 'Thread', 'Task', 'Job'],
                'answer' => 1, // B
                'explanation' => 'A thread is the smallest unit of execution within a process. (Note: A process in execution is also called a task, but in the context of this exam, thread is the intended answer.)',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Which technique prevents deadlock?',
                'options' => ['Paging', 'Scheduling', 'Resource allocation', 'Deadlock avoidance'],
                'answer' => 3, // D
                'explanation' => 'Deadlock avoidance uses algorithms like Banker\'s Algorithm to ensure the system never enters a deadlock state.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Linux is an example of:',
                'options' => ['Application software', 'Utility software', 'Operating system', 'Firmware'],
                'answer' => 2, // C
                'explanation' => 'Linux is a widely used open-source operating system.',
            ],
            [
                'part' => 'Operating Systems',
                'text' => 'Paging is used in:',
                'options' => ['CPU scheduling', 'Memory management', 'Networking', 'File processing'],
                'answer' => 1, // B
                'explanation' => 'Paging is a memory management technique that divides memory into fixed-size pages.',
            ],

            // Part V – Networking
            [
                'part' => 'Networking',
                'text' => 'Which protocol transfers web pages?',
                'options' => ['FTP', 'SMTP', 'HTTP', 'TCP'],
                'answer' => 2, // C
                'explanation' => 'HTTP (HyperText Transfer Protocol) is used to transfer web pages over the internet.',
            ],
            [
                'part' => 'Networking',
                'text' => 'IP stands for:',
                'options' => ['Internet Process', 'Internet Protocol', 'Internal Protocol', 'Interface Program'],
                'answer' => 1, // B
                'explanation' => 'IP stands for Internet Protocol, responsible for addressing and routing packets.',
            ],
            [
                'part' => 'Networking',
                'text' => 'Which device connects networks?',
                'options' => ['Hub', 'Switch', 'Router', 'Repeater'],
                'answer' => 2, // C
                'explanation' => 'A router connects different networks and routes data between them.',
            ],
            [
                'part' => 'Networking',
                'text' => 'HTTPS provides:',
                'options' => ['Compression', 'Encryption', 'Routing', 'Switching'],
                'answer' => 1, // B
                'explanation' => 'HTTPS uses SSL/TLS encryption to secure data transmitted between browser and server.',
            ],
            [
                'part' => 'Networking',
                'text' => 'Which layer handles routing?',
                'options' => ['Transport', 'Session', 'Network', 'Physical'],
                'answer' => 2, // C
                'explanation' => 'The Network layer (Layer 3) handles routing of packets across networks.',
            ],
            [
                'part' => 'Networking',
                'text' => 'DNS translates:',
                'options' => ['URLs to HTML', 'Domain names to IP addresses', 'IP to MAC', 'Binary to Decimal'],
                'answer' => 1, // B
                'explanation' => 'DNS (Domain Name System) translates human-readable domain names into IP addresses.',
            ],
            [
                'part' => 'Networking',
                'text' => 'Which topology uses a central device?',
                'options' => ['Ring', 'Mesh', 'Star', 'Bus'],
                'answer' => 2, // C
                'explanation' => 'Star topology connects all devices to a central hub or switch.',
            ],
            [
                'part' => 'Networking',
                'text' => 'Which protocol sends emails?',
                'options' => ['SMTP', 'HTTP', 'FTP', 'SNMP'],
                'answer' => 0, // A
                'explanation' => 'SMTP (Simple Mail Transfer Protocol) is used for sending emails.',
            ],
            [
                'part' => 'Networking',
                'text' => 'LAN stands for:',
                'options' => ['Local Area Network', 'Long Area Network', 'Logical Access Network', 'Linked Area Network'],
                'answer' => 0, // A
                'explanation' => 'LAN stands for Local Area Network, covering a small geographic area.',
            ],
            [
                'part' => 'Networking',
                'text' => 'Which cable is commonly used in Ethernet?',
                'options' => ['Coaxial', 'Fiber optic', 'Twisted pair', 'USB'],
                'answer' => 2, // C
                'explanation' => 'Twisted pair (e.g., Cat5e, Cat6) is the most common cable used in Ethernet networks.',
            ],

            // Part VI – Software Engineering
            [
                'part' => 'Software Engineering',
                'text' => 'SDLC stands for:',
                'options' => ['Software Design Life Cycle', 'System Development Life Cycle', 'Software Development Life Cycle', 'Structured Development Life Cycle'],
                'answer' => 2, // C
                'explanation' => 'SDLC stands for Software Development Life Cycle, a process for planning, creating, testing, and deploying software.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which model follows sequential phases?',
                'options' => ['Agile', 'Spiral', 'Waterfall', 'RAD'],
                'answer' => 2, // C
                'explanation' => 'The Waterfall model follows a sequential, linear flow through requirements, design, implementation, testing, and maintenance.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'UML stands for:',
                'options' => ['Unified Modeling Language', 'Universal Modeling Language', 'User Machine Language', 'Unified Machine Logic'],
                'answer' => 0, // A
                'explanation' => 'UML stands for Unified Modeling Language, used for visualizing and designing software systems.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which testing checks individual units?',
                'options' => ['Integration Testing', 'System Testing', 'Unit Testing', 'Acceptance Testing'],
                'answer' => 2, // C
                'explanation' => 'Unit testing tests individual components or functions in isolation.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Agile development emphasizes:',
                'options' => ['Documentation only', 'Customer collaboration', 'Long release cycles', 'No testing'],
                'answer' => 1, // B
                'explanation' => 'Agile emphasizes customer collaboration, iterative development, and responding to change.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'A feasibility study evaluates:',
                'options' => ['User interface', 'Database design', 'Project viability', 'Coding standards'],
                'answer' => 2, // C
                'explanation' => 'A feasibility study assesses whether a project is technically, economically, and operationally viable.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Black-box testing focuses on:',
                'options' => ['Internal code', 'User requirements', 'Algorithm complexity', 'Memory usage'],
                'answer' => 1, // B
                'explanation' => 'Black-box testing focuses on inputs and outputs without considering internal code structure, testing against user requirements.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Requirement gathering occurs during:',
                'options' => ['Maintenance', 'Analysis', 'Deployment', 'Testing'],
                'answer' => 1, // B
                'explanation' => 'Requirements gathering is part of the analysis phase in SDLC.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Version control systems help manage:',
                'options' => ['Hardware', 'Databases', 'Source code changes', 'CPU scheduling'],
                'answer' => 2, // C
                'explanation' => 'Version control systems (e.g., Git) track and manage changes to source code over time.',
            ],
            [
                'part' => 'Software Engineering',
                'text' => 'Which document describes system functionality?',
                'options' => ['ER Diagram', 'SRS', 'DFD', 'Use Case'],
                'answer' => 1, // B
                'explanation' => 'SRS (Software Requirements Specification) describes what the system should do and its functionality.',
            ],

            // Part VII – Security
            [
                'part' => 'Security',
                'text' => 'A firewall is used to:',
                'options' => ['Speed up internet', 'Filter network traffic', 'Store data', 'Compile code'],
                'answer' => 1, // B
                'explanation' => 'A firewall monitors and filters incoming and outgoing network traffic based on security rules.',
            ],
            [
                'part' => 'Security',
                'text' => 'Malware designed to replicate itself is:',
                'options' => ['Trojan', 'Worm', 'Spyware', 'Adware'],
                'answer' => 1, // B
                'explanation' => 'A worm is self-replicating malware that spreads across networks without user intervention.',
            ],
            [
                'part' => 'Security',
                'text' => 'Phishing attacks attempt to:',
                'options' => ['Improve speed', 'Steal sensitive information', 'Encrypt files', 'Backup systems'],
                'answer' => 1, // B
                'explanation' => 'Phishing tricks users into revealing sensitive information like passwords and credit card numbers.',
            ],
            [
                'part' => 'Security',
                'text' => 'Which algorithm is symmetric?',
                'options' => ['RSA', 'AES', 'ECC', 'DSA'],
                'answer' => 1, // B
                'explanation' => 'AES (Advanced Encryption Standard) is a symmetric encryption algorithm using the same key for encryption and decryption.',
            ],
            [
                'part' => 'Security',
                'text' => 'Authentication verifies:',
                'options' => ['Data integrity', 'User identity', 'Network speed', 'File size'],
                'answer' => 1, // B
                'explanation' => 'Authentication verifies that a user is who they claim to be.',
            ],
            [
                'part' => 'Security',
                'text' => 'VPN stands for:',
                'options' => ['Virtual Private Network', 'Verified Public Network', 'Virtual Protocol Node', 'Visual Private Node'],
                'answer' => 0, // A
                'explanation' => 'VPN stands for Virtual Private Network, which creates a secure tunnel over a public network.',
            ],
            [
                'part' => 'Security',
                'text' => 'Which malware disguises as legitimate software?',
                'options' => ['Trojan Horse', 'Worm', 'Virus', 'Ransomware'],
                'answer' => 0, // A
                'explanation' => 'A Trojan Horse disguises itself as legitimate software to trick users into installing it.',
            ],
            [
                'part' => 'Security',
                'text' => 'Encryption converts plaintext into:',
                'options' => ['Binary', 'Ciphertext', 'Decimal', 'Hexadecimal'],
                'answer' => 1, // B
                'explanation' => 'Encryption transforms readable plaintext into unreadable ciphertext using an algorithm and key.',
            ],
            [
                'part' => 'Security',
                'text' => 'Two-factor authentication improves:',
                'options' => ['Memory usage', 'Security', 'Routing', 'Compression'],
                'answer' => 1, // B
                'explanation' => '2FA adds an extra layer of security by requiring two different forms of verification.',
            ],
            [
                'part' => 'Security',
                'text' => 'Which attack floods a server with traffic?',
                'options' => ['SQL Injection', 'DDoS', 'Spoofing', 'Sniffing'],
                'answer' => 1, // B
                'explanation' => 'DDoS (Distributed Denial of Service) floods a server with massive traffic to make it unavailable.',
            ],

            // Part VIII – Web Development
            [
                'part' => 'Web Development',
                'text' => 'HTML is used to create:',
                'options' => ['Databases', 'Web structure', 'Network protocols', 'Operating systems'],
                'answer' => 1, // B
                'explanation' => 'HTML (HyperText Markup Language) defines the structure and content of web pages.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'CSS is mainly used for:',
                'options' => ['Database queries', 'Styling webpages', 'Routing packets', 'Encryption'],
                'answer' => 1, // B
                'explanation' => 'CSS (Cascading Style Sheets) controls the visual presentation and layout of web pages.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'JavaScript runs primarily on:',
                'options' => ['Database server', 'Browser', 'Router', 'Compiler'],
                'answer' => 1, // B
                'explanation' => 'JavaScript runs primarily in the web browser (client-side), though it can also run on servers (Node.js).',
            ],
            [
                'part' => 'Web Development',
                'text' => 'Which HTML tag creates a hyperlink?',
                'options' => ['<img>', '<link>', '<a>', '<href>'],
                'answer' => 2, // C
                'explanation' => 'The `<a>` (anchor) tag creates hyperlinks. `<href>` is an attribute, not a tag.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'PHP is mainly used for:',
                'options' => ['Networking', 'Server-side scripting', 'Hardware design', 'Encryption'],
                'answer' => 1, // B
                'explanation' => 'PHP is a server-side scripting language used for dynamic web development.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'Which method sends form data visibly in URL?',
                'options' => ['POST', 'GET', 'PUSH', 'SEND'],
                'answer' => 1, // B
                'explanation' => 'GET appends form data to the URL as query parameters, making it visible. POST sends data in the request body.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'REST API commonly uses:',
                'options' => ['HTTP', 'SMTP', 'FTP', 'TCP only'],
                'answer' => 0, // A
                'explanation' => 'REST APIs use HTTP methods (GET, POST, PUT, DELETE) for communication.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'Bootstrap is a:',
                'options' => ['Database', 'CSS framework', 'Compiler', 'Protocol'],
                'answer' => 1, // B
                'explanation' => 'Bootstrap is a popular CSS framework for building responsive web interfaces.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'Which HTML tag inserts an image?',
                'options' => ['<image>', '<pic>', '<img>', '<src>'],
                'answer' => 2, // C
                'explanation' => 'The `<img>` tag embeds an image in an HTML page. `<src>` is an attribute of `<img>`.',
            ],
            [
                'part' => 'Web Development',
                'text' => 'JSON is mainly used for:',
                'options' => ['Styling', 'Data exchange', 'Encryption', 'Routing'],
                'answer' => 1, // B
                'explanation' => 'JSON (JavaScript Object Notation) is a lightweight format for exchanging data between systems.',
            ],

            // Part IX – Artificial Intelligence
            [
                'part' => 'Artificial Intelligence',
                'text' => 'AI stands for:',
                'options' => ['Automated Intelligence', 'Artificial Intelligence', 'Advanced Interface', 'Algorithmic Integration'],
                'answer' => 1, // B
                'explanation' => 'AI stands for Artificial Intelligence, simulating human intelligence in machines.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Machine learning enables systems to:',
                'options' => ['Replace hardware', 'Learn from data', 'Build networks', 'Compress files'],
                'answer' => 1, // B
                'explanation' => 'Machine learning allows systems to learn patterns from data and improve without explicit programming.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which algorithm is used for classification?',
                'options' => ['Linear Regression', 'Logistic Regression', 'K-Means', 'PCA'],
                'answer' => 1, // B
                'explanation' => 'Logistic Regression is a classification algorithm. Linear Regression is for regression, K-Means is clustering, PCA is dimensionality reduction.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Neural networks are inspired by:',
                'options' => ['Databases', 'Human brain', 'CPU architecture', 'Operating systems'],
                'answer' => 1, // B
                'explanation' => 'Neural networks are inspired by the structure and function of neurons in the human brain.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'NLP stands for:',
                'options' => ['Neural Logic Processing', 'Natural Language Processing', 'Network Layer Protocol', 'Numerical Logic Program'],
                'answer' => 1, // B
                'explanation' => 'NLP stands for Natural Language Processing, enabling computers to understand human language.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Training data is used to:',
                'options' => ['Shutdown systems', 'Train models', 'Encrypt messages', 'Build hardware'],
                'answer' => 1, // B
                'explanation' => 'Training data is used to teach machine learning models to recognize patterns and make predictions.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which field focuses on robots?',
                'options' => ['Networking', 'Robotics', 'Cryptography', 'Multimedia'],
                'answer' => 1, // B
                'explanation' => 'Robotics is the field focused on designing, building, and programming robots.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Supervised learning requires:',
                'options' => ['No data', 'Labeled data', 'Hardware devices', 'Encryption keys'],
                'answer' => 1, // B
                'explanation' => 'Supervised learning uses labeled data (input-output pairs) to train models.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Deep learning is based on:',
                'options' => ['Linked lists', 'Neural networks', 'Routing algorithms', 'SQL queries'],
                'answer' => 1, // B
                'explanation' => 'Deep learning uses multi-layered neural networks to model complex patterns.',
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Chatbots commonly use:',
                'options' => ['NLP', 'FTP', 'SMTP', 'DNS'],
                'answer' => 0, // A
                'explanation' => 'Chatbots use NLP (Natural Language Processing) to understand and respond to user messages.',
            ],

            // Part X – Computer Architecture
            [
                'part' => 'Computer Architecture',
                'text' => 'CPU stands for:',
                'options' => ['Central Processing Unit', 'Computer Processing Unit', 'Core Program Unit', 'Central Program Utility'],
                'answer' => 0, // A
                'explanation' => 'CPU stands for Central Processing Unit, the primary component that executes instructions.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'ALU performs:',
                'options' => ['Storage', 'Arithmetic and Logic operations', 'Networking', 'Encryption'],
                'answer' => 1, // B
                'explanation' => 'ALU (Arithmetic Logic Unit) performs arithmetic and logical operations.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'ROM is:',
                'options' => ['Writable memory', 'Volatile memory', 'Non-volatile memory', 'Cache memory'],
                'answer' => 2, // C
                'explanation' => 'ROM (Read-Only Memory) is non-volatile; its contents persist when power is off.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'How many digits are in a binary number system?',
                'options' => ['8 digits', '10 digits', '2 digits', '16 digits'],
                'answer' => 2, // C
                'explanation' => 'Binary uses only two digits: 0 and 1.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'Which generation introduced integrated circuits?',
                'options' => ['First', 'Second', 'Third', 'Fourth'],
                'answer' => 2, // C
                'explanation' => 'The Third Generation (1964–1971) introduced integrated circuits (ICs).',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'Compiler converts:',
                'options' => ['Machine code to English', 'High-level language to machine code', 'Binary to decimal', 'Hardware to software'],
                'answer' => 1, // B
                'explanation' => 'A compiler translates high-level source code into machine code.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'Which storage has the largest capacity?',
                'options' => ['CD', 'DVD', 'Blu-ray', 'Hard Disk'],
                'answer' => 3, // D
                'explanation' => 'Hard disks typically have much larger storage capacities (terabytes) compared to optical media.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'Unicode is used for:',
                'options' => ['Compression', 'Character encoding', 'Networking', 'Scheduling'],
                'answer' => 1, // B
                'explanation' => 'Unicode is a character encoding standard that supports text in most of the world\'s writing systems.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'Which device provides hard copy output?',
                'options' => ['Monitor', 'Scanner', 'Printer', 'Speaker'],
                'answer' => 2, // C
                'explanation' => 'A printer produces hard copy (physical) output on paper.',
            ],
            [
                'part' => 'Computer Architecture',
                'text' => 'Cloud computing provides:',
                'options' => ['Local storage only', 'Internet-based services', 'CPU manufacturing', 'BIOS programming'],
                'answer' => 1, // B
                'explanation' => 'Cloud computing delivers computing services (storage, processing, software) over the internet.',
            ],
        ];

        // 6. Idempotent Question & Option Insertion in Transaction
        DB::beginTransaction();
        try {
            // Remove previous questions for this specific exam
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];

            foreach ($questions as $q) {
                $topicId = $getTopicId($q['part']);
                $correctIdx = $q['answer'];
                $correctText = $q['options'][$correctIdx];

                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'answer' => $correctText,
                    'explanation' => $q['explanation'],
                    'points' => 1,
                    'approved' => 1,
                    'created_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $correctIdx) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                    'points' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for Ethiopian 2017 E.C. Computer Science Exit Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

