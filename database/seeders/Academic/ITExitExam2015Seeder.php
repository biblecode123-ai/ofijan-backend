<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ITExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('name', 'like', '%Information Technology%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%IT%')->value('id')
            ?? DB::table('departments')->where('name', 'like', '%Computer Science%')->value('id')
            ?? 1;

        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id')
            ?? DB::table('exam_categories')->where('name', 'like', '%Exit%')->value('id');

        $courseCode = 'IT-EXIT-2015';
        $course = DB::table('courses')->where('code', $courseCode)->first();
        if (!$course) {
            $courseId = DB::table('courses')->insertGetId([
                'code' => $courseCode,
                'name' => 'IT Exit Exam 2015',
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

        $examTitle = 'IT Exit Exam 2015';
        $existingExam = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existingExam) {
            $examId = $existingExam->id;
        } else {
            $examId = max(10079, (int) DB::table('exams')->max('id') + 1);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => $examTitle,
            'description' => 'IT Exit Exam 2015 — complete questions with explanations covering programming, networking, databases, web development, operating systems, security, mobile development, and project management.',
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
                '______ is a built in function that return lower bound of an array.',
                'D',
                'Lbound() is a built-in function that returns the lower bound of an array. This is a common function in programming languages like Visual Basic.',
                'remember',
                ['BRbound()', 'LRbound()', 'Lowbound()', 'Lbound()']
            ),
            $make(
                'Which command is employed to create Linux file systems?',
                'B',
                'mkfs (make filesystem) is the command used to create a filesystem on a device. fsck is for checking, fdisk is for partitioning, and mount is for mounting.',
                'remember',
                ['fsck', 'mkfs', 'fdisk', 'mount']
            ),
            $make(
                'Which of the following statements would alter the style of an anchor element when the mouse is moved over it?',
                'A',
                'The CSS :hover pseudo-class is used to select elements when the mouse pointer is over them.',
                'remember',
                ['a:hover', 'a:beforeclick', 'a:mouseover', 'a:link']
            ),
            $make(
                'Use CSS specificity mechanism to the style that determine what color is applied to p element: p.message {color: green;} #home #warning p.message {color: yellow; } body#home div#warning p.message { color: blue; } #warning p.message {color: white; }',
                'C',
                'CSS specificity determines which rule wins. The rule body#home div#warning p.message has the highest specificity (2 IDs + 1 element + 1 class) among the four rules, so blue is applied.',
                'apply',
                ['Green', 'Black', 'Blue', 'Yellow']
            ),
            $make(
                'The Properties window plays an important role in the development of Visual Basic applications. It is mainly used',
                'C',
                'The Properties window in Visual Basic is used to set properties of controls/objects such as appearance, behavior, and other attributes.',
                'remember',
                [
                    'to set program related options like Program Name, Program Location, etc.',
                    'to allow the developer to graphically design program components.',
                    'to change how objects look and feel.',
                    'when opening programs stored on a hard drive.',
                ]
            ),
            $make(
                'When a user turns on their desktop computer, nothing appears on the screen. They hear three long beeps, followed by three short beeps and three long beeps. What should you do as a next step?',
                'A',
                'Different BIOS manufacturers use different beep codes. The correct first step is to identify the beep code meaning before replacing hardware.',
                'apply',
                ['Look up the beep code on the manufacturer\'s website', 'Replace the motherboard', 'Replace the RAM', 'Replace the CPU']
            ),
            $make(
                'Considering the following Java code, choose the code execution result? (Code contains multiple syntax errors)',
                'B',
                'The code contains multiple compilation errors: "implments" should be "implements", "Class" should be "class", "Public" should be "public".',
                'analyze',
                ['Thread[My Thread,5,main]', 'Compilation Error', 'Runtime Error', 'Advanced Programming']
            ),
            $make(
                '______ is embedded in android by default and used to perform storing, manipulating, or retrieving operations on android devices',
                'C',
                'SQLite is the embedded database that is built into Android by default for local data storage.',
                'remember',
                ['MonogDB', 'MySQL', 'SQLite', 'Oracle']
            ),
            $make(
                'If your collage prohibits using any anti-virus program in your personal computers (or Laptops) other than the one they provide in order to use the college\'s local network, what type of policy is this?',
                'A',
                'This is an issue-specific policy because it addresses a specific security concern (anti-virus usage) for a specific context (using the college\'s network).',
                'understand',
                ['Issue-specific policy', 'Program security policy', 'General security policy', 'System-specific policy']
            ),
            $make(
                'By applying permutation (53421) and substitution by 3 characters away from current character, the string "LETUSMEETENTOTO" becomes',
                'C',
                'First apply the permutation pattern (53421) to rearrange characters, then apply a Caesar cipher shift of 3 characters forward.',
                'apply',
                ['OTOTNETEEMSUTEL', 'STUELEETEMOOTTN', 'QWWRRPHWHHOHXWV', 'VWXHOHHWHPRRWWQ']
            ),
            $make(
                'Which of the following is not e-commerce applications?',
                'A',
                'WordPress is a content management system, not an e-commerce platform. Magento, CubeCart, and Drupal e-commerce are e-commerce applications.',
                'remember',
                ['Wordpress', 'Magento', 'CubeCart', 'Durpel e-commerce']
            ),
            $make(
                'To view the MAC address table, which command can be used?',
                'A',
                'On Cisco switches, show mac address-table is the correct command to display the MAC address table.',
                'remember',
                ['S1#show mac address-table', 'S1#show mac', 'S1#show cam table', 'S1#show mac table']
            ),
            $make(
                'Which commands will display the amount of disk space each file in the current directory consumes?',
                'A',
                'du (disk usage) displays the amount of disk space used by files and directories. ls -l shows file sizes but not necessarily disk space consumed.',
                'remember',
                ['du', 'ls -l', 'ls -a', 'ls -la']
            ),
            $make(
                'Based on object-oriented application, which one of the following is a part of the notation of object-oriented design, used to show the allocation of processes to processors in the physical design of a system?',
                'A',
                'Process architecture in object-oriented design describes the structure of system execution and the allocation of processes to processors.',
                'remember',
                ['process architecture', 'real-time process', 'process diagram', 'reactive process']
            ),
            $make(
                'If you play music as a background (service), which of the following is not a state in the service lifecycle?',
                'D',
                'Android Services do not have a Paused state. The service lifecycle includes Starting, Running, and Destroyed states.',
                'remember',
                ['Running', 'Start', 'Destroyed', 'Paused']
            ),
            $make(
                'All of the following are protection techniques against SQL injection, except',
                'B',
                'Database fingerprinting is a reconnaissance technique used by attackers, not a protection technique. Parameterized statements, input validation, and function security are all protection methods.',
                'understand',
                ['Using parameterized statements', 'Database fingerprinting', 'Input validation', 'Function security']
            ),
            $make(
                'One of the following is the correct sequence of System Log Records.',
                'A',
                'This represents the typical sequence of operations in a transaction log.',
                'remember',
                ['Start, Read, Write, Commit, Abort', 'Start, Write or Read, End, Commit, Rollback', 'Start, Write, Read, Commit, Abort', 'Start, Write or Read, End, Rollback, Commit']
            ),
            $make(
                'Which of the following is not a valid Network-ID among the new subnets if borrow 2 bits from 2001:DB8:CAFE::/48 which is into /50?',
                'A',
                'When borrowing 2 bits from a /48 to create /50 subnets, the valid subnet IDs have the 49th and 50th bits as subnet bits. The address with :2000: has bits set beyond the /50 boundary, making it invalid.',
                'apply',
                ['2001:DB8:CAFÉ:2000::/50', '2001:DB8:CAFÉ::/50', '2001:DB8:CAFÉ:4000::/50', '2001:DB8:CAFÉ:8000::/50']
            ),
            $make(
                'What will be the output of the following VB.NET program when the button is clicked? (Rotate function moves first character to end)',
                'A',
                'The Rotate function moves the first character to the end. Rotate("Ethiopia") = "thiopiaE", result & word = "thiopiaE" & "Ethiopia" = "thiopiaEEthiopia", Rotate("thiopiaEEthiopia") = "hiopiaEEthiopia", Rotate("hiopiaEEthiopia") = "iopiaEEthiopiaia"',
                'apply',
                ['iopiaEEthiopiaia', 'hiopiaEt', 'Ethiopia', 'Ethiopia Ethiopia']
            ),
            $make(
                '______ initializes app-wide resources.',
                'B',
                'The main Activity initializes app-wide resources in Android.',
                'remember',
                ['MainActivity', 'Activity', 'activity_main.xml', 'AndroidManifest.xml']
            ),
            $make(
                'What will be the output of the following VB.NET program when the button is clicked? (DoubleAndSquare uses ByRef)',
                'C',
                'DoubleAndSquare uses ByRef, so the original variable is modified. number = 3, then myVar = 3+3 = 6, then myVar = 6*6 = 36.',
                'apply',
                ['0', '6', '36', '3']
            ),
            $make(
                'What command may be used to alter the default permissions for files and directories when they are created?',
                'C',
                'umask sets the default permissions mask for newly created files and directories.',
                'remember',
                ['Chgrp', 'Chown', 'Umask', 'Chmod']
            ),
            $make(
                '______ is an attribute specifying a blue background of an element.',
                'A',
                'This is the correct CSS inline style syntax for setting a blue background.',
                'remember',
                ['style="background-color:blue"', 'bgcolor blue', 'bgcolor = #000000', 'background = "blue"']
            ),
            $make(
                'You have been troubleshooting a laptop for an hour and have established a theory of probable cause for the problem. What is the next step you should take?',
                'D',
                'After establishing a theory, the next step in the troubleshooting process is to test the theory.',
                'apply',
                [
                    'Verify full system functionality and implement preventive measures',
                    'Establish a plan of action to resolve the problem',
                    'Document findings, actions, and outcomes',
                    'Test the theory to determine cause',
                ]
            ),
            $make(
                'Which of these two characteristics of object-oriented programming are the same?',
                'A',
                'Encapsulation and Abstraction are often considered related concepts in OOP.',
                'understand',
                ['Encapsulation and Abstraction', 'Abstraction and Polymorphism features are the same', 'Inheritance and Encapsulation features are the same', 'Encapsulation and Polymorphism features are the same']
            ),
            $make(
                'Which fiber optic standard utilizes a 50 micron core?',
                'D',
                'Multi-mode fiber typically uses a 50 or 62.5 micron core.',
                'remember',
                ['UTP', 'Single-mode', 'STP', 'Multi-mode']
            ),
            $make(
                'What holds true for logical and physical topologies?',
                'C',
                'Logical topology describes the data flow path, while physical topology describes the physical layout.',
                'understand',
                [
                    'Physical topologies show each network\'s IP addressing method',
                    'Physical and logical topologies are typically the same',
                    'Logical topologies describe how a network moves information across devices',
                    'Physical topologies are focused on the frame transfer mechanisms used by a network',
                ]
            ),
            $make(
                '______ is the concept of defining real world objects in terms of classes or interfaces.',
                'D',
                'Abstraction is the process of defining real-world objects in terms of classes or interfaces.',
                'remember',
                ['Polymorphism', 'Encapsulation', 'Inheritance', 'Abstraction']
            ),
            $make(
                'How MAC addresses are learned and associated to the switch port?',
                'C',
                'Switches learn MAC addresses by examining the source MAC address of incoming frames.',
                'remember',
                ['Frame type learning', 'Port listen/learning', 'Source MAC address learning', 'Destination MAC address learning']
            ),
            $make(
                '______ is a set of instructions that cause a site\'s security policy to be violated.',
                'D',
                'Malicious logic (malware) is a set of instructions that violates security policy.',
                'remember',
                ['Adware', 'Virus', 'Worm', 'Malicious logic']
            ),
            $make(
                'Which of the following statement is wrong about information security?',
                'A',
                'This statement is incorrect because it conflates threats and attacks. A password crack is an attack, while malicious code is a threat.',
                'analyze',
                [
                    'Password crack is a threat as malicious code is an attack',
                    'The goal of information security is to reduce risk',
                    'warm replicate or clone them self\'s through infection',
                    'Worms and viruses also characterize a threat',
                ]
            ),
            $make(
                'Which SQL statement enforces referential integrity during physical database design?',
                'B',
                'Foreign key constraints enforce referential integrity between tables.',
                'remember',
                ['UNIQUE (ID)', 'FOREIGN KEY (ID) REFERENCES Table_name(ID)', 'PRIMARY KEY (ID)', 'ID CHAR(90) NOT NULL']
            ),
            $make(
                '______ is a method of scheduling that considers limitation recourses when creating a project schedule and includes buffers to protect the project completion date.',
                'B',
                'Critical chain scheduling considers resource limitations and includes buffers.',
                'remember',
                ['Parkinson\'s Law', 'Critical chain scheduling', 'Critical path analysis', 'Scrum']
            ),
            $make(
                'The output of the following PHP code will be: $user = array("Apple", "Banana", "Mango", "Orange"); for ($x=0; $x < count($user); $x++) { if ($user[$x] == "Mango") continue; printf ($user[$x]); }',
                'A',
                'The loop skips "Mango" using continue, so it prints Apple, Banana, and Orange.',
                'apply',
                ['AppleBananaOrange', 'MangoOrange', 'AppleBanana', 'Mango']
            ),
            $make(
                'On the darker side of object-oriented design, which of the following risk or issue must not be considered?',
                'C',
                'User experience is not a "darker side" risk of object-oriented design.',
                'understand',
                ['Encumbrance of classes', 'Dynamic allocation and destruction of objects.', 'Users experience', 'Paging behavior of running applications']
            ),
            $make(
                'The aim of query optimization is',
                'C',
                'Query optimization aims to find the most efficient way to execute a query.',
                'understand',
                [
                    'query cannot be optimized',
                    'to transform a query written in a high-level language (SQL) into a low-level language (the relational algebra)',
                    'to choose an efficient execution strategy that minimizes resource usage.',
                    'to check that the query is syntactically and semantically correct',
                ]
            ),
            $make(
                'You want to send traffic from 192.168.1.0/24 and 192.168.2.0/24 to the target address 198.43.23.2. How can you achieve this with a single route statement without affecting other networks?',
                'B',
                '255.255.240.0 is a supernet mask that covers 192.168.0.0 through 192.168.15.0, which includes both 192.168.1.0/24 and 192.168.2.0/24.',
                'apply',
                [
                    'Router(config)#ip route 192.168.0.0 255.255.0.0 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.240.0 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.0.240 198.43.23.2',
                    'Router(config)#ip route 192.168.0.0 255.255.255.0 198.43.23.2',
                ]
            ),
            $make(
                'Which of the following method waits for the thread to terminate?',
                'B',
                'The join() method makes the calling thread wait until the thread it is called on terminates.',
                'remember',
                ['sleep()', 'join()', 'stop()', 'isAlive()']
            ),
            $make(
                '______ command is used for creating a new group.',
                'D',
                'groupadd is the Linux command for creating a new group.',
                'remember',
                ['chown', 'chgrp', 'addgrp', 'groupadd']
            ),
            $make(
                'What conclusions can you draw about the interface or node from the following exhibit? Switch#sh interfaces fastEthernet 0/1 shows "FastEthernet0/1 is down, line protocol is down (disabled)"',
                'A',
                'The output shows "FastEthernet0/1 is down, line protocol is down (disabled)" which indicates the interface is administratively shut down.',
                'analyze',
                [
                    'The interface is shut down',
                    'The interface is negotiated at half-duplex',
                    'The cable is disconnected for the node',
                    'The interface is operating nominally',
                ]
            ),
            $make(
                '______ is a powerful tool of object-oriented analysis; and can be used to drive the process of classical analysis, behavior analysis, and Learning Domain analysis.',
                'C',
                'Scenarios are used in object-oriented analysis to drive various analysis processes.',
                'remember',
                ['Hierarchy', 'Documentation', 'Scenarios', 'Measurement']
            ),
            $make(
                'Select the ultimate goal of risk identification.',
                'D',
                'The ultimate goal of risk identification is to understand and prioritize risks to assets.',
                'understand',
                ['Identify and inventory asset', 'Specify assets vulnerability to the threat', 'Identify and prioritize assets', 'Classify and prioritize assets']
            ),
            $make(
                'What is the correct statement when declaring and assigning the value of 100 to an Integer variable called num?',
                'D',
                'This is the correct Visual Basic syntax for declaring an Integer variable and assigning it a value.',
                'remember',
                ['Dim num = Int(100)', 'num = 100', 'Dim num = 10', 'Dim num As Integer = 100']
            ),
            $make(
                'A certificate Authority signs the digital certificate with',
                'C',
                'The CA uses its own private key to sign certificates so that anyone with the CA\'s public key can verify the signature.',
                'understand',
                ['Its Own public key', 'User\'s public key', 'Its Own private key', 'User\'s private key']
            ),
            $make(
                'Project portfolio management addresses ______ goals of an organization, while project management addresses ______ goals.',
                'C',
                'Portfolio management is strategic, while project management is tactical.',
                'understand',
                ['tactical, strategic', 'external, internal', 'strategic, tactical', 'internal, external']
            ),
            $make(
                'Exactly why it\'s advised against using VLAN 1?',
                'B',
                'VLAN 1 is the default VLAN and using it for production traffic poses security risks.',
                'understand',
                [
                    'It cannot participate in VIP transfers',
                    'It shouldn\'t be used for security reasons',
                    'It cannot be routed via an SVI',
                    'It is not a production VLAN',
                ]
            ),
            $make(
                'Which computer component contains all the necessary circuitry for other components or devices to communicate with one another?',
                'A',
                'The motherboard provides the communication pathways for all other components.',
                'remember',
                ['Motherboard', 'CPU', 'RAM', 'Expansion bus']
            ),
            $make(
                'When looking from the outside edge of an HTML element and moving to inside the edge, what order does the padding, margin, and border occur in?',
                'C',
                'From outside to inside: margin, then border, then padding.',
                'remember',
                ['padding, border, margin', 'margin, padding, border', 'margin, border, padding', 'border, padding, margin']
            ),
            $make(
                'Which of the following is true when you analyze relationship between superclass and subclasses?',
                'D',
                'This is a correct statement about inheritance and method overriding.',
                'understand',
                [
                    'A subclass cannot invoke a constructor of its superclass by using the keyword super, followed by a set of parentheses containing the superclass constructor arguments. This must appear as the first statement in the subclass constructor\'s body.',
                    'Every object of a superclass is also an object of that class\'s subclass. However, a superclass object is not an object of its class\'s subclasses',
                    'A subclass can access the members of its superclass, and it can also access non-private members.',
                    'A superclass method can be overridden in a subclass to declare an appropriate implementation for the subclass.',
                ]
            ),
            $make(
                'Which firewall is the most popular on Linux?',
                'C',
                'iptables is the most widely used firewall on Linux systems.',
                'remember',
                ['ipchains', 'ipfw', 'iptables', 'pf']
            ),
            $make(
                'The default property for a text box control is',
                'C',
                'The Text property is the default property for a text box control in Visual Basic.',
                'remember',
                ['Password char', 'Enable', 'Text', 'Multiline']
            ),
            $make(
                'Which of the following is not an OOPS idea?',
                'B',
                'Exception handling is not one of the core OOP concepts. The four pillars are Encapsulation, Abstraction, Inheritance, and Polymorphism.',
                'remember',
                ['Polymorphism', 'Exception', 'Encapsulation', 'Abstraction']
            ),
            $make(
                'You are choosing an optical drive format for a client. Which optical disc format supports a data capacity of 25 GB?',
                'C',
                'A single-layer Blu-ray disc holds 25 GB.',
                'remember',
                [
                    'Double-sided, single-layer DVD-R',
                    'Double-sided, double-layer DVD+R',
                    'Single-sided, single-layer Blu-ray Disc',
                    'Double-sided, single-layer DVD+R',
                ]
            ),
            $make(
                'What dynamic routing protocol has the least amount of overhead?',
                'C',
                'RIP has the least overhead among the listed protocols as it uses simple distance-vector algorithm.',
                'remember',
                ['BGP', 'OSPF', 'RIP', 'EIGRP']
            ),
            $make(
                'Which command can be used on a Windows host to display the routing table?',
                'A',
                'netstat -r displays the routing table on Windows.',
                'remember',
                ['netstat -r', 'netstat -s', 'shopw ip route', 'tracert']
            ),
            $make(
                'For an Entity set Citizen, an attribute name "Address" consists of Street-number, City, and Region. Such kind of attribute in a database is known as',
                'A',
                'A composite attribute is composed of multiple sub-attributes.',
                'remember',
                ['Composite Attribute', 'Multi-Valued Attribute', 'Complex Attribute', 'Derived Attribute']
            ),
            $make(
                'Suppose RSA system, if the system chooses the two prime numbers as p=2 and q=5, which of the following statement is true, if you precisely follow the algorithm?',
                'B',
                'With p=2 and q=5, n=10, φ(n)=4. Choosing e=3 gives public key {3,10}.',
                'apply',
                [
                    'A ciphertext input C=7 results M=4 as plaintext',
                    'The public key is {3,10}',
                    'The private key is {5,10}',
                    'A plaintext input M=4, results C=7 as ciphertext',
                ]
            ),
            $make(
                'If the query DROP DATABASE Student is executed on the database without the appropriate authorization, what kind of threat it causes?',
                'A',
                'Dropping a database destroys data integrity.',
                'understand',
                ['Loss of integrity', 'Loss of confidentiality', 'Loss of accountability', 'Loss of Authorization']
            ),
            $make(
                'After renaming VLAN 3, you wish to now, double-check your changes. How will you validate the name change using a command?',
                'A',
                'show run displays the running configuration including VLAN names.',
                'apply',
                ['Switch#show run', 'Switch#show interface vlan 3', 'Switch#show vlans', 'Switch#show vlan id 3']
            ),
            $make(
                'Which property is used to make the text bold?',
                'D',
                'The CSS property font-weight controls text boldness.',
                'remember',
                ['font:b', 'style:bold', 'font-style:bold', 'font-weight:bold']
            ),
            $make(
                'Project management software helps you develop a ______ which serves as a basis for creating Gantt charts, assigning resources, and allocating costs.',
                'A',
                'A WBS is the foundation for project planning.',
                'remember',
                ['work breakdown structure', 'schedule', 'deliverable', 'project plan']
            ),
            $make(
                '______ a project management methodology uses an iterative software development process that focuses on team productivity and delivers software best practices to all team members.',
                'C',
                'RUP is an iterative software development process framework.',
                'remember',
                [
                    'Tracking Gantt chart',
                    'Theory of Constraints (TOC)',
                    'Rational Unified Process (RUP) framework',
                    'Requirements traceability matrix (RTM)',
                ]
            ),
            $make(
                'One is a relational algebra operation specifically developed for a relational database',
                'A',
                'The Select operation is specific to relational algebra.',
                'remember',
                ['Select', 'Intersection', 'Union', 'Set difference']
            ),
            $make(
                'Which one of the following model is not used for to improving quality in software development projects and project management?',
                'B',
                'MBTI is a personality assessment tool, not a quality improvement model.',
                'remember',
                [
                    'Software Quality Function Deployment',
                    'Myers-Briggs Type Indicator',
                    'Project management maturity models',
                    'Capability Maturity Model Integration',
                ]
            ),
            $make(
                'Based on IEEE standard, how many bits is the OUI assigned?',
                'C',
                'The OUI (Organizationally Unique Identifier) is 24 bits.',
                'remember',
                ['48 bits', '6 bits', '24 bits', '22 bits']
            ),
            $make(
                'Which of the following is false to compiling and executing an app with multiple classes?',
                'C',
                'The syntax is javac *.java, not java..',
                'understand',
                [
                    'The javac command can compile multiple classes at once',
                    'Simply list the source-code filenames after the command with each filename separated by a space from the next',
                    'The asterisk () in java. indicates that all files in the current directory ending with the filename extension ".java" should be compiled',
                    'If the directory containing the app includes only one app\'s files, you can compile all of its classes with the command javac *.java',
                ]
            ),
            $make(
                'Chose the correct option to display list of an item as shown below: iii. Candy, iv. Chocolate, v. Ice cream',
                'A',
                'This uses an ordered list with Roman numerals starting at value 3.',
                'apply',
                [
                    '<ol type="i"><li value=3>Candy</li><li>Chocolate</li><li>Ice cream</li></ol>',
                    '<ol start=3><li>Candy</li><li>Chocolate</li><li>Ice cream</li></ol>',
                    '<ul type="i"><li value=3>Candy</li><li>Chocolate</li><li>Ice cream</li></ul>',
                    '<ul type="i" start=3><li>Candy</li><li>Chocolate</li><li>Ice cream</li></ul>',
                ]
            ),
            $make(
                'What will be the possible built-in functions to be used to checking the age value to be numeric and greater than 18 and displays an alert message "Not eligible to vote" if any of the above mentioned validations are false?',
                'B',
                'isNaN() checks for non-numeric values, parseInt() converts to integer, and alert() displays messages.',
                'apply',
                ['alert(), document.write().isNull(),parseInt()', 'alert(), isNaN(),parseInt()', 'alert(), document.write().isNaN()', 'alert(), isNumeric(), isNull(),parseInt()']
            ),
            $make(
                'Which of the following keywords provide iterative control flow?',
                'B',
                'for is an iterative control flow statement.',
                'remember',
                ['break', 'for', 'switch statement', 'if statement']
            ),
            $make(
                'Which Internet standard organization is responsible for the overall management and development of Internet standards?',
                'D',
                'The Internet Architecture Board (IAB) oversees Internet standards development.',
                'remember',
                ['IEEE', 'ISO', 'IRTF', 'IAB']
            ),
            $make(
                'Examine the following piece of code, login page, what function will be valid in place of the ? symbol? $SQL = "SELECT * FROM users WHERE username = $uname AND password = md5($pword)"; $result = mysql_query($SQL); $rows = ?($result);',
                'A',
                'mysql_num_rows() returns the number of rows in a result set.',
                'apply',
                ['mysql_num_rows()', 'mysql_num_fileds()', 'mysql_field_flags()', 'mysqli_fetch_row()']
            ),
            $make(
                'Cookies in PHP',
                'C',
                'This correctly describes what cookies are.',
                'remember',
                [
                    'Cannot be retrieved from your computer and returned to the server',
                    'Can contain any size of alphanumeric information',
                    'Is a data a web server saves to your computer\'s hard disk via a web browser',
                    'Can be read by any Learning Domain',
                ]
            ),
            $make(
                'Which statement explains Java identifier correctly?',
                'A',
                'This is a correct rule for Java identifiers.',
                'remember',
                [
                    'A Java identifier cannot be a reserved keyword, such as true, false or null.',
                    'A Java identifier must begin with a letter of the English alphabet, a non-English letter (such as a or π), digit, an underscore, or a dollar sign.',
                    'A Java identifier cannot be one of the following values: public or private. These are primitive values, but they are reserved and cannot be used',
                    'A Java identifier can contain only letters, digits, underscores, or dollar signs.',
                ]
            ),
            $make(
                'Which one of the following is a CSS class selector?',
                'B',
                'A class selector in CSS starts with a period (.).',
                'remember',
                ['#code', '.code', ':code', 'div[code]']
            ),
            $make(
                'Which of the following is a valid Visual Basic conditional statement?',
                'B',
                'This is valid VB syntax for a compound condition.',
                'remember',
                ['2 < n < 5', '(2 < n) Or (n < 5)', '2 ≤ n Or 5', '2 < n Or < 5']
            ),
            $make(
                'One of the following is a reason that the Ethernet protocol uses physical addresses?',
                'B',
                'MAC addresses uniquely identify devices at the data link layer (Layer 2).',
                'understand',
                [
                    'It defines a logical address scheme for devices.',
                    'It uniquely identifies devices at layer 2.',
                    'It creates a differentiation between layer 2 and layer 3 communications.',
                    'It allows the node to decide if the device is remote or local.',
                ]
            ),
            $make(
                'Which of the following class serves as the superclass for all exception type classes?',
                'C',
                'Throwable is the superclass of all errors and exceptions in Java.',
                'remember',
                ['String', 'RuntimeExceptions', 'Throwable', 'Catchable']
            ),
            $make(
                'What annotation is valid in the place of ? mark in the fragment of code shown below? interface Test { ? ("SELECT * FROM test WHERE id = (:id)") suspend fun getTest(id: UUID): Test }',
                'A',
                '@Query is used in Room persistence library for custom SQL queries.',
                'remember',
                ['@Query', '@Update', '@Select', '@Insert']
            ),
            $make(
                'Why Cookies should be transferred before a web page\'s?',
                'B',
                'Cookies are sent in HTTP headers before the body content.',
                'understand',
                [
                    'Because they are sent as part of the body.',
                    'Because they are sent as part of the headers.',
                    'Because they are sensitive data.',
                    'Because they determine the entire document structure',
                ]
            ),
            $make(
                '______ represents a real-world object or concept from the mini-world, which can be states/describes in the database.',
                'B',
                'An entity represents a real-world object or concept.',
                'remember',
                ['Attribute', 'Entity', 'Relationship', 'Learning Domain']
            ),
            $make(
                'It\'s possible to have several methods with the same name that each operate on different type or numbers of arguments. This feature is called method ______',
                'D',
                'Method overloading allows multiple methods with the same name but different parameters.',
                'remember',
                ['activation', 'expression', 'overflow', 'overloading']
            ),
            $make(
                'Which of the following is a valid host address?',
                'C',
                'This is a valid host address within its subnet range.',
                'apply',
                ['172.17.61.255/18', '172.19.65.0/18', '192.168.255.31/27', '192.168.0.224/27']
            ),
            $make(
                'Which HTML element should be used to create a more structured layout?',
                'B',
                'The <div> element is used for creating structured layouts.',
                'remember',
                ['<form>', '<div>', '<p>', '<table>']
            ),
            $make(
                'What effect does a host\'s wrong default gateway configuration have on communications?',
                'A',
                'The default gateway is needed to reach remote networks.',
                'understand',
                [
                    'The host is able to connect with hosts on its local network, but not with hosts on other networks',
                    'The host is able to communicate with hosts on distant networks, but not with hosts on the local network',
                    'On the local network, the host is unable to exchange messages',
                    'No effect is felt on communication',
                ]
            ),
            $make(
                'A mapping cardinality where, an entity A is associated with at most one entity in B and an entity in B however, can be associated with any number (zero or more) of entities in A.',
                'A',
                'This describes a one-to-many relationship.',
                'remember',
                ['ONE TO MANY', 'ONE TO ONE', 'MANY to MANY', 'MANY TO ONE']
            ),
            $make(
                'Data downloaded to devices is done by',
                'B',
                'Broadcast Receivers in Android receive and handle broadcast messages including data downloads.',
                'remember',
                ['Fragment', 'Broadcast Receivers', 'Event', 'File']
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

        $this->command->info('IT Exit Exam 2015 seeded successfully with ' . count($questions) . ' questions.');
    }
}
