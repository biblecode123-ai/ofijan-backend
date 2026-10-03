<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITModel3rdRoundSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding IT Model 3rd Round Exit Examination...');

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
            ['exam_title' => 'IT Model 3rd Round'],
            [
                'description' => 'Comprehensive IT 3rd Round Model Exit Examination with 100 questions covering ADO.NET/C#, Java OOP & JDBC/RMI, Android Architecture, Distributed Databases, Web Programming, Cybersecurity, Hardware Maintenance, and Computer Networks.',
                'academic_year' => '2015 E.C.',
                'category_id' => $categoryId,
                'department_id' => $departmentId,
                'total_time' => 150,
                'is_active' => 1,
                'created_by' => $userId,
            ]
        );

        // 4. Topics helper cache
        $topicCache = [];
        $getTopicId = function (string $topicName) use (&$topicCache): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            // `topics` only has topic_name (no name / department_id / created_by columns).
            $tId = DB::table('topics')->where('topic_name', $topicName)->value('id');
            if (! $tId) {
                $tId = DB::table('topics')->insertGetId([
                    'topic_name' => $topicName,
                    'description' => $topicName . ' questions for exit examination.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $topicCache[$topicName] = $tId;
            return $tId;
        };

        // 5. Clean up existing questions for idempotency
        $existingQIds = DB::table('exam_questions')
            ->where('exam_id', $exam->id)
            ->pluck('question_id')
            ->toArray();

        if (!empty($existingQIds)) {
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('question_options')->whereIn('question_id', $existingQIds)->delete();
            DB::table('questions')->whereIn('id', $existingQIds)->delete();
        }

        // 6. Questions definition (100 Questions)
        $questions = [
            [
                'part' => '.NET & ADO.NET Architecture',
                'text' => "Which one of the following is not the correct mapping of the Dot Net Data Provider?",
                'options' => ['Data Provider for SQL Server → System.Data.MySqlClient', 'Data Provider for Oracle → System.Data.OracleClient', 'Data Provider for OLEDB → System.Data.OleDb', 'Data Provider for ODBC → System.Data.Odbc'],
                'answer' => 0, // A
                'explanation' => "SQL Server uses System.Data.SqlClient, not MySqlClient.",
            ],
            [
                'part' => '.NET & ADO.NET Architecture',
                'text' => "When we use the MySqlConnection object to retrieve, insert, update and delete data in database connectivity in ADO.NET?",
                'options' => ['When we want to connect to the Oracle database', 'When we want to connect to the Sql server database', 'When we want to connect to Microsoft Access database', 'When we want to connect to the MySql server database'],
                'answer' => 3, // D
                'explanation' => "MySqlConnection connects to MySQL.",
            ],
            [
                'part' => '.NET & ADO.NET Architecture',
                'text' => "Which method is used when you want to perform an Insert, Update or Delete operation and the return type is Object?",
                'options' => ['ExecuteScalar()', 'ExecuteReader()', 'ExecuteNonQuery()', 'ExecuteQuery()'],
                'answer' => 0, // A
                'explanation' => "ExecuteScalar() returns single value (object).",
            ],
            [
                'part' => 'C# Programming Fundamentals',
                'text' => "Which one of the following use when a method wants to return more than one value?",
                'options' => ['Value parameter', 'reference parameter', 'Out parameter', 'Array parameter'],
                'answer' => 2, // C
                'explanation' => "Out parameter.",
            ],
            [
                'part' => 'C# Programming Fundamentals',
                'text' => "What is the output of the following C# program?\n\nint a = 10;\nConsole.WriteLine(++a * ++a);",
                'options' => ['121', '144', '132', '100'],
                'answer' => 2, // C
                'explanation' => "a=11, then a=12, 11*12 = 132.",
            ],
            [
                'part' => 'C# Control Structures',
                'text' => "What is the output of the following C# program?\n\nint a = 5;\na = a + 5;\nswitch(a){\n    case 5: Console.WriteLine(\"5\"); break;\n    case 10: Console.WriteLine(\"10\"); break;\n    default: Console.WriteLine(\"0\");\n}",
                'options' => ['10', '510', '5100', '100'],
                'answer' => 0, // A
                'explanation' => "a=10 → prints \"10\".",
            ],
            [
                'part' => 'C# Loops & Control Structures',
                'text' => "How many times 'Hello' is printed?\n\nfor(int i = 0; i<5; i=5) {\n    Console.WriteLine(\"Hello\");\n}",
                'options' => ['5', '4', '2', '1'],
                'answer' => 3, // D
                'explanation' => "i=0 prints once, then i=5 fails condition.",
            ],
            [
                'part' => 'Object-Oriented Programming Principles',
                'text' => "Which pillars of OOP is nothing but hiding the internal detail of the methods?",
                'options' => ['Encapsulation', 'Abstraction', 'Inheritance', 'Polymorphism'],
                'answer' => 1, // B
                'explanation' => "Abstraction hides internal details.",
            ],
            [
                'part' => 'Java OOP & Inheritance',
                'text' => "Which type of inheritance does not supported by Java?",
                'options' => ['Single inheritance', 'Multiple inheritances', 'Hierarchical inheritance', 'Hybrid Inheritance'],
                'answer' => 1, // B
                'explanation' => "Java doesn't support multiple inheritance through classes.",
            ],
            [
                'part' => 'Object-Oriented Programming Principles',
                'text' => "Which pillars of OOP is nothing but one task performs in different way?",
                'options' => ['Polymorphism', 'Inheritance', 'Abstraction', 'Encapsulation'],
                'answer' => 0, // A
                'explanation' => "Polymorphism.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "When we have Student table which one of the following java.sql class used to store the data that fetched from our database table?",
                'options' => ['Statement', 'StatementSets', 'Result', 'ResultSet'],
                'answer' => 3, // D
                'explanation' => "ResultSet.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Which JDBC driver is 100% pure Java driver that is also called a thin drive and it requests directly to the database using its native protocol?",
                'options' => ['Type IV driver', 'Type I driver', 'Type III driver', 'Type II driver'],
                'answer' => 0, // A
                'explanation' => "Type IV.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Which one of the following is not correct about driver loading to connecting the respective data source?",
                'options' => ['Class.forName("sun.jdbc.odbc.JdbcOdbcDriver") for Microsoft Access', 'Class.forName("com.cloudscape.core.JDBCDriver") for Cloudscape', 'Class.forName("com.mysql.jdbc.Driver") for SQL Server', 'Class.forName("oracle.jdbc.driver.OracleDriver") for Oracle'],
                'answer' => 2, // C
                'explanation' => "MySQL driver is for MySQL, not SQL Server.",
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => "Which of the following class/interface is used to Precompiling SQL statements to avoid repeated compiling of the same SQL statement?",
                'options' => ['ResultSet', 'Statement', 'PreparedStatement', 'Connection'],
                'answer' => 2, // C
                'explanation' => "PreparedStatement.",
            ],
            [
                'part' => 'Java Programming & Data Types',
                'text' => "Which one of the following is primitive data type?",
                'options' => ['Integer', 'Array', 'Class', 'List', 'None'],
                'answer' => 4, // E
                'explanation' => "None (int is primitive, Integer is wrapper).",
            ],
            [
                'part' => 'Java Class Lifecycle & Execution Order',
                'text' => "Which one of the following correct sequences of execute and interpreted in java?",
                'options' => ['Class loaded → Default constructor → static variables → non static variables and methods', 'Main method → Class loaded → Parameterized constructor', 'Class loaded → static variables and methods → constructor → non static variables and methods', 'Class loaded → Instance Variables → constructor → non static variables and methods'],
                'answer' => 2, // C
                'explanation' => "Class loaded → static → constructor → non-static.",
            ],
            [
                'part' => 'Java Distributed Computing: RMI',
                'text' => "Which of the following compiler generates the stub and skeleton object from the remote Interface?",
                'options' => ['javac', 'javamric', 'rmi', 'rmic'],
                'answer' => 3, // D
                'explanation' => "rmic.",
            ],
            [
                'part' => 'Java Distributed Computing: RMI',
                'text' => "Which one of the following is Not True about the functionality of Skeleton objects in RMI?",
                'options' => ['Is an object act as getaway for the client side', 'It read the parameter for the remote method and Unmarshals it', 'It communicate directly with the stub objects', 'All the incoming requests are routed through it'],
                'answer' => 0, // A
                'explanation' => "Stub acts as gateway for client side, not skeleton.",
            ],
            [
                'part' => 'Java GUI Programming (Swing/AWT)',
                'text' => "In desktop application, which of the following is/are the basis to contain other user interface components that is not contained another window?",
                'options' => ['Panel', 'Frame', 'java.awt', 'javax.swing', 'all'],
                'answer' => 0, // A
                'explanation' => "Panel.",
            ],
            [
                'part' => 'Java GUI Programming (Swing)',
                'text' => "When we need to display \"Hello GUI\" text on the content of our GUI, so which one of the following is correct?",
                'options' => ['new JFrame("Hello GUI")', 'JFrame frame = new JFrame("Hello GUI")', 'frame.setText("Hello GUI")', 'A and B'],
                'answer' => 1, // B
                'explanation' => "JFrame frame = new JFrame(\"Hello GUI\").",
            ],
            [
                'part' => 'Java Distributed Computing: RMI',
                'text' => "Which of the following is server side gateway which writes and transmits the response to the client machine?",
                'options' => ['remote Object', 'stub', 'skeleton', 'rmic', 'All'],
                'answer' => 2, // C
                'explanation' => "Skeleton.",
            ],
            [
                'part' => 'Mobile Operating Systems',
                'text' => "Which operating system is advantageous for corporate customers since it allows synchronization with Microsoft Exchange, Novell GroupWise email, Lotus Domino?",
                'options' => ['BlackBerry OS', 'Symbian OS', 'Harmony OS', 'Bada OS'],
                'answer' => 0, // A
                'explanation' => "BlackBerry OS.",
            ],
            [
                'part' => 'Android Application Development',
                'text' => "An automated build system, with which we can define a build configuration that applies to all modules in our application?",
                'options' => ['OpenGl', 'Android Runtime', 'Gradle', 'Manifests'],
                'answer' => 2, // C
                'explanation' => "Gradle.",
            ],
            [
                'part' => 'Mobile App Development Strategy',
                'text' => "Which of the following does not involve developing a mobile app strategy?",
                'options' => ['Determine the target audience for your app', 'Examine the competition', 'Establish the app\'s aims and objectives', 'Identifying the talents required for your app development initiative'],
                'answer' => 3, // D
                'explanation' => "Identifying talents is team planning, not app strategy.",
            ],
            [
                'part' => 'Android Lifecycle Management',
                'text' => "In which state activity start interacting with the user that means user can see the functionality and designing part of an application on the single screen?",
                'options' => ['onCreate()', 'onResume()', 'onStart()', 'onPause()'],
                'answer' => 1, // B
                'explanation' => "onResume().",
            ],
            [
                'part' => 'Android Core Components',
                'text' => "Which of the following Android components has the primary goal of ensuring that the application remains active in the background?",
                'options' => ['Service', 'Activity', 'Content Provider', 'Broadcast Receiver'],
                'answer' => 0, // A
                'explanation' => "Service.",
            ],
            [
                'part' => 'Android Data Storage',
                'text' => "Android provides several ways to store and share data. Which of the following can be a way of storing and retrieving key-value pairs?",
                'options' => ['SQLite', 'Preferences', 'Internal Storage', 'External Storage'],
                'answer' => 1, // B
                'explanation' => "Preferences.",
            ],
            [
                'part' => 'Android UI Event Handling',
                'text' => "The Android framework provides a number of listeners, each of which has a set of callback methods. Which of the following manages an event in which the user maintains the touch over a view for an extended period of time?",
                'options' => ['onTouch()', 'onFocusChange()', 'onLongClick()', 'onClick()'],
                'answer' => 2, // C
                'explanation' => "onLongClick().",
            ],
            [
                'part' => 'IT Project Management & Project Selection',
                'text' => "Which one of the following methods used for selecting project in certain organization?",
                'options' => ['Considering the broad need of the organization', 'By categorizing the project based opportunity, directive and problem', 'Weighing score method', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'IT Project Management Frameworks',
                'text' => "Which one of the following is the advantage of following formal project management system in project management?",
                'options' => ['Bad control of financial, physical, and human resources', 'Improved customer relations', 'Longer development times', 'Higher costs'],
                'answer' => 1, // B
                'explanation' => "Improved customer relations.",
            ],
            [
                'part' => 'IT Project Management Knowledge Areas',
                'text' => "In the PMBOK Guide, Project Scope, Schedule, Cost, and Quality management constitute the Core Knowledge Areas, whereas Communications, Risk, and Procurement are classified as:",
                'options' => ['Facilitating Knowledge Areas', 'Core Triple Constraints', 'Baseline Elements', 'Strategic Drivers'],
                'answer' => 0, // A
                'explanation' => "PMBOK classifies Scope/Time/Cost/Quality as Core areas, and HR/Communication/Risk/Procurement as Facilitating areas.",
            ],
            [
                'part' => 'Software Configuration Management',
                'text' => "Configuration management in the project management that includes",
                'options' => ['Products and their descriptions', 'Control changes, record and report changes and audit the products', 'Record and report changes, and audit the products', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'IT Project Management: EVM',
                'text' => "Which one is false about the function of Earned Value Analysis",
                'options' => ['Measure a project\'s progress', 'Forecast its completion date and final cost', 'Provide schedule and budget variances along the way', 'Having actual project information periodically is not mandatory to use EVM'],
                'answer' => 3, // D
                'explanation' => "Actual project info IS mandatory for EVM.",
            ],
            [
                'part' => 'Software Quality Management',
                'text' => "Which one can be characteristics of modern quality management?",
                'options' => ['Requires customer satisfaction', 'Prefers to inspection to prevention', 'Unaware of management responsibility for quality', 'None'],
                'answer' => 0, // A
                'explanation' => "Requires customer satisfaction.",
            ],
            [
                'part' => 'Software Quality Management',
                'text' => "Which one of the following quality management process related with evaluating overall project performance to ensure the project will satisfy the relevant quality standards?",
                'options' => ['Quality planning', 'Quality assurance', 'Quality control', 'All'],
                'answer' => 1, // B
                'explanation' => "Quality assurance.",
            ],
            [
                'part' => 'Operating Systems & Directory Services',
                'text' => "Which of the following is a hierarchical database that stores information about objects on a network?",
                'options' => ['Windows Registry', 'Windows Active Directory', 'Domain Name System (DNS)', 'Lightweight Directory Access Protocol (LDAP)'],
                'answer' => 1, // B
                'explanation' => "Active Directory.",
            ],
            [
                'part' => 'Computer Networks & Network Layer',
                'text' => "Which of the following protocols is commonly used for routing between subnets?",
                'options' => ['Border Gateway Protocol (BGP)', 'Transmission Control Protocol (TCP)', 'User Datagram Protocol (UDP)', 'Internet Protocol (IP)'],
                'answer' => 3, // D
                'explanation' => "IP.",
            ],
            [
                'part' => 'Network Security & Proxies',
                'text' => "Which of the following types of proxies or gateways is commonly used for filtering and controlling internet access?",
                'options' => ['Virtual Private Network (VPN)', 'Reverse Proxy', 'Content Filter Proxy', 'Load Balancer'],
                'answer' => 2, // C
                'explanation' => "Content Filter Proxy.",
            ],
            [
                'part' => 'System Administration & Remote Management',
                'text' => "Which of the following tools will you use to remotely manage servers at different sites?",
                'options' => ['Remote Desktop Connection', 'Virtual Private Network (VPN)', 'Telnet', 'File Transfer Protocol (FTP)'],
                'answer' => 0, // A
                'explanation' => "Remote Desktop Connection.",
            ],
            [
                'part' => 'Network Security & Email Protocols',
                'text' => "Which of the following protocols will you use to encrypt email transmissions?",
                'options' => ['SMTP', 'POP3', 'IMAP', 'TLS'],
                'answer' => 3, // D
                'explanation' => "TLS.",
            ],
            [
                'part' => 'Linux System Administration & Hardening',
                'text' => "Which of the following is NOT a security best practice for Linux systems?",
                'options' => ['Regularly updating software and security patches', 'Disabling unnecessary network services', 'Running processes with root privileges'],
                'answer' => 2, // C
                'explanation' => "Running with root privileges is not best practice.",
            ],
            [
                'part' => 'Linux File Systems',
                'text' => "Which of the following file systems is commonly used for managing storage on a Linux system?",
                'options' => ['FAT32', 'NTFS', 'Ext4', 'HFS+'],
                'answer' => 2, // C
                'explanation' => "Ext4.",
            ],
            [
                'part' => 'Database Systems & Table Constraints',
                'text' => "Which of the following is false about constraints?",
                'options' => ['The DEFAULT constraint defines the initial value in a column', 'Constraints are used to enforce data integrity in a relational database', 'Each column in the table has a specific data type, so it\'s possible to insert text into a column with INT type', 'None of the above'],
                'answer' => 2, // C
                'explanation' => "Cannot insert text into INT column.",
            ],
            [
                'part' => 'Database Systems & Query Languages',
                'text' => "Which of the following is false?",
                'options' => ['Formally the relational algebra and relational calculus are equivalent', 'In non-procedural query language user instructs the system to produce the desired result without telling the step-by-step process', 'In procedural query language, user instructs the system to perform a series of operations', 'In non-procedural language users tell what data to be retrieved from database and how to retrieve it'],
                'answer' => 3, // D
                'explanation' => "Non-procedural language tells what data to retrieve, not how.",
            ],
            [
                'part' => 'Database Systems & Schema Mapping',
                'text' => "To convert ER Diagram to Relational Tables in case of one-to-many cardinality.",
                'options' => ['Create a new table', 'Post the primary key or candidate key from the "one" side as a foreign key attribute to the "many" side', 'All the attributes are merged into a single table'],
                'answer' => 1, // B
                'explanation' => "Post PK from \"one\" side as FK to \"many\" side.",
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => "If a transaction transfers 100 birr from account A to account B, which is located at another site. What type of transaction is this?",
                'options' => ['Global transaction', 'Parallel transaction', 'Local transaction', 'None'],
                'answer' => 0, // A
                'explanation' => "Global transaction.",
            ],
            [
                'part' => 'Distributed Database Architecture',
                'text' => "It is a loosely-coupled architecture optimized for applications that are inherently centralized and require high availability and performance.",
                'options' => ['Shared nothing', 'Parallel DBMS', 'Shared disk', 'Multi-database system'],
                'answer' => 2, // C
                'explanation' => "Shared disk.",
            ],
            [
                'part' => 'Multilevel Secure Databases',
                'text' => "Where several tuples can have the same apparent key value but have different attribute values for users at different classification levels.",
                'options' => ['Filtering', 'Poly-instantiation', 'Fragmentation', 'Concurrency control'],
                'answer' => 1, // B
                'explanation' => "Poly-instantiation.",
            ],
            [
                'part' => 'Database Recovery Techniques',
                'text' => "Which of the following is the correct ways for handling recovery?",
                'options' => ['Steal/No-Force (Redo/Undo)', 'No-Steal/Force (Undo/No-redo)', 'Force/Steal (No-undo/Redo)', 'No-Steal/Force (No-undo/No-redo)'],
                'answer' => 0, // A
                'explanation' => "Steal/No-Force requires Redo and Undo.",
            ],
            [
                'part' => 'Distributed Database Fragmentation',
                'text' => "Which of the following true about relation fragmentation?",
                'options' => ['A vertical fragment is produced by specifying a predicate that performs a restriction on the tuples', 'A horizontal fragment is defined using the Projection operation', 'In vertical fragmentation all schemas must contain a common candidate key (or superkey) to ensure lossless join property'],
                'answer' => 2, // C
                'explanation' => "Vertical fragmentation needs common key.",
            ],
            [
                'part' => 'Database Concurrency Control',
                'text' => "Two operations in a schedule are said to be conflict.",
                'options' => ['If the operation belongs to different transaction', 'If the operation accesses the same data item X', 'If at least one of the operation is a write_Item(X)', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Information Security & Access Control',
                'text' => "Which of the following is false about Mandatory Access Control(MAC)",
                'options' => ['MAC implements zero-trust principles with its control mechanisms', 'It considered the strictest of all levels of access control systems', 'Manual configuration of security levels and clearances requires constant attention from administrators', 'Users can configure data access parameters without administrators'],
                'answer' => 3, // D
                'explanation' => "In MAC, users cannot configure access parameters.",
            ],
            [
                'part' => 'Web Development & HTML Formatting',
                'text' => "HTML tables allow web developers to arrange data into rows and columns. Then which one of the following is true about html table?",
                'options' => ['In tables, header cells are centred by default and the data cells are right-aligned', 'In the case of character formatting the tag <TW> is used for typewriter-like text', 'Unordered list starts with <UL> and ends with </UL>', '<SUPR> tag is used for superscripts text'],
                'answer' => 2, // C
                'explanation' => "Unordered list starts with <UL> and ends with </UL>.",
            ],
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => "The followings are then true about transmission control protocol except",
                'options' => ['TCP organizes data so that it can be transmitted between a server and a client', 'It guarantees the integrity of the data being transmitted over the network', 'Compared to user datagram protocol, transmission control protocol establishes a low latency between applications', 'TCP can be an expensive network tool as it includes absent or corrupted packets'],
                'answer' => 2, // C
                'explanation' => "TCP has higher latency than UDP.",
            ],
            [
                'part' => 'Web Security & Cross-Site Scripting',
                'text' => "The followings are the mechanisms to be considered except",
                'options' => ['HTML encryption to ensure web content cannot be accessed by unauthorized users', 'The use of digital certificates to validate a domain', 'Encryption of content as it travels from the server to the client and back again', 'Using a cookies both at client and server to encrypt all further communication'],
                'answer' => 0, // A
                'explanation' => "HTML encryption is not a standard security mechanism.",
            ],
            [
                'part' => 'Web Development & JavaScript Types',
                'text' => "In JavaScript, a primitive value or data type is data that is not an object and has no methods or properties. Which one of the following is true about primitive data type?",
                'options' => ['Variable used in the code doesn\'t exist', 'Variable is not assigned to any value', 'Property does not exist', 'All'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Web Development & Sessions/Cookies',
                'text' => "Which one of the following is wrong about session and cookies?",
                'options' => ['Session is a small file that the server is embedding on the user\'s computer', 'It is recommended to check if cookie is set or not before trying to access its values', 'Session_destroy() function is the function used to destroy a session without using any arguments', 'None of the above'],
                'answer' => 0, // A
                'explanation' => "Sessions are stored on server, not embedded on user's computer.",
            ],
            [
                'part' => 'Web Development & HTML Elements',
                'text' => "Which one of the following fragment of HTML code is the correct method to display the formula of a² = a*b² + c²?",
                'options' => ['<p>a = a*b<sup>2</sup> + c<sup>2</sup></p>', '<p>a<sup>2</sup> = a*b<sup>2</sup> + c<sup>2</sup></p>', '<p>a<sub>2</sub> = a*b<sub>2</sub> + c<sub>2</sub></p>', '<p>a<sup>2</sup> = a*<sup>b2</sup> + <sup>c2</sup></p>'],
                'answer' => 1, // B
                'explanation' => "Correct use of <sup> for superscripts.",
            ],
            [
                'part' => 'Web Development & PHP Superglobals',
                'text' => "The data sent by POST method goes through HTTP header so security depends on HTTP protocol. By using Secure HTTP you can make sure that your information is secure. What is \$_POST?",
                'options' => ['An associative array', 'A PHP variable', 'A data structure containing all the form variables', 'All of the above'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Web Development & State Management',
                'text' => "The web server does not know who you are or what you do when you work with an application. But there is a way to store information to be used across multiple pages without storing on users computer. So, which of the following way holds information?",
                'options' => ['Session', 'cookies', 'Request', 'Post', 'All'],
                'answer' => 0, // A
                'explanation' => "Session.",
            ],
            [
                'part' => 'Web Protocols & Cookie Mechanics',
                'text' => "A web browser will automatically send the cookies set by a server back to the server for all http requests to the server. Why?",
                'options' => ['Otherwise, the server could never see if it set a cookie on the browser', 'Otherwise, the server would have to send a separate request when it needed to check a cookie value', 'The browser initiates all contact with the server, the server cannot send a request to the browser', 'All of the above are true'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'PHP Database Extensions',
                'text' => "Which of the following is not a PHP function used to interface with MySQL?",
                'options' => ['mysql_post', 'mysql_select_db', 'mysql_connect', 'mysql_query', 'mysql_fatch_data'],
                'answer' => 0, // A
                'explanation' => "mysql_post and mysql_fatch_data are not valid functions.",
            ],
            [
                'part' => 'Web Development & Server-Side Languages',
                'text' => "What is an interpreted language which is used to manage the dynamic content of the website?",
                'options' => ['PHP', 'XML', 'HTML', 'JSON'],
                'answer' => 0, // A
                'explanation' => "PHP is an interpreted server-side language.",
            ],
            [
                'part' => 'PHP Syntax & Language Elements',
                'text' => "Which of the following is a symbol in PHP scripting Language, which used to perform operations on variables or values?",
                'options' => ['function', 'variable', 'Operation', 'operators'],
                'answer' => 3, // D
                'explanation' => "operators.",
            ],
            [
                'part' => 'PHP File I/O Functions',
                'text' => "Which of the following method used to open a file using PHP scripting language?",
                'options' => ['openfile()', 'fileOpen()', 'openf()', 'fopen()'],
                'answer' => 3, // D
                'explanation' => "fopen().",
            ],
            [
                'part' => 'Information Security & System Monitoring',
                'text' => "A security manager needs to be able to regularly determine when operating system files change what kind of tool is needed?",
                'options' => ['Event logging', 'Intrusion detection tool', 'File system integrity monitoring tool', 'Log analysis tool'],
                'answer' => 2, // C
                'explanation' => "File system integrity monitoring tool.",
            ],
            [
                'part' => 'Network Security & TLS',
                'text' => "If Transport Layer Security is used to secure data between a client and server, TLS uses:",
                'options' => ['Public key algorithms for data confidentiality and MD5 or SHA1 for data integrity', 'Plaintext hashing with no keys', 'Monoalphabetic Caesar substitution', 'Only symmetric DES'],
                'answer' => 0, // A
                'explanation' => "Public key algorithms + hash for integrity.",
            ],
            [
                'part' => 'Cryptography & Authentication',
                'text' => "Using symmetric key encryption to successfully provide authentication relies upon:",
                'options' => ['The sender encrypting with a private key', 'The sender encrypting with a public key', 'The sender sending an encrypted copy of the shared secret key', 'The recipient being able to identify messages encrypted with the wrong key'],
                'answer' => 3, // D
                'explanation' => "Recipient identifies wrong-key messages.",
            ],
            [
                'part' => 'Cybersecurity Terminology',
                'text' => "What is the best statement for taking advantage of a weakness in the security of an IT system?",
                'options' => ['Threat', 'Attack', 'Exploit', 'Vulnerability'],
                'answer' => 2, // C
                'explanation' => "Exploit.",
            ],
            [
                'part' => 'Social Engineering & Cyber Attacks',
                'text' => "If your friend want to hack contacts of your phone or E-mails and attempts to acquire your password is classified as:",
                'options' => ['Spamming', 'Bugging', 'Spoofing', 'Phishing'],
                'answer' => 3, // D
                'explanation' => "Phishing.",
            ],
            [
                'part' => 'Access Control Models',
                'text' => "A security manager is setting up resource permission in application. The security manager has discovered that he can establish object that contains accesses control model that most closely resembles is:",
                'options' => ['Access matrix', 'Firewall Rulebook', 'Bell-LaPadula Model', 'Biba Model'],
                'answer' => 0, // A
                'explanation' => "Access matrix.",
            ],
            [
                'part' => 'Security Governance & Certification',
                'text' => "A security officer has declared that information system must be certified before it can be used. This is belongs for:",
                'options' => ['The system must be evaluated according to established evaluation criteria', 'A formal management decision is required before the system can be used', 'Penetration tests must be performed against the system', 'A code review must be performed against the system'],
                'answer' => 1, // B
                'explanation' => "Formal management decision required.",
            ],
            [
                'part' => 'Computer Hardware: Memory',
                'text' => "Which memory is known by the name cache memory?",
                'options' => ['Dynamic random access memory (DRAM)', 'Static random Access memory (SRAM)', 'Programmable read only memory (PROM)', 'Electric erasable read only memory (EEROM)'],
                'answer' => 1, // B
                'explanation' => "SRAM is used for cache memory.",
            ],
            [
                'part' => 'Computer Hardware: Peripherals',
                'text' => "An instrument that allows a laptop computer to be more like a desktop system.",
                'options' => ['Printer', 'Docking station', 'Ultra power saver', 'Router'],
                'answer' => 1, // B
                'explanation' => "Docking station.",
            ],
            [
                'part' => 'Hardware Maintenance & Safety',
                'text' => "One of the following is incorrect about performing computer components cleaning.",
                'options' => ['Using denatured alcohol for cleaning rubber rollers', 'Using Urethane swabs to clean between the keys on a keyboard', 'Spraying or pour liquid on computer components', 'Power off and unplug the computer power before performing preventive maintenance'],
                'answer' => 2, // C
                'explanation' => "Never spray/pour liquid on components.",
            ],
            [
                'part' => 'Operating Systems & Memory Management',
                'text' => "______ is a method of using hard disk space as if it were RAM.",
                'options' => ['Random access memory', 'Virtual memory', 'Cache memory'],
                'answer' => 1, // B
                'explanation' => "Virtual memory.",
            ],
            [
                'part' => 'Computer Hardware: Power Supply',
                'text' => "Which one of the following is not the function of power supply?",
                'options' => ['Converting AC to DC', 'Distributes lower voltage DC power to components', 'Provides cooling through the use of a fan', 'Preventing electrostatic discharging by absorbing the static electricity'],
                'answer' => 3, // D
                'explanation' => "Power supply does not prevent ESD.",
            ],
            [
                'part' => 'Computer Hardware: Storage Interfaces',
                'text' => "How could SCSI termination be performed?",
                'options' => ['By installing a jumper', 'By installing a terminator plug', 'By using software', 'All are the answers'],
                'answer' => 3, // D
                'explanation' => "All.",
            ],
            [
                'part' => 'Windows Operating System Architecture',
                'text' => "A place every software and hardware configuration is stored in a database...",
                'options' => ['Windows registry', 'Windows help center', 'My document', 'Windows recovery folder'],
                'answer' => 0, // A
                'explanation' => "Windows Registry.",
            ],
            [
                'part' => 'Hardware Maintenance & Best Practices',
                'text' => "Which one of the following is a bad habit when performing computer hardware maintenance?",
                'options' => ['Using Antistatic devices', 'Using magnetized screw drivers while disassembling a HDD', 'Keeping paper and pen nearby for note taking', 'When removing adapters, do not stack the adapters on top of one another'],
                'answer' => 1, // B
                'explanation' => "Magnetized screwdrivers can damage HDD.",
            ],
            [
                'part' => 'Operating Systems & Printing Subsystem',
                'text' => "A ______ is a software program that intercepts the printer's request to print...",
                'options' => ['A primary corona', 'A fuser cleaning pad', 'A Print spooler', 'A print writer'],
                'answer' => 2, // C
                'explanation' => "Print spooler.",
            ],
            [
                'part' => 'Hardware Diagnostics & BIOS POST',
                'text' => "If a computer beeps once then three times, then four times, then three more times during POST and the computer has a Phoenix BIOS, what is a possible suspect component?",
                'options' => ['Keyboard', 'BIOS', 'Memory (RAM)', 'Video'],
                'answer' => 2, // C
                'explanation' => "Memory (RAM).",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "In the following pairs of OSI protocol layer/sub-layer and its functionality the INCORRECT pair is:",
                'options' => ['Network layer and Routing', 'Data Link Layer and Bit synchronization', 'Transport layer and End-to-end process communication', 'Medium Access Control sub-layer and Channel sharing'],
                'answer' => 1, // B
                'explanation' => "Bit synchronization is Physical layer, not Data Link.",
            ],
            [
                'part' => 'Computer Networks & Routing Tables',
                'text' => "Then the network address, 180.70.65.130 goes through which of the following interface?",
                'options' => ['m0', 'm1', 'm2', 'm3'],
                'answer' => 0, // A
                'explanation' => "m0 (180.70.65.128/25).",
            ],
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => "The transport layer protocols used for real time multimedia, file transfer, DNS and email respectively are",
                'options' => ['TCP,UDP,UDP and TCP', 'UDP,TCP,TCP and UDP', 'UDP,TCP,UDP and TCP', 'TCP,UDP,TCP and UDP'],
                'answer' => 2, // C
                'explanation' => "UDP, TCP, UDP, TCP.",
            ],
            [
                'part' => 'Computer Networks & Application Protocols',
                'text' => "In one of the pairs of protocols given below, both the protocols can use multiple TCP connections between the same client and the server. Which one is that?",
                'options' => ['HTTP,TELNET', 'FTP,SMTP', 'HTTP,FTP', 'HTTP,SMTP'],
                'answer' => 2, // C
                'explanation' => "HTTP, FTP.",
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => "Given an IP address and subnet mask of 192.168.20.39 and 255.255.255.240 then what is the broadcast address?",
                'options' => ['192.168.20.63', '192.168.20.47', '192.168.20.41', '192.168.20.64'],
                'answer' => 1, // B
                'explanation' => "/28 block 32-47, broadcast = 47.",
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => "A service provider has given you the class C network range 209.50.1.0. Which statement is true?",
                'options' => ['The network address of the second subnet is 209.50.1.8', 'The broadcast address of the first subnet is 209.50.1.7', 'The network address of the third subnet is 209.50.1.47'],
                'answer' => 0, // A
                'explanation' => "Second subnet = 209.50.1.8.",
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => "Suppose computers A and B have IP addresses 10.105.1.113 and 10.105.1.91. Which value of N should not be used?",
                'options' => ['255.255.255.0', '255.255.255.128', '255.255.255.192', '255.255.255.224'],
                'answer' => 3, // D
                'explanation' => "/27 puts .113 and .91 in different subnets.",
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => "Which OSI layer is responsible for encryption, compression and translation of packets?",
                'options' => ['Session layer', 'Presentation layer', 'Transport layer', 'Datalink layer'],
                'answer' => 1, // B
                'explanation' => "Presentation layer.",
            ],
            [
                'part' => 'Computer Networks & Packet Forwarding',
                'text' => "When a packet travels from router to router to its destination, what address continually changes from hop to hop?",
                'options' => ['Source and destination Layer 2 address', 'Source Layer 3 address', 'Destination Layer 3 address', 'Destination port'],
                'answer' => 0, // A
                'explanation' => "Layer 2 (MAC) addresses change each hop.",
            ],
            [
                'part' => 'Computer Networks & Dynamic Routing',
                'text' => "Which statement best describes convergence on a network?",
                'options' => ['The amount of time required for routers to share administrative configuration changes', 'The time required for the routers in the network to update their routing tables after a topology change', 'The time required for the routers in one autonomous system to learn routes to destinations in another autonomous system', 'The time required for routers running disparate routing protocols to update their routing tables'],
                'answer' => 1, // B
                'explanation' => "Update routing tables after topology change.",
            ],
            [
                'part' => 'Computer Networks & Routing Protocols',
                'text' => "Consider the following three statements about link state and distance vector routing protocols: [S1] The computational overhead in link state protocols is higher than in distance vector protocols. [S2] A distance vector protocol (with split horizon) avoids persistent routing loops, but not a link state protocol. [S3] After a topology change, a link state protocol will converge faster than a distance vector protocol.",
                'options' => ['S1, S2 and S3 are all true', 'S1, S2 and S3 are all false', 'S1 and S2 are true, but S3 is false', 'S1 and S3 are true, but S2 is false'],
                'answer' => 3, // D
                'explanation' => "S1 and S3 true; S2 false.",
            ],
            [
                'part' => 'Computer Networks & Routing Protocols',
                'text' => "Consider the following statements about the routing protocols RIP and OSPF. Which statements are CORRECT? I: RIP uses distance vector routing II: RIP packets are sent using UDP III: OSPF packets are sent using TCP IV: OSPF operation is based on link-state routing",
                'options' => ['I and IV only', 'I, II and III only', 'I, II and IV only', 'II, III and IV only'],
                'answer' => 2, // C
                'explanation' => "I, II, and IV.",
            ],
            [
                'part' => 'Algorithms & Graph Theory',
                'text' => "In the given network diagram below what is the best route from node A to node J using Dijkstra algorithm?",
                'options' => ['ABEGHJ', 'ADGJ', 'ACFGJ', 'ACDFGI'],
                'answer' => 0, // A
                'explanation' => "ABEGHJ.",
            ],
            [
                'part' => 'Computer Networks & Infrastructure Sizing',
                'text' => "With the following equipment list which of the following network scenario could be supported? Two IP subnets of 255.255.255.0 Seven 48 port switches Two router interfaces",
                'options' => ['600 workstations, with 300 workstations in two broadcast domains and each workstation in its own collision domain', '300 workstations, with 150 workstations in two broadcast domains and each workstation in its own collision domain', '300 workstations, with 150 workstations in two broadcast domains and all workstations in the same collision domain', '300 workstations, in a single broadcast domains and each workstation in its own collision domain'],
                'answer' => 1, // B
                'explanation' => "300 workstations, 150 in two broadcast domains.",
            ],
            [
                'part' => 'Network Security & Cisco ACLs',
                'text' => "Which command will allow host 192.168.144.25 to have telnet access to network 172.16.0.0?",
                'options' => ['Access-list 15 permit TCP 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 23', 'Access-list 150 permit UDP 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 23', 'Access-list 150 permit TCP 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 21', 'Access-list 150 permit TCP 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 23'],
                'answer' => 3, // D
                'explanation' => "Telnet uses TCP port 23.",
            ],
            [
                'part' => 'Computer Networks & Interior Gateway Routing',
                'text' => "Which one of the following is TRUE about the interior gateway routing protocols- RIP and OSPF?",
                'options' => ['RIP uses distance vector routing and OSPF uses link state routing', 'OSPF uses distance vector routing and RIP uses link state routing', 'Both RIP and OSPF use link state routing', 'Both RIP and OSPF use distance vector routing'],
                'answer' => 0, // A
                'explanation' => "RIP = distance vector; OSPF = link state.",
            ],
            [
                'part' => 'Computer Networks & Routing Algorithms',
                'text' => "Which of the below routing method always ensures the shortest path even though routers crash during course of routing?",
                'options' => ['Dijkstra Routing', 'Flooding', 'Distance Vector Routing', 'Link State Routing'],
                'answer' => 3, // D
                'explanation' => "Link State Routing.",
            ],
            [
                'part' => 'Network Security & Cisco ACLs',
                'text' => "You want to restrict all ping attempts from outside your company from reaching internal hosts. Your internal network is using the IP network of 200.15.24.0/24. Which command?",
                'options' => ['Router (config)#access-list 100 deny TCP any 200.15.24.0/24 eq echo', 'Router (config)#access-list 1 deny ICMP any 200.15.24.0 0.0.0.255 eq ping', 'Router (config)#access-list 100 deny TCP any 200.15.24.0 0.0.0.255 eq echo', 'Router (config)#access-list 1 deny ICMP any 200.15.24.0 0.0.0.255 eq ping'],
                'answer' => 3, // D
                'explanation' => "ICMP ping blocked with standard ACL.",
            ],
        ];

        $labels = ['a', 'b', 'c', 'd', 'e'];
        $order = 1;

        DB::beginTransaction();
        try {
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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for IT Model 3rd Round (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

