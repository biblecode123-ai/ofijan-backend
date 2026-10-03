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
            ->where('name', 'Computer Science')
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
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => "Which keyword is used to inherit a class in Java?",
                'options' => ['implement', 'extends', 'inherit', 'super'],
                'answer' => 1, // B
                'explanation' => "extends is the Java keyword used to create a subclass from a superclass.",
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => "Which loop guarantees at least one execution?",
                'options' => ['for', 'while', 'do-while', 'foreach'],
                'answer' => 2, // C
                'explanation' => "do-while checks the condition after executing the body, so the body runs at least once.",
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => "What is the output type of integer division 7/2 in C++?",
                'options' => ['3.5', '4', '3', 'Error'],
                'answer' => 2, // C
                'explanation' => "Both operands are integers, so C++ performs integer division which truncates the fractional part: 7/2 = 3.",
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => "Which symbol is used for single-line comments in Java?",
                'options' => ['#', '', '//', '/* */'],
                'answer' => 2, // C
                'explanation' => "// starts a single-line comment in Java. Everything after it on that line is ignored by the compiler.",
            ],
            [
                'part' => 'Programming Fundamentals (Java, C++)',
                'text' => "Which data type stores decimal numbers?",
                'options' => ['int', 'char', 'float', 'boolean'],
                'answer' => 2, // C
                'explanation' => "float (and double) store decimal/floating-point numbers. int stores whole numbers, char stores characters, and boolean stores true/false.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which OOP concept hides implementation details?",
                'options' => ['Inheritance', 'Encapsulation', 'Polymorphism', 'Abstraction'],
                'answer' => 3, // D
                'explanation' => "Abstraction hides complex implementation details and exposes only essential features to the user.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which operator checks equality in Java?",
                'options' => ['=', '==', '!=', 'equals'],
                'answer' => 1, // B
                'explanation' => "== is the equality comparison operator. = is assignment, != is not-equal, and equals() is a method for object comparison.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which function is the entry point in Java?",
                'options' => ['execute()', 'start()', 'init()', 'main()'],
                'answer' => 3, // D
                'explanation' => "The JVM calls main() to start program execution. Its signature is public static void main(String[] args).",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "What is recursion?",
                'options' => ['Looping', 'Calling another program', 'Function calling itself', 'File processing'],
                'answer' => 2, // C
                'explanation' => "Recursion is a programming technique where a function calls itself to solve smaller subproblems of the same problem.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which statement terminates a loop immediately?",
                'options' => ['continue', 'stop', 'break', 'exit'],
                'answer' => 2, // C
                'explanation' => "break immediately exits the loop, skipping any remaining iterations.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which data structure follows FIFO?",
                'options' => ['Stack', 'Queue', 'Tree', 'Graph'],
                'answer' => 1, // B
                'explanation' => "Queue follows First-In-First-Out: the first element added is the first one removed.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which sorting algorithm repeatedly swaps adjacent elements?",
                'options' => ['Merge Sort', 'Bubble Sort', 'Quick Sort', 'Heap Sort'],
                'answer' => 1, // B
                'explanation' => "Bubble Sort compares and swaps adjacent elements if they are in the wrong order, repeatedly until sorted.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Binary search requires data to be:",
                'options' => ['Random', 'Unsorted', 'Sorted', 'Indexed'],
                'answer' => 2, // C
                'explanation' => "Binary search works by repeatedly dividing the search interval in half, which requires the data to be sorted.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which traversal visits Root-Left-Right?",
                'options' => ['Inorder', 'Postorder', 'Preorder', 'Level Order'],
                'answer' => 2, // C
                'explanation' => "Preorder traversal visits the root first, then the left subtree, then the right subtree.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "The best-case complexity of linear search is:",
                'options' => ['O(1)', 'O(n)', 'O(log n)', 'O(n²)'],
                'answer' => 0, // A
                'explanation' => "If the target element is the first element in the array, only one comparison is needed: O(1).",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which data structure uses nodes and pointers?",
                'options' => ['Array', 'Linked List', 'Stack', 'Queue'],
                'answer' => 1, // B
                'explanation' => "A linked list consists of nodes where each node contains data and a pointer/reference to the next node.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "A stack uses which principle?",
                'options' => ['FIFO', 'LILO', 'LIFO', 'FILO'],
                'answer' => 2, // C
                'explanation' => "Stack follows Last-In-First-Out: the last element added is the first one removed.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which algorithm divides and conquers?",
                'options' => ['Bubble Sort', 'Merge Sort', 'Selection Sort', 'Insertion Sort'],
                'answer' => 1, // B
                'explanation' => "Merge Sort divides the array into halves, sorts each half recursively, then merges them back together.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "A graph consists of:",
                'options' => ['Arrays and pointers', 'Nodes and edges', 'Rows and columns', 'Keys and values'],
                'answer' => 1, // B
                'explanation' => "A graph is a collection of vertices (nodes) and edges that connect pairs of vertices.",
            ],
            [
                'part' => 'Object-Oriented Programming & Data Structures',
                'text' => "Which structure is best for hierarchical data?",
                'options' => ['Queue', 'Tree', 'Stack', 'Array'],
                'answer' => 1, // B
                'explanation' => "Trees represent hierarchical relationships with parent-child connections, perfect for organizational structures, file systems, etc.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "SQL stands for:",
                'options' => ['Structured Query Language', 'Sequential Query Language', 'System Query Language', 'Standard Question Language'],
                'answer' => 0, // A
                'explanation' => "SQL = Structured Query Language, the standard language for managing relational databases.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which SQL command retrieves data?",
                'options' => ['GET', 'SELECT', 'DISPLAY', 'FETCH'],
                'answer' => 1, // B
                'explanation' => "SELECT is the SQL command used to query and retrieve data from database tables.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which key uniquely identifies a record?",
                'options' => ['Foreign Key', 'Candidate Key', 'Primary Key', 'Composite Key'],
                'answer' => 2, // C
                'explanation' => "Primary Key uniquely identifies each record in a table and cannot contain NULL values.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which command removes a table permanently?",
                'options' => ['DELETE', 'REMOVE', 'DROP', 'CLEAR'],
                'answer' => 2, // C
                'explanation' => "DROP TABLE removes the table structure and all its data permanently from the database.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which normal form removes partial dependency?",
                'options' => ['1NF', '2NF', '3NF', 'BCNF'],
                'answer' => 1, // B
                'explanation' => "2NF (Second Normal Form) eliminates partial dependencies where a non-key attribute depends on only part of a composite primary key.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which SQL clause filters records?",
                'options' => ['ORDER BY', 'GROUP BY', 'WHERE', 'HAVING'],
                'answer' => 2, // C
                'explanation' => "WHERE filters rows before any grouping or aggregation occurs.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "A foreign key is used to:",
                'options' => ['Encrypt data', 'Link tables', 'Create indexes', 'Remove redundancy'],
                'answer' => 1, // B
                'explanation' => "A foreign key references the primary key of another table, creating a link between the two tables.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which command updates existing records?",
                'options' => ['MODIFY', 'CHANGE', 'UPDATE', 'EDIT'],
                'answer' => 2, // C
                'explanation' => "UPDATE modifies existing rows in a table based on specified conditions.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "ER model stands for:",
                'options' => ['Entity Relationship', 'External Relation', 'Entity Record', 'Extended Record'],
                'answer' => 0, // A
                'explanation' => "ER = Entity-Relationship model, used for designing databases by showing entities and their relationships.",
            ],
            [
                'part' => 'Database Systems (SQL)',
                'text' => "Which SQL function counts rows?",
                'options' => ['TOTAL()', 'SUM()', 'COUNT()', 'NUMBER()'],
                'answer' => 2, // C
                'explanation' => "COUNT() returns the number of rows that match a specified condition.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Which component manages hardware resources?",
                'options' => ['Compiler', 'Operating System', 'Database', 'Browser'],
                'answer' => 1, // B
                'explanation' => "The Operating System manages CPU, memory, I/O devices, and other hardware resources.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Deadlock occurs when:",
                'options' => ['CPU crashes', 'Two processes wait forever', 'Memory is full', 'System shuts down'],
                'answer' => 1, // B
                'explanation' => "Deadlock occurs when each process in a set is waiting for a resource held by another process in the same set, causing all to wait indefinitely.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Which scheduling algorithm uses time slices?",
                'options' => ['FCFS', 'SJF', 'Round Robin', 'Priority'],
                'answer' => 2, // C
                'explanation' => "Round Robin assigns a fixed time quantum (time slice) to each process in a circular order.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "RAM is:",
                'options' => ['Permanent memory', 'Secondary memory', 'Volatile memory', 'Optical memory'],
                'answer' => 2, // C
                'explanation' => "RAM is volatile memory, meaning its contents are lost when power is turned off.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Virtual memory uses:",
                'options' => ['Cache', 'Hard disk', 'ROM', 'Register'],
                'answer' => 1, // B
                'explanation' => "Virtual memory uses hard disk space as an extension of RAM when physical memory is insufficient.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Which memory is fastest?",
                'options' => ['RAM', 'Cache', 'ROM', 'Disk'],
                'answer' => 1, // B
                'explanation' => "Cache memory is closest to the CPU and provides the fastest access to frequently used data.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "A process in execution is called:",
                'options' => ['Program', 'Thread', 'Task', 'Job'],
                'answer' => 1, // B
                'explanation' => "A thread is the smallest unit of execution within a process. (Note: A process in execution is technically a \"process,\" but thread is the closest option here.)",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Which technique prevents deadlock?",
                'options' => ['Paging', 'Scheduling', 'Resource allocation', 'Deadlock avoidance'],
                'answer' => 3, // D
                'explanation' => "Deadlock avoidance uses algorithms like Banker's Algorithm to prevent deadlock by ensuring the system remains in a safe state.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Linux is an example of:",
                'options' => ['Application software', 'Utility software', 'Operating system', 'Firmware'],
                'answer' => 2, // C
                'explanation' => "Linux is an open-source operating system kernel and OS family.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Paging is used in:",
                'options' => ['CPU scheduling', 'Memory management', 'Networking', 'File processing'],
                'answer' => 1, // B
                'explanation' => "Paging is a memory management technique that divides memory into fixed-size pages.",
            ],
            [
                'part' => 'Networking',
                'text' => "Which protocol transfers web pages?",
                'options' => ['FTP', 'SMTP', 'HTTP', 'TCP'],
                'answer' => 2, // C
                'explanation' => "HTTP (HyperText Transfer Protocol) is used for transferring web pages over the internet.",
            ],
            [
                'part' => 'Networking',
                'text' => "IP stands for:",
                'options' => ['Internet Process', 'Internet Protocol', 'Internal Protocol', 'Interface Program'],
                'answer' => 1, // B
                'explanation' => "IP = Internet Protocol, responsible for addressing and routing data packets across networks.",
            ],
            [
                'part' => 'Networking',
                'text' => "Which device connects networks?",
                'options' => ['Hub', 'Switch', 'Router', 'Repeater'],
                'answer' => 2, // C
                'explanation' => "A router connects different networks and routes packets between them based on IP addresses.",
            ],
            [
                'part' => 'Networking',
                'text' => "HTTPS provides:",
                'options' => ['Compression', 'Encryption', 'Routing', 'Switching'],
                'answer' => 1, // B
                'explanation' => "HTTPS uses SSL/TLS encryption to secure data transmitted between a browser and a web server.",
            ],
            [
                'part' => 'Networking',
                'text' => "Which layer handles routing?",
                'options' => ['Transport', 'Session', 'Network', 'Physical'],
                'answer' => 2, // C
                'explanation' => "The Network layer (Layer 3) handles routing of packets between different networks.",
            ],
            [
                'part' => 'Networking',
                'text' => "DNS translates:",
                'options' => ['URLs to HTML', 'Domain names to IP addresses', 'IP to MAC', 'Binary to Decimal'],
                'answer' => 1, // B
                'explanation' => "DNS (Domain Name System) resolves human-readable domain names to IP addresses.",
            ],
            [
                'part' => 'Networking',
                'text' => "Which topology uses a central device?",
                'options' => ['Ring', 'Mesh', 'Star', 'Bus'],
                'answer' => 2, // C
                'explanation' => "Star topology connects all devices to a central hub or switch.",
            ],
            [
                'part' => 'Networking',
                'text' => "Which protocol sends emails?",
                'options' => ['SMTP', 'HTTP', 'FTP', 'SNMP'],
                'answer' => 0, // A
                'explanation' => "SMTP (Simple Mail Transfer Protocol) is used for sending emails.",
            ],
            [
                'part' => 'Networking',
                'text' => "LAN stands for:",
                'options' => ['Local Area Network', 'Long Area Network', 'Logical Access Network', 'Linked Area Network'],
                'answer' => 0, // A
                'explanation' => "LAN = Local Area Network, covering a small geographic area like an office or campus.",
            ],
            [
                'part' => 'Networking',
                'text' => "Which cable is commonly used in Ethernet?",
                'options' => ['Coaxial', 'Fiber optic', 'Twisted pair', 'USB'],
                'answer' => 2, // C
                'explanation' => "Twisted pair cable (Cat5e, Cat6) is the most common cable used in Ethernet networks.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "SDLC stands for:",
                'options' => ['Software Design Life Cycle', 'System Development Life Cycle', 'Software Development Life Cycle', 'Structured Development Life Cycle'],
                'answer' => 2, // C
                'explanation' => "SDLC = Software Development Life Cycle, the process of planning, creating, testing, and deploying software.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Which model follows sequential phases?",
                'options' => ['Agile', 'Spiral', 'Waterfall', 'RAD'],
                'answer' => 2, // C
                'explanation' => "Waterfall model follows a strict sequential order: requirements → design → implementation → testing → deployment.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "UML stands for:",
                'options' => ['Unified Modeling Language', 'Universal Modeling Language', 'User Machine Language', 'Unified Machine Logic'],
                'answer' => 0, // A
                'explanation' => "UML = Unified Modeling Language, a standard way to visualize and document software designs.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Which testing checks individual units?",
                'options' => ['Integration Testing', 'System Testing', 'Unit Testing', 'Acceptance Testing'],
                'answer' => 2, // C
                'explanation' => "Unit Testing tests individual components or modules in isolation.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Agile development emphasizes:",
                'options' => ['Documentation only', 'Customer collaboration', 'Long release cycles', 'No testing'],
                'answer' => 1, // B
                'explanation' => "Agile values customer collaboration over contract negotiation and emphasizes working software over comprehensive documentation.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "A feasibility study evaluates:",
                'options' => ['User interface', 'Database design', 'Project viability', 'Coding standards'],
                'answer' => 2, // C
                'explanation' => "A feasibility study assesses whether a project is viable in terms of technical, economic, operational, and schedule considerations.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Black-box testing focuses on:",
                'options' => ['Internal code', 'User requirements', 'Algorithm complexity', 'Memory usage'],
                'answer' => 1, // B
                'explanation' => "Black-box testing tests functionality against requirements without knowledge of internal code structure.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Requirement gathering occurs during:",
                'options' => ['Maintenance', 'Analysis', 'Deployment', 'Testing'],
                'answer' => 1, // B
                'explanation' => "Requirements are gathered during the analysis phase of SDLC.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Version control systems help manage:",
                'options' => ['Hardware', 'Databases', 'Source code changes', 'CPU scheduling'],
                'answer' => 2, // C
                'explanation' => "Version control systems (Git, SVN) track and manage changes to source code over time.",
            ],
            [
                'part' => 'Software Engineering',
                'text' => "Which document describes system functionality?",
                'options' => ['ER Diagram', 'SRS', 'DFD', 'Use Case'],
                'answer' => 1, // B
                'explanation' => "SRS (Software Requirements Specification) describes what the system should do and its functionality.",
            ],
            [
                'part' => 'Security',
                'text' => "A firewall is used to:",
                'options' => ['Speed up internet', 'Filter network traffic', 'Store data', 'Compile code'],
                'answer' => 1, // B
                'explanation' => "A firewall filters incoming and outgoing network traffic based on security rules.",
            ],
            [
                'part' => 'Security',
                'text' => "Malware designed to replicate itself is:",
                'options' => ['Trojan', 'Worm', 'Spyware', 'Adware'],
                'answer' => 1, // B
                'explanation' => "A worm is self-replicating malware that spreads across networks without user intervention.",
            ],
            [
                'part' => 'Security',
                'text' => "Phishing attacks attempt to:",
                'options' => ['Improve speed', 'Steal sensitive information', 'Encrypt files', 'Backup systems'],
                'answer' => 1, // B
                'explanation' => "Phishing tricks users into revealing sensitive information like passwords and credit card numbers.",
            ],
            [
                'part' => 'Security',
                'text' => "Which algorithm is symmetric?",
                'options' => ['RSA', 'AES', 'ECC', 'DSA'],
                'answer' => 1, // B
                'explanation' => "AES (Advanced Encryption Standard) is a symmetric key algorithm using the same key for encryption and decryption.",
            ],
            [
                'part' => 'Security',
                'text' => "Authentication verifies:",
                'options' => ['Data integrity', 'User identity', 'Network speed', 'File size'],
                'answer' => 1, // B
                'explanation' => "Authentication confirms the identity of a user or system.",
            ],
            [
                'part' => 'Security',
                'text' => "VPN stands for:",
                'options' => ['Virtual Private Network', 'Verified Public Network', 'Virtual Protocol Node', 'Visual Private Node'],
                'answer' => 0, // A
                'explanation' => "VPN = Virtual Private Network, which creates a secure, encrypted connection over a public network.",
            ],
            [
                'part' => 'Security',
                'text' => "Which malware disguises as legitimate software?",
                'options' => ['Trojan Horse', 'Worm', 'Virus', 'Ransomware'],
                'answer' => 0, // A
                'explanation' => "A Trojan Horse disguises itself as legitimate software to trick users into installing it.",
            ],
            [
                'part' => 'Security',
                'text' => "Encryption converts plaintext into:",
                'options' => ['Binary', 'Ciphertext', 'Decimal', 'Hexadecimal'],
                'answer' => 1, // B
                'explanation' => "Encryption transforms readable plaintext into unreadable ciphertext.",
            ],
            [
                'part' => 'Security',
                'text' => "Two-factor authentication improves:",
                'options' => ['Memory usage', 'Security', 'Routing', 'Compression'],
                'answer' => 1, // B
                'explanation' => "2FA adds an extra layer of security by requiring two different authentication factors.",
            ],
            [
                'part' => 'Security',
                'text' => "Which attack floods a server with traffic?",
                'options' => ['SQL Injection', 'DDoS', 'Spoofing', 'Sniffing'],
                'answer' => 1, // B
                'explanation' => "DDoS (Distributed Denial of Service) overwhelms a server with traffic from multiple sources.",
            ],
            [
                'part' => 'Web Development',
                'text' => "HTML is used to create:",
                'options' => ['Databases', 'Web structure', 'Network protocols', 'Operating systems'],
                'answer' => 1, // B
                'explanation' => "HTML defines the structure and content of web pages.",
            ],
            [
                'part' => 'Web Development',
                'text' => "CSS is mainly used for:",
                'options' => ['Database queries', 'Styling webpages', 'Routing packets', 'Encryption'],
                'answer' => 1, // B
                'explanation' => "CSS (Cascading Style Sheets) controls the visual presentation of web pages.",
            ],
            [
                'part' => 'Web Development',
                'text' => "JavaScript runs primarily on:",
                'options' => ['Database server', 'Browser', 'Router', 'Compiler'],
                'answer' => 1, // B
                'explanation' => "JavaScript runs client-side in the web browser.",
            ],
            [
                'part' => 'Web Development',
                'text' => "Which HTML tag creates a hyperlink?",
                'options' => ['`<img>`', '`<link>`', '`<a>`', '`<href>`'],
                'answer' => 2, // C
                'explanation' => "The `<a>` (anchor) tag creates hyperlinks.",
            ],
            [
                'part' => 'Web Development',
                'text' => "PHP is mainly used for:",
                'options' => ['Networking', 'Server-side scripting', 'Hardware design', 'Encryption'],
                'answer' => 1, // B
                'explanation' => "PHP is a server-side scripting language for creating dynamic web pages.",
            ],
            [
                'part' => 'Web Development',
                'text' => "Which method sends form data visibly in URL?",
                'options' => ['POST', 'GET', 'PUSH', 'SEND'],
                'answer' => 1, // B
                'explanation' => "GET appends form data to the URL as query parameters.",
            ],
            [
                'part' => 'Web Development',
                'text' => "REST API commonly uses:",
                'options' => ['HTTP', 'SMTP', 'FTP', 'TCP only'],
                'answer' => 0, // A
                'explanation' => "REST APIs use HTTP methods (GET, POST, PUT, DELETE).",
            ],
            [
                'part' => 'Web Development',
                'text' => "Bootstrap is a:",
                'options' => ['Database', 'CSS framework', 'Compiler', 'Protocol'],
                'answer' => 1, // B
                'explanation' => "Bootstrap is a popular CSS framework for responsive web design.",
            ],
            [
                'part' => 'Web Development',
                'text' => "Which HTML tag inserts an image?",
                'options' => ['`<image>`', '`<pic>`', '`<img>`', '`<src>`'],
                'answer' => 2, // C
                'explanation' => "The `<img>` tag embeds images in HTML.",
            ],
            [
                'part' => 'Web Development',
                'text' => "JSON is mainly used for:",
                'options' => ['Styling', 'Data exchange', 'Encryption', 'Routing'],
                'answer' => 1, // B
                'explanation' => "JSON (JavaScript Object Notation) is a lightweight data interchange format.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "AI stands for:",
                'options' => ['Automated Intelligence', 'Artificial Intelligence', 'Advanced Interface', 'Algorithmic Integration'],
                'answer' => 1, // B
                'explanation' => "AI = Artificial Intelligence.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Machine learning enables systems to:",
                'options' => ['Replace hardware', 'Learn from data', 'Build networks', 'Compress files'],
                'answer' => 1, // B
                'explanation' => "ML enables systems to learn patterns from data and improve with experience.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which algorithm is used for classification?",
                'options' => ['Linear Regression', 'Logistic Regression', 'K-Means', 'PCA'],
                'answer' => 1, // B
                'explanation' => "Logistic Regression is used for binary classification problems.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Neural networks are inspired by:",
                'options' => ['Databases', 'Human brain', 'CPU architecture', 'Operating systems'],
                'answer' => 1, // B
                'explanation' => "Neural networks are inspired by the structure and function of biological neurons in the human brain.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "NLP stands for:",
                'options' => ['Neural Logic Processing', 'Natural Language Processing', 'Network Layer Protocol', 'Numerical Logic Program'],
                'answer' => 1, // B
                'explanation' => "NLP = Natural Language Processing, enabling computers to understand human language.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Training data is used to:",
                'options' => ['Shutdown systems', 'Train models', 'Encrypt messages', 'Build hardware'],
                'answer' => 1, // B
                'explanation' => "Training data teaches machine learning models to recognize patterns.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which field focuses on robots?",
                'options' => ['Networking', 'Robotics', 'Cryptography', 'Multimedia'],
                'answer' => 1, // B
                'explanation' => "Robotics focuses on designing, building, and programming robots.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Supervised learning requires:",
                'options' => ['No data', 'Labeled data', 'Hardware devices', 'Encryption keys'],
                'answer' => 1, // B
                'explanation' => "Supervised learning requires labeled input-output pairs for training.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Deep learning is based on:",
                'options' => ['Linked lists', 'Neural networks', 'Routing algorithms', 'SQL queries'],
                'answer' => 1, // B
                'explanation' => "Deep learning uses multi-layered neural networks.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Chatbots commonly use:",
                'options' => ['NLP', 'FTP', 'SMTP', 'DNS'],
                'answer' => 0, // A
                'explanation' => "Chatbots use NLP to understand and respond to user input.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "CPU stands for:",
                'options' => ['Central Processing Unit', 'Computer Processing Unit', 'Core Program Unit', 'Central Program Utility'],
                'answer' => 0, // A
                'explanation' => "CPU = Central Processing Unit, the brain of the computer.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "ALU performs:",
                'options' => ['Storage', 'Arithmetic and Logic operations', 'Networking', 'Encryption'],
                'answer' => 1, // B
                'explanation' => "The ALU performs arithmetic and logical operations.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "ROM is:",
                'options' => ['Writable memory', 'Volatile memory', 'Non-volatile memory', 'Cache memory'],
                'answer' => 2, // C
                'explanation' => "ROM (Read-Only Memory) is non-volatile; its contents persist without power.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "How many digits are in a binary number system?",
                'options' => ['8', '10', '2', '16'],
                'answer' => 2, // C
                'explanation' => "Binary uses only two digits: 0 and 1.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "Which generation introduced integrated circuits?",
                'options' => ['First', 'Second', 'Third', 'Fourth'],
                'answer' => 2, // C
                'explanation' => "Third generation computers introduced integrated circuits (ICs).",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "Compiler converts:",
                'options' => ['Machine code to English', 'High-level language to machine code', 'Binary to decimal', 'Hardware to software'],
                'answer' => 1, // B
                'explanation' => "A compiler translates high-level source code into machine code.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "Which storage has the largest capacity?",
                'options' => ['CD', 'DVD', 'Blu-ray', 'Hard Disk'],
                'answer' => 3, // D
                'explanation' => "Hard disks store terabytes of data, far more than optical media.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "Unicode is used for:",
                'options' => ['Compression', 'Character encoding', 'Networking', 'Scheduling'],
                'answer' => 1, // B
                'explanation' => "Unicode is a character encoding standard supporting most writing systems.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "Which device provides hard copy output?",
                'options' => ['Monitor', 'Scanner', 'Printer', 'Speaker'],
                'answer' => 2, // C
                'explanation' => "A printer produces physical (hard copy) output on paper.",
            ],
            [
                'part' => 'Computer Architecture',
                'text' => "Cloud computing provides:",
                'options' => ['Local storage only', 'Internet-based services', 'CPU manufacturing', 'BIOS programming'],
                'answer' => 1, // B
                'explanation' => "Cloud computing delivers computing services over the internet.",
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

