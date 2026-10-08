<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BSITMockExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding BS IT Mock Exam...');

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

        // 2. Resolve or create Information Technology Department
        $departmentId = DB::table('departments')
            ->where('name', 'Information Technology')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Information Technology',
                'abbreviation' => 'IT',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => 'BS IT Mock Exam'],
            [
                'description' => 'BS IT Comprehensive Exit Mock Examination with 100 detailed questions, answers, and explanations.',
                'academic_year' => '2023',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 150,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topic resolution helper
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache) {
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
                'part' => 'Distributed Database Systems',
                'text' => "______ determines the extent to which individual nodes or DBs in a connected DDB can operate independently.",
                'options' => ['Transparency', 'tolerance', 'autonomy', 'scalability'],
                'answer' => 2, // C
                'explanation' => "Autonomy.",
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => "In relational databases, ______ values indicate unknown, missing, or nonapplicable data.",
                'options' => ['primary key', 'Foreign key', 'Default', 'Null'],
                'answer' => 3, // D
                'explanation' => "NULL.",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "What is the term used to describe the process of assigning each fragment or copy of a fragment to a particular site?",
                'options' => ['Data normalization', 'Data distribution', 'Replication schema', 'Partial replication'],
                'answer' => 1, // B
                'explanation' => "Data distribution/allocation.",
            ],
            [
                'part' => 'Distributed Concurrency Control',
                'text' => "In which type of distributed concurrency control based on distinguished copy of a Data Item does all distinguished copies kept at the same site?",
                'options' => ['Particular copy', 'Primary site technique', 'Primary site with backup', 'Primary copy method'],
                'answer' => 1, // B
                'explanation' => "Primary site technique.",
            ],
            [
                'part' => 'Database Systems & Data Modeling',
                'text' => "______ used to interpret the meaning of the data elements corresponding to that attribute.",
                'options' => ['Relation', 'Domain', 'Tuple', 'Schema'],
                'answer' => 1, // B
                'explanation' => "Domain.",
            ],
            [
                'part' => 'Database Systems & Integrity Constraints',
                'text' => "______ Not explicit schema-based constraints that can be expressed in the relational model",
                'options' => ['Key constraints', 'Entity integrity', 'Referential integrity', 'Application base constraint'],
                'answer' => 3, // D
                'explanation' => "Application base constraint.",
            ],
            [
                'part' => 'Database Systems & Concurrency',
                'text' => "______ Occurs when two transactions that access the same database items have operations interleaved",
                'options' => ['Lost update problem', 'Temporary update problem', 'Incorrect summary problem', 'Unrepeatable read'],
                'answer' => 0, // A
                'explanation' => "Lost update problem.",
            ],
            [
                'part' => 'Database Systems & Recovery',
                'text' => "______ is a mechanism where all the previous logs are removed from the system and stored permanently.",
                'options' => ['Abort', 'Commit', 'Checkpoint', 'Rollback'],
                'answer' => 2, // C
                'explanation' => "Checkpoint.",
            ],
            [
                'part' => 'Software Engineering & Analysis',
                'text' => "______ determines the requirements of end-users and develop specifications.",
                'options' => ['database administrators', 'application programmers', 'system analyst', 'auditors'],
                'answer' => 2, // C
                'explanation' => "System analyst.",
            ],
            [
                'part' => 'Database Systems & SQL DDL',
                'text' => "The SQL ALTER statement can be used to",
                'options' => ['Change the table structure', 'Change the table data', 'Add rows', 'Delete rows'],
                'answer' => 0, // A
                'explanation' => "Change table structure.",
            ],
            [
                'part' => 'Database Security',
                'text' => "Security is a typical DBMS function aims to protect databases from",
                'options' => ['Data Visualization', 'Unauthorized access', 'Data loss', 'A and B'],
                'answer' => 1, // B
                'explanation' => "Unauthorized access.",
            ],
            [
                'part' => 'Database Systems & Isolation Levels',
                'text' => "In which type of isolation level does Transactions must acquire long duration read locks?",
                'options' => ['Serializability', 'Read committed', 'Read uncommitted', 'Repeatable read'],
                'answer' => 3, // D
                'explanation' => "Repeatable read.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which best describes a class in OOP?",
                'options' => ['A specific instance', 'A blueprint that defines properties and methods', 'A function', 'A collection of variables'],
                'answer' => 1, // B
                'explanation' => "Blueprint.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "What principle allows us to hide internal implementation details and only expose functionality through methods?",
                'options' => ['Inheritance', 'Polymorphism', 'Encapsulation', 'Abstraction'],
                'answer' => 2, // C
                'explanation' => "Encapsulation.",
            ],
            [
                'part' => 'Software Engineering & System Modeling',
                'text' => "During system analysis, the team creates multiple models. What benefit does this offer?",
                'options' => ['Simplifies modeling', 'Comprehensive view using different perspectives', 'Reduces time', 'Introduces complexity'],
                'answer' => 1, // B
                'explanation' => "Comprehensive view.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "An analyst is developing a model to document different states a \"Product Order\" can go through. Which modeling technique?",
                'options' => ['Class diagram', 'Use case diagram', 'State diagram', 'Sequence diagram'],
                'answer' => 2, // C
                'explanation' => "State diagram.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which UML relationship best represents the interaction between \"Add to Cart\" and \"Checkout\" use cases?",
                'options' => ['Generalization', 'Include', 'Extend', 'Association'],
                'answer' => 2, // C
                'explanation' => "Extend.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which UML diagram is MOST suitable for capturing high-level interactions between users and the system?",
                'options' => ['Class Diagram', 'Sequence Diagram', 'Activity Diagram', 'Use Case Diagram'],
                'answer' => 3, // D
                'explanation' => "Use Case Diagram.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which UML element would represent the transition between \"Available\" and \"Borrowed\" states?",
                'options' => ['State', 'Event', 'Guard condition', 'Action'],
                'answer' => 1, // B
                'explanation' => "Event triggers transition.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "What type of UML relationship would you use to show that a Book can be borrowed by a member?",
                'options' => ['Generalization', 'Association', 'Aggregation', 'Composition'],
                'answer' => 1, // B
                'explanation' => "Association.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Which statement is CORRECT about implementing polymorphism with interfaces and abstract classes?",
                'options' => ['All concrete subclasses must override methods', 'Interfaces can only define abstract methods, abstract classes can have concrete implementations', 'Polymorphism solely through method overloading', 'Interfaces promote tight coupling'],
                'answer' => 1, // B
                'explanation' => "Interfaces only abstract methods; abstract classes can have concrete.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "When method overloading is determined?",
                'options' => ['At run time', 'At compile time', 'At coding time', 'At execution time'],
                'answer' => 1, // B
                'explanation' => "Compile time.",
            ],
            [
                'part' => 'Programming Paradigms',
                'text' => "One of the following is major emphasis of Structural programming paradigm.",
                'options' => ['Data structures and their manipulation', 'Encapsulating data and behavior', 'Procedures and functions as building blocks', 'Inheritance and polymorphism'],
                'answer' => 2, // C
                'explanation' => "Procedures and functions.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which statement about data structures is true regarding OOP but not structured programming?",
                'options' => ['Statically allocated', 'Cannot contain objects', 'Can be changed after declaration', 'Cannot represent database schema'],
                'answer' => 2, // C
                'explanation' => "Can be changed after declaration.",
            ],
            [
                'part' => 'Software Engineering & Architecture',
                'text' => "What design principle is crucial for maintainability and scalability?",
                'options' => ['Loose coupling', 'Code duplication', 'Tight coupling', 'Global variables'],
                'answer' => 0, // A
                'explanation' => "Loose coupling.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Which feature of OOP is indicated by the following code?\n\nclass Student{ int marks; }\nclass Topper extends Student{ private int age; public Topper(int age){ this.age = age; } }",
                'options' => ['Encapsulation and Inheritance', 'Inheritance and polymorphism', 'Polymorphism', 'Inheritance'],
                'answer' => 3, // D
                'explanation' => "Inheritance.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Consider the following snippet of code, which statement is correct?\n\nclass Base{\n    public Base(){ System.out.print(\"Base \"); }\n    public Base(String s){ System.out.print(\"Base: \"+ s); }\n}",
                'options' => ['Removing Stmt-1 makes program compilable', 'Removing both Stmt-1 and Stmt-2', 'Removing Stmt-2', 'Removing Stmt-1'],
                'answer' => 0, // A
                'explanation' => "Removing Stmt-1 makes it compilable.",
            ],
            [
                'part' => 'Java Language Fundamentals',
                'text' => "Which statement is INCORRECT about the Final keyword in Java?",
                'options' => ['Final variable cannot be changed', 'Final method cannot be overridden', 'Final method cannot be inherited', 'Final class cannot be extended'],
                'answer' => 2, // C
                'explanation' => "Final methods CAN be inherited.",
            ],
            [
                'part' => 'Object-Oriented Design & Polymorphism',
                'text' => "Which approach best utilizes polymorphism and I/O functionality?",
                'options' => ['Base class FileWriter with subclasses', 'Single FileWriter with overloaded methods', 'Separate functions', 'Interface Writable with separate classes'],
                'answer' => 3, // D
                'explanation' => "Interface Writable with separate classes.",
            ],
            [
                'part' => 'Java Language & Interfaces',
                'text' => "Assume a class implements two interfaces, both with a method named draw(). Which statement is true?",
                'options' => ['Must have two separate methods', 'Compiler throws error', 'Can choose to implement only one draw() method', 'Needs to explicitly specify which interface\'s draw()'],
                'answer' => 2, // C
                'explanation' => "One draw() method satisfies both.",
            ],
            [
                'part' => 'Java Collections Framework',
                'text' => "Which class is used to generate an array which can increase and decrease size automatically?",
                'options' => ['ArrayList()', 'DynamicList()', 'LinkedList()', 'Set()'],
                'answer' => 0, // A
                'explanation' => "ArrayList.",
            ],
            [
                'part' => 'Java Memory Management',
                'text' => "What is the use of the finalize() method in Java?",
                'options' => ['Define object\'s behavior when explicitly garbage collected', 'Called by garbage collector before object reclaimed', 'Manual memory management', 'Called by constructor'],
                'answer' => 1, // B
                'explanation' => "Called by garbage collector before reclamation.",
            ],
            [
                'part' => 'Java Multithreading & Scheduling',
                'text' => "What will happen if two thread of the same priority are called to be processed simultaneously?",
                'options' => ['Lexicographically first', 'Both executed simultaneously', 'None executed', 'Dependent on operating system'],
                'answer' => 3, // D
                'explanation' => "OS-dependent.",
            ],
            [
                'part' => 'Java Arrays & Standard Library',
                'text' => "What is the output of the following program?\n\nint array[] = new int[5];\nfor (int i = 5; i > 0; i--)\n    array[5-i] = i;\nArrays.fill(array, 1, 4, 8);\nfor (int i = 0; i < 5; i++)\n    System.out.print(array[i]);",
                'options' => ['58881', '12885', '12845', '54881'],
                'answer' => 0, // A
                'explanation' => "Initial: [5,4,3,2,1], after fill(1,4,8): [5,8,8,8,1] = 58881.",
            ],
            [
                'part' => 'Java Exception Handling',
                'text' => "What will be the output of the following Java program?\n\ntry { int a, b; b = args.length; System.out.print(\"A\"); a = 5 / b; }\ncatch(ArithmeticException e) { System.out.print(\"B\"); }",
                'options' => ['A', 'Compilation Error', 'AB', 'Runtime Error'],
                'answer' => 2, // C
                'explanation' => "Prints A then B (if no args).",
            ],
            [
                'part' => 'Java Multithreading',
                'text' => "What will be the output of the following? (Thread join example)",
                'options' => ['Prints 012', 'Prints 012 and then Runtime Error', 'Compilation Error', 'Nothing displayed'],
                'answer' => 0, // A
                'explanation' => "Prints 012.",
            ],
            [
                'part' => 'Web Development & Client-Side',
                'text' => "Which language is primarily used for client-side scripting in web development?",
                'options' => ['Python', 'Java', 'JavaScript', 'C++'],
                'answer' => 2, // C
                'explanation' => "JavaScript.",
            ],
            [
                'part' => 'Web Development & HTML',
                'text' => "What is the primary purpose of HTML in web development?",
                'options' => ['Add interactivity', 'Define structure and content', 'Handle communication', 'Create animations'],
                'answer' => 1, // B
                'explanation' => "Define structure and content.",
            ],
            [
                'part' => 'Web Development & Debugging',
                'text' => "When encountering a JavaScript error, the first step in debugging should be:",
                'options' => ['Ignoring', 'Reading error message and identifying line', 'Rewriting code', 'Searching online'],
                'answer' => 1, // B
                'explanation' => "Read error, identify line.",
            ],
            [
                'part' => 'Web Security & Architecture',
                'text' => "Which is NOT a recommended practice for security on e-commerce website?",
                'options' => ['Validating user input on client-side to prevent malicious code injection', 'Encrypting sensitive data on server-side', 'Using HTTPS'],
                'answer' => 0, // A
                'explanation' => "Client-side validation alone is insufficient.",
            ],
            [
                'part' => 'Web Development & Backend Processing',
                'text' => "How would you ensure a username is unique before storing in database?",
                'options' => ['JavaScript check', 'Server-side code to query database', 'Rely on database', 'No way to guarantee'],
                'answer' => 1, // B
                'explanation' => "Server-side query.",
            ],
            [
                'part' => 'Web Development & Form Processing',
                'text' => "Which combination best represents how form data would be processed for server-side validation and storage?",
                'options' => ['Client-side validation with JavaScript and server-side processing', 'Only client-side', 'Only server-side', 'Client-side with browser storage'],
                'answer' => 0, // A
                'explanation' => "Client-side + server-side.",
            ],
            [
                'part' => 'Web Development & Client-Side Scripting',
                'text' => "How can you use client-side scripting to enhance UX without full page reload?",
                'options' => ['Submit form', 'JavaScript to handle button click and update content dynamically', 'Re-render entire page', 'Cannot handle button clicks'],
                'answer' => 1, // B
                'explanation' => "JavaScript dynamic updates.",
            ],
            [
                'part' => 'Web Architecture & Content Management',
                'text' => "Which approach is most effective for managing content for efficient searching and display?",
                'options' => ['Individual web pages', 'Single long webpage', 'Database with server-side scripting', 'Client-side search'],
                'answer' => 2, // C
                'explanation' => "Database + server-side scripting.",
            ],
            [
                'part' => 'Web Optimization & Multimedia',
                'text' => "How would you optimize website's content management for hundreds of high-resolution images?",
                'options' => ['Full resolution on single page', 'Single large image', 'Database with thumbnails and on-demand full-size', 'Upload directly into HTML'],
                'answer' => 2, // C
                'explanation' => "Database with thumbnails.",
            ],
            [
                'part' => 'Web Architecture & CMS',
                'text' => "How would you ensure efficient content management for a news organization with daily updates?",
                'options' => ['Static HTML pages', 'CMS', 'User-submitted articles', 'Single long webpage'],
                'answer' => 1, // B
                'explanation' => "CMS.",
            ],
            [
                'part' => 'Operating Systems & Concurrency',
                'text' => "What concurrency control mechanism would be most effective in preventing data inconsistencies?",
                'options' => ['No controls', 'Semaphores', 'Cookies', 'Hyperlinks'],
                'answer' => 1, // B
                'explanation' => "Semaphores.",
            ],
            [
                'part' => 'Software Performance & Optimization',
                'text' => "Which approach is MOST effective for analyzing and improving concurrency issues?",
                'options' => ['Increase hardware', 'Use profiling tools', 'Limit concurrent clients', 'Rewrite system'],
                'answer' => 1, // B
                'explanation' => "Profiling tools.",
            ],
            [
                'part' => 'Network Protocols & Security',
                'text' => "Which element is MOST crucial for ensuring data integrity and security in communication protocol?",
                'options' => ['Clear language', 'Defining format', 'Encryption and authentication', 'Error codes'],
                'answer' => 2, // C
                'explanation' => "Encryption and authentication.",
            ],
            [
                'part' => 'IT Project Management & Quality',
                'text' => "______ is the main process of quality management to identify quality standards and how to satisfy them.",
                'options' => ['Planning quality', 'Quality assurance', 'Perform quality control', 'Statistical analysis'],
                'answer' => 0, // A
                'explanation' => "Planning quality.",
            ],
            [
                'part' => 'IT Project Management & Scope',
                'text' => "Dawit is happy all deliverables accomplished. Next step to verify project scope by client?",
                'options' => ['Ask client to pay', 'Award team', 'Offer party', 'Ask client to conduct inspection'],
                'answer' => 3, // D
                'explanation' => "Client inspection.",
            ],
            [
                'part' => 'IT Project Management & Risk',
                'text' => "As project manager, you would identify new risks in which process of risk management?",
                'options' => ['Risks Response', 'Risk Identification', 'Qualitative Risk Analysis', 'Risks Monitor and control'],
                'answer' => 3, // D
                'explanation' => "Monitor and control.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "What is the purpose of a project charter in software development?",
                'options' => ['Document resources and budget', 'Define scope, objectives, and stakeholders', 'Identify and mitigate risks', 'Schedule tasks'],
                'answer' => 1, // B
                'explanation' => "Define scope, objectives, stakeholders.",
            ],
            [
                'part' => 'Quality Management & Statistical Tools',
                'text' => "Which chart may you use for uncontrolled random or non-random process variations?",
                'options' => ['Control chart', 'Pareto chart', 'Histogram', 'Run chart'],
                'answer' => 0, // A
                'explanation' => "Control chart.",
            ],
            [
                'part' => 'Computer Networks & Subnetting',
                'text' => "A company has network 192.168.1.64/26. Wants two subnetworks for 10 and 18 hosts. Which two networks?",
                'options' => ['192.168.1.16/28 and 192.168.1.64/27', '192.168.1.64/27 and 192.168.1.128/27', '192.168.1.64/27 and 192.168.1.96/28', '192.168.1.96/28 and 192.168.1.192/28'],
                'answer' => 0, // A
                'explanation' => "/28 for 10 hosts, /27 for 18 hosts.",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "Which layer in TCP/IP model is used for formatting, compressing, and encrypting data?",
                'options' => ['Internetwork', 'Session', 'Application', 'Presentation'],
                'answer' => 3, // D
                'explanation' => "Presentation.",
            ],
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => "When is UDP preferred over TCP?",
                'options' => ['When client sends segment', 'When all data must be fully received', 'When application can tolerate some loss', 'When segments must arrive in specific sequence'],
                'answer' => 2, // C
                'explanation' => "Can tolerate loss.",
            ],
            [
                'part' => 'Computer Networks & TCP Handshake',
                'text' => "Which two flags in TCP header are used in TCP three-way handshake?",
                'options' => ['ACK and SYN', 'PSH and RST', 'ACK and FIN', 'SYN and URG'],
                'answer' => 0, // A
                'explanation' => "ACK and SYN.",
            ],
            [
                'part' => 'Computer Networks & Encapsulation',
                'text' => "A web client sends a request for a webpage. What is the correct order of protocol stack?",
                'options' => ['HTTP,IP,TCP,Ethernet', 'HTTP,TCP,IP,Ethernet', 'Ethernet,IP,TCP,HTTP', 'HTTP,Ethernet,IP,TCP'],
                'answer' => 1, // B
                'explanation' => "HTTP, TCP, IP, Ethernet.",
            ],
            [
                'part' => 'Operating Systems & Networking',
                'text' => "What command can be used on a Windows PC to see the IP configuration?",
                'options' => ['ping', 'ipconfig', 'show interfaces', 'show ip interface brief'],
                'answer' => 1, // B
                'explanation' => "ipconfig.",
            ],
            [
                'part' => 'Computer Networks & Media',
                'text' => "Which guided transmission media is best suited for high-speed, long-distance communication?",
                'options' => ['Coaxial', 'Twisted Pair', 'Satellite', 'Fiber Optic'],
                'answer' => 3, // D
                'explanation' => "Fiber Optic.",
            ],
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => "What method ensures packets are not dropped because too much data is being sent too quickly?",
                'options' => ['Encapsulation', 'Flow control', 'Access method', 'Response timeout'],
                'answer' => 1, // B
                'explanation' => "Flow control.",
            ],
            [
                'part' => 'Computer Networks & DHCP',
                'text' => "What benefit does DHCP provide for a network?",
                'options' => ['Hosts always have same IP', 'Users can refer to locations by name', 'Hosts get IP without manual configuration', 'Duplicate addresses cannot occur'],
                'answer' => 2, // C
                'explanation' => "Automatic IP configuration.",
            ],
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => "What is the purpose of the MOTD command?\n\nMulti-SW2(config)#banner motd #UNAUTHORISED ACCESS IS NOT ALLOWED#",
                'options' => ['Display message when user accesses switch', 'Only admin group can telnet', 'Force password', 'Display message when enable command'],
                'answer' => 0, // A
                'explanation' => "Display message on access.",
            ],
            [
                'part' => 'Computer Networks & Routing',
                'text' => "Which device performs the function of determining the path that messages should take through internetworks?",
                'options' => ['Router', 'Firewall', 'Web server', 'DSL modem'],
                'answer' => 0, // A
                'explanation' => "Router.",
            ],
            [
                'part' => 'Computer Networks & Inter-VLAN Routing',
                'text' => "Why router-on-stick method is recommended inter-VLAN communication?",
                'options' => ['Single interface for single VLAN', 'Single interface for multiple VLAN by using IEEE 802.1q', 'Multiple interfaces for single VLAN', 'Multiple interfaces for single VLAN by encapsulation'],
                'answer' => 1, // B
                'explanation' => "Single interface, multiple VLANs via 802.1q.",
            ],
            [
                'part' => 'Computer Networks & Monitoring',
                'text' => "Which is a common network monitoring tool?",
                'options' => ['Ping and traceroute', 'SNMP and NetFlow', 'Wireshark and tcpdump', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Computer Networks & Syslog',
                'text' => "A network administrator configured syslog with a level 2 trap. Which logs would be generated?",
                'options' => ['Alerts, and Critical', 'Alerts, Errors and Emergency', 'Critical, Alert, and Emergency', 'Critical, Error, and Emergency'],
                'answer' => 2, // C
                'explanation' => "Critical, Alert, Emergency.",
            ],
            [
                'part' => 'Network Security Devices',
                'text' => "Which network device used for managing a network security?",
                'options' => ['Firewall', 'Router', 'Switch', 'Transparent Bridge'],
                'answer' => 0, // A
                'explanation' => "Firewall.",
            ],
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => "Which command will back up the configuration stored in NVRAM to a TFTP server?",
                'options' => ['copy running-config tftp', 'copy tftp running-config', 'copy startup-config tftp', 'copy tftp startup-config'],
                'answer' => 2, // C
                'explanation' => "copy startup-config tftp.",
            ],
            [
                'part' => 'Computer Networks & Device Management',
                'text' => "Which access method is commonly used to manage network devices when there is no direct network connectivity?",
                'options' => ['Telnet', 'SSH', 'VPN', 'Console'],
                'answer' => 3, // D
                'explanation' => "Console.",
            ],
            [
                'part' => 'Computer Networks & Spanning Tree Protocol',
                'text' => "What is the purpose of Spanning Tree Protocol (STP) in a network?",
                'options' => ['Prevent network loops and ensure redundancy', 'Route traffic', 'Encrypt traffic', 'Increase speed'],
                'answer' => 0, // A
                'explanation' => "Prevent loops, ensure redundancy.",
            ],
            [
                'part' => 'Computer Networks & Switching',
                'text' => "Which switch port modes is used to connect end devices to a switch?",
                'options' => ['Access', 'Trunk', 'Dynamic', 'Routed'],
                'answer' => 0, // A
                'explanation' => "Access.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which is not part of an android main component?",
                'options' => ['Activity', 'Service', 'Content provider', 'Layout'],
                'answer' => 3, // D
                'explanation' => "Layout (it's a resource).",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which android activity life cycle method brings an activity to the foreground and enables user interaction?",
                'options' => ['onCreate()', 'onResume()', 'onDestroy()', 'onPause()'],
                'answer' => 1, // B
                'explanation' => "onResume().",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which code displays \"hello mock\" when button bt is clicked?",
                'options' => ['Toast inside onClick', 'Wrong Toast syntax', 'Correct Toast syntax', 'None'],
                'answer' => 2, // C
                'explanation' => "Correct Toast syntax.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which android library is used for drawing?",
                'options' => ['Media player', 'Canvas', 'Drawer', 'None'],
                'answer' => 1, // B
                'explanation' => "Canvas.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which android library is used to store color information of drawing?",
                'options' => ['Canvas', 'Paint', 'MediaEncoder', 'None'],
                'answer' => 1, // B
                'explanation' => "Paint.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which android libraries is used to play audio and video?",
                'options' => ['Media encoder', 'MediaPlayer', 'Audioplayer', 'VideoPlayer'],
                'answer' => 1, // B
                'explanation' => "MediaPlayer.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which is not true about android studio architecture?",
                'options' => ['Drawable folder found in res folder', 'Color stored in values folder', 'Java file placed in res folder', 'Java file and resource placed in main folder'],
                'answer' => 2, // C
                'explanation' => "Java files placed in java folder, not res.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which widget is suitable to display data from an adapter or an array?",
                'options' => ['TextView', 'ImageView', 'ListView', 'EditText'],
                'answer' => 2, // C
                'explanation' => "ListView.",
            ],
            [
                'part' => 'Computer Networks & VLANs',
                'text' => "Which is a method for managing network devices that involves grouping them based on function or location?",
                'options' => ['NAT', 'VPN', 'DMZ', 'VLAN'],
                'answer' => 3, // D
                'explanation' => "VLAN.",
            ],
            [
                'part' => 'Operating Systems & Administration',
                'text' => "Which is a method for granting a user administrative privilege in Windows?",
                'options' => ['Adding to Administrators group', 'Changing password', 'Enabling Remote Desktop', 'None'],
                'answer' => 0, // A
                'explanation' => "Add to Administrators group.",
            ],
            [
                'part' => 'Operating Systems & Linux Administration',
                'text' => "Which is a method for managing group membership in Linux?",
                'options' => ['groupmod', 'usermod', 'passwd', 'chown'],
                'answer' => 1, // B
                'explanation' => "usermod.",
            ],
            [
                'part' => 'Operating Systems & Windows',
                'text' => "Which is a method for restoring a system image backup in Windows?",
                'options' => ['System Configuration', 'System Restore', 'Command Prompt', 'Backup and Restore tool'],
                'answer' => 3, // D
                'explanation' => "Backup and Restore tool.",
            ],
            [
                'part' => 'Operating Systems & Windows Administration',
                'text' => "Which is a tool used for remotely administering a Windows computer?",
                'options' => ['Remote Desktop Connection', 'Terminal', 'SSH', 'Telnet'],
                'answer' => 0, // A
                'explanation' => "Remote Desktop Connection.",
            ],
            [
                'part' => 'Information Security',
                'text' => "If you make Flaw in your system design, implementation or deployment that could be exploited...",
                'options' => ['Security policy', 'Threat', 'Attack', 'Vulnerability'],
                'answer' => 3, // D
                'explanation' => "Vulnerability.",
            ],
            [
                'part' => 'Information Security & Cyber Attacks',
                'text' => "Which threat/attack may make the network unavailable for a user?",
                'options' => ['Reconnaissance', 'Denial of Service', 'Man-in-the-middle', 'Direct-access'],
                'answer' => 1, // B
                'explanation' => "Denial of Service.",
            ],
            [
                'part' => 'Information Security Governance',
                'text' => "If organization stated as every \"employee must change password within every 6 days\". This is example of?",
                'options' => ['Security requirement', 'Security control', 'Security policy', 'Security objective'],
                'answer' => 2, // C
                'explanation' => "Security policy.",
            ],
            [
                'part' => 'Computer Hardware & Expansion Buses',
                'text' => "Which bus slot provides the highest video performance?",
                'options' => ['PCI', 'SCSI', 'AGP', 'PCI-e'],
                'answer' => 2, // C
                'explanation' => "AGP (based on exam key).",
            ],
            [
                'part' => 'Computer Hardware & Peripherals',
                'text' => "Your client wants to buy laptops that can be expanded with additional ports. Which of the following?",
                'options' => ['Port replicator', 'USB hub', 'Mobile PCI Express Module', 'Docking station'],
                'answer' => 3, // D
                'explanation' => "Docking station.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "What is a recommended method of preventing overheating in a computer system?",
                'options' => ['Defragmenting hard drive', 'Ensuring proper ventilation and cleaning dust off fans', 'Installing antivirus', 'Upgrading RAM'],
                'answer' => 1, // B
                'explanation' => "Ventilation and cleaning.",
            ],
            [
                'part' => 'Computer Hardware & Architecture',
                'text' => "Which component of a computer is responsible for sending visual output to a monitor?",
                'options' => ['Graphics Card', 'CPU', 'Motherboard', 'Power Supply Unit'],
                'answer' => 0, // A
                'explanation' => "Graphics Card.",
            ],
            [
                'part' => 'Data Center Safety & Maintenance',
                'text' => "A fire extinguisher that is suitable for combustible metals.",
                'options' => ['Class A', 'Class B', 'Class ABC', 'Class D'],
                'answer' => 3, // D
                'explanation' => "Class D.",
            ],
            [
                'part' => 'Computer Hardware & Firmware Security',
                'text' => "Which password is used in the BIOS(CMOS) to prevent end users from accessing BIOS content?",
                'options' => ['System', 'User', 'Administrator', 'Local'],
                'answer' => 0, // A
                'explanation' => "System.",
            ],
            [
                'part' => 'Enterprise Application Development & ADO.NET',
                'text' => "What is the proper code to put data into the dataset called CustomerDataset using CustomerDataAdapter?",
                'options' => ['CustomerDataset.Fill(CustomerDataAdapter)', 'CustomerDataAdapter.Fill(CustomerDataset)', 'CustomerDataset.Load(CustomerDataAdapter)', 'CustomerDataAdapter.Load(CustomerDataset)'],
                'answer' => 1, // B
                'explanation' => "CustomerDataAdapter.Fill(CustomerDataset).",
            ],
            [
                'part' => 'Event-Driven Programming',
                'text' => "What is the key difference between standard programming and event-driven programming?",
                'options' => ['Standard only text-based', 'Event-driven doesn\'t require user input', 'Standard is faster', 'Event-driven relies on user actions'],
                'answer' => 3, // D
                'explanation' => "Relies on user actions.",
            ],
            [
                'part' => 'Programming Fundamentals & VB.NET',
                'text' => "You want to perform a case-insensitive string comparison in VB.NET. Which option?",
                'options' => ['StrComp with vbTextCompare', '= operator with ComparisonOption.IgnoreCase', 'Compare method with StringComparison.OrdinalIgnoreCase', 'Cannot perform'],
                'answer' => 2, // C
                'explanation' => "Compare with OrdinalIgnoreCase.",
            ],
            [
                'part' => 'Event-Driven Programming',
                'text' => "Which is an example of an event-driven application in VB.NET?",
                'options' => ['Calculator console', 'Web scraper scheduled', 'Video game using arrow keys', 'Batch processing script'],
                'answer' => 2, // C
                'explanation' => "Video game.",
            ],
            [
                'part' => 'Event-Driven Programming & UI Controls',
                'text' => "Which type of VB.NET control would you use to display a table of data?",
                'options' => ['DataGridView', 'ListBox', 'TreeView', 'TextBox'],
                'answer' => 0, // A
                'explanation' => "DataGridView.",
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
            $labels = ['a', 'b', 'c', 'd', 'e'];

            foreach ($questions as $q) {
                $topicId = $getTopicId($q['part']);
                $correctIdx = $q['answer'];
                $correctText = $q['options'][$correctIdx] ?? ($q['options'][0] ?? '');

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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for BS IT Mock Exam (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

