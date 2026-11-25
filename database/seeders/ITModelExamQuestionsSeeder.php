<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITModelExamQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        // The exams table uses exam_title + category_id (there are no
        // title/exam_category_id columns), and questions need created_by plus
        // an exam_questions pivot row to actually appear on the exam.
        $exam = Exam::updateOrCreate(
            ['exam_title' => '2015 Model Examination for IT 4th year'],
            [
                'category_id' => 2,
                'total_time' => 120,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $questions = [
            ['text' => 'Which one of the following is not true about SDLC?', 'options' => ['It is a conceptual model that describes the stages involves in system development.', 'It enables to create high quality software as quickly, safely and cost', 'It involves mostly 5-7 phases of stages.', 'None'], 'answer' => 3],
            ['text' => 'In which one of the following phase of SDLC, you meet customers or prospective customers, analyzing market requirements and features that are in demand. You also find out if there is a real need in the market for the software product you are trying to develop.', 'options' => ['Planning', 'Requirement Gathering', 'Analysis and design', 'Implementation'], 'answer' => 1],
            ['text' => 'Which one of the following is not true about UML?', 'options' => ['Is a graphical language for visualizing, specifying, constructing, and documenting the artifacts of a software-intensive system?', 'It offers a standard way to write a system\'s blueprints.', 'UML is a programming language used to model technical and graphical specification.', 'None'], 'answer' => 2],
            ['text' => 'Which one of the following diagram is used to analyze the system’s high-level requirements using actors and relationships?', 'options' => ['Activity diagram', 'Sequence diagram', 'Use case diagram', 'Class diagram'], 'answer' => 2],
            ['text' => 'Which one of the following UML diagrams is not behavioral diagram?', 'options' => ['Activity diagram', 'Sequence diagram', 'Use case diagram', 'Class diagram'], 'answer' => 3],
            ['text' => 'Which SDLC modeling technique arranges all the phases sequentially so that each new phases depend upon the outcome the previous phase and the system is ready only after the last phase is over?', 'options' => ['Agile', 'Waterfall', 'Spiral', 'Iterative'], 'answer' => 1],
            ['text' => 'Which one of the following modeling technique is a way of breaking down the software development of a large application into smaller pieces?', 'options' => ['Agile', 'Waterfall', 'Spiral', 'Iterative'], 'answer' => 0],
            ['text' => 'Which one the following is correctly matched according to the sections of a class in a class diagram?', 'options' => ['Upper section – class name', 'Middle section – methods name', 'Lower section – attributes name', 'ALL'], 'answer' => 3],
            ['text' => 'Which one of the following protocol is used for communicating over a network and designed explicitly as addressing protocol which divides any message into series of packets?', 'options' => ['HTTP', 'TCP/IP', 'FTP', 'DHCP'], 'answer' => 1],
            ['text' => 'Which one of the following is true about Static websites?', 'options' => ['Its web pages are coded in HTML, CSS and JavaScript.', 'Prebuilt content is same every time the page is loaded.', 'The content is only changed when someone publishes and updates the file.', 'all'], 'answer' => 1],
            ['text' => 'Which one of the following is not true about HTML?', 'options' => ['Stands for Hypertext Markup Language.', 'It’s a programming language.', 'HTML describes the structure of a web page semantically', 'HTML file must have an htm or html file extension.'], 'answer' => 1],
            ['text' => 'Which one of the following is the correct sequence of tags in the structure of html document?', 'options' => ['body, head, html, title', 'title, head, body, html', 'html, head, title, body', 'head, body, html, title'], 'answer' => 2],
            ['text' => 'Which of the following is the correct way to create a hyperlink in html?', 'options' => ['<a href = “second.html”>SECOND</a>', '<hyperlink href= “second.html”>SECOND</hyperlink>', '<a src= “second.html”>SECOND</a>', '<link = “second.html” name= “SECOND”>'], 'answer' => 0],
            ['text' => 'Which one the following is the correct about CSS syntax?', 'options' => ['Selector {property= “value”}', 'Selector {property: value;}', 'Selector “property=value”', 'Selector {property: value}'], 'answer' => 1],
            ['text' => 'Which of the following is the correct way to use external CSS in the html head section?', 'options' => ['<link rel="stylesheet" type="text/css" src=“mycss.css">', '<external rel="stylesheet" type="text/css" src=“mycss.css">', '<link rel="stylesheet" type="text/css" href=“mycss.css">', '<style rel="stylesheet" type="text/css" href=“mycss.css">'], 'answer' => 2],
            ['text' => 'Which of the following is the correct way to use external JavaScript code in the html head section?', 'options' => ['<script type="text/javascript" src="filename.js" ></script>', '<javaScript type="text/javascript" href= “filename.js”>', '<link src= “filename.js type="text/javascript"” >javaScript</link>', '<script type;text/javascript; , src:filename.js;></script>'], 'answer' => 0],
            ['text' => 'Which following program is run on a web server to generate dynamic web pages by creating a unique experience for each user?', 'options' => ['Client-side scripts', 'Server-side scripts', 'Front end scripts', 'Cascading scripts'], 'answer' => 1],
            ['text' => 'Which one of the following is not the functionalities of server-side scripts.', 'options' => ['Manage data in a database', 'Send and receive cookies', 'Encrypt and validate data', 'Build Application Programming Interfaces (APIs)'], 'answer' => 3],
            ['text' => 'Which one of the following is not true about PHP?', 'options' => ['PHP documents end with the extension .php.', 'A PHP document will output only HTML.', 'PHP stands for Hypertext Preprocessor.', 'It is a server-side scripting language that is embedded in HTML.'], 'answer' => 1],
            ['text' => 'Which of the following is the correct way of defining a variable in PHP?', 'options' => ['$var variable_name = value;', '$variable_name = value;', '$variable_name = value', '$variable name as value;'], 'answer' => 1],
            ['text' => 'Which one of the following is true about POST method?', 'options' => ['POST requests are cached', 'POST requests remain in the browser history', 'POST requests can be bookmarked', 'POST requests have restrictions on data length'], 'answer' => 3],
            ['text' => 'Which one of the following function is used to connect with MySQL database.', 'options' => ['mysqli_connect()', 'mysqli_close()', 'mysqli_error()', 'mysqli_db()'], 'answer' => 0],
            ['text' => 'Which one of the following is featuring of OOPS described the reusability of code?', 'options' => ['Abstraction', 'Encapsulation', 'Polymorphism', 'Inheritance'], 'answer' => 3],
            ['text' => 'Which of the following is not true about OOP concept?', 'options' => ['Encapsulation', 'Polymorphism', 'Exception', 'Abstraction'], 'answer' => 2],
            ['text' => 'Which of the following definition best describes the concept of polymorphism?', 'options' => ['It is the ability to process the many messages and data in one way', 'It is the ability to process the undefined messages or data in at least one way', 'It is the ability to process the message or data in more than one form', 'It is the ability to process the message or data in only one form'], 'answer' => 2],
            ['text' => 'Which one of the following is not true about Object-Oriented programming paradigm?', 'options' => ['Allows the programmer to represent real-world scenarios using objects.', 'Objects communicate with each other by passing messages.', 'There are access specifiers in OOP.', 'It follows “Bottom-Up Approach”'], 'answer' => 3],
            ['text' => 'Which of the following declaration of for loop statements is not valid?', 'options' => ['for ( int i = 99; i >= 0; i / 9 )', 'for ( int i = 7; i <= 77; i += 7 )', 'for ( int i = 20; i >= 2; - -i )', 'for ( int i = 2; i <= 20; i = 2* i )'], 'answer' => 0],
            ['text' => 'What will be the output of the following program? int values[ ] = {1,2,3,4,5,6,7,8,9,10}; for(int i=0;i< Y; ++i) System.out.println(values[i]);', 'options' => ['1', '12345678910', '10', 'error'], 'answer' => 3],
            ['text' => 'Which one of the following is bytecode in java?', 'options' => ['Code generated by java compiler', 'Block of codes written in java class', 'Extension of java code', 'Name of a library that contain bytes'], 'answer' => 0],
            ['text' => 'Which one of the following is a template for creating different objects?', 'options' => ['Array', 'Class', 'Method', 'Interface'], 'answer' => 1],
            ['text' => 'Which one of the following is true about Rapid Application Development (RAD)?', 'options' => ['Uses minimal planning in favor of rapid prototyping', 'Is a methodology that focuses on developing applications rapidly through frequent iterations and continuous feedback', 'Provides Prototyping and early, reiterative user testing of designs', 'It reduced development time', 'All'], 'answer' => 4],
            ['text' => 'Which one of the following is not true about .NET?', 'options' => ['Is a software framework which is designed and developed by Microsoft.', 'It’s a programming language', '.NET Framework supports more than 60 programming languages', 'Consists of developer tools, programming languages, and libraries to build desktop and web applications.'], 'answer' => 1],
            ['text' => 'Which one of the following is the runtime environment that manages and executes the code written in any .NET programming language.', 'options' => ['Common language runtime', 'Framework Class Library', 'Base class library', '.ADO'], 'answer' => 0],
            ['text' => 'The CLR compiles the source code of applications developed using .NET compliant languages into _____.', 'options' => ['Source code', 'MSIL', 'Bytecode', 'Machine code'], 'answer' => 1],
            ['text' => 'Every code written in C# have the extension of____.', 'options' => ['.cpp', '.cc', '.cs', '.c#'], 'answer' => 2],
            ['text' => 'Which one the following is not element of GUI in event-driven programming?', 'options' => ['Button', 'Dialog boxes', 'Event', 'Menu'], 'answer' => 2],
            ['text' => 'What is the outcome of the following configuring the router? R1(config)#line vty 0 4 R1(config)#password checkit R1(config)#login', 'options' => ['Creating local user account for logging into a router or switch', 'Requires checkit to be entered before configuration can be saved', 'Set the password to be used for connecting to this router via telnet', 'Assure that the password is entered before entering user EXEC mode'], 'answer' => 2],
            ['text' => 'Where the start-up configuration does is stored when configuring switch or router?', 'options' => ['Startup config.txt', 'DRAM', 'NVRAM', 'ROM'], 'answer' => 2],
            ['text' => 'The default administrative distance of RIP’S is equal to', 'options' => ['15', '128', '120', '30'], 'answer' => 2],
            ['text' => 'Which one of the following command used to display RIP routing updates?', 'options' => ['Debug ip rip', 'Show ip rip', 'en ip rip', 'exit ip rip'], 'answer' => 0],
            ['text' => 'A router with a valid operating system contains a configuration file stored in NVRAM. The configuration file has an enable secret password but no console password. When the router boots up, which mode will display?', 'options' => ['global configuration mode', 'setup mode', 'Oprivileged EXEC mode', 'user EXEC mode'], 'answer' => 3],
            ['text' => 'Which command is used to encrypt all passwords in a router configuration file?', 'options' => ['Router_A (config)# enable secret <password>', 'Router_A (config)# service password-encryption', 'Router_A (config)# enable password <password>', 'Router_A (config)# encrypt password'], 'answer' => 1],
            ['text' => 'Why it is difficult to routing loops to occur in the network in the link-state routing?', 'options' => ['Routers use to hold down times to prevent routing loops.', 'Each router builds complete and synchronized views of the networking', 'E ach router builds a simple view of the network based on hop count.', 'Routers flood the network with LSAs to discover routing loops'], 'answer' => 1],
            ['text' => 'Which one of the following statement is true about VLAN configuration?', 'options' => ['The switch must be in the VTP server or Transparent mode before you can configure a VLAN', 'The switch must be in the config-vlan mode before you configure an extended Vlan', 'Dynamic inter-VLAN routing is supported on the VLAN2 through VLAN 4064', 'Aswitch in VTP transparent mode save the VLAN database to the running configuration only.'], 'answer' => 3],
            ['text' => 'Which one of the following is a relational database technology that’s used most often when the developer requires an embedded database in a small android application system?', 'options' => ['SQLAppLite', 'MySqlite', 'SQLite', 'ODBLite'], 'answer' => 2],
            ['text' => 'Which one of the following is an expression in an android app’s manifest file that specifies the type of intents that the component would like to receive?', 'options' => ['bindService', 'Intent filter', 'Intent Service', 'StartActivity'], 'answer' => 1],
            ['text' => 'SQLiteOpenHelper class provides the functionality to create a database and calls a function that can be overridden by the derived class and its constructor accepts all the following arguments Except.', 'options' => ['Version', 'Context', 'Factory', 'Name', 'Service'], 'answer' => 4],
            ['text' => 'If the service is designed with a client-server interface, you can bind to the service from another component by passing an Intent to ______________.', 'options' => ['startService()', 'bindService()', 'startActivity()', 'onActivityResult()'], 'answer' => 1],
            ['text' => 'Which one of the following is asynchronous messages which allow application components to request functionality from other Android components and allows you to interact with components from the same applications as well as with components contributed by other applications.', 'options' => ['Service', 'Activity', 'Intent', 'SQLite Database'], 'answer' => 2],
            ['text' => 'Which one of the following is a core android library that provides applications with access to standard operating system services including messages, system services and inter-process communication?', 'options' => ['android.content', 'android.os', 'android.app', 'database'], 'answer' => 1],
            ['text' => 'Which one of the following is the component of the android application help to play music in the background while the user is in a different application?', 'options' => ['Activities', 'Content Providers', 'Fragments', 'services', 'Broadcast Receivers'], 'answer' => 3],
            ['text' => 'Which one of the following software is not categorized into mobile operating system?', 'options' => ['Android OS', 'Apple OS', 'iOS', 'windows OS', 'Symbian OS'], 'answer' => 1],
            ['text' => 'Which one of the following is not android application framework?', 'options' => ['SGL,SQLite,surface manager, SSL,freeType,LibWebCore', 'USB Driver, camera Driver, display Driver,wifi Driver, Bluetooth Driver', 'Package Driver, content provider, Window Manager, Location Driver', 'Email, Calander, media player, camera, alarm, calculator'], 'answer' => 1],
            ['text' => 'Which one of the following is not true about the bootstrap?', 'options' => ['It is a small program that located on the BIOS chip, which resides on the system board.', 'Program that must be loaded into the Random Access Memory of the computer for the Operating system to run.', 'Used to test the computer hardware and to locate the operating system into RAM', 'Small program that it launches, when a computer is first turned on.', 'all', 'none of above'], 'answer' => 4],
            ['text' => 'Which one of the following can be taken as source of Electromagnetic Interference?', 'options' => ['Human body', 'climate', 'Natural event', 'all'], 'answer' => 3],
            ['text' => 'Power Protection Devices that constantly supplies power to the computer during blackouts & brownouts and Gives the user of the computer enough time to safely shutdown the computer.', 'options' => ['Uninterruptible Power Supply', 'surge suppressor', 'Standby Power Supply', 'ALL'], 'answer' => 0],
            ['text' => 'Which one of the following is odd from other?', 'options' => ['Review security, software, and driver updates.', 'Update virus definition files.', 'Scan for viruses and spyware.', 'Remove unwanted programs.', 'Repair or replace any components that show signs of excess wear'], 'answer' => 4],
            ['text' => 'Which one of the following correct about troubleshooting process', 'options' => ['Establish a theory of probable cause ->Identify the problem->test the theory to determine cause->Establish a plan of action to resolve the problem and implement the solution-> verify full system functionality->document funding.', 'Establish a theory of probable cause->Identify the problem-> test the theory to determine cause ->verify full system functionality-> Establish a plan of action to resolve the problem and implement the solution-> document funding.', 'Identify the problem-> Establish a theory of probable cause->test the theory to determine cause-> Establish a plan of action to resolve the problem and implement the solution->verify full system functionality->document funding.', 'Identify the problem->Establish a plan of action to resolve the problem and implement the solution-> Establish a theory of probable cause ->test the theory to determine cause->verify full system functionality->document funding.'], 'answer' => 2],
            ['text' => 'Which one of the following is not cause the CPU to go fail?', 'options' => ['High voltage spike', 'Age', 'Voltage regulator', 'overclocking'], 'answer' => 2],
            ['text' => 'Which one of the following is functions of Primary Memory:', 'options' => ['It holds the OS instructions while the computer is booting.', 'It temporarily holds the input instructions from the input devices while the data is being input and processed.', 'It stores the results temporarily until it is transferred to the respective output devices.', 'All of the above'], 'answer' => 3],
            ['text' => 'Which one of the following is the require consideration when upgrading RAM module?', 'options' => ['How much RAM does the system currently have?', 'How much RAM can the system use?', 'Which type and speed of RAM does the system have?', 'All of the above.'], 'answer' => 3],
            ['text' => 'All of the following are importance of Multiple Partitions of disk except', 'options' => ['Install more than one OS on your hard disk;', 'Make the most efficient use of your available disk space;', 'Physically separate disk so that it is easy to find files and back up data.', 'Make your files as secure as possible;'], 'answer' => 3],
            ['text' => 'Which one of the following not functions of file system', 'options' => ['Fetch instruction for execution may need operands from memory.', 'tracking allocated and free space,', 'maintaining directories and file names,', 'Tracking where each file is physically stored on the disk.', 'None of the above'], 'answer' => 0],
            ['text' => 'Which one of the following keys are used to establish a relationship between two tables? (Choose two.)', 'options' => ['candidate', 'foreign', 'super key', 'local', 'primary'], 'answer' => 1],
            ['text' => 'Which one of the following is characteristics of file based data management system?', 'options' => ['Decentralized', 'Each program defines and manages its own data.', 'Redundancy of data', 'Doesn’t use programming language', 'All are correct except D'], 'answer' => 4],
            ['text' => 'Which one of the following is DBMS facility which helps the database administrator to control the database access and usage?', 'options' => ['Data manipulation language', 'Data definition language', 'Data control language', 'Data dictionary'], 'answer' => 2],
            ['text' => 'Which one of the following is correctly matched?', 'options' => ['Conceptual design-> description of the data, data type, relationship between data and constraints on the data', 'Logical design -> with selected data model', 'Physical design -> internal storage and file structure will be considered', 'None'], 'answer' => 0],
            ['text' => 'Which of the following is correctly describes the meaning of terminology associated?', 'options' => ['Network data model – relationship between parent and child is one-to-many', 'Hierarchical data model - relationship between parent and child is one-to-many', 'Relational data model - Stores information or data in the form of tables', 'B and C are correct'], 'answer' => 3],
            ['text' => 'Which of the following is not advantage of normalization in logical design of database', 'options' => ['Increasing access speed', 'Avoiding duplicate data', 'Minimize insert, update and delete anomalies', 'All are correct'], 'answer' => 0],
            ['text' => 'Which one of the following attribute type can get its value by calculating from other attributes?', 'options' => ['Composite', 'Derived', 'Simple', 'Multi-valued'], 'answer' => 1],
            ['text' => 'If A and B are attributes in table R, the expression A-> B shows ______', 'options' => ['If we know A then we know B', 'If we know B then we know A', 'A is functionally dependent on B', 'B is functionally dependent on A', 'A and D are correct'], 'answer' => 4],
            ['text' => 'Which one of the following does not causes conflict?', 'options' => ['read(Q),read(Q).', 'read(Q),write(Q).', 'write(Q),read(Q).', 'write(Q),write(Q).'], 'answer' => 0],
            ];

        // questions.topic_id is a required FK.
        $topicId = DB::table('topics')->min('id');
        if (!$topicId) {
            $this->command->error('No topics found - questions.topic_id is a required foreign key.');
            return;
        }

        DB::beginTransaction();
        try {
            // Idempotent: clear previous seed of this exam before re-inserting,
            // so re-running never duplicates questions.
            $oldQuestionIds = DB::table('exam_questions')->where('exam_id', $exam->id)->pluck('question_id');
            DB::table('exam_questions')->where('exam_id', $exam->id)->delete();
            DB::table('questions')->whereIn('id', $oldQuestionIds)->delete();

            $order = 1;
            $labels = ['a', 'b', 'c', 'd'];
            foreach ($questions as $q) {
                $qId = DB::table('questions')->insertGetId([
                    'topic_id' => $topicId,
                    'question_text' => $q['text'],
                    'question_type' => 'multiple_choice',
                    'points' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($q['options'] as $i => $optText) {
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_label' => $labels[$i] ?? null,
                        'option_text' => $optText,
                        'is_correct' => ($i === $q['answer']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // exam_questions pivot is what the exam engine reads - without
                // it the exam would serve zero questions at runtime.
                DB::table('exam_questions')->insert([
                    'exam_id' => $exam->id,
                    'question_id' => $qId,
                    'order_number' => $order++,
                ]);
            }

            DB::commit();
            $this->command->info('Seeded ' . count($questions) . ' questions for exam #' . $exam->id . '.');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
