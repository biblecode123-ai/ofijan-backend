<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITModelExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding 2015 Model Examination for IT 4th Year Students...');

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
            ['exam_title' => '2015 Model Examination for IT 4th Year Students'],
            [
                'description' => '2015 Model Exit Examination for Information Technology (IT) 4th Year Students with complete answers and detailed explanations.',
                'academic_year' => '2015 E.C.',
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

        // 5. 92 Questions Data Definition
        $questions = [
            // Question 1
            [
                'part' => 'Software Engineering & SDLC',
                'text' => 'Which one of the following is not true about SDLC?',
                'options' => [
                    'It is a conceptual model that describes the stages involves in system development.',
                    'It enables to create high quality software as quickly, safely and cost',
                    'It involves mostly 5-7 phases of stages.',
                    'None'
                ],
                'answer' => 3, // D
                'explanation' => 'All statements A, B, and C are true about SDLC. It is a conceptual model, enables quality software development, and typically involves 5-7 phases.',
            ],
            // Question 2
            [
                'part' => 'Software Engineering & SDLC',
                'text' => 'In which one of the following phase of SDLC, you meet customers or prospective customers, analyzing market requirements and features that are in demand. You also find out if there is a real need in the market for the software product you are trying to develop.',
                'options' => ['Planning', 'Requirement Gathering', 'Analysis and design', 'Implementation'],
                'answer' => 0, // A
                'explanation' => 'Planning phase involves meeting customers, analyzing market requirements, and determining if there\'s a real need for the software product.',
            ],
            // Question 3
            [
                'part' => 'Software Engineering & System Analysis',
                'text' => 'Which one of the following is not true about UML?',
                'options' => [
                    'Is a graphical language for visualizing, specifying, constructing, and documenting the artifacts of a software-intensive system?',
                    'It offers a standard way to write a system\'s blueprints.',
                    'UML is a programming language used to model technical and graphical specification.',
                    'None'
                ],
                'answer' => 2, // C
                'explanation' => 'UML is NOT a programming language. It is a modeling language used for visualization and specification, not for writing executable programs.',
            ],
            // Question 4
            [
                'part' => 'Software Engineering & System Analysis',
                'text' => 'Which one of the following diagram is used to analyze the system\'s high-level requirements using actors and relationships?',
                'options' => ['Activity diagram', 'Sequence diagram', 'Use case diagram', 'Class diagram'],
                'answer' => 2, // C
                'explanation' => 'Use case diagrams use actors and relationships to analyze high-level system requirements.',
            ],
            // Question 5
            [
                'part' => 'Software Engineering & System Analysis',
                'text' => 'Which one of the following UML diagrams is not behavioral diagram?',
                'options' => ['Activity diagram', 'Sequence diagram', 'Use case diagram', 'Class diagram'],
                'answer' => 3, // D
                'explanation' => 'Class diagrams are structural diagrams, not behavioral. Activity, sequence, and use case diagrams are behavioral.',
            ],
            // Question 6
            [
                'part' => 'Software Engineering & SDLC',
                'text' => 'Which SDLC modeling technique arranges all the phases sequentially so that each new phases depend upon the outcome the previous phase and the system is ready only after the last phase is over?',
                'options' => ['Agile', 'Waterfall', 'Spiral', 'Iterative'],
                'answer' => 1, // B
                'explanation' => 'Waterfall model follows sequential phases where each phase depends on the previous one.',
            ],
            // Question 7
            [
                'part' => 'Software Engineering & SDLC',
                'text' => 'Which one of the following modeling technique is a way of breaking down the software development of a large application into smaller pieces?',
                'options' => ['Agile', 'Waterfall', 'Spiral', 'Iterative'],
                'answer' => 3, // D
                'explanation' => 'Iterative model breaks down development into smaller, repeated cycles (iterations).',
            ],
            // Question 8
            [
                'part' => 'Software Engineering & System Analysis',
                'text' => 'Which one of the following is correctly matched according to the sections of a class in a class diagram?',
                'options' => [
                    'Upper section - class name',
                    'Middle section - methods name',
                    'Lower section - attributes name',
                    'ALL'
                ],
                'answer' => 0, // A
                'explanation' => 'In a class diagram: upper section = class name, middle section = attributes, lower section = methods. Only A is correctly matched.',
            ],
            // Question 9
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Which one of the following protocol is used for communicating over a network and designed explicitly as addressing protocol which divides any message into series of packets?',
                'options' => ['HTTP', 'TCP/IP', 'FTP', 'DHCP'],
                'answer' => 1, // B
                'explanation' => 'TCP/IP is the fundamental protocol suite for network communication that divides messages into packets.',
            ],
            // Question 10
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following is true about Static websites?',
                'options' => [
                    'Its web pages are coded in HTML, CSS and JavaScript.',
                    'Prebuilt content is same every time the page is loaded.',
                    'The content is only changed when someone publishes and updates the file.',
                    'all'
                ],
                'answer' => 3, // D
                'explanation' => 'All statements are true about static websites — they use HTML/CSS/JS, content is fixed, and only changes when manually updated.',
            ],
            // Question 11
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following is not true about HTML?',
                'options' => [
                    'Stands for Hypertext Markup Language.',
                    'It\'s a programming language.',
                    'HTML describes the structure of a web page semantically',
                    'HTML file must have an htm or html file extension.'
                ],
                'answer' => 1, // B
                'explanation' => 'HTML is NOT a programming language; it is a markup language.',
            ],
            // Question 12
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following is the correct sequence of tags in the structure of html document?',
                'options' => [
                    'body, head, html, title',
                    'title, head, body, html',
                    'html, head, title, body',
                    'head, body, html, title'
                ],
                'answer' => 2, // C
                'explanation' => 'Correct structure: <html> → <head> → <title> → <body>.',
            ],
            // Question 13
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which of the following is the correct way to create a hyperlink in html?',
                'options' => [
                    '<a href="second.html">SECOND</a>',
                    '<link href="second.html">SECOND</link>',
                    '<a>second.html</a>',
                    '<hyperlink href="second.html">SECOND</hyperlink>'
                ],
                'answer' => 0, // A
                'explanation' => '<a href="second.html">SECOND</a> is the correct syntax for creating a hyperlink.',
            ],
            // Question 14
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one the following is the correct about CSS syntax?',
                'options' => [
                    'Selector {property = "value"}',
                    'Selector {property: value;}',
                    'Selector "property = value"',
                    'Selector {property: value}'
                ],
                'answer' => 1, // B
                'explanation' => 'Correct CSS syntax: selector { property: value; } with colon and semicolon.',
            ],
            // Question 15
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which of the following is the correct way to use external CSS in the html head section?',
                'options' => [
                    '<link rel="stylesheet" type="text/css" src="mycss.css">',
                    '<external rel="stylesheet" type="text/css" src="mycss.css">',
                    '<link rel="stylesheet" type="text/css" href="mycss.css">',
                    '<style rel="stylesheet" type="text/css" href="mycss.css">'
                ],
                'answer' => 2, // C
                'explanation' => 'External CSS uses <link rel="stylesheet" type="text/css" href="mycss.css">. The href attribute (not src) is used.',
            ],
            // Question 16
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which of the following is the correct way to use external JavaScript code in the html head section?',
                'options' => [
                    '<script type="text/javascript" src="filename.js"></script>',
                    '<javaScript type="text/javascript" href="filename.js">',
                    '<link src="filename.js type="text/javascript">javaScript</link>',
                    '<script type;text/javascript; src:filename.js></script>'
                ],
                'answer' => 0, // A
                'explanation' => '<script type="text/javascript" src="filename.js"></script> is correct.',
            ],
            // Question 17
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which following program is run on a web server to generate dynamic web pages by creating a unique experience for each user?',
                'options' => ['Client-side scripts', 'Server-side scripts', 'Front-end scripts', 'Cascading scripts'],
                'answer' => 1, // B
                'explanation' => 'Server-side scripts run on the web server to generate dynamic content.',
            ],
            // Question 18
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following is not the functionalities of server-side scripts.',
                'options' => [
                    'Manage data in a database',
                    'Send and receive cookies',
                    'Encrypt and validate data',
                    'Build Application Programming Interfaces (APIs)'
                ],
                'answer' => 2, // C
                'explanation' => 'While server-side scripts can validate data, network-level transport encryption is handled by TLS/SSL rather than typical script application logic.',
            ],
            // Question 19
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following is not true about PHP?',
                'options' => [
                    'PHP documents end with the extension .php.',
                    'A PHP document will output only HTML.',
                    'PHP can connect to databases.',
                    'PHP is a server-side scripting language.'
                ],
                'answer' => 1, // B
                'explanation' => 'PHP can output HTML, XML, JSON, images, and many other formats — not only HTML.',
            ],
            // Question 20
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which of the following is the correct way of defining a variable in PHP?',
                'options' => [
                    '$ var variable_name = value;',
                    '$ variable_name = value',
                    '$ variable_name: value;',
                    '$variable_name = value;'
                ],
                'answer' => 3, // D
                'explanation' => 'Correct PHP variable definition: `$variable_name = value;` (starts with $, followed by name and semicolon).',
            ],
            // Question 21
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following is true about POST method?',
                'options' => [
                    'POST requests are cached',
                    'POST requests remain in the browser history',
                    'POST requests can be bookmarked',
                    'POST requests have restrictions on data length'
                ],
                'answer' => 3, // D
                'explanation' => 'POST requests have restrictions on data length (server configuration dependent). They are not cached, don\'t remain in browser history, and can\'t be bookmarked.',
            ],
            // Question 22
            [
                'part' => 'Web Development & Technologies',
                'text' => 'Which one of the following function is used to connect with MySQL database in legacy PHP.',
                'options' => ['mysql_connect()', 'mysql_close()', 'mysql_error()', 'mysql_db()'],
                'answer' => 0, // A
                'explanation' => '`mysql_connect()` establishes a connection to a MySQL database in PHP.',
            ],
            // Question 23
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is featuring of OOPS described the reusability of code?',
                'options' => ['Abstraction', 'Encapsulation', 'Polymorphism', 'Inheritance'],
                'answer' => 3, // D
                'explanation' => 'Inheritance allows code reusability by enabling subclasses to inherit members from superclasses.',
            ],
            // Question 24
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which of the following is not true about OOP concept?',
                'options' => ['Encapsulation', 'Polymorphism', 'Exception', 'Abstraction'],
                'answer' => 2, // C
                'explanation' => 'Exception handling is not one of the fundamental four pillars of OOP (Encapsulation, Abstraction, Inheritance, Polymorphism).',
            ],
            // Question 25
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which of the following definition best describes the concept of polymorphism?',
                'options' => [
                    'It is the ability to process the many messages and data in one way',
                    'It is the ability to process the undefined messages or data in at least one way',
                    'It is the ability to process the message or data in more than one form',
                    'It is the ability to process the message or data in only one form'
                ],
                'answer' => 2, // C
                'explanation' => 'Polymorphism is the ability to process messages or data in more than one form.',
            ],
            // Question 26
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is not true about Object-Oriented programming paradigm?',
                'options' => [
                    'Allows the programmer to represent real-world scenarios using objects.',
                    'Objects communicate with each other by passing messages.',
                    'There are access specifiers in OOP.',
                    'It follows Top-Down Approach strictly'
                ],
                'answer' => 3, // D
                'explanation' => 'OOP follows a Bottom-Up approach, whereas Procedural programming follows a Top-Down approach.',
            ],
            // Question 27
            [
                'part' => 'Programming Fundamentals',
                'text' => 'Which of the following declaration of for loop statements is not valid syntax in Java/C++?',
                'options' => [
                    'for(int i=0; i<10; i++)',
                    'for(int i=0; i<10; ++i)',
                    'for(int i=0; i<10; i+=1)',
                    'for(int i=0, i<10, i++)'
                ],
                'answer' => 3, // D
                'explanation' => 'Loop header clauses must be separated by semicolons (`;`), not commas (`,`).',
            ],
            // Question 28
            [
                'part' => 'Programming Fundamentals',
                'text' => 'What will be the output of the following Java program snippet: int values[] = {1,2,3,4,5,6,7,8,9,10}; for(int i=0; i< Y; ++i) System.out.println(values[i]);',
                'options' => ['1', '12345678910', '10', 'Compilation Error'],
                'answer' => 3, // D
                'explanation' => 'The variable `Y` is undefined, causing a compilation error.',
            ],
            // Question 29
            [
                'part' => 'Programming Fundamentals',
                'text' => 'Which one of the following is bytecode in java?',
                'options' => [
                    'Code generated by java compiler',
                    'Block of codes written in java class',
                    'Extension of java code',
                    'Name of a library that contain bytes'
                ],
                'answer' => 0, // A
                'explanation' => 'Java compiler generates bytecode (.class files) from source code, which is executed by the JVM.',
            ],
            // Question 30
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is a template for creating different objects?',
                'options' => ['Array', 'Class', 'Method', 'Interface'],
                'answer' => 1, // B
                'explanation' => 'A class is a blueprint/template for creating objects.',
            ],
            // Question 31
            [
                'part' => 'Software Engineering & SDLC',
                'text' => 'Which one of the following is true about Rapid Application Development (RAD)?',
                'options' => [
                    'Uses minimal planning in favor of rapid prototyping',
                    'Is a methodology that focuses on developing applications rapidly through frequent iterations and continuous feedback',
                    'Provides Prototyping and early, reiterative user testing of designs',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'All statements are true about RAD methodology.',
            ],
            // Question 32
            [
                'part' => 'Enterprise Application Development',
                'text' => 'Which one of the following is not true about .NET?',
                'options' => [
                    'Is a software framework which is designed and developed by Microsoft.',
                    'It\'s a programming language',
                    '.NET Framework supports more than 60 programming languages',
                    'Consists of developer tools, programming languages, and libraries to build desktop and web applications.'
                ],
                'answer' => 1, // B
                'explanation' => '.NET is a software framework and platform, not a single programming language.',
            ],
            // Question 33
            [
                'part' => 'Enterprise Application Development',
                'text' => 'Which one of the following is the runtime environment that manages and executes the code written in any .NET programming language.',
                'options' => ['Common language runtime', 'Framework Class Library', 'Base class library', 'ADO'],
                'answer' => 0, // A
                'explanation' => 'CLR (Common Language Runtime) manages and executes .NET code.',
            ],
            // Question 34
            [
                'part' => 'Enterprise Application Development',
                'text' => 'The CLR compiles the source code of applications developed using .NET compliant languages into',
                'options' => ['Source code', 'MSIL', 'Bytecode', 'Machine code'],
                'answer' => 1, // B
                'explanation' => 'CLR compiles source code into MSIL (Microsoft Intermediate Language).',
            ],
            // Question 35
            [
                'part' => 'Enterprise Application Development',
                'text' => 'Every code written in C# have the extension of',
                'options' => ['.cpp', '.cc', '.cs', '.c#'],
                'answer' => 2, // C
                'explanation' => 'C# source files use the `.cs` extension.',
            ],
            // Question 36
            [
                'part' => 'Event-Driven Programming',
                'text' => 'Which one the following is not element of GUI in event-driven programming?',
                'options' => ['Button', 'Dialog boxes', 'Event', 'Menu'],
                'answer' => 2, // C
                'explanation' => 'Event is an action/signal in programming, not a physical visual GUI widget element like buttons, dialogs, and menus.',
            ],
            // Question 37
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'What is the outcome of the following router configuration: R1(config)#line vty 0 4, R1(config)#password checkit, R1(config)#login?',
                'options' => [
                    'Creating local user account for logging into a router or switch',
                    'Requires checkit to be entered before configuration can be saved',
                    'Set the password to be used for connecting to this router via telnet',
                    'Assure that the password is entered before entering user EXEC mode'
                ],
                'answer' => 2, // C
                'explanation' => 'Configuring password on line vty 0 4 sets the password required for Telnet/remote terminal access.',
            ],
            // Question 38
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'Where the start-up configuration is stored when configuring a Cisco switch or router?',
                'options' => ['Startup config.txt', 'DRAM', 'NVRAM', 'ROM'],
                'answer' => 2, // C
                'explanation' => 'The startup configuration is saved in non-volatile RAM (NVRAM).',
            ],
            // Question 39
            [
                'part' => 'Computer Networks & Routing',
                'text' => 'The default administrative distance of RIP is equal to',
                'options' => ['15', '128', '120', '30'],
                'answer' => 2, // C
                'explanation' => 'RIP has a default administrative distance of 120. (Internal EIGRP is 90, OSPF is 110).',
            ],
            // Question 40
            [
                'part' => 'Computer Networks & Routing',
                'text' => 'Which one of the following command used to display RIP routing updates in real time?',
                'options' => ['debug ip rip', 'show ip rip', 'en ip rip', 'exit ip rip'],
                'answer' => 0, // A
                'explanation' => '`debug ip rip` displays RIP routing update packets in real-time.',
            ],
            // Question 41
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'A router with a valid operating system contains a configuration file stored in NVRAM. The configuration file has an enable secret password but no console password. When the router boots up, which mode will display?',
                'options' => ['global configuration mode', 'setup mode', 'privileged EXEC mode', 'user EXEC mode'],
                'answer' => 3, // D
                'explanation' => 'Without a console password, the router directly presents the User EXEC mode prompt (Router>).',
            ],
            // Question 42
            [
                'part' => 'Computer Networks & Cisco IOS',
                'text' => 'Which command is used to encrypt all plain-text passwords in a router configuration file?',
                'options' => [
                    'Router_A (config)# enable secret <password>',
                    'Router_A (config)# service password-encryption',
                    'Router_A (config)# enable password <password>',
                    'Router_A (config)# encrypt password'
                ],
                'answer' => 1, // B
                'explanation' => '`service password-encryption` encrypts all cleartext passwords in the running configuration.',
            ],
            // Question 43
            [
                'part' => 'Computer Networks & Routing',
                'text' => 'Why is it difficult for routing loops to occur in the network in link-state routing protocols?',
                'options' => [
                    'Routers use hold down timers to prevent routing loops.',
                    'Each router builds complete and synchronized views of the network topology',
                    'Each router builds a simple view of the network based on hop count.',
                    'Routers flood the network with LSAs to discover routing loops'
                ],
                'answer' => 1, // B
                'explanation' => 'Link-state protocols construct a synchronized topological map (SPF tree) of the entire area, preventing routing loops.',
            ],
            // Question 44
            [
                'part' => 'Computer Networks & Switching',
                'text' => 'Which one of the following statement is true about VLAN configuration?',
                'options' => [
                    'The switch must be in the VTP server or Transparent mode before you can configure a VLAN',
                    'The switch must be in the config-vlan mode before you configure an extended Vlan',
                    'Dynamic inter-VLAN routing is supported on the VLAN2 through VLAN 4064',
                    'A switch in VTP transparent mode save the VLAN database to the running configuration only.'
                ],
                'answer' => 0, // A
                'explanation' => 'The switch must be in VTP Server or Transparent mode to create or modify standard VLANs.',
            ],
            // Question 45
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which one of the following is a relational database technology that\'s used most often when the developer requires an embedded database in a small android application system?',
                'options' => ['SQLAppLite', 'MySqlite', 'SQLite', 'ODBLite'],
                'answer' => 2, // C
                'explanation' => 'SQLite is the native embedded SQL database engine integrated into Android.',
            ],
            // Question 46
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which one of the following is an expression in an android app\'s manifest file that specifies the type of intents that the component would like to receive?',
                'options' => ['bindService', 'Intent filter', 'Intent Service', 'StartActivity'],
                'answer' => 1, // B
                'explanation' => 'An `<intent-filter>` in `AndroidManifest.xml` declares the capabilities and types of intents a component can handle.',
            ],
            // Question 47
            [
                'part' => 'Mobile Application Development',
                'text' => 'SQLiteOpenHelper class provides functionality to create and manage databases. Its constructor accepts all the following arguments EXCEPT:',
                'options' => ['Version', 'Context', 'Factory', 'Name', 'Service'],
                'answer' => 4, // E
                'explanation' => 'SQLiteOpenHelper(Context context, String name, CursorFactory factory, int version) takes Context, Name, Factory, and Version — but not Service.',
            ],
            // Question 48
            [
                'part' => 'Mobile Application Development',
                'text' => 'If the service is designed with a client-server interface, you can bind to the service from another component by passing an Intent to',
                'options' => ['startService()', 'bindService()', 'startActivity()', 'onActivityResult()'],
                'answer' => 1, // B
                'explanation' => '`bindService()` creates a long-standing connection to an Android Service.',
            ],
            // Question 49
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which one of the following is asynchronous messages which allow application components to request functionality from other Android components and allows you to interact with components from the same applications as well as with components contributed by other applications.',
                'options' => ['Service', 'Activity', 'Intent', 'SQLite Database'],
                'answer' => 2, // C
                'explanation' => 'Intents are messaging objects used to request actions from other app components.',
            ],
            // Question 50
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which one of the following is a core android library that provides applications with access to standard operating system services including messages, system services and inter-process communication?',
                'options' => ['android.content', 'android.os', 'android.app', 'database'],
                'answer' => 1, // B
                'explanation' => '`android.os` provides basic OS services, message passing, and IPC primitives (Handler, Looper, Message, Parcelable).',
            ],
            // Question 51
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which one of the following is the component of the android application help to play music in the background while the user is in a different application?',
                'options' => ['Activities', 'Content Providers', 'Fragments', 'Services'],
                'answer' => 3, // D
                'explanation' => 'A Service can perform long-running background operations such as audio playback without a user interface.',
            ],
            // Question 52
            [
                'part' => 'Operating Systems & Mobile OS',
                'text' => 'Which one of the following software is not categorized into mobile operating system?',
                'options' => ['Android OS', 'Apple iOS', 'Symbian OS', 'Desktop Windows 11'],
                'answer' => 3, // D
                'explanation' => 'Desktop Windows 11 is a personal computer OS, not a dedicated mobile phone operating system.',
            ],
            // Question 53
            [
                'part' => 'Mobile Application Development',
                'text' => 'Which one of the following is not part of the Android application framework layer?',
                'options' => [
                    'Surface Manager and WebKit native C/C++ libraries',
                    'USB Driver, camera Driver, display Driver, wifi Driver',
                    'Activity Manager, Content Providers, Window Manager',
                    'Email, Calendar, media player, camera applications'
                ],
                'answer' => 1, // B
                'explanation' => 'Hardware drivers reside in the Linux Kernel layer, beneath the native libraries, Android runtime, and application framework.',
            ],
            // Question 54
            [
                'part' => 'Computer Hardware & Architecture',
                'text' => 'Which one of the following is not true about the bootstrap loader?',
                'options' => [
                    'It is a small program located in the ROM/BIOS/UEFI firmware.',
                    'Program that loads the initial operating system kernel into RAM.',
                    'Used to perform power-on self-test (POST) and locate the bootloader.',
                    'None of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'All stated options correctly describe the bootstrap initialization process.',
            ],
            // Question 55
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which one of the following can be taken as source of Electromagnetic Interference (EMI)?',
                'options' => ['Human electrostatic discharge', 'Climate and electrical storms', 'Motors and power lines', 'All of the above'],
                'answer' => 3, // D
                'explanation' => 'All listed elements can produce electromagnetic radiation and interference in electronics.',
            ],
            // Question 56
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Power Protection Devices that constantly supplies power to the computer during blackouts & brownouts and gives the user enough time to safely shutdown the computer.',
                'options' => ['Uninterruptible Power Supply (UPS)', 'Surge suppressor', 'Standby Power Supply', 'Power Strip'],
                'answer' => 0, // A
                'explanation' => 'A UPS provides battery backup during complete power failure or voltage drops.',
            ],
            // Question 57
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which one of the following is odd from the others?',
                'options' => [
                    'Review security, software, and driver updates.',
                    'Update virus definition files.',
                    'Scan for viruses and spyware.',
                    'Repair or replace worn mechanical cooling fans and connectors'
                ],
                'answer' => 3, // D
                'explanation' => 'Repairing/replacing physical hardware components is hardware maintenance, whereas the others are software/antivirus maintenance routines.',
            ],
            // Question 58
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which one of the following correctly orders the CompTIA troubleshooting process steps?',
                'options' => [
                    'Establish theory → Identify problem → Test theory → Plan of action → Verify → Document',
                    'Identify problem → Plan of action → Test theory → Verify → Document',
                    'Identify the problem → Establish a theory of probable cause → Test the theory to determine cause → Establish a plan of action and implement solution → Verify full system functionality → Document findings',
                    'Test theory → Identify problem → Establish plan → Verify → Document'
                ],
                'answer' => 2, // C
                'explanation' => 'The standard CompTIA troubleshooting flow: Identify Problem → Establish Theory → Test Theory → Plan & Implement Solution → Verify Functionality → Document Findings.',
            ],
            // Question 59
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which one of the following is not an external stress factor that causes CPU chip failure?',
                'options' => ['High voltage spike', 'Thermal age & extreme overheating', 'Properly functioning voltage regulator', 'Excessive overclocking and overvolting'],
                'answer' => 2, // C
                'explanation' => 'A properly functioning voltage regulator stabilizes power and protects the CPU, rather than causing failure.',
            ],
            // Question 60
            [
                'part' => 'Computer Hardware & Architecture',
                'text' => 'Which one of the following are functions of Primary Memory (RAM)?',
                'options' => [
                    'It holds active OS instructions and kernel programs while running.',
                    'It temporarily holds instructions and data for current execution by CPU.',
                    'It buffers intermediate calculation results before transferring to output or disk.',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'All statements describe fundamental roles of primary system memory.',
            ],
            // Question 61
            [
                'part' => 'Computer Hardware & Maintenance',
                'text' => 'Which one of the following is required consideration when upgrading a RAM module?',
                'options' => [
                    'How much RAM does the system currently have?',
                    'What is the maximum RAM capacity supported by the motherboard and OS?',
                    'Which RAM form factor (DDR4/DDR5, SODIMM), voltage, and speed are compatible?',
                    'All of the above.'
                ],
                'answer' => 3, // D
                'explanation' => 'Capacity, motherboard slot limits, generation compatibility (DDR3/4/5), and speeds must all be verified.',
            ],
            // Question 62
            [
                'part' => 'Operating Systems & Storage',
                'text' => 'All of the following are benefits of multiple disk partitioning EXCEPT:',
                'options' => [
                    'Install more than one OS (multi-boot) on the same drive.',
                    'Make efficient file organization and separate user data from system files.',
                    'Physically separate disk platters so that head crashes cannot occur.',
                    'Make backup and system image restoration easier and safer.'
                ],
                'answer' => 2, // C
                'explanation' => 'Partitions are logical software boundaries on a storage drive; they do not physically split the physical disk or prevent mechanical drive failures.',
            ],
            // Question 63
            [
                'part' => 'Operating Systems & Storage',
                'text' => 'Which one of the following is NOT a function of the OS File System?',
                'options' => [
                    'Fetch CPU instructions and operands from arithmetic registers during decoding.',
                    'Tracking allocated and free disk blocks.',
                    'Maintaining hierarchical directories, access permissions, and filenames.',
                    'Mapping logical files to physical disk cluster addresses.'
                ],
                'answer' => 0, // A
                'explanation' => 'Instruction fetching and register decoding is executed by the CPU hardware (Control Unit), not the OS filesystem layer.',
            ],
            // Question 64
            [
                'part' => 'Database Systems',
                'text' => 'Which combination of keys are used to establish a referential relationship between two relational tables?',
                'options' => [
                    'Candidate key and super key',
                    'Primary key and foreign key',
                    'Candidate key and local key',
                    'Super key and alternate key'
                ],
                'answer' => 1, // B
                'explanation' => 'In relational databases, a Foreign Key in the child table references the Primary Key (or unique key) in the parent table.',
            ],
            // Question 65
            [
                'part' => 'Database Systems',
                'text' => 'Which one of the following is a characteristic of file-based data management systems compared to DBMS?',
                'options' => [
                    'Decentralized data storage across distinct program files',
                    'Data redundancy and inconsistency across applications',
                    'Application programs are tightly coupled with physical file structures',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'File-based systems suffer from data isolation, duplication/redundancy, program-data dependence, and lack of central access control.',
            ],
            // Question 66
            [
                'part' => 'Database Systems',
                'text' => 'Which one of the following is the SQL / DBMS facility used by administrators to control database permissions and user access rights?',
                'options' => ['Data Manipulation Language (DML)', 'Data Definition Language (DDL)', 'Data Control Language (DCL)', 'Data Dictionary'],
                'answer' => 2, // C
                'explanation' => 'DCL (Data Control Language) includes commands like GRANT and REVOKE to control user access privileges.',
            ],
            // Question 67
            [
                'part' => 'Database Systems',
                'text' => 'Which one of the following database design phases is correctly matched with its scope?',
                'options' => [
                    'Conceptual design: High-level entities, relationships, and business rules independent of DBMS',
                    'Logical design: Relational schema mapping, normalization, and data types for a specific data model',
                    'Physical design: File organization, indexing, storage allocation, and performance tuning',
                    'All of the above are correctly matched'
                ],
                'answer' => 3, // D
                'explanation' => 'All three statements accurately define the Conceptual, Logical, and Physical phases of database design.',
            ],
            // Question 68
            [
                'part' => 'Database Systems',
                'text' => 'Which of the following correctly describes database model characteristics?',
                'options' => [
                    'Network model represents relationships strictly as single-parent hierarchical trees',
                    'Hierarchical data model structures records in a 1:N tree hierarchy (parent-child)',
                    'Relational data model stores data in two-dimensional tables (relations) with rows and columns',
                    'Both B and C are correct'
                ],
                'answer' => 3, // D
                'explanation' => 'Hierarchical models use parent-child tree hierarchies (1:N), and Relational models represent data as relations/tables.',
            ],
            // Question 69
            [
                'part' => 'Database Systems',
                'text' => 'Which of the following is NOT an advantage of normalization in relational database design?',
                'options' => [
                    'Maximizing multi-table query join performance speed',
                    'Eliminating redundant data storage',
                    'Minimizing insertion, update, and deletion anomalies',
                    'Improving logical data integrity and consistency'
                ],
                'answer' => 0, // A
                'explanation' => 'Normalization decomposes tables into smaller tables, which often requires more JOIN operations and can reduce read query execution speed.',
            ],
            // Question 70
            [
                'part' => 'Database Systems',
                'text' => 'Which attribute type gets its value dynamically calculated or computed from other stored attributes?',
                'options' => ['Composite attribute', 'Derived attribute', 'Simple attribute', 'Multi-valued attribute'],
                'answer' => 1, // B
                'explanation' => 'A derived attribute is calculated from other attributes (e.g., Age derived from DateOfBirth and CurrentDate).',
            ],
            // Question 71
            [
                'part' => 'Database Systems',
                'text' => 'If A and B are attributes in table R, the functional dependency expression A → B means:',
                'options' => [
                    'Given a value of A, there is exactly one associated value of B (B is functionally dependent on A)',
                    'B uniquely determines the value of A',
                    'A and B cannot have NULL values',
                    'B is the primary key of table R'
                ],
                'answer' => 0, // A
                'explanation' => 'A → B indicates that attribute A functionally determines attribute B (B is functionally dependent on A).',
            ],
            // Question 72
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'Which one of the following concurrent operation pairings does NOT cause a data conflict?',
                'options' => [
                    'read(Q) and read(Q)',
                    'read(Q) and write(Q)',
                    'write(Q) and read(Q)',
                    'write(Q) and write(Q)'
                ],
                'answer' => 0, // A
                'explanation' => 'Concurrent read operations on the same data item do not modify data and therefore produce no conflict.',
            ],
            // Question 73
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'What is the primary purpose of Concurrency Control in DBMS transactions?',
                'options' => [
                    'To leave the database in an uncommitted state',
                    'To resolve read-write and write-write conflicts while maintaining ACID isolation',
                    'To prevent all users from accessing the database at the same time',
                    'To replace the need for database backups'
                ],
                'answer' => 1, // B
                'explanation' => 'Concurrency control ensures that simultaneous transactions execute without conflicting or corrupting data, preserving serializability and isolation.',
            ],
            // Question 74
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'When is a database transaction defined as a "well-formed transaction"?',
                'options' => [
                    'It obtains an appropriate lock before reading or writing an item, and releases locks upon completion.',
                    'It does not lock an already-locked item or unlock a free item.',
                    'It performs operations without any locking.',
                    'Both A and B are true.'
                ],
                'answer' => 3, // D
                'explanation' => 'A well-formed transaction locks required data items before access and obeys standard lock/unlock protocol rules.',
            ],
            // Question 75
            [
                'part' => 'Database Systems & Concurrency',
                'text' => 'Which statement is correct regarding Timestamp-based concurrency control protocols?',
                'options' => [
                    'In wait-die, an older transaction dies when requesting a lock held by a younger transaction',
                    'In wound-wait, a younger transaction immediately wounds an older transaction',
                    'The lower the numeric timestamp value, the older the transaction and the higher its priority',
                    'All transactions are given identical timestamps'
                ],
                'answer' => 2, // C
                'explanation' => 'Timestamps represent transaction start times; smaller timestamps denote older transactions with higher priority.',
            ],
            // Question 76
            [
                'part' => 'Database Systems & Security',
                'text' => 'Assume user A1 creates two database tables EMPLOYEE and DEPARTMENT. Which of the following is true?',
                'options' => [
                    'A1 is the owner of both relations',
                    'A1 can grant SELECT, INSERT, UPDATE privileges on these relations to other users',
                    'A1 can revoke privileges previously granted on these relations',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'The schema creator possesses full ownership rights, including the ability to grant and revoke privileges.',
            ],
            // Question 77
            [
                'part' => 'Database Systems & Security',
                'text' => 'In the SQL statement: GRANT UPDATE ON EMPLOYEE(SALARY) TO A4; which entity receives the privilege and what privilege is given?',
                'options' => [
                    'A4 is the grantor; SELECT privilege is given',
                    'A4 is the grantee; UPDATE privilege on SALARY column is granted',
                    'EMPLOYEE is the user; A4 is the table',
                    'A4 is granted full DBA administrator rights'
                ],
                'answer' => 1, // B
                'explanation' => 'In SQL GRANT syntax, the recipient after `TO` is the grantee (A4) and `UPDATE` is the specified privilege.',
            ],
            // Question 78
            [
                'part' => 'Information Security & DBMS',
                'text' => 'In user access management for an information system, which security check must precede the other?',
                'options' => [
                    'Authentication is verified first, followed by Authorization.',
                    'Authorization is verified before Authentication.',
                    'Both Authentication and Authorization are verified simultaneously without order.',
                    'Authorization eliminates the need for Authentication.'
                ],
                'answer' => 0, // A
                'explanation' => 'Authentication verifies identity first ("who you are"), then Authorization checks permissions ("what you are allowed to do").',
            ],
            // Question 79
            [
                'part' => 'Database Systems & Query Processing',
                'text' => 'Which factors determine the cost estimation of executing a database query?',
                'options' => [
                    'Number of disk block seeks and transfers (I/O cost)',
                    'CPU processing time for comparisons and joins',
                    'Communication cost in distributed databases',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'Query cost models account for secondary storage I/O, CPU overhead, memory consumption, and network latency.',
            ],
            // Question 80
            [
                'part' => 'Java Web & Servlet Technology',
                'text' => 'Which one of the following is NOT true regarding `HttpServletResponse.sendRedirect()`?',
                'options' => [
                    'It instructs the client browser to make a new GET request to the specified URL.',
                    'It immediately terminates and aborts the web server process permanently.',
                    'It can redirect to resources on external servers outside the current web app.',
                    'The browser URL bar updates to show the new redirected address.'
                ],
                'answer' => 1, // B
                'explanation' => '`sendRedirect()` is an HTTP redirect response (302) to the client; it does not terminate the web server.',
            ],
            // Question 81
            [
                'part' => 'Java Web & Servlet Technology',
                'text' => 'Which Java Servlet method retrieves the value of a client form parameter sent in an HTTP request?',
                'options' => [
                    'Header.getParameter(name)',
                    'response.getParameter(name)',
                    'request.getParameter(name)',
                    'session.readParameter(name)'
                ],
                'answer' => 2, // C
                'explanation' => '`HttpServletRequest.getParameter(String name)` retrieves form data or query string parameters.',
            ],
            // Question 82
            [
                'part' => 'Java Web & Servlet Technology',
                'text' => 'When is the `doGet()` method of an HttpServlet invoked?',
                'options' => [
                    'When an HTTP GET request is received for the servlet\'s mapped URL pattern',
                    'When the servlet container\'s `service()` method detects the request method is GET',
                    'Both A and B are correct',
                    'Only during servlet initialization inside `init()`'
                ],
                'answer' => 2, // C
                'explanation' => 'The `service()` method routes incoming HTTP GET requests to `doGet()`.',
            ],
            // Question 83
            [
                'part' => 'Java Web & Servlet Technology',
                'text' => 'Which statement is true about the `destroy()` method in the Java Servlet lifecycle?',
                'options' => [
                    'It is invoked each time an HTTP request completes.',
                    'It is called once by the servlet container when removing the servlet from service (e.g. server shutdown or undeployment).',
                    'It re-initializes database connection pools for new threads.',
                    'It is called immediately after `init()` before handling requests.'
                ],
                'answer' => 1, // B
                'explanation' => '`destroy()` is called once at the end of a servlet\'s lifecycle before garbage collection to release open resources.',
            ],
            // Question 84
            [
                'part' => 'Java Enterprise & Database Connectivity',
                'text' => 'Which sequence represents the correct architecture flow for database access in Java applications?',
                'options' => [
                    'Java Application → JDBC API → JDBC Driver → Database Server',
                    'JDBC API → JDBC Driver → Database Server → Java Application',
                    'Database Server → Java Application → JDBC Driver → JDBC API',
                    'Java Application → Database Server → JDBC Driver → JDBC API'
                ],
                'answer' => 0, // A
                'explanation' => 'The Java application uses standard JDBC API interfaces, which delegate to vendor JDBC Drivers to communicate with the Database Server.',
            ],
            // Question 85
            [
                'part' => 'Network Programming & Sockets',
                'text' => 'Which parameters are required when instantiating a client TCP `Socket` object in Java?',
                'options' => [
                    'Destination IP Address / Hostname and Destination Port Number',
                    'Subnet Mask and MAC Address',
                    'Operating System Name and Thread ID',
                    'HTTP Header and Cookie String'
                ],
                'answer' => 0, // A
                'explanation' => 'Creating a client TCP socket requires the target remote host (IP/hostname) and target port: `new Socket(host, port)`.',
            ],
            // Question 86
            [
                'part' => 'Concurrent Programming & Multi-threading',
                'text' => 'Which method calls can cause an active Java thread to enter a blocked or waiting state?',
                'options' => [
                    'Calling `Thread.sleep(ms)`',
                    'Calling `Thread.join()`',
                    'Calling `Object.wait()`',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => '`sleep()`, `join()`, and `wait()` all cause a thread to transition out of the RUNNABLE state into TIMED_WAITING or WAITING.',
            ],
            // Question 87
            [
                'part' => 'Concurrent Programming & Multi-threading',
                'text' => 'When multiple threads concurrently modify shared mutable data without proper synchronization, what condition occurs, and how is it resolved in Java?',
                'options' => [
                    'Race condition; resolved using the `synchronized` keyword or lock primitives',
                    'Deadlock; resolved using infinite while loops',
                    'Memory leak; resolved by calling `System.gc()` manually',
                    'Starvation; resolved by increasing thread priority only'
                ],
                'answer' => 0, // A
                'explanation' => 'A Race Condition occurs when output depends on non-deterministic thread scheduling; it is resolved with mutual exclusion (`synchronized` blocks or `ReentrantLock`).',
            ],
            // Question 88
            [
                'part' => 'Information & Network Security',
                'text' => 'Which category of threat actor typically represents the highest security risk to an enterprise organization\'s internal systems?',
                'options' => [
                    'Script kiddies using automated scanning tools',
                    'Grey-hat casual hobbyists',
                    'Malicious insiders / disgruntled employees with legitimate authorized access',
                    'Unskilled external attackers'
                ],
                'answer' => 2, // C
                'explanation' => 'Insider threats (disgruntled employees) possess existing legitimate access credentials, internal topology knowledge, and bypass perimeter defenses.',
            ],
            // Question 89
            [
                'part' => 'Cryptography & Security',
                'text' => 'A cryptographic Digital Signature provides which fundamental security guarantees?',
                'options' => [
                    'Authentication (verifying sender identity)',
                    'Data Integrity (ensuring message was not altered in transit)',
                    'Non-repudiation (preventing sender from denying creation of message)',
                    'All of the above'
                ],
                'answer' => 3, // D
                'explanation' => 'Digital signatures use asymmetric public-key cryptography to guarantee Authentication, Integrity, and Non-repudiation.',
            ],
            // Question 90
            [
                'part' => 'Information & Network Security',
                'text' => 'Which information security objective ensures that information and assets are modified only by authorized entities through approved mechanisms?',
                'options' => ['Confidentiality', 'Integrity', 'Availability', 'Non-repudiation'],
                'answer' => 1, // B
                'explanation' => 'Integrity ensures data remains accurate, complete, and protected against unauthorized modification or deletion.',
            ],
            // Question 91
            [
                'part' => 'Information & Network Security',
                'text' => 'What term defines a flaw or weakness in system design, implementation, or configuration that can be leveraged by a threat?',
                'options' => ['Attack', 'Exploit', 'Vulnerability', 'Threat Vector'],
                'answer' => 2, // C
                'explanation' => 'A Vulnerability is an inherent weakness in a system or software that can be exploited by an attacker.',
            ],
            // Question 92
            [
                'part' => 'Cryptography & Security',
                'text' => 'Which cybersecurity practice converts readable plain-text data into unreadable cipher-text to prevent unauthorized disclosure of sensitive data?',
                'options' => ['Steganography', 'Chorography', 'Cryptography', 'Biometric Authentication'],
                'answer' => 2, // C
                'explanation' => 'Cryptography applies mathematical encryption algorithms to protect data confidentiality against unauthorized disclosure.',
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for 2015 Model Examination for IT 4th Year Students (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

