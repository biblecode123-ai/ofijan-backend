<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITModelExam2016Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding 2016 Model Examination for IT 4th Year Students...');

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
            ['exam_title' => '2016 Model Examination for IT 4th Year Students'],
            [
                'description' => '2016 Model Exit Examination for Information Technology (IT) 4th Year Students with complete answers and detailed explanations.',
                'academic_year' => '2016 E.C.',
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
                'part' => 'Software Engineering & UML',
                'text' => "Which one of the following is not true about SDLC?",
                'options' => ['Conceptual model', 'Enables quality software', 'Involves 5-7 phases', 'None'],
                'answer' => 3, // D
                'explanation' => "All statements are true.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "In which phase of SDLC do you meet customers and analyze market requirements?",
                'options' => ['Planning', 'Requirement Gathering', 'Analysis and design', 'Implementation'],
                'answer' => 0, // A
                'explanation' => "Planning phase involves customer meetings.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which one of the following is not true about UML?",
                'options' => ['Graphical language', 'Standard way to write blueprints', 'Programming language', 'None'],
                'answer' => 2, // C
                'explanation' => "UML is a modeling language, not a programming language.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which diagram is used to analyze system's high-level requirements using actors and relationships?",
                'options' => ['Activity diagram', 'Sequence diagram', 'Use case diagram', 'Class diagram'],
                'answer' => 2, // C
                'explanation' => "Use case uses actors/relationships.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which UML diagram is not behavioral diagram?",
                'options' => ['Activity diagram', 'Sequence diagram', 'Use case diagram', 'Class diagram'],
                'answer' => 3, // D
                'explanation' => "Class diagram is structural.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which SDLC modeling technique arranges all phases sequentially?",
                'options' => ['Agile', 'Waterfall', 'Spiral', 'Iterative'],
                'answer' => 1, // B
                'explanation' => "Waterfall is sequential.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which modeling technique breaks down software development into smaller pieces?",
                'options' => ['Agile', 'Waterfall', 'Spiral', 'Iterative'],
                'answer' => 3, // D
                'explanation' => "Iterative breaks into iterations.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is correctly matched according to sections of a class in class diagram?",
                'options' => ['Upper - class name', 'Middle - methods', 'Lower - attributes', 'All'],
                'answer' => 0, // A
                'explanation' => "Upper = class name.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Which protocol is used for communicating over a network and divides any message into series of packets?",
                'options' => ['HTTP', 'TCP/IP', 'FTP', 'DHCP'],
                'answer' => 1, // B
                'explanation' => "TCP/IP divides messages into packets.",
            ],
            [
                'part' => 'General',
                'text' => "Which is true about Static websites?",
                'options' => ['Coded in HTML, CSS, JS', 'Prebuilt content same every time', 'Content changed only when manually published', 'All'],
                'answer' => 3, // D
                'explanation' => "All are true.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is not true about HTML?",
                'options' => ['Stands for Hypertext Markup Language', 'It\'s a programming language', 'Describes structure semantically', 'Must have htm or html extension'],
                'answer' => 1, // B
                'explanation' => "HTML is a markup language, not a programming language.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is the correct sequence of tags in HTML document?",
                'options' => ['body, head, html, title', 'title, head, body, html', 'html, head, title, body', 'head, body, html, title'],
                'answer' => 2, // C
                'explanation' => "html → head → title → body.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is the correct way to create a hyperlink in HTML?",
                'options' => ['`<a href="second.html">SECOND</a>`', '`<link href="second.html">SECOND</link>`', '`<a>second.html</a>`', '`<hyperlink href="second.html">SECOND</hyperlink>`'],
                'answer' => 0, // A
                'explanation' => "Correct anchor syntax.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is correct about CSS syntax?",
                'options' => ['Selector {property = "value"}', 'Selector {property: value;}', 'Selector "property = value"', 'Selector {property: value}'],
                'answer' => 1, // B
                'explanation' => "Correct CSS syntax with colon and semicolon.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is the correct way to use external CSS in HTML head section?",
                'options' => ['`<link rel="stylesheet" type="text/css" src="mycss.css">`', '`<external rel="stylesheet" type="text/css" src="mycss.css">`', '`<link rel="stylesheet" type="text/css" href="mycss.css">`', '`<style rel="stylesheet" type="text/css" href="mycss.css">`'],
                'answer' => 2, // C
                'explanation' => "href (not src) for link tag.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is the correct way to use external JavaScript code in HTML head section?",
                'options' => ['`<script type="text/javascript" src="filename.js"></script>`', '`<javaScript type="text/javascript" href="filename.js">`', '`<link src="filename.js type="text/javascript">javaScript</link>`', '`<script type;text/javascript; src:filename.js></script>`'],
                'answer' => 0, // A
                'explanation' => "Correct script src syntax.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which program is run on a web server to generate dynamic web pages?",
                'options' => ['Client-side scripts', 'Server-side scripts', 'Front-end scripts', 'Cascading scripts'],
                'answer' => 1, // B
                'explanation' => "Server-side scripts generate dynamic pages.",
            ],
            [
                'part' => 'General',
                'text' => "Which is not the functionality of server-side scripts?",
                'options' => ['Manage data in database', 'Send and receive cookies', 'Encrypt and validate data', 'Build APIs'],
                'answer' => 2, // C
                'explanation' => "Encryption is a separate mechanism.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is not true about PHP?",
                'options' => ['Documents end with .php', 'A PHP document will output only HTML', 'Can connect to databases', 'Server-side scripting language'],
                'answer' => 1, // B
                'explanation' => "PHP can output many formats.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is the correct way of defining a variable in PHP?",
                'options' => ['`var $variable_name = value;`', '`$variable_name = value;`', '`variable_name = $value`', '`$variable_name = value;`'],
                'answer' => 1, // B
                'explanation' => "`\$variable_name = value;` is correct PHP syntax.",
            ],
            [
                'part' => 'General',
                'text' => "Which is true about POST method?",
                'options' => ['POST requests are cached', 'POST requests remain in browser history', 'POST requests can be bookmarked', 'POST requests have restrictions on data length'],
                'answer' => 3, // D
                'explanation' => "POST has data length restrictions.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which function is used to connect with MySQL database?",
                'options' => ['mysql_connect()', 'mysql_close()', 'mysql_error()', 'mysql_db()'],
                'answer' => 0, // A
                'explanation' => "mysql_connect() establishes a connection.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which feature of OOPS describes reusability of code?",
                'options' => ['Abstraction', 'Encapsulation', 'Polymorphism', 'Inheritance'],
                'answer' => 3, // D
                'explanation' => "Inheritance enables code reuse.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which is not true about OOP concept?",
                'options' => ['Encapsulation', 'Polymorphism', 'Exception', 'Abstraction'],
                'answer' => 2, // C
                'explanation' => "Exception is not an OOP pillar.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which definition best describes polymorphism?",
                'options' => ['Process many messages in one way', 'Process undefined messages in at least one way', 'Process message in more than one form', 'Process message in only one form'],
                'answer' => 2, // C
                'explanation' => "Polymorphism = many forms.",
            ],
            [
                'part' => 'General',
                'text' => "Which is not true about Object-Oriented programming paradigm?",
                'options' => ['Represents real-world scenarios using objects', 'Objects communicate by passing messages', 'There are access specifiers', 'It follows "Bottom-Up Approach"'],
                'answer' => 3, // D
                'explanation' => "OOP follows a bottom-up approach (the statement is actually true, making the question flawed).",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "What will be the output of the following program?\n\nint values[] = {1,2,3,4,5,6,7,8,9,10};\nfor(int i=0; i< Y; ++i)\n    System.out.println(values[i]);",
                'options' => ['1', '12345678910', '10', 'error'],
                'answer' => 3, // D
                'explanation' => "Y is undefined → compilation error.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which one of the following is bytecode in Java?",
                'options' => ['Code generated by java compiler', 'Block of codes written in java class', 'Extension of java code', 'Name of library'],
                'answer' => 0, // A
                'explanation' => "Javac produces bytecode.",
            ],
            [
                'part' => 'General',
                'text' => "Which one of the following is a template for creating different objects?",
                'options' => ['Array', 'Class', 'Method', 'Interface'],
                'answer' => 1, // B
                'explanation' => "Class is the template.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which is true about Rapid Application Development (RAD)?",
                'options' => ['Minimal planning', 'Rapid through frequent iterations', 'Prototyping and early testing', 'Reduced development time', 'All'],
                'answer' => 4, // E
                'explanation' => "All are true.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which is not true about .NET?",
                'options' => ['Software framework by Microsoft', 'It\'s a programming language', 'Supports 60+ languages', 'Developer tools, languages, libraries'],
                'answer' => 1, // B
                'explanation' => ".NET is a framework, not a language.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which is the runtime environment that manages and executes .NET code?",
                'options' => ['Common language runtime', 'Framework Class Library', 'Base class library', 'ADO'],
                'answer' => 0, // A
                'explanation' => "CLR executes .NET code.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "The CLR compiles source code into",
                'options' => ['Source code', 'MSIL', 'Bytecode', 'Machine code'],
                'answer' => 1, // B
                'explanation' => "CLR compiles to MSIL.",
            ],
            [
                'part' => 'General',
                'text' => "Every code written in C# has the extension of",
                'options' => ['.cpp', '.cc', '.cs', '.c#'],
                'answer' => 2, // C
                'explanation' => ".cs is C# source extension.",
            ],
            [
                'part' => 'General',
                'text' => "Which is not element of GUI in event-driven programming?",
                'options' => ['Button', 'Dialog boxes', 'Event', 'Menu'],
                'answer' => 2, // C
                'explanation' => "Event is a concept, not a GUI element.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "What is the outcome of the following configuring the router?\n\nR1(config)#line vty 0 4\nR1(config)#password checkit\nR1(config)#login",
                'options' => ['Creating local user account', 'Requires checkit before saving', 'Set password for telnet', 'Assure password before user EXEC'],
                'answer' => 2, // C
                'explanation' => "Configures Telnet password for VTY lines.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Where the start-up configuration is stored when configuring switch or router?",
                'options' => ['Startup config.txt', 'DRAM', 'NVRAM', 'ROM'],
                'answer' => 2, // C
                'explanation' => "Startup config stored in NVRAM.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "The default administrative distance of RIP is equal to",
                'options' => ['15', '128', '120', '30'],
                'answer' => 2, // C
                'explanation' => "RIP AD = 120.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Which command used to display RIP routing updates?",
                'options' => ['Debug ip rip', 'Show ip rip', 'en ip rip', 'exit ip rip'],
                'answer' => 0, // A
                'explanation' => "debug ip rip shows live updates.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "A router with valid OS... enable secret but no console password. When router boots up, which mode displays?",
                'options' => ['global config', 'setup', 'privileged EXEC', 'user EXEC'],
                'answer' => 3, // D
                'explanation' => "No console password → user EXEC mode.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Which command is used to encrypt all passwords in a router configuration file?",
                'options' => ['enable secret', 'service password-encryption', 'enable password', 'encrypt password'],
                'answer' => 1, // B
                'explanation' => "service password-encryption.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Why it is difficult to routing loops to occur in link-state routing?",
                'options' => ['Hold down times', 'Complete synchronized views', 'Simple view based on hop count', 'Flood LSAs'],
                'answer' => 1, // B
                'explanation' => "All routers have synchronized topology view.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Which statement is true about VLAN configuration?",
                'options' => ['Switch must be in VTP server or Transparent mode', 'Switch must be in config-vlan mode', 'Dynamic inter-VLAN routing supported on VLAN2-4064', 'VTP transparent saves to running config only'],
                'answer' => 0, // A
                'explanation' => "Must be VTP server or Transparent.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "Which is a relational database technology used most often when developer requires embedded database in small android application?",
                'options' => ['SQLAppLite', 'MySqlite', 'SQLite', 'ODBLite'],
                'answer' => 2, // C
                'explanation' => "SQLite is Android's embedded DB.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "Which is an expression in an android app's manifest file that specifies the type of intents the component would like to receive?",
                'options' => ['bindService', 'Intent filter', 'Intent Service', 'StartActivity'],
                'answer' => 1, // B
                'explanation' => "Intent filter declares acceptable intents.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "SQLiteOpenHelper class constructor accepts all the following arguments Except.",
                'options' => ['Version', 'Context', 'Factory', 'Name', 'Service'],
                'answer' => 4, // E
                'explanation' => "Service is not a constructor argument.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "If the service is designed with a client-server interface, you can bind to the service from another component by passing an Intent to",
                'options' => ['startService()', 'bindService()', 'startActivity()', 'onActivityResult()'],
                'answer' => 1, // B
                'explanation' => "bindService() for client-server binding.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "Which is asynchronous messages which allow application components to request functionality from other Android components?",
                'options' => ['Service', 'Activity', 'Intent', 'SQLite Database'],
                'answer' => 2, // C
                'explanation' => "Intent = asynchronous message.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "Which is a core android library that provides applications with access to standard OS services including messages, system services and IPC?",
                'options' => ['android.content', 'android.os', 'android.app', 'database'],
                'answer' => 1, // B
                'explanation' => "android.os provides OS services.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "Which component of the android application help to play music in the background while the user is in a different application?",
                'options' => ['Activities', 'Content Providers', 'Fragments', 'services', 'Broadcast Receivers'],
                'answer' => 3, // D
                'explanation' => "Service runs in background.",
            ],
            [
                'part' => 'Software Engineering & UML',
                'text' => "Which software is not categorized into mobile operating system?",
                'options' => ['Android OS', 'Apple OS', 'iOS', 'windows OS', 'Symbian OS'],
                'answer' => 3, // D
                'explanation' => "Windows OS is a desktop OS.",
            ],
            [
                'part' => 'Mobile & Android',
                'text' => "Which is not android application framework?",
                'options' => ['SGL, SQLite, surface manager', 'USB Driver, camera Driver, display Driver', 'Package Driver, content provider', 'Email, Calendar, media player'],
                'answer' => 1, // B
                'explanation' => "Those are Linux kernel drivers.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is not true about the bootstrap?",
                'options' => ['Small program on BIOS chip', 'Must be loaded into RAM for OS to run', 'Tests hardware and locates OS', 'Small program that launches when computer first turned on', 'All', 'None'],
                'answer' => 5, // F
                'explanation' => "None (all are true).",
            ],
            [
                'part' => 'General',
                'text' => "Which can be taken as source of Electromagnetic Interference?",
                'options' => ['Human body', 'climate', 'Natural event', 'all'],
                'answer' => 3, // D
                'explanation' => "All are EMI sources.",
            ],
            [
                'part' => 'General',
                'text' => "Power Protection Devices that constantly supplies power during blackouts & brownouts and gives time to safely shutdown.",
                'options' => ['UPS', 'surge suppressor', 'Standby Power Supply', 'ALL'],
                'answer' => 0, // A
                'explanation' => "UPS provides continuous power.",
            ],
            [
                'part' => 'General',
                'text' => "Which one of the following is odd from other?",
                'options' => ['Review security updates', 'Update virus definitions', 'Scan for viruses', 'Remove unwanted programs', 'Repair or replace components'],
                'answer' => 4, // E
                'explanation' => "E is hardware maintenance.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is correct about troubleshooting process?",
                'options' => ['Theory → Identify → Test → Plan → Verify → Document', 'Theory → Identify → Test → Verify → Plan → Document', 'Identify → Theory → Test → Plan → Verify → Document', 'Identify → Plan → Theory → Test → Verify → Document'],
                'answer' => 2, // C
                'explanation' => "Identify → Theory → Test → Plan → Verify → Document.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is not cause the CPU to go fail?",
                'options' => ['High voltage spike', 'Age', 'Voltage regulator', 'Overclocking'],
                'answer' => 2, // C
                'explanation' => "Voltage regulator is a component, not a cause.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is functions of Primary Memory?",
                'options' => ['Holds OS instructions during booting', 'Temporarily holds input', 'Stores results temporarily', 'All'],
                'answer' => 3, // D
                'explanation' => "All are primary memory functions.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is the required consideration when upgrading RAM module?",
                'options' => ['How much RAM currently?', 'How much RAM can system use?', 'Type and speed?', 'All'],
                'answer' => 3, // D
                'explanation' => "All must be considered.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "All of the following are importance of Multiple Partitions of disk except",
                'options' => ['Install more than one OS', 'Efficient use of disk space', 'Physically separate disk', 'Make files secure'],
                'answer' => 2, // C
                'explanation' => "Partitions are logical, not physical.",
            ],
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => "Which is not functions of file system?",
                'options' => ['Fetch instruction for execution', 'Tracking allocated and free space', 'Maintaining directories and file names', 'Tracking where each file is physically stored'],
                'answer' => 0, // A
                'explanation' => "Fetching instructions = CPU function.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which keys are used to establish a relationship between two tables? (Choose two.)",
                'options' => ['candidate', 'foreign', 'super key', 'local', 'primary'],
                'answer' => 1, // B
                'explanation' => "Foreign and primary keys.",
            ],
            [
                'part' => 'General',
                'text' => "Which is characteristics of file based data management system?",
                'options' => ['Decentralized', 'Each program manages own data', 'Redundancy', 'Doesn\'t use programming language', 'All except D'],
                'answer' => 4, // E
                'explanation' => "All except D.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which is DBMS facility which helps the DBA to control database access and usage?",
                'options' => ['DML', 'DDL', 'DCL', 'Data dictionary'],
                'answer' => 2, // C
                'explanation' => "DCL = GRANT/REVOKE.",
            ],
            [
                'part' => 'General',
                'text' => "Which is correctly matched?",
                'options' => ['Conceptual design → description of data', 'Logical design → with selected data model', 'Physical design → internal storage', 'None'],
                'answer' => 0, // A
                'explanation' => "All three statements A, B and C are correctly matched.",
            ],
            [
                'part' => 'General',
                'text' => "Which correctly describes the meaning of terminology associated?",
                'options' => ['Network model - one-to-many', 'Hierarchical model - one-to-many', 'Relational model - tables', 'B and C are correct'],
                'answer' => 3, // D
                'explanation' => "B and C.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which is not advantage of normalization in logical design of database?",
                'options' => ['Increasing access speed', 'Avoiding duplicate data', 'Minimize anomalies', 'All are correct'],
                'answer' => 0, // A
                'explanation' => "May decrease access speed.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which attribute type can get its value by calculating from other attributes?",
                'options' => ['Composite', 'Derived', 'Simple', 'Multi-valued'],
                'answer' => 1, // B
                'explanation' => "Derived = calculated.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "If A and B are attributes in table R, the expression A→B shows",
                'options' => ['If we know A then we know B', 'If we know B then we know A', 'A is functionally dependent on B', 'B is functionally dependent on A', 'A and D are correct'],
                'answer' => 4, // E
                'explanation' => "A and D.",
            ],
            [
                'part' => 'General',
                'text' => "Which does not cause conflict?",
                'options' => ['read(Q),read(Q)', 'read(Q),write(Q)', 'write(Q),read(Q)', 'write(Q),write(Q)'],
                'answer' => 0, // A
                'explanation' => "Two reads don't conflict.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which is purpose of concurrency control in database transaction?",
                'options' => ['Leave database inconsistent', 'Resolve read-write and write-write conflicts', 'Enforce Isolation', 'B and C'],
                'answer' => 3, // D
                'explanation' => "B and C.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "When does we say the database transaction is well-formed?",
                'options' => ['Not lock already locked items and not unlock free items', 'Lock data item before read/write', 'Lock already locked item', 'A and B'],
                'answer' => 3, // D
                'explanation' => "A and B.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which statement is CORRECT about lock manager approach to handle conflict based on timestamp?",
                'options' => ['In wait-die, older waits on younger', 'In wound-wait, younger waits on older', 'Lower timestamp = higher priority', 'All'],
                'answer' => 2, // C
                'explanation' => "Lower timestamp = older = higher priority.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Assume A1 created two base relations EMPLOYEE and DEPARTMENT. Which is possible?",
                'options' => ['A1 will be owner', 'A1 can grant privilege', 'A1 can revoke privilege', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which SQL statement used to GRANT UPDATE ON EMPLOYEE (SALARY) TO A4;",
                'options' => ['Grantee is A4', 'Grantor is A4', 'Granted privilege Update', 'A and C'],
                'answer' => 3, // D
                'explanation' => "A and C.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "If there is user for a DBMS, one of the following can be true",
                'options' => ['Authentication checked next to Authorization', 'Authorization checked next to Authentication', 'Both checked at same time', 'Authorization related to user level'],
                'answer' => 1, // B
                'explanation' => "Auth first, then authorization.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which determine the measure of query cost?",
                'options' => ['Average block seek cost', 'Average block read cost', 'Average block write cost', 'All'],
                'answer' => 3, // D
                'explanation' => "All are cost factors.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is not uses of redirect request of servlet?",
                'options' => ['Redirects to indicated URL', 'Immediately terminate current program', 'Use relative path', 'None'],
                'answer' => 1, // B
                'explanation' => "Redirect does not terminate the program.",
            ],
            [
                'part' => 'General',
                'text' => "Which code retrieves the value of a request parameter?",
                'options' => ['Header.getParameter(name);', 'response.getParameter(name);', 'request.getParameter(name);', 'None'],
                'answer' => 2, // C
                'explanation' => "request.getParameter(name).",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "When does doGet() method of servlet gets called?",
                'options' => ['A GET request results from normal request for URL', 'service() checks HTTP request type as GET and calls doGet()', 'A and B', 'None'],
                'answer' => 2, // C
                'explanation' => "A and B.",
            ],
            [
                'part' => 'Web Technologies',
                'text' => "Which is true about destroy() method of java servlet life cycle?",
                'options' => ['Called when service is initiated', 'Called whenever request is received', 'Called when server shut down', 'B and C'],
                'answer' => 2, // C
                'explanation' => "destroy() on server shutdown.",
            ],
            [
                'part' => 'General',
                'text' => "Which correctly ordered?",
                'options' => ['Java application→JDBC→Driver→Database', 'JDBC→Driver→Database→Java application', 'Database→Java application→Driver→JDBC', 'None'],
                'answer' => 0, // A
                'explanation' => "App → JDBC → Driver → DB.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "Which is parameter of socket object on the client side?",
                'options' => ['Port number', 'IP address', 'Socket and Server', 'A and B'],
                'answer' => 3, // D
                'explanation' => "IP + port.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which can cause the thread to be blocked?",
                'options' => ['join method invoked', 'sleep method invoked', 'wait method invoked', 'All'],
                'answer' => 3, // D
                'explanation' => "All block the thread.",
            ],
            [
                'part' => 'Programming Concepts',
                'text' => "When two or more threads are accessing a common resource in a way that causes a conflict. This problem, known as a ______ and managed by consecutively ______",
                'options' => ['Race condition, using synchronized keyword', 'Sleep, wait keyword', 'Join, lock keyword', 'None'],
                'answer' => 0, // A
                'explanation' => "Race condition, synchronized.",
            ],
            [
                'part' => 'Information Security',
                'text' => "Which type of hacker represents the highest risk to your network?",
                'options' => ['Black-hat', 'Grey-hat', 'Script kiddies', 'Disgruntled employees'],
                'answer' => 3, // D
                'explanation' => "Insider threat = highest risk.",
            ],
            [
                'part' => 'Information Security',
                'text' => "A digital signature is a mathematical technique which validates",
                'options' => ['Authenticity', 'Integrity', 'Non-repudiation', 'All'],
                'answer' => 3, // D
                'explanation' => "All three.",
            ],
            [
                'part' => 'General',
                'text' => "Which term refers that change must be done by authorized entity through authorized way.",
                'options' => ['Confidentiality', 'Integrity', 'Authentication', 'Nonrepudiation'],
                'answer' => 1, // B
                'explanation' => "Integrity ensures authorized changes.",
            ],
            [
                'part' => 'General',
                'text' => "What we call the existence of weakness in a system or network?",
                'options' => ['Attack', 'Exploit', 'Vulnerability', 'Threat'],
                'answer' => 2, // C
                'explanation' => "Vulnerability = weakness.",
            ],
            [
                'part' => 'General',
                'text' => "Which can minimize the chance of data disclosure?",
                'options' => ['Steganography', 'Chorography', 'Cryptography', 'Authentication'],
                'answer' => 2, // C
                'explanation' => "Cryptography encrypts data.",
            ],
            [
                'part' => 'General',
                'text' => "The purposes of a protocol are how it is communicated, defines what is communicated, and when it is communicated. The protocol elements that work respectively are",
                'options' => ['Syntax, semantics, timing', 'semantics, timing, syntax', 'syntax, timing and semantics', 'semantics, syntax and timing'],
                'answer' => 0, // A
                'explanation' => "Syntax, semantics, timing.",
            ],
            [
                'part' => 'General',
                'text' => "Which network transmission media bits are transmitted as a pulse of light?",
                'options' => ['Twisted pair', 'Coaxial', 'Fibre optic', 'Radio wave'],
                'answer' => 2, // C
                'explanation' => "Fiber optic uses light pulses.",
            ],
            [
                'part' => 'General',
                'text' => "Which transmission mode can transmit data in both direction but transmits in only one direction at a time?",
                'options' => ['Semi-duplex', 'Simplex', 'Fully duplex', 'Half Duplex'],
                'answer' => 3, // D
                'explanation' => "Half Duplex.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Which layer in the TCP/IP stack is equivalent to the transport layer of the OSI model?",
                'options' => ['Network access', 'Internet', 'Host-to-Host', 'Application'],
                'answer' => 2, // C
                'explanation' => "Host-to-Host = Transport.",
            ],
            [
                'part' => 'General',
                'text' => "Assume you want to implement mechanism that automate the IP configuration. Which protocol will you use?",
                'options' => ['HTTP', 'ARP', 'FTP', 'DHCP'],
                'answer' => 3, // D
                'explanation' => "DHCP automates IP config.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "Which OSI layer helps to uniquely hosts beyond the subnets and define the path?",
                'options' => ['Transport', 'Data link', 'Network', 'Physical'],
                'answer' => 2, // C
                'explanation' => "Network layer routes between networks.",
            ],
            [
                'part' => 'General',
                'text' => "Which protocol is not application layer protocol?",
                'options' => ['DNS', 'HTTP', 'UDP', 'Telnet'],
                'answer' => 2, // C
                'explanation' => "UDP = transport layer.",
            ],
            [
                'part' => 'Networking & Cisco',
                'text' => "In OSI model, which layer transforms information from machine format into that understandable by user?",
                'options' => ['Application layer', 'session layer', 'presentation layer', 'physical layer'],
                'answer' => 2, // C
                'explanation' => "Presentation layer translates formats.",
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
            $labels = ['a', 'b', 'c', 'd', 'e', 'f'];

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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for 2016 Model Examination for IT 4th Year Students (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

