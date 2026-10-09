<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EthiopianUniversityITExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Information Technology%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%IT%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Computer Science%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'ETHIOPIAN-IT-EXIT';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'Ethiopian University IT Exit Exam',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courseId = $course->id;
        }

        if ($deptId) {
            DB::table('course_department')->updateOrInsert(
                ['course_id' => $courseId, 'department_id' => $deptId],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $examTitle = 'Ethiopian University IT Exit Exam';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10080, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'Ethiopian University IT Exit Exam — complete questions with explanations covering databases, networking, programming (PHP, VB, Java, Kotlin), security, OOP, project management, and hardware.',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $existingQuestionIds = DB::table('exam_questions')->where('exam_id', $examId)->pluck('question_id');
        DB::table('exam_questions')->where('exam_id', $examId)->delete();
        if ($existingQuestionIds->isNotEmpty()) {
            DB::table('question_options')->whereIn('question_id', $existingQuestionIds)->delete();
            DB::table('questions')->whereIn('id', $existingQuestionIds)->delete();
        }

        $make = static function (string $text, string $answer, string $explanation, string $bloom, array $choices): array {
            $options = [];
            $labels = ['a', 'b', 'c', 'd', 'e', 'f'];
            foreach ($choices as $i => $choice) {
                $options[] = [
                    'option_label' => strtoupper($labels[$i] ?? chr(97 + $i)),
                    'option_text' => $choice,
                    'is_correct' => (strtoupper($labels[$i] ?? chr(97 + $i))) === strtoupper($answer) ? 1 : 0,
                ];
            }

            return [
                'question_text' => $text,
                'answer' => strtoupper($answer),
                'explanation' => $explanation,
                'bloom_level' => $bloom,
                'options' => $options,
            ];
        };

        $questions = [
            $make(
                'For an Entity set Citizen, an attribute name Address consists of Street-number, City, and Region. Such an attribute in a database is known as:',
                'C',
                'A composite attribute can be divided into smaller sub-parts with independent meanings. Address consisting of Street-number, City, and Region is a classic example.',
                'remember',
                ['Derived Attribute', 'Complex Attribute', 'Composite Attribute', 'Multi-Valued Attribute']
            ),
            $make(
                'Which of the following video connectors has an analog variety and a digital variety?',
                'A',
                'DVI was designed to support both analog and digital signals. It has three variants: DVI-A (analog only), DVI-D (digital only), and DVI-I (integrated, supporting both analog and digital).',
                'remember',
                ['DVI', 'VGA', 'DisplayPort', 'HDMI']
            ),
            $make(
                'What is the most common reason for an unexpected reboot?',
                'A',
                'Overheating causes the system to shut down abruptly to protect hardware. While memory leaks, RFI, and ESD can cause issues, overheating is the most common trigger for unexpected reboots.',
                'understand',
                ['Overheating', 'Memory leak', 'RFI', 'ESD damage']
            ),
            $make(
                'What conclusions can you draw about the interface of node from the following exhibit? Switch#sh interfaces FastEthernet 1/1 shows "FastEthernet1/1 is up, line protocol is up" with zero input errors and zero CRC errors.',
                'A',
                'The output shows "FastEthernet1/1 is up, line protocol is up"—both the physical layer and data link layer are operational. Zero input errors, zero CRC errors, and zero collisions confirm healthy operation.',
                'analyze',
                [
                    'The interface is operating nominally',
                    'The interface is shut down',
                    'The interface is negotiated at half-duplex',
                    'The cable is disconnected for the node',
                ]
            ),
            $make(
                'The output of the following PHP code will be: $user = array("Apple", "Banana", "Mango", "Orange"); for ($x = 0; $x < count($user); $x++) { if ($user[$x] == "Mango") continue; printf($user[$x]); }',
                'A',
                'The `continue` statement skips "Mango" and proceeds to the next iteration. The output concatenates all array elements except "Mango".',
                'apply',
                ['AppleBananaOrange', 'AppleBanana', 'Mango', 'Mango Orange']
            ),
            $make(
                'The ______ property of a text box control is:',
                'A',
                'The `PasswordChar` property in Visual Basic text box controls masks typed characters with a placeholder (typically *). This is the standard property for password fields.',
                'remember',
                ['Password char', 'Text', 'Multiline', 'Enable']
            ),
            $make(
                '______ is a method of scheduling that considers limited resources when creating a project schedule and includes buffers to protect the project completion date.',
                'A',
                'Critical Chain Scheduling accounts for limited resources (resource dependencies) and adds buffers (project and feeder buffers) to protect the project completion date.',
                'remember',
                ['Critical chain scheduling', 'Parkinson\'s Law', 'Critical path analysis', 'Scrum']
            ),
            $make(
                'To view the MAC address table, which command can be used?',
                'C',
                'This is the correct Cisco IOS command syntax to view the MAC address table on a switch.',
                'remember',
                ['S1#show cam table', 'S1#show mac table', 'S1#show mac address-table', 'S1#show mac']
            ),
            $make(
                'Which of the following is a valid Visual Basic conditional statement?',
                'B',
                'Visual Basic requires both comparison expressions to be complete. Parentheses are recommended for clarity. Option a is incomplete, c has invalid syntax, and d chains comparisons improperly.',
                'remember',
                ['2 < n Or 5', '(2 < n) Or (n < 5)', '2 < n Or < 5', '2 < n < 5']
            ),
            $make(
                'It\'s possible to have several methods with the same name that each operate on different arguments. This feature is called method:',
                'C',
                'Method overloading allows multiple methods with the same name but different parameter lists (different arguments) within the same class.',
                'remember',
                ['activation', 'overflow', 'overloading', 'expression']
            ),
            $make(
                'By applying permutation (53421) and substitution by 3 characters away, "LETUSMEETENTOTO" becomes:',
                'B',
                'First apply the permutation pattern (53421) to rearrange characters, then apply a Caesar cipher shift of 3 characters forward.',
                'apply',
                ['OTOTNETEEMSUTEL', 'QWWRRPHWHHOHXWV', 'VWXHOHHWHPRRWWQ', 'STUELEETEMOOTIN']
            ),
            $make(
                'Data downloaded to devices is done by:',
                'A',
                'In Android, Broadcast Receivers are components that respond to system-wide or application-specific broadcast messages, enabling data/event delivery to apps.',
                'remember',
                ['Broadcast Receivers', 'File', 'Event', 'Fragment']
            ),
            $make(
                'Which of the following statements is wrong about information security?',
                'D',
                'The goal of information security is to manage risk to an acceptable level, not necessarily "reduce" it. Option c is also questionable as password crack is an attack, not a threat.',
                'analyze',
                [
                    'Worms replicate or clone themselves through infection',
                    'Worms and viruses also characterize a threat',
                    'Password crack is a threat as malicious code is an attack',
                    'The goal of information security is to reduce risk',
                ]
            ),
            $make(
                'Select the ultimate goal of risk identification:',
                'A',
                'Risk identification\'s ultimate goal is to understand what assets exist, their value, and prioritize protection efforts based on criticality.',
                'understand',
                ['Classify and prioritize assets', 'Specify assets vulnerability to the threat', 'Identify and prioritize assets', 'Identify and inventory assets']
            ),
            $make(
                'Which fiber optic standard utilizes a 50 micron core?',
                'B',
                'Multi-mode fiber typically uses either 50-micron or 62.5-micron core sizes. Single-mode uses a much smaller core (around 9 microns).',
                'remember',
                ['STP', 'Multi-mode', 'Single-mode', 'UTP']
            ),
            $make(
                'Which of these two characteristics of object-oriented programming are the same?',
                'A',
                'Encapsulation and Abstraction are related but not the same. Encapsulation hides implementation details; Abstraction focuses on essential features. They are distinct concepts. However, among the options, this is the closest pair.',
                'understand',
                [
                    'Encapsulation and Abstraction',
                    'Encapsulation and Polymorphism features are the same',
                    'Inheritance and Encapsulation features are the same',
                    'Abstraction and Polymorphism features are the same',
                ]
            ),
            $make(
                'Which one of the following models is not used for improving quality in software development and project management?',
                'C',
                'MBTI is a personality assessment tool, not a software development or project management quality model. CMMI, SQFD, and PMMM are quality improvement frameworks.',
                'remember',
                [
                    'Capability Maturity Model Integration',
                    'Software Quality Function Deployment',
                    'Myers-Briggs Type Indicator',
                    'Project management maturity models',
                ]
            ),
            $make(
                '______ is a diagram used to trace the execution of a scenario in the same context.',
                'A',
                'Interaction diagrams (including sequence and communication diagrams) trace the execution of a scenario, showing how objects interact over time.',
                'remember',
                ['Interaction diagram', 'Data flow diagram', 'Class Diagram', 'Visibility diagram']
            ),
            $make(
                'A mapping cardinality where an entity in A is associated with at most one entity in B, and an entity in B is associated with any number (zero or more) of entities in A:',
                'C',
                'Entity in B can be associated with many entities in A, but each entity in A relates to at most one entity in B. This is a one-to-many relationship from B to A.',
                'understand',
                ['MANY to MANY', 'MANY TO ONE', 'ONE TO MANY', 'ONE TO ONE']
            ),
            $make(
                'What annotation is valid in the place of ? mark in the fragment of code shown below? interface Test { ? ("SELECT * FROM test WHERE id=(id)") suspend fun getTest(id: UUID): Test }',
                'C',
                'In Room (Android\'s ORM library for Kotlin), `@Query` is used for custom SQL queries, including SELECT statements with parameters.',
                'remember',
                ['@Insert', '@Update', '@Query', '@Select']
            ),
            $make(
                'You can use the ______ modifier to prevent the data and methods from being accessed by non-subclasses in a different package.',
                'B',
                'The `protected` modifier allows access within the same package and by subclasses in different packages. It balances encapsulation with inheritance.',
                'remember',
                ['Final', 'Protected', 'Super', 'Public']
            ),
            $make(
                'If the query DROP DATABASE Student is executed on the database without the appropriate authorization, what type of threat does it cause?',
                'A',
                'Dropping a database without authorization destroys data, leading to loss of data integrity and availability. This is primarily an integrity threat.',
                'understand',
                ['Loss of integrity', 'Loss of accountability', 'Loss of Authorization', 'Loss of confidentiality']
            ),
            $make(
                'Based on object-oriented application, which one of the following is a part of the notation used to show the allocation of processes to processors in the physical design of a system?',
                'D',
                'Process architecture notation in object-oriented physical design shows how processes are allocated to processors in a distributed or concurrent system.',
                'remember',
                ['real-time process', 'process diagram', 'reactive process', 'process architecture']
            ),
            $make(
                '______ is a project management methodology that uses an iterative software development process that focuses on team productivity and delivers software best practices to all team members.',
                'B',
                'RUP is an iterative software development methodology that emphasizes team productivity, best practices, and disciplined project management.',
                'remember',
                [
                    'Theory of Constraints (TOC)',
                    'Rational Unified Process (RUP) framework',
                    'Tracking Gantt chart',
                    'Requirements traceability matrix (RTM)',
                ]
            ),
            $make(
                'What effect does a host\'s wrong default gateway configuration have on communications?',
                'B',
                'A wrong default gateway means the host cannot route traffic to other networks. Local network communication still works because it uses ARP and direct delivery.',
                'understand',
                [
                    'On the local network, the host is unable to exchange messages',
                    'The host is able to connect with hosts on its local network, but not with hosts on other networks',
                    'No effect is felt on communication',
                    'The host is able to communicate with hosts on distant networks, but not with hosts on the local network',
                ]
            ),
            $make(
                'If your college prohibits using any anti-virus program in your personal computers (or laptops) other than the one they provide in order to use the college\'s local network, what type of policy is this?',
                'A',
                'This policy addresses a specific security issue (anti-virus software requirement for network access). System-specific policies focus on specific systems; general policies are broader.',
                'understand',
                ['Issue-specific policy', 'System-specific policy', 'Program security policy', 'General security policy']
            ),
            $make(
                'A tuple takes a ______ value when a record does not have a value for it.',
                'B',
                'In relational databases, NULL represents missing or unknown data. It is not zero, empty string, or "not applicable."',
                'remember',
                ['Unknown', 'Null', 'Not Applicable', 'Zero']
            ),
            $make(
                'Why should cookies be transferred before a web page\'s content?',
                'A',
                'HTTP cookies are transmitted in the header portion of the response, which must be processed before the body content is parsed.',
                'understand',
                [
                    'Because they are sent as part of the headers',
                    'Because they determine the entire document structure',
                    'Because they are sensitive data',
                    'Because they are sent as part of the body',
                ]
            ),
            $make(
                '______ is an attribute specifying a blue background of an element.',
                'A',
                'This is the correct CSS inline style syntax. Option c uses deprecated HTML attribute syntax without proper CSS formatting.',
                'remember',
                ['style="background-color:blue"', 'background = "blue"', 'bgcolor = blue', 'bgcolor=#00000']
            ),
            $make(
                '______ is used for creating a new group.',
                'D',
                'This is the Unix/Linux command to create a new user group. `chgrp` changes group ownership; `chown` changes file owner.',
                'remember',
                ['chgrp', 'chown', 'addgrp', 'groupadd']
            ),
            $make(
                'Which of the following methods waits for the thread to terminate?',
                'C',
                'The `join()` method causes the calling thread to wait until the target thread terminates.',
                'remember',
                ['isAlive()', 'sleep()', 'join()', 'stop()']
            ),
            $make(
                'Which routing protocol has the least amount of overhead?',
                'D',
                'RIP has the least overhead. It uses periodic full routing table updates with simple hop-count metrics. OSPF, BGP, and EIGRP are more complex and have higher overhead.',
                'remember',
                ['OSPF', 'BGP', 'EIGRP', 'RIP']
            ),
            $make(
                'Which of the following is false for compiling and executing an app with multiple files?',
                'B',
                'The statement is incomplete/false. You list filenames separated by spaces, not "by another." The correct command is `javac File1.java File2.java`.',
                'understand',
                [
                    'The javac command can compile multiple classes at once',
                    'Simply list the source code filenames after the command with each filename separated by another',
                    'If the directory containing the app includes only one app\'s files, you can compile all of its classes with the command javac *.java',
                    'The asterisk () in javac *.java indicates that all files in the current directory ending with the filename extension "java" should be compiled',
                ]
            ),
            $make(
                'What command allows you to view the router\'s active NAT translations?',
                'C',
                'This is the correct IOS command to view active NAT translations.',
                'remember',
                ['Router#show nat translations', 'Router#debug ip nat translations', 'Router#show ip nat translations', 'Router#show translations nat']
            ),
            $make(
                'The main objective of database query optimization is:',
                'D',
                'Query optimization selects the most efficient execution plan for a given SQL query, minimizing time and resource consumption.',
                'understand',
                [
                    'query cannot be optimized',
                    'to transform a query written in a high-level language (SQL) into a low-level language',
                    'to check that the query is syntactically and semantically correct',
                    'to choose an efficient execution strategy that minimizes resource usage',
                ]
            ),
            $make(
                '______ refers to a property of a computer to run several operations simultaneously and get predictable concurrent responses from each other.',
                'A',
                'Concurrency refers to multiple operations making progress simultaneously, with predictable and correct interactions.',
                'remember',
                ['Concurrency', 'Deadlock', 'Backup', 'Recovery']
            ),
            $make(
                'Exactly why is it advised against using VLAN 1?',
                'A',
                'VLAN 1 is the default VLAN on all ports. Using it for user traffic creates security risks because untagged traffic defaults to VLAN 1.',
                'understand',
                [
                    'It shouldn\'t be used for security reasons',
                    'It cannot participate in VTP transfers',
                    'It cannot be routed via an SVI',
                    'It is not a production VLAN',
                ]
            ),
            $make(
                'What is the correct statement when declaring and assigning the value of 100 to an integer variable in Visual Basic?',
                'B',
                'This is the correct explicit declaration with assignment in Visual Basic. Option c is only an assignment, not a declaration.',
                'remember',
                ['Dim num = Int(100)', 'Dim num As Integer = 100', 'num = 100', 'Dim num = 10']
            ),
            $make(
                'Which command can be used on a Windows host to display the routing table?',
                'D',
                'On Windows, netstat -r displays the routing table, equivalent to `route print`.',
                'remember',
                ['show ip route', 'tracert', 'netstat -s', 'netstat -r']
            ),
            $make(
                'Which of the following displays a valid static route command syntax?',
                'B',
                'This shows correct syntax: destination network, subnet mask, and next-hop address. The mask is valid for a /24 network.',
                'apply',
                [
                    'Router(config)#ip route 192.168.0.0 255.255.0.0 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.255.0 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.0.240 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.240.0 198.43.23.2',
                ]
            ),
            $make(
                'The correct command used in Unix operating system to perform a backup is:',
                'D',
                '`cpio` is a traditional Unix backup/archive utility. `zip` and `gzip` are compression tools; `backup` is not a standard Unix backup command.',
                'remember',
                ['zip', 'gzip', 'backup', 'cpio']
            ),
            $make(
                'Which of the following is not an OOPS pillar/idea?',
                'B',
                'Exception handling is not one of the four pillars of OOP. The pillars are Abstraction, Encapsulation, Inheritance, and Polymorphism.',
                'remember',
                ['Abstraction', 'Exception', 'Encapsulation', 'Polymorphism']
            ),
            $make(
                '______ is a relational algebra operation specifically developed for a relational database:',
                'A',
                'The `SELECT` operation in relational algebra (also called RESTRICT) is specifically designed for relational databases to filter tuples.',
                'remember',
                ['Select', 'Union', 'Intersection', 'Set difference']
            ),
            $make(
                'On the darker side of object-oriented design, which of the following risks or issues must not be considered?',
                'D',
                'User experience is a design consideration, not a risk or issue on the "darker side" of OOD. Risks include dynamic allocation issues, paging behavior, and class encumbrance.',
                'understand',
                [
                    'Dynamic allocation and destruction of objects',
                    'Paging behavior of running applications',
                    'Encumbrance of classes',
                    'Users experience',
                ]
            ),
            $make(
                'A web cookie:',
                'B',
                'Cookies are small text files stored by the browser on the user\'s computer, set by the web server.',
                'remember',
                [
                    'Can be read by any domain',
                    'Is data a web server saves to your computer\'s hard disk via a web browser',
                    'Cannot be retrieved from your computer and returned to the server',
                    'Can contain any size of alphanumeric information',
                ]
            ),
            $make(
                'Which statement regarding inheritance is accurate?',
                'C',
                'This accurately describes method overriding, a core inheritance feature.',
                'understand',
                [
                    'A subclass can access the members of its superclass, and it can also access non-private members',
                    'Every object of a superclass is also an object of that class\'s subclass',
                    'A superclass method can be overridden in a subclass to declare an appropriate implementation for the subclass',
                    'A subclass cannot invoke a constructor of its superclass using the super keyword',
                ]
            ),
            $make(
                'Which of the following keywords provides iterative control flow?',
                'A',
                'The `for` keyword creates an iteration (loop) construct. `if` and `switch` are selection structures; `break` is a jump statement.',
                'remember',
                ['for', 'if statement', 'switch statement', 'break']
            ),
            $make(
                'Which of the following array methods combines two arrays?',
                'C',
                'The `concat()` method combines two arrays into a new array. `join()` converts array elements to a string.',
                'remember',
                ['Join', 'Combine', 'concat', 'Split']
            ),
            $make(
                'Which command/method may be used to alter the default file creation permissions mask in Unix?',
                'D',
                'The `umask` command sets the default permissions mask applied when new files are created.',
                'remember',
                ['chmod', 'chgrp', 'chown', 'umask']
            ),
            $make(
                'Which SQL statement enforces referential integrity during physical database design?',
                'C',
                'Foreign keys enforce referential integrity by ensuring values in one table exist in a referenced table.',
                'remember',
                ['PRIMARY KEY (ID)', 'UNIQUE (ID)', 'FOREIGN KEY (ID) REFERENCES Table_name(ID)', 'ID CHAR(90) NOT NULL']
            ),
            $make(
                'When looking from the outside edge of an HTML element and moving to inside the edge, what order do the padding, margin, and border occur in?',
                'C',
                'From outside inward: margin (outer spacing), border, then padding (inner spacing between content and border).',
                'remember',
                ['border, padding, margin', 'padding, border, margin', 'margin, border, padding', 'margin, padding, border']
            ),
            $make(
                'What holds true about logical and physical topologies?',
                'D',
                'Logical topology focuses on data flow and communication paths, while physical topology describes physical cabling and device arrangement.',
                'understand',
                [
                    'Physical topologies show each network\'s IP addressing method',
                    'Physical topologies are focused on the frame transfer mechanisms used by a network',
                    'Physical and logical topologies are typically the same',
                    'Logical topologies describe how a network moves information across devices',
                ]
            ),
            $make(
                'What will be the possible built-in functions used for checking the age value to be numeric and displaying an alert message "Not eligible to vote" if validations fail?',
                'A',
                '`isNaN()` checks if a value is not a number; `alert()` displays the message; `document.write()` can output validation feedback.',
                'apply',
                ['alert(), document.write(), isNaN()', 'alert(), isNumeric(), isNull(), parseInt()', 'alert(), document.write(), isNull(), parseInt()', 'alert(), isNaN(), parseInt()']
            ),
            $make(
                'When choosing an optical drive format for a client, which optical disc supports a data capacity of 25 GB?',
                'D',
                'A single-layer Blu-ray disc holds 25 GB. DVD formats max out at 8.5 GB (dual-layer) or 17 GB (double-sided).',
                'remember',
                [
                    'Double-sided, single-layer DVD-R',
                    'Double-sided, double-layer DVD+R',
                    'Double-sided, single-layer DVD+R',
                    'Single-sided, single-layer Blu-ray Disc',
                ]
            ),
            $make(
                'After renaming VLAN 3, you wish to double-check your changes. How will you validate the name change using a command?',
                'B',
                'The show running-config command displays the current configuration, including VLAN name changes.',
                'apply',
                ['Switch#show interface vlan 3', 'Switch#show run', 'Switch#show vlan id 3', 'Switch#show vlans']
            ),
            $make(
                'Which of the following classes is the superclass for all exception types in Java?',
                'C',
                '`Throwable` is the superclass of all errors and exceptions in Java. `RuntimeExceptions` extends `Exception`, which extends `Throwable`.',
                'remember',
                ['String', 'Catchable', 'Throwable', 'RuntimeExceptions']
            ),
            $make(
                'The Properties window plays an important role in the development of Visual Basic applications:',
                'B',
                'The Properties window in Visual Basic IDE is used to set properties that control object appearance (color, font, size) and behavior (enabled, visible).',
                'remember',
                [
                    'when opening programs stored on a hard drive',
                    'to change how objects look and feel',
                    'to set program related options like Program Name, Program Location, etc.',
                    'to allow the developer to graphically design program components',
                ]
            ),
            $make(
                '______ is a powerful tool of object-oriented analysis; and can be used to drive the process of classical analysis, behavior analysis, and domain analysis.',
                'B',
                'Scenarios (use cases) drive object-oriented analysis by describing system behavior from an external perspective.',
                'remember',
                ['Measurement', 'Scenarios', 'Hierarchy', 'Documentation']
            ),
            $make(
                'If you play music as a background service, which of the following is not a state in the service lifecycle?',
                'C',
                'The Android service lifecycle states include: Started, Running (executing), Paused, Stopped, Destroyed. "Start" is an action/transition, not a state.',
                'remember',
                ['Running', 'Destroyed', 'Start', 'Paused']
            ),
        ];

        foreach ($questions as $questionData) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $questionData['question_text'],
                'answer' => $questionData['answer'],
                'explanation' => $questionData['explanation'],
                'bloom_level' => $questionData['bloom_level'],
                'question_type' => 'mcq',
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questionData['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_label' => $option['option_label'],
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Ethiopian University IT Exit Exam seeded successfully with ' . count($questions) . ' questions.');
    }
}
