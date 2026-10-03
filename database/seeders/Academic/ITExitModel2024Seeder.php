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
            [
                'part' => 'Web Development & PHP',
                'text' => "Which PHP function is used to connect to a MySQL database?",
                'options' => ['mysql_con()', 'mysqli_connect()', 'pg_connect()', 'db_connect()'],
                'answer' => 1, // B
                'explanation' => "mysqli_connect() connects to MySQL in PHP.",
            ],
            [
                'part' => 'Computer Networks & Data Link Layer',
                'text' => "Which one of the following is NOT the components of frames?",
                'options' => ['MAC address of source', 'IP address of destination', 'Control options', 'Data'],
                'answer' => 1, // B
                'explanation' => "Frames are Layer 2 and contain MAC addresses, not IP addresses.",
            ],
            [
                'part' => 'Web Development & PHP',
                'text' => "Which PHP superglobal is used to collect form data sent via the HTTP POST method?",
                'options' => ['`$_POST`', '`$_GET`', '`$_REQUEST`', '`$_FORM`'],
                'answer' => 0, // A
                'explanation' => "\$_POST collects POST form data.",
            ],
            [
                'part' => 'Web Development & PHP',
                'text' => "In PHP, which function fetches next row from result set as associative array?",
                'options' => ['mysql_fetch_row()', 'mysql_fetch_array()', 'mysql_fetch_assoc()', 'mysql_fetch_object()'],
                'answer' => 2, // C
                'explanation' => "mysql_fetch_assoc() returns an associative array.",
            ],
            [
                'part' => 'Network Security & Firewalls',
                'text' => "Which of the following is NOT a common network security device?",
                'options' => ['Firewalls', 'Antivirus software', 'Security awareness training', 'Vulnerability scanning'],
                'answer' => 0, // A
                'explanation' => "Based on exam feedback, answer is Firewalls (though all are security measures; question is poorly worded).",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "______ is money that has been spent in the past.",
                'options' => ['Direct cost', 'Indirect cost', 'Sunk cost', 'All'],
                'answer' => 2, // C
                'explanation' => "Sunk cost = money already spent, unrecoverable.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "The insulation of data from direct access by the program is called as",
                'options' => ['Data hiding', 'Inheritance', 'Abstraction', 'Interface'],
                'answer' => 0, // A
                'explanation' => "Data hiding insulates data from direct access.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which method is used to retrieve a value from SharedPreferences?",
                'options' => ['getInt("key")', 'getString("key", null)', 'getBoolean(0, "key")', 'getAll()'],
                'answer' => 1, // B
                'explanation' => "getString(\"key\", null) with default value.",
            ],
            [
                'part' => 'Database Systems & Concurrency',
                'text' => "A transaction A holds shared lock X. If transaction B also requests for shared lock on X",
                'options' => ['Deadlock', 'Immediately rejected', 'Immediately granted', 'Granted as soon as released by A'],
                'answer' => 2, // C
                'explanation' => "Shared locks are compatible → immediately granted.",
            ],
            [
                'part' => 'Computer Networks & DNS',
                'text' => "What is the main purpose of the Domain Name System (DNS)?",
                'options' => ['Store website files', 'Resolve domain names to IP addresses', 'Encrypt web traffic', 'Manage web hosting'],
                'answer' => 1, // B
                'explanation' => "DNS resolves names to IPs.",
            ],
            [
                'part' => 'Database Administration & Recovery',
                'text' => "______ is a block of Recovery Manager (RMAN) job commands that is stored in the recovery catalog.",
                'options' => ['Recovery procedure', 'Recovery block', 'Stored block', 'Stored script'],
                'answer' => 3, // D
                'explanation' => "Stored script in recovery catalog.",
            ],
            [
                'part' => 'Web Development & Client-Side',
                'text' => "Which programming languages are primarily used for creating client-side web applications?",
                'options' => ['Java and C++', 'PHP and Python', 'HTML, CSS, and JavaScript', 'SQL and Ruby'],
                'answer' => 2, // C
                'explanation' => "HTML, CSS, JavaScript for client-side.",
            ],
            [
                'part' => 'Database Systems & ER Modeling',
                'text' => "An entity in A is associated with at least one entity in B, and an entity in B is associated with at most one entity in A. This is called as",
                'options' => ['One-to-many', 'One-to-one', 'Many-to-many', 'Many-to-one'],
                'answer' => 3, // D
                'explanation' => "Many A's to one B.",
            ],
            [
                'part' => 'Operating Systems & Hardware',
                'text' => "What is the purpose of a computer's device drivers?",
                'options' => ['Manage power', 'Provide user interface', 'Allow OS to communicate with hardware', 'Control I/O'],
                'answer' => 2, // C
                'explanation' => "Drivers let OS talk to hardware.",
            ],
            [
                'part' => 'Software Engineering & Requirements',
                'text' => "Which of the following is NOT a common technique used for software requirement validation?",
                'options' => ['Reviews with stakeholders', 'Unit testing', 'User interface mockups', 'Prototyping'],
                'answer' => 1, // B
                'explanation' => "Unit testing is not requirement validation.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "Which operator is used to increment a variable by a specific value in C++?",
                'options' => ['=', '++', '+=', '*='],
                'answer' => 2, // C
                'explanation' => "+= adds a specific value.",
            ],
            [
                'part' => 'Computer Networks & Switching',
                'text' => "Why would a Layer 2 switch need an IP address?",
                'options' => ['To be managed remotely', 'To receive frames', 'To send broadcast frames', 'To function as default gateway'],
                'answer' => 0, // A
                'explanation' => "IP on switch = remote management.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "______ displays the configuration of run-time processing elements and software components...",
                'options' => ['Activity Diagram', 'Deployment Diagram', 'Class Diagram', 'Component Diagram'],
                'answer' => 1, // B
                'explanation' => "Deployment diagram shows run-time configuration.",
            ],
            [
                'part' => 'Web Development & HTML',
                'text' => "Which tag is used to create a hyperlink in HTML?",
                'options' => ['`<link>`', '`<a>`', '`<href>`', '`<url>`'],
                'answer' => 1, // B
                'explanation' => "`<a>` anchor tag.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "One of the following is an object created from a class and represents current state?",
                'options' => ['Class', 'Instance', 'Property', 'Method'],
                'answer' => 1, // B
                'explanation' => "Instance = object from class.",
            ],
            [
                'part' => 'Human-Computer Interaction & UI',
                'text' => "Which is not the Classification of user interface prototyping?",
                'options' => ['Presentation Prototypes', 'Bread board', 'Selecting Prototypes', 'Pilot systems'],
                'answer' => 2, // C
                'explanation' => "\"Selecting Prototypes\" is not a standard classification.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "The section of the project management plan that describes management and technical approaches should include:",
                'options' => ['Project names', 'Project control', 'Sponsor names', 'All'],
                'answer' => 3, // D
                'explanation' => "All of the above.",
            ],
            [
                'part' => 'Web Development & Server-Side',
                'text' => "Which is a common use of server-side scripting?",
                'options' => ['Validating user input on client side', 'Generating dynamic content based on user input', 'Styling HTML', 'Managing browser cookies'],
                'answer' => 1, // B
                'explanation' => "Server-side generates dynamic content.",
            ],
            [
                'part' => 'Computer Networks & Web Protocols',
                'text' => "Which protocol is used for transferring web pages?",
                'options' => ['FTP', 'HTTP', 'SMTP', 'TCP'],
                'answer' => 1, // B
                'explanation' => "HTTP transfers web pages.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "Which is not a built-in data type in C++?",
                'options' => ['Int', 'Float', 'String', 'Char'],
                'answer' => 2, // C
                'explanation' => "string is a class, not primitive.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "A relationship in which the \"from\" activity must finish before the \"to\" activity can start is called",
                'options' => ['Finish to start', 'Start to finish', 'Finish to finish', 'All'],
                'answer' => 0, // A
                'explanation' => "Finish-to-start dependency.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "One of the following indicates ratio of earned value to actual cost; used to estimate projected cost.",
                'options' => ['CPI', 'CV', 'RP', 'All'],
                'answer' => 0, // A
                'explanation' => "CPI = EV/AC.",
            ],
            [
                'part' => 'Software Engineering & Architecture',
                'text' => "In component level design, functionality delivered by a component should be ______ that is, focus on one and only one function.",
                'options' => ['Coupling', 'Cohesive', 'Information domain', 'None'],
                'answer' => 1, // B
                'explanation' => "Cohesive = single-purpose.",
            ],
            [
                'part' => 'Web Development & JavaScript',
                'text' => "Which JavaScript method is used to write content into an HTML document?",
                'options' => ['document.write()', 'document.createElement()', 'document.appendChild()', 'document.innerHTML()'],
                'answer' => 0, // A
                'explanation' => "document.write() writes directly.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which one is correct about Broadcast Receivers?",
                'options' => ['Created by extending BroadcastReceiver', 'Created by extending BroadcastReceiver and overriding onReceive', 'Actively listen for button clicks', 'Handle GUI events'],
                'answer' => 1, // B
                'explanation' => "Extend BroadcastReceiver + override onReceive.",
            ],
            [
                'part' => 'Database Systems & Relational Algebra',
                'text' => "Consider two tuples X and Y, the operation whose result includes tuples that are only in X but not in Y is classified as",
                'options' => ['Set difference', 'Intersection', 'Union', 'Select'],
                'answer' => 0, // A
                'explanation' => "Set difference X − Y.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Given classes A, B, C where C is derived from B, B from A. Public classes in different packages. A class C object can access",
                'options' => ['Any data in C and Only Protected and public data in A and B', 'Protected, default and public data only in C and B', 'Any data in C and only public data in A and B', 'Protected, default and public data only in C'],
                'answer' => 2, // C
                'explanation' => "Any data in C; only public in A and B.",
            ],
            [
                'part' => 'Database Systems & Recovery',
                'text' => "In log-based recovery, the log is a sequence of",
                'options' => ['Filter', 'Records', 'Blocks', 'Numbers'],
                'answer' => 1, // B
                'explanation' => "Log = sequence of records.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "What is the purpose of thermal paste between a CPU and its heatsink?",
                'options' => ['Improve heat transfer', 'Protect CPU', 'Enhance electrical conductivity', 'Prevent dust'],
                'answer' => 0, // A
                'explanation' => "Thermal paste improves heat transfer.",
            ],
            [
                'part' => 'Database Systems & Transactions',
                'text' => "The deadlock state can be changed back to stable state by using ______ statement.",
                'options' => ['Commit', 'Rollback', 'Savepoint', 'Deadlock'],
                'answer' => 1, // B
                'explanation' => "Rollback aborts transaction.",
            ],
            [
                'part' => 'Information Security & Risk Management',
                'text' => "The primary function of an information security risk assessment is to",
                'options' => ['Identify and evaluate potential threats and vulnerabilities', 'Implement security controls', 'Ensure compliance', 'Reduce IT costs'],
                'answer' => 0, // A
                'explanation' => "Risk assessment identifies/evaluates threats.",
            ],
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => "How does the service password-encryption command enhance password security on Cisco routers and switches?",
                'options' => ['Requires encrypted passwords for remote', 'Encrypts passwords stored in configuration files', 'Requires encrypted passwords for console', 'Encrypts passwords sent across network'],
                'answer' => 1, // B
                'explanation' => "Encrypts config file passwords.",
            ],
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => "Which command is used to see interface descriptions and speed and duplex settings?",
                'options' => ['show ip interface brief', 'show vlan brief', 'show running-config interface', 'show ip route'],
                'answer' => 0, // A
                'explanation' => "show ip interface brief.",
            ],
            [
                'part' => 'Enterprise Application Development',
                'text' => "______ is set of components that mediates interaction between the program and the database",
                'options' => ['Data Set', 'Data Table', 'Data Provider', 'Data Relation'],
                'answer' => 2, // C
                'explanation' => "Data Provider mediates interaction.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "______ is the application of knowledge, skills, tools, and techniques to project activities.",
                'options' => ['Operation', 'Project', 'Project Management', 'IT project Management'],
                'answer' => 2, // C
                'explanation' => "Project Management.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "How do you identify a faulty RAM module in a computer?",
                'options' => ['Run memory testing utility', 'Check BIOS settings', 'Inspect physical RAM', 'All'],
                'answer' => 3, // D
                'explanation' => "All methods help identify faulty RAM.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Runtime polymorphism feature in Java is",
                'options' => ['Method overriding', 'Method overloading', 'Operator overloading', 'Constructor overloading'],
                'answer' => 0, // A
                'explanation' => "Method overriding = runtime polymorphism.",
            ],
            [
                'part' => 'Enterprise Application Development',
                'text' => "One of the following is a network interface to application functionality based on standard internet technology?",
                'options' => ['ADO.NET', 'ASP.NET', 'Web services', 'Winforms'],
                'answer' => 2, // C
                'explanation' => "Web services.",
            ],
            [
                'part' => 'Database Systems & Logging',
                'text' => "What is a transaction log in DBMS?",
                'options' => ['Log of all queries', 'Log of all locks', 'Log of schema changes', 'Log of all transactions'],
                'answer' => 3, // D
                'explanation' => "Log of all transactions.",
            ],
            [
                'part' => 'Software Engineering & SDLC',
                'text' => "Which is False about when to use RAD application?",
                'options' => ['Reasonably well-known requirements', 'User involved throughout life cycle', 'Functionality delivered in increments', 'High performance required'],
                'answer' => 3, // D
                'explanation' => "RAD is not suitable for high-performance systems.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "______ tie together data and behavior into a single unit known as Class.",
                'options' => ['Data hiding', 'Inheritance', 'Abstraction', 'Encapsulation'],
                'answer' => 3, // D
                'explanation' => "Encapsulation.",
            ],
            [
                'part' => 'Database Systems & Recovery',
                'text' => "Checkpoints are a part of ______ measures.",
                'options' => ['Authorization', 'Concurrency', 'Recovery', 'Security'],
                'answer' => 2, // C
                'explanation' => "Checkpoints = recovery measure.",
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => "______ is the number of tuples participating in a relationship.",
                'options' => ['Cardinality', 'Degree', 'Domain', 'Set'],
                'answer' => 0, // A
                'explanation' => "Cardinality.",
            ],
            [
                'part' => 'Computer Hardware & Architecture',
                'text' => "What is the function of a computer's BIOS?",
                'options' => ['Manage OS', 'Provide user interface', 'Perform hardware initialization', 'Control power'],
                'answer' => 2, // C
                'explanation' => "BIOS initializes hardware at boot.",
            ],
            [
                'part' => 'Web Development & PHP',
                'text' => "How can you retrieve a value from a URL parameter in PHP?",
                'options' => ['`$_POST[\'param\']`', '`$_GET[\'param\']`', '`$_REQUEST[\'param\']`', '`$_URL[\'param\']`'],
                'answer' => 1, // B
                'explanation' => "\$_GET['param'].",
            ],
            [
                'part' => 'Computer Networks & Topologies',
                'text' => "Three or more devices share a link in ______ connection.",
                'options' => ['Unipoint', 'Multipoint', 'Point to point', 'Simplex'],
                'answer' => 1, // B
                'explanation' => "Multipoint connection.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which two features of OOP are the same?",
                'options' => ['Abstraction and Polymorphism', 'Inheritance and Encapsulation', 'Encapsulation and Polymorphism', 'Encapsulation and Abstraction'],
                'answer' => 3, // D
                'explanation' => "Encapsulation and Abstraction are closely related.",
            ],
            [
                'part' => 'Database Systems & Relational Algebra',
                'text' => "The selection condition of SELECT operator is considered as",
                'options' => ['Row expression', 'Column expression', 'String expression', 'Boolean expression'],
                'answer' => 3, // D
                'explanation' => "Boolean expression evaluates true/false.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "Which is the IT project integration management process that involves carrying out the project management plan?",
                'options' => ['Developing project charter', 'Developing project management plan', 'Directing and controlling project', 'All'],
                'answer' => 2, // C
                'explanation' => "Directing and controlling project.",
            ],
            [
                'part' => 'Software Engineering & Prototyping',
                'text' => "______ prototyping is generally limited function, limited interaction prototyping effort.",
                'options' => ['High-fidelity', 'Low-fidelity', 'Throw-away', 'Evolutionary'],
                'answer' => 1, // B
                'explanation' => "Low-fidelity prototyping.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which SQLiteOpenHelper method is used for writing, updating or deleting data?",
                'options' => ['getReadableDatabase()', 'update()', 'insert()', 'getWritableDatabase()'],
                'answer' => 3, // D
                'explanation' => "getWritableDatabase().",
            ],
            [
                'part' => 'Computer Networks & Switching',
                'text' => "A process that helps switch to remove old entries and free memory of MAC address table to add new entries is called?",
                'options' => ['Formatting', 'Learning', 'Aging', 'Flooding'],
                'answer' => 2, // C
                'explanation' => "Aging removes old MAC entries.",
            ],
            [
                'part' => 'Computer Networks & Sockets',
                'text' => "What is the term for an endpoint of an inter-process communication flow across a computer network?",
                'options' => ['port', 'machine', 'socket', 'pipe'],
                'answer' => 2, // C
                'explanation' => "Socket.",
            ],
            [
                'part' => 'Database Systems & Recovery',
                'text' => "Most backup and recovery commands in ______ are executed by server sessions.",
                'options' => ['Backup Manager', 'Recovery Manager', 'Backup and Recovery Manager', 'Database Manager'],
                'answer' => 2, // C
                'explanation' => "Backup and Recovery Manager.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which class is suitable for displaying notifications?",
                'options' => ['NotificationChannel', 'NotificationManager', 'NotificationCompat.Builder', 'notify(id,b.build())'],
                'answer' => 1, // B
                'explanation' => "NotificationManager.",
            ],
            [
                'part' => 'Computer Networks & NAT',
                'text' => "Which statements accurately describe an advantage when deploying NAT for IPv4?",
                'options' => ['NAT impacts switch performance negatively', 'NAT causes routing tables to include more information', 'NAT adds authentication', 'NAT slows down IPv4 address depletion'],
                'answer' => 3, // D
                'explanation' => "NAT slows IPv4 depletion.",
            ],
            [
                'part' => 'Database Systems & Relational Algebra',
                'text' => "Projection of columns in relational algebra operation creates",
                'options' => ['horizontal partitioning', 'vertical partitioning', 'combination of attributes', 'All except C'],
                'answer' => 1, // B
                'explanation' => "Projection = vertical partitioning.",
            ],
            [
                'part' => 'Event-Driven Programming & GUI',
                'text' => "One of the following is FALSE about form?",
                'options' => ['Form is control placed in UI element', 'Form is area on screen', 'Form is a control', 'Windows forms controls are reusable'],
                'answer' => 0, // A
                'explanation' => "Form is a container/window, not a control placed in UI.",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "Which layer does the data link layer take packets from and encapsulate them into frames?",
                'options' => ['transport', 'application', 'network', 'physical'],
                'answer' => 2, // C
                'explanation' => "Data Link takes from Network layer.",
            ],
            [
                'part' => 'Information Security & Architecture',
                'text' => "A key principle of secure system architecture is:",
                'options' => ['Centralization', 'Modularity', 'Openness', 'Complexity'],
                'answer' => 1, // B
                'explanation' => "Modularity.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "What is a constant in C++?",
                'options' => ['Fixed value that cannot be changed', 'Reserved word', 'Named storage location', 'Output produced by program'],
                'answer' => 0, // A
                'explanation' => "Constant = fixed value.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "What is the purpose of curly braces {} in a C++ program?",
                'options' => ['Define function', 'Indicate beginning and end of block', 'Declare variables', 'Provide input'],
                'answer' => 1, // B
                'explanation' => "Block of code delimiters.",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "In the OSI model, as a data packet moves from lower to upper layers, headers are",
                'options' => ['Added', 'Removed', 'Rearranged', 'Randomized'],
                'answer' => 1, // B
                'explanation' => "Decapsulation removes headers.",
            ],
            [
                'part' => 'Web Development & PHP',
                'text' => "What is the primary difference between include() and require() in PHP?",
                'options' => ['include() only once', 'require() fatal error, include() warning', 'require() for files', 'No difference'],
                'answer' => 1, // B
                'explanation' => "require() = fatal; include() = warning.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "What is the purpose of the address operator (&) in C++?",
                'options' => ['Declare variable', 'Access value', 'Assign value', 'Obtain memory address'],
                'answer' => 3, // D
                'explanation' => "& returns memory address.",
            ],
            [
                'part' => 'Database Systems & Relational Model',
                'text' => "Course (Course_Id, Section, Semester), here the Course_Id, Section and Semester are ______ and course is a ______",
                'options' => ['Relations, Attribute', 'Attributes, Relation', 'Attribute, Tuple', 'Tuple, Attributes'],
                'answer' => 1, // B
                'explanation' => "Attributes; relation (table).",
            ],
            [
                'part' => 'Web Development & Architecture',
                'text' => "Which best describes a static website?",
                'options' => ['Changes based on user interactions', 'Does not change unless manually updated', 'Uses server-side scripting', 'Requires authentication'],
                'answer' => 1, // B
                'explanation' => "Static = manually updated only.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "Which block used to add code always executed regardless of exception?",
                'options' => ['Finally', 'Catch', 'Try', 'Thrown'],
                'answer' => 0, // A
                'explanation' => "Finally always executes.",
            ],
            [
                'part' => 'Computer Networks & Telecommunications',
                'text' => "______ is a device that converts digital signals into analog signals that travel over phone lines.",
                'options' => ['Modem', 'Firewall', 'Gateway', 'Repeater'],
                'answer' => 0, // A
                'explanation' => "Modem = modulator/demodulator.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Among the options, the layout that arranges its views in a stack order is",
                'options' => ['Relative Layout', 'Card Layout', 'Frame Layout', 'Constraint Layout'],
                'answer' => 0, // A
                'explanation' => "Relative Layout (based on exam key).",
            ],
            [
                'part' => 'Computer Networks & Subnetting',
                'text' => "A network administrator is adding a new LAN. The new LAN must support 25 connected devices. What is the smallest network mask?",
                'options' => ['255.255.255.224', '255.255.255.192', '255.255.255.240', '255.255.255.128'],
                'answer' => 0, // A
                'explanation' => "/27 (255.255.255.224) gives 30 hosts ≥ 25.",
            ],
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => "Which information does the show startup-config command display?",
                'options' => ['IOS image copied into RAM', 'Bootstrap program', 'Contents of saved configuration in NVRAM', 'Current running configuration in RAM'],
                'answer' => 2, // C
                'explanation' => "Saved config in NVRAM.",
            ],
            [
                'part' => 'Web Development & HTML',
                'text' => "When handling form data in PHP, which attribute of the HTML `<form>` tag specifies how the form data should be sent?",
                'options' => ['action', 'method', 'enctype', 'target'],
                'answer' => 1, // B
                'explanation' => "method = GET or POST.",
            ],
            [
                'part' => 'Programming Fundamentals',
                'text' => "Which control statement is used for executing different blocks of code based on multiple conditions?",
                'options' => ['If...else', 'Switch', 'For loop', 'While loop'],
                'answer' => 1, // B
                'explanation' => "Switch handles multiple conditions.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which of the following statements is not true?",
                'options' => ['Private member cannot be accessed by methods of same class', 'Public member can be accessed in all packages', 'Private member cannot be accessed from derived class', 'Protected member can be accessed from derived class'],
                'answer' => 0, // A
                'explanation' => "Private CAN be accessed by methods of same class.",
            ],
            [
                'part' => 'Object-Oriented Programming & Polymorphism',
                'text' => "Which statement is correct, when an overridden method is called from within a subclass?",
                'options' => ['Compiler chooses randomly', 'Always refers to subclass version', 'Compile time error', 'Always refers to superclass version'],
                'answer' => 1, // B
                'explanation' => "Runtime polymorphism → subclass version.",
            ],
            [
                'part' => 'Database Systems & Conceptual Modeling',
                'text' => "Which can be a multivalued attribute?",
                'options' => ['Email Address', 'Gender', 'Date-of-birth', 'Age'],
                'answer' => 0, // A
                'explanation' => "Multiple emails per person.",
            ],
            [
                'part' => 'Computer Networks & Data Transmission',
                'text' => "If a link transmits 4000 frames per second, and each slot has 8 bits, what is the transmission rate using TDM?",
                'options' => ['500kbps', '32kbps', '32bps', '500bps'],
                'answer' => 1, // B
                'explanation' => "4000 × 8 = 32,000 bps = 32 kbps.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which is not an OOPS concept?",
                'options' => ['Encapsulation', 'Polymorphism', 'Exception', 'Abstraction'],
                'answer' => 2, // C
                'explanation' => "Exception.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which method is used to stop a bound service?",
                'options' => ['System.exit(0)', 'selfStop()', 'stopService()', 'None'],
                'answer' => 3, // D
                'explanation' => "Bound services stop when all clients unbind.",
            ],
            [
                'part' => 'Database Systems & Fault Tolerance',
                'text' => "______ is an essential part of any backup system.",
                'options' => ['Filter', 'Recovery', 'Security', 'Scalability'],
                'answer' => 1, // B
                'explanation' => "Recovery.",
            ],
            [
                'part' => 'Web Development & HTML',
                'text' => "Which attribute of the HTML `<form>` tag specifies the URL of the page that will process the form data?",
                'options' => ['action', 'method', 'enctype', 'target'],
                'answer' => 0, // A
                'explanation' => "action = processing URL.",
            ],
            [
                'part' => 'Programming Fundamentals & I/O',
                'text' => "______ is sequence of bytes traveling from a source to a destination over a communication path?",
                'options' => ['File', 'Stream', 'Record', 'Field'],
                'answer' => 1, // B
                'explanation' => "Stream.",
            ],
            [
                'part' => 'Computer Hardware & Interfaces',
                'text' => "A USB port can connect up to ______ different peripherals.",
                'options' => ['126', '127', '128', '129'],
                'answer' => 1, // B
                'explanation' => "127 (including host).",
            ],
            [
                'part' => 'Computer Hardware & Troubleshooting',
                'text' => "How do you troubleshoot a computer that fails to boot up?",
                'options' => ['Check monitor and keyboard', 'Run virus scan', 'Check power supply, RAM, and boot device', 'All'],
                'answer' => 3, // D
                'explanation' => "All are troubleshooting steps.",
            ],
            [
                'part' => 'Programming Fundamentals',
                'text' => "Which loop statement is guaranteed to execute its body at least once?",
                'options' => ['If...else', 'Switch', 'For loop', 'Do...while'],
                'answer' => 3, // D
                'explanation' => "do-while executes at least once.",
            ],
            [
                'part' => 'Web Development & PHP',
                'text' => "What is the correct way to start a PHP block of code?",
                'options' => ['`<l>php ?>`', '`<l>php ?>`', '`<l>% %>`', '`<l>script php>`'],
                'answer' => 0, // A
                'explanation' => "Options garbled; correct is `<?php`.",
            ],
            [
                'part' => 'Web Development & CSS',
                'text' => "What does the CSS property margin do?",
                'options' => ['Sets space inside border', 'Sets space outside border', 'Sets thickness of border', 'Sets background color'],
                'answer' => 1, // B
                'explanation' => "margin = outside border.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Which method is suitable for storing an integer data in a shared preference file?",
                'options' => ['put(key,2)', 'put(key,"2")', 'putInt(key,2)', 'putInt(key,"2")'],
                'answer' => 2, // C
                'explanation' => "putInt(key,2) stores integer.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "Which process is not involved in project scope management?",
                'options' => ['Resource estimation', 'Expert judgment', 'Product analysis', 'Facilitated workshops'],
                'answer' => 0, // A
                'explanation' => "Resource estimation is not scope management.",
            ],
            [
                'part' => 'Programming Fundamentals',
                'text' => "What is the purpose of a function in programming?",
                'options' => ['Declare variables', 'Perform arithmetic', 'Define program structure', 'Encapsulate instructions for reuse'],
                'answer' => 3, // D
                'explanation' => "Functions encapsulate reusable code.",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "Which layer is an addition to OSI model when compared with TCP/IP model?",
                'options' => ['Application layer', 'Network layer', 'Transport layer', 'Session and Presentation layer'],
                'answer' => 3, // D
                'explanation' => "OSI has Session + Presentation; TCP/IP combines into Application.",
            ],
            [
                'part' => 'Database Systems & Data Modeling',
                'text' => "Objects that contain the same types of values and the same methods are grouped into",
                'options' => ['One tuples from one relation', 'Zero tuples and empty relation', 'Zero tuples from two relation', 'Two tuples from empty relation'],
                'answer' => 1, // B
                'explanation' => "Zero tuples and empty relation.",
            ],
            [
                'part' => 'IT Project Management',
                'text' => "______ is the total direct and indirect costs incurred in accomplishing work on an activity during a given period.",
                'options' => ['Actual cost', 'Earned value', 'Planned value', 'All'],
                'answer' => 0, // A
                'explanation' => "Actual cost.",
            ],
            [
                'part' => 'Computer Hardware & Power',
                'text' => "What is the primary purpose of a computer power supply?",
                'options' => ['Convert AC to DC', 'Provide storage', 'Cool internal components', 'Manage I/O'],
                'answer' => 0, // A
                'explanation' => "PSU converts AC to DC.",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "The functionalities of the presentation layer include",
                'options' => ['Data compression', 'Data encryption', 'Data description', 'All'],
                'answer' => 3, // D
                'explanation' => "All of the above.",
            ],
            [
                'part' => 'Computer Networks & Management',
                'text' => "Which allows you to connect and login to a remote computer?",
                'options' => ['SMTP', 'HTTP', 'FTP', 'Telnet'],
                'answer' => 3, // D
                'explanation' => "Telnet remote login.",
            ],
            [
                'part' => 'Web Development & Client-Side',
                'text' => "To create a dynamic and interactive web page, which technology would you use with HTML and CSS?",
                'options' => ['Java', 'JavaScript', 'SQL', 'XML'],
                'answer' => 1, // B
                'explanation' => "JavaScript.",
            ],
            [
                'part' => 'Distributed Systems & Networks',
                'text' => "When collection of various computers seems a single coherent system to its client, then it is called",
                'options' => ['computer network', 'distributed system', 'networking system', 'mail system'],
                'answer' => 0, // A
                'explanation' => "Computer network (based on exam feedback).",
            ],
            [
                'part' => 'Computer Networks & IP Addressing',
                'text' => "The address used by applications and hosts to send information to all nodes on a network is called?",
                'options' => ['Network Address', 'IP Address', 'Broadcast Address', 'Host Address'],
                'answer' => 2, // C
                'explanation' => "Broadcast Address.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Among the onStartCommand() method return options, which one will restart your activity component even if killed?",
                'options' => ['START_REDELIVER_INTENT', 'START_NOT_STICKY', 'START_STICKY', 'All'],
                'answer' => 2, // C
                'explanation' => "START_STICKY.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "In android studio file structure, the file used to register minSdk, targetSdk and app dependencies is",
                'options' => ['Settings.gradle', 'Build.gradle', 'Strings', 'Android manifest'],
                'answer' => 1, // B
                'explanation' => "Build.gradle.",
            ],
            [
                'part' => 'Database Systems & SQL',
                'text' => "In which database languages we used, the commands grant and revoke privileges?",
                'options' => ['DML', 'DCL', 'VDL', 'DDL'],
                'answer' => 1, // B
                'explanation' => "Data Control Language.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "______ is a relationship between two things in which change in one element also affects the other one.",
                'options' => ['Correlation', 'Dependency', 'Association', 'None'],
                'answer' => 1, // B
                'explanation' => "Dependency.",
            ],
            [
                'part' => 'Information Security & Controls',
                'text' => "Which is considered an administrative security measure?",
                'options' => ['Firewalls', 'Antivirus', 'Security awareness training', 'Intrusion detection'],
                'answer' => 2, // C
                'explanation' => "Security awareness training.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "What are identifiers in C++?",
                'options' => ['Words used to identify elements in C++ program', 'Words used to define variables and constants', 'Reserved words', 'User-defined words for documentation'],
                'answer' => 0, // A
                'explanation' => "Identifiers identify elements.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "Which concept allows you to store the memory address of a variable in C++?",
                'options' => ['Arrays', 'Pointers', 'Strings', 'Structures'],
                'answer' => 1, // B
                'explanation' => "Pointers store addresses.",
            ],
            [
                'part' => 'Database Systems & Normalization',
                'text' => "Considering functional dependency, the one in which removal from some attributes must affect dependency is called",
                'options' => ['Partial Functional Dependency', 'Transitive Functional Dependency', 'Full Functional Dependency', 'All'],
                'answer' => 3, // D
                'explanation' => "All are types of functional dependencies.",
            ],
            [
                'part' => 'Database Systems & Architecture',
                'text' => "______ show the data entities your application will support, the data attributes, relationships, and candidate keys.",
                'options' => ['Logical persistence models', 'Physical persistence model', 'User interface modeling', 'None'],
                'answer' => 0, // A
                'explanation' => "Logical persistence models.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "Design, development, and maintenance of applications for mobile devices is referred as",
                'options' => ['developing mobile apps', 'software engineering', 'mobile computing', 'mobile software engineering'],
                'answer' => 3, // D
                'explanation' => "Mobile software engineering.",
            ],
            [
                'part' => 'Programming Fundamentals & C++',
                'text' => "Which operator is used to compare two values for equality in C++?",
                'options' => ['=', '==', '+=', '/='],
                'answer' => 1, // B
                'explanation' => "==.",
            ],
            [
                'part' => 'Computer Networks & Topology',
                'text' => "Communication channel is shared by all the machines on the network in",
                'options' => ['broadcast network', 'unicast network', 'multicast network', 'anycast network'],
                'answer' => 0, // A
                'explanation' => "Broadcast network.",
            ],
            [
                'part' => 'Database Systems & Recovery',
                'text' => "Media recovery deals with",
                'options' => ['Disk errors', 'Hard errors', 'System errors', 'Power failures'],
                'answer' => 0, // A
                'explanation' => "Disk errors.",
            ],
            [
                'part' => 'Programming Fundamentals',
                'text' => "One of the following refers error occur when your code doesn't quite behave the way you thought?",
                'options' => ['Design-time', 'Runtime', 'Logic errors', 'Exception'],
                'answer' => 2, // C
                'explanation' => "Logic errors.",
            ],
            [
                'part' => 'Object-Oriented Programming & UML',
                'text' => "______ is a relationship between two classes where one class is a part of another class.",
                'options' => ['Association', 'Aggregation', 'Collaboration', 'Abstraction'],
                'answer' => 1, // B
                'explanation' => "Aggregation = \"has-a\" relationship.",
            ],
            [
                'part' => 'Web Development & PHP',
                'text' => "In PHP, which function is used to include the content of one PHP file into another?",
                'options' => ['include()', 'require()', 'import()', 'Both include() and import()'],
                'answer' => 0, // A
                'explanation' => "include() (import() doesn't exist in PHP).",
            ],
            [
                'part' => 'Database Systems & Concurrency',
                'text' => "A transaction is required to update a number of fields... no dirty reads. What type of database lock?",
                'options' => ['Exclusive write lock', 'Exclusive read lock', 'Shared read lock', 'Shared write lock'],
                'answer' => 0, // A
                'explanation' => "Exclusive write lock.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "The data portion of an intent is expressed in the form of",
                'options' => ['Verb', 'Variable', 'URI', 'None'],
                'answer' => 2, // C
                'explanation' => "URI.",
            ],
            [
                'part' => 'Object-Oriented Programming & Java',
                'text' => "If the method is not static; how to invoke in Java?",
                'options' => ['Methodname()', 'Classname.methodname()', 'Objectname.methodname()', 'Variablename.methodname'],
                'answer' => 2, // C
                'explanation' => "Objectname.methodname().",
            ],
            [
                'part' => 'Database Systems & Recovery',
                'text' => "In which approach UNDO will never be needed?",
                'options' => ['Force', 'Steal', 'Immediate Update', 'No-Steal'],
                'answer' => 3, // D
                'explanation' => "No-Steal.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "______ is one of the basic principles of OOP that use one object in multiple forms.",
                'options' => ['Inheritance', 'Interface', 'Encapsulation', 'None of the above'],
                'answer' => 3, // D
                'explanation' => "Correct answer is Polymorphism (not listed).",
            ],
            [
                'part' => 'Web Development & CSS',
                'text' => "How do you select an element with the id \"header\" in CSS?",
                'options' => ['.header', '#header', 'header', '*header'],
                'answer' => 1, // B
                'explanation' => "#header.",
            ],
            [
                'part' => 'Mobile Application Development',
                'text' => "What does the 1st two parameters represent in: smsManager.sendTextMessage(param1, param2, param3, null, null);?",
                'options' => ['phone number and message center', 'phone number and message text', 'message text and phone number', 'message text and message center'],
                'answer' => 0, // A
                'explanation' => "phone number and message center.",
            ],
            [
                'part' => 'Computer Hardware & Interfaces',
                'text' => "What connector can have audio and video pass through it?",
                'options' => ['VGA', 'DVI', 'RGB', 'HDMI'],
                'answer' => 3, // D
                'explanation' => "HDMI.",
            ],
            [
                'part' => 'Information Security & Architecture',
                'text' => "The purpose of implementing defense-in-depth in an information system is to",
                'options' => ['Improve system performance', 'Reduce IT support costs', 'Provide multiple layers of security controls', 'Ensure regulatory compliance'],
                'answer' => 2, // C
                'explanation' => "Multiple layers of security.",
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

