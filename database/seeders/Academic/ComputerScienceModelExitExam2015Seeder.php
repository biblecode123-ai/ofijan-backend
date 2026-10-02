<?php

namespace Database\Seeders\Academic;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceModelExitExam2015Seeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding 2015 E.C. Model National Exit Examination – Computer Science...');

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

        // 2. Resolve or create Computer Science Department
        $departmentId = DB::table('departments')
            ->where('topic_name', 'Computer Science')
            ->whereNull('deleted_at')
            ->value('id');

        if (!$departmentId) {
            $departmentId = DB::table('departments')->insertGetId([
                'name' => 'Computer Science',
                'abbreviation' => 'CS',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $userId = DB::table('users')->value('id') ?? 1;

        // 3. Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_title' => '2015 E.C. Model National Exit Examination – Computer Science'],
            [
                'description' => '2015 E.C. Model National Exit Examination for Computer Science with comprehensive multiple-choice questions, answers, and explanations.',
                'academic_year' => '2015 E.C.',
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

        // 5. 128 Questions Data Definition
        $questions = [
            // Question 1
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following are the general tasks in almost all code generators?',
                'options' => ['Instruction selection', 'Register allocation and assignment', 'Instruction ordering', 'All'],
                'answer' => 3, // D
                'explanation' => 'Code generators perform instruction selection, register allocation/assignment, and instruction ordering as part of their general tasks.',
            ],
            // Question 2
            [
                'part' => 'Database Systems',
                'text' => 'A transaction in which either all of the database actions occur or none of them does is called',
                'options' => ['Atomicity', 'Consistency', 'Isolation', 'Durability'],
                'answer' => 0, // A
                'explanation' => 'Atomicity ensures that a transaction is treated as a single, indivisible unit — either all operations occur or none do.',
            ],
            // Question 3
            [
                'part' => 'Artificial Intelligence',
                'text' => 'The degrees of success of the agent is measured by',
                'options' => ['Its Perception', 'Its Performance measure', 'Its action', 'Its prior knowledge'],
                'answer' => 1, // B
                'explanation' => 'An agent\'s success is measured by its performance measure, which evaluates how well it achieves its goals.',
            ],
            // Question 4
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Among the following one helps to resolve internet name into IP Address.',
                'options' => ['Domain Name System', 'Address Resolution Protocol', 'User Datagram Protocol', 'Transmission Control Protocol'],
                'answer' => 0, // A
                'explanation' => 'DNS (Domain Name System) resolves domain names to IP addresses. ARP resolves IP addresses to MAC addresses.',
            ],
            // Question 5
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'You have been asked to create a subnet that supports 24 hosts. What subnet mask you use?',
                'options' => ['255.255.255.224', '255.255.255.248', '255.255.255.240', '255.255.255.252'],
                'answer' => 0, // A
                'explanation' => '255.255.255.224 = /27, which provides 2^5 - 2 = 30 usable hosts (supports 24). 255.255.255.248 = /29 gives only 6 hosts.',
            ],
            // Question 6
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following is the smallest meaningful sequence of characters of interest in source program',
                'options' => ['Pattern', 'Lexemes', 'Tokens', 'All'],
                'answer' => 1, // B
                'explanation' => 'A lexeme is the actual sequence of characters in the source program that matches a token pattern (e.g., "count" is a lexeme for an identifier token).',
            ],
            // Question 7
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Assume you are asking to establish a network using 50 (fifty) computers in mesh topology. How many cables required to establish a network?',
                'options' => ['2225', '1225', '1450', '2450'],
                'answer' => 1, // B
                'explanation' => 'Mesh topology formula: n(n-1)/2 = 50 × 49 / 2 = 1225 cables.',
            ],
            // Question 8
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'It is a method used to synchronize the I/O device with the microprocessor',
                'options' => ['Interrupt', 'Handshaking', 'Interface', 'None'],
                'answer' => 1, // B
                'explanation' => 'Handshaking is a synchronization method where the microprocessor and I/O device exchange control signals to coordinate data transfer.',
            ],
            // Question 9
            [
                'part' => 'Database Systems',
                'text' => 'If database modifications occur while the transaction is still active, the transaction is said to use the ______ technique.',
                'options' => ['Deferred-Update', 'Late-modification', 'Immediate-Update', 'Undo'],
                'answer' => 2, // C
                'explanation' => 'Immediate-update writes modifications to the database as they occur, before the transaction commits.',
            ],
            // Question 10
            [
                'part' => 'Artificial Intelligence',
                'text' => 'The component of Expert system which provide interaction between user expert system and Expert system',
                'options' => ['Knowledge base', 'Inference engine', 'User interface', 'Human expert'],
                'answer' => 2, // C
                'explanation' => 'The user interface provides interaction between the user and the expert system.',
            ],
            // Question 11
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which one of the following instructions is incorrect?',
                'options' => ['MOV AL, BP', 'INC CX', 'DEC CX', 'All'],
                'answer' => 0, // A
                'explanation' => 'MOV AL, BP is incorrect because AL is an 8-bit register and BP is a 16-bit register — operand sizes don\'t match.',
            ],
            // Question 12
            [
                'part' => 'Data Structures & Algorithms',
                'text' => 'Which one of the following is incorrect about Map data structure?',
                'options' => ['Allow duplicate keys', 'Cannot be traversed', 'Allow duplicate values', 'None of the above'],
                'answer' => 0, // A
                'explanation' => 'Map data structures do NOT allow duplicate keys. Duplicate values are allowed, and maps can be traversed.',
            ],
            // Question 13
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'A register used to indicate the condition of the microprocessor is',
                'options' => ['SI', 'FLAG', 'DI', 'EIP'],
                'answer' => 1, // B
                'explanation' => 'The FLAGS register contains status flags that indicate the condition/state of the microprocessor after operations.',
            ],
            // Question 14
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which one of the following instructions is correct',
                'options' => ['MOV DS, 20', 'MOV ES, 40', 'MOV SS, 60', 'None'],
                'answer' => 3, // D
                'explanation' => 'None are correct — segment registers (DS, ES, SS) cannot be loaded directly with immediate values. They must be loaded from a general-purpose register.',
            ],
            // Question 15
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'A register used to address the next instruction in a section of memory is',
                'options' => ['RSP', 'CS', 'RIP', 'SS'],
                'answer' => 2, // C
                'explanation' => 'RIP (Instruction Pointer) holds the address of the next instruction to be executed.',
            ],
            // Question 16
            [
                'part' => 'Software Engineering & System Design',
                'text' => '______ is requirement elicitation techniques that is used to gather the requirements using day-to-day working observation and notes made of the actual tasks.',
                'options' => ['Use case', 'Ethnography', 'Scenario', 'Interview'],
                'answer' => 1, // B
                'explanation' => 'Ethnography involves observing users in their actual work environment to gather requirements.',
            ],
            // Question 17
            [
                'part' => 'Database Systems',
                'text' => 'An ER model of a database consist of entity types A and B. These are connected by the relationship R which does not have its own attribute. Under which one of the following conditions, can the relational table for R be merged with that of A?',
                'options' => [
                    'Relationship R is one-to-many and the participation of A in R is Total.',
                    'Relationship R is one-to-many and the participation of A in R is Partial.',
                    'Relationship R is many-to-one and the participation of A in R is Total.',
                    'Relationship R is many-to-one and the participation of A in R is Partial.'
                ],
                'answer' => 0, // A
                'explanation' => 'When R is one-to-many and A\'s participation is total, the relationship can be merged with A\'s table (the "one" side with total participation).',
            ],
            // Question 18
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which one of the following is more related to effective management of software complexity?',
                'options' => ['Modularity', 'Reusability', 'Extensibility', 'All'],
                'answer' => 3, // D
                'explanation' => 'Modularity, reusability, and extensibility all contribute to managing software complexity effectively.',
            ],
            // Question 19
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'A DHCP enabled computer on the network has been unplugged from the network for a week. In the meantime, several other computers were added to the network. When plugging the computer back into the network the computer is unable to reach network resources. Which of the following is the MOST likely cause?',
                'options' => [
                    'the IP address lease has expired on the DHCP server.',
                    'the DHCP scope needs to be redefined.',
                    'the DHCP pool limit has been reached.',
                    'the DHCP server needs to be restarted.'
                ],
                'answer' => 0, // A
                'explanation' => 'DHCP leases expire after a set period. If unplugged for a week, the lease likely expired and the IP may have been reassigned.',
            ],
            // Question 20
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which one of the following testing required knowledge about internal structure, design and implementation of the system?',
                'options' => ['Black box Testing', 'White box testing', 'Alpha testing', 'Beta testing'],
                'answer' => 1, // B
                'explanation' => 'White box testing requires knowledge of internal structure, design, and implementation.',
            ],
            // Question 21
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'A TCP/IP protocol for mapping an Internet Protocol address (IP address) to a physical machine address (MAC) that is recognized in the local network.',
                'options' => ['DNS', 'ARP', 'RARP', 'DHCP'],
                'answer' => 1, // B
                'explanation' => 'ARP (Address Resolution Protocol) maps IP addresses to MAC addresses on a local network.',
            ],
            // Question 22
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is false the characteristics of controlled access in datalink layer.',
                'options' => [
                    'Only one station is transmit at a time.',
                    'There will be a chance of collision.',
                    'Devices wishing to transmit must wait their turn.',
                    'Some deterministic networks use token passing.'
                ],
                'answer' => 1, // B
                'explanation' => 'Controlled access methods are designed to avoid collisions by ensuring only one station transmits at a time.',
            ],
            // Question 23
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which organization structure all team members are responsible for all software development life cycle phase?',
                'options' => ['Functional', 'Project', 'Democratic', 'Chief programmer'],
                'answer' => 2, // C
                'explanation' => 'In a democratic (egoless) team structure, all team members share responsibility for all phases of the SDLC.',
            ],
            // Question 24
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which capability maturity model level an organization must master the requirements management software quality assurance, and software project planning',
                'options' => ['Repeatable level', 'Initial level', 'Defined level', 'Managed level'],
                'answer' => 0, // A
                'explanation' => 'Level 2 (Repeatable) focuses on basic project management practices including requirements management, quality assurance, and project planning.',
            ],
            // Question 25
            [
                'part' => 'Database Systems',
                'text' => 'Which of the following occurs when a transaction cannot proceed for an indefinite period while other transactions in the system continue normally?',
                'options' => ['Starvation', 'Dead block', 'checkpoint', 'lock point'],
                'answer' => 0, // A
                'explanation' => 'Starvation occurs when a transaction is indefinitely delayed while other transactions proceed.',
            ],
            // Question 26
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which Terminology of Natural language processing study about meaning full components of word',
                'options' => ['Phonetics', 'Phonology', 'Morphology', 'Pragmatics'],
                'answer' => 2, // C
                'explanation' => 'Morphology studies the meaningful components (morphemes) of words.',
            ],
            // Question 27
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'All are the advantages of functional format structure, except',
                'options' => [
                    'Ease of staffing',
                    'Production of good quality documents',
                    'No need job specialization',
                    'Efficient handling manpower turnover'
                ],
                'answer' => 2, // C
                'explanation' => 'Functional structure requires job specialization — it is not an advantage that no specialization is needed.',
            ],
            // Question 28
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Among the following well known port number of TCP the port number of HTTP is:',
                'options' => ['80', '25', '21', '110'],
                'answer' => 0, // A
                'explanation' => 'HTTP uses TCP port 80. SMTP uses 25, FTP uses 21, POP3 uses 110.',
            ],
            // Question 29
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'An Internetworking concepts it must have at least one connection with an external network.',
                'options' => ['Internet', 'Extranet', 'intranet', 'All'],
                'answer' => 1, // B
                'explanation' => 'An extranet extends an intranet to external users (partners, suppliers) with at least one connection to an external network.',
            ],
            // Question 30
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following are the specific character strings that make up a token?',
                'options' => ['Token', 'Lexemes', 'Lexical units', 'Pattern'],
                'answer' => 1, // B
                'explanation' => 'Lexemes are the specific character strings that make up a token.',
            ],
            // Question 31
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'The Intel\'s first true 32-bit microprocessor is',
                'options' => ['Pentium', '80486', '80286', '80386'],
                'answer' => 3, // D
                'explanation' => 'The Intel 80386 (i386) was Intel\'s first true 32-bit microprocessor.',
            ],
            // Question 32
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'A technician is dispatched to a remote office to install a new NIC in a client computer. After successfully installing and configuring the operating system to recognize the device, the computer still cannot access the network. Which of the following would MOST likely be the problem?',
                'options' => [
                    'the CAT5 cable is defective',
                    'the NIC is disabled in BIOS',
                    'The NIC is disabled in Device Manager',
                    'The RJ11 jack is defective'
                ],
                'answer' => 0, // A
                'explanation' => 'If the OS recognizes the NIC, BIOS/Device Manager issues are unlikely. A defective cable is the most likely remaining cause.',
            ],
            // Question 33
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Class B private IP address space ranges:',
                'options' => [
                    '10.0.0.0 - 19.255.255.255',
                    '128.12.0.0 - 191.24.255.255',
                    '172.16.0.0 - 172.31.255.255',
                    '192.168.0.0 - 192.168.255.255'
                ],
                'answer' => 2, // C
                'explanation' => 'Class B private range is 172.16.0.0 – 172.31.255.255.',
            ],
            // Question 34
            [
                'part' => 'Data Structures & Algorithms',
                'text' => 'The atom constructor can represent the following basic atomic values except.',
                'options' => ['Integers', 'Real Numbers', 'Strings', 'Array'],
                'answer' => 3, // D
                'explanation' => 'Atoms represent basic atomic values (integers, reals, strings). Arrays are compound/structured values, not atomic.',
            ],
            // Question 35
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Variables within a class but outside any method are?',
                'options' => ['Instance variables', 'Local variables', 'Class variables', 'Static variables'],
                'answer' => 0, // A
                'explanation' => 'Instance variables are declared within a class but outside any method.',
            ],
            // Question 36
            [
                'part' => 'Database Systems',
                'text' => 'Which one of the following operations that have no commutative properties',
                'options' => ['Union', 'Join', 'Intersection', 'None'],
                'answer' => 1, // B
                'explanation' => 'Join is not commutative in general (the order of relations matters for the result structure).',
            ],
            // Question 37
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which testing should focus on testing the functionality of objects or methods?',
                'options' => ['Integration testing', 'White box testing', 'Black box testing', 'Unit testing'],
                'answer' => 3, // D
                'explanation' => 'Unit testing tests individual objects or methods for correct functionality.',
            ],
            // Question 38
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'The content of BH is 10, AL is 8, CL is 4 how much is the content of AX after MUL BH',
                'options' => ['40', '80', '32', '320'],
                'answer' => 1, // B
                'explanation' => 'MUL BH multiplies AL (8) by BH (10) = 80, stored in AX.',
            ],
            // Question 39
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Among the protocol one is used to provide remote access to servers and networking devices.',
                'options' => ['HTTP', 'SMTP', 'Telnet (terminal emulation protocol)', 'FTP'],
                'answer' => 2, // C
                'explanation' => 'Telnet provides remote terminal access to servers and networking devices.',
            ],
            // Question 40
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following sending a message to an object is correct?',
                'options' => ['obj.add', 'obj.add.obj', 'obj.add()', 'obj.add().obj'],
                'answer' => 2, // C
                'explanation' => '`obj.add()` correctly sends a message (method call) to an object.',
            ],
            // Question 41
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which of the following views represents the interaction of the user with the software but tells nothing about the internal working of the software?',
                'options' => ['Use case diagram', 'Activity diagram', 'Class diagram', 'Sequence diagram'],
                'answer' => 0, // A
                'explanation' => 'Use case diagrams show user-system interactions from an external viewpoint without revealing internal workings.',
            ],
            // Question 42
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which one of the following is different from the others?',
                'options' => ['MOVS', 'LODS', 'XCHG', 'INC'],
                'answer' => 3, // D
                'explanation' => 'MOVS, LODS, and XCHG are data transfer instructions; INC is an arithmetic instruction.',
            ],
            // Question 43
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'The function of protocols in transport layer (TCP and UDP) includes following except,',
                'options' => [
                    'Segment upper-layer application data.',
                    'Establish end-to-end operations.',
                    'Provide flow control',
                    'Addressing packets'
                ],
                'answer' => 3, // D
                'explanation' => 'Addressing packets is a Network layer function. Transport layer handles segmentation, end-to-end operations, and flow control.',
            ],
            // Question 44
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Assume you are software engineer, which software developing life cycle model follow where user requirements are not complete and technical issues are not clear.',
                'options' => ['Incremental model', 'Prototype model', 'Waterfall model', 'Spiral model'],
                'answer' => 1, // B
                'explanation' => 'Prototype model is used when requirements are unclear — a prototype helps clarify requirements.',
            ],
            // Question 45
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'The process of binding both attributes and methods together within a class is?',
                'options' => ['Inheritance', 'Encapsulation', 'Polymorphism', 'Overriding'],
                'answer' => 1, // B
                'explanation' => 'Encapsulation binds attributes (data) and methods (behavior) together within a class.',
            ],
            // Question 46
            [
                'part' => 'Artificial Intelligence',
                'text' => 'The application area of AI which focus on recognize objects based on patterns in the same way as the human visual system does.',
                'options' => ['Expert System', 'Speech recognition', 'Computer vision', 'Robotics'],
                'answer' => 2, // C
                'explanation' => 'Computer vision focuses on recognizing objects from visual input, mimicking human visual processing.',
            ],
            // Question 47
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following are the program properties that can be checked at run time?',
                'options' => ['Static checking', 'Dynamic semantics', 'Other Static Checks', 'None'],
                'answer' => 1, // B
                'explanation' => 'Dynamic semantics are program properties checked at run time (e.g., array bounds, null references).',
            ],
            // Question 48
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Assume you are asked to connect your main campus Debremarkos University to your branch Burie Agricultural Campus. What kind of network you are expected to establish?',
                'options' => ['Local Area Network', 'Metropolitan Area Network', 'Personal Area Network', 'Wide Area Network'],
                'answer' => 3, // D
                'explanation' => 'Connecting two campuses in different towns requires a Wide Area Network (WAN).',
            ],
            // Question 49
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'What is the purpose of a sequence diagram?',
                'options' => [
                    'To show the interactions between actors and a system',
                    'To show the behavior of objects in a system',
                    'To show the flow of activities in a system',
                    'To show the order and timing of interactions between objects'
                ],
                'answer' => 3, // D
                'explanation' => 'Sequence diagrams show the order and timing of interactions between objects.',
            ],
            // Question 50
            [
                'part' => 'Artificial Intelligence',
                'text' => 'From steps of problem solving which one is concerned on looking various sequence of action which lead to the goal state, evaluate it and chose the sequence of optimal action?',
                'options' => ['Execute', 'Goal Formulation', 'Search', 'Problem formulation'],
                'answer' => 2, // C
                'explanation' => 'Search involves exploring sequences of actions, evaluating them, and choosing the optimal one.',
            ],
            // Question 51
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'In OSI reference model, which one is responsible for the translation of incoming and outgoing data.',
                'options' => ['Presentation layer.', 'Application layer.', 'Transport layer.', 'Network layer.'],
                'answer' => 0, // A
                'explanation' => 'The Presentation layer handles data translation, encryption, and compression.',
            ],
            // Question 52
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'The choice of one topology over the other has an impact on:',
                'options' => ['The capability of the network.', 'The growth of the network.', 'The type of equipment that the network needs.', 'All'],
                'answer' => 3, // D
                'explanation' => 'Topology affects network capability, growth/scalability, and equipment requirements.',
            ],
            // Question 53
            [
                'part' => 'Database Systems',
                'text' => 'Suppose your database system crashes again while recovering from a previous crash. Assume check pointing is not done by the database either during the transaction or during recovery. Which of the following is correct?',
                'options' => [
                    'The same undo and redo list will be used while recovering again',
                    'The database will become inconsistent',
                    'All the transactions that are already undone and redone will not be recovered again',
                    'The system cannot any further'
                ],
                'answer' => 0, // A
                'explanation' => 'Without checkpoints, the recovery process restarts from the beginning, using the same undo/redo list.',
            ],
            // Question 54
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is half-duplex mode of transmission.',
                'options' => ['Walky-talky/policeman phone', 'Television', 'Telephone', 'One-Way Radio'],
                'answer' => 0, // A
                'explanation' => 'Walkie-talkie is half-duplex — both parties can communicate but not simultaneously.',
            ],
            // Question 55
            [
                'part' => 'Operating Systems',
                'text' => 'Permissions of a file are represented by which of the following characters?',
                'options' => ['r,w,x', 'e,w,x', 'x,w,e', 'e,x,w'],
                'answer' => 0, // A
                'explanation' => 'File permissions in Unix/Linux are represented by r (read), w (write), x (execute).',
            ],
            // Question 56
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'A keyword used to have only a single piece of storage for a particular field is?',
                'options' => ['this', 'object', 'Final', 'Static'],
                'answer' => 3, // D
                'explanation' => '`static` creates a single piece of storage shared by all instances of a class.',
            ],
            // Question 57
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'VPN is abbreviated as',
                'options' => ['Visual Private Network', 'Virtual Private Network', 'Verified Public Network', 'Virtual Public Network'],
                'answer' => 1, // B
                'explanation' => 'VPN stands for Virtual Private Network.',
            ],
            // Question 58
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'What represents the concept that data can only be manipulated in known, well-defined ways',
                'options' => ['Inheritance', 'Information hiding', 'Polymorphism', 'overloading'],
                'answer' => 1, // B
                'explanation' => 'Information hiding ensures data can only be manipulated through well-defined interfaces.',
            ],
            // Question 59
            [
                'part' => 'Database Systems',
                'text' => 'The rigorous two-phase locking protocol permits releasing all locks at the',
                'options' => ['Beginning of the transaction', 'During the execution of transaction', 'End of transaction', 'Never in the life-time of transaction'],
                'answer' => 2, // C
                'explanation' => 'Rigorous 2PL holds all locks until the transaction commits or aborts (end of transaction).',
            ],
            // Question 60
            [
                'part' => 'Data Structures & Algorithms',
                'text' => 'Which one of the following is incorrect about set data structure?',
                'options' => ['Underred collection', 'Duplicates are not allowed', 'null is not allowed', 'None of the above'],
                'answer' => 2, // C
                'explanation' => 'In many set implementations (e.g., Java\'s HashSet), null is allowed. So "null is not allowed" is incorrect.',
            ],
            // Question 61
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which of the following diagram types is used to represent the static structure of a system?',
                'options' => ['Use case documentation', 'Sequence diagram', 'Class diagram', 'Activity diagram'],
                'answer' => 2, // C
                'explanation' => 'Class diagrams represent the static structure of a system (classes, attributes, relationships).',
            ],
            // Question 62
            [
                'part' => 'Data Structures & Algorithms',
                'text' => 'Which one of the following is correct about list data structure?',
                'options' => ['Underred collection', 'Duplicates are not allowed', 'null is not allowed', 'None of the above'],
                'answer' => 3, // D
                'explanation' => 'Lists are ordered collections that allow duplicates and null values. None of A, B, or C is correct.',
            ],
            // Question 63
            [
                'part' => 'Database Systems',
                'text' => 'In which of the following state of the transaction executes all its operations successfully and all the effects are now permanently saved on the database system?',
                'options' => ['Active', 'Partial committed', 'Committed', 'Failed'],
                'answer' => 2, // C
                'explanation' => 'In the committed state, all transaction operations have succeeded and effects are permanently saved.',
            ],
            // Question 64
            [
                'part' => 'Database Systems',
                'text' => 'Which one of the following is not the disadvantage of normalization?',
                'options' => ['Requires data to see problems', 'May reduce system performance', 'Time consuming', 'Reduce duplicate data'],
                'answer' => 3, // D
                'explanation' => 'Reducing duplicate data is an advantage of normalization, not a disadvantage.',
            ],
            // Question 65
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Given an IP address 192.168.20.0/27 how many subnets can be created?',
                'options' => ['8', '16', '32', '64'],
                'answer' => 0, // A
                'explanation' => '/27 borrows 3 bits from the default /24, creating 2^3 = 8 subnets.',
            ],
            // Question 66
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which is the following is the most important feature of the spiral model?',
                'options' => ['Efficiency management', 'Time management', 'Quality management', 'Risk management'],
                'answer' => 3, // D
                'explanation' => 'The spiral model\'s most important feature is risk management through iterative risk analysis.',
            ],
            // Question 67
            [
                'part' => 'Database Systems',
                'text' => 'Let transaction T1 has obtained a shared mode lock S on data item Y and transaction T2 has obtained an exclusive lock X on data item Z, according to the above statement which one is correct?',
                'options' => [
                    'T1 can read Y but cannot write Y',
                    'T2 can read Z but cannot write Z',
                    'T1 can read Z but cannot write Z',
                    'T2 can read and write item Y'
                ],
                'answer' => 0, // A
                'explanation' => 'Shared lock (S) allows reading but not writing. T1 holds S on Y, so it can read Y but not write Y.',
            ],
            // Question 68
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is incorrect about inheritance',
                'options' => [
                    'Subclass inherits members of superclass',
                    'Constructors are not members',
                    'Constructors of superclass can be invoked from subclass',
                    'Constructors of superclass inherited by subclass'
                ],
                'answer' => 3, // D
                'explanation' => 'Constructors are NOT inherited by subclasses. They can be invoked via super() but are not inherited.',
            ],
            // Question 69
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which types of rule used in phonology to interpretation of the fluctuation in stress and intonation across the sentences?',
                'options' => ['Phonetic rule', 'Phonemic rule', 'Prosodic rule', 'Morpheme rule'],
                'answer' => 2, // C
                'explanation' => 'Prosodic rules interpret stress, intonation, and rhythm variations across sentences.',
            ],
            // Question 70
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Given an IP Address 172.16.28.252 with the subnet mask of 255.255.240.0 what is the correct network address?',
                'options' => ['172.16.24.0', '172.16.28.0', '172.16.0.0', '172.16.16.0'],
                'answer' => 3, // D
                'explanation' => '255.255.240.0 = /20. Block size = 16 in the third octet. 28 falls in the 16-31 block, so network = 172.16.16.0.',
            ],
            // Question 71
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is true about packet switching.',
                'options' => [
                    'Packets travel around the network seeking out the most efficient route.',
                    'Packets should necessarily seek out the shortest route.',
                    'The message gets broken into small data packets.',
                    'All'
                ],
                'answer' => 2, // C
                'explanation' => 'Packet switching breaks messages into small packets that are transmitted independently.',
            ],
            // Question 72
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One is true about the similarity of TCP/IP and OSI reference model.',
                'options' => [
                    'Both have application layers.',
                    'Both have comparable transport and network layers.',
                    'Both uses packet-switching instead of circuit-switching technology.',
                    'All'
                ],
                'answer' => 3, // D
                'explanation' => 'Both models have application layers, comparable transport/network layers, and use packet switching.',
            ],
            // Question 73
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is network layer protocol.',
                'options' => ['HTTP', 'FTP', 'ARP', 'TCP'],
                'answer' => 2, // C
                'explanation' => 'ARP operates at the Network layer (or between Data Link and Network). HTTP/FTP are Application layer, TCP is Transport layer.',
            ],
            // Question 74
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is incorrect about abstract class?',
                'options' => ['It is a class containing abstract method', 'Abstract method is incomplete', 'Used to construct objects', 'None of the above'],
                'answer' => 2, // C
                'explanation' => 'Abstract classes cannot be instantiated (cannot construct objects directly).',
            ],
            // Question 75
            [
                'part' => 'Software Engineering & System Design',
                'text' => '______ is the process of writing down the user and system requirements in a requirements document.',
                'options' => ['Feasibility study', 'Requirements elicitation and analysis', 'Requirements specification', 'Requirements validation'],
                'answer' => 2, // C
                'explanation' => 'Requirements specification is the process of documenting user and system requirements.',
            ],
            // Question 76
            [
                'part' => 'Operating Systems',
                'text' => 'Which directory implementation is used in most Operating System?',
                'options' => ['Single level directory structure', 'Two level directory structure', 'Tree directory structure', 'Acyclic directory structure'],
                'answer' => 2, // C
                'explanation' => 'Tree directory structure is the most commonly used in modern operating systems.',
            ],
            // Question 77
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following correct one?',
                'options' => [
                    'A class file can contain any number of import statement',
                    'Import statement appears after the class declaration',
                    'Import statement appears before package statement',
                    'All of the above'
                ],
                'answer' => 0, // A
                'explanation' => 'A Java file can have multiple import statements. Imports appear after package declaration and before class declaration.',
            ],
            // Question 78
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which register is a user-accessible register?',
                'options' => ['DX', 'IR', 'MBR', 'MDR'],
                'answer' => 0, // A
                'explanation' => 'DX is a general-purpose user-accessible register. IR, MBR, and MDR are internal CPU registers not accessible to programmers.',
            ],
            // Question 79
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following are the secondary tasks for scanner?',
                'options' => ['Stripping out blanks, tabs, new lines', 'Stripping out comments', 'Error reporting', 'All'],
                'answer' => 3, // D
                'explanation' => 'Scanners perform secondary tasks including stripping whitespace, removing comments, and error reporting.',
            ],
            // Question 80
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Intelligent agents have the ability to understand Natural languages which approaches of AI it shows',
                'options' => ['Thinking humanly', 'Acting Humanly', 'Thinking rationally', 'Acting rationally'],
                'answer' => 1, // B
                'explanation' => 'Understanding natural language is part of acting humanly (Turing Test approach).',
            ],
            // Question 81
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Incremental model of software development is',
                'options' => [
                    'A reasonable mode when requirements are well define',
                    'Good model when a working core product is required quickly',
                    'Good model for the projects with large development teams',
                    'Good model when user requirements are not complete'
                ],
                'answer' => 1, // B
                'explanation' => 'Incremental model delivers a working core product quickly, then adds features incrementally.',
            ],
            // Question 82
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following is the parse tree showing the values of attributes at each node?',
                'options' => ['Inherited attribute', 'Synthesized attribute', 'Annotated parse tree', 'Abstract syntax tree'],
                'answer' => 2, // C
                'explanation' => 'An annotated parse tree shows attribute values at each node.',
            ],
            // Question 83
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which register is found starting from Pentium processor?',
                'options' => ['EAX', 'EIP', 'R8', 'None'],
                'answer' => 3, // D
                'explanation' => 'EAX and EIP were introduced with 80386. R8 was introduced with x86-64. None are specific to Pentium.',
            ],
            // Question 84
            [
                'part' => 'Database Systems',
                'text' => 'Which one is not correct?',
                'options' => [
                    'In conservative 2PL, starvation may occur',
                    'The Wound-Wait scheme can prevent starvation problem',
                    'Deadlock can be prevented by wait-die',
                    'Some deadlock prevention methods may the cause for starvation'
                ],
                'answer' => 2, // C
                'explanation' => 'Wait-die prevents deadlock but can cause starvation. The statement "Deadlock can be prevented by wait-die" is tested in comparison with starvation prevention.',
            ],
            // Question 85
            [
                'part' => 'Database Systems',
                'text' => 'Concurrency control in DBMS is important for which of the following reasons?',
                'options' => [
                    'To ensure data integrity when updates occur to the database in a single user environment',
                    'To ensure data integrity when reads occur to the database in a single user environment',
                    'To ensure data integrity when updates occur to the database in a multi user environment',
                    'To ensure data integrity when reads occur to the database in a multi user environment'
                ],
                'answer' => 2, // C
                'explanation' => 'Concurrency control ensures data integrity when multiple users update the database simultaneously.',
            ],
            // Question 86
            [
                'part' => 'Database Systems',
                'text' => 'Let you have two relations A and B, each table has 200 and 100 rows of records respectively. So after applying cross product on those tables, how many rows of records you will have?',
                'options' => ['300', '20000', '2000', '100'],
                'answer' => 1, // B
                'explanation' => 'Cross product (Cartesian product) of 200 rows × 100 rows = 20,000 rows.',
            ],
            // Question 87
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is correct about narrowing casting?',
                'options' => ['Done by the programmer', 'It is automatic', 'Done by the compiler', 'All'],
                'answer' => 0, // A
                'explanation' => 'Narrowing casting (e.g., double to int) must be done explicitly by the programmer.',
            ],
            // Question 88
            [
                'part' => 'Artificial Intelligence',
                'text' => 'From which components Intelligence is composed of',
                'options' => ['Reasoning', 'Problem solving', 'Linguistic perception', 'All'],
                'answer' => 3, // D
                'explanation' => 'Intelligence comprises reasoning, problem solving, and linguistic perception.',
            ],
            // Question 89
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which relationship are used when you have one use case that is similar to another, but does something slightly differently or something more.',
                'options' => ['Generalization', 'Aggregation', 'Composition', 'Association'],
                'answer' => 0, // A
                'explanation' => 'Generalization in use case diagrams represents inheritance/specialization relationships.',
            ],
            // Question 90
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'How many cores are there in the core i7 processor?',
                'options' => ['5', '4', '6', '7'],
                'answer' => 1, // B
                'explanation' => 'The Intel Core i7 processor typically has 4 cores (quad-core in classical desktop architectures).',
            ],
            // Question 91
            [
                'part' => 'Artificial Intelligence',
                'text' => 'An individual who involve in solving problems regarding a certain profession and are considered as knowledge providers in a certain field of study known as',
                'options' => ['Domain Expert', 'Knowledge Engineer', 'User', 'All'],
                'answer' => 0, // A
                'explanation' => 'A domain expert provides specialized knowledge in a particular field.',
            ],
            // Question 92
            [
                'part' => 'Artificial Intelligence',
                'text' => 'What is an intelligent agent?',
                'options' => [
                    'It is an agent which is both rational and Omniscient',
                    'It used only sensors and effectors to be effective',
                    'It is a combination of software and hardware agents',
                    'All'
                ],
                'answer' => 2, // C
                'explanation' => 'Intelligent agents can be software, hardware, or a combination of both.',
            ],
            // Question 93
            [
                'part' => 'Database Systems',
                'text' => 'Consider a system with R resources and P transactions and deadlock occurs. The system use transaction termination to eliminate deadlock. Which of the following transaction termination method will clearly break the deadlock cycle',
                'options' => [
                    'Abort all deadlocked transaction',
                    'Abort half of the deadlocked transaction',
                    'Aborting single deadlocked transaction',
                    'Aborting one transaction at a time until the deadlock cycle is eliminated'
                ],
                'answer' => 3, // D
                'explanation' => 'Aborting one transaction at a time until the deadlock cycle is broken is the most efficient method.',
            ],
            // Question 94
            [
                'part' => 'Artificial Intelligence',
                'text' => 'What is robotics?',
                'options' => [
                    'It is application area of AI emphasis of creation of intelligent and Efficient robot',
                    'It is a multi disciplinary area of AI',
                    'It focus on Electrical, Mechanical and software part of robot',
                    'All'
                ],
                'answer' => 3, // D
                'explanation' => 'Robotics is a multidisciplinary AI application area involving electrical, mechanical, and software components.',
            ],
            // Question 95
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is incorrect about method overriding?',
                'options' => [
                    'A method declared final cannot be overridden',
                    'Similar argument list is required',
                    'Constructors cannot be overridden',
                    'None'
                ],
                'answer' => 3, // D
                'explanation' => 'All statements A, B, and C are correct. "None" means none of the statements is incorrect.',
            ],
            // Question 96
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following are translate the whole source program into object code.',
                'options' => ['Compiler', 'Interpreter', 'Linker', 'All'],
                'answer' => 0, // A
                'explanation' => 'A compiler translates the entire source program into object code at once.',
            ],
            // Question 97
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'A movement between a register and memory location is',
                'options' => ['Direct addressing', 'Immediate addressing', 'Register addressing', 'None'],
                'answer' => 3, // D
                'explanation' => 'Moving between a register and memory is not specifically "direct addressing" (which involves a fixed memory address). This is a register-memory data transfer.',
            ],
            // Question 98
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is responsible for receiving and transmitting the signals across the physical media.',
                'options' => ['Datalink Layer', 'Physical layer', 'Application Layer', 'Transport Layer'],
                'answer' => 1, // B
                'explanation' => 'The Physical layer transmits raw bits/signals across physical media.',
            ],
            // Question 99
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'One of the following is not a characteristic of SRAM',
                'options' => ['Fast', 'Expensive', 'Memory refreshing', 'None'],
                'answer' => 2, // C
                'explanation' => 'SRAM does NOT require refreshing (that\'s DRAM). SRAM is fast and expensive.',
            ],
            // Question 100
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following can be applied directly after intermediate code generation to improve the intermediate representation?',
                'options' => ['Peephole optimization', 'Constant Propagation', 'Dead code elimination', 'All'],
                'answer' => 3, // D
                'explanation' => 'Peephole optimization, constant propagation, and dead code elimination can all be applied to improve intermediate code.',
            ],
            // Question 101
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which one of the following is analog to digital converter?',
                'options' => ['ADC080X', 'DAC0830', '82C55', 'None'],
                'answer' => 0, // A
                'explanation' => 'ADC080X is an analog-to-digital converter. DAC0830 is digital-to-analog. 82C55 is a programmable peripheral interface.',
            ],
            // Question 102
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Network operating system runs on',
                'options' => ['Server', 'every system in the network', 'both server and every system in the network', 'None'],
                'answer' => 0, // A
                'explanation' => 'A Network Operating System (NOS) primarily runs on the server to manage network resources.',
            ],
            // Question 103
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following regular expressions gives zero or one?',
                'options' => ['r+ = rr*', 'r* = r+ | ε', 'r? = r | ε', 'All'],
                'answer' => 2, // C
                'explanation' => '`r?` matches zero or one occurrence of r (r | ε).',
            ],
            // Question 104
            [
                'part' => 'Operating Systems',
                'text' => 'Which type of file system is used for Linux systems?',
                'options' => ['ext2', 'hdfs', 'swap', 'All'],
                'answer' => 0, // A
                'explanation' => 'ext2 (and ext3, ext4) is a native Linux file system. HDFS is Hadoop, swap is a partition type.',
            ],
            // Question 105
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Among the following one is layer one device.',
                'options' => ['Router', 'Switch', 'Firewall', 'Hub / Repeater'],
                'answer' => 3, // D
                'explanation' => 'Layer 1 (Physical) devices include hubs and repeaters. Router is Layer 3, Switch is Layer 2, and Firewall is Layer 3/4.',
            ],
            // Question 106
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'A data communication component that helps to convert data into transmittable signal.',
                'options' => ['Transmission media', 'Transmitter', 'Receiver', 'Data source'],
                'answer' => 1, // B
                'explanation' => 'The transmitter converts data into a transmittable signal.',
            ],
            // Question 107
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Among the following one is the responsibility of logical link control layer.',
                'options' => [
                    'Identify the network layer protocol.',
                    'Marking the beginning and ending of the frame.',
                    'Addressing the frame.',
                    'All'
                ],
                'answer' => 3, // D
                'explanation' => 'LLC is responsible for identifying the network layer protocol, framing, and addressing.',
            ],
            // Question 108
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is ODD',
                'options' => ['192.257.10.0', '192.168.10.0', '172.16.1.1', '192.168.0.0'],
                'answer' => 0, // A
                'explanation' => '192.257.10.0 is invalid because 257 exceeds the maximum octet value of 255.',
            ],
            // Question 109
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'The most commonly used method to convert analog data to digital form.',
                'options' => ['Line coding scheme', 'Data encoding', 'Pulse code modulation', 'Demodulation'],
                'answer' => 2, // C
                'explanation' => 'Pulse Code Modulation (PCM) is the most common method for analog-to-digital conversion.',
            ],
            // Question 110
            [
                'part' => 'Object-Oriented Programming',
                'text' => 'Which one of the following is not an example of checked exceptions?',
                'options' => ['Missing semicolons', 'Array index out of bounds', 'Usage of undeclared variables', 'File required not found'],
                'answer' => 1, // B
                'explanation' => 'Array index out of bounds is a runtime exception (unchecked). Checked exceptions include file not found, etc.',
            ],
            // Question 111
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Firewall in computer network is',
                'options' => [
                    'physical boundary of network',
                    'an operating system of network',
                    'A system designed to prevent unauthorized access',
                    'A web browsing software'
                ],
                'answer' => 2, // C
                'explanation' => 'A firewall prevents unauthorized access to or from a network.',
            ],
            // Question 112
            [
                'part' => 'Database Systems',
                'text' => 'Among the components of the DBMS, which one is responsible for keeping the isolation of transactions?',
                'options' => ['Recovery protocol', 'Application programmer', 'Concurrency-control protocol', 'Database administrator'],
                'answer' => 2, // C
                'explanation' => 'Concurrency-control protocols ensure transaction isolation.',
            ],
            // Question 113
            [
                'part' => 'Data Structures & Algorithms',
                'text' => 'Which one of the following is incorrect about Map data structure?',
                'options' => ['Allow duplicate keys', 'Cannot be traversed', 'Allow duplicate values', 'None of the above'],
                'answer' => 0, // A
                'explanation' => 'Maps do NOT allow duplicate keys.',
            ],
            // Question 114
            [
                'part' => 'Database Systems',
                'text' => 'Occurs when two transactions update the same data item, but both read the same original value before update',
                'options' => ['Dirty read', 'Lost update', 'Incorrect summary', 'Unrepeatable read'],
                'answer' => 1, // B
                'explanation' => 'Lost update occurs when two transactions read the same value and both update it, causing one update to be lost.',
            ],
            // Question 115
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which of the following correctly shows Machine intelligence is different from Human intelligence.',
                'options' => [
                    'Machine can figure out complete objects even some part is missed',
                    'Machines are Naturally intelligent',
                    'Store and Recall information with set of instruction',
                    'Take precepts from environment with pattern'
                ],
                'answer' => 2, // C
                'explanation' => 'Machines store and recall information through explicit instructions, unlike human natural intelligence.',
            ],
            // Question 116
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is false about peer-to-peer network.',
                'options' => [
                    'All computers are function as both a client and a server.',
                    'There is an administrator responsible for the entire network.',
                    'There is no a hierarchy among the computers.',
                    'In peer-to-peer network security is not an issue.'
                ],
                'answer' => 1, // B
                'explanation' => 'In peer-to-peer networks, there is typically no centralized administrator.',
            ],
            // Question 117
            [
                'part' => 'Computer Organization & Architecture',
                'text' => 'Which one of the following is not a multipurpose register?',
                'options' => ['AX', 'BP', 'SI', 'SP'],
                'answer' => 3, // D
                'explanation' => 'SP (Stack Pointer) is a dedicated register for stack operations, not a general-purpose/multipurpose register.',
            ],
            // Question 118
            [
                'part' => 'Software Engineering & System Design',
                'text' => '______ a software product is necessary to rectify the bugs observed while the system is in use.',
                'options' => ['Adaptive maintenance', 'Corrective maintenance', 'Perfective maintenance', 'Updatable maintenance'],
                'answer' => 1, // B
                'explanation' => 'Corrective maintenance fixes bugs discovered during system use.',
            ],
            // Question 119
            [
                'part' => 'Operating Systems',
                'text' => 'The top-level directory on a Linux system is represented as',
                'options' => ['/', '()', '*', '#'],
                'answer' => 0, // A
                'explanation' => 'The root directory in Linux is represented by `/`.',
            ],
            // Question 120
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which types of searching strategies is not grouped under blind search?',
                'options' => ['Breadth first search', 'Uniform cost search', 'Constraint satisfaction search', 'Depth limited search'],
                'answer' => 2, // C
                'explanation' => 'Constraint satisfaction search uses domain knowledge/heuristics and is not a blind (uninformed) search.',
            ],
            // Question 121
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => 'Which one of the following are keeps information associated with all kinds of tokens?',
                'options' => ['Symbol table', 'Parse tree', 'Lexeme', 'Token'],
                'answer' => 0, // A
                'explanation' => 'The symbol table keeps information associated with identifiers and other tokens.',
            ],
            // Question 122
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'Which of the following protocols uses both TCP and UDP?',
                'options' => ['FTP', 'SMTP', 'Telnet', 'DNS'],
                'answer' => 3, // D
                'explanation' => 'DNS uses both TCP (for zone transfers, large responses) and UDP (for standard queries).',
            ],
            // Question 123
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is datalink layer device.',
                'options' => ['Switch', 'Access point', 'Hub', 'A & B'],
                'answer' => 3, // D
                'explanation' => 'Switch and Access Point are Data Link layer devices. Hub is Physical layer.',
            ],
            // Question 124
            [
                'part' => 'Artificial Intelligence',
                'text' => 'Which of the following is true about propositional logic?',
                'options' => [
                    'It doesn\'t determine the truth value based on the given domain',
                    'It is predicate logic',
                    'It determines the true value of sentences even it contains variable',
                    'It contains quantifier'
                ],
                'answer' => 0, // A
                'explanation' => 'Propositional logic doesn\'t determine truth based on a domain — it uses simple propositions without variables or quantifiers.',
            ],
            // Question 125
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => 'One of the following is true about OSI reference model.',
                'options' => [
                    'It has fewer layer that TCP/IP model.',
                    'It is used to build the network.',
                    'Used as a guide to help students or learners understand the communication process.',
                    'All'
                ],
                'answer' => 2, // C
                'explanation' => 'The OSI model is primarily a reference/teaching model to understand network communication.',
            ],
            // Question 126
            [
                'part' => 'Software Engineering & System Design',
                'text' => 'Which of the following views represents the interaction of the user with the software but tells nothing about the internal working of the software?',
                'options' => ['Use case diagram', 'Activity diagram', 'Class diagram', 'Sequence diagram'],
                'answer' => 0, // A
                'explanation' => 'Use case diagrams show external user interactions without internal details.',
            ],
            // Question 127
            [
                'part' => 'Artificial Intelligence',
                'text' => 'The types of dataset used during model development',
                'options' => ['Validation dataset', 'Train dataset', 'Test dataset', 'All'],
                'answer' => 3, // D
                'explanation' => 'Model development uses training, validation, and test datasets.',
            ],
            // Question 128
            [
                'part' => 'Database Systems',
                'text' => 'Which of the DBMS component ensures that the concurrent execution of multiple operations on the database results into consistent database state?',
                'options' => ['Log', 'Buffer manager', 'File manager', 'Transaction processing system'],
                'answer' => 3, // D
                'explanation' => 'The Transaction Processing System (concurrency control) ensures consistent database state during concurrent operations.',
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
            $labels = ['a', 'b', 'c', 'd'];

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
            $this->command->info('Successfully seeded ' . count($questions) . ' questions for 2015 E.C. Model National Exit Examination – Computer Science (Exam ID: ' . $exam->id . ').');
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->command->error('Error seeding questions: ' . $e->getMessage());
            throw $e;
        }
    }
}

