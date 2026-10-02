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
        $getTopicId = function (string $topicName) use (&$topicCache, $departmentId, $userId): int {
            if (isset($topicCache[$topicName])) {
                return $topicCache[$topicName];
            }

            $topic = DB::table('topics')
                ->where('topic_name', $topicName)
                ->where('department_id', $departmentId)
                ->first();

            if ($topic) {
                $topicCache[$topicName] = $topic->id;
                return $topic->id;
            }

            $id = DB::table('topics')->insertGetId([
                'department_id' => $departmentId,
                'topic_name' => $topicName,
                'description' => $topicName . ' questions for exit examination.',
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $topicCache[$topicName] = $id;
            return $id;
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
                'text' => 'Which one of the following is NOT the correct namespace mapping for .NET Data Providers in ADO.NET?',
                'options' => [
                    'Data Provider for SQL Server → System.Data.MySqlClient',
                    'Data Provider for Oracle → System.Data.OracleClient',
                    'Data Provider for OLEDB → System.Data.OleDb',
                    'Data Provider for ODBC → System.Data.Odbc'
                ],
                'answer' => 0, // A
                'explanation' => 'The .NET Data Provider for Microsoft SQL Server resides in `System.Data.SqlClient`, whereas `System.Data.MySqlClient` is for MySQL.',
            ],
            [
                'part' => '.NET & ADO.NET Architecture',
                'text' => 'When do we use the `MySqlConnection` object in ADO.NET database connectivity?',
                'options' => [
                    'When connecting to an Oracle database server',
                    'When connecting to a Microsoft SQL Server database',
                    'When connecting to a Microsoft Access database',
                    'When connecting to a MySQL server database'
                ],
                'answer' => 3, // D
                'explanation' => '`MySqlConnection` is the connection class in the MySQL ADO.NET Connector driver used to connect to MySQL databases.',
            ],
            [
                'part' => '.NET & ADO.NET Architecture',
                'text' => 'Which SqlCommand method is executed when an SQL statement or stored procedure returns a single scalar value (such as an aggregate count or auto-generated ID) as type `object`?',
                'options' => ['ExecuteScalar()', 'ExecuteReader()', 'ExecuteNonQuery()', 'ExecuteQuery()'],
                'answer' => 0, // A
                'explanation' => '`ExecuteScalar()` executes the query and returns the first column of the first row in the result set as an `object`.',
            ],
            [
                'part' => 'C# Programming Fundamentals',
                'text' => 'In C# method parameter passing, which keyword is used when a method needs to return more than one output value back to the caller?',
                'options' => ['Value parameter', 'Reference parameter (`ref`)', 'Out parameter (`out`)', 'Array parameter (`params`)'],
                'answer' => 2, // C
                'explanation' => 'The `out` parameter keyword enables a method to pass multiple return values back to the calling context.',
            ],
            [
                'part' => 'C# Programming Fundamentals',
                'text' => "What is the output of the following C# code snippet:\n`int a = 10; Console.WriteLine(++a * ++a);`?",
                'options' => ['121', '144', '132', '100'],
                'answer' => 2, // C
                'explanation' => 'In C#, evaluation is strictly left-to-right: first `++a` increments $a$ to 11, then the second `++a` increments $a$ to 12. $11 \\times 12 = 132$.',
            ],
            [
                'part' => 'C# Control Structures',
                'text' => "What is printed by the C# program:\n`int a = 5; a = a + 5; switch(a){ case 5: Console.WriteLine(\"5\"); break; case 10: Console.WriteLine(\"10\"); break; default: Console.WriteLine(\"0\"); }`?",
                'options' => ['10', '510', '5100', '100'],
                'answer' => 0, // A
                'explanation' => '$a = 5 + 5 = 10$. The `switch` statement matches `case 10:`, outputting "10".',
            ],
            [
                'part' => 'C# Loops & Control Structures',
                'text' => "How many times is 'Hello' printed by the loop:\n`for(int i = 0; i < 5; i = 5) { Console.WriteLine(\"Hello\"); }`?",
                'options' => ['5', '4', '2', '1'],
                'answer' => 3, // D
                'explanation' => 'Initially $i = 0 < 5$ (prints "Hello"). Then the increment step sets $i = 5$. Since $5 < 5$ is false, the loop terminates after exactly 1 iteration.',
            ],
            [
                'part' => 'Object-Oriented Programming Principles',
                'text' => 'Which core pillar of Object-Oriented Programming refers to hiding internal implementation complexities and exposing only essential interfaces?',
                'options' => ['Encapsulation', 'Abstraction', 'Inheritance', 'Polymorphism'],
                'answer' => 1, // B
                'explanation' => 'Abstraction hides internal implementation details and shows only the relevant features of an object.',
            ],
            [
                'part' => 'Java OOP & Inheritance',
                'text' => 'Which type of class inheritance is NOT directly supported for classes in Java to prevent the Diamond Problem?',
                'options' => ['Single inheritance', 'Multiple class inheritance (`class C extends A, B`)', 'Hierarchical inheritance', 'Multilevel inheritance'],
                'answer' => 1, // B
                'explanation' => 'Java avoids multiple inheritance of state/classes and instead uses interfaces to achieve multiple type inheritance.',
            ],
            [
                'part' => 'Object-Oriented Programming Principles',
                'text' => 'Which pillar of OOP allows a single message, interface, or method call to perform different behaviors depending on the underlying object type?',
                'options' => ['Polymorphism', 'Inheritance', 'Abstraction', 'Encapsulation'],
                'answer' => 0, // A
                'explanation' => 'Polymorphism (many forms) enables dynamic dispatch where different classes implement the same method in unique ways.',
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'In JDBC (`java.sql`), which object is returned by executing a `SELECT` query to store and iterate over tabular database rows?',
                'options' => ['Statement', 'StatementSets', 'ResultData', 'ResultSet'],
                'answer' => 3, // D
                'explanation' => '`ResultSet` maintains a cursor pointing to rows of data returned from a SQL query execution.',
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which category of JDBC driver is 100% Pure Java, known as a Thin Driver, and communicates directly with the database server using its proprietary native network protocol?',
                'options' => ['Type 4 Driver (Native-protocol pure Java driver)', 'Type 1 Driver (JDBC-ODBC Bridge)', 'Type 3 Driver (Network-protocol driver)', 'Type 2 Driver (Native-API driver)'],
                'answer' => 0, // A
                'explanation' => 'Type 4 drivers convert JDBC calls directly into vendor-specific database network protocols without client-side native libraries.',
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which of the following driver class name registrations is INCORRECTLY paired with its target database source?',
                'options' => [
                    'Class.forName("sun.jdbc.odbc.JdbcOdbcDriver") — Microsoft Access',
                    'Class.forName("com.cloudscape.core.JDBCDriver") — Cloudscape',
                    'Class.forName("com.mysql.jdbc.Driver") — Microsoft SQL Server',
                    'Class.forName("oracle.jdbc.driver.OracleDriver") — Oracle'
                ],
                'answer' => 2, // C
                'explanation' => '`com.mysql.jdbc.Driver` is for MySQL; Microsoft SQL Server uses `com.microsoft.sqlserver.jdbc.SQLServerDriver`.',
            ],
            [
                'part' => 'Java Database Connectivity (JDBC)',
                'text' => 'Which JDBC interface is used to execute precompiled SQL queries with parameterized placeholders (`?`) to optimize performance and prevent SQL Injection?',
                'options' => ['ResultSet', 'Statement', 'PreparedStatement', 'CallableStatement'],
                'answer' => 2, // C
                'explanation' => '`PreparedStatement` precompiles SQL statements on the database server for repeated efficient execution and secure parameter binding.',
            ],
            [
                'part' => 'Java Programming & Data Types',
                'text' => 'Which of the following is a primitive data type in Java?',
                'options' => ['Integer (Wrapper class)', 'Array', 'Class', 'List', 'None of the above (e.g. `int` is primitive, not `Integer`)'],
                'answer' => 4, // E
                'explanation' => 'Java primitive types include `byte`, `short`, `int`, `long`, `float`, `double`, `boolean`, `char`. `Integer`, `Array`, `Class`, and `List` are reference types.',
            ],
            [
                'part' => 'Java Class Lifecycle & Execution Order',
                'text' => 'What is the correct sequential order of initialization and execution when a Java class is loaded and instantiated?',
                'options' => [
                    'Class loaded → Default constructor → static variables → non-static variables',
                    'Main method → Class loaded → Parameterized constructor',
                    'Class loaded → static variables & static blocks → constructor → non-static instance variables & methods',
                    'Class loaded → Instance Variables → constructor → static methods'
                ],
                'answer' => 2, // C
                'explanation' => 'Class loading initializes static fields/blocks once, followed by instance fields, instance initializer blocks, and constructors upon object instantiation.',
            ],
            [
                'part' => 'Java Distributed Computing: RMI',
                'text' => 'Which Java tool utility was historically used to precompile remote interfaces and generate client Stub and server Skeleton communication classes?',
                'options' => ['javac', 'javamric', 'rmi', 'rmic (RMI Compiler)'],
                'answer' => 3, // D
                'explanation' => '`rmic` (Java RMI Compiler) generates stub and skeleton helper classes from remote implementation classes.',
            ],
            [
                'part' => 'Java Distributed Computing: RMI',
                'text' => 'Which statement is FALSE regarding the role of the Skeleton component in a Java Remote Method Invocation (RMI) architecture?',
                'options' => [
                    'It acts as the client-side proxy gateway directly invoked by client code',
                    'It unmarshals incoming parameters received over the network from the client stub',
                    'It invokes the actual method on the real remote server object',
                    'It marshals return values to transmit back to the client'
                ],
                'answer' => 0, // A
                'explanation' => 'The client-side proxy gateway is the Stub; the Skeleton resides on the server side to unmarshal requests and invoke server methods.',
            ],
            [
                'part' => 'Java GUI Programming (Swing/AWT)',
                'text' => 'In Java desktop GUI programming, which container component cannot exist as an independent top-level window and must be placed inside another window (like `JFrame`) to group controls?',
                'options' => ['Panel (`JPanel`)', 'Frame (`JFrame`)', 'Dialog (`JDialog`)', 'Window (`JWindow`)'],
                'answer' => 0, // A
                'explanation' => 'A `Panel` (`JPanel`) is an intermediate container used to organize UI components inside a top-level container like `JFrame`.',
            ],
            [
                'part' => 'Java GUI Programming (Swing)',
                'text' => 'Which Java code correctly instantiates a top-level graphical application window titled "Hello GUI"?',
                'options' => [
                    'new JFrame("Hello GUI");',
                    'JFrame frame = new JFrame("Hello GUI");',
                    'frame.setText("Hello GUI");',
                    'Both A and B are valid constructor calls'
                ],
                'answer' => 1, // B
                'explanation' => '`JFrame frame = new JFrame("Hello GUI");` instantiates a named top-level window variable ready for configuration and display.',
            ],
            [
                'part' => 'Java Distributed Computing: RMI',
                'text' => 'In classic Java RMI architecture, which server-side component acts as the receiver gateway that unmarshals incoming requests and writes return responses back across the network?',
                'options' => ['Remote Object', 'Stub', 'Skeleton', 'rmiregistry'],
                'answer' => 2, // C
                'explanation' => 'The Skeleton receives serialized method invocations from the client stub and delegates execution to the remote object.',
            ],
            [
                'part' => 'Mobile Operating Systems',
                'text' => 'Which mobile operating system was historically recognized for its enterprise mobile email integration with Microsoft Exchange, Lotus Domino, and Novell GroupWise via BES?',
                'options' => ['BlackBerry OS', 'Symbian OS', 'Harmony OS', 'Bada OS'],
                'answer' => 0, // A
                'explanation' => 'BlackBerry OS was renowned for corporate push email and security synchronization via BlackBerry Enterprise Server (BES).',
            ],
            [
                'part' => 'Android Application Development',
                'text' => 'Which automated build automation tool and domain-specific language (DSL) is standardly used by Android Studio to compile source code, resources, and dependencies into APK/AAB packages?',
                'options' => ['OpenGL', 'Android Runtime (ART)', 'Gradle', 'Manifest Merger'],
                'answer' => 2, // C
                'explanation' => 'Gradle is the official build system used in Android development to manage configurations, dependencies, and packaging.',
            ],
            [
                'part' => 'Mobile App Development Strategy',
                'text' => 'Which of the following activities belongs to internal project staffing and human resource management rather than defining a mobile app product market strategy?',
                'options' => [
                    'Determining target demographics and user audience',
                    'Conducting competitive landscape analysis',
                    'Establishing business aims, monetization, and key performance indicators (KPIs)',
                    'Identifying specific engineering talent and hiring developers for the initiative'
                ],
                'answer' => 3, // D
                'explanation' => 'Talent acquisition is an internal staffing/operational task, whereas audience targeting and competitive analysis define market strategy.',
            ],
            [
                'part' => 'Android Lifecycle Management',
                'text' => 'In the Android Activity Lifecycle, in which callback state does the activity come to the foreground, gain user input focus, and begin actively interacting with the user?',
                'options' => ['onCreate()', 'onResume()', 'onStart()', 'onPause()'],
                'answer' => 1, // B
                'explanation' => '`onResume()` is invoked when the activity enters the foreground, has focus, and is ready for user interaction.',
            ],
            [
                'part' => 'Android Core Components',
                'text' => 'Which primary Android application component is designed to perform long-running operations in the background without providing a user interface?',
                'options' => ['Service', 'Activity', 'Content Provider', 'Broadcast Receiver'],
                'answer' => 0, // A
                'explanation' => 'A `Service` runs in the background to handle long-running background tasks (e.g. music playback, network sync).',
            ],
            [
                'part' => 'Android Data Storage',
                'text' => 'Which Android lightweight storage mechanism is used to store and retrieve private primitive key-value pairs (such as user preferences and app settings)?',
                'options' => ['Room / SQLite Database', 'SharedPreferences', 'Internal File Storage', 'External SD Storage'],
                'answer' => 1, // B
                'explanation' => '`SharedPreferences` provides a framework to save and persist key-value pairs of primitive data.',
            ],
            [
                'part' => 'Android UI Event Handling',
                'text' => 'Which Android event listener interface handles user interactions where a user presses and holds a View for a sustained period of time?',
                'options' => ['View.OnTouchListener (`onTouch`)', 'View.OnFocusChangeListener', 'View.OnLongClickListener (`onLongClick`)', 'View.OnClickListener (`onClick`)'],
                'answer' => 2, // C
                'explanation' => '`OnLongClickListener.onLongClick()` is triggered when a user long-presses a UI view.',
            ],
            [
                'part' => 'IT Project Management & Project Selection',
                'text' => 'Which methods are standardly utilized by organizations when selecting and prioritizing IT projects?',
                'options' => [
                    'Aligning with broad enterprise strategic needs',
                    'Categorizing initiatives based on problems, opportunities, and directives',
                    'Multi-criteria weighted scoring models and financial NPV/ROI',
                    'All of the above methods'
                ],
                'answer' => 3, // D
                'explanation' => 'Project selection involves strategic alignment, classification, weighted scoring models, and financial valuation.',
            ],
            [
                'part' => 'IT Project Management Frameworks',
                'text' => 'Which of the following is a proven benefit of adopting a structured, formal Project Management methodology?',
                'options' => [
                    'Poorer control over financial and human resources',
                    'Improved customer relations, predictable delivery, and higher quality',
                    'Longer development schedules',
                    'Higher uncontrolled project costs'
                ],
                'answer' => 1, // B
                'explanation' => 'Formal project management improves communication, stakeholder satisfaction, resource utilization, and delivery reliability.',
            ],
            [
                'part' => 'IT Project Management Knowledge Areas',
                'text' => 'In the PMBOK Guide, Project Scope, Schedule, Cost, and Quality management constitute the Core Knowledge Areas, whereas Communications, Risk, and Procurement are classified as:',
                'options' => ['Facilitating Knowledge Areas', 'Core Triple Constraints', 'Baseline Elements', 'Strategic Drivers'],
                'answer' => 0, // A
                'explanation' => 'PMBOK historically classifies Scope, Time, Cost, and Quality as Core areas, and HR, Communication, Risk, and Procurement as Facilitating areas.',
            ],
            [
                'part' => 'Software Configuration Management',
                'text' => 'Comprehensive Software Configuration Management (SCM) encompasses which of the following activities?',
                'options' => [
                    'Configuration Identification (identifying products and baselines)',
                    'Configuration Change Control (evaluating and approving change requests)',
                    'Configuration Status Accounting and Configuration Auditing',
                    'All of the above activities'
                ],
                'answer' => 3, // D
                'explanation' => 'SCM spans configuration identification, change control, status accounting, and verification audits.',
            ],
            [
                'part' => 'IT Project Management: EVM',
                'text' => 'Which statement is FALSE regarding Earned Value Management (EVM) in project tracking?',
                'options' => [
                    'It integrates scope, schedule, and cost into a unified performance measurement baseline',
                    'It forecasts final estimate at completion (EAC) and schedule variance (SV)',
                    'It provides cost variance (CV = EV - AC) across project milestones',
                    'Having periodic, accurate actual cost and progress data is NOT necessary to compute EVM metrics'
                ],
                'answer' => 3, // D
                'explanation' => 'EVM strictly requires regular actual cost (AC) and earned value (EV) measurements to compute variances.',
            ],
            [
                'part' => 'Software Quality Management',
                'text' => 'Modern quality management philosophies (such as Deming, Juran, Six Sigma) emphasize which primary principle?',
                'options' => [
                    'Customer satisfaction, prevention over inspection, and continuous improvement',
                    'Relying strictly on end-of-line post-production inspection',
                    'Absolving executive management of quality responsibility',
                    'Prioritizing rapid delivery over defect reduction'
                ],
                'answer' => 0, // A
                'explanation' => 'Modern quality management prioritizes customer satisfaction, prevention over inspection, and management accountability.',
            ],
            [
                'part' => 'Software Quality Management',
                'text' => 'The project quality management process that audits quality requirements and results from quality control measurements to ensure appropriate standards are used is:',
                'options' => ['Quality Planning', 'Quality Assurance (QA)', 'Quality Control (QC)', 'Quality Testing'],
                'answer' => 1, // B
                'explanation' => 'Quality Assurance audits quality processes and performance to ensure the project adheres to quality standards.',
            ],
            [
                'part' => 'Operating Systems & Directory Services',
                'text' => 'Which hierarchical directory service database stores network objects (users, computers, groups, policies) across a Windows domain?',
                'options' => ['Windows Registry', 'Active Directory Domain Services (AD DS)', 'Domain Name System (DNS)', 'Local SAM Database'],
                'answer' => 1, // B
                'explanation' => 'Active Directory is a hierarchical database that authenticates and organizes network resources in Windows enterprise networks.',
            ],
            [
                'part' => 'Computer Networks & Network Layer',
                'text' => 'When interconnecting and routing packet traffic across different subnets and network boundaries, which Layer 3 protocol is utilized?',
                'options' => ['Border Gateway Protocol (BGP)', 'TCP', 'UDP', 'Internet Protocol (IP)'],
                'answer' => 3, // D
                'explanation' => 'The Internet Protocol (IP) provides logical addressing and routing across disparate network subnets.',
            ],
            [
                'part' => 'Network Security & Proxies',
                'text' => 'Which network gateway appliance is standardly deployed to monitor, filter, log, and restrict outbound employee internet browsing based on corporate security policies?',
                'options' => ['Virtual Private Network (VPN)', 'Reverse Proxy', 'Content Filtering Web Proxy (Forward Proxy)', 'Server Load Balancer'],
                'answer' => 2, // C
                'explanation' => 'Content filtering proxies inspect outbound web requests, block malicious URLs, and enforce browsing policies.',
            ],
            [
                'part' => 'System Administration & Remote Management',
                'text' => 'Which graphical administrative tool allows a systems engineer to remotely log in to Windows server desktops across remote branch offices over port 3389?',
                'options' => ['Remote Desktop Connection (RDP)', 'Virtual Private Network (VPN)', 'Telnet', 'FTP'],
                'answer' => 0, // A
                'explanation' => 'Remote Desktop Connection uses RDP to provide graphical remote console management of Windows servers.',
            ],
            [
                'part' => 'Network Security & Email Protocols',
                'text' => 'Which cryptographic transport security protocol is standardly used to encrypt email transmission channels (STARTTLS) across SMTP, POP3, and IMAP servers?',
                'options' => ['SMTP', 'POP3', 'IMAP', 'Transport Layer Security (TLS)'],
                'answer' => 3, // D
                'explanation' => 'TLS provides point-to-point cryptographic encryption for email transport protocols (e.g. SMTPS, IMAPS).',
            ],
            [
                'part' => 'Linux System Administration & Hardening',
                'text' => 'Which of the following practices is considered a hazardous security flaw rather than a Linux security hardening best practice?',
                'options' => [
                    'Regularly installing kernel updates and security patches',
                    'Disabling unnecessary network daemons and services',
                    'Running routine public-facing application processes with root superuser privileges',
                    'Enforcing strong passwords and SSH key authentication'
                ],
                'answer' => 2, // C
                'explanation' => 'Running services as `root` violates the Principle of Least Privilege and allows full compromise upon exploitation.',
            ],
            [
                'part' => 'Linux File Systems',
                'text' => 'Which journaling file system is the standard, mature default file system used for managing storage partitions on mainstream Linux distributions?',
                'options' => ['FAT32', 'NTFS', 'Ext4 (Fourth Extended File System)', 'HFS+'],
                'answer' => 2, // C
                'explanation' => 'Ext4 is the standard journaling file system in modern Linux environments.',
            ],
            [
                'part' => 'Database Systems & Table Constraints',
                'text' => 'Which statement is FALSE regarding relational database constraints and data types?',
                'options' => [
                    'The `DEFAULT` constraint specifies a fallback value when no explicit value is inserted',
                    'Constraints enforce domain, entity, and referential data integrity',
                    'It is perfectly valid to insert non-numeric alphanumeric text strings into an `INTEGER` data type column',
                    'The `NOT NULL` constraint prevents nulls from being stored'
                ],
                'answer' => 2, // C
                'explanation' => 'Inserting arbitrary text into an integer column violates domain integrity and causes a data type conversion error.',
            ],
            [
                'part' => 'Database Systems & Query Languages',
                'text' => 'Which statement is FALSE regarding relational query languages?',
                'options' => [
                    'Relational Algebra (procedural) and Relational Calculus (non-procedural) are mathematically equivalent in expressive power (Codd\'s Theorem)',
                    'In non-procedural query languages, users specify what data is required without detailing the step-by-step evaluation procedure',
                    'In procedural query languages, the user specifies the sequence of operations used to compute the result',
                    'In non-procedural query languages, users must explicitly specify both what data to retrieve and the exact physical step-by-step algorithms'
                ],
                'answer' => 3, // D
                'explanation' => 'Declarative/non-procedural languages (like SQL) specify *what* to retrieve, leaving *how* to the query optimizer.',
            ],
            [
                'part' => 'Database Systems & Schema Mapping',
                'text' => 'When converting an Entity-Relationship (ER) diagram to Relational Schemas in a 1:N (One-to-Many) relationship between entity A (1) and entity B (N):',
                'options' => [
                    'A new bridge table must always be created',
                    'The Primary Key from the "One" side (entity A) is posted as a Foreign Key attribute into the relation on the "Many" side (entity B)',
                    'All attributes are merged into a single unnormalized relation',
                    'The primary key of the "Many" side is posted into the "One" side'
                ],
                'answer' => 1, // B
                'explanation' => 'In a 1:N mapping, the primary key of the parent ("One" side) is placed as a foreign key in the child ("Many" side).',
            ],
            [
                'part' => 'Distributed Database Systems',
                'text' => 'If a banking transaction transfers 100 Birr from account A at Site 1 to account B located at Site 2, what type of distributed transaction is this?',
                'options' => ['Global Transaction', 'Parallel Transaction', 'Local Transaction', 'Nested Batch'],
                'answer' => 0, // A
                'explanation' => 'A global transaction accesses and updates data items located across multiple autonomous database sites.',
            ],
            [
                'part' => 'Distributed Database Architecture',
                'text' => 'A database cluster architecture where all independent CPU/memory processing nodes share access to a common central storage disk array is:',
                'options' => ['Shared Nothing Architecture', 'Massively Parallel Processing', 'Shared Disk Architecture', 'Multi-tenant Virtual Store'],
                'answer' => 2, // C
                'explanation' => 'In Shared Disk architectures (e.g. Oracle RAC), independent compute nodes access a shared storage subsystem.',
            ],
            [
                'part' => 'Multilevel Secure Databases',
                'text' => 'In Multilevel Secure (MLS) relational databases, the mechanism where multiple tuples can exist with the same apparent primary key but different attribute values for users at different security clearance levels is:',
                'options' => ['Filtering', 'Polyinstantiation', 'Fragmentation', 'Concurrency Control'],
                'answer' => 1, // B
                'explanation' => 'Polyinstantiation allows multiple versions of a record to coexist to prevent covert channel leaks across classification levels.',
            ],
            [
                'part' => 'Database Recovery Techniques',
                'text' => 'In database transaction logging and buffer cache management, the standard WAL (Write-Ahead Logging) recovery approach that permits uncommitted dirty buffer writes to disk before commit and does not require committed buffers to be immediately flushed is:',
                'options' => ['Steal / No-Force (requires both UNDO and REDO)', 'No-Steal / Force (requires neither UNDO nor REDO)', 'Force / Steal (requires only REDO)', 'No-Steal / No-Force (requires only UNDO)'],
                'answer' => 0, // A
                'explanation' => 'Steal allows flushing uncommitted pages (needing UNDO on abort); No-Force avoids synchronous flushing on commit (needing REDO on crash).',
            ],
            [
                'part' => 'Distributed Database Fragmentation',
                'text' => 'Which statement is TRUE regarding relational fragmentation in distributed database design?',
                'options' => [
                    'Vertical fragments are created by applying boolean predicates to restrict rows',
                    'Horizontal fragmentation projects columns across different sites',
                    'In vertical fragmentation, all fragment schemas must share a common candidate key (or primary key) to guarantee the Lossless Join reconstruction property',
                    'Disjointness is never required'
                ],
                'answer' => 2, // C
                'explanation' => 'Vertical fragmentation splits columns and requires the primary key in each fragment so the original table can be losslessly reconstructed via JOIN.',
            ],
            [
                'part' => 'Database Concurrency Control',
                'text' => 'Two operations $O_1$ and $O_2$ in a concurrent database schedule are in Conflict if and only if:',
                'options' => [
                    'They belong to different transactions',
                    'They access the exact same data item $X$',
                    'At least one of the operations is a write operation (`write_item(X)`)',
                    'All of the above conditions are satisfied'
                ],
                'answer' => 3, // D
                'explanation' => 'Conflict occurs between different transactions accessing the same item when at least one operation is a write.',
            ],
            [
                'part' => 'Information Security & Access Control',
                'text' => 'Which statement is FALSE regarding Mandatory Access Control (MAC)?',
                'options' => [
                    'MAC enforces security clearances and object classification labels',
                    'It is the strictest and most rigid access control model (used in military systems)',
                    'Security policies are enforced centrally by the operating system security kernel',
                    'Individual end users can freely alter and grant permissions on data objects without administrator intervention'
                ],
                'answer' => 3, // D
                'explanation' => 'In MAC, end users cannot modify permissions (unlike DAC); access is strictly governed by central security labels.',
            ],
            [
                'part' => 'Web Development & HTML Formatting',
                'text' => 'Which of the following HTML statements is structurally correct for rendering an unordered list?',
                'options' => [
                    'An unordered list begins with `<ol>` and ends with `</ol>`',
                    'An unordered list begins with `<ul>` and closes with `</ul>`, containing `<li>` items',
                    'Tables cannot contain table headers (`<th>`)',
                    'The `<TW>` tag is used for superscripts'
                ],
                'answer' => 1, // B
                'explanation' => 'Unordered bulleted lists in HTML are declared using `<ul>...</ul>` wrapping `<li>` list elements.',
            ],
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => 'All of the following statements about Transmission Control Protocol (TCP) are true EXCEPT:',
                'options' => [
                    'TCP establishes a reliable, connection-oriented, full-duplex stream between client and server',
                    'It guarantees end-to-end data integrity and ordered delivery via sequence numbers and acknowledgments',
                    'TCP inherently guarantees lower transmission latency and less overhead than UDP for real-time streaming',
                    'TCP incorporates congestion control and flow control mechanisms'
                ],
                'answer' => 2, // C
                'explanation' => 'TCP has higher latency and overhead than UDP due to the 3-way handshake, acknowledgments, and retransmission timers.',
            ],
            [
                'part' => 'Web Security & Cross-Site Scripting',
                'text' => 'Which of the following is NOT a recognized standard defense mechanism against Cross-Site Scripting (XSS) and code injection vulnerabilities?',
                'options' => [
                    'Attempting to encrypt raw HTML markup before rendering on the browser',
                    'Using digital TLS/SSL certificates to validate server domain authenticity',
                    'Context-aware output encoding and sanitizing user inputs before rendering',
                    'Setting `HttpOnly` and `Secure` flags on session cookies'
                ],
                'answer' => 0, // A
                'explanation' => 'Encrypting HTML on the client is invalid; XSS defense relies on input sanitization, output encoding, CSP, and `HttpOnly` cookies.',
            ],
            [
                'part' => 'Web Development & JavaScript Types',
                'text' => 'In JavaScript, which values represent primitive data types (immutable values with no object methods)?',
                'options' => ['`undefined` and `null`', '`boolean` and `number`', '`string` and `symbol`', 'All of the above are primitive types'],
                'answer' => 3, // D
                'explanation' => 'JavaScript primitives include Number, String, Boolean, Undefined, Null, BigInt, and Symbol.',
            ],
            [
                'part' => 'Web Development & Sessions/Cookies',
                'text' => 'Which statement is INCORRECT regarding sessions and cookies in web architecture?',
                'options' => [
                    'A session file is stored and embedded directly on the client user\'s computer hard drive',
                    'It is best practice to verify whether a cookie is set before accessing its key value',
                    '`session_destroy()` frees all data registered to the active session on the server',
                    'Cookies are transmitted in HTTP request headers'
                ],
                'answer' => 0, // A
                'explanation' => 'Session state data is stored securely on the web server; cookies are stored on the client machine.',
            ],
            [
                'part' => 'Web Development & HTML Elements',
                'text' => 'Which HTML fragment correctly formats the mathematical equation $a^2 = a \\cdot b^2 + c^2$ using standard HTML superscript tags?',
                'options' => [
                    '<p>a = a*b<sup>2</sup> + c<sup>2</sup></p>',
                    '<p>a<sup>2</sup> = a*b<sup>2</sup> + c<sup>2</sup></p>',
                    '<p>a<sub>2</sub> = a*b<sub>2</sub> + c<sub>2</sub></p>',
                    '<p>a<sup>2</sup> = a*<sup>b2</sup> + <sup>c2</sup></p>'
                ],
                'answer' => 1, // B
                'explanation' => '`<sup>2</sup>` correctly formats the exponent 2 as a superscript.',
            ],
            [
                'part' => 'Web Development & PHP Superglobals',
                'text' => 'In PHP web development, what is the nature and role of the `$_POST` superglobal?',
                'options' => [
                    'It is an associative array containing form parameters sent via HTTP POST',
                    'It is an auto-global PHP variable accessible in all scopes without `global`',
                    'It receives form variables sent inside the HTTP request body payload',
                    'All of the above statements are true'
                ],
                'answer' => 3, // D
                'explanation' => '`$_POST` is a built-in superglobal associative array holding form parameters submitted via HTTP POST.',
            ],
            [
                'part' => 'Web Development & State Management',
                'text' => 'Which web state management mechanism stores sensitive user session data securely on the web server rather than on the client\'s browser?',
                'options' => ['Session', 'Cookies', 'URL Query String', 'Hidden Form Fields'],
                'answer' => 0, // A
                'explanation' => 'Sessions maintain state data on the web server, associating it with the client via a unique session ID cookie.',
            ],
            [
                'part' => 'Web Protocols & Cookie Mechanics',
                'text' => 'Why does a web browser automatically transmit relevant domain cookies back to the web server with every subsequent HTTP request?',
                'options' => [
                    'Because HTTP is fundamentally stateless, and cookies allow the server to identify returning clients across requests',
                    'Because the client initiates all HTTP communication and the server cannot proactively poll client state',
                    'To enable session persistence, authentication state, and cart tracking',
                    'All of the above reasons'
                ],
                'answer' => 3, // D
                'explanation' => 'Stateless HTTP relies on browsers sending cookies in the `Cookie` request header to maintain state.',
            ],
            [
                'part' => 'PHP Database Extensions',
                'text' => 'Which of the following were NOT valid procedural functions in the legacy PHP MySQL extension (`ext/mysql`)?',
                'options' => ['`mysql_select_db` and `mysql_query`', '`mysql_connect` and `mysql_fetch_assoc`', '`mysql_post` and `mysql_fetch_data`', '`mysql_close`'],
                'answer' => 2, // C
                'explanation' => '`mysql_post` and `mysql_fetch_data` never existed in PHP; valid functions included `mysql_query` and `mysql_fetch_array`.',
            ],
            [
                'part' => 'Web Development & Server-Side Languages',
                'text' => 'Which open-source, server-side interpreted scripting language is widely embedded in HTML to build dynamic web applications?',
                'options' => ['PHP', 'XML', 'HTML', 'JSON'],
                'answer' => 0, // A
                'explanation' => 'PHP (Hypertext Preprocessor) is an interpreted server-side language designed for dynamic web development.',
            ],
            [
                'part' => 'PHP Syntax & Language Elements',
                'text' => 'In PHP programming syntax, symbols (such as `+`, `-`, `*`, `==`, `&&`) used to perform mathematical or logical operations on values are:',
                'options' => ['Functions', 'Variables', 'Keywords', 'Operators'],
                'answer' => 3, // D
                'explanation' => 'Operators perform operations on operand variables and literals.',
            ],
            [
                'part' => 'PHP File I/O Functions',
                'text' => 'Which built-in PHP function opens a file or URL and binds it to a file stream resource handle?',
                'options' => ['openfile()', 'fileOpen()', 'openf()', 'fopen()'],
                'answer' => 3, // D
                'explanation' => '`fopen($filename, $mode)` binds a named resource to an active file stream.',
            ],
            [
                'part' => 'Information Security & System Monitoring',
                'text' => 'A security administrator needs to continuously detect when core operating system system files or configuration binaries have been modified. What tool is required?',
                'options' => ['Event Logging daemon', 'Network Port Scanner', 'File System Integrity Monitoring (FIM) tool (e.g. AIDE, Tripwire)', 'Simple Log viewer'],
                'answer' => 2, // C
                'explanation' => 'File Integrity Monitoring (FIM) verifies file hashes against known baselines to detect unauthorized tampering.',
            ],
            [
                'part' => 'Network Security & TLS',
                'text' => 'When Transport Layer Security (TLS/HTTPS) secures web communications between client and server, what cryptographic algorithms are employed?',
                'options' => [
                    'Asymmetric public-key cryptography for key exchange/authentication, and symmetric ciphers with HMAC/SHA for confidentiality and integrity',
                    'Plaintext hashing with no keys',
                    'Monoalphabetic Caesar substitution',
                    'Only symmetric DES'
                ],
                'answer' => 0, // A
                'explanation' => 'TLS uses asymmetric cryptography for authentication/key exchange and high-speed symmetric ciphers with HMACs for bulk data encryption.',
            ],
            [
                'part' => 'Cryptography & Authentication',
                'text' => 'Using shared symmetric key encryption to provide origin authentication assumes which fundamental condition?',
                'options' => [
                    'The key is made publicly available to everyone',
                    'The message could have only been created by an entity possessing the confidential shared secret key',
                    'Only asymmetric RSA keys are used',
                    'No encryption is performed'
                ],
                'answer' => 1, // B
                'explanation' => 'If only the sender and recipient know the secret key, successfully decrypting valid ciphertext proves it was created by the key holder.',
            ],
            [
                'part' => 'Cybersecurity Terminology',
                'text' => 'A piece of software, script, or sequence of commands that takes active advantage of a security bug or vulnerability to cause unintended system behavior is an:',
                'options' => ['Threat', 'Attack Surface', 'Exploit', 'Vulnerability'],
                'answer' => 2, // C
                'explanation' => 'An exploit is code or a technique that leverages a vulnerability to compromise a target.',
            ],
            [
                'part' => 'Social Engineering & Cyber Attacks',
                'text' => 'An attacker sending fraudulent, deceptive emails pretending to be a legitimate provider to deceive a victim into providing account passwords is an example of:',
                'options' => ['Spamming', 'Port Scanning', 'Spoofing', 'Phishing'],
                'answer' => 3, // D
                'explanation' => 'Phishing uses deceptive lures to harvest credentials and sensitive personal information.',
            ],
            [
                'part' => 'Access Control Models',
                'text' => 'A formal security model that specifies access permissions for every subject on every protected object in a two-dimensional tabular grid is an:',
                'options' => ['Access Control Matrix (ACM)', 'Firewall Rulebook', 'Bell-LaPadula Model', 'Biba Model'],
                'answer' => 0, // A
                'explanation' => 'An Access Control Matrix defines rows for subjects and columns for objects, specifying exact access rights in each cell.',
            ],
            [
                'part' => 'Security Governance & Certification',
                'text' => 'In cybersecurity governance, Security Certification refers to:',
                'options' => [
                    'Buying an antivirus license online',
                    'The comprehensive formal evaluation of the technical and non-technical security features of an information system against security standards',
                    'Formatting all workstations quarterly',
                    'Writing code in Java only'
                ],
                'answer' => 1, // B
                'explanation' => 'Certification is the technical evaluation of security controls; Accreditation is the formal management authorization to operate.',
            ],
            [
                'part' => 'Computer Hardware: Memory',
                'text' => 'Which high-speed volatile semiconductor memory technology uses flip-flops, does not require periodic capacitive refreshing, and is used for CPU L1/L2/L3 Cache?',
                'options' => ['Dynamic RAM (DRAM)', 'Static RAM (SRAM)', 'Flash ROM', 'EEPROM'],
                'answer' => 1, // B
                'explanation' => 'Static RAM (SRAM) is faster and does not require periodic refresh cycles, making it the standard technology for CPU cache.',
            ],
            [
                'part' => 'Computer Hardware: Peripherals',
                'text' => 'A hardware expansion device that provides multiple desktop ports (monitors, keyboard, mouse, network) for a laptop through a single dock connection is a:',
                'options' => ['Printer', 'Docking Station', 'Power Inverter', 'Bridge'],
                'answer' => 1, // B
                'explanation' => 'A docking station connects a laptop to full desktop peripherals and power through a single interface.',
            ],
            [
                'part' => 'Hardware Maintenance & Safety',
                'text' => 'Which of the following is an INCORRECT and dangerous practice when performing computer hardware maintenance?',
                'options' => [
                    'Cleaning rubber rollers with isopropyl/denatured alcohol',
                    'Using foam swabs to clean between keyboard keys',
                    'Directly spraying or pouring liquid cleaning solutions onto active computer circuit boards',
                    'Powering off and disconnecting power cords before disassembling components'
                ],
                'answer' => 2, // C
                'explanation' => 'Never spray or pour liquids directly onto electronics; use damp lint-free cloths or specialized electronic cleaners.',
            ],
            [
                'part' => 'Operating Systems & Memory Management',
                'text' => 'An operating system memory management technique that uses secondary storage (e.g. swap space/pagefile on disk) to extend physical RAM capacity is:',
                'options' => ['Direct Memory Access', 'Virtual Memory (Paging)', 'ROM Shadowing', 'DMA Channeling'],
                'answer' => 1, // B
                'explanation' => 'Virtual memory maps virtual addresses to physical RAM and swaps inactive pages to disk.',
            ],
            [
                'part' => 'Computer Hardware: Power Supply',
                'text' => 'Which of the following is NOT a function of a computer Power Supply Unit (PSU)?',
                'options' => [
                    'Converting high-voltage AC mains power to low-voltage DC power',
                    'Distributing $+12\\text{V}$, $+5\\text{V}$, and $+3.3\\text{V}$ DC power to motherboard and components',
                    'Providing internal case airflow and cooling via an exhaust fan',
                    'Absorbing static electricity from the user\'s hands to prevent ESD'
                ],
                'answer' => 3, // D
                'explanation' => 'PSUs convert AC to DC and cool internals; ESD prevention requires antistatic wrist straps and mats.',
            ],
            [
                'part' => 'Computer Hardware: Storage Interfaces',
                'text' => 'How is electrical signal termination implemented on a parallel SCSI storage bus?',
                'options' => ['By setting an onboard drive jumper', 'By attaching an active physical terminator plug', 'By enabling software / host adapter termination', 'All of the above methods'],
                'answer' => 3, // D
                'explanation' => 'SCSI bus termination can be accomplished via internal jumpers, hardware terminator plugs, or auto-terminating controllers.',
            ],
            [
                'part' => 'Windows Operating System Architecture',
                'text' => 'The centralized hierarchical database in Windows that stores all hardware, software, user profile, driver, and application configuration settings is the:',
                'options' => ['Windows Registry', 'Windows Help Center', 'Control Panel Applet', 'System Recovery Log'],
                'answer' => 0, // A
                'explanation' => 'The Windows Registry contains low-level configuration settings for the OS kernel, drivers, services, and applications.',
            ],
            [
                'part' => 'Hardware Maintenance & Best Practices',
                'text' => 'Which of the following is a dangerous practice that can corrupt magnetic storage and permanently damage a mechanical Hard Disk Drive (HDD)?',
                'options' => [
                    'Wearing an antistatic wrist strap connected to earth ground',
                    'Using strongly magnetized screwdrivers near magnetic hard drive platters',
                    'Keeping documentation and taking notes during disassembly',
                    'Placing removed cards onto antistatic bags'
                ],
                'answer' => 1, // B
                'explanation' => 'Strong magnetic fields from magnetized tools can alter the magnetic domains on HDD platters and destroy data.',
            ],
            [
                'part' => 'Operating Systems & Printing Subsystem',
                'text' => 'A system software component that intercepts application print jobs, temporarily buffers them on secondary storage (spooling), and feeds them to the printer at device speed is a:',
                'options' => ['Primary Corona', 'Fuser Roller', 'Print Spooler', 'Print Writer'],
                'answer' => 2, // C
                'explanation' => 'The Print Spooler buffers print jobs on disk, freeing up applications while the physical printer processes pages.',
            ],
            [
                'part' => 'Hardware Diagnostics & BIOS POST',
                'text' => 'In a system equipped with a Phoenix BIOS, what component is suspected when the POST diagnostic generates the beep code sequence 1-3-4-3?',
                'options' => ['Keyboard controller', 'BIOS ROM failure', 'System Memory (RAM)', 'Video Display Adapter'],
                'answer' => 2, // C
                'explanation' => 'Phoenix BIOS 1-3-4-3 beep codes indicate a memory test or RAM row verification failure.',
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'Which pairing between an OSI layer/sublayer and its core functional responsibility is INCORRECT?',
                'options' => [
                    'Network Layer → Logical Addressing and Routing',
                    'Data Link Layer → Bit synchronization and electrical signaling (Belongs to Physical Layer)',
                    'Transport Layer → End-to-end process communication and reliability',
                    'Medium Access Control (MAC) Sublayer → Channel sharing and frame delimiting'
                ],
                'answer' => 1, // B
                'explanation' => 'Bit synchronization, clocking, and physical bit transmission are responsibilities of the Physical Layer (Layer 1).',
            ],
            [
                'part' => 'Computer Networks & Routing Tables',
                'text' => 'Given a router with routing entry for 180.70.65.128/25 out interface m0, which interface will handle a packet destined for IP address 180.70.65.130?',
                'options' => ['Interface m0', 'Interface m1', 'Interface m2', 'Interface m3'],
                'answer' => 0, // A
                'explanation' => '180.70.65.128/25 spans IP addresses 180.70.65.128 through 180.70.65.255, matching 180.70.65.130 out interface m0.',
            ],
            [
                'part' => 'Computer Networks & Transport Protocols',
                'text' => 'What are the respective standard Transport Layer protocols (TCP/UDP) used by Real-Time Streaming Audio, FTP File Transfer, DNS Queries, and SMTP Email?',
                'options' => [
                    'TCP, UDP, UDP, TCP',
                    'UDP, TCP, TCP, UDP',
                    'UDP (Real-time), TCP (FTP), UDP (DNS), TCP (SMTP)',
                    'TCP, UDP, TCP, UDP'
                ],
                'answer' => 2, // C
                'explanation' => 'Real-time media uses UDP; FTP uses TCP; standard DNS lookup uses UDP; email (SMTP) uses TCP.',
            ],
            [
                'part' => 'Computer Networks & Application Protocols',
                'text' => 'Which pair of standard application protocols can open multiple parallel TCP connections between the same client and server during a single session?',
                'options' => ['HTTP and TELNET', 'FTP and SMTP', 'HTTP and FTP', 'HTTP and SMTP'],
                'answer' => 2, // C
                'explanation' => 'HTTP opens parallel connections for page assets; FTP uses dual TCP connections (Control on port 21, Data on port 20).',
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => 'Given an IP address of 192.168.20.39 with subnet mask 255.255.255.240 (/28), what is the directed Broadcast Address for this subnet?',
                'options' => ['192.168.20.63', '192.168.20.47', '192.168.20.41', '192.168.20.64'],
                'answer' => 1, // B
                'explanation' => 'A /28 mask has block size $256 - 240 = 16$. The subnet containing .39 is 192.168.20.32/28 (Network: .32, Usable: .33-.46, Broadcast: .47).',
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => 'A company has Class C network 209.50.1.0/24 and requires subnets supporting at least 7 usable hosts each. Using the /28 mask (14 hosts/subnet), what is the Network Address of the second subnet?',
                'options' => ['209.50.1.16', '209.50.1.8', '209.50.1.32', '209.50.1.64'],
                'answer' => 0, // A
                'explanation' => 'With /28 (block size 16), the 1st subnet is 209.50.1.0/28, and the 2nd subnet is 209.50.1.16/28.',
            ],
            [
                'part' => 'Computer Networks & IP Subnetting',
                'text' => 'Computers A (10.105.1.113) and B (10.105.1.91) need to reside on the SAME subnet. Which subnet mask CANNOT be used because it places them into different subnets?',
                'options' => ['255.255.255.0 (/24)', '255.255.255.128 (/25)', '255.255.255.192 (/26)', '255.255.255.224 (/27)'],
                'answer' => 3, // D
                'explanation' => 'A /27 mask has block size 32. Subnet 64–95 contains .91, while subnet 96–127 contains .113, placing them in different networks.',
            ],
            [
                'part' => 'Computer Networks & OSI Model',
                'text' => 'Which OSI reference model layer is responsible for data format translation, character encoding conversions, compression, and cryptographic encryption/decryption?',
                'options' => ['Session Layer', 'Presentation Layer (Layer 6)', 'Transport Layer', 'Data Link Layer'],
                'answer' => 1, // B
                'explanation' => 'The Presentation Layer (Layer 6) handles syntax, formatting, data compression, and encryption.',
            ],
            [
                'part' => 'Computer Networks & Packet Forwarding',
                'text' => 'As an IP packet travels hop-by-hop across multiple routers towards its destination, which address fields in the frame header are continually rewritten at each hop?',
                'options' => [
                    'Source and Destination Data Link Layer (MAC / Layer 2) addresses',
                    'Source Network Layer (IP / Layer 3) address',
                    'Destination Network Layer (IP / Layer 3) address',
                    'Destination Transport Layer port number'
                ],
                'answer' => 0, // A
                'explanation' => 'Layer 2 MAC addresses change hop-by-hop as frames cross links, while Layer 3 IP addresses remain constant end-to-end.',
            ],
            [
                'part' => 'Computer Networks & Dynamic Routing',
                'text' => 'In dynamic routing protocol terminology, Network Convergence is defined as:',
                'options' => [
                    'The time required for routers to reboot',
                    'The time required for all routers across the internetwork to update their routing tables and reach a consistent, shared topology state after a change',
                    'The physical merging of copper and fiber cables',
                    'The time required to resolve DNS lookups'
                ],
                'answer' => 1, // B
                'explanation' => 'Convergence is the state where all routers agree on network topology and reachability after a topology modification.',
            ],
            [
                'part' => 'Computer Networks & Routing Protocols',
                'text' => "Consider statements about Link-State (e.g. OSPF) and Distance-Vector (e.g. RIP) routing protocols on large networks:\n[S1] Link-State protocols require higher computational/memory overhead.\n[S2] Distance-Vector avoids persistent loops, but Link-State does not.\n[S3] After topology changes, Link-State protocols converge significantly faster.\nWhich statements are TRUE?",
                'options' => ['S1, S2, and S3 are all true', 'S1, S2, and S3 are all false', 'S1 and S2 are true, but S3 is false', 'S1 and S3 are true, but S2 is false'],
                'answer' => 3, // D
                'explanation' => 'Link-state requires more CPU/RAM (S1) and converges faster (S3). S2 is false because Dijkstra\'s algorithm avoids persistent loops by having full topology graphs.',
            ],
            [
                'part' => 'Computer Networks & Routing Protocols',
                'text' => "Regarding RIP and OSPF in IPv4 networks:\nI: RIP uses distance-vector routing based on Bellman-Ford.\nII: RIP advertisement packets are sent over UDP (port 520).\nIII: OSPF packets are encapsulated inside TCP.\nIV: OSPF operation is based on link-state Dijkstra SPF algorithm.\nWhich statements are CORRECT?",
                'options' => ['I and IV only', 'I, II, and III only', 'I, II, and IV only', 'II, III, and IV only'],
                'answer' => 2, // C
                'explanation' => 'Statements I, II, and IV are correct. Statement III is false because OSPF packets run directly over IP (protocol number 89), not TCP.',
            ],
            [
                'part' => 'Algorithms & Graph Theory',
                'text' => 'In network shortest-path calculation, which graph algorithm computes the single-source shortest path tree on non-negative weighted graphs (used by OSPF)?',
                'options' => ['Dijkstra\'s Shortest Path Algorithm', 'Bellman-Ford Algorithm', 'Floyd-Warshall Algorithm', 'Kruskal\'s Minimum Spanning Tree'],
                'answer' => 0, // A
                'explanation' => 'Dijkstra\'s algorithm computes the shortest path tree from a single source node on weighted network graphs.',
            ],
            [
                'part' => 'Computer Networks & Infrastructure Sizing',
                'text' => 'A company has two IP subnets of 255.255.255.0 (/24), seven 48-port Layer 2 switches (336 ports total), and two router interfaces. Which network deployment scenario is supported?',
                'options' => [
                    '600 workstations in two broadcast domains',
                    'Up to 300 workstations, divided with approximately 150 workstations in each of the two broadcast domains',
                    '300 workstations in a single shared collision domain',
                    '1000 workstations with hub connections'
                ],
                'answer' => 1, // B
                'explanation' => 'Two /24 subnets accommodate up to 254 hosts each. 336 switch ports easily support ~300 workstations across two broadcast domains.',
            ],
            [
                'part' => 'Network Security & Cisco ACLs',
                'text' => 'Which Cisco extended Access Control List (ACL 100–199) command permits Telnet (TCP port 23) traffic from host 192.168.144.25 to the destination network 172.16.0.0/16?',
                'options' => [
                    'access-list 15 permit tcp 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 23',
                    'access-list 150 permit udp 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 23',
                    'access-list 150 permit tcp 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 21',
                    'access-list 150 permit tcp 192.168.144.25 0.0.0.0 172.16.0.0 0.0.255.255 eq 23'
                ],
                'answer' => 3, // D
                'explanation' => 'Extended IP ACLs use numbers 100–199, matching TCP protocol, host source, destination wildcard `0.0.255.255`, and port `eq 23`.',
            ],
            [
                'part' => 'Computer Networks & Interior Gateway Routing',
                'text' => 'Which statement accurately classifies the Interior Gateway Protocols (IGP) RIP and OSPF by their underlying routing algorithm type?',
                'options' => [
                    'RIP uses Distance Vector routing, and OSPF uses Link-State routing',
                    'OSPF uses Distance Vector routing, and RIP uses Link-State routing',
                    'Both RIP and OSPF use Link-State routing',
                    'Both RIP and OSPF use Distance Vector routing'
                ],
                'answer' => 0, // A
                'explanation' => 'RIP is a Distance Vector protocol (hop count metric); OSPF is a Link-State protocol (cost metric based on bandwidth).',
            ],
            [
                'part' => 'Computer Networks & Routing Algorithms',
                'text' => 'Which routing algorithm class continuously exchanges link-state advertisements (LSAs) and maintains a complete synchronized topological map of the entire network to calculate loop-free shortest paths?',
                'options' => ['Dijkstra-based Link-State Routing', 'Flooding', 'Distance Vector Routing', 'Static Path Selection'],
                'answer' => 0, // A
                'explanation' => 'Link-State routing algorithms flood LSAs and run Dijkstra\'s SPF algorithm against the complete synchronized topology database.',
            ],
            [
                'part' => 'Network Security & Cisco ACLs',
                'text' => 'To block all incoming ICMP ping echo requests originating from outside the corporate boundary router to internal subnet 200.15.24.0/24, which Cisco IOS ACL rule should be configured?',
                'options' => [
                    'Router(config)# access-list 100 deny tcp any 200.15.24.0 0.0.0.255 eq echo',
                    'Router(config)# access-list 100 deny icmp any 200.15.24.0 0.0.0.255 echo',
                    'Router(config)# access-list 1 deny icmp any 200.15.24.0 0.0.0.255',
                    'Router(config)# access-list 100 deny udp any 200.15.24.0 0.0.0.255'
                ],
                'answer' => 1, // B
                'explanation' => 'Extended ACL (e.g. 100) filtering protocol `icmp`, source `any`, destination subnet with inverse mask `0.0.0.255`, and message type `echo` blocks ICMP pings.',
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

