<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITExitModel2024Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding IT Exit Model 2024...');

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
            ->where('topic_name', 'Information Technology')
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
            ['exam_title' => 'IT Exit Model 2024'],
            [
                'description' => 'IT Exit Model Exam 2024 – Comprehensive Questions with Answers & Explanations',
                'academic_year' => '2024',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 180,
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

        // 5. 130 Questions Data Definition
        $questions = [
            // Question 1
            [
                'part' => 'Web Development & PHP',
                'text' => 'Which of the following PHP functions is used to connect to a MySQL database?',
                'options' => ['mysql_con()', 'mysqli_connect()', 'pg_connect()', 'db_connect()'],
                'answer' => 1, // B
                'explanation' => '`mysqli_connect()` is the standard PHP function to connect to a MySQL database. `pg_connect()` is for PostgreSQL.',
            ],
            // Question 2
            [
                'part' => 'Computer Networks & Data Link Layer',
                'text' => 'Which one of the following is NOT a component of Data Link Layer frames?',
                'options' => ['MAC address of the source', 'IP address of the destination', 'Control options and frame check sequence', 'Data payload'],
                'answer' => 1, // B
                'explanation' => 'Frames operate at Data Link Layer (Layer 2) and contain MAC addresses. IP addresses belong to Network Layer (Layer 3) packets.',
            ],
            // Question 3
            [
                'part' => 'Web Development & PHP',
                'text' => 'Which PHP superglobal is used to collect form data sent via the HTTP POST method?',
                'options' => ['$_POST', '$_GET', '$_REQUEST', '$_FORM'],
                'answer' => 0, // A
                'explanation' => '`$_POST` is the PHP superglobal array that collects variables sent via HTTP POST requests.',
            ],
            // Question 4
            [
                'part' => 'Web Development & PHP',
                'text' => 'In PHP, which function is used to fetch the next row from a database result set as an associative array?',
                'options' => ['mysql_fetch_row()', 'mysql_fetch_array()', 'mysql_fetch_assoc()', 'mysql_fetch_object()'],
                'answer' => 2, // C
                'explanation' => '`mysql_fetch_assoc()` (or `mysqli_fetch_assoc()`) returns an associative array where field names are the keys.',
            ],
            // Question 5
            [
                'part' => 'Network Security & Firewalls',
                'text' => 'Which of the following is a dedicated hardware network security device rather than a software or administrative measure?',
                'options' => ['Hardware Network Firewall', 'Antivirus desktop software', 'Security awareness training', 'Vulnerability vulnerability scanner script'],
                'answer' => 0, // A
                'explanation' => 'A Hardware Firewall is a physical network security appliance/device, whereas training is administrative and antivirus is software.',
            ],
            // Question 6
            [
                'part' => 'IT Project Management',
                'text' => '______ is money that has been spent in the past and cannot be recovered.',
                'options' => ['Direct cost', 'Indirect cost', 'Sunk cost', 'Variable cost'],
                'answer' => 2, // C
                'explanation' => 'Sunk costs are historical expenditures that cannot be retrieved and should not affect future financial decisions.',
            ],
            // Question 7
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'The insulation of data from direct access by external program code is called',
                'options' => ['Data hiding', 'Inheritance', 'Polymorphism', 'Interface'],
                'answer' => 0, // A
                'explanation' => 'Data hiding (achieved through encapsulation with private/protected modifiers) shields internal object state from direct external tampering.',
            ],
            // Question 8
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which method is used to retrieve a String value from Android SharedPreferences?',
                'options' => ['getInt("key")', 'getString("key", null)', 'getBoolean(0, "key")', 'getAll()'],
                'answer' => 1, // B
                'explanation' => '`SharedPreferences.getString(String key, String defValue)` retrieves a stored string value or returns the provided default.',
            ],
            // Question 9
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'A transaction A holds a Shared Lock S on data item X. If transaction B also requests a Shared Lock S on X:',
                'options' => [
                    'It will result in a deadlock situation',
                    'It will immediately be rejected',
                    'It will immediately be granted',
                    'It will be granted only after A releases its lock'
                ],
                'answer' => 2, // C
                'explanation' => 'Shared locks are mutually compatible for concurrent reads, so transaction B is immediately granted the shared lock.',
            ],
            // Question 10
            [
                'part' => 'Computer Networks & DNS',
                'text' => 'What is the main purpose of the Domain Name System (DNS)?',
                'options' => [
                    'To store website HTML and multimedia files',
                    'To resolve human-friendly domain names to IP addresses',
                    'To encrypt web traffic over HTTPS',
                    'To manage DHCP dynamic pool addresses'
                ],
                'answer' => 1, // B
                'explanation' => 'DNS maps human-readable domain names (e.g. example.com) to machine-routable IP addresses.',
            ],
            // Question 11
            [
                'part' => 'Database Administration & Recovery',
                'text' => '______ is a block of Recovery Manager (RMAN) job commands that is stored in the recovery catalog.',
                'options' => ['Recovery procedure', 'Recovery block', 'Stored block', 'Stored script'],
                'answer' => 3, // D
                'explanation' => 'An RMAN stored script is a sequence of commands saved in the recovery catalog for repeated execution.',
            ],
            // Question 12
            [
                'part' => 'Web Development & Client-Side',
                'text' => 'Which programming and markup languages are primarily used for creating client-side web applications in the browser?',
                'options' => ['Java and C++', 'PHP and Python', 'HTML, CSS, and JavaScript', 'SQL and Ruby'],
                'answer' => 2, // C
                'explanation' => 'HTML (structure), CSS (presentation), and JavaScript (client-side interactivity) form the core client web stack.',
            ],
            // Question 13
            [
                'part' => 'Database Systems & ER Modeling',
                'text' => 'An entity in A is associated with at least one entity in B, and an entity in B is associated with at most one entity in A. This cardinality is:',
                'options' => ['One-to-many', 'One-to-one', 'Many-to-many', 'Many-to-one'],
                'answer' => 3, // D
                'explanation' => 'Many instances in A map to at most one instance in B, forming a Many-to-One relationship.',
            ],
            // Question 14
            [
                'part' => 'Operating Systems & Hardware',
                'text' => 'What is the primary purpose of computer device drivers?',
                'options' => [
                    'To manage the computer\'s external power supply',
                    'To provide a graphical user interface',
                    'To allow the operating system kernel to communicate with hardware peripherals',
                    'To compile high-level programming languages'
                ],
                'answer' => 2, // C
                'explanation' => 'Device drivers act as translators between the operating system kernel and hardware device controllers.',
            ],
            // Question 15
            [
                'part' => 'Software Engineering & Requirements',
                'text' => 'Which of the following is NOT a technique used for software requirements validation?',
                'options' => ['Stakeholder review inspections', 'Unit testing of source code classes', 'User interface mockups', 'Prototyping'],
                'answer' => 1, // B
                'explanation' => 'Unit testing verifies implemented code correctness, whereas requirements validation checks user needs (reviews, prototyping, mockups).',
            ],
            // Question 16
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'Which compound assignment operator is used to increment a variable by a specific value in C++?',
                'options' => ['=', '++', '+=', '*='],
                'answer' => 2, // C
                'explanation' => '`+=` adds a specified value to a variable (e.g., `x += 5`). `++` only increments by 1.',
            ],
            // Question 17
            [
                'part' => 'Computer Networks & Switching',
                'text' => 'Why would a Layer 2 switch need an IP address configured on a management VLAN?',
                'options' => [
                    'To enable remote management via SSH, Telnet, or SNMP',
                    'To enable the switch to forward frames based on MAC addresses',
                    'To route packets between different IP subnets',
                    'To function as an Internet default gateway'
                ],
                'answer' => 0, // A
                'explanation' => 'Layer 2 switches forward traffic using MAC addresses; an IP on the Switch Virtual Interface (SVI) is solely for in-band management.',
            ],
            // Question 18
            [
                'part' => 'Software Engineering & UML',
                'text' => '______ displays the configuration of run-time processing elements and the software components, processes, and objects that live on them.',
                'options' => ['Activity Diagram', 'Deployment Diagram', 'Class Diagram', 'Component Diagram'],
                'answer' => 1, // B
                'explanation' => 'Deployment diagrams show the physical architecture and deployment of software artifacts on hardware execution nodes.',
            ],
            // Question 19
            [
                'part' => 'Web Development & HTML',
                'text' => 'Which of the following tags is used to create a hyperlink in HTML?',
                'options' => ['<link>', '<a>', '<href>', '<url>'],
                'answer' => 1, // B
                'explanation' => 'The `<a>` (anchor) tag with the `href` attribute creates hyperlinks in HTML documents.',
            ],
            // Question 20
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'An object created from a class that represents a concrete state and behavior in memory is known as an:',
                'options' => ['Abstract Class', 'Instance', 'Property', 'Interface'],
                'answer' => 1, // B
                'explanation' => 'An instance is a specific realization/object of a class holding distinct state in memory.',
            ],
            // Question 21
            [
                'part' => 'Human-Computer Interaction & UI',
                'text' => 'Which of the following is NOT a standard classification of user interface prototyping?',
                'options' => ['Presentation Prototypes', 'Breadboard Prototypes', 'Selecting Prototypes', 'Pilot Systems'],
                'answer' => 2, // C
                'explanation' => 'Presentation prototypes, breadboards, and pilot systems are classic prototype types; "Selecting Prototypes" is not.',
            ],
            // Question 22
            [
                'part' => 'IT Project Management',
                'text' => 'The section of the project management plan that describes management and technical approaches should include:',
                'options' => ['Project organizational structure', 'Project control and monitoring mechanisms', 'Stakeholder and sponsor interfaces', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'A comprehensive project management plan covers project organization, controls, and stakeholder management.',
            ],
            // Question 23
            [
                'part' => 'Web Development & Server-Side',
                'text' => 'Which of the following is a primary responsibility of server-side scripting?',
                'options' => [
                    'Validating immediate client keystrokes before submission',
                    'Generating dynamic customized content by querying databases',
                    'Rendering CSS typography on the user screen',
                    'Controlling local device hardware directly'
                ],
                'answer' => 1, // B
                'explanation' => 'Server-side scripts process business logic and generate customized dynamic HTML/JSON from back-end data.',
            ],
            // Question 24
            [
                'part' => 'Computer Networks & Web Protocols',
                'text' => 'Which of the following is the application-layer protocol used for transferring web documents on the Internet?',
                'options' => ['FTP', 'HTTP', 'SMTP', 'SNMP'],
                'answer' => 1, // B
                'explanation' => 'HTTP (Hypertext Transfer Protocol) is the protocol for transmitting web hypermedia documents.',
            ],
            // Question 25
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'Which of the following is NOT a fundamental built-in primitive data type in C++?',
                'options' => ['int', 'float', 'string', 'char'],
                'answer' => 2, // C
                'explanation' => '`std::string` is a standard library class (`<string>`), whereas `int`, `float`, and `char` are built-in primitive types.',
            ],
            // Question 26
            [
                'part' => 'IT Project Management',
                'text' => 'A project dependency relationship in which the predecessor activity must finish before the successor activity can start is:',
                'options' => ['Finish-to-Start (FS)', 'Start-to-Finish (SF)', 'Finish-to-Finish (FF)', 'Start-to-Start (SS)'],
                'answer' => 0, // A
                'explanation' => 'Finish-to-Start (FS) is the most common logical relationship: Activity A must complete before Activity B can begin.',
            ],
            // Question 27
            [
                'part' => 'IT Project Management',
                'text' => 'Which Earned Value Management metric represents the ratio of Earned Value (EV) to Actual Cost (AC)?',
                'options' => ['Cost Performance Index (CPI)', 'Cost Variance (CV)', 'Schedule Performance Index (SPI)', 'Rate of Performance (RP)'],
                'answer' => 0, // A
                'explanation' => 'CPI = EV / AC. A CPI > 1.0 indicates cost efficiency under budget.',
            ],
            // Question 28
            [
                'part' => 'Software Engineering & Architecture',
                'text' => 'In component-level software design, a module that focuses strictly on one single well-defined task exhibits high:',
                'options' => ['Coupling', 'Cohesion', 'Redundancy', 'Extensibility'],
                'answer' => 1, // B
                'explanation' => 'High cohesion means a component\'s responsibilities are tightly focused on a single objective.',
            ],
            // Question 29
            [
                'part' => 'Web Development & JavaScript',
                'text' => 'Which JavaScript method writes direct HTML markup into an open document stream?',
                'options' => ['document.write()', 'document.createElement()', 'document.appendChild()', 'document.print()'],
                'answer' => 0, // A
                'explanation' => '`document.write()` writes HTML expressions directly to the document stream.',
            ],
            // Question 30
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which statement correctly describes the implementation of Android BroadcastReceivers?',
                'options' => [
                    'They must extend Activity and override onCreate()',
                    'They extend the BroadcastReceiver class and override the onReceive() method',
                    'They run solely inside background web workers',
                    'They are used exclusively for handling button click events in XML layouts'
                ],
                'answer' => 1, // B
                'explanation' => 'Custom broadcast receivers subclass `BroadcastReceiver` and implement `onReceive(Context context, Intent intent)`.',
            ],
            // Question 31
            [
                'part' => 'Database Systems & Relational Algebra',
                'text' => 'In relational algebra, the operation whose result includes tuples that appear in relation X but NOT in relation Y is:',
                'options' => ['Set Difference (X - Y)', 'Intersection (X ∩ Y)', 'Union (X ∪ Y)', 'Selection (σ)'],
                'answer' => 0, // A
                'explanation' => 'Set difference (X - Y) outputs rows that belong exclusively to relation X and not Y.',
            ],
            // Question 32
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Given class C derived from B, derived from A in different packages. When public, an external client holding a reference to a C object can directly access:',
                'options' => [
                    'Any member in C, and only protected and public members of A and B',
                    'Protected, default, and public members of C',
                    'Any public member of C, B, and A',
                    'Private members of all three classes'
                ],
                'answer' => 2, // C
                'explanation' => 'Through an object reference from an outside package, only `public` members are accessible.',
            ],
            // Question 33
            [
                'part' => 'Database Systems & Recovery',
                'text' => 'In database write-ahead log (WAL) recovery, the transaction log consists of an ordered append-only sequence of:',
                'options' => ['Index filters', 'Log records', 'Schema blocks', 'Thread pointers'],
                'answer' => 1, // B
                'explanation' => 'Transaction logs contain sequential log records describing transaction begins, updates, commits, and rollbacks.',
            ],
            // Question 34
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'What is the purpose of applying thermal paste between a CPU integrated heat spreader and its heatsink cooler?',
                'options' => [
                    'To fill microscopic air gaps and maximize thermal conductivity',
                    'To insulate the CPU electrically against ground loops',
                    'To permanently glue the heatsink to the CPU socket',
                    'To prevent dust accumulation inside the CPU pins'
                ],
                'answer' => 0, // A
                'explanation' => 'Thermal paste replaces microscopic air pockets (poor conductors) with thermally conductive compound.',
            ],
            // Question 35
            [
                'part' => 'Database Systems & Transactions',
                'text' => 'A transaction involved in a deadlock or abort condition is restored to a previous consistent database state using the ______ statement.',
                'options' => ['COMMIT', 'ROLLBACK', 'SAVEPOINT', 'RELEASE'],
                'answer' => 1, // B
                'explanation' => '`ROLLBACK` undoes uncommitted modifications made by the transaction, restoring consistency.',
            ],
            // Question 36
            [
                'part' => 'Information Security & Risk Management',
                'text' => 'The primary objective of an Information Security Risk Assessment is to:',
                'options' => [
                    'Identify and evaluate organizational assets, threats, and vulnerabilities',
                    'Immediately replace all network routers with firewalls',
                    'Eliminate the need for security compliance audits',
                    'Reduce general operational electricity consumption'
                ],
                'answer' => 0, // A
                'explanation' => 'Risk assessments systematically discover vulnerabilities and assess the likelihood and impact of threat occurrences.',
            ],
            // Question 37
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'How does the Cisco command `service password-encryption` enhance device security?',
                'options' => [
                    'It enforces strong 16-character password complexity rules',
                    'It encrypts plaintext passwords stored in the configuration files using reversible hashing',
                    'It enables SSL encryption across all serial console cables',
                    'It locks the enable secret permanently'
                ],
                'answer' => 1, // B
                'explanation' => '`service password-encryption` obfuscates cleartext passwords in `running-config` and `startup-config`.',
            ],
            // Question 38
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'Which Cisco IOS command displays a concise summary of all router interfaces, their IP addresses, and operational status?',
                'options' => ['show ip interface brief', 'show vlan brief', 'show running-config interface', 'show ip route'],
                'answer' => 0, // A
                'explanation' => '`show ip interface brief` provides a tabular overview of interface status, protocol state, and IP assignment.',
            ],
            // Question 39
            [
                'part' => 'Enterprise Application Development',
                'text' => 'In ADO.NET architecture, which component set manages connection, command execution, and reading data from a specific database?',
                'options' => ['Data Set', 'Data Table', 'Data Provider', 'Data View'],
                'answer' => 2, // C
                'explanation' => 'An ADO.NET Data Provider (e.g. SqlClient) contains Connection, Command, DataReader, and DataAdapter objects.',
            ],
            // Question 40
            [
                'part' => 'IT Project Management',
                'text' => '______ is defined by PMI as the application of knowledge, skills, tools, and techniques to project activities to meet project requirements.',
                'options' => ['Business Operations', 'Strategic Portfolio', 'Project Management', 'Agile Scrum'],
                'answer' => 2, // C
                'explanation' => 'PMBOK defines Project Management as applying knowledge, skills, tools, and techniques to deliver requirements.',
            ],
            // Question 41
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which methods are used when troubleshooting a suspected faulty RAM memory module?',
                'options' => [
                    'Run dedicated memory diagnostic utilities (e.g., MemTest86, Windows Memory Diagnostic)',
                    'Inspect physical RAM modules for improper seating or debris',
                    'Test single memory sticks in isolation across slots',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'RAM diagnostics involve software memory tests, reseating, physical inspection, and isolation testing.',
            ],
            // Question 42
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Runtime (dynamic) polymorphism in Java is implemented using:',
                'options' => ['Method overriding', 'Method overloading', 'Static variable binding', 'Constructor chaining'],
                'answer' => 0, // A
                'explanation' => 'Dynamic method dispatch (method overriding) resolves method calls at runtime based on the actual object type.',
            ],
            // Question 43
            [
                'part' => 'Enterprise Application Development',
                'text' => 'Standardized network services allowing distributed applications to communicate across platforms via XML/JSON over HTTP are:',
                'options' => ['WinForms', 'Desktop DLLs', 'Web Services / REST APIs', 'COM Objects'],
                'answer' => 2, // C
                'explanation' => 'Web Services (SOAP/REST) expose application functionality over standard Internet protocols.',
            ],
            // Question 44
            [
                'part' => 'Database Systems & Logging',
                'text' => 'What is a Database Transaction Log?',
                'options' => [
                    'A history of database administrator passwords',
                    'A temporary cache of compiled SQL execution query plans',
                    'A table of all active network client MAC addresses',
                    'A chronological record of all state modifications and transactions executed on the database'
                ],
                'answer' => 3, // D
                'explanation' => 'The transaction log records every data insertion, update, and deletion to ensure durability (ACID) and recovery.',
            ],
            // Question 45
            [
                'part' => 'Software Engineering & SDLC',
                'text' => 'Which scenario is LEAST suitable for applying Rapid Application Development (RAD)?',
                'options' => [
                    'When requirements are well understood and modular',
                    'When users can participate actively throughout development',
                    'When the application must deliver core functionality quickly in iterations',
                    'When the system demands extreme performance optimization and highly complex low-level device control'
                ],
                'answer' => 3, // D
                'explanation' => 'RAD prioritizes speed of feature delivery and prototyping over low-level hardware optimization and non-modular architectures.',
            ],
            // Question 46
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'The fundamental OOP concept of bundling data attributes and associated manipulating methods into a single unit is:',
                'options' => ['Inheritance', 'Polymorphism', 'Abstraction', 'Encapsulation'],
                'answer' => 3, // D
                'explanation' => 'Encapsulation binds data and code into a single unit (class) while restricting direct external access.',
            ],
            // Question 47
            [
                'part' => 'Database Systems & Recovery',
                'text' => 'In database management systems, Checkpoints are used as part of:',
                'options' => ['Authentication measures', 'Concurrency locking protocols', 'Crash recovery and log truncation mechanisms', 'SQL parsing filters'],
                'answer' => 2, // C
                'explanation' => 'Checkpoints flush dirty buffer pages to disk, reducing the amount of log scanning needed during crash recovery.',
            ],
            // Question 48
            [
                'part' => 'Database Systems & Relational Model',
                'text' => 'In database terminology, Cardinality refers to:',
                'options' => [
                    'The number of tuples (rows) in a relation or participating in a relationship',
                    'The number of columns (attributes) in a table',
                    'The maximum character length of a VARCHAR field',
                    'The index tree depth'
                ],
                'answer' => 0, // A
                'explanation' => 'Cardinality is the number of rows/tuples in a table or the mapping multiplicity between entity sets.',
            ],
            // Question 49
            [
                'part' => 'Computer Hardware & Architecture',
                'text' => 'What is the primary function of a motherboard\'s firmware (BIOS/UEFI)?',
                'options' => [
                    'To run high-level user web applications',
                    'To format external storage partitions automatically',
                    'To initialize and test hardware components during boot (POST) and hand off to the OS bootloader',
                    'To provide real-time antivirus malware protection'
                ],
                'answer' => 2, // C
                'explanation' => 'BIOS/UEFI runs power-on self tests (POST), initializes core hardware, and loads the operating system bootloader.',
            ],
            // Question 50
            [
                'part' => 'Web Development & PHP',
                'text' => 'How can you retrieve the value of a URL query string parameter `param` in PHP?',
                'options' => ['$_POST[\'param\']', '$_GET[\'param\']', '$_SESSION[\'param\']', '$_COOKIE[\'param\']'],
                'answer' => 1, // B
                'explanation' => '`$_GET[\'param\']` parses URL query string parameters passed after the `?` in HTTP GET requests.',
            ],
            // Question 51
            [
                'part' => 'Computer Networks & Topologies',
                'text' => 'A network topology configuration where three or more communication devices share a single physical link is called a:',
                'options' => ['Point-to-point link', 'Multipoint / Multi-drop connection', 'Simplex circuit', 'Unicast channel'],
                'answer' => 1, // B
                'explanation' => 'Multipoint connections share transmission medium capacity among multiple stations (e.g. Bus topology).',
            ],
            // Question 52
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which two object-oriented principles are closely related in hiding internal complexity from outside users?',
                'options' => [
                    'Inheritance and Dynamic Dispatch',
                    'Polymorphism and Method Overloading',
                    'Static Binding and Multiple Inheritance',
                    'Encapsulation (data hiding) and Abstraction (essential interface exposure)'
                ],
                'answer' => 3, // D
                'explanation' => 'Encapsulation hides internal data, while Abstraction presents essential interfaces without unnecessary details.',
            ],
            // Question 53
            [
                'part' => 'Database Systems & Relational Algebra',
                'text' => 'In relational algebra, the selection predicate condition (σ) evaluates to a:',
                'options' => ['Integer value', 'Column schema', 'Table reference', 'Boolean expression (True/False)'],
                'answer' => 3, // D
                'explanation' => 'The selection condition is a Boolean expression filtering rows that satisfy the predicate.',
            ],
            // Question 54
            [
                'part' => 'IT Project Management',
                'text' => 'Which IT Project Integration Management process group involves carrying out planned project management activities to deliver project deliverables?',
                'options' => ['Initiating', 'Planning', 'Directing and Managing Project Execution', 'Closing'],
                'answer' => 2, // C
                'explanation' => 'Directing and Managing Project Work executes the approved project management plan to produce project deliverables.',
            ],
            // Question 55
            [
                'part' => 'Software Engineering & Prototyping',
                'text' => 'A prototype created using simple sketches or storyboards with minimal interactive functionality is called a:',
                'options' => ['High-fidelity prototype', 'Low-fidelity prototype', 'Pilot production system', 'Beta release'],
                'answer' => 1, // B
                'explanation' => 'Low-fidelity prototypes (paper mockups, wireframes) test high-level concepts quickly and cheaply.',
            ],
            // Question 56
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Android SQLiteOpenHelper method is used to obtain a database instance for writing, inserting, updating, or deleting records?',
                'options' => ['getReadableDatabase()', 'getReadOnlyDatabase()', 'openDatabase()', 'getWritableDatabase()'],
                'answer' => 3, // D
                'explanation' => '`getWritableDatabase()` opens or creates a database with read/write access.',
            ],
            // Question 57
            [
                'part' => 'Computer Networks & Switching',
                'text' => 'What is the switch mechanism that purges dynamic MAC address table entries after an inactivity timer expires?',
                'options' => ['Flooding', 'Filtering', 'Aging', 'Learning'],
                'answer' => 2, // C
                'explanation' => 'Aging time (typically 300 seconds) flushes stale MAC table entries when no traffic is received from a source.',
            ],
            // Question 58
            [
                'part' => 'Computer Networks & Sockets',
                'text' => 'What is the standard networking term for an endpoint of a two-way inter-process communication flow combining IP address and port number?',
                'options' => ['MAC address', 'Physical Pipe', 'Socket', 'Packet'],
                'answer' => 2, // C
                'explanation' => 'A socket is an endpoint abstraction combining IP address and Port number for network IPC.',
            ],
            // Question 59
            [
                'part' => 'Database Systems & Recovery',
                'text' => 'In enterprise DBMS engines (e.g. Oracle, SQL Server), backup and restore commands are managed through server session utilities known as:',
                'options' => ['Data Modeler', 'Query Designer', 'Backup and Recovery Manager', 'Log Viewer'],
                'answer' => 2, // C
                'explanation' => 'Backup and Recovery managers coordinate backup dumps, redo logs, and database restoration.',
            ],
            // Question 60
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which Android framework system service class is responsible for issuing status-bar notifications to the user?',
                'options' => ['NotificationChannel', 'NotificationManager', 'ActivityManager', 'ToastManager'],
                'answer' => 1, // B
                'explanation' => '`NotificationManager` delivers notifications to the Android status bar using `notify(int id, Notification notification)`.',
            ],
            // Question 61
            [
                'part' => 'Computer Networks & NAT',
                'text' => 'Which statement accurately describes a key advantage of deploying Network Address Translation (NAT) in IPv4 networks?',
                'options' => [
                    'NAT increases routing table sizes on internet core routers',
                    'NAT provides full cryptographic end-to-end IPsec tunnel encryption',
                    'NAT eliminates the need for network switches',
                    'NAT conserves public IPv4 addresses by allowing many private hosts to share registered public IPs'
                ],
                'answer' => 3, // D
                'explanation' => 'NAT/PAT allows hundreds of internal private IP devices (RFC 1918) to share a single public IPv4 address.',
            ],
            // Question 62
            [
                'part' => 'Database Systems & Relational Algebra',
                'text' => 'The Projection operator (π) in relational algebra produces a:',
                'options' => ['Horizontal subset of rows', 'Vertical subset of columns / attributes', 'Cartesian product of tables', 'Full database backup'],
                'answer' => 1, // B
                'explanation' => 'Projection (π) extracts specified attribute columns, creating vertical partitioning.',
            ],
            // Question 63
            [
                'part' => 'Event-Driven Programming & GUI',
                'text' => 'Which statement is FALSE regarding a Windows Form in .NET GUI programming?',
                'options' => [
                    'A form is a simple visual control that cannot host other controls.',
                    'A form represents an on-screen window over which user interface controls are laid out.',
                    'A form acts as a top-level container control.',
                    'Windows Forms encapsulate graphical user interface event handling.'
                ],
                'answer' => 0, // A
                'explanation' => 'A Form is a container control specifically designed to host and arrange other controls.',
            ],
            // Question 64
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'The Data Link Layer accepts data packets from which layer and encapsulates them into frames?',
                'options' => ['Transport Layer', 'Application Layer', 'Network Layer', 'Physical Layer'],
                'answer' => 2, // C
                'explanation' => 'The Data Link layer receives Network Layer (Layer 3) IP packets and encapsulates them with header and trailer into frames.',
            ],
            // Question 65
            [
                'part' => 'Information Security & Architecture',
                'text' => 'A key design principle of secure and maintainable software systems that isolates components into discrete interchangeable units is:',
                'options' => ['Tight Coupling', 'Modularity', 'Code Obfuscation Only', 'Monolithic Complexity'],
                'answer' => 1, // B
                'explanation' => 'Modularity decomposes systems into independent modules, minimizing failure blast radius and improving auditability.',
            ],
            // Question 66
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'In C++, a `const` variable represents:',
                'options' => [
                    'A named memory location holding a fixed value that cannot be modified after initialization',
                    'A dynamic variable whose type changes at runtime',
                    'A reserved compiler macro keyword only',
                    'An uninitialized pointer'
                ],
                'answer' => 0, // A
                'explanation' => 'The `const` qualifier prevents modifications to a variable value after assignment.',
            ],
            // Question 67
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'What is the purpose of curly braces `{}` in C++ and Java source code?',
                'options' => [
                    'To declare header file import statements',
                    'To demarcate the beginning and end of a compound code block / scope',
                    'To define multidimensional array indices only',
                    'To specify stream formatting parameters'
                ],
                'answer' => 1, // B
                'explanation' => 'Curly braces define code blocks and determine variable scope in C-family languages.',
            ],
            // Question 68
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'In network protocol decapsulation on the receiving host, as data moves up from physical to application layers, protocol headers are:',
                'options' => ['Appended to the end', 'Stripped off / Removed', 'Re-encrypted with public keys', 'Duplicated'],
                'answer' => 1, // B
                'explanation' => 'Decapsulation removes outer protocol headers layer-by-layer as payload ascends the stack.',
            ],
            // Question 69
            [
                'part' => 'Web Development & PHP',
                'text' => 'What is the primary difference between `include` and `require` statements in PHP?',
                'options' => [
                    '`include` imports files only once; `require` imports multiple times',
                    '`require` produces a fatal compile/runtime error (E_COMPILE_ERROR) halting execution if missing, while `include` produces a warning (E_WARNING) and continues',
                    '`include` is for classes; `require` is for HTML templates',
                    'There is no functional difference'
                ],
                'answer' => 1, // B
                'explanation' => '`require` terminates script execution if the target file is missing, while `include` issues a warning and proceeds.',
            ],
            // Question 70
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'What is the purpose of the unary address-of operator `&` in C++?',
                'options' => [
                    'To perform bitwise AND on floating points',
                    'To access the value pointed to by a reference',
                    'To concatenate two string variables',
                    'To retrieve the memory address where a variable is stored'
                ],
                'answer' => 3, // D
                'explanation' => 'The `&` operator returns the memory address of an operand (e.g. `int* ptr = &x;`).',
            ],
            // Question 71
            [
                'part' => 'Database Systems & Relational Model',
                'text' => 'Given schema `Course(Course_Id, Section, Semester)`, `Course_Id`, `Section`, and `Semester` are ______ and `Course` is a ______.',
                'options' => ['Relations, Attribute', 'Attributes, Relation', 'Tuples, Primary Key', 'Domains, Tuple'],
                'answer' => 1, // B
                'explanation' => '`Course_Id`, `Section`, and `Semester` are column attributes; `Course` is the relation/table name.',
            ],
            // Question 72
            [
                'part' => 'Web Development & Architecture',
                'text' => 'Which description accurately defines a Static Website?',
                'options' => [
                    'A web application that generates personalized HTML per request from database queries',
                    'A website containing fixed pre-rendered HTML/CSS/JS files that do not change unless manually edited on the server',
                    'A website that requires user authentication before serving web assets',
                    'A single-page web app running server-side WebAssembly'
                ],
                'answer' => 1, // B
                'explanation' => 'Static websites serve identical pre-built files directly to all clients without dynamic server-side rendering.',
            ],
            // Question 73
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'Which block in Java/C# exception handling is guaranteed to execute whether an exception is thrown or caught?',
                'options' => ['finally', 'catch', 'try', 'throws'],
                'answer' => 0, // A
                'explanation' => 'The `finally` block always executes to ensure resource cleanup (closing files/connections).',
            ],
            // Question 74
            [
                'part' => 'Computer Networks & Telecommunications',
                'text' => '______ is a hardware device that converts digital data from a computer into analog carrier signals for transmission over analog phone/cable lines and vice-versa.',
                'options' => ['Modem (Modulator-Demodulator)', 'Network Bridge', 'Repeater', 'Firewall'],
                'answer' => 0, // A
                'explanation' => 'Modems modulate digital data into analog waves for transmission and demodulate incoming analog signals into digital.',
            ],
            // Question 75
            [
                'part' => 'Mobile Application Development',
                'text' => 'In Android layout design, which layout ViewGroup is traditionally designed to hold a single child view or stack views on top of each other?',
                'options' => ['RelativeLayout', 'CardLayout', 'FrameLayout', 'TableLayout'],
                'answer' => 2, // C
                'explanation' => '`FrameLayout` blocks out an area on screen to display a single item or stack overlapping child views.',
            ],
            // Question 76
            [
                'part' => 'Computer Networks & Subnetting',
                'text' => 'A network administrator needs to create a subnet supporting 25 host devices. What is the most efficient (tightest) standard subnet mask to allocate?',
                'options' => ['255.255.255.224 (/27)', '255.255.255.192 (/26)', '255.255.255.240 (/28)', '255.255.255.128 (/25)'],
                'answer' => 0, // A
                'explanation' => 'A /27 subnet (255.255.255.224) provides 2^(32-27) - 2 = 30 usable host addresses, accommodating 25 hosts without wasting space.',
            ],
            // Question 77
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'What information does the Cisco IOS command `show startup-config` display?',
                'options' => [
                    'The current active configuration stored in volatile RAM',
                    'The bootstrap diagnostics stored in ROM',
                    'The saved configuration file stored in non-volatile NVRAM',
                    'The interface CRC error log'
                ],
                'answer' => 2, // C
                'explanation' => '`show startup-config` reads the permanent boot configuration saved in NVRAM.',
            ],
            // Question 78
            [
                'part' => 'Web Development & HTML',
                'text' => 'Which attribute of the HTML `<form>` tag specifies the HTTP transfer method (GET or POST) used to submit form data?',
                'options' => ['action', 'method', 'enctype', 'target'],
                'answer' => 1, // B
                'explanation' => 'The `method` attribute determines whether data is submitted via `GET` or `POST`.',
            ],
            // Question 79
            [
                'part' => 'Programming Fundamentals',
                'text' => 'Which control structure tests a variable against a list of constant case values to branch execution efficiently?',
                'options' => ['if...else ladder', 'switch statement', 'for loop', 'while loop'],
                'answer' => 1, // B
                'explanation' => 'The `switch` statement selects a execution branch matching an evaluated discrete expression.',
            ],
            // Question 80
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which of the following statements is FALSE regarding OOP access specifiers?',
                'options' => [
                    'A private member cannot be accessed by member methods belonging to the same class.',
                    'A public member is accessible from any package and class.',
                    'A private member is not directly accessible from a derived subclass.',
                    'A protected member is accessible within its package and by subclasses.'
                ],
                'answer' => 0, // A
                'explanation' => 'Private members ARE fully accessible by all methods inside the class that declared them.',
            ],
            // Question 81
            [
                'part' => 'Object-Oriented Programming & Polymorphism',
                'text' => 'In standard OOP, when an overridden virtual method is called through a polymorphic subclass object reference, which version executes?',
                'options' => [
                    'The compiler randomly picks a version at runtime',
                    'The overridden version defined in the subclass (dynamic dispatch)',
                    'A compile-time abstract error always occurs',
                    'The base superclass version always executes regardless of object type'
                ],
                'answer' => 1, // B
                'explanation' => 'Dynamic method dispatch guarantees that the subclass overridden method implementation executes for runtime instances of the subclass.',
            ],
            // Question 82
            [
                'part' => 'Database Systems & Conceptual Modeling',
                'text' => 'Which of the following attributes is commonly modeled as a Multivalued Attribute in an ER diagram?',
                'options' => ['Email Addresses (an individual holding multiple emails)', 'Biological Gender', 'Date of Birth', 'System Auto-Increment ID'],
                'answer' => 0, // A
                'explanation' => 'A person can have multiple email addresses or phone numbers, making them multivalued attributes (represented by double ovals).',
            ],
            // Question 83
            [
                'part' => 'Computer Networks & Data Transmission',
                'text' => 'If a TDM multiplexer transmits 4000 frames per second and each frame contains an 8-bit slot, what is the channel transmission rate?',
                'options' => ['500 kbps', '32 kbps', '32 bps', '500 bps'],
                'answer' => 1, // B
                'explanation' => 'Transmission Rate = 4,000 frames/sec × 8 bits = 32,000 bits/sec = 32 kbps.',
            ],
            // Question 84
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which of the following is NOT one of the four fundamental principles/pillars of Object-Oriented Programming?',
                'options' => ['Encapsulation', 'Polymorphism', 'Exception Handling', 'Inheritance'],
                'answer' => 2, // C
                'explanation' => 'The four OOP pillars are Encapsulation, Abstraction, Inheritance, and Polymorphism. Exception handling is a control flow mechanism.',
            ],
            // Question 85
            [
                'part' => 'Mobile Application Development',
                'text' => 'How is an Android Bound Service that was bound with `bindService()` stopped and destroyed?',
                'options' => [
                    'By calling `System.exit(0)`',
                    'By invoking `stopService()` from any thread',
                    'By calling `selfStop()` immediately',
                    'Automatically when all bound client components disconnect by calling `unbindService()`'
                ],
                'answer' => 3, // D
                'explanation' => 'A bound service lives only while serving bound clients; it shuts down when all clients unbind.',
            ],
            // Question 86
            [
                'part' => 'Database Systems & Fault Tolerance',
                'text' => 'A backup system is incomplete without a validated and tested ______ strategy.',
                'options' => ['Spam Filter', 'Disaster Recovery and Restoration', 'Physical Security Fence', 'CPU Overclocking'],
                'answer' => 1, // B
                'explanation' => 'Backups are only valuable if data recovery and restoration procedures are thoroughly verified.',
            ],
            // Question 87
            [
                'part' => 'Web Development & HTML',
                'text' => 'Which HTML `<form>` attribute specifies the destination URL where submitted form data will be processed?',
                'options' => ['action', 'method', 'enctype', 'target'],
                'answer' => 0, // A
                'explanation' => 'The `action` attribute contains the URI of the server script handling the form submission.',
            ],
            // Question 88
            [
                'part' => 'Programming Fundamentals & I/O',
                'text' => 'In computer science, a contiguous sequence of bytes flowing from a source to a destination over a communication channel is a:',
                'options' => ['File Allocation Table', 'Stream', 'Static Record', 'Memory Dump'],
                'answer' => 1, // B
                'explanation' => 'An I/O Stream abstracts sequential data transfer between a program and devices/files/sockets.',
            ],
            // Question 89
            [
                'part' => 'Computer Hardware & Interfaces',
                'text' => 'A single USB host controller root hub can support a tiered tree topology connecting up to how many total peripheral devices?',
                'options' => ['64 devices', '127 devices', '256 devices', '1024 devices'],
                'answer' => 1, // B
                'explanation' => 'The USB 7-bit addressing specification allows connecting up to 127 devices (including hubs).',
            ],
            // Question 90
            [
                'part' => 'Computer Hardware & Troubleshooting',
                'text' => 'When troubleshooting a desktop PC that produces no power LED activity and fails to boot, which components should be checked first?',
                'options' => [
                    'Monitor display brightness',
                    'Antivirus software definitions',
                    'Power supply unit (PSU), power cable, motherboard connections, and RAM seating',
                    'Application software registry keys'
                ],
                'answer' => 2, // C
                'explanation' => 'No power / no POST issues require checking the power supply, mainboard power connectors, and seating of core components.',
            ],
            // Question 91
            [
                'part' => 'Programming Fundamentals',
                'text' => 'Which loop construct evaluates its continuation condition at the bottom, guaranteeing that its body executes at least once?',
                'options' => ['for loop', 'while loop', 'enhanced foreach', 'do...while loop'],
                'answer' => 3, // D
                'explanation' => '`do...while` is a post-test loop that executes its body before testing the termination condition.',
            ],
            // Question 92
            [
                'part' => 'Web Development & PHP',
                'text' => 'What is the correct standard opening delimiter tag for writing PHP code blocks in a web document?',
                'options' => ['<?php', '<%php', '<script php>', '<php>'],
                'answer' => 0, // A
                'explanation' => '`<?php` is the standard opening tag required by all PHP interpreters.',
            ],
            // Question 93
            [
                'part' => 'Web Development & CSS',
                'text' => 'In the CSS Box Model, the `margin` property controls the spacing:',
                'options' => [
                    'Inside an element between its content and border (padding)',
                    'Outside an element\'s border, creating distance between adjacent elements',
                    'Of the text font line-height',
                    'Of the border thickness and color'
                ],
                'answer' => 1, // B
                'explanation' => '`margin` clears an area outside the element\'s border to create space from neighbouring elements.',
            ],
            // Question 94
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which SharedPreferences.Editor method is used to store an integer key-value pair in Android?',
                'options' => ['put("age", 25)', 'putInteger("age", 25)', 'putInt("age", 25)', 'setInt("age", 25)'],
                'answer' => 2, // C
                'explanation' => '`SharedPreferences.Editor.putInt(String key, int value)` saves integer primitives.',
            ],
            // Question 95
            [
                'part' => 'IT Project Management',
                'text' => 'Which of the following processes belongs to Project Cost/Resource Management rather than Project Scope Management?',
                'options' => ['Resource Cost Estimation', 'Requirements Collection', 'Scope Definition', 'Work Breakdown Structure (WBS) Creation'],
                'answer' => 0, // A
                'explanation' => 'Resource and cost estimation is part of Cost/Resource Management, whereas Collect Requirements, Define Scope, and Create WBS are Scope processes.',
            ],
            // Question 96
            [
                'part' => 'Programming Fundamentals',
                'text' => 'What is the primary purpose of defining functions/methods in structured programming?',
                'options' => [
                    'To allocate physical RAM memory chips',
                    'To encrypt source code on the hard drive',
                    'To slow down CPU clock cycles',
                    'To encapsulate reusable blocks of instructions, reducing duplication and improving modularity'
                ],
                'answer' => 3, // D
                'explanation' => 'Functions enable code reuse, abstraction, modular design, and easier maintenance.',
            ],
            // Question 97
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'Which two OSI layers represent distinct standalone layers in the 7-layer OSI model that are integrated into the Application Layer of the TCP/IP model?',
                'options' => [
                    'Network and Data Link Layers',
                    'Physical and Transport Layers',
                    'Internet and Host-to-Host Layers',
                    'Session and Presentation Layers'
                ],
                'answer' => 3, // D
                'explanation' => 'The OSI Session (Layer 5) and Presentation (Layer 6) layers are subsumed into the TCP/IP Application layer (Layer 4/5).',
            ],
            // Question 98
            [
                'part' => 'Database Systems & Data Modeling',
                'text' => 'In database theory, entities that share identical attribute definitions and relationship constraints are grouped together into an:',
                'options' => ['Single row tuple', 'Entity Set / Relation schema', 'Dynamic index tree', 'Transaction isolation block'],
                'answer' => 1, // B
                'explanation' => 'An Entity Set (or Relation schema) defines a collection of entities sharing the same attribute types.',
            ],
            // Question 99
            [
                'part' => 'IT Project Management',
                'text' => 'In Earned Value Management (EVM), the realized cost incurred for work performed on an activity during a given timeframe is:',
                'options' => ['Actual Cost (AC)', 'Planned Value (PV)', 'Earned Value (EV)', 'Cost Variance (CV)'],
                'answer' => 0, // A
                'explanation' => 'Actual Cost (AC) is the total direct and indirect cost incurred in accomplishing work on an activity.',
            ],
            // Question 100
            [
                'part' => 'Computer Hardware & Power',
                'text' => 'What is the primary function of a Computer Power Supply Unit (PSU)?',
                'options' => [
                    'To convert alternating current (AC) high voltage wall power into regulated low-voltage direct current (DC) for internal components',
                    'To increase alternating current to high voltages',
                    'To store secondary system files permanently',
                    'To modulate internet signals across phone lines'
                ],
                'answer' => 0, // A
                'explanation' => 'A PSU rectifies and steps down mains AC power (110V/220V) to regulated DC power (+3.3V, +5V, +12V).',
            ],
            // Question 101
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'The core functions of the OSI Presentation Layer (Layer 6) include:',
                'options' => [
                    'Data encryption and decryption (e.g. SSL/TLS)',
                    'Data compression and decompression',
                    'Data syntax conversion and character code translation (e.g. ASCII, Unicode, EBCDIC)',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'The Presentation layer handles syntax, formatting, compression, and encryption.',
            ],
            // Question 102
            [
                'part' => 'Computer Networks & Management',
                'text' => 'Which legacy protocol allows an administrator to open an unencrypted remote command-line terminal session on a networked computer?',
                'options' => ['SMTP', 'HTTP', 'FTP', 'Telnet'],
                'answer' => 3, // D
                'explanation' => 'Telnet (port 23) provides unencrypted remote terminal access (superseded by SSH for security).',
            ],
            // Question 103
            [
                'part' => 'Web Development & Client-Side',
                'text' => 'To make client-side web pages responsive, dynamic, and interactive in modern web development, developers combine HTML and CSS with:',
                'options' => ['SQL', 'JavaScript', 'C Assembly', 'PostgreSQL'],
                'answer' => 1, // B
                'explanation' => 'JavaScript executes in client browsers to handle user events, modify DOM, and make asynchronous AJAX requests.',
            ],
            // Question 104
            [
                'part' => 'Distributed Systems & Networks',
                'text' => 'A collection of autonomous computers linked by a network that appears to end-users as a single coherent unified computing system is a:',
                'options' => ['Standalone PC', 'Distributed System', 'Local Ethernet Hub', 'Modem Pool'],
                'answer' => 1, // B
                'explanation' => 'A Distributed System presents a cluster of independent physical machines as a single transparent computing facility.',
            ],
            // Question 105
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => 'Which special network address is used to transmit a frame/packet to all connected hosts on a local subnet simultaneously?',
                'options' => ['Unicast Host Address', 'Loopback 127.0.0.1', 'Broadcast Address (e.g. 255.255.255.255 or subnet broadcast)', 'Network ID'],
                'answer' => 2, // C
                'explanation' => 'A broadcast address targets every active network node on the broadcast domain.',
            ],
            // Question 106
            [
                'part' => 'Mobile Application Development',
                'text' => 'In Android Services, returning `START_STICKY` from `onStartCommand()` indicates that if the system kills the service under memory pressure:',
                'options' => [
                    'The service is never recreated',
                    'The service process is uninstalled from device',
                    'The system will recreate the service and call onStartCommand() with a null Intent when memory becomes available',
                    'The app will crash immediately'
                ],
                'answer' => 2, // C
                'explanation' => '`START_STICKY` tells Android to restart the background service once resources are available.',
            ],
            // Question 107
            [
                'part' => 'Mobile Application Development',
                'text' => 'In Android Studio project structure, which file defines application `compileSdk`, `minSdk`, `targetSdk`, and external library dependencies?',
                'options' => ['AndroidManifest.xml', 'build.gradle (Module: app)', 'strings.xml', 'proguard-rules.pro'],
                'answer' => 1, // B
                'explanation' => 'The app-level `build.gradle` (or `build.gradle.kts`) script configures SDK versions, plugins, and dependencies.',
            ],
            // Question 108
            [
                'part' => 'Database Systems & SQL',
                'text' => 'Which sublanguage of SQL contains the `GRANT` and `REVOKE` statements used to administer database permissions?',
                'options' => ['Data Manipulation Language (DML)', 'Data Control Language (DCL)', 'Data Definition Language (DDL)', 'Transaction Control Language (TCL)'],
                'answer' => 1, // B
                'explanation' => 'DCL (Data Control Language) governs security and privileges through GRANT and REVOKE.',
            ],
            // Question 109
            [
                'part' => 'Software Engineering & UML',
                'text' => 'In UML class diagrams, a semantic relationship where a change in the specification of one element may affect another element using it is a:',
                'options' => ['Generalization', 'Dependency (represented by a dashed arrow)', 'Inheritance', 'Encapsulation'],
                'answer' => 1, // B
                'explanation' => 'A UML Dependency relationship indicates that one class relies on the specification/interface of another.',
            ],
            // Question 110
            [
                'part' => 'Information Security & Controls',
                'text' => 'Which of the following is categorized as an Administrative (Managerial) Security Control rather than Technical or Physical?',
                'options' => [
                    'Configuring next-generation firewall packet filtering',
                    'Deploying endpoint antivirus software',
                    'Conducting mandatory employee cybersecurity awareness training and implementing security policies',
                    'Installing biometric fingerprint door locks'
                ],
                'answer' => 2, // C
                'explanation' => 'Administrative controls encompass security policies, background checks, training, and operational procedures.',
            ],
            // Question 111
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'In programming languages like C++ and Java, what is an Identifier?',
                'options' => [
                    'A user-defined name given to a variable, function, class, or structure',
                    'A reserved compiler keyword like `while` or `int`',
                    'A numeric constant literal',
                    'A physical memory transistor address'
                ],
                'answer' => 0, // A
                'explanation' => 'Identifiers are the symbolic names programmers assign to variables, methods, classes, and namespaces.',
            ],
            // Question 112
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'Which variable type in C/C++ is specifically designed to store the physical memory address of another variable?',
                'options' => ['Arrays', 'Pointers', 'Strings', 'Structures'],
                'answer' => 1, // B
                'explanation' => 'Pointers (e.g. `int* p = &var;`) store hexadecimal memory addresses of data objects.',
            ],
            // Question 113
            [
                'part' => 'Database Systems & Normalization',
                'text' => 'In relational database theory, a Functional Dependency X → Y where removing any attribute from composite determinant X causes the dependency to no longer hold is a:',
                'options' => ['Partial Dependency', 'Transitive Dependency', 'Full Functional Dependency', 'Trivial Dependency'],
                'answer' => 2, // C
                'explanation' => 'Full functional dependency means Y is dependent on the entire composite key X, not on any proper subset.',
            ],
            // Question 114
            [
                'part' => 'Database Systems & Architecture',
                'text' => 'A data model that depicts entities, relationships, attributes, and candidate keys independent of physical storage details is a:',
                'options' => ['Logical Persistence / Data Model', 'Physical Storage Model', 'Network Cable Layout', 'UI Wireframe'],
                'answer' => 0, // A
                'explanation' => 'Logical data persistence models structure the entities and relational schemas independently of physical disk allocation.',
            ],
            // Question 115
            [
                'part' => 'Mobile Application Development',
                'text' => 'The multidisciplinary engineering practice encompassing the design, development, security, testing, and lifecycle maintenance of mobile software is:',
                'options' => ['Desktop Computing', 'Embedded Microcode', 'Mobile Software Engineering', 'Hardware Soldering'],
                'answer' => 2, // C
                'explanation' => 'Mobile Software Engineering applies software engineering principles tailored for mobile constraints and operating systems.',
            ],
            // Question 116
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => 'Which relational comparison operator evaluates whether two operands have identical values in C++, Java, and PHP?',
                'options' => ['=', '==', '+=', '!='],
                'answer' => 1, // B
                'explanation' => '`==` is the equality comparison operator, while `=` is the assignment operator.',
            ],
            // Question 117
            [
                'part' => 'Computer Networks & Topology',
                'text' => 'In which network communication mode does a transmitting station send data frames over a shared medium that all other nodes on the segment receive and inspect?',
                'options' => ['Broadcast Network', 'Point-to-Point Unicast Circuit', 'Direct Loopback', 'Point-to-Multipoint Dedicated VPN'],
                'answer' => 0, // A
                'explanation' => 'In broadcast networks (e.g. classic Ethernet bus, wireless LAN), frames are transmitted over a shared channel heard by all nodes.',
            ],
            // Question 118
            [
                'part' => 'Database Systems & Recovery',
                'text' => 'In database administration, Media Recovery handles recovery following:',
                'options' => [
                    'Physical secondary storage failures (e.g. disk head crash, bad disk sectors)',
                    'Temporary CPU thermal throttling',
                    'Syntax errors in SQL statements',
                    'User typos in form inputs'
                ],
                'answer' => 0, // A
                'explanation' => 'Media recovery restores the database from archive backups and redo logs following physical disk loss or corruption.',
            ],
            // Question 119
            [
                'part' => 'Programming Fundamentals',
                'text' => 'A flaw in a program that compiles without errors and executes without crashing, but produces incorrect and unexpected output results, is a:',
                'options' => ['Syntax error', 'Linker error', 'Logic error', 'Hardware interrupt fault'],
                'answer' => 2, // C
                'explanation' => 'Logic errors stem from incorrect algorithm design, producing faulty results despite valid syntax.',
            ],
            // Question 120
            [
                'part' => 'Object-Oriented Programming & UML',
                'text' => 'In Object-Oriented design, a "has-a" whole-part relationship where child component objects can exist independently of the parent container is:',
                'options' => ['Inheritance', 'Aggregation (weak whole-part)', 'Composition (strong whole-part with coincident lifetime)', 'Generalization'],
                'answer' => 1, // B
                'explanation' => 'Aggregation represents a weak whole-part relationship where the part can exist independently of the whole.',
            ],
            // Question 121
            [
                'part' => 'Web Development & PHP',
                'text' => 'Which built-in PHP statement is commonly used to load and execute the contents of an external PHP file into the current script?',
                'options' => ['include() / require()', 'import()', 'fetch()', 'load_module()'],
                'answer' => 0, // A
                'explanation' => '`include` and `require` (and their `_once` variants) are the standard PHP constructs to include external files.',
            ],
            // Question 122
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'A transaction is updating multiple fields in a sensitive account record. To prevent concurrent transactions from reading uncommitted dirty data (Dirty Reads), the transaction must acquire an:',
                'options' => ['Exclusive Write Lock (X Lock)', 'Shared Read Lock (S Lock)', 'Intent Shared Lock', 'Unlocked state'],
                'answer' => 0, // A
                'explanation' => 'An Exclusive lock (X) prevents all other concurrent transactions from obtaining read (S) or write (X) locks on the item.',
            ],
            // Question 123
            [
                'part' => 'Mobile Application Development',
                'text' => 'In Android Intents, the data to be operated upon (e.g., a contact, webpage, or file path) is represented as a:',
                'options' => ['C-style Struct Pointer', 'Binary Hex Dump', 'Uniform Resource Identifier (URI)', 'Global static integer array'],
                'answer' => 2, // C
                'explanation' => 'The data payload in an Android Intent is expressed as a `Uri` (e.g. `Uri.parse("tel:123456")`).',
            ],
            // Question 124
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => 'How must an instance (non-static) method belonging to a class be invoked in Java?',
                'options' => ['Classname.methodName()', 'methodName() globally without reference', 'objectReference.methodName()', 'System.methodName()'],
                'answer' => 2, // C
                'explanation' => 'Non-static methods operate on instance state and must be invoked through an object instance reference.',
            ],
            // Question 125
            [
                'part' => 'Database Systems & Recovery',
                'text' => 'In buffer management and transaction recovery, under the ______ buffer policy, uncommitted buffer pool pages are never flushed to disk before commit, eliminating the need for an UNDO phase.',
                'options' => ['Steal approach', 'Force approach', 'No-Steal approach', 'Immediate update approach'],
                'answer' => 2, // C
                'explanation' => 'In a No-Steal policy, uncommitted transaction updates are kept in RAM until commit, meaning disk never contains uncommitted data and UNDO is never required.',
            ],
            // Question 126
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'The fundamental object-oriented principle that allows a single interface or base reference to take on multiple forms and behaviors at runtime is:',
                'options' => ['Encapsulation', 'Data Hiding', 'Composition', 'Polymorphism (None of the listed incorrect choices)'],
                'answer' => 3, // D
                'explanation' => 'Polymorphism (meaning "many forms") allows one interface to represent multiple distinct underlying data types and behaviors.',
            ],
            // Question 127
            [
                'part' => 'Web Development & CSS',
                'text' => 'Which CSS selector selects the HTML element with `id="header"`?',
                'options' => ['.header', '#header', 'header', '*header'],
                'answer' => 1, // B
                'explanation' => 'The `#` hash prefix is used in CSS to select elements by their unique HTML `id` attribute.',
            ],
            // Question 128
            [
                'part' => 'Mobile Application Development',
                'text' => 'In Android `SmsManager.sendTextMessage(destinationAddress, scAddress, text, sentIntent, deliveryIntent)`, the first two parameters represent:',
                'options' => [
                    'The recipient destination phone number and the SMS Service Center (SMSC) address',
                    'The sender email address and password',
                    'The SIM card slot ID and PIN code',
                    'The text message body and character encoding'
                ],
                'answer' => 0, // A
                'explanation' => 'Param 1 is `destinationAddress` (recipient phone number) and Param 2 is `scAddress` (Service Center address or null for default).',
            ],
            // Question 129
            [
                'part' => 'Computer Hardware & Interfaces',
                'text' => 'Which modern display connector interface carries uncompressed high-definition digital video AND multi-channel digital audio over a single cable?',
                'options' => ['VGA (Video Graphics Array)', 'DVI-A', 'Composite Analog RGB', 'HDMI (High-Definition Multimedia Interface)'],
                'answer' => 3, // D
                'explanation' => 'HDMI and DisplayPort transmit digital video and digital multi-channel audio simultaneously over a single cable.',
            ],
            // Question 130
            [
                'part' => 'Information Security & Architecture',
                'text' => 'What is the primary objective of implementing a Defense-in-Depth security strategy across enterprise IT architecture?',
                'options' => [
                    'To reduce IT procurement costs by using single-vendor solutions',
                    'To increase server clock speeds',
                    'To provide layered, redundant security controls so that if one defensive layer fails, subsequent layers prevent compromise',
                    'To replace software patches with physical key locks'
                ],
                'answer' => 2, // C
                'explanation' => 'Defense-in-depth uses multiple layered defensive mechanisms (firewalls, IDS/IPS, MFA, encryption, patching) so no single point of failure compromises the system.',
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for IT Exit Model 2024 (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

