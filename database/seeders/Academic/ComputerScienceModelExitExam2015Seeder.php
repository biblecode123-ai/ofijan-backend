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
            ->where('name', 'Computer Science')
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
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following are the general tasks in almost all code generators?",
                'options' => ['Instruction selection', 'Register allocation', 'Instruction ordering', 'All'],
                'answer' => 3, // D
                'explanation' => "Code generators do all three.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "A transaction in which either all of the database actions occur or none of them does is called",
                'options' => ['Atomicity', 'Consistency', 'Isolation', 'Durability'],
                'answer' => 0, // A
                'explanation' => "Atomicity = all-or-nothing.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "The degrees of success of the agent is measured by",
                'options' => ['Perception', 'Performance measure', 'Action', 'Prior knowledge'],
                'answer' => 1, // B
                'explanation' => "Performance measure evaluates agent success.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Among the following one helps to resolve internet name into IP Address.",
                'options' => ['DNS', 'ARP', 'UDP', 'TCP'],
                'answer' => 0, // A
                'explanation' => "DNS resolves names.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "You have been asked to create a subnet that supports 24 hosts. What subnet mask you use?",
                'options' => ['255.255.255.224', '255.255.255.248', '255.255.255.240', '255.255.255.252'],
                'answer' => 0, // A
                'explanation' => "/27 (255.255.255.224) provides 30 hosts ≥ 24.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following is the smallest meaningful sequence of characters of interest in source program",
                'options' => ['Pattern', 'Lexemes', 'Tokens', 'All'],
                'answer' => 1, // B
                'explanation' => "Lexemes are actual character sequences.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Assume you are asking to establish a network using 50 computers in mesh topology. How many cables required?",
                'options' => ['2225', '1225', '1450', '2450'],
                'answer' => 1, // B
                'explanation' => "n(n-1)/2 = 50×49/2 = 1225.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "It is a method used to synchronize the I/O device with the microprocessor",
                'options' => ['Interrupt', 'Handshaking', 'Interface', 'None'],
                'answer' => 1, // B
                'explanation' => "Handshaking coordinates data transfer.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "If database modifications occur while the transaction is still active, the transaction is said to use the ______ technique.",
                'options' => ['Deferred-Update', 'Late-modification', 'Immediate-Update', 'Undo'],
                'answer' => 2, // C
                'explanation' => "Immediate-update writes before commit.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "The component of Expert system which provide interaction between user expert system and Expert system",
                'options' => ['Knowledge base', 'Inference engine', 'User interface', 'Human expert'],
                'answer' => 2, // C
                'explanation' => "User interface handles interaction.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which one of the following instructions is incorrect?",
                'options' => ['MOV AL, BP', 'INC CX', 'DEC CX', 'All'],
                'answer' => 0, // A
                'explanation' => "AL (8-bit) vs BP (16-bit) size mismatch.",
            ],
            [
                'part' => 'Data Structures & Algorithms',
                'text' => "Which one of the following is incorrect about Map data structure?",
                'options' => ['Allow duplicate keys', 'Cannot be traversed', 'Allow duplicate values', 'None'],
                'answer' => 0, // A
                'explanation' => "Map does not allow duplicate keys.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "A register used to indicate the condition of the microprocessor is",
                'options' => ['SI', 'FLAG', 'DI', 'EIP'],
                'answer' => 1, // B
                'explanation' => "FLAGS register holds condition codes.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which one of the following instructions is correct",
                'options' => ['MOV DS, 20', 'MOV ES, 40', 'MOV SS, 60', 'None'],
                'answer' => 3, // D
                'explanation' => "Segment registers can't load immediate values.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "A register used to address the next instruction in a section of memory is",
                'options' => ['RSP', 'CS', 'RIP', 'SS'],
                'answer' => 2, // C
                'explanation' => "RIP = Instruction Pointer.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "______ is requirement elicitation techniques that is used to gather the requirements using day-to-day working observation...",
                'options' => ['Use case', 'Ethnography', 'Scenario', 'Interview'],
                'answer' => 1, // B
                'explanation' => "Ethnography = observational study.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "An ER model... Under which one of the following conditions, can the relational table for R be merged with that of A?",
                'options' => ['One-to-many, A total', 'One-to-many, A partial', 'Many-to-one, A total', 'Many-to-one, A partial'],
                'answer' => 0, // A
                'explanation' => "Total participation on \"one\" side permits merging.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which one of the following is more related to effective management of software complexity?",
                'options' => ['Modularity', 'Reusability', 'Extensibility', 'All'],
                'answer' => 3, // D
                'explanation' => "All contribute to complexity management.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "A DHCP enabled computer unplugged for a week... unable to reach network resources. Most likely cause?",
                'options' => ['IP lease expired', 'DHCP scope redefined', 'DHCP pool limit reached', 'DHCP server restarted'],
                'answer' => 0, // A
                'explanation' => "DHCP lease expired after a week offline.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which one of the following testing required knowledge about internal structure, design and implementation?",
                'options' => ['Black box', 'White box', 'Alpha', 'Beta'],
                'answer' => 1, // B
                'explanation' => "White box tests internal structure.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "A TCP/IP protocol for mapping an IP address to a MAC address...",
                'options' => ['DNS', 'ARP', 'RARP', 'DHCP'],
                'answer' => 1, // B
                'explanation' => "ARP maps IP → MAC.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is false the characteristics of controlled access in datalink layer.",
                'options' => ['Only one station transmits at a time', 'There will be a chance of collision', 'Devices must wait their turn', 'Token passing'],
                'answer' => 1, // B
                'explanation' => "Controlled access prevents collisions.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which organization structure all team members are responsible for all software development life cycle phase?",
                'options' => ['Functional', 'Project', 'Democratic', 'Chief programmer'],
                'answer' => 2, // C
                'explanation' => "Democratic team shares responsibility.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which capability maturity model level an organization must master the requirements management software quality assurance, and software project planning",
                'options' => ['Repeatable', 'Initial', 'Defined', 'Managed'],
                'answer' => 0, // A
                'explanation' => "Level 2 = Repeatable.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which of the following occurs when a transaction cannot proceed for an indefinite period while other transactions continue normally?",
                'options' => ['Starvation', 'Dead block', 'Checkpoint', 'Lock point'],
                'answer' => 0, // A
                'explanation' => "Starvation = indefinite delay.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which Terminology of Natural language processing study about meaning full components of word",
                'options' => ['Phonetics', 'Phonology', 'Morphology', 'Pragmatics'],
                'answer' => 2, // C
                'explanation' => "Morphology = word structure/morphemes.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "All are the advantages of functional format structure, except",
                'options' => ['Ease of staffing', 'Good quality documents', 'No need job specialization', 'Efficient handling manpower turnover'],
                'answer' => 2, // C
                'explanation' => "Functional structure requires specialization.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Among the following well known port number of TCP the port number of HTTP is:",
                'options' => ['80', '25', '21', '110'],
                'answer' => 0, // A
                'explanation' => "HTTP = port 80.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "An Internetworking concepts it must have at least one connection with an external network.",
                'options' => ['Internet', 'Extranet', 'Intranet', 'All'],
                'answer' => 1, // B
                'explanation' => "Extranet connects internal to external.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following are the specific character strings that make up a token?",
                'options' => ['Token', 'Lexemes', 'Lexical units', 'Pattern'],
                'answer' => 1, // B
                'explanation' => "Lexemes = character strings.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "The Intel's first true 32-bit microprocessor is",
                'options' => ['Pentium', '80486', '80286', '80386'],
                'answer' => 3, // D
                'explanation' => "80386 = first 32-bit.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "A technician installs a new NIC... computer still cannot access network. Most likely problem?",
                'options' => ['CAT5 cable defective', 'NIC disabled in BIOS', 'NIC disabled in Device Manager', 'RJ11 jack defective'],
                'answer' => 0, // A
                'explanation' => "NIC recognized, so cable likely faulty.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Class B private IP address space ranges:",
                'options' => ['10.0.0.0-19.255.255.255', '128.12.0.0-191.24.255.255', '172.16.0.0-172.31.255.255', '192.168.0.0-192.168.255.255'],
                'answer' => 2, // C
                'explanation' => "172.16.0.0 – 172.31.255.255.",
            ],
            [
                'part' => 'Data Structures & Algorithms',
                'text' => "The atom constructor can represent the following basic atomic values except.",
                'options' => ['Integers', 'Real Numbers', 'Strings', 'Array'],
                'answer' => 3, // D
                'explanation' => "Arrays are compound, not atomic.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Variables within a class but outside any method are?",
                'options' => ['Instance variables', 'Local variables', 'Class variables', 'Static variables'],
                'answer' => 0, // A
                'explanation' => "Instance variables = class-level, non-static.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which one of the following operations that have no commutative properties",
                'options' => ['Union', 'Join', 'Intersection', 'None'],
                'answer' => 1, // B
                'explanation' => "Join is not commutative.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which testing should focus on testing the functionality of objects or methods?",
                'options' => ['Integration testing', 'White box', 'Black box', 'Unit testing'],
                'answer' => 3, // D
                'explanation' => "Unit tests individual methods/objects.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "The content of BH is 10, AL is 8, CL is 4 how much is the content of AX after MUL BH",
                'options' => ['40', '80', '32', '320'],
                'answer' => 1, // B
                'explanation' => "AL×BH = 8×10 = 80 stored in AX.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Among the protocol one is used to provide remote access to servers and networking devices.",
                'options' => ['HTTP', 'SMTP', 'Telnet', 'FTP'],
                'answer' => 2, // C
                'explanation' => "Telnet provides remote terminal access.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following sending a message to an object is correct?",
                'options' => ['obj.add', 'obj.add.obj', 'obj.add()', 'obj.add().obj'],
                'answer' => 2, // C
                'explanation' => "obj.add() invokes a method.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which of the following views represents the interaction of the user with the software but tells nothing about internal working?",
                'options' => ['Use case diagram', 'Activity diagram', 'Class diagram', 'Sequence diagram'],
                'answer' => 0, // A
                'explanation' => "Use case shows external interactions.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which one of the following is different from the others?",
                'options' => ['MOVS', 'LODS', 'XCHG', 'INC'],
                'answer' => 3, // D
                'explanation' => "INC = arithmetic; others = data transfer.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "The function of protocols in transport layer (TCP and UDP) includes following except,",
                'options' => ['Segment upper-layer data', 'Establish end-to-end operations', 'Provide flow control', 'Addressing packets'],
                'answer' => 3, // D
                'explanation' => "Addressing is a Network layer function.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Assume you are software engineer, which software developing life cycle model follow where user requirements are not complete...",
                'options' => ['Incremental', 'Prototype', 'Waterfall', 'Spiral'],
                'answer' => 1, // B
                'explanation' => "Prototype used when requirements are unclear.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "The process of binding both attributes and methods together within a class is?",
                'options' => ['Inheritance', 'Encapsulation', 'Polymorphism', 'Overriding'],
                'answer' => 1, // B
                'explanation' => "Encapsulation binds data + methods.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "The application area of AI which focus on recognize objects based on patterns...",
                'options' => ['Expert System', 'Speech recognition', 'Computer vision', 'Robotics'],
                'answer' => 2, // C
                'explanation' => "Computer vision recognizes visual patterns.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following are the program properties that can be checked at run time?",
                'options' => ['Static checking', 'Dynamic semantics', 'Other Static Checks', 'None'],
                'answer' => 1, // B
                'explanation' => "Dynamic semantics checked at runtime.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Assume you are asked to connect your main campus Debremarkos University to your branch Burie Agricultural Campus. What kind of network?",
                'options' => ['LAN', 'MAN', 'PAN', 'WAN'],
                'answer' => 3, // D
                'explanation' => "Different towns = WAN.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "What is the purpose of a sequence diagram?",
                'options' => ['Show interactions between actors and system', 'Show behavior of objects', 'Show flow of activities', 'Show order and timing of interactions between objects'],
                'answer' => 3, // D
                'explanation' => "Sequence diagram shows interaction timing.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "From steps of problem solving which one is concerned on looking various sequence of action which lead to the goal state...",
                'options' => ['Execute', 'Goal Formulation', 'Search', 'Problem formulation'],
                'answer' => 2, // C
                'explanation' => "Search explores action sequences.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "In OSI reference model, which one is responsible for the translation of incoming and outgoing data.",
                'options' => ['Presentation layer', 'Application layer', 'Transport layer', 'Network layer'],
                'answer' => 0, // A
                'explanation' => "Presentation handles translation.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "The choice of one topology over the other has an impact on:",
                'options' => ['Capability', 'Growth', 'Equipment', 'All'],
                'answer' => 3, // D
                'explanation' => "Topology affects all.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Suppose your database system crashes again while recovering from a previous crash...",
                'options' => ['Same undo and redo list', 'Database inconsistent', 'Already undone/redone not recovered', 'System cannot any further'],
                'answer' => 0, // A
                'explanation' => "Without checkpoints, recovery restarts from beginning.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is half-duplex mode of transmission.",
                'options' => ['Walky-talky', 'Television', 'Telephone', 'One-Way Radio'],
                'answer' => 0, // A
                'explanation' => "Walkie-talkie = half-duplex.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Permissions of a file are represented by which of the following characters?",
                'options' => ['r,w,x', 'e,w,x', 'x,w,e', 'e,x,w'],
                'answer' => 0, // A
                'explanation' => "r=read, w=write, x=execute.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "A keyword used to have only a single piece of storage for a particular field is?",
                'options' => ['this', 'object', 'Final', 'Static'],
                'answer' => 3, // D
                'explanation' => "Static = one storage per class.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "VPN is abbreviated as",
                'options' => ['Visual Private Network', 'Virtual Private Network', 'Verified Public Network', 'Virtual Public Network'],
                'answer' => 1, // B
                'explanation' => "Virtual Private Network.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "What represents the concept that data can only be manipulated in known, well-defined ways",
                'options' => ['Inheritance', 'Information hiding', 'Polymorphism', 'Overloading'],
                'answer' => 1, // B
                'explanation' => "Information hiding restricts manipulation.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "The rigorous two-phase locking protocol permits releasing all locks at the",
                'options' => ['Beginning', 'During execution', 'End', 'Never'],
                'answer' => 2, // C
                'explanation' => "Rigorous 2PL holds locks till commit/abort.",
            ],
            [
                'part' => 'Data Structures & Algorithms',
                'text' => "Which one of the following is incorrect about set data structure?",
                'options' => ['Unordered collection', 'Duplicates not allowed', 'null not allowed', 'None'],
                'answer' => 2, // C
                'explanation' => "null is allowed in some sets.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which of the following diagram types is used to represent the static structure of a system?",
                'options' => ['Use case documentation', 'Sequence diagram', 'Class diagram', 'Activity diagram'],
                'answer' => 2, // C
                'explanation' => "Class diagram = static structure.",
            ],
            [
                'part' => 'Data Structures & Algorithms',
                'text' => "Which one of the following is correct about list data structure?",
                'options' => ['Unordered collection', 'Duplicates not allowed', 'null not allowed', 'None'],
                'answer' => 3, // D
                'explanation' => "Lists allow duplicates and null.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "In which of the following state of the transaction executes all its operations successfully and all the effects are now permanently saved?",
                'options' => ['Active', 'Partial committed', 'Committed', 'Failed'],
                'answer' => 2, // C
                'explanation' => "Committed state = permanent effects.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which one of the following is not the disadvantage of normalization?",
                'options' => ['Requires data to see problems', 'May reduce performance', 'Time consuming', 'Reduce duplicate data'],
                'answer' => 3, // D
                'explanation' => "Reducing duplicates is an advantage.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Given an IP address 192.168.20.0/27 how many subnets can be created?",
                'options' => ['8', '16', '32', '64'],
                'answer' => 0, // A
                'explanation' => "/27 borrows 3 bits → 2³ = 8 subnets.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which is the following is the most important feature of the spiral model?",
                'options' => ['Efficiency management', 'Time management', 'Quality management', 'Risk management'],
                'answer' => 3, // D
                'explanation' => "Risk management is the core of the spiral model.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Let transaction T1 has obtained a shared mode lock S on data item Y and T2 has obtained an exclusive lock X on Z, which is correct?",
                'options' => ['T1 can read Y but not write Y', 'T2 can read Z but not write Z', 'T1 can read Z but not write Z', 'T2 can read and write Y'],
                'answer' => 0, // A
                'explanation' => "Shared lock = read-only.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following is incorrect about inheritance",
                'options' => ['Subclass inherits members of superclass', 'Constructors are not members', 'Constructors of superclass can be invoked from subclass', 'Constructors of superclass inherited by subclass'],
                'answer' => 3, // D
                'explanation' => "Constructors are NOT inherited.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which types of rule used in phonology to interpretation of the fluctuation in stress and intonation across the sentences?",
                'options' => ['Phonetic rule', 'Phonemic rule', 'Prosodic rule', 'Morpheme rule'],
                'answer' => 2, // C
                'explanation' => "Prosodic rules handle stress/intonation.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Given an IP Address 172.16.28.252 with the subnet mask of 255.255.240.0 what is the correct network address?",
                'options' => ['172.16.24.0', '172.16.28.0', '172.16.0.0', '172.16.16.0'],
                'answer' => 3, // D
                'explanation' => "/20 blocks of 16 → 28 falls in 16-31 → 172.16.16.0.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is true about packet switching.",
                'options' => ['Packets seek most efficient route', 'Packets seek shortest route', 'Message broken into small packets', 'All'],
                'answer' => 2, // C
                'explanation' => "Message broken into packets.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One is true about the similarity of TCP/IP and OSI reference model.",
                'options' => ['Both have application layers', 'Both have comparable transport and network layers', 'Both use packet-switching', 'All'],
                'answer' => 3, // D
                'explanation' => "All are similarities.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is network layer protocol.",
                'options' => ['HTTP', 'FTP', 'ARP', 'TCP'],
                'answer' => 2, // C
                'explanation' => "ARP operates at the Network layer.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following is incorrect about abstract class?",
                'options' => ['Contains abstract method', 'Abstract method is incomplete', 'Used to construct objects', 'None'],
                'answer' => 2, // C
                'explanation' => "Abstract classes cannot be instantiated.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "______ is the process of writing down the user and system requirements in a requirements document.",
                'options' => ['Feasibility study', 'Requirements elicitation', 'Requirements specification', 'Requirements validation'],
                'answer' => 2, // C
                'explanation' => "Specification = documenting requirements.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Which directory implementation is used in most Operating System?",
                'options' => ['Single level', 'Two level', 'Tree', 'Acyclic'],
                'answer' => 2, // C
                'explanation' => "Tree directory structure is standard.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following correct one?",
                'options' => ['Class file can contain any number of import statements', 'Import statement appears after class declaration', 'Import statement appears before package statement', 'All'],
                'answer' => 0, // A
                'explanation' => "Multiple imports are allowed.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which register is a user-accessible register?",
                'options' => ['DX', 'IR', 'MBR', 'MDR'],
                'answer' => 0, // A
                'explanation' => "DX = general-purpose register.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following are the secondary tasks for scanner?",
                'options' => ['Stripping out blanks', 'Stripping out comments', 'Error reporting', 'All'],
                'answer' => 3, // D
                'explanation' => "Scanner does all secondary tasks.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Intelligent agents have the ability to understand Natural languages which approaches of AI it shows",
                'options' => ['Thinking humanly', 'Acting Humanly', 'Thinking rationally', 'Acting rationally'],
                'answer' => 1, // B
                'explanation' => "Acting humanly = Turing Test approach.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Incremental model of software development is",
                'options' => ['Reasonable when requirements well defined', 'Good when working core product required quickly', 'Good for large teams', 'Good when requirements not complete'],
                'answer' => 1, // B
                'explanation' => "Incremental delivers core product first.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following is the parse tree showing the values of attributes at each node?",
                'options' => ['Inherited attribute', 'Synthesized attribute', 'Annotated parse tree', 'Abstract syntax tree'],
                'answer' => 2, // C
                'explanation' => "Annotated parse tree shows attribute values.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which register is found starting from Pentium processor?",
                'options' => ['EAX', 'EIP', 'R8', 'None'],
                'answer' => 3, // D
                'explanation' => "None are specific to Pentium.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which one is not correct?",
                'options' => ['In conservative 2PL, starvation may occur', 'Wound-Wait can prevent starvation', 'Deadlock can be prevented by wait-die', 'Some deadlock prevention methods may cause starvation'],
                'answer' => 2, // C
                'explanation' => "Wait-die prevents deadlock but can cause starvation.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Concurrency control in DBMS is important for which of the following reasons?",
                'options' => ['Single user updates', 'Single user reads', 'Multi user updates', 'Multi user reads'],
                'answer' => 2, // C
                'explanation' => "Multi-user updates require concurrency control.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Let you have two relations A and B, each table has 200 and 100 rows... after cross product, how many rows?",
                'options' => ['300', '20000', '2000', '100'],
                'answer' => 1, // B
                'explanation' => "200 × 100 = 20,000.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following is correct about narrowing casting?",
                'options' => ['Done by programmer', 'Automatic', 'Done by compiler', 'All'],
                'answer' => 0, // A
                'explanation' => "Narrowing must be explicit (by programmer).",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "From which components Intelligence is composed of",
                'options' => ['Reasoning', 'Problem solving', 'Linguistic perception', 'All'],
                'answer' => 3, // D
                'explanation' => "Intelligence = all three.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which relationship are used when you have one use case that is similar to another, but does something slightly differently?",
                'options' => ['Generalization', 'Aggregation', 'Composition', 'Association'],
                'answer' => 0, // A
                'explanation' => "Generalization = inheritance-like.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "How many cores are there in the core i7 processor?",
                'options' => ['5', '4', '6', '7'],
                'answer' => 1, // B
                'explanation' => "Core i7 typically = 4 cores.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "An individual who involve in solving problems regarding a certain profession and are considered as knowledge providers...",
                'options' => ['Domain Expert', 'Knowledge Engineer', 'User', 'All'],
                'answer' => 0, // A
                'explanation' => "Domain Expert provides knowledge.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "What is an intelligent agent?",
                'options' => ['Rational and Omniscient', 'Uses only sensors and effectors', 'Combination of software and hardware agents', 'All'],
                'answer' => 2, // C
                'explanation' => "Agent = software + hardware.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Consider a system with R resources and P transactions and deadlock occurs... Which termination method clearly breaks deadlock cycle?",
                'options' => ['Abort all', 'Abort half', 'Abort single', 'Abort one at a time until cycle eliminated'],
                'answer' => 3, // D
                'explanation' => "Abort one at a time = minimal cost.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "What is robotics?",
                'options' => ['AI application for intelligent robots', 'Multi-disciplinary area of AI', 'Focus on Electrical, Mechanical, software', 'All'],
                'answer' => 3, // D
                'explanation' => "Robotics encompasses all.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following is incorrect about method overriding?",
                'options' => ['Final method cannot be overridden', 'Similar argument list required', 'Constructors cannot be overridden', 'None'],
                'answer' => 3, // D
                'explanation' => "All statements are correct.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following are translate the whole source program into object code.",
                'options' => ['Compiler', 'Interpreter', 'Linker', 'All'],
                'answer' => 0, // A
                'explanation' => "Compiler translates the whole program.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "A movement between a register and memory location is",
                'options' => ['Direct addressing', 'Immediate addressing', 'Register addressing', 'None'],
                'answer' => 3, // D
                'explanation' => "Not a standard addressing mode name.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is responsible for receiving and transmitting the signals across the physical media.",
                'options' => ['Datalink Layer', 'Physical layer', 'Application Layer', 'Transport Layer'],
                'answer' => 1, // B
                'explanation' => "Physical layer transmits raw bits.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "One of the following is not a characteristic of SRAM",
                'options' => ['Fast', 'Expensive', 'Memory refreshing', 'None'],
                'answer' => 2, // C
                'explanation' => "SRAM doesn't need refreshing.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following can be applied directly after intermediate code generation to improve the intermediate representation?",
                'options' => ['Peephole optimization', 'Constant Propagation', 'Dead code elimination', 'All'],
                'answer' => 3, // D
                'explanation' => "All optimize intermediate code.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which one of the following is analog to digital converter?",
                'options' => ['ADC080X', 'DAC0830', '82C55', 'None'],
                'answer' => 0, // A
                'explanation' => "ADC080X converts analog to digital.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Network operating system runs on",
                'options' => ['Server', 'Every system', 'Both', 'None'],
                'answer' => 0, // A
                'explanation' => "NOS runs primarily on server.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following regular expressions gives zero or one?",
                'options' => ['r+ = rr*', 'r* = r+ | ε', 'r? = r | ε', 'All'],
                'answer' => 2, // C
                'explanation' => "r? matches zero or one.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "Which type of file system is used for Linux systems?",
                'options' => ['ext2', 'hdfs', 'swap', 'All'],
                'answer' => 0, // A
                'explanation' => "ext2 (and ext3/ext4) are Linux filesystems.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Among the following one is layer one device.",
                'options' => ['Router', 'Switch', 'Firewall', 'Firewall'],
                'answer' => 3, // D
                'explanation' => "Hub/Repeater is Layer 1.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "A data communication component that helps to convert data into transmittable signal.",
                'options' => ['Transmission media', 'Transmitter', 'Receiver', 'Data source'],
                'answer' => 1, // B
                'explanation' => "Transmitter converts data to signal.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Among the following one is the responsibility of logical link control layer.",
                'options' => ['Identify network layer protocol', 'Marking beginning/ending of frame', 'Addressing frame', 'All'],
                'answer' => 3, // D
                'explanation' => "LLC does all these.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is ODD",
                'options' => ['192.257.10.0', '192.168.10.0', '172.16.1.1', '192.168.0.0'],
                'answer' => 0, // A
                'explanation' => "257 > 255 is an invalid octet.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "The most commonly used method to convert analog data to digital form.",
                'options' => ['Line coding', 'Data encoding', 'Pulse code modulation', 'Demodulation'],
                'answer' => 2, // C
                'explanation' => "PCM is most common.",
            ],
            [
                'part' => 'Object-Oriented Programming',
                'text' => "Which one of the following is not an example of checked exceptions?",
                'options' => ['Missing semicolons', 'Array index out of bounds', 'Usage of undeclared variables', 'File not found'],
                'answer' => 1, // B
                'explanation' => "Array index is unchecked (runtime).",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Firewall in computer network is",
                'options' => ['Physical boundary', 'OS of network', 'System to prevent unauthorized access', 'Web browsing software'],
                'answer' => 2, // C
                'explanation' => "Firewall prevents unauthorized access.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Among the components of the DBMS, which one is responsible for keeping the isolation of transactions?",
                'options' => ['Recovery protocol', 'Application programmer', 'Concurrency-control protocol', 'DBA'],
                'answer' => 2, // C
                'explanation' => "Concurrency control enforces isolation.",
            ],
            [
                'part' => 'Data Structures & Algorithms',
                'text' => "Which one of the following is incorrect about Map data structure?",
                'options' => ['Allow duplicate keys', 'Cannot be traversed', 'Allow duplicate values', 'None'],
                'answer' => 0, // A
                'explanation' => "Map disallows duplicate keys.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Occurs when two transactions update the same data item, but both read the same original value before update",
                'options' => ['Dirty read', 'Lost update', 'Incorrect summary', 'Unrepeatable read'],
                'answer' => 1, // B
                'explanation' => "Lost update problem.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which of the following correctly shows Machine intelligence is different from Human intelligence.",
                'options' => ['Figure out complete objects with missing part', 'Naturally intelligent', 'Store and Recall with set of instruction', 'Take precepts from environment'],
                'answer' => 2, // C
                'explanation' => "Machines store/recall via instructions.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is false about peer-to-peer network.",
                'options' => ['All computers function as client and server', 'There is an administrator responsible for entire network', 'No hierarchy', 'Security is not an issue'],
                'answer' => 1, // B
                'explanation' => "P2P has no central administrator.",
            ],
            [
                'part' => 'Computer Organization & Architecture',
                'text' => "Which one of the following is not a multipurpose register?",
                'options' => ['AX', 'BP', 'SI', 'SP'],
                'answer' => 3, // D
                'explanation' => "SP is a dedicated stack pointer.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "______ a software product is necessary to rectify the bugs observed while the system is in use.",
                'options' => ['Adaptive maintenance', 'Corrective maintenance', 'Perfective maintenance', 'Updatable maintenance'],
                'answer' => 1, // B
                'explanation' => "Corrective = bug fixes.",
            ],
            [
                'part' => 'Operating Systems',
                'text' => "The top-level directory on a Linux system is represented as",
                'options' => ['/', '()', '*', '#'],
                'answer' => 0, // A
                'explanation' => "Root = /.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which types of searching strategies is not grouped under blind search?",
                'options' => ['Breadth first', 'Uniform cost', 'Constraint satisfaction', 'Depth limited'],
                'answer' => 2, // C
                'explanation' => "Constraint satisfaction uses heuristics.",
            ],
            [
                'part' => 'Compiler Design & Theory of Computation',
                'text' => "Which one of the following are keeps information associated with all kinds of tokens?",
                'options' => ['Symbol table', 'Parse tree', 'Lexeme', 'Token'],
                'answer' => 0, // A
                'explanation' => "Symbol table stores token info.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "Which of the following protocols uses both TCP and UDP?",
                'options' => ['FTP', 'SMTP', 'Telnet', 'DNS'],
                'answer' => 3, // D
                'explanation' => "DNS uses UDP for queries, TCP for zone transfers.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is datalink layer device.",
                'options' => ['Switch', 'Access point', 'Hub', 'A & B'],
                'answer' => 3, // D
                'explanation' => "Switch and AP are Layer 2.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "Which of the following is true about propositional logic?",
                'options' => ['Doesn\'t determine truth based on domain', 'Is predicate logic', 'Determines true value even with variable', 'Contains quantifier'],
                'answer' => 0, // A
                'explanation' => "Propositional logic has no domain/variables.",
            ],
            [
                'part' => 'Computer Networks & Data Communication',
                'text' => "One of the following is true about OSI reference model.",
                'options' => ['Fewer layers than TCP/IP', 'Used to build network', 'Used as guide for students', 'All'],
                'answer' => 2, // C
                'explanation' => "OSI is a reference/teaching model.",
            ],
            [
                'part' => 'Software Engineering & System Design',
                'text' => "Which of the following views represents the interaction of the user with the software but tells nothing about internal working?",
                'options' => ['Use case diagram', 'Activity diagram', 'Class diagram', 'Sequence diagram'],
                'answer' => 0, // A
                'explanation' => "Use case = external view only.",
            ],
            [
                'part' => 'Artificial Intelligence',
                'text' => "The types of dataset used during model development",
                'options' => ['Validation dataset', 'Train dataset', 'Test dataset', 'All'],
                'answer' => 3, // D
                'explanation' => "All three are used.",
            ],
            [
                'part' => 'Database Systems',
                'text' => "Which of the DBMS component ensures that the concurrent execution of multiple operations results into consistent database state?",
                'options' => ['Log', 'Buffer manager', 'File manager', 'Transaction processing system'],
                'answer' => 3, // D
                'explanation' => "TPS ensures consistency.",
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

